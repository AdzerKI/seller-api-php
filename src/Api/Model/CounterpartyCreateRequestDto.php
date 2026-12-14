<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $personName
 * @property-read string|null $personInn
 * @property-read string|null $personUserId
 * @property-read bool|null $partner
 * @property-read bool|null $selfEmployed
 * @property-read list<\Opotopo\SellerApi\Api\Model\CounterpartyContactRequestDto>|null $contacts
 * @property-read string|null $managerUserId
 * @property-read string|null $notes
 * @property-read list<string>|null $tags
 * @property-read string|null $counterpartyOrganizationId
 * @property-read string|null $inn
 * @property-read string|null $kpp
 * @property-read bool|null $invite
 */
final class CounterpartyCreateRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'contacts' => [\Opotopo\SellerApi\Api\Model\CounterpartyContactRequestDto::class],
    ];

    /**
     * @param  array{
     *     personName?: string|null,
     *     personInn?: string|null,
     *     personUserId?: string|null,
     *     partner?: bool|null,
     *     selfEmployed?: bool|null,
     *     contacts?: list<\Opotopo\SellerApi\Api\Model\CounterpartyContactRequestDto>|null,
     *     managerUserId?: string|null,
     *     notes?: string|null,
     *     tags?: list<string>|null,
     *     counterpartyOrganizationId?: string|null,
     *     inn?: string|null,
     *     kpp?: string|null,
     *     invite?: bool|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
