<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $resourceId
 * @property-read list<string> $takenNights
 * @property-read list<string> $closedDays
 */
final class BookingStayUnitResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     resourceId: string,
     *     takenNights: list<string>,
     *     closedDays: list<string>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
