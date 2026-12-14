<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read int $workDays
 * @property-read int $revisions
 * @property-read int $revisionsUsed
 * @property-read \DateTimeImmutable|null $taskSubmittedAt
 * @property-read \DateTimeImmutable|null $deliverDueAt
 * @property-read bool $deliveryOverdue
 * @property-read \Opotopo\SellerApi\Api\Model\WorkExtensionDto|null $extension
 * @property-read list<\Opotopo\SellerApi\Api\Model\WorkEntryDto> $entries
 */
final class FulfillmentWorkDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'taskSubmittedAt' => \DateTimeImmutable::class,
        'deliverDueAt' => \DateTimeImmutable::class,
        'extension' => \Opotopo\SellerApi\Api\Model\WorkExtensionDto::class,
        'entries' => [\Opotopo\SellerApi\Api\Model\WorkEntryDto::class],
    ];

    /**
     * @param  array{
     *     workDays: int,
     *     revisions: int,
     *     revisionsUsed: int,
     *     taskSubmittedAt?: string,
     *     deliverDueAt?: string,
     *     deliveryOverdue: bool,
     *     extension?: \Opotopo\SellerApi\Api\Model\WorkExtensionDto,
     *     entries: list<\Opotopo\SellerApi\Api\Model\WorkEntryDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
