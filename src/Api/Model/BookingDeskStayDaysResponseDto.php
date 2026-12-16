<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read list<\Opotopo\SellerApi\Api\Model\StayNightDto> $days
 * @property-read list<\Opotopo\SellerApi\Api\Model\BookingStayUnitResponseDto> $units
 * @property-read list<\Opotopo\SellerApi\Api\Model\BookingResponseDto> $bookings
 */
final class BookingDeskStayDaysResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'days' => [\Opotopo\SellerApi\Api\Model\StayNightDto::class],
        'units' => [\Opotopo\SellerApi\Api\Model\BookingStayUnitResponseDto::class],
        'bookings' => [\Opotopo\SellerApi\Api\Model\BookingResponseDto::class],
    ];

    /**
     * @param  array{
     *     days: list<\Opotopo\SellerApi\Api\Model\StayNightDto>,
     *     units: list<\Opotopo\SellerApi\Api\Model\BookingStayUnitResponseDto>,
     *     bookings: list<\Opotopo\SellerApi\Api\Model\BookingResponseDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
