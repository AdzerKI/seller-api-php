<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $name
 * @property-read float $quantity
 * @property-read string $unit
 * @property-read float $pricePerUnit
 * @property-read float|null $grossPricePerUnit
 * @property-read string $vatRate
 * @property-read string|null $advertisementId
 * @property-read string|null $variantId
 * @property-read string|null $specificationLineId
 * @property-read string|null $requisitionId
 * @property-read int|null $leadTimeDays
 * @property-read list<string>|null $serials
 * @property-read string|null $subject
 * @property-read string|null $claimReason
 * @property-read float $amount
 * @property-read float $vatAmount
 * @property-read float $totalAmount
 */
final class B2bDocumentLineItem extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     name?: string,
     *     quantity: float,
     *     unit: string,
     *     pricePerUnit: float,
     *     grossPricePerUnit?: float,
     *     vatRate: string,
     *     advertisementId?: string,
     *     variantId?: string,
     *     specificationLineId?: string,
     *     requisitionId?: string,
     *     leadTimeDays?: int,
     *     serials?: list<string>,
     *     subject?: string,
     *     claimReason?: string,
     *     amount: float,
     *     vatAmount: float,
     *     totalAmount: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
