<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $bookingId
 * @property-read string $advertisementId
 * @property-read string|null $variantId
 * @property-read \DateTimeImmutable $startsAt
 * @property-read string|null $timeZone
 * @property-read \Opotopo\SellerApi\Api\Model\StayDatesDto|null $stay
 * @property-read string $actor
 */
final class BookingWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'startsAt' => \DateTimeImmutable::class,
        'stay' => \Opotopo\SellerApi\Api\Model\StayDatesDto::class,
    ];

    /**
     * @param  array{
     *     bookingId: string,
     *     advertisementId: string,
     *     variantId?: string,
     *     startsAt: string,
     *     timeZone?: string,
     *     stay?: \Opotopo\SellerApi\Api\Model\StayDatesDto,
     *     actor: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
