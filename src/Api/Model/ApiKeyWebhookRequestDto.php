<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $url
 * @property-read list<string> $events
 * @property-read \DateTimeImmutable|null $apiVersion
 */
final class ApiKeyWebhookRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'apiVersion' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     url: string,
     *     events: list<string>,
     *     apiVersion?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
