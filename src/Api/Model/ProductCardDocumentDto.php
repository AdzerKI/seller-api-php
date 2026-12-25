<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $kind
 * @property-read string $number
 * @property-read \DateTimeImmutable $date
 * @property-read string|null $url
 */
final class ProductCardDocumentDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'date' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     kind: string,
     *     number: string,
     *     date: string,
     *     url?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
