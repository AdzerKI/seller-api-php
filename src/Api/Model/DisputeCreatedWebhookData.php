<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $disputeId
 * @property-read string $entityType
 * @property-read string $entityId
 * @property-read string|null $reason
 * @property-read \DateTimeImmutable $openedAt
 */
final class DisputeCreatedWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'openedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     disputeId: string,
     *     entityType: string,
     *     entityId: string,
     *     reason?: string,
     *     openedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
