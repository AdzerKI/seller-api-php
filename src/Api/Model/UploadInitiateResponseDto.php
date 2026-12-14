<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $fileId
 * @property-read string $objectKey
 * @property-read string|null $uploadId
 * @property-read string|null $singleUrl
 * @property-read list<\Opotopo\SellerApi\Api\Model\UploadPartUrlDto>|null $partUrls
 * @property-read int $partSize
 * @property-read array<string, string> $requiredHeaders
 */
final class UploadInitiateResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'partUrls' => [\Opotopo\SellerApi\Api\Model\UploadPartUrlDto::class],
    ];

    /**
     * @param  array{
     *     fileId: string,
     *     objectKey: string,
     *     uploadId?: string,
     *     singleUrl?: string,
     *     partUrls?: list<\Opotopo\SellerApi\Api\Model\UploadPartUrlDto>,
     *     partSize: int,
     *     requiredHeaders: array<string, string>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
