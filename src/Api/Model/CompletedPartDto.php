<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read int $partNumber
 * @property-read string $etag
 */
final class CompletedPartDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     partNumber: int,
     *     etag: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
