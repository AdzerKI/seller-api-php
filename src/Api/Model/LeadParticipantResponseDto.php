<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $counterpartyId
 * @property-read string|null $counterpartyName
 * @property-read bool $client
 * @property-read string|null $roleId
 * @property-read string|null $contactId
 * @property-read string|null $contactName
 */
final class LeadParticipantResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     counterpartyId: string,
     *     counterpartyName?: string,
     *     client: bool,
     *     roleId?: string,
     *     contactId?: string,
     *     contactName?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
