<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $fulfillmentId
 * @property-read string $orderId
 * @property-read string $status
 * @property-read \DateTimeImmutable $changedAt
 */
final class OrderFulfillmentStatusChangedWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'changedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     fulfillmentId: string,
     *     orderId: string,
     *     status: string,
     *     changedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
