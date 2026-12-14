<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $advertisementId
 * @property-read int $advertisementNumber
 * @property-read string|null $organizationId
 * @property-read string $categoryId
 * @property-read string|null $title
 * @property-read float|null $price
 * @property-read string $offerType
 * @property-read \DateTimeImmutable|null $publishedAt
 */
final class AdvertisementPublishedWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'publishedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     advertisementId: string,
     *     advertisementNumber: int,
     *     organizationId?: string,
     *     categoryId: string,
     *     title?: string,
     *     price?: float,
     *     offerType: string,
     *     publishedAt?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
