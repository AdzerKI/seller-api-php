<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $inquiryId
 * @property-read string $senderId
 * @property-read string $senderType
 * @property-read float $price
 * @property-read string|null $variantId
 * @property-read int|null $productionDays
 * @property-read int|null $revisions
 * @property-read int|null $subscriptionPeriodCount
 * @property-read string|null $subscriptionPeriodUnit
 * @property-read bool $workTerms
 * @property-read \DateTimeImmutable|null $validUntil
 * @property-read string|null $terms
 * @property-read string|null $fileId
 * @property-read \Opotopo\SellerApi\Api\Model\FileDto|null $file
 * @property-read string $status
 * @property-read string|null $parentProposalId
 * @property-read \DateTimeImmutable $createdAt
 * @property-read \DateTimeImmutable|null $viewedAt
 */
final class ProposalResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'validUntil' => \DateTimeImmutable::class,
        'file' => \Opotopo\SellerApi\Api\Model\FileDto::class,
        'createdAt' => \DateTimeImmutable::class,
        'viewedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     inquiryId: string,
     *     senderId: string,
     *     senderType: string,
     *     price: float,
     *     variantId?: string,
     *     productionDays?: int,
     *     revisions?: int,
     *     subscriptionPeriodCount?: int,
     *     subscriptionPeriodUnit?: string,
     *     workTerms: bool,
     *     validUntil?: string,
     *     terms?: string,
     *     fileId?: string,
     *     file?: \Opotopo\SellerApi\Api\Model\FileDto,
     *     status: string,
     *     parentProposalId?: string,
     *     createdAt: string,
     *     viewedAt?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
