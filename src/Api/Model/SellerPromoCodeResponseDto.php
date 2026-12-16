<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $code
 * @property-read string $discountType
 * @property-read string|null $categoryId
 * @property-read string|null $advertisementId
 * @property-read int $discountPercent
 * @property-read int|null $maxUses
 * @property-read int|null $maxUsesPerUser
 * @property-read int $currentUses
 * @property-read \DateTimeImmutable|null $validFrom
 * @property-read \DateTimeImmutable|null $validUntil
 * @property-read bool $isActive
 * @property-read string|null $partnerCounterpartyId
 * @property-read \DateTimeImmutable $createdAt
 */
final class SellerPromoCodeResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'validFrom' => \DateTimeImmutable::class,
        'validUntil' => \DateTimeImmutable::class,
        'createdAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     code: string,
     *     discountType: string,
     *     categoryId?: string,
     *     advertisementId?: string,
     *     discountPercent: int,
     *     maxUses?: int,
     *     maxUsesPerUser?: int,
     *     currentUses: int,
     *     validFrom?: string,
     *     validUntil?: string,
     *     isActive: bool,
     *     partnerCounterpartyId?: string,
     *     createdAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
