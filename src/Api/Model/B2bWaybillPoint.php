<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $address
 * @property-read \DateTimeImmutable|null $date
 * @property-read string|null $time
 */
final class B2bWaybillPoint extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'date' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     address: string,
     *     date?: string,
     *     time?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
