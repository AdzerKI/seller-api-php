<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $orderLineId
 * @property-read float $quantity
 */
final class FulfillmentReturnLineDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     orderLineId: string,
     *     quantity: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
