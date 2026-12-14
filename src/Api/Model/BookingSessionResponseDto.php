<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $seriesId
 * @property-read string $advertisementId
 * @property-read string|null $title
 * @property-read string $variantId
 * @property-read string|null $variantName
 * @property-read \DateTimeImmutable $startsAt
 * @property-read \DateTimeImmutable $endsAt
 * @property-read int $seats
 * @property-read int $taken
 * @property-read int $seatsLeft
 * @property-read string $status
 * @property-read list<string> $resourceIds
 * @property-read string|null $organizationId
 */
final class BookingSessionResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'startsAt' => \DateTimeImmutable::class,
        'endsAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     seriesId: string,
     *     advertisementId: string,
     *     title?: string,
     *     variantId: string,
     *     variantName?: string,
     *     startsAt: string,
     *     endsAt: string,
     *     seats: int,
     *     taken: int,
     *     seatsLeft: int,
     *     status: string,
     *     resourceIds: list<string>,
     *     organizationId?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
