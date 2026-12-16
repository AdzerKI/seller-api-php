<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $organizationId
 * @property-read list<string> $scopes
 * @property-read \DateTimeImmutable $connectedAt
 */
final class AppInstalledWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'connectedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     organizationId?: string,
     *     scopes: list<string>,
     *     connectedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
