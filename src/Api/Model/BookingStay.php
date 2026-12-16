<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \DateTimeImmutable $startsOn
 * @property-read string $startTime
 * @property-read \DateTimeImmutable $endsOn
 * @property-read string $endTime
 * @property-read int $guests
 * @property-read \Opotopo\SellerApi\Api\Model\StayQuoteDto $quote
 * @property-read list<\Opotopo\SellerApi\Api\Model\StayRefundStepDto> $refundSteps
 */
final class BookingStay extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'startsOn' => \DateTimeImmutable::class,
        'endsOn' => \DateTimeImmutable::class,
        'quote' => \Opotopo\SellerApi\Api\Model\StayQuoteDto::class,
        'refundSteps' => [\Opotopo\SellerApi\Api\Model\StayRefundStepDto::class],
    ];

    /**
     * @param  array{
     *     startsOn: string,
     *     startTime: string,
     *     endsOn: string,
     *     endTime: string,
     *     guests: int,
     *     quote: \Opotopo\SellerApi\Api\Model\StayQuoteDto,
     *     refundSteps: list<\Opotopo\SellerApi\Api\Model\StayRefundStepDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
