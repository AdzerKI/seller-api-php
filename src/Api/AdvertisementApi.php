<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class AdvertisementApi
{
    public const CREATE_AD = '/rest/v1/advertisement/seller/ads';

    public const DELETE_AD = '/rest/v1/advertisement/seller/ads/{id}';

    public const DISCOUNT_CREATE_CATEGORY_DISCOUNT = '/rest/v1/advertisement/seller/discounts/category';

    public const DISCOUNT_DELETE_CATEGORY_DISCOUNT = '/rest/v1/advertisement/seller/discounts/category/{categoryId}';

    public const DISCOUNT_DELETE_GLOBAL_DISCOUNT = '/rest/v1/advertisement/seller/discounts/global';

    public const DISCOUNT_DELETE_LISTING_DISCOUNT = '/rest/v1/advertisement/seller/ads/{id}/discount';

    public const DISCOUNT_GET_LISTING_DISCOUNT = '/rest/v1/advertisement/seller/ads/{id}/discount';

    public const DISCOUNT_LIST_DISCOUNTS = '/rest/v1/advertisement/seller/discounts';

    public const DISCOUNT_PUT_GLOBAL_DISCOUNT = '/rest/v1/advertisement/seller/discounts/global';

    public const DISCOUNT_PUT_LISTING_DISCOUNT = '/rest/v1/advertisement/seller/ads/{id}/discount';

    public const GET_AD = '/rest/v1/advertisement/seller/ads/{id}';

    public const GET_EXPORT = '/rest/v1/advertisement/seller/ad-exports/{id}';

    public const GET_MY_ADS = '/rest/v1/advertisement/seller/ads';

    public const GET_STATS = '/rest/v1/advertisement/seller/stats';

    public const REQUEST_EXPORT = '/rest/v1/advertisement/seller/ad-exports';

    public const RESOLVE_CATALOG_CATEGORIES = '/rest/v1/advertisement/seller/ads/sync/categories';

    public const SYNC_CATALOG = '/rest/v1/advertisement/seller/ads/sync';

    public const UPDATE_AD = '/rest/v1/advertisement/seller/ads/{id}';

    public const WRITE_PRICES = '/rest/v1/advertisement/seller/ads/prices';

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
     * Назначить скидку на категорию
     *
     * @param  \Opotopo\SellerApi\Api\Model\SetCategoryDiscountRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function discountCreateCategoryDiscount(
        \Opotopo\SellerApi\Api\Model\SetCategoryDiscountRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\SellerDiscountResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerDiscountResponseDto($this->client->json(
            'POST',
            self::DISCOUNT_CREATE_CATEGORY_DISCOUNT,
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Снять скидку на категорию
     *
     * @param  string  $categoryId
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function discountDeleteCategoryDiscount(
        string $categoryId,
    ): void {
        $this->client->json(
            'DELETE',
            self::DISCOUNT_DELETE_CATEGORY_DISCOUNT,
            path: ['categoryId' => $categoryId],
        );
    }

    /**
     * Снять общую скидку
     *
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function discountDeleteGlobalDiscount(
    ): void {
        $this->client->json(
            'DELETE',
            self::DISCOUNT_DELETE_GLOBAL_DISCOUNT,
        );
    }

    /**
     * Снять скидку с объявления
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function discountDeleteListingDiscount(
        string $id,
    ): void {
        $this->client->json(
            'DELETE',
            self::DISCOUNT_DELETE_LISTING_DISCOUNT,
            path: ['id' => $id],
        );
    }

    /**
     * Скидка на объявление
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function discountGetListingDiscount(
        string $id,
    ): \Opotopo\SellerApi\Api\Model\SellerDiscountResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerDiscountResponseDto($this->client->json(
            'GET',
            self::DISCOUNT_GET_LISTING_DISCOUNT,
            path: ['id' => $id],
        ));
    }

    /**
     * Скидки владельца ключа: общая, на категории и на объявления
     *
     * @return list<Model\SellerDiscountResponseDto>
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function discountListDiscounts(
    ): array {
        return Model\SellerDiscountResponseDto::list($this->client->json(
            'GET',
            self::DISCOUNT_LIST_DISCOUNTS,
        ));
    }

    /**
     * Назначить общую скидку
     *
     * @param  \Opotopo\SellerApi\Api\Model\SetGlobalDiscountRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function discountPutGlobalDiscount(
        \Opotopo\SellerApi\Api\Model\SetGlobalDiscountRequestDto $request,
    ): \Opotopo\SellerApi\Api\Model\SellerDiscountResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerDiscountResponseDto($this->client->json(
            'PUT',
            self::DISCOUNT_PUT_GLOBAL_DISCOUNT,
            body: $request,
        ));
    }

    /**
     * Назначить скидку на объявление
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\SetAdDiscountRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function discountPutListingDiscount(
        string $id,
        \Opotopo\SellerApi\Api\Model\SetAdDiscountRequestDto $request,
    ): \Opotopo\SellerApi\Api\Model\SellerDiscountResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerDiscountResponseDto($this->client->json(
            'PUT',
            self::DISCOUNT_PUT_LISTING_DISCOUNT,
            path: ['id' => $id],
            body: $request,
        ));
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
     * Состояние выгрузки объявлений и ссылка на файл
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function getExport(
        string $id,
    ): \Opotopo\SellerApi\Api\Model\SellerExportResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerExportResponseDto($this->client->json(
            'GET',
            self::GET_EXPORT,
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
     * Выгрузить свои объявления файлом JSON Lines
     *
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function requestExport(
    ): \Opotopo\SellerApi\Api\Model\SellerExportResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerExportResponseDto($this->client->json(
            'POST',
            self::REQUEST_EXPORT,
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

    /**
     * Цены пачкой: объявление — по идентификатору либо артикулу, новая цена опубликованного видна сразу, ответ построчный
     *
     * @param  \Opotopo\SellerApi\Api\Model\SellerPricesRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function writePrices(
        \Opotopo\SellerApi\Api\Model\SellerPricesRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\SellerPricesResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerPricesResponseDto($this->client->json(
            'POST',
            self::WRITE_PRICES,
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }
}
