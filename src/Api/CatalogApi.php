<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class CatalogApi
{
    public const CATEGORY_GET_ATTRIBUTE_VALUES = '/rest/v1/catalog/public/categories/{id}/attributes/{attributeKey}/values';

    public const CATEGORY_GET_CATEGORY_ATTRIBUTES = '/rest/v1/catalog/public/categories/{id}/attributes';

    public const CATEGORY_GET_ROOT_CATEGORIES = '/rest/v1/catalog/public/categories';

    public const MODEL_SYNC = '/rest/v1/catalog/seller/model-nodes/sync';

    public function __construct(private readonly SellerApiClient $client) {}

    /**
     * Справочные значения характеристики
     *
     * @param  string  $id
     * @param  string  $attributeKey
     * @param  string|null  $parentValueKey
     * @param  string|null  $query
     * @param  list<string>|null  $valueKeys
     * @param  int|null  $page
     * @param  int|null  $size
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function categoryGetAttributeValues(
        string $id,
        string $attributeKey,
        ?string $parentValueKey = null,
        ?string $query = null,
        ?array $valueKeys = null,
        ?int $page = null,
        ?int $size = null,
    ): \Opotopo\SellerApi\Api\Model\PageResponseDtoAttributeValueDto {
        return new \Opotopo\SellerApi\Api\Model\PageResponseDtoAttributeValueDto($this->client->json(
            'GET',
            self::CATEGORY_GET_ATTRIBUTE_VALUES,
            path: ['id' => $id, 'attributeKey' => $attributeKey],
            query: [
                'parentValueKey' => $parentValueKey,
                'query' => $query,
                'valueKeys' => $valueKeys,
                'page' => $page,
                'size' => $size,
            ],
        ));
    }

    /**
     * Характеристики категории
     *
     * @param  string  $id
     * @param  string|null  $offerType
     * @return list<Model\CategoryAttributeDto>
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function categoryGetCategoryAttributes(
        string $id,
        ?string $offerType = null,
    ): array {
        return Model\CategoryAttributeDto::list($this->client->json(
            'GET',
            self::CATEGORY_GET_CATEGORY_ATTRIBUTES,
            path: ['id' => $id],
            query: [
                'offerType' => $offerType,
            ],
        ));
    }

    /**
     * Дерево категорий
     *
     * @param  string|null  $parentId
     * @param  string|null  $offerType
     * @param  int|null  $depth
     * @return list<Model\CategoryDto>
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function categoryGetRootCategories(
        ?string $parentId = null,
        ?string $offerType = null,
        ?int $depth = null,
    ): array {
        return Model\CategoryDto::list($this->client->json(
            'GET',
            self::CATEGORY_GET_ROOT_CATEGORIES,
            query: [
                'parentId' => $parentId,
                'offerType' => $offerType,
                'depth' => $depth,
            ],
        ));
    }

    /**
     * Синхронизация каталога бренда: узлы сопоставляются штрихкодом, кодом производителя либо именем модели, ответ построчный
     *
     * @param  \Opotopo\SellerApi\Api\Model\SellerModelSyncRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function modelSync(
        \Opotopo\SellerApi\Api\Model\SellerModelSyncRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\SellerModelSyncResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerModelSyncResponseDto($this->client->json(
            'POST',
            self::MODEL_SYNC,
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }
}
