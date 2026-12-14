<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $entityType
 * @property-read string $entityId
 * @property-read string $scope
 * @property-read string $rejectionType
 * @property-read string|null $reason
 * @property-read string|null $reasonEn
 */
final class ModerationRejectedWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     entityType: string,
     *     entityId: string,
     *     scope: string,
     *     rejectionType: string,
     *     reason?: string,
     *     reasonEn?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
