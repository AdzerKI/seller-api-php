<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read float $minOrderAmount
 * @property-read int $minOrderDiscountPercent
 * @property-read \DateTimeImmutable|null $validFrom
 * @property-read \DateTimeImmutable|null $validUntil
 */
final class SetCartDiscountRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'validFrom' => \DateTimeImmutable::class,
        'validUntil' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     minOrderAmount: float,
     *     minOrderDiscountPercent: int,
     *     validFrom?: string|null,
     *     validUntil?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
