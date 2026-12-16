<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read list<\Opotopo\SellerApi\Api\Model\SellerPriceDto> $items
 */
final class SellerPricesRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'items' => [\Opotopo\SellerApi\Api\Model\SellerPriceDto::class],
    ];

    /**
     * @param  array{
     *     items: list<\Opotopo\SellerApi\Api\Model\SellerPriceDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
