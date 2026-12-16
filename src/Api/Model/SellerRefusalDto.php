<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \Opotopo\SellerApi\Api\Model\SellerWithholdingDto $refusal
 * @property-read \Opotopo\SellerApi\Api\Model\SellerWithholdingDto $defect
 * @property-read float $cancellationFee
 */
final class SellerRefusalDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'refusal' => \Opotopo\SellerApi\Api\Model\SellerWithholdingDto::class,
        'defect' => \Opotopo\SellerApi\Api\Model\SellerWithholdingDto::class,
    ];

    /**
     * @param  array{
     *     refusal: \Opotopo\SellerApi\Api\Model\SellerWithholdingDto,
     *     defect: \Opotopo\SellerApi\Api\Model\SellerWithholdingDto,
     *     cancellationFee: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
