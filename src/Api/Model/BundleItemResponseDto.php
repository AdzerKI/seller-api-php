<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $advertisementId
 * @property-read string|null $advertisementTitle
 * @property-read float|null $price
 * @property-read string|null $thumbnailUrl
 * @property-read string $rank
 */
final class BundleItemResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     id: string,
     *     advertisementId: string,
     *     advertisementTitle?: string,
     *     price?: float,
     *     thumbnailUrl?: string,
     *     rank: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
