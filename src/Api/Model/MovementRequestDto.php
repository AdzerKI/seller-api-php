<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $type
 * @property-read string $locationId
 * @property-read string|null $targetLocationId
 * @property-read bool|null $acceptance
 * @property-read string|null $counterpartyId
 * @property-read string|null $note
 * @property-read list<\Opotopo\SellerApi\Api\Model\MovementPaymentDto>|null $payments
 * @property-read string|null $debtCounterpartyId
 * @property-read \DateTimeImmutable|null $debtDueOn
 * @property-read \Opotopo\SellerApi\Api\Model\RecurrenceRule|null $debtRecurrence
 * @property-read string|null $settlementPlace
 * @property-read string|null $buyerPhone
 * @property-read string|null $buyerEmail
 * @property-read \Opotopo\SellerApi\Api\Model\VeterinaryRecipientDto|null $recipient
 * @property-read string|null $vehicleNumber
 * @property-read string|null $transportStorage
 * @property-read float|null $extraCost
 * @property-read bool|null $allowCorrection
 * @property-read list<\Opotopo\SellerApi\Api\Model\MovementLineRequestDto> $lines
 */
final class MovementRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'payments' => [\Opotopo\SellerApi\Api\Model\MovementPaymentDto::class],
        'debtDueOn' => \DateTimeImmutable::class,
        'debtRecurrence' => \Opotopo\SellerApi\Api\Model\RecurrenceRule::class,
        'recipient' => \Opotopo\SellerApi\Api\Model\VeterinaryRecipientDto::class,
        'lines' => [\Opotopo\SellerApi\Api\Model\MovementLineRequestDto::class],
    ];

    /**
     * @param  array{
     *     type: string,
     *     locationId: string,
     *     targetLocationId?: string|null,
     *     acceptance?: bool|null,
     *     counterpartyId?: string|null,
     *     note?: string|null,
     *     payments?: list<\Opotopo\SellerApi\Api\Model\MovementPaymentDto>|null,
     *     debtCounterpartyId?: string|null,
     *     debtDueOn?: string|null,
     *     debtRecurrence?: \Opotopo\SellerApi\Api\Model\RecurrenceRule|null,
     *     settlementPlace?: string|null,
     *     buyerPhone?: string|null,
     *     buyerEmail?: string|null,
     *     recipient?: \Opotopo\SellerApi\Api\Model\VeterinaryRecipientDto|null,
     *     vehicleNumber?: string|null,
     *     transportStorage?: string|null,
     *     extraCost?: float|null,
     *     allowCorrection?: bool|null,
     *     lines: list<\Opotopo\SellerApi\Api\Model\MovementLineRequestDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
