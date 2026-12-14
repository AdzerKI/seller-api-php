<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string|null $entityType
 * @property-read string|null $entityId
 * @property-read string $originalFilename
 * @property-read string $bucket
 * @property-read string $type
 * @property-read string|null $mimeType
 * @property-read int $sizeBytes
 * @property-read string|null $checksum
 * @property-read string $scanStatus
 * @property-read string|null $rejection
 * @property-read string|null $readUrl
 * @property-read string|null $activeVersion
 * @property-read bool|null $processedAvailable
 * @property-read int|null $pageCount
 * @property-read string|null $packageName
 * @property-read string|null $packageVersion
 * @property-read \Opotopo\SellerApi\Api\Model\ArchiveListingDto|null $archiveListing
 * @property-read \DateTimeImmutable $createdAt
 */
final class FileResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'archiveListing' => \Opotopo\SellerApi\Api\Model\ArchiveListingDto::class,
        'createdAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     entityType?: string,
     *     entityId?: string,
     *     originalFilename: string,
     *     bucket: string,
     *     type: string,
     *     mimeType?: string,
     *     sizeBytes: int,
     *     checksum?: string,
     *     scanStatus: string,
     *     rejection?: string,
     *     readUrl?: string,
     *     activeVersion?: string,
     *     processedAvailable?: bool,
     *     pageCount?: int,
     *     packageName?: string,
     *     packageVersion?: string,
     *     archiveListing?: \Opotopo\SellerApi\Api\Model\ArchiveListingDto,
     *     createdAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
