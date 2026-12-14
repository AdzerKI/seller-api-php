<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $kind
 * @property-read string $value
 */
final class ContactMethodDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     kind: string,
     *     value: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
