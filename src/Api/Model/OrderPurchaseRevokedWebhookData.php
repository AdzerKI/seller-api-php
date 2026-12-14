<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $purchaseId
 * @property-read string $orderId
 * @property-read string $advertisementId
 * @property-read \DateTimeImmutable $revokedAt
 */
final class OrderPurchaseRevokedWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'revokedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     purchaseId: string,
     *     orderId: string,
     *     advertisementId: string,
     *     revokedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
