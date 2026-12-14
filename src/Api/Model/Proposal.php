<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $leadId
 * @property-read string|null $stageId
 * @property-read array<string, mixed> $customValues
 * @property-read bool $applied
 * @property-read bool $applicable
 */
final class Proposal extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     leadId: string,
     *     stageId?: string,
     *     customValues: array<string, mixed>,
     *     applied: bool,
     *     applicable: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
