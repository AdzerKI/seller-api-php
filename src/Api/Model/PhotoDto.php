<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $fileId
 * @property-read string $url
 * @property-read list<\Opotopo\SellerApi\Api\Model\FileVariantDto> $variants
 * @property-read \Opotopo\SellerApi\Api\Model\ImageSilhouetteDto|null $silhouette
 */
final class PhotoDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'variants' => [\Opotopo\SellerApi\Api\Model\FileVariantDto::class],
        'silhouette' => \Opotopo\SellerApi\Api\Model\ImageSilhouetteDto::class,
    ];

    /**
     * @param  array{
     *     fileId: string,
     *     url: string,
     *     variants: list<\Opotopo\SellerApi\Api\Model\FileVariantDto>,
     *     silhouette?: \Opotopo\SellerApi\Api\Model\ImageSilhouetteDto,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
