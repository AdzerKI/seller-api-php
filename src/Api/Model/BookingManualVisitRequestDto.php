<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \Opotopo\SellerApi\Api\Model\BookingVisitRequestDto $visit
 * @property-read \Opotopo\SellerApi\Api\Model\BookingContactRequestDto $contact
 */
final class BookingManualVisitRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'visit' => \Opotopo\SellerApi\Api\Model\BookingVisitRequestDto::class,
        'contact' => \Opotopo\SellerApi\Api\Model\BookingContactRequestDto::class,
    ];

    /**
     * @param  array{
     *     visit: \Opotopo\SellerApi\Api\Model\BookingVisitRequestDto,
     *     contact: \Opotopo\SellerApi\Api\Model\BookingContactRequestDto,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
