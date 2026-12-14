<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $driveFileId
 * @property-read string $name
 * @property-read int $sizeBytes
 */
final class AttachmentResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     driveFileId: string,
     *     name: string,
     *     sizeBytes: int,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
