<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $paymentId
 * @property-read string|null $paymentUrl
 * @property-read string|null $qrData
 * @property-read string|null $status
 * @property-read float|null $amount
 * @property-read string|null $currency
 */
final class PaymentOrderResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     paymentId?: string,
     *     paymentUrl?: string,
     *     qrData?: string,
     *     status?: string,
     *     amount?: float,
     *     currency?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
