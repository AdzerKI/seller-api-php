<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $title
 * @property-read string|null $currency
 * @property-read string|null $content
 * @property-read list<\Opotopo\SellerApi\Api\Model\B2bDocumentLineItemRequestDto>|null $items
 * @property-read \DateTimeImmutable|null $validUntil
 */
final class ProposalUpdateRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'items' => [\Opotopo\SellerApi\Api\Model\B2bDocumentLineItemRequestDto::class],
        'validUntil' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     title: string,
     *     currency?: string|null,
     *     content?: string|null,
     *     items?: list<\Opotopo\SellerApi\Api\Model\B2bDocumentLineItemRequestDto>|null,
     *     validUntil?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
