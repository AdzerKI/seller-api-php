<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $decision
 * @property-read string|null $reason
 * @property-read \DateTimeImmutable $decidedAt
 */
final class ClaimResolutionResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'decidedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     decision: string,
     *     reason?: string,
     *     decidedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
