<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $modelNodeId
 * @property-read bool $created
 * @property-read string|null $error
 * @property-read array<string, mixed>|null $errorDetails
 */
final class SellerModelSyncResultDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     modelNodeId?: string,
     *     created: bool,
     *     error?: string,
     *     errorDetails?: array<string, mixed>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
