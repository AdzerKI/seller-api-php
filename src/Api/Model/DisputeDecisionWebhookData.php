<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $disputeId
 * @property-read string $entityType
 * @property-read string $entityId
 * @property-read string $resolution
 * @property-read string|null $reason
 */
final class DisputeDecisionWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     disputeId: string,
     *     entityType: string,
     *     entityId: string,
     *     resolution: string,
     *     reason?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
