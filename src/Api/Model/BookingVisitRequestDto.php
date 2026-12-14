<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \DateTimeImmutable $startsAt
 * @property-read list<\Opotopo\SellerApi\Api\Model\BookingVisitItemRequestDto> $services
 */
final class BookingVisitRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'startsAt' => \DateTimeImmutable::class,
        'services' => [\Opotopo\SellerApi\Api\Model\BookingVisitItemRequestDto::class],
    ];

    /**
     * @param  array{
     *     startsAt: string,
     *     services: list<\Opotopo\SellerApi\Api\Model\BookingVisitItemRequestDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
