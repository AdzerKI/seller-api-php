<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $status
 * @property-read list<string> $reasons
 */
final class SellerProductCardCheckDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     status: string,
     *     reasons: list<string>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
