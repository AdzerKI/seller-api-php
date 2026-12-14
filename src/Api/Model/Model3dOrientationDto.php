<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read int $rollDeg
 * @property-read int $pitchDeg
 * @property-read int $yawDeg
 */
final class Model3dOrientationDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     rollDeg: int,
     *     pitchDeg: int,
     *     yawDeg: int,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
