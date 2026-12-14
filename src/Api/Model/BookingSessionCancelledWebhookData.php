<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $sessionId
 * @property-read string $advertisementId
 * @property-read string $variantId
 * @property-read \DateTimeImmutable $startsAt
 */
final class BookingSessionCancelledWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'startsAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     sessionId: string,
     *     advertisementId: string,
     *     variantId: string,
     *     startsAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
