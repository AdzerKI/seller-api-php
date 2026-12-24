<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $sku
 * @property-read string|null $categoryId
 * @property-read string|null $error
 * @property-read string|null $errorText Причина отказа языком запроса
 * @property-read array<string, mixed>|null $errorDetails Поля отказа: что именно не приняла площадка
 */
final class SellerCatalogCategoryResultDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     sku?: string,
     *     categoryId?: string,
     *     error?: string,
     *     errorText?: string,
     *     errorDetails?: array<string, mixed>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
