<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $preset
 * @property-read string $url
 * @property-read int $width
 * @property-read int $height
 */
final class FileVariantDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     preset: string,
     *     url: string,
     *     width: int,
     *     height: int,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
