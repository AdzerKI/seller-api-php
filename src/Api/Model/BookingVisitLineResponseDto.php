<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $advertisementId
 * @property-read string|null $variantId
 * @property-read string $title
 * @property-read string|null $variantName
 * @property-read \DateTimeImmutable $startsAt
 * @property-read \DateTimeImmutable $endsAt
 */
final class BookingVisitLineResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'startsAt' => \DateTimeImmutable::class,
        'endsAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     advertisementId: string,
     *     variantId?: string,
     *     title: string,
     *     variantName?: string,
     *     startsAt: string,
     *     endsAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
