<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $decision
 * @property-read \DateTimeImmutable|null $deliveryDate
 * @property-read string|null $reason
 * @property-read \DateTimeImmutable $decidedAt
 */
final class SupplierDecisionResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'deliveryDate' => \DateTimeImmutable::class,
        'decidedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     decision: string,
     *     deliveryDate?: string,
     *     reason?: string,
     *     decidedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
