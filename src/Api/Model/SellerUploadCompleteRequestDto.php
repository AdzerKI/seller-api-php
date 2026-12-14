<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $fileId
 * @property-read list<\Opotopo\SellerApi\Api\Model\CompletedPartDto>|null $parts
 * @property-read \Opotopo\SellerApi\Api\Model\ImageCropDto|null $crop
 */
final class SellerUploadCompleteRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'parts' => [\Opotopo\SellerApi\Api\Model\CompletedPartDto::class],
        'crop' => \Opotopo\SellerApi\Api\Model\ImageCropDto::class,
    ];

    /**
     * @param  array{
     *     fileId: string,
     *     parts?: list<\Opotopo\SellerApi\Api\Model\CompletedPartDto>|null,
     *     crop?: \Opotopo\SellerApi\Api\Model\ImageCropDto|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
