<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read int $weightGrams
 * @property-read int $lengthCm
 * @property-read int $widthCm
 * @property-read int $heightCm
 * @property-read string|null $packaging
 */
final class ParcelDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     weightGrams: int,
     *     lengthCm: int,
     *     widthCm: int,
     *     heightCm: int,
     *     packaging?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
