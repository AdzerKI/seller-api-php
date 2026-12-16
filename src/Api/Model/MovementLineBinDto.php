<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $binId
 * @property-read string|null $code
 * @property-read string|null $targetBinId
 * @property-read string|null $targetCode
 * @property-read float $quantity
 */
final class MovementLineBinDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     binId?: string,
     *     code?: string,
     *     targetBinId?: string,
     *     targetCode?: string,
     *     quantity: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
