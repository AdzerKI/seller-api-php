<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $timeZone
 * @property-read list<\Opotopo\SellerApi\Api\Model\BookingVisitSlotResponseDto> $slots
 * @property-read list<\Opotopo\SellerApi\Api\Model\BookingSlotResourceResponseDto> $resources
 * @property-read bool $prepaid
 */
final class BookingVisitSlotsResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'slots' => [\Opotopo\SellerApi\Api\Model\BookingVisitSlotResponseDto::class],
        'resources' => [\Opotopo\SellerApi\Api\Model\BookingSlotResourceResponseDto::class],
    ];

    /**
     * @param  array{
     *     timeZone: string,
     *     slots: list<\Opotopo\SellerApi\Api\Model\BookingVisitSlotResponseDto>,
     *     resources: list<\Opotopo\SellerApi\Api\Model\BookingSlotResourceResponseDto>,
     *     prepaid: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
