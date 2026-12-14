<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $walletId
 * @property-read float $amount
 */
final class MovementPaymentDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     walletId: string,
     *     amount: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
