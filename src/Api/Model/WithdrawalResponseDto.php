<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string|null $organizationId
 * @property-read float $amount
 * @property-read float $fee
 * @property-read string $source
 * @property-read string $status
 * @property-read \Opotopo\SellerApi\Api\Model\WithdrawalBankDetailsDto $bankDetails
 * @property-read string|null $rejectionReason
 * @property-read \DateTimeImmutable|null $processedAt
 * @property-read \DateTimeImmutable $createdAt
 * @property-read bool $own
 */
final class WithdrawalResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'bankDetails' => \Opotopo\SellerApi\Api\Model\WithdrawalBankDetailsDto::class,
        'processedAt' => \DateTimeImmutable::class,
        'createdAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     organizationId?: string,
     *     amount: float,
     *     fee: float,
     *     source: string,
     *     status: string,
     *     bankDetails: \Opotopo\SellerApi\Api\Model\WithdrawalBankDetailsDto,
     *     rejectionReason?: string,
     *     processedAt?: string,
     *     createdAt: string,
     *     own: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
