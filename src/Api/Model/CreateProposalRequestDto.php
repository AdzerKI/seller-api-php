<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read float $price
 * @property-read string|null $variantId
 * @property-read int|null $productionDays
 * @property-read int|null $revisions
 * @property-read int|null $subscriptionPeriodCount
 * @property-read string|null $subscriptionPeriodUnit
 * @property-read \DateTimeImmutable|null $validUntil
 * @property-read string|null $terms
 * @property-read string|null $fileId
 * @property-read string|null $parentProposalId
 */
final class CreateProposalRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'validUntil' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     price: float,
     *     variantId?: string|null,
     *     productionDays?: int|null,
     *     revisions?: int|null,
     *     subscriptionPeriodCount?: int|null,
     *     subscriptionPeriodUnit?: string|null,
     *     validUntil?: string|null,
     *     terms?: string|null,
     *     fileId?: string|null,
     *     parentProposalId?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
