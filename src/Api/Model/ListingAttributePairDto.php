<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $firstKey
 * @property-read string $secondKey
 * @property-read string $label
 * @property-read string|null $labelEn
 * @property-read string $form
 */
final class ListingAttributePairDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     firstKey: string,
     *     secondKey: string,
     *     label: string,
     *     labelEn?: string,
     *     form: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
