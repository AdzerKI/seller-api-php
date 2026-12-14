<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $direction
 * @property-read string $number
 * @property-read string|null $userId
 * @property-read string|null $userName
 * @property-read string|null $counterpartyId
 * @property-read string|null $counterpartyName
 * @property-read string|null $contactId
 * @property-read \DateTimeImmutable $startedAt
 * @property-read int $waitSeconds
 * @property-read int $durationSeconds
 * @property-read bool $recorded
 * @property-read bool $transcribed
 * @property-read \Opotopo\SellerApi\Api\Model\ChannelCallSummaryResponseDto|null $summary
 */
final class ChannelCallResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'startedAt' => \DateTimeImmutable::class,
        'summary' => \Opotopo\SellerApi\Api\Model\ChannelCallSummaryResponseDto::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     direction: string,
     *     number: string,
     *     userId?: string,
     *     userName?: string,
     *     counterpartyId?: string,
     *     counterpartyName?: string,
     *     contactId?: string,
     *     startedAt: string,
     *     waitSeconds: int,
     *     durationSeconds: int,
     *     recorded: bool,
     *     transcribed: bool,
     *     summary?: \Opotopo\SellerApi\Api\Model\ChannelCallSummaryResponseDto,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
