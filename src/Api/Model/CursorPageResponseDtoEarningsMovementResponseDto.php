<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read list<\Opotopo\SellerApi\Api\Model\EarningsMovementResponseDto> $content
 * @property-read string|null $nextCursor
 */
final class CursorPageResponseDtoEarningsMovementResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'content' => [\Opotopo\SellerApi\Api\Model\EarningsMovementResponseDto::class],
    ];

    /**
     * @param  array{
     *     content: list<\Opotopo\SellerApi\Api\Model\EarningsMovementResponseDto>,
     *     nextCursor?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
