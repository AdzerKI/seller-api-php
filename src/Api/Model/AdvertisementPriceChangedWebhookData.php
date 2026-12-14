<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $advertisementId
 * @property-read int $advertisementNumber
 * @property-read float $oldPrice
 * @property-read float|null $newPrice
 * @property-read \DateTimeImmutable $changedAt
 */
final class AdvertisementPriceChangedWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'changedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     advertisementId: string,
     *     advertisementNumber: int,
     *     oldPrice: float,
     *     newPrice?: float,
     *     changedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
