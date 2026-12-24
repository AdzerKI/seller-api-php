<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string|null $organizationId
 * @property-read string $number
 * @property-read string $source
 * @property-read string|null $sourceEntityId
 * @property-read string|null $sourcePage
 * @property-read string|null $channel
 * @property-read string $pipelineId
 * @property-read string $stageId
 * @property-read string|null $advertisementId
 * @property-read int|null $advertisementNumber
 * @property-read string|null $subject
 * @property-read array<string, \Opotopo\SellerApi\Api\Model\ListingAttributeDto>|null $subjectCharacteristics
 * @property-read string|null $applicantUserId
 * @property-read string|null $applicantName
 * @property-read string|null $applicantOrganizationId
 * @property-read string|null $applicantOrganizationName
 * @property-read list<\Opotopo\SellerApi\Api\Model\LeadParticipantResponseDto> $participants
 * @property-read array<string, mixed> $customValues
 * @property-read string|null $contactName
 * @property-read string|null $contactPhone
 * @property-read string|null $contactEmail
 * @property-read string|null $chatId
 * @property-read int|null $messageCount
 * @property-read float|null $amount
 * @property-read string $state
 * @property-read string|null $outcome
 * @property-read string|null $managerUserId
 * @property-read string|null $managerName
 * @property-read string|null $supplyUserId
 * @property-read string|null $supplyName
 * @property-read \DateTimeImmutable|null $dueAt
 * @property-read string|null $deadlineTaskKey
 * @property-read \Opotopo\SellerApi\Api\Model\LeadTenderDto|null $tender
 * @property-read \Opotopo\SellerApi\Api\Model\LocationDto|null $address
 * @property-read \DateTimeImmutable|null $closedAt
 * @property-read \DateTimeImmutable|null $lastTouchAt
 * @property-read \DateTimeImmutable|null $firstResponseDueAt
 * @property-read \DateTimeImmutable|null $firstResponseAt
 * @property-read \DateTimeImmutable|null $resolutionDueAt
 * @property-read \DateTimeImmutable|null $awaitingSince
 * @property-read \DateTimeImmutable|null $nextContactAt
 * @property-read \DateTimeImmutable|null $nextContactOn
 * @property-read \DateTimeImmutable|null $plannedDeliveryOn
 * @property-read list<\Opotopo\SellerApi\Api\Model\AttachmentResponseDto> $files
 * @property-read string|null $mergedIntoId
 * @property-read string|null $mergedIntoNumber
 * @property-read list<\Opotopo\SellerApi\Api\Model\MergedLeadResponseDto> $merged
 * @property-read \DateTimeImmutable $createdAt
 * @property-read \DateTimeImmutable $updatedAt
 */
final class LeadResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'inner' => [\Opotopo\SellerApi\Api\Model\ListingAttributeDto::class],
        'participants' => [\Opotopo\SellerApi\Api\Model\LeadParticipantResponseDto::class],
        'dueAt' => \DateTimeImmutable::class,
        'tender' => \Opotopo\SellerApi\Api\Model\LeadTenderDto::class,
        'address' => \Opotopo\SellerApi\Api\Model\LocationDto::class,
        'closedAt' => \DateTimeImmutable::class,
        'lastTouchAt' => \DateTimeImmutable::class,
        'firstResponseDueAt' => \DateTimeImmutable::class,
        'firstResponseAt' => \DateTimeImmutable::class,
        'resolutionDueAt' => \DateTimeImmutable::class,
        'awaitingSince' => \DateTimeImmutable::class,
        'nextContactAt' => \DateTimeImmutable::class,
        'nextContactOn' => \DateTimeImmutable::class,
        'plannedDeliveryOn' => \DateTimeImmutable::class,
        'files' => [\Opotopo\SellerApi\Api\Model\AttachmentResponseDto::class],
        'merged' => [\Opotopo\SellerApi\Api\Model\MergedLeadResponseDto::class],
        'createdAt' => \DateTimeImmutable::class,
        'updatedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     organizationId?: string,
     *     number: string,
     *     source: string,
     *     sourceEntityId?: string,
     *     sourcePage?: string,
     *     channel?: string,
     *     pipelineId: string,
     *     stageId: string,
     *     advertisementId?: string,
     *     advertisementNumber?: int,
     *     subject?: string,
     *     subjectCharacteristics?: array<string, \Opotopo\SellerApi\Api\Model\ListingAttributeDto>,
     *     applicantUserId?: string,
     *     applicantName?: string,
     *     applicantOrganizationId?: string,
     *     applicantOrganizationName?: string,
     *     participants: list<\Opotopo\SellerApi\Api\Model\LeadParticipantResponseDto>,
     *     customValues: array<string, mixed>,
     *     contactName?: string,
     *     contactPhone?: string,
     *     contactEmail?: string,
     *     chatId?: string,
     *     messageCount?: int,
     *     amount?: float,
     *     state: string,
     *     outcome?: string,
     *     managerUserId?: string,
     *     managerName?: string,
     *     supplyUserId?: string,
     *     supplyName?: string,
     *     dueAt?: string,
     *     deadlineTaskKey?: string,
     *     tender?: \Opotopo\SellerApi\Api\Model\LeadTenderDto,
     *     address?: \Opotopo\SellerApi\Api\Model\LocationDto,
     *     closedAt?: string,
     *     lastTouchAt?: string,
     *     firstResponseDueAt?: string,
     *     firstResponseAt?: string,
     *     resolutionDueAt?: string,
     *     awaitingSince?: string,
     *     nextContactAt?: string,
     *     nextContactOn?: string,
     *     plannedDeliveryOn?: string,
     *     files: list<\Opotopo\SellerApi\Api\Model\AttachmentResponseDto>,
     *     mergedIntoId?: string,
     *     mergedIntoNumber?: string,
     *     merged: list<\Opotopo\SellerApi\Api\Model\MergedLeadResponseDto>,
     *     createdAt: string,
     *     updatedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
