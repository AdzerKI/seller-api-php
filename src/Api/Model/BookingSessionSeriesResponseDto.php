<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $advertisementId
 * @property-read string|null $title
 * @property-read string $variantId
 * @property-read string|null $variantName
 * @property-read list<string> $resourceIds
 * @property-read \DateTimeImmutable $startsOn
 * @property-read string $startTime
 * @property-read string $timeZone
 * @property-read \Opotopo\SellerApi\Api\Model\RecurrenceRule|null $recurrence
 * @property-read string|null $organizationId
 */
final class BookingSessionSeriesResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'startsOn' => \DateTimeImmutable::class,
        'recurrence' => \Opotopo\SellerApi\Api\Model\RecurrenceRule::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     advertisementId: string,
     *     title?: string,
     *     variantId: string,
     *     variantName?: string,
     *     resourceIds: list<string>,
     *     startsOn: string,
     *     startTime: string,
     *     timeZone: string,
     *     recurrence?: \Opotopo\SellerApi\Api\Model\RecurrenceRule,
     *     organizationId?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
