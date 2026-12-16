<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $method
 * @property-read string|null $pickupLocationId Точка самовывоза объявления
 * @property-read string|null $deliveryAddressId Адрес песочницы для доставки продавцом
 */
final class SandboxReceivingDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     method: string,
     *     pickupLocationId?: string,
     *     deliveryAddressId?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
