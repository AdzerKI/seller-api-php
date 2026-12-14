<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $coverage
 * @property-read int $windowDays
 */
final class ReturnTermsDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     coverage: string,
     *     windowDays: int,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
