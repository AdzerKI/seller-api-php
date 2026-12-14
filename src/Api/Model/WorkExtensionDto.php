<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \DateTimeImmutable $dueAt
 * @property-read bool $sellerSide
 */
final class WorkExtensionDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'dueAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     dueAt: string,
     *     sellerSide: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
