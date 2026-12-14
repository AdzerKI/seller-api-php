<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $entityType
 * @property-read string $entityId
 * @property-read string $scope
 */
final class ModerationApprovedWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     entityType: string,
     *     entityId: string,
     *     scope: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
