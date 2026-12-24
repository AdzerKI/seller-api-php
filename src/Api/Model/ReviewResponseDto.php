<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read \DateTimeImmutable $createdAt
 * @property-read \DateTimeImmutable $updatedAt
 * @property-read string|null $targetId
 * @property-read string|null $targetType
 * @property-read string|null $targetName
 * @property-read string|null $targetOrganizationId
 * @property-read string|null $advertisementId
 * @property-read string|null $advertisementTitle
 * @property-read int|null $advertisementNumber
 * @property-read string|null $variantName
 * @property-read string|null $reviewerRole
 * @property-read string|null $reviewerParty
 * @property-read string|null $counterpartyParty
 * @property-read string|null $dealOutcome
 * @property-read string|null $reviewerId
 * @property-read string|null $reviewerName
 * @property-read string|null $reviewerAvatarUrl
 * @property-read int|null $score
 * @property-read string|null $comment
 * @property-read string|null $status
 * @property-read string|null $response
 * @property-read \DateTimeImmutable|null $respondedAt
 * @property-read bool|null $respondable
 * @property-read int|null $helpfulCount
 * @property-read bool|null $markedHelpful
 * @property-read bool|null $counted
 * @property-read string|null $exclusionReason
 * @property-read list<\Opotopo\SellerApi\Api\Model\FileDto>|null $photos
 * @property-read list<\Opotopo\SellerApi\Api\Model\FileDto>|null $productionPhotos
 * @property-read bool|null $productionPhotosApplicable
 * @property-read \Opotopo\SellerApi\Api\Model\ReviewRevisionDto|null $pendingRevision
 * @property-read bool|null $editable
 * @property-read string|null $rejectionType
 * @property-read string|null $rejectionNote
 * @property-read string|null $rejectionNoteEn
 */
final class ReviewResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'createdAt' => \DateTimeImmutable::class,
        'updatedAt' => \DateTimeImmutable::class,
        'respondedAt' => \DateTimeImmutable::class,
        'photos' => [\Opotopo\SellerApi\Api\Model\FileDto::class],
        'productionPhotos' => [\Opotopo\SellerApi\Api\Model\FileDto::class],
        'pendingRevision' => \Opotopo\SellerApi\Api\Model\ReviewRevisionDto::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     createdAt: string,
     *     updatedAt: string,
     *     targetId?: string,
     *     targetType?: string,
     *     targetName?: string,
     *     targetOrganizationId?: string,
     *     advertisementId?: string,
     *     advertisementTitle?: string,
     *     advertisementNumber?: int,
     *     variantName?: string,
     *     reviewerRole?: string,
     *     reviewerParty?: string,
     *     counterpartyParty?: string,
     *     dealOutcome?: string,
     *     reviewerId?: string,
     *     reviewerName?: string,
     *     reviewerAvatarUrl?: string,
     *     score?: int,
     *     comment?: string,
     *     status?: string,
     *     response?: string,
     *     respondedAt?: string,
     *     respondable?: bool,
     *     helpfulCount?: int,
     *     markedHelpful?: bool,
     *     counted?: bool,
     *     exclusionReason?: string,
     *     photos?: list<\Opotopo\SellerApi\Api\Model\FileDto>,
     *     productionPhotos?: list<\Opotopo\SellerApi\Api\Model\FileDto>,
     *     productionPhotosApplicable?: bool,
     *     pendingRevision?: \Opotopo\SellerApi\Api\Model\ReviewRevisionDto,
     *     editable?: bool,
     *     rejectionType?: string,
     *     rejectionNote?: string,
     *     rejectionNoteEn?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
