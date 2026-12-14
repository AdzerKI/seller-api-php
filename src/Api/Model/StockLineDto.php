<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $locationId
 * @property-read string|null $locationName
 * @property-read float $quantity
 * @property-read float $reservedQuantity
 * @property-read float $availableQuantity
 * @property-read float|null $minQuantity
 */
final class StockLineDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     locationId: string,
     *     locationName?: string,
     *     quantity: float,
     *     reservedQuantity: float,
     *     availableQuantity: float,
     *     minQuantity?: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
