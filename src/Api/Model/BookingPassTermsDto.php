<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read int|null $sessions
 * @property-read int $validityDays
 * @property-read string $start
 * @property-read int $freezeDays
 * @property-read list<\Opotopo\SellerApi\Api\Model\BookingPassScopeDto> $scope
 */
final class BookingPassTermsDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'scope' => [\Opotopo\SellerApi\Api\Model\BookingPassScopeDto::class],
    ];

    /**
     * @param  array{
     *     sessions?: int,
     *     validityDays: int,
     *     start: string,
     *     freezeDays: int,
     *     scope: list<\Opotopo\SellerApi\Api\Model\BookingPassScopeDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
