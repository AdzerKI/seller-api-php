<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read int $advertisementNumber
 * @property-read string $key
 */
final class LicenseKeyVerifyRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     advertisementNumber: int,
     *     key: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
