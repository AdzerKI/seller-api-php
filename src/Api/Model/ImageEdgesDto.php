<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $left
 * @property-read string $right
 * @property-read string $top
 * @property-read string $bottom
 */
final class ImageEdgesDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     left: string,
     *     right: string,
     *     top: string,
     *     bottom: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
