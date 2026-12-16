<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read int|null $discountPercent
 * @property-read int|null $maxUses
 * @property-read int|null $maxUsesPerUser
 * @property-read \DateTimeImmutable|null $validFrom
 * @property-read \DateTimeImmutable|null $validUntil
 * @property-read bool|null $isActive
 */
final class SellerPromoCodeUpdateRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'validFrom' => \DateTimeImmutable::class,
        'validUntil' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     discountPercent?: int,
     *     maxUses?: int|null,
     *     maxUsesPerUser?: int|null,
     *     validFrom?: string|null,
     *     validUntil?: string|null,
     *     isActive?: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
