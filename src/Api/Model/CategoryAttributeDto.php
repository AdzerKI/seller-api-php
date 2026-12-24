<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $attributeId
 * @property-read string $categoryId
 * @property-read string $attributeKey
 * @property-read string $attributeName
 * @property-read string|null $attributeNameEn
 * @property-read string $attributeType
 * @property-read string|null $measureUnit
 * @property-read string|null $bindingUnit
 * @property-read list<string>|null $inputUnits
 * @property-read bool $isRequired
 * @property-read bool $isFilterable
 * @property-read bool $isMainFilter
 * @property-read bool $isCompatibilityKey
 * @property-read bool $isInherited
 * @property-read bool $isVariantKey
 * @property-read bool $isLineAxis
 * @property-read bool $showInListing
 * @property-read string $valueLevel
 * @property-read string $rank
 * @property-read array<string, mixed>|null $validationRules
 * @property-read string|null $hint
 * @property-read string|null $hintEn
 * @property-read string|null $hintDetail
 * @property-read string|null $hintDetailEn
 * @property-read string|null $hintImageFileId
 * @property-read string|null $hintImageUrl
 * @property-read string|null $hintOverride
 * @property-read string|null $hintOverrideEn
 * @property-read string|null $hintDetailOverride
 * @property-read string|null $hintDetailOverrideEn
 * @property-read list<string>|null $applicableOfferTypes
 * @property-read array<string, mixed>|null $metadata
 * @property-read list<\Opotopo\SellerApi\Api\Model\AttributeValueDto> $attributeValues
 * @property-read list<string>|null $allowedValueKeys
 * @property-read string|null $semanticRole
 * @property-read string|null $parentAttributeKey
 * @property-read bool|null $valuesLookup
 * @property-read bool|null $valuesNarrowed
 * @property-read bool|null $kindScoped
 */
final class CategoryAttributeDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'attributeValues' => [\Opotopo\SellerApi\Api\Model\AttributeValueDto::class],
    ];

    /**
     * @param  array{
     *     id: string,
     *     attributeId: string,
     *     categoryId: string,
     *     attributeKey: string,
     *     attributeName: string,
     *     attributeNameEn?: string,
     *     attributeType: string,
     *     measureUnit?: string,
     *     bindingUnit?: string,
     *     inputUnits?: list<string>,
     *     isRequired: bool,
     *     isFilterable: bool,
     *     isMainFilter: bool,
     *     isCompatibilityKey: bool,
     *     isInherited: bool,
     *     isVariantKey: bool,
     *     isLineAxis: bool,
     *     showInListing: bool,
     *     valueLevel: string,
     *     rank: string,
     *     validationRules?: array<string, mixed>,
     *     hint?: string,
     *     hintEn?: string,
     *     hintDetail?: string,
     *     hintDetailEn?: string,
     *     hintImageFileId?: string,
     *     hintImageUrl?: string,
     *     hintOverride?: string,
     *     hintOverrideEn?: string,
     *     hintDetailOverride?: string,
     *     hintDetailOverrideEn?: string,
     *     applicableOfferTypes?: list<string>,
     *     metadata?: array<string, mixed>,
     *     attributeValues: list<\Opotopo\SellerApi\Api\Model\AttributeValueDto>,
     *     allowedValueKeys?: list<string>,
     *     semanticRole?: string,
     *     parentAttributeKey?: string,
     *     valuesLookup?: bool,
     *     valuesNarrowed?: bool,
     *     kindScoped?: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
