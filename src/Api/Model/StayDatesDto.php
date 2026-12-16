<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \DateTimeImmutable $startsOn
 * @property-read \DateTimeImmutable $endsOn
 * @property-read int $guests
 */
final class StayDatesDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'startsOn' => \DateTimeImmutable::class,
        'endsOn' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     startsOn: string,
     *     endsOn: string,
     *     guests: int,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
