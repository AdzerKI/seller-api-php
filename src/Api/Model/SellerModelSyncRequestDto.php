<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read list<\Opotopo\SellerApi\Api\Model\SellerModelSyncItemDto> $items
 * @property-read string $organizationId
 * @property-read string|null $defaultCategoryId
 * @property-read bool|null $publish
 */
final class SellerModelSyncRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'items' => [\Opotopo\SellerApi\Api\Model\SellerModelSyncItemDto::class],
    ];

    /**
     * @param  array{
     *     items: list<\Opotopo\SellerApi\Api\Model\SellerModelSyncItemDto>,
     *     organizationId: string,
     *     defaultCategoryId?: string|null,
     *     publish?: bool|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
