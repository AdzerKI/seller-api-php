<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read float $minOrderAmount
 * @property-read int $minOrderDiscountPercent
 * @property-read \DateTimeImmutable|null $validFrom
 * @property-read \DateTimeImmutable|null $validUntil
 * @property-read bool $active
 * @property-read \DateTimeImmutable $createdAt
 * @property-read \DateTimeImmutable $updatedAt
 */
final class CartDiscountResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'validFrom' => \DateTimeImmutable::class,
        'validUntil' => \DateTimeImmutable::class,
        'createdAt' => \DateTimeImmutable::class,
        'updatedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     minOrderAmount: float,
     *     minOrderDiscountPercent: int,
     *     validFrom?: string,
     *     validUntil?: string,
     *     active: bool,
     *     createdAt: string,
     *     updatedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
