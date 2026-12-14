<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \DateTimeImmutable $startsAt
 * @property-read list<list<string|null>> $resourceIds
 */
final class BookingVisitMoveRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'startsAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     startsAt: string,
     *     resourceIds: list<list<string|null>>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
