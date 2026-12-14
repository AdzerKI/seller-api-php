<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $contactName
 * @property-read string $contactPhone
 */
final class BookingContactRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     contactName: string,
     *     contactPhone: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
