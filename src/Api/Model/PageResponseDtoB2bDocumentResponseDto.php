<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read list<\Opotopo\SellerApi\Api\Model\B2bDocumentResponseDto> $content
 * @property-read int $page
 * @property-read int $size
 * @property-read int $totalElements
 * @property-read bool $totalExact
 * @property-read int $totalPages
 * @property-read bool $hasNext
 * @property-read bool $hasPrevious
 */
final class PageResponseDtoB2bDocumentResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'content' => [\Opotopo\SellerApi\Api\Model\B2bDocumentResponseDto::class],
    ];

    /**
     * @param  array{
     *     content: list<\Opotopo\SellerApi\Api\Model\B2bDocumentResponseDto>,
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
