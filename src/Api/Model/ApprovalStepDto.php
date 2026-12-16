<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read float $threshold
 * @property-read string $approverKind
 * @property-read string|null $approverUserId
 * @property-read string|null $approverRoleId
 * @property-read string $status
 * @property-read string|null $decidedBy
 * @property-read \DateTimeImmutable|null $decidedAt
 * @property-read string|null $reason
 */
final class ApprovalStepDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'decidedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     threshold: float,
     *     approverKind: string,
     *     approverUserId?: string,
     *     approverRoleId?: string,
     *     status: string,
     *     decidedBy?: string,
     *     decidedAt?: string,
     *     reason?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
