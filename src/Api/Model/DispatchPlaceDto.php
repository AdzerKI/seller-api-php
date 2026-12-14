<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \Opotopo\SellerApi\Api\Model\ParcelDto $parcel
 * @property-read list<\Opotopo\SellerApi\Api\Model\DispatchPlaceLineDto> $lines
 */
final class DispatchPlaceDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'parcel' => \Opotopo\SellerApi\Api\Model\ParcelDto::class,
        'lines' => [\Opotopo\SellerApi\Api\Model\DispatchPlaceLineDto::class],
    ];

    /**
     * @param  array{
     *     parcel: \Opotopo\SellerApi\Api\Model\ParcelDto,
     *     lines: list<\Opotopo\SellerApi\Api\Model\DispatchPlaceLineDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
