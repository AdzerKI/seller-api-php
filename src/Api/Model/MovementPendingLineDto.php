<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $name
 * @property-read string|null $barcode
 * @property-read string|null $sku
 * @property-read float $quantity
 * @property-read float|null $price
 */
final class MovementPendingLineDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     id: string,
     *     name: string,
     *     barcode?: string,
     *     sku?: string,
     *     quantity: float,
     *     price?: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
