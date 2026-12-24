<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $provider
 * @property-read string $carrierKey
 * @property-read int $tariffId
 */
final class DispatchContractTariffDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     provider: string,
     *     carrierKey: string,
     *     tariffId: int,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
