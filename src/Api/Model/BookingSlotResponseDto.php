<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \DateTimeImmutable $startsAt
 * @property-read \DateTimeImmutable $endsAt
 * @property-read list<list<string>> $resourceIds
 * @property-read string|null $sessionId
 * @property-read int|null $seatsLeft
 * @property-read bool $series
 */
final class BookingSlotResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'startsAt' => \DateTimeImmutable::class,
        'endsAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     startsAt: string,
     *     endsAt: string,
     *     resourceIds: list<list<string>>,
     *     sessionId?: string,
     *     seatsLeft?: int,
     *     series: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
