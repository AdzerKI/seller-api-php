<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $id
 * @property-read string|null $name
 * @property-read string|null $position
 * @property-read list<\Opotopo\SellerApi\Api\Model\ContactMethodDto>|null $methods
 */
final class CounterpartyContactRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'methods' => [\Opotopo\SellerApi\Api\Model\ContactMethodDto::class],
    ];

    /**
     * @param  array{
     *     id?: string|null,
     *     name?: string|null,
     *     position?: string|null,
     *     methods?: list<\Opotopo\SellerApi\Api\Model\ContactMethodDto>|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
