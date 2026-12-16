<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $code
 * @property-read string $discountType
 * @property-read string|null $categoryId
 * @property-read string|null $advertisementId
 * @property-read int $discountPercent
 * @property-read int|null $maxUses
 * @property-read int|null $maxUsesPerUser
 * @property-read \DateTimeImmutable|null $validFrom
 * @property-read \DateTimeImmutable|null $validUntil
 * @property-read bool|null $isActive
 * @property-read string|null $partnerCounterpartyId
 */
final class SellerPromoCodeCreateRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'validFrom' => \DateTimeImmutable::class,
        'validUntil' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     code: string,
     *     discountType: string,
     *     categoryId?: string|null,
     *     advertisementId?: string|null,
     *     discountPercent: int,
     *     maxUses?: int|null,
     *     maxUsesPerUser?: int|null,
     *     validFrom?: string|null,
     *     validUntil?: string|null,
     *     isActive?: bool|null,
     *     partnerCounterpartyId?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
