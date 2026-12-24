<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $sku
 * @property-read string|null $advertisementId
 * @property-read int|null $publicNumber
 * @property-read bool $created
 * @property-read string|null $error
 * @property-read array<string, mixed>|null $errorDetails Поля отказа: что именно не приняла площадка
 * @property-read list<string>|null $unknownAttributes Характеристики позиции и вариантов, которых у категории нет: значения не записаны
 * @property-read string|null $unknownBrand Бренд позиции, который не записан: у категории нет характеристики бренда либо такого значения в её словаре
 * @property-read \Opotopo\SellerApi\Api\Model\PackageGitSourceDto|null $packageGitSource
 */
final class SellerCatalogSyncResultDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'packageGitSource' => \Opotopo\SellerApi\Api\Model\PackageGitSourceDto::class,
    ];

    /**
     * @param  array{
     *     sku?: string,
     *     advertisementId?: string,
     *     publicNumber?: int,
     *     created: bool,
     *     error?: string,
     *     errorDetails?: array<string, mixed>,
     *     unknownAttributes?: list<string>,
     *     unknownBrand?: string,
     *     packageGitSource?: \Opotopo\SellerApi\Api\Model\PackageGitSourceDto,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
