<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read \DateTimeImmutable $createdAt
 * @property-read \DateTimeImmutable $updatedAt
 * @property-read string|null $initiatorId
 * @property-read string|null $respondentId
 * @property-read string|null $entityType
 * @property-read string|null $entityId
 * @property-read string|null $paymentId
 * @property-read string|null $status
 * @property-read string|null $reason
 * @property-read string|null $description
 * @property-read string|null $chatId
 * @property-read string|null $moderatorId
 * @property-read \DateTimeImmutable|null $resolvedAt
 * @property-read string|null $resolution
 * @property-read string|null $appealReason
 * @property-read \DateTimeImmutable|null $appealedAt
 * @property-read \DateTimeImmutable|null $appealUntil
 * @property-read \DateTimeImmutable|null $cancelledAt
 * @property-read string|null $cancelledBy
 * @property-read \DateTimeImmutable|null $resolutionDue
 * @property-read bool $own
 * @property-read list<string> $moderationActions
 */
final class DisputeResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'createdAt' => \DateTimeImmutable::class,
        'updatedAt' => \DateTimeImmutable::class,
        'resolvedAt' => \DateTimeImmutable::class,
        'appealedAt' => \DateTimeImmutable::class,
        'appealUntil' => \DateTimeImmutable::class,
        'cancelledAt' => \DateTimeImmutable::class,
        'resolutionDue' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     createdAt: string,
     *     updatedAt: string,
     *     initiatorId?: string,
     *     respondentId?: string,
     *     entityType?: string,
     *     entityId?: string,
     *     paymentId?: string,
     *     status?: string,
     *     reason?: string,
     *     description?: string,
     *     chatId?: string,
     *     moderatorId?: string,
     *     resolvedAt?: string,
     *     resolution?: string,
     *     appealReason?: string,
     *     appealedAt?: string,
     *     appealUntil?: string,
     *     cancelledAt?: string,
     *     cancelledBy?: string,
     *     resolutionDue?: string,
     *     own: bool,
     *     moderationActions: list<string>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
