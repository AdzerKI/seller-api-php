<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read \DateTimeImmutable $createdAt
 * @property-read \DateTimeImmutable $updatedAt
 * @property-read string|null $disputeId
 * @property-read string|null $userId
 * @property-read string|null $fileId
 * @property-read string|null $description
 * @property-read \Opotopo\SellerApi\Api\Model\FileDto|null $file
 */
final class DisputeEvidenceResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'createdAt' => \DateTimeImmutable::class,
        'updatedAt' => \DateTimeImmutable::class,
        'file' => \Opotopo\SellerApi\Api\Model\FileDto::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     createdAt: string,
     *     updatedAt: string,
     *     disputeId?: string,
     *     userId?: string,
     *     fileId?: string,
     *     description?: string,
     *     file?: \Opotopo\SellerApi\Api\Model\FileDto,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
