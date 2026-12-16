<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $advertisementId
 * @property-read bool $available
 * @property-read \Opotopo\SellerApi\Api\Model\StayQuoteDto|null $quote
 */
final class BookingStayQuoteResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'quote' => \Opotopo\SellerApi\Api\Model\StayQuoteDto::class,
    ];

    /**
     * @param  array{
     *     advertisementId: string,
     *     available: bool,
     *     quote?: \Opotopo\SellerApi\Api\Model\StayQuoteDto,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
