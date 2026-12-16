<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read list<\Opotopo\SellerApi\Api\Model\MessageResponseDto> $content
 * @property-read string|null $nextCursor
 */
final class CursorPageResponseDtoMessageResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'content' => [\Opotopo\SellerApi\Api\Model\MessageResponseDto::class],
    ];

    /**
     * @param  array{
     *     content: list<\Opotopo\SellerApi\Api\Model\MessageResponseDto>,
     *     nextCursor?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
