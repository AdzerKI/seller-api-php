<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $advertisementId
 * @property-read string $variantId
 * @property-read string $title
 * @property-read string|null $passName
 * @property-read int|null $sessions
 * @property-read int|null $left
 * @property-read \DateTimeImmutable|null $startsAt
 * @property-read \DateTimeImmutable|null $endsAt
 * @property-read int $freezeDaysLeft
 * @property-read \DateTimeImmutable|null $frozenFrom
 * @property-read \DateTimeImmutable|null $frozenUntil
 * @property-read bool $renewable
 * @property-read string|null $timeZone
 * @property-read string|null $clientName
 * @property-read string|null $clientPhone
 * @property-read string|null $orderId
 * @property-read float|null $price
 * @property-read \DateTimeImmutable $issuedAt
 * @property-read \DateTimeImmutable|null $revokedAt
 */
final class BookingPassResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'startsAt' => \DateTimeImmutable::class,
        'endsAt' => \DateTimeImmutable::class,
        'frozenFrom' => \DateTimeImmutable::class,
        'frozenUntil' => \DateTimeImmutable::class,
        'issuedAt' => \DateTimeImmutable::class,
        'revokedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     advertisementId: string,
     *     variantId: string,
     *     title: string,
     *     passName?: string,
     *     sessions?: int,
     *     left?: int,
     *     startsAt?: string,
     *     endsAt?: string,
     *     freezeDaysLeft: int,
     *     frozenFrom?: string,
     *     frozenUntil?: string,
     *     renewable: bool,
     *     timeZone?: string,
     *     clientName?: string,
     *     clientPhone?: string,
     *     orderId?: string,
     *     price?: float,
     *     issuedAt: string,
     *     revokedAt?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
