<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read list<\Opotopo\SellerApi\Api\Model\CounterpartyResponseDto> $content
 * @property-read int $page
 * @property-read int $size
 * @property-read int $totalElements
 * @property-read bool $totalExact
 * @property-read int $totalPages
 * @property-read bool $hasNext
 * @property-read bool $hasPrevious
 */
final class PageResponseDtoCounterpartyResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'content' => [\Opotopo\SellerApi\Api\Model\CounterpartyResponseDto::class],
    ];

    /**
     * @param  array{
     *     content: list<\Opotopo\SellerApi\Api\Model\CounterpartyResponseDto>,
     *     page: int,
     *     size: int,
     *     totalElements: int,
     *     totalExact: bool,
     *     totalPages: int,
     *     hasNext: bool,
     *     hasPrevious: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
