<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $channel
 * @property-read string|null $clientCounterpartyId
 * @property-read \Opotopo\SellerApi\Api\Model\CounterpartyCreateRequestDto|null $client
 * @property-read string $subject
 * @property-read float|null $amount
 * @property-read \DateTimeImmutable|null $dueAt
 * @property-read \Opotopo\SellerApi\Api\Model\LeadTenderDto|null $tender
 * @property-read \Opotopo\SellerApi\Api\Model\LeadAddressRequestDto|null $address
 * @property-read string|null $managerUserId
 * @property-read string|null $pipelineId
 * @property-read list<string>|null $driveFileIds
 */
final class LeadCreateRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'client' => \Opotopo\SellerApi\Api\Model\CounterpartyCreateRequestDto::class,
        'dueAt' => \DateTimeImmutable::class,
        'tender' => \Opotopo\SellerApi\Api\Model\LeadTenderDto::class,
        'address' => \Opotopo\SellerApi\Api\Model\LeadAddressRequestDto::class,
    ];

    /**
     * @param  array{
     *     channel: string,
     *     clientCounterpartyId?: string|null,
     *     client?: \Opotopo\SellerApi\Api\Model\CounterpartyCreateRequestDto|null,
     *     subject: string,
     *     amount?: float|null,
     *     dueAt?: string|null,
     *     tender?: \Opotopo\SellerApi\Api\Model\LeadTenderDto|null,
     *     address?: \Opotopo\SellerApi\Api\Model\LeadAddressRequestDto|null,
     *     managerUserId?: string|null,
     *     pipelineId?: string|null,
     *     driveFileIds?: list<string>|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
