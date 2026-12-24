<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $title
 * @property-read string|null $variantName
 * @property-read string|null $imageUrl
 * @property-read string|null $fulfillmentId
 */
final class DisputedPositionDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     title?: string,
     *     variantName?: string,
     *     imageUrl?: string,
     *     fulfillmentId?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
