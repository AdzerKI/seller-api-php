<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $provider
 * @property-read string $externalId
 * @property-read string|null $name
 * @property-read string|null $type
 * @property-read string|null $addressLine
 * @property-read float|null $latitude
 * @property-read float|null $longitude
 * @property-read string|null $phone
 * @property-read string|null $timetable
 */
final class CarrierPointResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     provider: string,
     *     externalId: string,
     *     name?: string,
     *     type?: string,
     *     addressLine?: string,
     *     latitude?: float,
     *     longitude?: float,
     *     phone?: string,
     *     timetable?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
