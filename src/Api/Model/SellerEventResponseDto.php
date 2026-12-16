<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $type
 * @property-read \DateTimeImmutable $timestamp
 * @property-read string|null $connectionId
 * @property-read array<string, mixed> $data
 */
final class SellerEventResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'timestamp' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     type: string,
     *     timestamp: string,
     *     connectionId?: string,
     *     data: array<string, mixed>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
