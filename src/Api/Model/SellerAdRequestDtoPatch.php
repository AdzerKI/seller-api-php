<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $title
 * @property-read string|null $description
 * @property-read float|null $price
 * @property-read string|null $priceUnit
 * @property-read string|null $categoryId
 * @property-read string|null $offerType
 */
final class SellerAdRequestDtoPatch extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     title?: string,
     *     description?: string|null,
     *     price?: float|null,
     *     priceUnit?: string|null,
     *     categoryId?: string,
     *     offerType?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
