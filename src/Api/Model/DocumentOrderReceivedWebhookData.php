<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $orderId
 * @property-read string|null $organizationId
 * @property-read string $number
 * @property-read float $totalAmount
 * @property-read string $currency
 * @property-read \DateTimeImmutable $issuedAt
 */
final class DocumentOrderReceivedWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'issuedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     orderId: string,
     *     organizationId?: string,
     *     number: string,
     *     totalAmount: float,
     *     currency: string,
     *     issuedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
