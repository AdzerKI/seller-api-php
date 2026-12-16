<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $url
 * @property-read list<string> $events
 * @property-read bool $disabled
 * @property-read \Opotopo\SellerApi\Api\Model\ApiVersionResponseDto $apiVersion
 * @property-read \DateTimeImmutable|null $createdAt
 */
final class ApiKeyWebhookResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'apiVersion' => \Opotopo\SellerApi\Api\Model\ApiVersionResponseDto::class,
        'createdAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     url: string,
     *     events: list<string>,
     *     disabled: bool,
     *     apiVersion: \Opotopo\SellerApi\Api\Model\ApiVersionResponseDto,
     *     createdAt?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
