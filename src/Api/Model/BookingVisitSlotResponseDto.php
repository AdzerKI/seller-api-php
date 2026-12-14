<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \DateTimeImmutable $startsAt
 * @property-read \DateTimeImmutable $endsAt
 * @property-read list<\Opotopo\SellerApi\Api\Model\BookingSlotResponseDto> $services
 */
final class BookingVisitSlotResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'startsAt' => \DateTimeImmutable::class,
        'endsAt' => \DateTimeImmutable::class,
        'services' => [\Opotopo\SellerApi\Api\Model\BookingSlotResponseDto::class],
    ];

    /**
     * @param  array{
     *     startsAt: string,
     *     endsAt: string,
     *     services: list<\Opotopo\SellerApi\Api\Model\BookingSlotResponseDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
