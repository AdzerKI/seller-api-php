<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $advertisementId
 * @property-read int $advertisementNumber
 * @property-read \DateTimeImmutable|null $archivedAt
 * @property-read \DateTimeImmutable|null $soldAt
 */
final class AdvertisementArchivedWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'archivedAt' => \DateTimeImmutable::class,
        'soldAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     advertisementId: string,
     *     advertisementNumber: int,
     *     archivedAt?: string,
     *     soldAt?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
