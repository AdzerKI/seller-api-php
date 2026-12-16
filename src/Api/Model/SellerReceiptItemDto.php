<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $name
 * @property-read float $quantity
 * @property-read string $quantityUnit
 * @property-read float $amount
 */
final class SellerReceiptItemDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     name: string,
     *     quantity: float,
     *     quantityUnit: string,
     *     amount: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
