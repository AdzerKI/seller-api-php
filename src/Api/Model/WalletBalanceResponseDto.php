<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read float $balance
 * @property-read float $money
 * @property-read array<string, float> $sources
 * @property-read float $awaiting
 * @property-read string $currency
 */
final class WalletBalanceResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     balance: float,
     *     money: float,
     *     sources: array<string, float>,
     *     awaiting: float,
     *     currency: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
