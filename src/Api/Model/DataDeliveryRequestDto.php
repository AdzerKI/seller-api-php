<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $value
 * @property-read string|null $replacedDeliveryId
 */
final class DataDeliveryRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     value?: string|null,
     *     replacedDeliveryId?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
