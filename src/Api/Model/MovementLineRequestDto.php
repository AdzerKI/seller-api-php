<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $positionId
 * @property-read string|null $advertisementId
 * @property-read float $quantity
 * @property-read float|null $price
 * @property-read float|null $revaluationPrice
 * @property-read string|null $writeOffReason
 * @property-read bool|null $output
 * @property-read list<\Opotopo\SellerApi\Api\Model\LineBatchDto>|null $batches
 * @property-read list<\Opotopo\SellerApi\Api\Model\LineBinRequestDto>|null $bins
 * @property-read list<string>|null $serials
 */
final class MovementLineRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'batches' => [\Opotopo\SellerApi\Api\Model\LineBatchDto::class],
        'bins' => [\Opotopo\SellerApi\Api\Model\LineBinRequestDto::class],
    ];

    /**
     * @param  array{
     *     positionId?: string|null,
     *     advertisementId?: string|null,
     *     quantity: float,
     *     price?: float|null,
     *     revaluationPrice?: float|null,
     *     writeOffReason?: string|null,
     *     output?: bool|null,
     *     batches?: list<\Opotopo\SellerApi\Api\Model\LineBatchDto>|null,
     *     bins?: list<\Opotopo\SellerApi\Api\Model\LineBinRequestDto>|null,
     *     serials?: list<string>|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
