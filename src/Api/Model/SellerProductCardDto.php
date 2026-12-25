<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $classifier
 * @property-read string $code Код товара по классификатору, с разделителями разрядов либо без
 * @property-read list<\Opotopo\SellerApi\Api\Model\ProductCardDocumentDto>|null $documents Документы о соответствии. Без поля документы объявления остаются при прежнем коде и снимаются при смене кода, пустой перечень снимает их всегда
 */
final class SellerProductCardDto extends \Opotopo\SellerApi\ApiModel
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
