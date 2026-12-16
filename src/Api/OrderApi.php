<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class OrderApi
{
    public const FULFILLMENT_CANCEL = '/rest/v1/order/seller/fulfillments/{id}/cancel';

    public const FULFILLMENT_DELIVER_DATA = '/rest/v1/order/seller/fulfillments/{id}/data-deliveries';

    public const FULFILLMENT_DISPATCH = '/rest/v1/order/seller/fulfillments/{id}/dispatch';

    public const FULFILLMENT_DROP_OFF_POINTS = '/rest/v1/order/seller/fulfillments/{id}/drop-off-points';

    public const FULFILLMENT_EXPORT_GET = '/rest/v1/order/seller/fulfillment-exports/{id}';

    public const FULFILLMENT_EXPORT_REQUEST = '/rest/v1/order/seller/fulfillment-exports';

    public const FULFILLMENT_GET_BY_ID = '/rest/v1/order/seller/fulfillments/{id}';

    public const FULFILLMENT_HAND_OVER = '/rest/v1/order/seller/fulfillments/{id}/hand-over';

    public const FULFILLMENT_LIST = '/rest/v1/order/seller/fulfillments';

    public const LICENSE_KEY_VERIFY = '/rest/v1/order/public/license-keys/verify';

    public const PROMOTION_ADD_SELLER_BUNDLE_ITEM = '/rest/v1/order/seller/bundles/{id}/items';

    public const PROMOTION_ARCHIVE_SELLER_BUNDLE = '/rest/v1/order/seller/bundles/{id}/archive';

    public const PROMOTION_CREATE_SELLER_BUNDLE = '/rest/v1/order/seller/bundles';

    public const PROMOTION_CREATE_SELLER_PROMO_CODE = '/rest/v1/order/seller/promo-codes';

    public const PROMOTION_DELETE_CART_RULE = '/rest/v1/order/seller/discounts/cart';

    public const PROMOTION_DELETE_SELLER_BUNDLE = '/rest/v1/order/seller/bundles/{id}';

    public const PROMOTION_DELETE_SELLER_BUNDLE_ITEM = '/rest/v1/order/seller/bundles/{id}/items/{advertisementId}';

    public const PROMOTION_DELETE_SELLER_PROMO_CODE = '/rest/v1/order/seller/promo-codes/{id}';

    public const PROMOTION_GET_CART_RULE = '/rest/v1/order/seller/discounts/cart';

    public const PROMOTION_GET_SELLER_BUNDLE = '/rest/v1/order/seller/bundles/{id}';

    public const PROMOTION_LIST_PROMO_CODES = '/rest/v1/order/seller/promo-codes';

    public const PROMOTION_LIST_SELLER_BUNDLES = '/rest/v1/order/seller/bundles';

    public const PROMOTION_PATCH_SELLER_BUNDLE = '/rest/v1/order/seller/bundles/{id}';

    public const PROMOTION_PATCH_SELLER_PROMO_CODE = '/rest/v1/order/seller/promo-codes/{id}';

    public const PROMOTION_PUBLISH_SELLER_BUNDLE = '/rest/v1/order/seller/bundles/{id}/publish';

    public const PROMOTION_PUT_CART_RULE = '/rest/v1/order/seller/discounts/cart';

    public const RETURN_DECIDE_SELLER_RETURN = '/rest/v1/order/seller/returns/{id}/decision';

    public const RETURN_LIST_RETURNS = '/rest/v1/order/seller/returns';

    public const SANDBOX_ORDER_ACT_ON_SANDBOX_ORDER = '/rest/v1/order/seller/sandbox/orders/{id}/actions';

    public const SANDBOX_ORDER_CREATE_SANDBOX_ORDER = '/rest/v1/order/seller/sandbox/orders';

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
     * Состояние выгрузки заказов и ссылка на файл
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function fulfillmentExportGet(
        string $id,
    ): \Opotopo\SellerApi\Api\Model\SellerExportResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerExportResponseDto($this->client->json(
            'GET',
            self::FULFILLMENT_EXPORT_GET,
            path: ['id' => $id],
        ));
    }

    /**
     * Выгрузить заказы продавца файлом JSON Lines
     *
     * @param  \Opotopo\SellerApi\Api\Model\FulfillmentExportRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function fulfillmentExportRequest(
        \Opotopo\SellerApi\Api\Model\FulfillmentExportRequestDto $request,
    ): \Opotopo\SellerApi\Api\Model\SellerExportResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerExportResponseDto($this->client->json(
            'POST',
            self::FULFILLMENT_EXPORT_REQUEST,
            body: $request,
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
     * @param  \DateTimeInterface|null  $from
     * @param  \DateTimeInterface|null  $to
     * @param  list<string>|null  $status
     * @param  int|null  $page
     * @param  int|null  $size
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function fulfillmentList(
        ?string $organizationId = null,
        ?\DateTimeInterface $from = null,
        ?\DateTimeInterface $to = null,
        ?array $status = null,
        ?int $page = null,
        ?int $size = null,
    ): \Opotopo\SellerApi\Api\Model\PageResponseDtoFulfillmentResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PageResponseDtoFulfillmentResponseDto($this->client->json(
            'GET',
            self::FULFILLMENT_LIST,
            query: [
                'organizationId' => $organizationId,
                'from' => SellerApiClient::instant($from),
                'to' => SellerApiClient::instant($to),
                'status' => $status,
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

    /**
     * Добавить объявление в неопубликованный комплект
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\AddBundleItemRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function promotionAddSellerBundleItem(
        string $id,
        \Opotopo\SellerApi\Api\Model\AddBundleItemRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\BundleDetailResponseDto {
        return new \Opotopo\SellerApi\Api\Model\BundleDetailResponseDto($this->client->json(
            'POST',
            self::PROMOTION_ADD_SELLER_BUNDLE_ITEM,
            path: ['id' => $id],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Убрать комплект в архив
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function promotionArchiveSellerBundle(
        string $id,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\BundleDetailResponseDto {
        return new \Opotopo\SellerApi\Api\Model\BundleDetailResponseDto($this->client->json(
            'POST',
            self::PROMOTION_ARCHIVE_SELLER_BUNDLE,
            path: ['id' => $id],
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Завести комплект черновиком
     *
     * @param  \Opotopo\SellerApi\Api\Model\CreateBundleRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function promotionCreateSellerBundle(
        \Opotopo\SellerApi\Api\Model\CreateBundleRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\BundleDetailResponseDto {
        return new \Opotopo\SellerApi\Api\Model\BundleDetailResponseDto($this->client->json(
            'POST',
            self::PROMOTION_CREATE_SELLER_BUNDLE,
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Завести промокод
     *
     * @param  \Opotopo\SellerApi\Api\Model\SellerPromoCodeCreateRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function promotionCreateSellerPromoCode(
        \Opotopo\SellerApi\Api\Model\SellerPromoCodeCreateRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\SellerPromoCodeResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerPromoCodeResponseDto($this->client->json(
            'POST',
            self::PROMOTION_CREATE_SELLER_PROMO_CODE,
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Снять скидку на корзину
     *
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function promotionDeleteCartRule(
    ): void {
        $this->client->json(
            'DELETE',
            self::PROMOTION_DELETE_CART_RULE,
        );
    }

    /**
     * Удалить комплект
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function promotionDeleteSellerBundle(
        string $id,
    ): void {
        $this->client->json(
            'DELETE',
            self::PROMOTION_DELETE_SELLER_BUNDLE,
            path: ['id' => $id],
        );
    }

    /**
     * Убрать объявление из неопубликованного комплекта
     *
     * @param  string  $id
     * @param  string  $advertisementId
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function promotionDeleteSellerBundleItem(
        string $id,
        string $advertisementId,
    ): void {
        $this->client->json(
            'DELETE',
            self::PROMOTION_DELETE_SELLER_BUNDLE_ITEM,
            path: ['id' => $id, 'advertisementId' => $advertisementId],
        );
    }

    /**
     * Удалить промокод
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function promotionDeleteSellerPromoCode(
        string $id,
    ): void {
        $this->client->json(
            'DELETE',
            self::PROMOTION_DELETE_SELLER_PROMO_CODE,
            path: ['id' => $id],
        );
    }

    /**
     * Скидка на корзину владельца ключа
     *
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function promotionGetCartRule(
    ): \Opotopo\SellerApi\Api\Model\CartDiscountResponseDto {
        return new \Opotopo\SellerApi\Api\Model\CartDiscountResponseDto($this->client->json(
            'GET',
            self::PROMOTION_GET_CART_RULE,
        ));
    }

    /**
     * Комплект с составом
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function promotionGetSellerBundle(
        string $id,
    ): \Opotopo\SellerApi\Api\Model\BundleDetailResponseDto {
        return new \Opotopo\SellerApi\Api\Model\BundleDetailResponseDto($this->client->json(
            'GET',
            self::PROMOTION_GET_SELLER_BUNDLE,
            path: ['id' => $id],
        ));
    }

    /**
     * Промокоды владельца ключа
     *
     * @return list<Model\SellerPromoCodeResponseDto>
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function promotionListPromoCodes(
    ): array {
        return Model\SellerPromoCodeResponseDto::list($this->client->json(
            'GET',
            self::PROMOTION_LIST_PROMO_CODES,
        ));
    }

    /**
     * Комплекты владельца ключа
     *
     * @return list<Model\BundleResponseDto>
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function promotionListSellerBundles(
    ): array {
        return Model\BundleResponseDto::list($this->client->json(
            'GET',
            self::PROMOTION_LIST_SELLER_BUNDLES,
        ));
    }

    /**
     * Изменить комплект; скидка опубликованного неизменна
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\UpdateBundleRequestDto|null  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function promotionPatchSellerBundle(
        string $id,
        ?\Opotopo\SellerApi\Api\Model\UpdateBundleRequestDto $request = null,
    ): \Opotopo\SellerApi\Api\Model\BundleDetailResponseDto {
        return new \Opotopo\SellerApi\Api\Model\BundleDetailResponseDto($this->client->json(
            'PATCH',
            self::PROMOTION_PATCH_SELLER_BUNDLE,
            path: ['id' => $id],
            body: $request,
        ));
    }

    /**
     * Изменить промокод
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\SellerPromoCodeUpdateRequestDto|null  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function promotionPatchSellerPromoCode(
        string $id,
        ?\Opotopo\SellerApi\Api\Model\SellerPromoCodeUpdateRequestDto $request = null,
    ): \Opotopo\SellerApi\Api\Model\SellerPromoCodeResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SellerPromoCodeResponseDto($this->client->json(
            'PATCH',
            self::PROMOTION_PATCH_SELLER_PROMO_CODE,
            path: ['id' => $id],
            body: $request,
        ));
    }

    /**
     * Опубликовать комплект
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function promotionPublishSellerBundle(
        string $id,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\BundleDetailResponseDto {
        return new \Opotopo\SellerApi\Api\Model\BundleDetailResponseDto($this->client->json(
            'POST',
            self::PROMOTION_PUBLISH_SELLER_BUNDLE,
            path: ['id' => $id],
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Назначить скидку на корзину
     *
     * @param  \Opotopo\SellerApi\Api\Model\SetCartDiscountRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function promotionPutCartRule(
        \Opotopo\SellerApi\Api\Model\SetCartDiscountRequestDto $request,
    ): \Opotopo\SellerApi\Api\Model\CartDiscountResponseDto {
        return new \Opotopo\SellerApi\Api\Model\CartDiscountResponseDto($this->client->json(
            'PUT',
            self::PROMOTION_PUT_CART_RULE,
            body: $request,
        ));
    }

    /**
     * Принять либо отклонить возврат после проверки: отклонение — с причиной и фото бакета ORDER_EVIDENCE
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\ReturnDecisionRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function returnDecideSellerReturn(
        string $id,
        \Opotopo\SellerApi\Api\Model\ReturnDecisionRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\FulfillmentReturnResponseDto {
        return new \Opotopo\SellerApi\Api\Model\FulfillmentReturnResponseDto($this->client->json(
            'POST',
            self::RETURN_DECIDE_SELLER_RETURN,
            path: ['id' => $id],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Заявки возврата по заказам продавца статусами и периодом заведения
     *
     * @param  string|null  $organizationId
     * @param  \DateTimeInterface|null  $from
     * @param  \DateTimeInterface|null  $to
     * @param  list<string>|null  $status
     * @param  int|null  $page
     * @param  int|null  $size
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function returnListReturns(
        ?string $organizationId = null,
        ?\DateTimeInterface $from = null,
        ?\DateTimeInterface $to = null,
        ?array $status = null,
        ?int $page = null,
        ?int $size = null,
    ): \Opotopo\SellerApi\Api\Model\PageResponseDtoFulfillmentReturnResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PageResponseDtoFulfillmentReturnResponseDto($this->client->json(
            'GET',
            self::RETURN_LIST_RETURNS,
            query: [
                'organizationId' => $organizationId,
                'from' => SellerApiClient::instant($from),
                'to' => SellerApiClient::instant($to),
                'status' => $status,
                'page' => $page,
                'size' => $size,
            ],
        ));
    }

    /**
     * Действие покупателя по тестовому заказу: получение, отмена, возврат либо спор
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\SandboxOrderActionRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function sandboxOrderActOnSandboxOrder(
        string $id,
        \Opotopo\SellerApi\Api\Model\SandboxOrderActionRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\SandboxOrderResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SandboxOrderResponseDto($this->client->json(
            'POST',
            self::SANDBOX_ORDER_ACT_ON_SANDBOX_ORDER,
            path: ['id' => $id],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Завести тестовый заказ своего объявления ключом песочницы
     *
     * @param  \Opotopo\SellerApi\Api\Model\SandboxOrderRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function sandboxOrderCreateSandboxOrder(
        \Opotopo\SellerApi\Api\Model\SandboxOrderRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\SandboxOrderResponseDto {
        return new \Opotopo\SellerApi\Api\Model\SandboxOrderResponseDto($this->client->json(
            'POST',
            self::SANDBOX_ORDER_CREATE_SANDBOX_ORDER,
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }
}
