<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $number
 * @property-read \DateTimeImmutable|null $expiresOn
 * @property-read float $quantity
 */
final class LineBatchDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'expiresOn' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     number?: string,
     *     expiresOn?: string,
     *     quantity: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
