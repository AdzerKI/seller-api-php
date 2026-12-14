<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $name
 * @property-read string|null $nameEn
 * @property-read string $slug
 * @property-read string|null $description
 * @property-read string|null $descriptionEn
 * @property-read string|null $descriptionLead
 * @property-read string|null $descriptionLeadEn
 * @property-read string|null $nameShort
 * @property-read string|null $nameShortEn
 * @property-read string|null $nameSingular
 * @property-read string|null $nameSingularEn
 * @property-read string|null $nameGenitive
 * @property-read string|null $nameGenitiveEn
 * @property-read string|null $parentId
 * @property-read bool $isLeaf
 * @property-read string $rank
 * @property-read list<string> $imageFileIds
 * @property-read list<\Opotopo\SellerApi\Api\Model\PhotoDto> $images
 * @property-read \Opotopo\SellerApi\Api\Model\PhotoDto|null $inheritedImage
 * @property-read string $status
 * @property-read list<string> $offerTypes
 * @property-read list<string>|null $capabilities
 * @property-read int|null $deliveryConfirmHours
 * @property-read int|null $maxImages
 * @property-read string|null $installationCategoryId
 * @property-read string|null $installationKindKey
 * @property-read \Opotopo\SellerApi\Api\Model\ParcelDto|null $parcel
 * @property-read bool|null $fitModels
 * @property-read bool|null $returnExcluded
 * @property-read int|null $restrictionMinAge
 * @property-read string|null $kindAttributeKey
 * @property-read list<\Opotopo\SellerApi\Api\Model\CategoryKindDto> $kinds
 * @property-read list<string> $variantKeys
 * @property-read array<string, mixed>|null $metadata
 * @property-read list<\Opotopo\SellerApi\Api\Model\CategoryDto> $children
 */
final class CategoryDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'images' => [\Opotopo\SellerApi\Api\Model\PhotoDto::class],
        'inheritedImage' => \Opotopo\SellerApi\Api\Model\PhotoDto::class,
        'parcel' => \Opotopo\SellerApi\Api\Model\ParcelDto::class,
        'kinds' => [\Opotopo\SellerApi\Api\Model\CategoryKindDto::class],
        'children' => [\Opotopo\SellerApi\Api\Model\CategoryDto::class],
    ];

    /**
     * @param  array{
     *     id: string,
     *     name: string,
     *     nameEn?: string,
     *     slug: string,
     *     description?: string,
     *     descriptionEn?: string,
     *     descriptionLead?: string,
     *     descriptionLeadEn?: string,
     *     nameShort?: string,
     *     nameShortEn?: string,
     *     nameSingular?: string,
     *     nameSingularEn?: string,
     *     nameGenitive?: string,
     *     nameGenitiveEn?: string,
     *     parentId?: string,
     *     isLeaf: bool,
     *     rank: string,
     *     imageFileIds: list<string>,
     *     images: list<\Opotopo\SellerApi\Api\Model\PhotoDto>,
     *     inheritedImage?: \Opotopo\SellerApi\Api\Model\PhotoDto,
     *     status: string,
     *     offerTypes: list<string>,
     *     capabilities?: list<string>,
     *     deliveryConfirmHours?: int,
     *     maxImages?: int,
     *     installationCategoryId?: string,
     *     installationKindKey?: string,
     *     parcel?: \Opotopo\SellerApi\Api\Model\ParcelDto,
     *     fitModels?: bool,
     *     returnExcluded?: bool,
     *     restrictionMinAge?: int,
     *     kindAttributeKey?: string,
     *     kinds: list<\Opotopo\SellerApi\Api\Model\CategoryKindDto>,
     *     variantKeys: list<string>,
     *     metadata?: array<string, mixed>,
     *     children: list<\Opotopo\SellerApi\Api\Model\CategoryDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
