<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $returnId
 * @property-read string $fulfillmentId
 * @property-read string $kind
 * @property-read string $status
 * @property-read string|null $cancelCause
 * @property-read \DateTimeImmutable|null $dueAt
 * @property-read \DateTimeImmutable $changedAt
 */
final class OrderReturnStatusChangedWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'dueAt' => \DateTimeImmutable::class,
        'changedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     returnId: string,
     *     fulfillmentId: string,
     *     kind: string,
     *     status: string,
     *     cancelCause?: string,
     *     dueAt?: string,
     *     changedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
