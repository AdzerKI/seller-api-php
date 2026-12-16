<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $advertisementId
 * @property-read string $title
 * @property-read string $mode
 * @property-read list<\Opotopo\SellerApi\Api\Model\BookingServiceVariant> $variants
 * @property-read list<\Opotopo\SellerApi\Api\Model\BookingRequirementDto> $requirements
 */
final class BookingDeskServiceResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'variants' => [\Opotopo\SellerApi\Api\Model\BookingServiceVariant::class],
        'requirements' => [\Opotopo\SellerApi\Api\Model\BookingRequirementDto::class],
    ];

    /**
     * @param  array{
     *     advertisementId: string,
     *     title: string,
     *     mode: string,
     *     variants: list<\Opotopo\SellerApi\Api\Model\BookingServiceVariant>,
     *     requirements: list<\Opotopo\SellerApi\Api\Model\BookingRequirementDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
