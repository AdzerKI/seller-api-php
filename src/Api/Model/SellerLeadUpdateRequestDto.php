<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $stageId
 * @property-read string|null $managerUserId
 * @property-read array<string, mixed>|null $customValues
 */
final class SellerLeadUpdateRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     stageId?: string|null,
     *     managerUserId?: string|null,
     *     customValues?: array<string, mixed>|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
