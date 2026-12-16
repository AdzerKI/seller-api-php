<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $advertisementId
 * @property-read string|null $variantId
 * @property-read \DateTimeImmutable|null $startsAt
 * @property-read string|null $sessionId
 * @property-read \Opotopo\SellerApi\Api\Model\StayDatesDto|null $stay
 * @property-read list<string|null> $resourceIds
 */
final class BookingSlotRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'startsAt' => \DateTimeImmutable::class,
        'stay' => \Opotopo\SellerApi\Api\Model\StayDatesDto::class,
    ];

    /**
     * @param  array{
     *     advertisementId: string,
     *     variantId?: string|null,
     *     startsAt?: string|null,
     *     sessionId?: string|null,
     *     stay?: \Opotopo\SellerApi\Api\Model\StayDatesDto|null,
     *     resourceIds: list<string|null>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
