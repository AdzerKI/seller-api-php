<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $name
 * @property-read float|null $price
 * @property-read string|null $priceUnit
 * @property-read float|null $quantity Остаток варианта на момент quantityAt позиции, без него у всех вариантов продаётся остаток позиции
 * @property-read bool|null $stockTracked false — вариант без учёта остатка: в наличии до снятия, quantity не читается; присланное позже quantity возвращает учёт
 * @property-read array<string, string>|null $attributes
 * @property-read bool|null $includes3dModel
 * @property-read list<string>|null $fileUrls
 * @property-read list<string>|null $fileIds
 * @property-read int|null $updateMonths
 * @property-read string|null $imageFileId
 * @property-read string|null $imageUrl
 */
final class SellerCatalogVariantDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     name: string,
     *     price?: float,
     *     priceUnit?: string,
     *     quantity?: float,
     *     stockTracked?: bool,
     *     attributes?: array<string, string>,
     *     includes3dModel?: bool,
     *     fileUrls?: list<string>,
     *     fileIds?: list<string>,
     *     updateMonths?: int,
     *     imageFileId?: string,
     *     imageUrl?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
