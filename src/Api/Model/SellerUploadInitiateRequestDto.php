<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $gallery
 * @property-read string|null $categoryId
 * @property-read string|null $bucket
 * @property-read string $filename
 * @property-read string $contentType
 * @property-read int $size
 */
final class SellerUploadInitiateRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     gallery?: string|null,
     *     categoryId?: string|null,
     *     bucket?: string|null,
     *     filename: string,
     *     contentType: string,
     *     size: int,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
