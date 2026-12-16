<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $organizationId
 * @property-read list<string>|null $status
 * @property-read \DateTimeImmutable|null $from
 * @property-read \DateTimeImmutable|null $to
 */
final class FulfillmentExportRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'from' => \DateTimeImmutable::class,
        'to' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     organizationId?: string|null,
     *     status?: list<string>|null,
     *     from?: string|null,
     *     to?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
