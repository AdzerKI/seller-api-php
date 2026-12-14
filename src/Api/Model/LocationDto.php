<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read int|null $divisionId
 * @property-read string|null $countryCode
 * @property-read list<\Opotopo\SellerApi\Api\Model\BreadcrumbDto> $breadcrumbs
 * @property-read float|null $latitude
 * @property-read float|null $longitude
 * @property-read string|null $addressLine
 * @property-read string|null $postalCode
 */
final class LocationDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'breadcrumbs' => [\Opotopo\SellerApi\Api\Model\BreadcrumbDto::class],
    ];

    /**
     * @param  array{
     *     divisionId?: int,
     *     countryCode?: string,
     *     breadcrumbs: list<\Opotopo\SellerApi\Api\Model\BreadcrumbDto>,
     *     latitude?: float,
     *     longitude?: float,
     *     addressLine?: string,
     *     postalCode?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
