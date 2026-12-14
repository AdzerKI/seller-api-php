<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string|null $organizationId
 * @property-read string $kind
 * @property-read string|null $counterpartyOrganizationId
 * @property-read string|null $personName
 * @property-read string|null $personInn
 * @property-read string|null $personUserId
 * @property-read bool $partner
 * @property-read bool $selfEmployed
 * @property-read bool|null $npdActive
 * @property-read \DateTimeImmutable|null $npdCheckedAt
 * @property-read \DateTimeImmutable|null $invitationExpiresAt
 * @property-read string|null $invitationState
 * @property-read string|null $targetOrganizationName
 * @property-read string|null $targetOrganizationInn
 * @property-read string|null $targetOrganizationKpp
 * @property-read string|null $targetOrganizationAddress
 * @property-read string|null $targetOrganizationPhone
 * @property-read string|null $targetOrganizationEmail
 * @property-read list<string>|null $targetOrganizationRiskFactors
 * @property-read list<\Opotopo\SellerApi\Api\Model\CounterpartyContactResponseDto> $contacts
 * @property-read string|null $managerUserId
 * @property-read \DateTimeImmutable|null $lastTouchAt
 * @property-read \DateTimeImmutable|null $nextContactAt
 * @property-read \DateTimeImmutable|null $nextContactOn
 * @property-read string|null $notes
 * @property-read list<string>|null $tags
 * @property-read \DateTimeImmutable $createdAt
 * @property-read \DateTimeImmutable $updatedAt
 */
final class CounterpartyResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'npdCheckedAt' => \DateTimeImmutable::class,
        'invitationExpiresAt' => \DateTimeImmutable::class,
        'contacts' => [\Opotopo\SellerApi\Api\Model\CounterpartyContactResponseDto::class],
        'lastTouchAt' => \DateTimeImmutable::class,
        'nextContactAt' => \DateTimeImmutable::class,
        'nextContactOn' => \DateTimeImmutable::class,
        'createdAt' => \DateTimeImmutable::class,
        'updatedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     organizationId?: string,
     *     kind: string,
     *     counterpartyOrganizationId?: string,
     *     personName?: string,
     *     personInn?: string,
     *     personUserId?: string,
     *     partner: bool,
     *     selfEmployed: bool,
     *     npdActive?: bool,
     *     npdCheckedAt?: string,
     *     invitationExpiresAt?: string,
     *     invitationState?: string,
     *     targetOrganizationName?: string,
     *     targetOrganizationInn?: string,
     *     targetOrganizationKpp?: string,
     *     targetOrganizationAddress?: string,
     *     targetOrganizationPhone?: string,
     *     targetOrganizationEmail?: string,
     *     targetOrganizationRiskFactors?: list<string>,
     *     contacts: list<\Opotopo\SellerApi\Api\Model\CounterpartyContactResponseDto>,
     *     managerUserId?: string,
     *     lastTouchAt?: string,
     *     nextContactAt?: string,
     *     nextContactOn?: string,
     *     notes?: string,
     *     tags?: list<string>,
     *     createdAt: string,
     *     updatedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
