<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $requestId
 * @property-read string|null $organizationId
 * @property-read string $title
 */
final class DocumentPriceRequestReceivedWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     requestId: string,
     *     organizationId?: string,
     *     title: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
