<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read int $status
 * @property-read string $body
 */
final class UtmAnswerDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     status: int,
     *     body: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
