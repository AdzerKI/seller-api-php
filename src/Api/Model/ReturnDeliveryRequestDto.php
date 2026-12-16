<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $senderAddressId
 * @property-read string $tariffProvider
 * @property-read string $carrierKey
 * @property-read int $tariffId
 * @property-read string|null $dropOffPointId
 * @property-read string $returnUrl
 * @property-read float|null $walletAmount
 * @property-read string|null $paymentMethod
 * @property-read string|null $paymentMethodId
 */
final class ReturnDeliveryRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     senderAddressId: string,
     *     tariffProvider: string,
     *     carrierKey: string,
     *     tariffId: int,
     *     dropOffPointId?: string|null,
     *     returnUrl: string,
     *     walletAmount?: float|null,
     *     paymentMethod?: string|null,
     *     paymentMethodId?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
