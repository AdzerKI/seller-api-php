<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read float $amount
 * @property-read bool $actual
 */
final class RefusalDeductionDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     amount: float,
     *     actual: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
