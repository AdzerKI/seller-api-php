<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $mask
 * @property-read \DateTimeImmutable|null $replacedAt
 */
final class DataDeliveryMaskDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'replacedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     mask: string,
     *     replacedAt?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
