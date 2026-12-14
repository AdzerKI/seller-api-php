<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read int $accepted
 * @property-read int $created
 * @property-read int $updated
 * @property-read int $failed
 * @property-read list<\Opotopo\SellerApi\Api\Model\SellerCatalogSyncResultDto> $results
 */
final class SellerCatalogSyncResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'results' => [\Opotopo\SellerApi\Api\Model\SellerCatalogSyncResultDto::class],
    ];

    /**
     * @param  array{
     *     accepted: int,
     *     created: int,
     *     updated: int,
     *     failed: int,
     *     results: list<\Opotopo\SellerApi\Api\Model\SellerCatalogSyncResultDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
