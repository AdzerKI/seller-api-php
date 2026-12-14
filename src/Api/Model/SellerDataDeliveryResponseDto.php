<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $fulfillmentId
 * @property-read string $status
 * @property-read list<\Opotopo\SellerApi\Api\Model\DataDeliveryMaskDto> $deliveries
 */
final class SellerDataDeliveryResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'deliveries' => [\Opotopo\SellerApi\Api\Model\DataDeliveryMaskDto::class],
    ];

    /**
     * @param  array{
     *     fulfillmentId: string,
     *     status: string,
     *     deliveries: list<\Opotopo\SellerApi\Api\Model\DataDeliveryMaskDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
