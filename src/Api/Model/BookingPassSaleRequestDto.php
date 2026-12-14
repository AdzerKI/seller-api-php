<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $advertisementId
 * @property-read string $variantId
 * @property-read string $phone
 * @property-read float $price
 * @property-read int|null $sessionsLeft
 * @property-read \DateTimeImmutable|null $endsOn
 */
final class BookingPassSaleRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'endsOn' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     advertisementId: string,
     *     variantId: string,
     *     phone: string,
     *     price: float,
     *     sessionsLeft?: int|null,
     *     endsOn?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
