<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $purchaseId
 * @property-read string $orderId
 * @property-read string|null $fulfillmentId
 * @property-read string $advertisementId
 * @property-read int|null $advertisementNumber
 * @property-read string|null $variantId
 * @property-read float $quantity
 * @property-read float $amount
 * @property-read string $delivery
 * @property-read \DateTimeImmutable $purchasedAt
 */
final class OrderPurchaseCreatedWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'purchasedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     purchaseId: string,
     *     orderId: string,
     *     fulfillmentId?: string,
     *     advertisementId: string,
     *     advertisementNumber?: int,
     *     variantId?: string,
     *     quantity: float,
     *     amount: float,
     *     delivery: string,
     *     purchasedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
