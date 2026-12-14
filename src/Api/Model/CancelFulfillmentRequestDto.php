<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $reason
 */
final class CancelFulfillmentRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     reason?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
