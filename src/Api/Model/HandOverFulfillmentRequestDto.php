<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $pickupCode
 */
final class HandOverFulfillmentRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     pickupCode: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
