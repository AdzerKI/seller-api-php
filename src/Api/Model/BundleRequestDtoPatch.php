<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read list<string>|null $advertisementIds
 * @property-read string|null $title
 * @property-read string|null $description
 * @property-read int|null $bundleDiscountPercent
 */
final class BundleRequestDtoPatch extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     advertisementIds?: list<string>,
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
