<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $advertisementId
 */
final class AdvertisementCreatedWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     advertisementId: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
