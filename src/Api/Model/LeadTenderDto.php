<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $platform
 * @property-read string|null $url
 * @property-read string|null $number
 * @property-read float|null $security
 */
final class LeadTenderDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     platform?: string,
     *     url?: string,
     *     number?: string,
     *     security?: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
