<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $valueKey
 * @property-read string $displayName
 * @property-read string|null $displayNameEn
 * @property-read string|null $description
 * @property-read string|null $descriptionEn
 * @property-read string $rank
 * @property-read string|null $parentValueKey
 * @property-read \Opotopo\SellerApi\Api\Model\AttributeValueGroupDto|null $group
 * @property-read string|null $itemCondition
 */
final class AttributeValueDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'group' => \Opotopo\SellerApi\Api\Model\AttributeValueGroupDto::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     valueKey: string,
     *     displayName: string,
     *     displayNameEn?: string,
     *     description?: string,
     *     descriptionEn?: string,
     *     rank: string,
     *     parentValueKey?: string,
     *     group?: \Opotopo\SellerApi\Api\Model\AttributeValueGroupDto,
     *     itemCondition?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
