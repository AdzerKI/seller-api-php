<?php

namespace Opotopo\SellerApi\Sync;

final class SyncReport
{
    public int $created = 0;

    public int $updated = 0;

    public int $skipped = 0;

    public int $archived = 0;

    public array $failures = [];

    public array $gitSources = [];

    public array $unknownAttributes = [];

    public array $unknownBrands = [];

    public array $unsupportedModels = [];

    public function fail(string $catalog, string $sku, string $error, ?array $details, ?string $text = null): void
    {
        $this->failures[] = [
            'catalog' => $catalog,
            'sku' => $sku,
            'error' => $error,
            'details' => $details ?? [],
            'text' => $text,
        ];
    }

    public function gitSource(string $catalog, string $sku, array $source): void
    {
        $this->gitSources[] = [
            'catalog' => $catalog,
            'sku' => $sku,
            'source' => $source,
        ];
    }

    /**
     * @param  list<string>  $attributes
     */
    public function unknown(string $catalog, string $sku, array $attributes): void
    {
        $this->unknownAttributes[] = [
            'catalog' => $catalog,
            'sku' => $sku,
            'attributes' => $attributes,
        ];
    }

    public function unknownBrand(string $catalog, string $sku, string $brand): void
    {
        $this->unknownBrands[] = [
            'catalog' => $catalog,
            'sku' => $sku,
            'brand' => $brand,
        ];
    }

    public function unsupportedModel(string $catalog, string $sku, string $url): void
    {
        $this->unsupportedModels[] = [
            'catalog' => $catalog,
            'sku' => $sku,
            'url' => $url,
        ];
    }
}
