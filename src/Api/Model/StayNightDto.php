<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \DateTimeImmutable $date
 * @property-read float $nightPrice
 * @property-read int $minNights
 * @property-read int|null $maxNights
 * @property-read float|null $periodNightPrice
 * @property-read int|null $periodMinNights
 */
final class StayNightDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'date' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     date: string,
     *     nightPrice: float,
     *     minNights: int,
     *     maxNights?: int,
     *     periodNightPrice?: float,
     *     periodMinNights?: int,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
