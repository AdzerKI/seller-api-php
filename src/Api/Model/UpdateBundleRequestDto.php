<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $title
 * @property-read string|null $description
 * @property-read int|null $bundleDiscountPercent
 */
final class UpdateBundleRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     title?: string,
     *     description?: string|null,
     *     bundleDiscountPercent?: int,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
