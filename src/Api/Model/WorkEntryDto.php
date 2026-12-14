<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $kind
 * @property-read string $authorId
 * @property-read string|null $text
 * @property-read string|null $link
 * @property-read \DateTimeImmutable|null $dueAt
 * @property-read list<\Opotopo\SellerApi\Api\Model\FileDto> $previewFiles
 * @property-read list<\Opotopo\SellerApi\Api\Model\FileDto> $files
 * @property-read int $hiddenFileCount
 * @property-read \DateTimeImmutable $createdAt
 */
final class WorkEntryDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'dueAt' => \DateTimeImmutable::class,
        'previewFiles' => [\Opotopo\SellerApi\Api\Model\FileDto::class],
        'files' => [\Opotopo\SellerApi\Api\Model\FileDto::class],
        'createdAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     kind: string,
     *     authorId: string,
     *     text?: string,
     *     link?: string,
     *     dueAt?: string,
     *     previewFiles: list<\Opotopo\SellerApi\Api\Model\FileDto>,
     *     files: list<\Opotopo\SellerApi\Api\Model\FileDto>,
     *     hiddenFileCount: int,
     *     createdAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
