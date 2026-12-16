<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $carrierCounterpartyId
 * @property-read string|null $driverName
 * @property-read string|null $driverPhone
 * @property-read string|null $vehicleNumber
 * @property-read string|null $vehicleModel
 * @property-read string|null $carrierWaybillNumber
 * @property-read \Opotopo\SellerApi\Api\Model\B2bWaybillPoint $loading
 * @property-read \Opotopo\SellerApi\Api\Model\B2bWaybillPoint $unloading
 * @property-read int|null $packageCount
 * @property-read float|null $grossWeightKg
 */
final class B2bWaybillDetails extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'loading' => \Opotopo\SellerApi\Api\Model\B2bWaybillPoint::class,
        'unloading' => \Opotopo\SellerApi\Api\Model\B2bWaybillPoint::class,
    ];

    /**
     * @param  array{
     *     carrierCounterpartyId: string,
     *     driverName?: string,
     *     driverPhone?: string,
     *     vehicleNumber?: string,
     *     vehicleModel?: string,
     *     carrierWaybillNumber?: string,
     *     loading: \Opotopo\SellerApi\Api\Model\B2bWaybillPoint,
     *     unloading: \Opotopo\SellerApi\Api\Model\B2bWaybillPoint,
     *     packageCount?: int,
     *     grossWeightKg?: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
