<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \Opotopo\SellerApi\Api\Model\CourierDayDto $day
 * @property-read \Opotopo\SellerApi\Api\Model\CourierWindowDto $proposed
 */
final class CourierDayResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'day' => \Opotopo\SellerApi\Api\Model\CourierDayDto::class,
        'proposed' => \Opotopo\SellerApi\Api\Model\CourierWindowDto::class,
    ];

    /**
     * @param  array{
     *     day: \Opotopo\SellerApi\Api\Model\CourierDayDto,
     *     proposed: \Opotopo\SellerApi\Api\Model\CourierWindowDto,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
