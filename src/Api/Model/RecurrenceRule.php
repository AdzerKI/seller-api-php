<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $frequency
 * @property-read int|null $interval
 * @property-read list<string>|null $weekDays
 * @property-read int|null $monthDay
 * @property-read \DateTimeImmutable|null $until
 * @property-read int|null $count
 */
final class RecurrenceRule extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'until' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     frequency: string,
     *     interval?: int,
     *     weekDays?: list<string>,
     *     monthDay?: int,
     *     until?: string,
     *     count?: int,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
