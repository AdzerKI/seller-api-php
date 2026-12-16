<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $alcoholCode
 * @property-read float $unitQuantity
 */
final class EgaisProductDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     alcoholCode: string,
     *     unitQuantity: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
