<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class InventoryApi
{
    public const INVENTORY_CREATE_MOVEMENT = '/rest/v1/inventory/seller/movements';

    public const INVENTORY_CREATE_POSITION = '/rest/v1/inventory/seller/positions';

    public const INVENTORY_GET_POSITION = '/rest/v1/inventory/seller/positions/{id}';

    public const INVENTORY_LIST_POSITIONS = '/rest/v1/inventory/seller/positions';

    public const INVENTORY_STOCK = '/rest/v1/inventory/seller/stock';

    public function __construct(private readonly SellerApiClient $client) {}

    /**
     * Провести движение остатка ключом Seller API
     *
     * @param  \Opotopo\SellerApi\Api\Model\MovementRequestDto  $request
     * @param  string|null  $organizationId
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function inventoryCreateMovement(
        \Opotopo\SellerApi\Api\Model\MovementRequestDto $request,
        ?string $organizationId = null,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\MovementResponseDto {
        return new \Opotopo\SellerApi\Api\Model\MovementResponseDto($this->client->json(
            'POST',
            self::INVENTORY_CREATE_MOVEMENT,
            query: [
                'organizationId' => $organizationId,
            ],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Создать складскую позицию ключом Seller API
     *
     * @param  \Opotopo\SellerApi\Api\Model\PositionRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function inventoryCreatePosition(
        \Opotopo\SellerApi\Api\Model\PositionRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\PositionResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PositionResponseDto($this->client->json(
            'POST',
            self::INVENTORY_CREATE_POSITION,
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Складская позиция ключом Seller API
     *
     * @param  string  $id
     * @param  string|null  $organizationId
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function inventoryGetPosition(
        string $id,
        ?string $organizationId = null,
    ): \Opotopo\SellerApi\Api\Model\PositionResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PositionResponseDto($this->client->json(
            'GET',
            self::INVENTORY_GET_POSITION,
            path: ['id' => $id],
            query: [
                'organizationId' => $organizationId,
            ],
        ));
    }

    /**
     * Складские позиции ключом Seller API
     *
     * @param  string|null  $query
     * @param  string|null  $organizationId
     * @param  int|null  $page
     * @param  int|null  $size
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function inventoryListPositions(
        ?string $query = null,
        ?string $organizationId = null,
        ?int $page = null,
        ?int $size = null,
    ): \Opotopo\SellerApi\Api\Model\PageResponseDtoPositionResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PageResponseDtoPositionResponseDto($this->client->json(
            'GET',
            self::INVENTORY_LIST_POSITIONS,
            query: [
                'query' => $query,
                'organizationId' => $organizationId,
                'page' => $page,
                'size' => $size,
            ],
        ));
    }

    /**
     * Остатки позиции ключом Seller API
     *
     * @param  string|null  $positionId
     * @param  string|null  $advertisementId
     * @param  string|null  $organizationId
     * @return list<Model\StockLineDto>
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function inventoryStock(
        ?string $positionId = null,
        ?string $advertisementId = null,
        ?string $organizationId = null,
    ): array {
        return Model\StockLineDto::list($this->client->json(
            'GET',
            self::INVENTORY_STOCK,
            query: [
                'positionId' => $positionId,
                'advertisementId' => $advertisementId,
                'organizationId' => $organizationId,
            ],
        ));
    }
}
