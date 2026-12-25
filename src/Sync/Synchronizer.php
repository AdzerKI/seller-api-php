<?php

namespace Opotopo\SellerApi\Sync;

use DateTimeImmutable;
use InvalidArgumentException;
use Opotopo\SellerApi\Api\AdvertisementApi;
use Opotopo\SellerApi\Api\Model\SellerCatalogSyncRequestDto;
use Opotopo\SellerApi\Api\Model\SellerUploadGallery;
use Opotopo\SellerApi\ApiException;
use Opotopo\SellerApi\Catalog\CatalogSource;
use Opotopo\SellerApi\Catalog\Item;
use Opotopo\SellerApi\Catalog\ItemBuilder;
use Opotopo\SellerApi\Catalog\ItemFailure;
use Opotopo\SellerApi\Catalog\KeyedCatalogSource;
use Opotopo\SellerApi\ClientConfig;
use Opotopo\SellerApi\Files\FileUploader;
use Opotopo\SellerApi\Problem;
use Opotopo\SellerApi\SellerApiClient;

final class Synchronizer
{
    public const FILES_UNAVAILABLE = 'FILES_UNAVAILABLE';

    private const FILE_IDS_DETAIL = 'fileIds';

    private const SCAN_REJECTIONS_DETAIL = 'scanRejections';

    private const FILE_IDS_SEPARATOR = ',';

    private const REASON_SEPARATOR = ':';

    private const NOT_FOUND = 404;

    private readonly AdvertisementApi $advertisements;

    private readonly ClientConfig $config;

    private readonly ItemBuilder $builder;

    public function __construct(
        SellerApiClient $client,
        private readonly FileUploader $files,
        private readonly ItemStore $store,
        private readonly int $batch,
    ) {
        $this->advertisements = new AdvertisementApi($client);
        $this->config = $client->config;
        $this->builder = new ItemBuilder;
    }

    public function run(array $catalogs, ?string $only = null, bool $full = false): SyncReport
    {
        if ($only !== null && ! isset($catalogs[$only])) {
            throw new InvalidArgumentException($only);
        }
        $report = new SyncReport;
        foreach ($catalogs as $name => $catalog) {
            if ($only === null || $only === (string) $name) {
                $this->catalog((string) $name, $catalog, $catalog->records(), null, $full, $report);
            }
        }

        return $report;
    }

    public function runKeys(string $name, KeyedCatalogSource $catalog, array $keys): SyncReport
    {
        $report = new SyncReport;
        $keys = array_values(array_unique(array_map('strval', $keys)));
        if ($keys !== []) {
            $this->catalog($name, $catalog, $catalog->recordsOf($keys), $keys, false, $report);
        }

        return $report;
    }

    private function catalog(string $name, CatalogSource $catalog, iterable $records, ?array $keys, bool $full, SyncReport $report): void
    {
        $registered = $this->store->load($name);
        $known = $registered;
        $mapping = $catalog->mapping();
        $seen = [];
        $pending = [];
        $batch = max(1, $this->batch);
        foreach ($records as $record) {
            $item = $this->builder->build($record, $mapping);
            $seen[$item->key] = true;
            $state = $known[$item->key] ?? null;
            if ($item->failure !== null) {
                $this->failed($name, $item, $known, $report, $item->failure);

                continue;
            }
            if (! $full && $state !== null && $state->error === null && $state->fingerprint === $item->fingerprint) {
                $report->skipped++;

                continue;
            }
            $pending[] = $item;
            if (count($pending) >= $batch) {
                $this->send($name, $pending, $known, $report, true);
                $pending = [];
            }
        }
        if ($pending !== []) {
            $this->send($name, $pending, $known, $report, true);
        }
        $gone = array_diff_key($keys === null ? $known : array_intersect_key($known, array_flip($keys)), $seen);
        $this->release($name, $registered, array_diff_key($known, $gone), $gone, $report);
    }

    // OTO-CLI-0009, OTO-CLI-0175
    private function release(string $catalog, array $registered, array $kept, array $gone, SyncReport $report): void
    {
        $moved = array_filter($kept, static fn (ItemState $state) => self::moved($registered[$state->key] ?? null, $state->advertisementId));
        $held = array_filter(array_column($kept, 'advertisementId'));
        $released = array_filter(array_column(array_intersect_key($registered, $moved) + $gone, 'advertisementId'));
        foreach (array_diff(array_unique($released), $held) as $advertisementId) {
            $this->archive($advertisementId);
        }
        foreach ($moved as $state) {
            $this->store->save($catalog, $state);
        }
        if ($gone !== []) {
            $this->store->delete($catalog, array_column($gone, 'key'));
            $report->archived += count(array_filter($gone, static fn (ItemState $state) => ! in_array($state->advertisementId, $held, true)));
        }
    }

