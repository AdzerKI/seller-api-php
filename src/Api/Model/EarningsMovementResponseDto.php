<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $journalId
 * @property-read string $journalType
 * @property-read \DateTimeImmutable $postedAt
 * @property-read string|null $groupId
 * @property-read string|null $purposeType
 * @property-read string|null $purposeId
 * @property-read float $amount
 * @property-read float $commission
 */
final class EarningsMovementResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'postedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     journalId: string,
     *     journalType: string,
     *     postedAt: string,
     *     groupId?: string,
     *     purposeType?: string,
     *     purposeId?: string,
     *     amount: float,
     *     commission: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
