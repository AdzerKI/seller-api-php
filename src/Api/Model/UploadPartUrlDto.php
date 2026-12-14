<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read int $partNumber
 * @property-read string $url
 */
final class UploadPartUrlDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     partNumber: int,
     *     url: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
