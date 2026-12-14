<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read \DateTimeImmutable $createdAt
 * @property-read \DateTimeImmutable $updatedAt
 * @property-read string|null $categoryId
 * @property-read string|null $categorySlug
 * @property-read string|null $title
 * @property-read string|null $titleEn
 * @property-read string|null $slug
 * @property-read string|null $content
 * @property-read string|null $contentEn
 * @property-read list<string>|null $catalogCategoryIds
 * @property-read int|null $viewCount
 * @property-read int|null $helpfulCount
 * @property-read int|null $notHelpfulCount
 * @property-read string|null $status
 * @property-read string|null $visibility
 * @property-read \DateTimeImmutable|null $publishedAt
 * @property-read string|null $organizationId
 * @property-read string|null $userId
 * @property-read string|null $kind
 * @property-read string|null $advertiser
 * @property-read string|null $erid
 * @property-read string|null $rejectionReason
 * @property-read string|null $rejectionNote
 * @property-read string|null $rejectionNoteEn
 * @property-read string|null $review
 * @property-read list<\Opotopo\SellerApi\Api\Model\FileDto>|null $media
 * @property-read \DateTimeImmutable|null $removedAt
 * @property-read \DateTimeImmutable|null $appealUntil
 * @property-read string|null $originalUrl
 * @property-read bool|null $commentsDisabled
 * @property-read string|null $verifierId
 * @property-read string|null $verificationPeriod
 * @property-read \DateTimeImmutable|null $verificationDueAt
 * @property-read \DateTimeImmutable|null $lastVerifiedAt
 * @property-read bool|null $verificationRequired
 */
final class KbArticleResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'createdAt' => \DateTimeImmutable::class,
        'updatedAt' => \DateTimeImmutable::class,
        'publishedAt' => \DateTimeImmutable::class,
        'media' => [\Opotopo\SellerApi\Api\Model\FileDto::class],
        'removedAt' => \DateTimeImmutable::class,
        'appealUntil' => \DateTimeImmutable::class,
        'verificationDueAt' => \DateTimeImmutable::class,
        'lastVerifiedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     createdAt: string,
     *     updatedAt: string,
     *     categoryId?: string,
     *     categorySlug?: string,
     *     title?: string,
     *     titleEn?: string,
     *     slug?: string,
     *     content?: string,
     *     contentEn?: string,
     *     catalogCategoryIds?: list<string>,
     *     viewCount?: int,
     *     helpfulCount?: int,
     *     notHelpfulCount?: int,
     *     status?: string,
     *     visibility?: string,
     *     publishedAt?: string,
     *     organizationId?: string,
     *     userId?: string,
     *     kind?: string,
     *     advertiser?: string,
     *     erid?: string,
     *     rejectionReason?: string,
     *     rejectionNote?: string,
     *     rejectionNoteEn?: string,
     *     review?: string,
     *     media?: list<\Opotopo\SellerApi\Api\Model\FileDto>,
     *     removedAt?: string,
     *     appealUntil?: string,
     *     originalUrl?: string,
     *     commentsDisabled?: bool,
     *     verifierId?: string,
     *     verificationPeriod?: string,
     *     verificationDueAt?: string,
     *     lastVerifiedAt?: string,
     *     verificationRequired?: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
