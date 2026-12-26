<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $orderId
 * @property-read string $buyerId
 * @property-read string $sellerId
 * @property-read string|null $organizationId
 * @property-read string|null $payerOrganizationId
 * @property-read string|null $basketId
 * @property-read string|null $sellerName
 * @property-read string $method
 * @property-read string $status
 * @property-read float $amount
 * @property-read string|null $deliveryCountryCode
 * @property-read int|null $deliveryDivisionId
 * @property-read string|null $deliveryAddressLine
 * @property-read string|null $deliveryPostalCode
 * @property-read float|null $deliveryLatitude
 * @property-read float|null $deliveryLongitude
 * @property-read string|null $recipientName
 * @property-read string|null $recipientPhone
 * @property-read string|null $deliveryComment
 * @property-read string|null $pickupLocationId
 * @property-read string|null $pickupLocationName
 * @property-read string|null $pickupAddressLine
 * @property-read float|null $pickupLatitude
 * @property-read float|null $pickupLongitude
 * @property-read string|null $pickupCode
 * @property-read \DateTimeImmutable|null $pickupDueAt
 * @property-read string|null $carrierPointId
 * @property-read string|null $carrierPointCity
 * @property-read string|null $carrierPointName
 * @property-read string|null $carrierPointAddressLine
 * @property-read string|null $carrierPointType
 * @property-read string|null $tariffCarrierName
 * @property-read float|null $deliveryPrice
 * @property-read \Opotopo\SellerApi\Api\Model\RefusalDeductionDto|null $refusalDeduction
 * @property-read \Opotopo\SellerApi\Api\Model\SellerRefusalDto|null $sellerRefusal
 * @property-read \Opotopo\SellerApi\Api\Model\ReturnTermsDto|null $returnTerms
 * @property-read float|null $sellerInstallationAmount
 * @property-read string|null $shipmentId
 * @property-read string|null $carrierName
 * @property-read string|null $trackingNumber
 * @property-read \DateTimeImmutable|null $dispatchDueAt
 * @property-read bool $dispatchOverdue
 * @property-read \DateTimeImmutable|null $dispatchedAt
 * @property-read \DateTimeImmutable|null $receivedAt
 * @property-read \DateTimeImmutable|null $autoConfirmAt
 * @property-read \DateTimeImmutable|null $cancelledAt
 * @property-read string|null $cancellationReason
 * @property-read string|null $cancellationCause
 * @property-read bool $refundPending
 * @property-read \DateTimeImmutable $createdAt
 * @property-read bool $trackingRequired
 * @property-read list<string> $availableActions
 * @property-read list<\Opotopo\SellerApi\Api\Model\FulfillmentItemDto> $items
 * @property-read \Opotopo\SellerApi\Api\Model\FulfillmentWorkDto|null $work
 */
final class FulfillmentResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'pickupDueAt' => \DateTimeImmutable::class,
        'refusalDeduction' => \Opotopo\SellerApi\Api\Model\RefusalDeductionDto::class,
        'sellerRefusal' => \Opotopo\SellerApi\Api\Model\SellerRefusalDto::class,
        'returnTerms' => \Opotopo\SellerApi\Api\Model\ReturnTermsDto::class,
        'dispatchDueAt' => \DateTimeImmutable::class,
        'dispatchedAt' => \DateTimeImmutable::class,
        'receivedAt' => \DateTimeImmutable::class,
        'autoConfirmAt' => \DateTimeImmutable::class,
        'cancelledAt' => \DateTimeImmutable::class,
        'createdAt' => \DateTimeImmutable::class,
        'items' => [\Opotopo\SellerApi\Api\Model\FulfillmentItemDto::class],
        'work' => \Opotopo\SellerApi\Api\Model\FulfillmentWorkDto::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     orderId: string,
     *     buyerId: string,
     *     sellerId: string,
     *     organizationId?: string,
     *     payerOrganizationId?: string,
     *     basketId?: string,
     *     sellerName?: string,
     *     method: string,
     *     status: string,
     *     amount: float,
     *     deliveryCountryCode?: string,
     *     deliveryDivisionId?: int,
     *     deliveryAddressLine?: string,
     *     deliveryPostalCode?: string,
     *     deliveryLatitude?: float,
     *     deliveryLongitude?: float,
     *     recipientName?: string,
     *     recipientPhone?: string,
     *     deliveryComment?: string,
     *     pickupLocationId?: string,
     *     pickupLocationName?: string,
     *     pickupAddressLine?: string,
     *     pickupLatitude?: float,
     *     pickupLongitude?: float,
     *     pickupCode?: string,
     *     pickupDueAt?: string,
     *     carrierPointId?: string,
     *     carrierPointCity?: string,
     *     carrierPointName?: string,
     *     carrierPointAddressLine?: string,
     *     carrierPointType?: string,
     *     tariffCarrierName?: string,
     *     deliveryPrice?: float,
     *     refusalDeduction?: \Opotopo\SellerApi\Api\Model\RefusalDeductionDto,
     *     sellerRefusal?: \Opotopo\SellerApi\Api\Model\SellerRefusalDto,
     *     returnTerms?: \Opotopo\SellerApi\Api\Model\ReturnTermsDto,
     *     sellerInstallationAmount?: float,
     *     shipmentId?: string,
     *     carrierName?: string,
     *     trackingNumber?: string,
     *     dispatchDueAt?: string,
     *     dispatchOverdue: bool,
     *     dispatchedAt?: string,
     *     receivedAt?: string,
     *     autoConfirmAt?: string,
     *     cancelledAt?: string,
     *     cancellationReason?: string,
     *     cancellationCause?: string,
     *     refundPending: bool,
     *     createdAt: string,
     *     trackingRequired: bool,
     *     availableActions: list<string>,
     *     items: list<\Opotopo\SellerApi\Api\Model\FulfillmentItemDto>,
     *     work?: \Opotopo\SellerApi\Api\Model\FulfillmentWorkDto,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
