<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read list<\Opotopo\SellerApi\Api\Model\ReturnLineDto> $lines
 * @property-read \Opotopo\SellerApi\Api\Model\ReturnDeliveryRequestDto|null $delivery
 */
final class FulfillmentReturnRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'lines' => [\Opotopo\SellerApi\Api\Model\ReturnLineDto::class],
        'delivery' => \Opotopo\SellerApi\Api\Model\ReturnDeliveryRequestDto::class,
    ];

    /**
     * @param  array{
     *     lines: list<\Opotopo\SellerApi\Api\Model\ReturnLineDto>,
     *     delivery?: \Opotopo\SellerApi\Api\Model\ReturnDeliveryRequestDto|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
