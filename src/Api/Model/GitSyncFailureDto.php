<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $code
 * @property-read array<string, string> $details
 */
final class GitSyncFailureDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     code: string,
     *     details: array<string, string>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
