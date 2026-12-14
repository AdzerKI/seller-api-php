<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read list<\Opotopo\SellerApi\Api\Model\BookingVisitServiceRequestDto> $services
 * @property-read \DateTimeImmutable $from
 * @property-read \DateTimeImmutable $to
 */
final class BookingVisitPeriodRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'services' => [\Opotopo\SellerApi\Api\Model\BookingVisitServiceRequestDto::class],
        'from' => \DateTimeImmutable::class,
        'to' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     services: list<\Opotopo\SellerApi\Api\Model\BookingVisitServiceRequestDto>,
     *     from: string,
     *     to: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
