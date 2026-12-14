<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $brand
 * @property-read string|null $name
 * @property-read string|null $barcode
 * @property-read string|null $manufacturerCode
 * @property-read string|null $categoryId
 * @property-read string|null $categorySlug
 * @property-read array<string, string>|null $attributes
 * @property-read list<string>|null $imageUrls
 */
final class SellerModelSyncItemDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     brand?: string,
     *     name?: string,
     *     barcode?: string,
     *     manufacturerCode?: string,
     *     categoryId?: string,
     *     categorySlug?: string,
     *     attributes?: array<string, string>,
     *     imageUrls?: list<string>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
