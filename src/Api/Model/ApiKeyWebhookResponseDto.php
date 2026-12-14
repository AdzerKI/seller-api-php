<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $url
 * @property-read list<string> $events
 * @property-read bool $disabled
 * @property-read \DateTimeImmutable|null $createdAt
 */
final class ApiKeyWebhookResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'createdAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     url: string,
     *     events: list<string>,
     *     disabled: bool,
     *     createdAt?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
