<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $instanceId
 */
final class UtmClaimRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     instanceId: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
