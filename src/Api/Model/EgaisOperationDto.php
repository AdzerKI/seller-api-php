<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $action
 * @property-read string $state
 * @property-read string|null $registrationId
 * @property-read string|null $refusal
 * @property-read string|null $refusalText
 * @property-read bool $repeatable
 */
final class EgaisOperationDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     id: string,
     *     action: string,
     *     state: string,
     *     registrationId?: string,
     *     refusal?: string,
     *     refusalText?: string,
     *     repeatable: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
