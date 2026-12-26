<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read int $documentNumber
 * @property-read string $type
 * @property-read string $locationId
 * @property-read string|null $locationName
 * @property-read string|null $targetLocationId
 * @property-read string|null $targetLocationName
 * @property-read string|null $counterpartyId
 * @property-read string|null $counterpartyName
 * @property-read string $authorId
 * @property-read string|null $authorName
 * @property-read string|null $note
 * @property-read string $source
 * @property-read string $state
 * @property-read \DateTimeImmutable|null $postedAt
 * @property-read bool $acceptance
 * @property-read \DateTimeImmutable|null $receivedAt
 * @property-read string|null $reversedMovementId
 * @property-read bool $cancellable
 * @property-read list<\Opotopo\SellerApi\Api\Model\MovementLineDto> $lines
 * @property-read list<\Opotopo\SellerApi\Api\Model\MovementPendingLineDto> $pendingLines
 * @property-read list<string> $closingDocumentTypes
 * @property-read bool $shippable
 * @property-read bool $payable
 * @property-read list<\Opotopo\SellerApi\Api\Model\MovementPaymentDto> $payments
 * @property-read string|null $debtCounterpartyId
 * @property-read string|null $debtCounterpartyName
 * @property-read \DateTimeImmutable|null $debtDueOn
 * @property-read \Opotopo\SellerApi\Api\Model\RecurrenceRule|null $debtRecurrence
 * @property-read string|null $settlementPlace
 * @property-read string|null $buyerPhone
 * @property-read string|null $buyerEmail
 * @property-read \Opotopo\SellerApi\Api\Model\VeterinaryRecipientDto|null $recipient
 * @property-read string|null $vehicleNumber
 * @property-read string|null $transportStorage
 * @property-read list<\Opotopo\SellerApi\Api\Model\MovementReceiptDto> $receipts
 * @property-read list<\Opotopo\SellerApi\Api\Model\MovementVeterinaryDto> $veterinary
 * @property-read list<\Opotopo\SellerApi\Api\Model\EgaisOperationDto> $egais
 * @property-read float $quantity
 * @property-read float|null $amount
 * @property-read float|null $goodsAmount
 * @property-read float|null $costAmount
 * @property-read float|null $extraCost
 * @property-read \DateTimeImmutable $createdAt
 */
final class MovementResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'postedAt' => \DateTimeImmutable::class,
        'receivedAt' => \DateTimeImmutable::class,
        'lines' => [\Opotopo\SellerApi\Api\Model\MovementLineDto::class],
        'pendingLines' => [\Opotopo\SellerApi\Api\Model\MovementPendingLineDto::class],
        'payments' => [\Opotopo\SellerApi\Api\Model\MovementPaymentDto::class],
        'debtDueOn' => \DateTimeImmutable::class,
        'debtRecurrence' => \Opotopo\SellerApi\Api\Model\RecurrenceRule::class,
        'recipient' => \Opotopo\SellerApi\Api\Model\VeterinaryRecipientDto::class,
        'receipts' => [\Opotopo\SellerApi\Api\Model\MovementReceiptDto::class],
        'veterinary' => [\Opotopo\SellerApi\Api\Model\MovementVeterinaryDto::class],
        'egais' => [\Opotopo\SellerApi\Api\Model\EgaisOperationDto::class],
        'createdAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     documentNumber: int,
     *     type: string,
     *     locationId: string,
     *     locationName?: string,
     *     targetLocationId?: string,
     *     targetLocationName?: string,
     *     counterpartyId?: string,
     *     counterpartyName?: string,
     *     authorId: string,
     *     authorName?: string,
     *     note?: string,
     *     source: string,
     *     state: string,
     *     postedAt?: string,
     *     acceptance: bool,
     *     receivedAt?: string,
     *     reversedMovementId?: string,
     *     cancellable: bool,
     *     lines: list<\Opotopo\SellerApi\Api\Model\MovementLineDto>,
     *     pendingLines: list<\Opotopo\SellerApi\Api\Model\MovementPendingLineDto>,
     *     closingDocumentTypes: list<string>,
     *     shippable: bool,
     *     payable: bool,
     *     payments: list<\Opotopo\SellerApi\Api\Model\MovementPaymentDto>,
     *     debtCounterpartyId?: string,
     *     debtCounterpartyName?: string,
     *     debtDueOn?: string,
     *     debtRecurrence?: \Opotopo\SellerApi\Api\Model\RecurrenceRule,
     *     settlementPlace?: string,
     *     buyerPhone?: string,
     *     buyerEmail?: string,
     *     recipient?: \Opotopo\SellerApi\Api\Model\VeterinaryRecipientDto,
     *     vehicleNumber?: string,
     *     transportStorage?: string,
     *     receipts: list<\Opotopo\SellerApi\Api\Model\MovementReceiptDto>,
     *     veterinary: list<\Opotopo\SellerApi\Api\Model\MovementVeterinaryDto>,
     *     egais: list<\Opotopo\SellerApi\Api\Model\EgaisOperationDto>,
     *     quantity: float,
     *     amount?: float,
     *     goodsAmount?: float,
     *     costAmount?: float,
     *     extraCost?: float,
     *     createdAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
