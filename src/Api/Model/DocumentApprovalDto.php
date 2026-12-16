<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $state
 * @property-read string|null $reason
 * @property-read string $authorUserId
 * @property-read float $amount
 * @property-read \DateTimeImmutable $createdAt
 * @property-read list<\Opotopo\SellerApi\Api\Model\ApprovalStepDto> $steps
 */
final class DocumentApprovalDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'createdAt' => \DateTimeImmutable::class,
        'steps' => [\Opotopo\SellerApi\Api\Model\ApprovalStepDto::class],
    ];

    /**
     * @param  array{
     *     id: string,
     *     state: string,
     *     reason?: string,
     *     authorUserId: string,
     *     amount: float,
     *     createdAt: string,
     *     steps: list<\Opotopo\SellerApi\Api\Model\ApprovalStepDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
