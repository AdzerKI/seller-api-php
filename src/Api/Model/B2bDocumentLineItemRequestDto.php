<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $name
 * @property-read float $quantity
 * @property-read string $unit
 * @property-read float $pricePerUnit
 * @property-read bool|null $vatIncluded
 * @property-read string $vatRate
 * @property-read string|null $advertisementId
 * @property-read string|null $variantId
 * @property-read string|null $specificationLineId
 * @property-read string|null $requisitionId
 * @property-read int|null $leadTimeDays
 * @property-read list<string>|null $serials
 * @property-read string|null $subject
 */
final class B2bDocumentLineItemRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     name?: string|null,
     *     quantity: float,
     *     unit: string,
     *     pricePerUnit: float,
     *     vatIncluded?: bool|null,
     *     vatRate: string,
     *     advertisementId?: string|null,
     *     variantId?: string|null,
     *     specificationLineId?: string|null,
     *     requisitionId?: string|null,
     *     leadTimeDays?: int|null,
     *     serials?: list<string>|null,
     *     subject?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
