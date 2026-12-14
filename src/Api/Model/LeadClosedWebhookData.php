<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $leadId
 * @property-read string|null $organizationId
 * @property-read string|null $outcome
 * @property-read string|null $managerUserId
 * @property-read string|null $mergedIntoId
 */
final class LeadClosedWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     leadId: string,
     *     organizationId?: string,
     *     outcome?: string,
     *     managerUserId?: string,
     *     mergedIntoId?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
