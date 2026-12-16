<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $exportId
 * @property-read string $entityType
 * @property-read string $status
 */
final class ExportCompletedWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     exportId: string,
     *     entityType: string,
     *     status: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
