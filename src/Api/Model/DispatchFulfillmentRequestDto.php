<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $carrierName
 * @property-read string|null $trackingNumber
 * @property-read string|null $trackingUrl
 * @property-read string|null $senderAddressId
 * @property-read list<\Opotopo\SellerApi\Api\Model\DispatchPlaceDto>|null $places
 * @property-read string|null $dropOffPointId
 * @property-read \Opotopo\SellerApi\Api\Model\CourierWindowDto|null $courierWindow
 * @property-read \Opotopo\SellerApi\Api\Model\DispatchContractTariffDto|null $contractTariff
 */
final class DispatchFulfillmentRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'places' => [\Opotopo\SellerApi\Api\Model\DispatchPlaceDto::class],
        'courierWindow' => \Opotopo\SellerApi\Api\Model\CourierWindowDto::class,
        'contractTariff' => \Opotopo\SellerApi\Api\Model\DispatchContractTariffDto::class,
    ];

    /**
     * @param  array{
     *     carrierName?: string|null,
     *     trackingNumber?: string|null,
     *     trackingUrl?: string|null,
     *     senderAddressId?: string|null,
     *     places?: list<\Opotopo\SellerApi\Api\Model\DispatchPlaceDto>|null,
     *     dropOffPointId?: string|null,
     *     courierWindow?: \Opotopo\SellerApi\Api\Model\CourierWindowDto|null,
     *     contractTariff?: \Opotopo\SellerApi\Api\Model\DispatchContractTariffDto|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
