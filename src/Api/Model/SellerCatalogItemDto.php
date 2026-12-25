<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $sku
 * @property-read string|null $barcode
 * @property-read string|null $barcodeType
 * @property-read string|null $brand
 * @property-read string|null $manufacturerCode
 * @property-read string $title
 * @property-read string|null $description
 * @property-read string|null $categoryId
 * @property-read list<string>|null $shopCategoryPath Категория магазина: названия уровней от корня
 * @property-read string|null $offerType
 * @property-read float|null $price
 * @property-read string|null $currency
 * @property-read string|null $priceUnit
 * @property-read string|null $unit Единица цены без priceUnit: код ОКЕИ, название либо сокращение
 * @property-read float|null $quantity
 * @property-read bool|null $stockTracked false — товар без учёта остатка: в наличии до снятия, quantity не читается; присланное позже quantity возвращает учёт
 * @property-read \DateTimeImmutable|null $quantityAt Момент, на который прочитан остаток позиции и её вариантов, без него — приём запроса: продажи платформы до момента в остатке учтены, после — вычитаются
 * @property-read array<string, string>|null $attributes
 * @property-read list<string>|null $imageFileIds
 * @property-read list<string>|null $imageUrls
 * @property-read string|null $secondImageFileId
 * @property-read string|null $secondImageUrl
 * @property-read string|null $model3dUrl
 * @property-read \Opotopo\SellerApi\Api\Model\Model3dOrientationDto|null $model3dOrientation
 * @property-read \Opotopo\SellerApi\Api\Model\ParcelDto|null $parcel
 * @property-read \Opotopo\SellerApi\Api\Model\SellerProductCardDto|null $productCard
 * @property-read list<\Opotopo\SellerApi\Api\Model\SellerCatalogVariantDto>|null $variants
 * @property-read \Opotopo\SellerApi\Api\Model\RepositoryPackageDto|null $repositoryPackage
 * @property-read \Opotopo\SellerApi\Api\Model\PackageGitSourceRequestDto|null $packageGitSource
 */
final class SellerCatalogItemDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'quantityAt' => \DateTimeImmutable::class,
        'model3dOrientation' => \Opotopo\SellerApi\Api\Model\Model3dOrientationDto::class,
        'parcel' => \Opotopo\SellerApi\Api\Model\ParcelDto::class,
        'productCard' => \Opotopo\SellerApi\Api\Model\SellerProductCardDto::class,
        'variants' => [\Opotopo\SellerApi\Api\Model\SellerCatalogVariantDto::class],
        'repositoryPackage' => \Opotopo\SellerApi\Api\Model\RepositoryPackageDto::class,
        'packageGitSource' => \Opotopo\SellerApi\Api\Model\PackageGitSourceRequestDto::class,
    ];

    /**
     * @param  array{
     *     sku: string,
     *     barcode?: string,
     *     barcodeType?: string,
     *     brand?: string,
     *     manufacturerCode?: string,
     *     title: string,
     *     description?: string,
     *     categoryId?: string,
     *     shopCategoryPath?: list<string>,
     *     offerType?: string,
     *     price?: float,
     *     currency?: string,
     *     priceUnit?: string,
     *     unit?: string,
     *     quantity?: float,
     *     stockTracked?: bool,
     *     quantityAt?: string,
     *     attributes?: array<string, string>,
     *     imageFileIds?: list<string>,
     *     imageUrls?: list<string>,
     *     secondImageFileId?: string,
     *     secondImageUrl?: string,
     *     model3dUrl?: string,
     *     model3dOrientation?: \Opotopo\SellerApi\Api\Model\Model3dOrientationDto,
     *     parcel?: \Opotopo\SellerApi\Api\Model\ParcelDto,
     *     productCard?: \Opotopo\SellerApi\Api\Model\SellerProductCardDto,
     *     variants?: list<\Opotopo\SellerApi\Api\Model\SellerCatalogVariantDto>,
     *     repositoryPackage?: \Opotopo\SellerApi\Api\Model\RepositoryPackageDto,
     *     packageGitSource?: \Opotopo\SellerApi\Api\Model\PackageGitSourceRequestDto,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
