<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $url
 * @property-read list<string> $events
 */
final class ApiKeyWebhookCreateRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     url: string,
     *     events: list<string>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
