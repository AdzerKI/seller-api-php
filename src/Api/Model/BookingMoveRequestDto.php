<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \DateTimeImmutable|null $startsAt
 * @property-read list<string|null> $resourceIds
 * @property-read string|null $sessionId
 */
final class BookingMoveRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'startsAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     startsAt?: string|null,
     *     resourceIds: list<string|null>,
     *     sessionId?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
