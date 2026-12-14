<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read int|null $durationMinutes
 * @property-read string|null $name
 * @property-read float|null $price
 * @property-read int|null $seats
 * @property-read \Opotopo\SellerApi\Api\Model\BookingPassTermsDto|null $pass
 */
final class BookingServiceVariant extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'pass' => \Opotopo\SellerApi\Api\Model\BookingPassTermsDto::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     durationMinutes?: int,
     *     name?: string,
     *     price?: float,
     *     seats?: int,
     *     pass?: \Opotopo\SellerApi\Api\Model\BookingPassTermsDto,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
