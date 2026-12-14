<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $advertisementId
 * @property-read string|null $variantId
 * @property-read list<string|null> $resourceIds
 */
final class BookingVisitItemRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     advertisementId: string,
     *     variantId?: string|null,
     *     resourceIds: list<string|null>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
