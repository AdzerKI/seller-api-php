<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $advertisementId
 * @property-read int|null $advertisementNumber
 * @property-read string $fileId
 * @property-read string|null $sourceUrl
 * @property-read string $rejectionType
 * @property-read string|null $scanRejection
 */
final class AdvertisementImageRejectedWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     advertisementId: string,
     *     advertisementNumber?: int,
     *     fileId: string,
     *     sourceUrl?: string,
     *     rejectionType: string,
     *     scanRejection?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
