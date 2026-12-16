<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $discountType
 * @property-read string|null $categoryId
 * @property-read string|null $advertisementId
 * @property-read int $discountPercent
 * @property-read \DateTimeImmutable|null $validFrom
 * @property-read \DateTimeImmutable|null $validUntil
 * @property-read \DateTimeImmutable $createdAt
 */
final class SellerDiscountResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'validFrom' => \DateTimeImmutable::class,
        'validUntil' => \DateTimeImmutable::class,
        'createdAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     discountType: string,
     *     categoryId?: string,
     *     advertisementId?: string,
     *     discountPercent: int,
     *     validFrom?: string,
     *     validUntil?: string,
     *     createdAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
