<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $classifier
 * @property-read string $code
 * @property-read list<\Opotopo\SellerApi\Api\Model\ProductCardDocumentDto>|null $documents
 */
final class ProductCardDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'documents' => [\Opotopo\SellerApi\Api\Model\ProductCardDocumentDto::class],
    ];

    /**
     * @param  array{
     *     classifier: string,
     *     code: string,
     *     documents?: list<\Opotopo\SellerApi\Api\Model\ProductCardDocumentDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
