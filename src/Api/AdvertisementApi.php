<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class AdvertisementApi
{
    public const CREATE_AD = '/rest/v1/advertisement/seller/ads';

    public const DELETE_AD = '/rest/v1/advertisement/seller/ads/{id}';

    public const GET_AD = '/rest/v1/advertisement/seller/ads/{id}';

    public const GET_MY_ADS = '/rest/v1/advertisement/seller/ads';

    public const GET_STATS = '/rest/v1/advertisement/seller/stats';

    public const RESOLVE_CATALOG_CATEGORIES = '/rest/v1/advertisement/seller/ads/sync/categories';

    public const SYNC_CATALOG = '/rest/v1/advertisement/seller/ads/sync';

    public const UPDATE_AD = '/rest/v1/advertisement/seller/ads/{id}';

    public function __construct(private readonly SellerApiClient $client) {}

    /**
     * Создать объявление ключом Seller API
     *
     * @param  \Opotopo\SellerApi\Api\Model\SellerAdRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function createAd(
        \Opotopo\SellerApi\Api\Model\SellerAdRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\SellerAdResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerAdResponseDto($this->client->json(
            'POST',
            self::CREATE_AD,
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Удалить объявление ключом Seller API
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function deleteAd(
        string $id,
    ): void {
        $this->client->json(
            'DELETE',
            self::DELETE_AD,
            path: ['id' => $id],
        );
    }

    /**
     * Объявление ключом Seller API
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function getAd(
        string $id,
    ): \Opotopo\SellerApi\Api\Model\SellerAdResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerAdResponseDto($this->client->json(
            'GET',
            self::GET_AD,
            path: ['id' => $id],
        ));
    }

    /**
     * Свои объявления; артикул либо штрихкод резолвят одно объявление по торговому идентификатору
     *
     * @param  string|null  $sku
     * @param  string|null  $barcode
     * @param  int|null  $page
     * @param  int|null  $size
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function getMyAds(
        ?string $sku = null,
        ?string $barcode = null,
        ?int $page = null,
        ?int $size = null,
    ): \Opotopo\SellerApi\Api\Model\PageResponseDtoSellerAdResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PageResponseDtoSellerAdResponseDto($this->client->json(
            'GET',
            self::GET_MY_ADS,
            query: [
                'sku' => $sku,
                'barcode' => $barcode,
                'page' => $page,
                'size' => $size,
            ],
        ));
    }

    /**
     * Статистика своих объявлений ключом Seller API
     *
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function getStats(
    ): \Opotopo\SellerApi\Api\Model\SellerStatsResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerStatsResponseDto($this->client->json(
            'GET',
            self::GET_STATS,
        ));
    }

    /**
     * Категории строк синхронизации каталога без записи объявлений: цель загрузки файлов строки
     *
     * @param  \Opotopo\SellerApi\Api\Model\SellerCatalogSyncRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function resolveCatalogCategories(
        \Opotopo\SellerApi\Api\Model\SellerCatalogSyncRequestDto $request,
    ): \Opotopo\SellerApi\Api\Model\SellerCatalogCategoriesResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerCatalogCategoriesResponseDto($this->client->json(
            'POST',
            self::RESOLVE_CATALOG_CATEGORIES,
            body: $request,
        ));
    }

    /**
     * Синхронизация каталога: позиции сопоставляются по артикулу, ответ построчный
     *
     * @param  \Opotopo\SellerApi\Api\Model\SellerCatalogSyncRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function syncCatalog(
        \Opotopo\SellerApi\Api\Model\SellerCatalogSyncRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\SellerCatalogSyncResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerCatalogSyncResponseDto($this->client->json(
            'POST',
            self::SYNC_CATALOG,
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Правка объявления ключом Seller API
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\SellerAdRequestDtoPatch|null  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function updateAd(
        string $id,
        ?\Opotopo\SellerApi\Api\Model\SellerAdRequestDtoPatch $request = null,
    ): \Opotopo\SellerApi\Api\Model\SellerAdResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerAdResponseDto($this->client->json(
            'PATCH',
            self::UPDATE_AD,
            path: ['id' => $id],
            body: $request,
        ));
    }
}
