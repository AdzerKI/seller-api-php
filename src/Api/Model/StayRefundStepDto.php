<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read int $hoursBefore
 * @property-read int $refundPercent
 */
final class StayRefundStepDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     hoursBefore: int,
     *     refundPercent: int,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
