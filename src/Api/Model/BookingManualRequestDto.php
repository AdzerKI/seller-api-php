<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \Opotopo\SellerApi\Api\Model\BookingSlotRequestDto $slot
 * @property-read \Opotopo\SellerApi\Api\Model\BookingContactRequestDto $contact
 * @property-read string|null $passId
 */
final class BookingManualRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'slot' => \Opotopo\SellerApi\Api\Model\BookingSlotRequestDto::class,
        'contact' => \Opotopo\SellerApi\Api\Model\BookingContactRequestDto::class,
    ];

    /**
     * @param  array{
     *     slot: \Opotopo\SellerApi\Api\Model\BookingSlotRequestDto,
     *     contact: \Opotopo\SellerApi\Api\Model\BookingContactRequestDto,
     *     passId?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
