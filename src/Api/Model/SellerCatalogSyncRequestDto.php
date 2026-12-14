<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read list<\Opotopo\SellerApi\Api\Model\SellerCatalogItemDto> $items
 * @property-read string|null $organizationId
 * @property-read string|null $defaultCategoryId
 * @property-read bool|null $publish
 */
final class SellerCatalogSyncRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'items' => [\Opotopo\SellerApi\Api\Model\SellerCatalogItemDto::class],
    ];

    /**
     * @param  array{
     *     items: list<\Opotopo\SellerApi\Api\Model\SellerCatalogItemDto>,
     *     organizationId?: string|null,
     *     defaultCategoryId?: string|null,
     *     publish?: bool|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
