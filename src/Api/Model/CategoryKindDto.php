<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $key
 * @property-read string $slug
 * @property-read string $name
 * @property-read string|null $nameEn
 */
final class CategoryKindDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     key: string,
     *     slug: string,
     *     name: string,
     *     nameEn?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
