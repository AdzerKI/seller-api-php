<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $reason
 */
final class AppealDisputeRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     reason: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
