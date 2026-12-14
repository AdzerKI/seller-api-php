<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class OrderApi
{
    public const FULFILLMENT_CANCEL = '/rest/v1/order/seller/fulfillments/{id}/cancel';

    public const FULFILLMENT_DELIVER_DATA = '/rest/v1/order/seller/fulfillments/{id}/data-deliveries';

    public const FULFILLMENT_DISPATCH = '/rest/v1/order/seller/fulfillments/{id}/dispatch';

    public const FULFILLMENT_DROP_OFF_POINTS = '/rest/v1/order/seller/fulfillments/{id}/drop-off-points';

    public const FULFILLMENT_GET_BY_ID = '/rest/v1/order/seller/fulfillments/{id}';

    public const FULFILLMENT_HAND_OVER = '/rest/v1/order/seller/fulfillments/{id}/hand-over';

    public const FULFILLMENT_LIST = '/rest/v1/order/seller/fulfillments';

    public const LICENSE_KEY_VERIFY = '/rest/v1/order/public/license-keys/verify';

    public function __construct(private readonly SellerApiClient $client) {}

    /**
     * Отменить заказ с возвратом оплаты покупателю
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\CancelFulfillmentRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function fulfillmentCancel(
        string $id,
        \Opotopo\SellerApi\Api\Model\CancelFulfillmentRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\FulfillmentResponseDto {
        return new \Opotopo\SellerApi\Api\Model\FulfillmentResponseDto($this->client->json(
            'POST',
            self::FULFILLMENT_CANCEL,
            path: ['id' => $id],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Выдать данные строке покупки либо заменить выданную запись
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\DataDeliveryRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function fulfillmentDeliverData(
        string $id,
        \Opotopo\SellerApi\Api\Model\DataDeliveryRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\SellerDataDeliveryResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerDataDeliveryResponseDto($this->client->json(
            'POST',
            self::FULFILLMENT_DELIVER_DATA,
            path: ['id' => $id],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Передать заказ покупателю
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\DispatchFulfillmentRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function fulfillmentDispatch(
        string $id,
        \Opotopo\SellerApi\Api\Model\DispatchFulfillmentRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\FulfillmentResponseDto {
        return new \Opotopo\SellerApi\Api\Model\FulfillmentResponseDto($this->client->json(
            'POST',
            self::FULFILLMENT_DISPATCH,
            path: ['id' => $id],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Пункты приёма службы у адреса расчёта доставки заказа
     *
     * @param  string  $id
     * @return list<Model\CarrierPointResponseDto>
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function fulfillmentDropOffPoints(
        string $id,
    ): array {
        return Model\CarrierPointResponseDto::list($this->client->json(
            'GET',
            self::FULFILLMENT_DROP_OFF_POINTS,
            path: ['id' => $id],
        ));
    }

    /**
     * Заказ продавца
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function fulfillmentGetById(
        string $id,
    ): \Opotopo\SellerApi\Api\Model\FulfillmentResponseDto {
        return new \Opotopo\SellerApi\Api\Model\FulfillmentResponseDto($this->client->json(
            'GET',
            self::FULFILLMENT_GET_BY_ID,
            path: ['id' => $id],
        ));
    }

    /**
     * Выдать самовывоз по коду покупателя
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\HandOverFulfillmentRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function fulfillmentHandOver(
        string $id,
        \Opotopo\SellerApi\Api\Model\HandOverFulfillmentRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\FulfillmentResponseDto {
        return new \Opotopo\SellerApi\Api\Model\FulfillmentResponseDto($this->client->json(
            'POST',
            self::FULFILLMENT_HAND_OVER,
            path: ['id' => $id],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Заказы продавца статусами и периодом оформления
     *
     * @param  string|null  $organizationId
     * @param  list<string>|null  $status
     * @param  \DateTimeInterface|null  $from
     * @param  \DateTimeInterface|null  $to
     * @param  int|null  $page
     * @param  int|null  $size
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function fulfillmentList(
        ?string $organizationId = null,
        ?array $status = null,
        ?\DateTimeInterface $from = null,
        ?\DateTimeInterface $to = null,
        ?int $page = null,
        ?int $size = null,
    ): \Opotopo\SellerApi\Api\Model\PageResponseDtoFulfillmentResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PageResponseDtoFulfillmentResponseDto($this->client->json(
            'GET',
            self::FULFILLMENT_LIST,
            query: [
                'organizationId' => $organizationId,
                'status' => $status,
                'from' => SellerApiClient::instant($from),
                'to' => SellerApiClient::instant($to),
                'page' => $page,
                'size' => $size,
            ],
        ));
    }

    /**
     * Сверка ключа лицензии
     *
     * @param  \Opotopo\SellerApi\Api\Model\LicenseKeyVerifyRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function licenseKeyVerify(
        \Opotopo\SellerApi\Api\Model\LicenseKeyVerifyRequestDto $request,
    ): \Opotopo\SellerApi\Api\Model\LicenseKeyVerificationDto {
        return new \Opotopo\SellerApi\Api\Model\LicenseKeyVerificationDto($this->client->json(
            'POST',
            self::LICENSE_KEY_VERIFY,
            body: $request,
        ));
    }
}
