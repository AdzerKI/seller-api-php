<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read int $protocolVersion
 */
final class UtmRegistrationRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     protocolVersion: int,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
