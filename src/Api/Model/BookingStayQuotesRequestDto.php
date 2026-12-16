<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read list<string> $advertisementIds
 * @property-read \Opotopo\SellerApi\Api\Model\StayDatesDto $stay
 */
final class BookingStayQuotesRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'stay' => \Opotopo\SellerApi\Api\Model\StayDatesDto::class,
    ];

    /**
     * @param  array{
     *     advertisementIds: list<string>,
     *     stay: \Opotopo\SellerApi\Api\Model\StayDatesDto,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
