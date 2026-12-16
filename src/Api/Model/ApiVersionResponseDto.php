<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \DateTimeImmutable $date
 * @property-read \DateTimeImmutable|null $sunsetAt
 * @property-read string|null $changesPath
 */
final class ApiVersionResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'date' => \DateTimeImmutable::class,
        'sunsetAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     date: string,
     *     sunsetAt?: string,
     *     changesPath?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
