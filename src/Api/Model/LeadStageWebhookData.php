<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $leadId
 * @property-read string|null $organizationId
 * @property-read string $source
 * @property-read string|null $channel
 * @property-read string $pipelineId
 * @property-read string|null $previousStageId
 * @property-read string $stageId
 * @property-read string $state
 * @property-read string|null $managerUserId
 */
final class LeadStageWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     leadId: string,
     *     organizationId?: string,
     *     source: string,
     *     channel?: string,
     *     pipelineId: string,
     *     previousStageId?: string,
     *     stageId: string,
     *     state: string,
     *     managerUserId?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
