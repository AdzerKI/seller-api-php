<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $secret
 */
final class ApiKeyWebhookSecretResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     secret: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
