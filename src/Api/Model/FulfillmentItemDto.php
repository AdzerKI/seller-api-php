<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $advertisementId
 * @property-read int|null $advertisementNumber
 * @property-read string|null $title
 * @property-read string|null $variantId
 * @property-read string|null $variantName
 * @property-read string|null $sku
 * @property-read float $quantity
 * @property-read string $quantityUnit
 * @property-read float $amount
 * @property-read bool $marked
 * @property-read \DateTimeImmutable|null $revokedAt
 * @property-read \DateTimeImmutable|null $returnUntil
 * @property-read float $returnedQuantity
 * @property-read float $refundedQuantity
 * @property-read float $restockedQuantity
 * @property-read string|null $dataDelivery
 * @property-read list<\Opotopo\SellerApi\Api\Model\DataDeliveryMaskDto> $dataDeliveries
 * @property-read string|null $buyerDataLabel
 * @property-read string|null $buyerData
 * @property-read string|null $subscriptionId
 * @property-read \Opotopo\SellerApi\Api\Model\FulfillmentItemIssuanceDto|null $issuance
 */
final class FulfillmentItemDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'revokedAt' => \DateTimeImmutable::class,
        'returnUntil' => \DateTimeImmutable::class,
        'dataDeliveries' => [\Opotopo\SellerApi\Api\Model\DataDeliveryMaskDto::class],
        'issuance' => \Opotopo\SellerApi\Api\Model\FulfillmentItemIssuanceDto::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     advertisementId: string,
     *     advertisementNumber?: int,
     *     title?: string,
     *     variantId?: string,
     *     variantName?: string,
     *     sku?: string,
     *     quantity: float,
     *     quantityUnit: string,
     *     amount: float,
     *     marked: bool,
     *     revokedAt?: string,
     *     returnUntil?: string,
     *     returnedQuantity: float,
     *     refundedQuantity: float,
     *     restockedQuantity: float,
     *     dataDelivery?: string,
     *     dataDeliveries: list<\Opotopo\SellerApi\Api\Model\DataDeliveryMaskDto>,
     *     buyerDataLabel?: string,
     *     buyerData?: string,
     *     subscriptionId?: string,
     *     issuance?: \Opotopo\SellerApi\Api\Model\FulfillmentItemIssuanceDto,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
