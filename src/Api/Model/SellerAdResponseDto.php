<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $id
 * @property-read string|null $title
 * @property-read string|null $status
 * @property-read float|null $price
 * @property-read \DateTimeImmutable|null $createdAt
 * @property-read \DateTimeImmutable|null $updatedAt
 */
final class SellerAdResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'createdAt' => \DateTimeImmutable::class,
        'updatedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id?: string,
     *     title?: string,
     *     status?: string,
     *     price?: float,
     *     createdAt?: string,
     *     updatedAt?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
