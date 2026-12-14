<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read list<string> $resourceIds
 */
final class BookingRequirementDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     resourceIds: list<string>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
