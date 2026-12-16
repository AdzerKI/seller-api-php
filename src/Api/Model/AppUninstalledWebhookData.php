<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \DateTimeImmutable $disconnectedAt
 */
final class AppUninstalledWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'disconnectedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     disconnectedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
