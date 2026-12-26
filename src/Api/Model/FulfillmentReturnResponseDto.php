<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $fulfillmentId
 * @property-read string $kind
 * @property-read bool $beforeReceipt
 * @property-read string $status
 * @property-read string|null $reason
 * @property-read string|null $description
 * @property-read list<\Opotopo\SellerApi\Api\Model\FileDto> $files
 * @property-read string|null $cancelCause
 * @property-read string|null $rejectionReason
 * @property-read list<\Opotopo\SellerApi\Api\Model\FileDto> $rejectionFiles
 * @property-read string|null $disputeId
 * @property-read bool $ownDelivery
 * @property-read string $deliveryPayer
 * @property-read float|null $deliveryPrice
 * @property-read float|null $refundAmount
 * @property-read float|null $cancellationFee
 * @property-read string|null $dropOffPointId
 * @property-read string $recipientName
 * @property-read string|null $recipientPhone
 * @property-read string $recipientAddressLine
 * @property-read string|null $recipientPostalCode
 * @property-read string|null $shipmentId
 * @property-read string|null $carrierName
 * @property-read string|null $trackingNumber
 * @property-read \DateTimeImmutable|null $dueAt
 * @property-read \DateTimeImmutable $createdAt
 * @property-read list<\Opotopo\SellerApi\Api\Model\FulfillmentReturnLineDto> $lines
 * @property-read list<string> $availableActions
 * @property-read \Opotopo\SellerApi\Api\Model\PaymentOrderResponseDto|null $payment
 */
final class FulfillmentReturnResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'files' => [\Opotopo\SellerApi\Api\Model\FileDto::class],
        'rejectionFiles' => [\Opotopo\SellerApi\Api\Model\FileDto::class],
        'dueAt' => \DateTimeImmutable::class,
        'createdAt' => \DateTimeImmutable::class,
        'lines' => [\Opotopo\SellerApi\Api\Model\FulfillmentReturnLineDto::class],
        'payment' => \Opotopo\SellerApi\Api\Model\PaymentOrderResponseDto::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     fulfillmentId: string,
     *     kind: string,
     *     beforeReceipt: bool,
     *     status: string,
     *     reason?: string,
     *     description?: string,
     *     files: list<\Opotopo\SellerApi\Api\Model\FileDto>,
     *     cancelCause?: string,
     *     rejectionReason?: string,
     *     rejectionFiles: list<\Opotopo\SellerApi\Api\Model\FileDto>,
     *     disputeId?: string,
     *     ownDelivery: bool,
     *     deliveryPayer: string,
     *     deliveryPrice?: float,
     *     refundAmount?: float,
     *     cancellationFee?: float,
     *     dropOffPointId?: string,
     *     recipientName: string,
     *     recipientPhone?: string,
     *     recipientAddressLine: string,
     *     recipientPostalCode?: string,
     *     shipmentId?: string,
     *     carrierName?: string,
     *     trackingNumber?: string,
     *     dueAt?: string,
     *     createdAt: string,
     *     lines: list<\Opotopo\SellerApi\Api\Model\FulfillmentReturnLineDto>,
     *     availableActions: list<string>,
     *     payment?: \Opotopo\SellerApi\Api\Model\PaymentOrderResponseDto,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
