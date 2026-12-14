<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read float $x
 * @property-read float $y
 * @property-read float $width
 * @property-read float $height
 * @property-read int|null $rotationDeg
 * @property-read bool|null $mirrored
 */
final class ImageCropDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     x: float,
     *     y: float,
     *     width: float,
     *     height: float,
     *     rotationDeg?: int,
     *     mirrored?: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
