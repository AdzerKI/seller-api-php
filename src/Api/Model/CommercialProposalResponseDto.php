<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $organizationId
 * @property-read string|null $organizationName
 * @property-read string|null $organizationInn
 * @property-read string|null $counterpartyId
 * @property-read string|null $counterpartyName
 * @property-read string|null $counterpartyInn
 * @property-read string|null $leadId
 * @property-read string|null $basisProposalId
 * @property-read string|null $managerUserId
 * @property-read string $proposalType
 * @property-read string $status
 * @property-read string $title
 * @property-read string|null $content
 * @property-read list<\Opotopo\SellerApi\Api\Model\B2bDocumentLineItem>|null $items
 * @property-read string $currency
 * @property-read float|null $subtotal
 * @property-read float|null $vatTotal
 * @property-read float|null $totalAmount
 * @property-read \DateTimeImmutable|null $validUntil
 * @property-read \DateTimeImmutable|null $plannedDeliveryOn
 * @property-read float|null $paidAmount
 * @property-read \DateTimeImmutable|null $sentAt
 * @property-read string|null $shareUrl
 * @property-read \DateTimeImmutable|null $viewedAt
 * @property-read \DateTimeImmutable|null $respondedAt
 * @property-read string|null $responseNotes
 * @property-read \Opotopo\SellerApi\Api\Model\DocumentApprovalDto|null $approval
 * @property-read \Opotopo\SellerApi\Api\Model\DocumentSignatureDto|null $signature
 * @property-read bool $signatureAvailable
 * @property-read \DateTimeImmutable $createdAt
 * @property-read \DateTimeImmutable $updatedAt
 */
final class CommercialProposalResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'items' => [\Opotopo\SellerApi\Api\Model\B2bDocumentLineItem::class],
        'validUntil' => \DateTimeImmutable::class,
        'plannedDeliveryOn' => \DateTimeImmutable::class,
        'sentAt' => \DateTimeImmutable::class,
        'viewedAt' => \DateTimeImmutable::class,
        'respondedAt' => \DateTimeImmutable::class,
        'approval' => \Opotopo\SellerApi\Api\Model\DocumentApprovalDto::class,
        'signature' => \Opotopo\SellerApi\Api\Model\DocumentSignatureDto::class,
        'createdAt' => \DateTimeImmutable::class,
        'updatedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     organizationId: string,
     *     organizationName?: string,
     *     organizationInn?: string,
     *     counterpartyId?: string,
     *     counterpartyName?: string,
     *     counterpartyInn?: string,
     *     leadId?: string,
     *     basisProposalId?: string,
     *     managerUserId?: string,
     *     proposalType: string,
     *     status: string,
     *     title: string,
     *     content?: string,
     *     items?: list<\Opotopo\SellerApi\Api\Model\B2bDocumentLineItem>,
     *     currency: string,
     *     subtotal?: float,
     *     vatTotal?: float,
     *     totalAmount?: float,
     *     validUntil?: string,
     *     plannedDeliveryOn?: string,
     *     paidAmount?: float,
     *     sentAt?: string,
     *     shareUrl?: string,
     *     viewedAt?: string,
     *     respondedAt?: string,
     *     responseNotes?: string,
     *     approval?: \Opotopo\SellerApi\Api\Model\DocumentApprovalDto,
     *     signature?: \Opotopo\SellerApi\Api\Model\DocumentSignatureDto,
     *     signatureAvailable: bool,
     *     createdAt: string,
     *     updatedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
