<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \DateTimeImmutable $startsOn
 * @property-read \DateTimeImmutable $endsOn
 * @property-read bool $closed
 */
final class BookingClosedDaysRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'startsOn' => \DateTimeImmutable::class,
        'endsOn' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     startsOn: string,
     *     endsOn: string,
     *     closed: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
