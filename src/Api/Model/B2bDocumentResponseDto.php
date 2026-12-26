<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string|null $organizationId
 * @property-read string|null $organizationName
 * @property-read string|null $organizationInn
 * @property-read string $counterpartyId
 * @property-read string|null $counterpartyName
 * @property-read string|null $counterpartyInn
 * @property-read string $direction
 * @property-read string $documentType
 * @property-read string $number
 * @property-read string $status
 * @property-read string $currency
 * @property-read list<\Opotopo\SellerApi\Api\Model\B2bDocumentLineItem> $items
 * @property-read \Opotopo\SellerApi\Api\Model\B2bDocumentDetails|null $details
 * @property-read string|null $waybillCarrierName
 * @property-read \Opotopo\SellerApi\Api\Model\ElectronicWaybillResponseDto|null $electronicWaybill
 * @property-read string|null $notes
 * @property-read string|null $branchId
 * @property-read string|null $bankAccountId
 * @property-read string|null $signatoryId
 * @property-read string|null $sourceDocumentId
 * @property-read string|null $sourceProposalId
 * @property-read string|null $leadId
 * @property-read string|null $chainLinkId
 * @property-read bool $chainLinkAvailable
 * @property-read string|null $chainLinkExecutorId
 * @property-read string|null $contractId
 * @property-read \Opotopo\SellerApi\Api\Model\B2bDocumentCarrierResponseDto $carrier
 * @property-read \Opotopo\SellerApi\Api\Model\DocumentApprovalDto|null $approval
 * @property-read \Opotopo\SellerApi\Api\Model\DocumentSignatureDto|null $signature
 * @property-read bool $signatureAvailable
 * @property-read string|null $stockMovementId
 * @property-read bool $stockSaleAvailable
 * @property-read bool $stockReserveAvailable
 * @property-read bool $stockReceiptAvailable
 * @property-read bool $editAvailable
 * @property-read bool $cancelAvailable
 * @property-read bool $markPaidAvailable
 * @property-read \Opotopo\SellerApi\Api\Model\SupplierDecisionResponseDto|null $supplierDecision
 * @property-read bool $supplierDecisionAvailable
 * @property-read bool $supplierOrderInvoiceAvailable
 * @property-read \Opotopo\SellerApi\Api\Model\ClaimResolutionResponseDto|null $claimResolution
 * @property-read bool $claimDecisionAvailable
 * @property-read float $subtotal
 * @property-read float $vatTotal
 * @property-read float $totalAmount
 * @property-read float $paidAmount
 * @property-read \DateTimeImmutable|null $issuedAt
 * @property-read \DateTimeImmutable|null $dueDate
 * @property-read \DateTimeImmutable|null $paidAt
 * @property-read \DateTimeImmutable|null $sentAt
 * @property-read string|null $shareUrl
 * @property-read \Opotopo\SellerApi\Api\Model\InvoiceRemindersDto|null $reminders
 * @property-read \DateTimeImmutable|null $viewedAt
 * @property-read \DateTimeImmutable $createdAt
 * @property-read \DateTimeImmutable $updatedAt
 */
final class B2bDocumentResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'items' => [\Opotopo\SellerApi\Api\Model\B2bDocumentLineItem::class],
        'details' => \Opotopo\SellerApi\Api\Model\B2bDocumentDetails::class,
        'electronicWaybill' => \Opotopo\SellerApi\Api\Model\ElectronicWaybillResponseDto::class,
        'carrier' => \Opotopo\SellerApi\Api\Model\B2bDocumentCarrierResponseDto::class,
        'approval' => \Opotopo\SellerApi\Api\Model\DocumentApprovalDto::class,
        'signature' => \Opotopo\SellerApi\Api\Model\DocumentSignatureDto::class,
        'supplierDecision' => \Opotopo\SellerApi\Api\Model\SupplierDecisionResponseDto::class,
        'claimResolution' => \Opotopo\SellerApi\Api\Model\ClaimResolutionResponseDto::class,
        'issuedAt' => \DateTimeImmutable::class,
        'dueDate' => \DateTimeImmutable::class,
        'paidAt' => \DateTimeImmutable::class,
        'sentAt' => \DateTimeImmutable::class,
        'reminders' => \Opotopo\SellerApi\Api\Model\InvoiceRemindersDto::class,
        'viewedAt' => \DateTimeImmutable::class,
        'createdAt' => \DateTimeImmutable::class,
        'updatedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     organizationId?: string,
     *     organizationName?: string,
     *     organizationInn?: string,
     *     counterpartyId: string,
     *     counterpartyName?: string,
     *     counterpartyInn?: string,
     *     direction: string,
     *     documentType: string,
     *     number: string,
     *     status: string,
     *     currency: string,
     *     items: list<\Opotopo\SellerApi\Api\Model\B2bDocumentLineItem>,
     *     details?: \Opotopo\SellerApi\Api\Model\B2bDocumentDetails,
     *     waybillCarrierName?: string,
     *     electronicWaybill?: \Opotopo\SellerApi\Api\Model\ElectronicWaybillResponseDto,
     *     notes?: string,
     *     branchId?: string,
     *     bankAccountId?: string,
     *     signatoryId?: string,
     *     sourceDocumentId?: string,
     *     sourceProposalId?: string,
     *     leadId?: string,
     *     chainLinkId?: string,
     *     chainLinkAvailable: bool,
     *     chainLinkExecutorId?: string,
     *     contractId?: string,
     *     carrier: \Opotopo\SellerApi\Api\Model\B2bDocumentCarrierResponseDto,
     *     approval?: \Opotopo\SellerApi\Api\Model\DocumentApprovalDto,
     *     signature?: \Opotopo\SellerApi\Api\Model\DocumentSignatureDto,
     *     signatureAvailable: bool,
     *     stockMovementId?: string,
     *     stockSaleAvailable: bool,
     *     stockReserveAvailable: bool,
     *     stockReceiptAvailable: bool,
     *     editAvailable: bool,
     *     cancelAvailable: bool,
     *     markPaidAvailable: bool,
     *     supplierDecision?: \Opotopo\SellerApi\Api\Model\SupplierDecisionResponseDto,
     *     supplierDecisionAvailable: bool,
     *     supplierOrderInvoiceAvailable: bool,
     *     claimResolution?: \Opotopo\SellerApi\Api\Model\ClaimResolutionResponseDto,
     *     claimDecisionAvailable: bool,
     *     subtotal: float,
     *     vatTotal: float,
     *     totalAmount: float,
     *     paidAmount: float,
     *     issuedAt?: string,
     *     dueDate?: string,
     *     paidAt?: string,
     *     sentAt?: string,
     *     shareUrl?: string,
     *     reminders?: \Opotopo\SellerApi\Api\Model\InvoiceRemindersDto,
     *     viewedAt?: string,
     *     createdAt: string,
     *     updatedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
