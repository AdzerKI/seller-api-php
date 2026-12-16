<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string|null $positionId
 * @property-read string|null $pendingLineId
 * @property-read string $action
 * @property-read string $state
 * @property-read list<string> $certificateIds
 * @property-read string|null $refusal
 * @property-read string|null $refusalText
 */
final class MovementVeterinaryDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     id: string,
     *     positionId?: string,
     *     pendingLineId?: string,
     *     action: string,
     *     state: string,
     *     certificateIds: list<string>,
     *     refusal?: string,
     *     refusalText?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
