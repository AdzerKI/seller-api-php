<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read list<\Opotopo\SellerApi\Api\Model\SellerCatalogCategoryResultDto> $results
 */
final class SellerCatalogCategoriesResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'results' => [\Opotopo\SellerApi\Api\Model\SellerCatalogCategoryResultDto::class],
    ];

    /**
     * @param  array{
     *     results: list<\Opotopo\SellerApi\Api\Model\SellerCatalogCategoryResultDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
