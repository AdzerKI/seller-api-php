<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $groupKey
 * @property-read string $displayName
 * @property-read string|null $displayNameEn
 * @property-read string $rank
 */
final class AttributeValueGroupDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     id: string,
     *     groupKey: string,
     *     displayName: string,
     *     displayNameEn?: string,
     *     rank: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
