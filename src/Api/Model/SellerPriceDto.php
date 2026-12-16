<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $sku Артикул объявления, если не задан идентификатор
 * @property-read string|null $advertisementId
 * @property-read string|null $variantId Вариант цены; обязателен у объявления с несколькими вариантами
 * @property-read float $price
 */
final class SellerPriceDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     sku?: string,
     *     advertisementId?: string,
     *     variantId?: string,
     *     price: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
