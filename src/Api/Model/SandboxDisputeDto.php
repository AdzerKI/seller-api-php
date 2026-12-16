<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $reason
 * @property-read string $description
 */
final class SandboxDisputeDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     reason: string,
     *     description: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
