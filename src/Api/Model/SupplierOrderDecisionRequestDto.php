<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $decision
 * @property-read \DateTimeImmutable|null $deliveryDate
 * @property-read string|null $reason
 */
final class SupplierOrderDecisionRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'deliveryDate' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     decision: string,
     *     deliveryDate?: string|null,
     *     reason?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
