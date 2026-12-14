<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $valueKey
 * @property-read string $displayName
 * @property-read string|null $displayNameEn
 * @property-read string $description
 * @property-read string|null $descriptionEn
 */
final class ListingValueHintDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     valueKey: string,
     *     displayName: string,
     *     displayNameEn?: string,
     *     description: string,
     *     descriptionEn?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
