<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $title
 * @property-read string|null $description
 * @property-read int $bundleDiscountPercent
 * @property-read string $status
 * @property-read list<\Opotopo\SellerApi\Api\Model\BundleItemResponseDto> $items
 * @property-read float $totalPrice
 * @property-read float $discountedPrice
 * @property-read string|null $review
 * @property-read string|null $rejectionType
 * @property-read string|null $rejectionNote
 * @property-read string|null $rejectionNoteEn
 * @property-read \DateTimeImmutable $createdAt
 * @property-read \DateTimeImmutable $updatedAt
 */
final class BundleDetailResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'items' => [\Opotopo\SellerApi\Api\Model\BundleItemResponseDto::class],
        'createdAt' => \DateTimeImmutable::class,
        'updatedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     title: string,
     *     description?: string,
     *     bundleDiscountPercent: int,
     *     status: string,
     *     items: list<\Opotopo\SellerApi\Api\Model\BundleItemResponseDto>,
     *     totalPrice: float,
     *     discountedPrice: float,
     *     review?: string,
     *     rejectionType?: string,
     *     rejectionNote?: string,
     *     rejectionNoteEn?: string,
     *     createdAt: string,
     *     updatedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
