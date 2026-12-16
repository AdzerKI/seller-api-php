<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $categoryId
 * @property-read int $discountPercent
 * @property-read \DateTimeImmutable|null $validFrom
 * @property-read \DateTimeImmutable|null $validUntil
 */
final class SetCategoryDiscountRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'validFrom' => \DateTimeImmutable::class,
        'validUntil' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     categoryId: string,
     *     discountPercent: int,
     *     validFrom?: string|null,
     *     validUntil?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