    private static function moved(?ItemState $previous, ?string $advertisementId): bool
    {
        return $previous?->advertisementId !== null && $advertisementId !== null && $previous->advertisementId !== $advertisementId;
    }

    private function send(string $catalog, array $items, array &$known, SyncReport $report, bool $reupload): void
    {
        try {
            $categories = $this->categories($items);
        } catch (ApiException $failure) {
            $this->rejected($catalog, $items, $known, $report, $reupload, $failure);

            return;
        }
        $ready = [];
        $payloads = [];
        $sources = [];
        foreach ($items as $index => $item) {
            try {
                $payloads[] = $this->payload($item, $categories[$index] ?? null, $sources);
                $ready[] = $item;
            } catch (ItemFailure $failure) {
                $this->failed($catalog, $item, $known, $report, $failure);
            }
        }
        if ($ready === []) {
            return;
        }
        try {
            $response = $this->advertisements->syncCatalog($this->request($payloads, ['publish' => $this->config->publish]));
        } catch (ApiException $failure) {
            $this->rejected($catalog, $ready, $known, $report, $reupload, $failure);

            return;
        }
        $retry = [];
        foreach ($response['results'] ?? [] as $index => $result) {
            $item = $ready[$index];
            $result = self::namedScanRejections($result, $sources);
            $error = $result['error'] ?? null;
            if ($error === self::FILES_UNAVAILABLE && $reupload) {
                $this->files->forget(explode(
                    self::FILE_IDS_SEPARATOR,
                    (string) ($result['errorDetails'][self::FILE_IDS_DETAIL] ?? ''),
                ));
                $retry[] = $item;

                continue;
            }
            $this->applied($catalog, $item, $result, $known, $report);
        }
        if ($retry !== []) {
            $this->send($catalog, $retry, $known, $report, false);
        }
    }

    private function request(array $items, array $options = []): SellerCatalogSyncRequestDto
    {
        $owner = $this->config->organizationId === null ? [] : ['organizationId' => $this->config->organizationId];

        return new SellerCatalogSyncRequestDto(['items' => $items] + $owner + $options);
    }

    private function archive(string $advertisementId): void
    {
        try {
            $this->advertisements->deleteAd($advertisementId);
        } catch (ApiException $failure) {
            if ($failure->status() !== self::NOT_FOUND) {
                throw $failure;
            }
        }
    }

    private function rejected(string $catalog, array $items, array &$known, SyncReport $report, bool $reupload, ApiException $failure): void
    {
        if (! $failure->invalid()) {
            throw $failure;
        }
        if (count($items) > 1) {
            foreach ($items as $item) {
                $this->send($catalog, [$item], $known, $report, $reupload);
            }

            return;
        }
        $this->failed($catalog, $items[0], $known, $report, ItemFailure::fromApi($failure));
    }

    /**
     * @return array<int, string|ItemFailure>
     */
    private function categories(array $items): array
    {
        $withFiles = array_filter($items, fn (Item $item) => $item->hasFiles());
        if ($withFiles === []) {
            return [];
        }
        $response = $this->advertisements->resolveCatalogCategories(
            $this->request(array_values(array_map(fn (Item $item) => $item->payload, $withFiles))),
        );
        $categories = [];
        foreach (array_keys($withFiles) as $position => $index) {
            $result = $response['results'][$position] ?? [];
            $categories[$index] = isset($result['categoryId'])
                ? (string) $result['categoryId']
                : new ItemFailure((string) ($result['error'] ?? ItemFailure::VALIDATION_ERROR), $result['errorDetails'] ?? [], $result['errorText'] ?? null);
        }

        return $categories;
    }

