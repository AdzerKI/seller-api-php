<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read int $totalAds
 * @property-read int $activeAds
 * @property-read int $totalViews
 * @property-read int $totalInquiries
 * @property-read int $totalResponses
 */
final class SellerStatsResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     totalAds: int,
     *     activeAds: int,
     *     totalViews: int,
     *     totalInquiries: int,
     *     totalResponses: int,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
