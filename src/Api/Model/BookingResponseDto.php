<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $advertisementId
 * @property-read string $title
 * @property-read string|null $variantId
 * @property-read string|null $variantName
 * @property-read \DateTimeImmutable $startsAt
 * @property-read \DateTimeImmutable $endsAt
 * @property-read \Opotopo\SellerApi\Api\Model\BookingStay|null $stay
 * @property-read string $status
 * @property-read \DateTimeImmutable|null $expiresAt
 * @property-read \DateTimeImmutable|null $changeableUntil
 * @property-read int|null $refundPercent
 * @property-read string|null $guestKey
 * @property-read list<string> $resourceIds
 * @property-read string|null $contactName
 * @property-read string|null $contactPhone
 * @property-read string|null $organizationId
 * @property-read string|null $fulfillmentId
 * @property-read string|null $passVariantId
 * @property-read string|null $visitId
 * @property-read list<\Opotopo\SellerApi\Api\Model\BookingVisitLineResponseDto> $visit
 * @property-read bool $restDue
 * @property-read float|null $depositHeld
 * @property-read string $source
 * @property-read string|null $sourcePage
 */
final class BookingResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'startsAt' => \DateTimeImmutable::class,
        'endsAt' => \DateTimeImmutable::class,
        'stay' => \Opotopo\SellerApi\Api\Model\BookingStay::class,
        'expiresAt' => \DateTimeImmutable::class,
        'changeableUntil' => \DateTimeImmutable::class,
        'visit' => [\Opotopo\SellerApi\Api\Model\BookingVisitLineResponseDto::class],
    ];

    /**
     * @param  array{
     *     id: string,
     *     advertisementId: string,
     *     title: string,
     *     variantId?: string,
     *     variantName?: string,
     *     startsAt: string,
     *     endsAt: string,
     *     stay?: \Opotopo\SellerApi\Api\Model\BookingStay,
     *     status: string,
     *     expiresAt?: string,
     *     changeableUntil?: string,
     *     refundPercent?: int,
     *     guestKey?: string,
     *     resourceIds: list<string>,
     *     contactName?: string,
     *     contactPhone?: string,
     *     organizationId?: string,
     *     fulfillmentId?: string,
     *     passVariantId?: string,
     *     visitId?: string,
     *     visit: list<\Opotopo\SellerApi\Api\Model\BookingVisitLineResponseDto>,
     *     restDue: bool,
     *     depositHeld?: float,
     *     source: string,
     *     sourcePage?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
