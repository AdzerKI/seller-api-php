<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $channel
 * @property-read string $value
 */
final class VerifiedContactDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     channel: string,
     *     value: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
