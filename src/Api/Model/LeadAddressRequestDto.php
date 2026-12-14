<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $countryCode
 * @property-read int|null $divisionId
 * @property-read string $addressLine
 * @property-read string|null $postalCode
 * @property-read string|null $houseNumber
 * @property-read string|null $unit
 * @property-read float|null $latitude
 * @property-read float|null $longitude
 */
final class LeadAddressRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     countryCode: string,
     *     divisionId?: int|null,
     *     addressLine: string,
     *     postalCode?: string|null,
     *     houseNumber?: string|null,
     *     unit?: string|null,
     *     latitude?: float|null,
     *     longitude?: float|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
