<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $inquiryId
 * @property-read string $advertisementId
 * @property-read int $advertisementNumber
 * @property-read float|null $price
 * @property-read string|null $chatId
 * @property-read array<string, list<string>>|null $attributes
 * @property-read \DateTimeImmutable $occurredAt
 */
final class DealInquiryCreatedWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'occurredAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     inquiryId: string,
     *     advertisementId: string,
     *     advertisementNumber: int,
     *     price?: float,
     *     chatId?: string,
     *     attributes?: array<string, list<string>>,
     *     occurredAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
