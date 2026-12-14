<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read int $id
 * @property-read array<string, string> $names
 * @property-read int|null $level
 */
final class BreadcrumbDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     id: int,
     *     names: array<string, string>,
     *     level?: int,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
