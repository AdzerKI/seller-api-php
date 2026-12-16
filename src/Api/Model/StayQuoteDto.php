<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read int $nights
 * @property-read list<\Opotopo\SellerApi\Api\Model\StayQuoteLineDto> $lines
 * @property-read float $total
 * @property-read float|null $deposit
 */
final class StayQuoteDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'lines' => [\Opotopo\SellerApi\Api\Model\StayQuoteLineDto::class],
    ];

    /**
     * @param  array{
     *     nights: int,
     *     lines: list<\Opotopo\SellerApi\Api\Model\StayQuoteLineDto>,
     *     total: float,
     *     deposit?: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
