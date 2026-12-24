<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $positionId
 * @property-read string $advertisementId
 * @property-read string|null $variantId
 * @property-read int|null $advertisementNumber
 * @property-read string|null $title
 * @property-read string|null $offerType
 * @property-read string|null $categoryId
 * @property-read string|null $categoryName
 * @property-read string|null $categoryNameEn
 * @property-read string|null $organizationId
 * @property-read string|null $barcode
 * @property-read string|null $barcodeType
 * @property-read string|null $sku
 * @property-read float|null $price
 * @property-read string|null $priceUnit
 * @property-read string|null $thumbnailUrl
 * @property-read string|null $status
 * @property-read \DateTimeImmutable|null $publishedAt
 * @property-read \DateTimeImmutable|null $soldAt
 * @property-read float $totalQuantity
 * @property-read float $reservedQuantity
 * @property-read float $availableQuantity
 * @property-read float|null $minQuantity
 * @property-read bool $low
 * @property-read int|null $leadDays
 * @property-read bool $expiryTracked
 * @property-read bool $expiring
 * @property-read bool $serialTracked
 * @property-read bool $marked
 * @property-read int|null $warrantyMonths
 * @property-read bool $veterinary
 * @property-read list<\Opotopo\SellerApi\Api\Model\EgaisProductDto> $egaisProducts
 * @property-read bool $serialsMissing
 * @property-read bool $composed
 * @property-read float|null $costPrice
 * @property-read list<\Opotopo\SellerApi\Api\Model\StockLineDto> $stock
 * @property-read string|null $quantityUnit
 */
final class PositionResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'publishedAt' => \DateTimeImmutable::class,
        'soldAt' => \DateTimeImmutable::class,
        'egaisProducts' => [\Opotopo\SellerApi\Api\Model\EgaisProductDto::class],
        'stock' => [\Opotopo\SellerApi\Api\Model\StockLineDto::class],
    ];

    /**
     * @param  array{
     *     positionId: string,
     *     advertisementId: string,
     *     variantId?: string,
     *     advertisementNumber?: int,
     *     title?: string,
     *     offerType?: string,
     *     categoryId?: string,
     *     categoryName?: string,
     *     categoryNameEn?: string,
     *     organizationId?: string,
     *     barcode?: string,
     *     barcodeType?: string,
     *     sku?: string,
     *     price?: float,
     *     priceUnit?: string,
     *     thumbnailUrl?: string,
     *     status?: string,
     *     publishedAt?: string,
     *     soldAt?: string,
     *     totalQuantity: float,
     *     reservedQuantity: float,
     *     availableQuantity: float,
     *     minQuantity?: float,
     *     low: bool,
     *     leadDays?: int,
     *     expiryTracked: bool,
     *     expiring: bool,
     *     serialTracked: bool,
     *     marked: bool,
     *     warrantyMonths?: int,
     *     veterinary: bool,
     *     egaisProducts: list<\Opotopo\SellerApi\Api\Model\EgaisProductDto>,
     *     serialsMissing: bool,
     *     composed: bool,
     *     costPrice?: float,
     *     stock: list<\Opotopo\SellerApi\Api\Model\StockLineDto>,
     *     quantityUnit?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
