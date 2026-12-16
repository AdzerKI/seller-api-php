<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $method
 * @property-read string $path
 * @property-read string|null $document
 */
final class UtmCallDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     method: string,
     *     path: string,
     *     document?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
