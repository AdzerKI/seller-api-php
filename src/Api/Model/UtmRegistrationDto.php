<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $channel
 */
final class UtmRegistrationDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     channel: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
