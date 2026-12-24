<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $label
 * @property-read string|null $labelEn
 * @property-read mixed|null $value
 * @property-read mixed|null $valueEn
 * @property-read string|null $measureUnit
 * @property-read bool|null $maxSemantic
 * @property-read string|null $section
 * @property-read string|null $hint
 * @property-read string|null $hintEn
 * @property-read string|null $hintDetail
 * @property-read string|null $hintDetailEn
 * @property-read string|null $hintImageUrl
 * @property-read bool|null $baseConfiguration
 * @property-read bool|null $listingCard
 * @property-read string|null $semanticRole
 * @property-read list<\Opotopo\SellerApi\Api\Model\ListingValueHintDto>|null $valueHints
 * @property-read string|null $attributeType
 * @property-read \Opotopo\SellerApi\Api\Model\ListingAttributePairDto|null $pair
 */
final class ListingAttributeDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'valueHints' => [\Opotopo\SellerApi\Api\Model\ListingValueHintDto::class],
        'pair' => \Opotopo\SellerApi\Api\Model\ListingAttributePairDto::class,
    ];

    /**
     * @param  array{
     *     label: string,
     *     labelEn?: string,
     *     value: mixed|null,
     *     valueEn?: mixed|null,
     *     measureUnit?: string,
     *     maxSemantic?: bool,
     *     section?: string,
     *     hint?: string,
     *     hintEn?: string,
     *     hintDetail?: string,
     *     hintDetailEn?: string,
     *     hintImageUrl?: string,
     *     baseConfiguration?: bool,
     *     listingCard?: bool,
     *     semanticRole?: string,
     *     valueHints?: list<\Opotopo\SellerApi\Api\Model\ListingValueHintDto>,
     *     attributeType?: string,
     *     pair?: \Opotopo\SellerApi\Api\Model\ListingAttributePairDto,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
