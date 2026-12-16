<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $kind
 * @property-read int|null $nights
 * @property-read int|null $guests
 * @property-read int|null $percent
 * @property-read float|null $nightPrice
 * @property-read float $amount
 */
final class StayQuoteLineDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     kind: string,
     *     nights?: int,
     *     guests?: int,
     *     percent?: int,
     *     nightPrice?: float,
     *     amount: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
