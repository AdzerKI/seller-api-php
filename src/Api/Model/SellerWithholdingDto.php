<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read float $delivery
 * @property-read float $acquiringFee
 */
final class SellerWithholdingDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     delivery: float,
     *     acquiringFee: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
