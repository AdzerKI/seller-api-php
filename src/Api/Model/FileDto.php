<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $uuid File unique identifier
 * @property-read string|null $readUrl URL for reading/viewing the file
 * @property-read string|null $downloadUrl URL for downloading the file
 * @property-read string|null $name Original file name
 * @property-read string|null $type MIME type
 * @property-read string|null $extension File extension
 * @property-read int|null $size File size in bytes
 * @property-read string|null $thumbnailUrl Lightweight card thumbnail URL (images only)
 * @property-read list<\Opotopo\SellerApi\Api\Model\FileVariantDto>|null $variants Generated image variants (images only)
 * @property-read bool|null $processedAvailable Auto-enhanced (processed) version is available
 * @property-read bool|null $processedActive Processed version is the currently active (served) one
 * @property-read \Opotopo\SellerApi\Api\Model\ImageCropDto|null $crop Crop applied to generated variants (images only)
 * @property-read \Opotopo\SellerApi\Api\Model\ImageEdgesDto|null $edges Dominant colours of the whole image edges (images only)
 * @property-read string|null $packageName Package name from the archive manifest (package archives only)
 * @property-read string|null $packageVersion Version from the archive manifest (package archives only)
 * @property-read \Opotopo\SellerApi\Api\Model\ArchiveListingDto|null $archiveListing Archive entries (project archives only)
 */
final class FileDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'variants' => [\Opotopo\SellerApi\Api\Model\FileVariantDto::class],
        'crop' => \Opotopo\SellerApi\Api\Model\ImageCropDto::class,
        'edges' => \Opotopo\SellerApi\Api\Model\ImageEdgesDto::class,
        'archiveListing' => \Opotopo\SellerApi\Api\Model\ArchiveListingDto::class,
    ];

    /**
     * @param  array{
     *     uuid?: string,
     *     readUrl?: string,
     *     downloadUrl?: string,
     *     name?: string,
     *     type?: string,
     *     extension?: string,
     *     size?: int,
     *     thumbnailUrl?: string,
     *     variants?: list<\Opotopo\SellerApi\Api\Model\FileVariantDto>,
     *     processedAvailable?: bool,
     *     processedActive?: bool,
     *     crop?: \Opotopo\SellerApi\Api\Model\ImageCropDto,
     *     edges?: \Opotopo\SellerApi\Api\Model\ImageEdgesDto,
     *     packageName?: string,
     *     packageVersion?: string,
     *     archiveListing?: \Opotopo\SellerApi\Api\Model\ArchiveListingDto,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
