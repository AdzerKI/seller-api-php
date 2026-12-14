<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string|null $name
 * @property-read string|null $position
 * @property-read list<\Opotopo\SellerApi\Api\Model\ContactMethodDto> $methods
 */
final class CounterpartyContactResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'methods' => [\Opotopo\SellerApi\Api\Model\ContactMethodDto::class],
    ];

    /**
     * @param  array{
     *     id: string,
     *     name?: string,
     *     position?: string,
     *     methods: list<\Opotopo\SellerApi\Api\Model\ContactMethodDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