    /**
     * @param  array<string, string>  $sources
     */
    private function payload(Item $item, string|ItemFailure|null $categoryId, array &$sources): array
    {
        $payload = $item->payload;
        if ($categoryId instanceof ItemFailure) {
            throw $categoryId;
        }
        if ($categoryId === null) {
            return $payload;
        }
        if ($item->imageFiles !== []) {
            $payload['imageFileIds'] = $this->upload($item->imageFiles, SellerUploadGallery::MAIN, $categoryId, $sources);
        }
        if ($item->secondImageFile !== null) {
            $payload['secondImageFileId'] = $this->upload([$item->secondImageFile], SellerUploadGallery::MAIN, $categoryId, $sources)[0];
        }
        foreach ($item->variantFiles as $index => $files) {
            if ($files !== []) {
                $payload['variants'][$index]['fileIds'] = $this->upload($files, SellerUploadGallery::PROJECT, $categoryId, $sources);
            }
        }
        foreach ($item->variantImageFiles as $index => $image) {
            if ($image !== null) {
                $payload['variants'][$index]['imageFileId'] = $this->upload([$image], SellerUploadGallery::MAIN, $categoryId, $sources)[0];
            }
        }

        return $payload;
    }

    /**
     * @param  array<string, string>  $sources
     */
    private function upload(array $files, string $gallery, string $categoryId, array &$sources): array
    {
        $fileIds = [];
        foreach ($files as $file) {
            $fileId = $this->files->upload($file, $gallery, $categoryId);
            $sources[$fileId] = $file->source();
            $fileIds[] = $fileId;
        }

        return $fileIds;
    }

    /**
     * @param  array<string, string>  $sources
     */
    private static function namedScanRejections(array $result, array $sources): array
    {
        $named = $result['errorDetails'][self::SCAN_REJECTIONS_DETAIL] ?? null;
        if (! is_string($named) || $named === '') {
            return $result;
        }
        $reasons = [];
        foreach (explode(self::FILE_IDS_SEPARATOR, $named) as $pair) {
            [$fileId, $reason] = explode(self::REASON_SEPARATOR, $pair, 2) + [1 => ''];
            $reasons[$sources[$fileId] ?? $fileId] = $reason;
        }
        $result['errorDetails'][self::SCAN_REJECTIONS_DETAIL] = $reasons;
        if (isset($result['errorText'])) {
            $result['errorText'] = Problem::detailed($result['errorText'], $reasons);
        }

        return $result;
    }

    private function applied(string $catalog, Item $item, array $result, array &$known, SyncReport $report): void
    {
        $state = $known[$item->key] ?? null;
        $advertisementId = $result['advertisementId'] ?? null;
        $error = $result['error'] ?? null;
        $details = $error === null ? null : ($result['errorDetails'] ?? null);
        $text = $error === null ? null : ($result['errorText'] ?? null);
        $current = new ItemState(
            $item->key,
            $item->sku,
            $advertisementId ?? $state?->advertisementId,
            $item->fingerprint,
            $error,
            $details,
            $error === null ? new DateTimeImmutable : $state?->syncedAt,
            $text,
            $error === null ? array_intersect_key($result, array_flip(ItemState::REMARKS)) ?: null : $state?->remarks,
        );
        // OTO-CLI-0175
        if (self::moved($state, $advertisementId)) {
            $known[$item->key] = $current;
        } else {
            $this->save($catalog, $known, $current);
        }
        if (isset($result['packageGitSource'])) {
            $report->gitSource($catalog, $item->sku, $result['packageGitSource']);
        }
        if (isset($result['unknownAttributes'])) {
            $report->unknown($catalog, $item->sku, $result['unknownAttributes']);
        }
        if (isset($result['unknownBrand'])) {
            $report->unknownBrand($catalog, $item->sku, $result['unknownBrand']);
        }
        if (isset($result['unsupportedModel3dUrl'])) {
            $report->unsupportedModel($catalog, $item->sku, $result['unsupportedModel3dUrl']);
        }
        if ($error !== null) {
            $report->fail($catalog, $item->sku, $error, $details, $text);
        } elseif ($result['created'] ?? false) {
            $report->created++;
        } else {
            $report->updated++;
        }
    }

    private function failed(string $catalog, Item $item, array &$known, SyncReport $report, ItemFailure $failure): void
    {
        $state = $known[$item->key] ?? null;
        $this->save($catalog, $known, new ItemState(
            $item->key,
            (string) preg_replace('/^(.{'.ItemStore::SKU_LENGTH.'}).+$/us', '$1', $item->sku),
            $state?->advertisementId,
            $state?->fingerprint,
            $failure->error,
            $failure->details ?: null,
            $state?->syncedAt,
            $failure->text,
            $state?->remarks,
        ));
        $report->fail($catalog, $item->sku, $failure->error, $failure->details, $failure->text);
    }

    private function save(string $catalog, array &$known, ItemState $state): void
    {
        $this->store->save($catalog, $state);
        $known[$state->key] = $state;
    }
}
