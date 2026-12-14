<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $title
 * @property-read string|null $description
 * @property-read string $categoryId
 * @property-read string|null $offerType
 * @property-read string|null $organizationId
 * @property-read string|null $barcode
 * @property-read string|null $barcodeType
 * @property-read string|null $sku
 * @property-read float|null $price
 * @property-read string|null $priceUnit
 * @property-read array<string, string>|null $attributes
 * @property-read list<string>|null $photoFileIds
 * @property-read string|null $locationId
 * @property-read float|null $initialQuantity
 */
final class PositionRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     title: string,
     *     description?: string|null,
     *     categoryId: string,
     *     offerType?: string|null,
     *     organizationId?: string|null,
     *     barcode?: string|null,
     *     barcodeType?: string|null,
     *     sku?: string|null,
     *     price?: float|null,
     *     priceUnit?: string|null,
     *     attributes?: array<string, string>|null,
     *     photoFileIds?: list<string>|null,
     *     locationId?: string|null,
     *     initialQuantity?: float|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
