<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $lineId
 * @property-read float $quantity
 */
final class DispatchPlaceLineDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     lineId: string,
     *     quantity: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
