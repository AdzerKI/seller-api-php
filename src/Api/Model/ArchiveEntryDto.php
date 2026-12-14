<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $path
 * @property-read int $size
 * @property-read bool $directory
 */
final class ArchiveEntryDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     path: string,
     *     size: int,
     *     directory: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
