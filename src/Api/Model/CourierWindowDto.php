<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \DateTimeImmutable $date
 * @property-read string $from
 * @property-read string $to
 */
final class CourierWindowDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'date' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     date: string,
     *     from: string,
     *     to: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
