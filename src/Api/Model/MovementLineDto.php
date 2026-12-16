<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $positionId
 * @property-read string $advertisementId
 * @property-read string|null $variantId
 * @property-read int|null $advertisementNumber
 * @property-read string|null $title
 * @property-read string|null $barcode
 * @property-read string|null $quantityUnit
 * @property-read float $quantity
 * @property-read float|null $quantityBefore
 * @property-read float|null $quantityAfter
 * @property-read float|null $receivedQuantity
 * @property-read float|null $currentQuantity
 * @property-read float|null $price
 * @property-read float|null $costPrice
 * @property-read float|null $revaluationPrice
 * @property-read float|null $previousPrice
 * @property-read string|null $writeOffReason
 * @property-read bool $output
 * @property-read bool $service
 * @property-read bool $expiryTracked
 * @property-read list<\Opotopo\SellerApi\Api\Model\LineBatchDto> $batches
 * @property-read list<\Opotopo\SellerApi\Api\Model\MovementLineBinDto> $bins
 * @property-read bool $serialTracked
 * @property-read bool $marked
 * @property-read bool $veterinary
 * @property-read list<string> $serials
 * @property-read int $serialsMissing
 * @property-read string|null $channelCodesState
 * @property-read string|null $channelCodesRejection
 */
final class MovementLineDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'batches' => [\Opotopo\SellerApi\Api\Model\LineBatchDto::class],
        'bins' => [\Opotopo\SellerApi\Api\Model\MovementLineBinDto::class],
    ];

    /**
     * @param  array{
     *     id: string,
     *     positionId: string,
     *     advertisementId: string,
     *     variantId?: string,
     *     advertisementNumber?: int,
     *     title?: string,
     *     barcode?: string,
     *     quantityUnit?: string,
     *     quantity: float,
     *     quantityBefore?: float,
     *     quantityAfter?: float,
     *     receivedQuantity?: float,
     *     currentQuantity?: float,
     *     price?: float,
     *     costPrice?: float,
     *     revaluationPrice?: float,
     *     previousPrice?: float,
     *     writeOffReason?: string,
     *     output: bool,
     *     service: bool,
     *     expiryTracked: bool,
     *     batches: list<\Opotopo\SellerApi\Api\Model\LineBatchDto>,
     *     bins: list<\Opotopo\SellerApi\Api\Model\MovementLineBinDto>,
     *     serialTracked: bool,
     *     marked: bool,
     *     veterinary: bool,
     *     serials: list<string>,
     *     serialsMissing: int,
     *     channelCodesState?: string,
     *     channelCodesRejection?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
