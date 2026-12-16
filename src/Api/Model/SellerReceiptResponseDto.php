<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $kind
 * @property-read string $status
 * @property-read list<\Opotopo\SellerApi\Api\Model\SellerReceiptItemDto> $items
 * @property-read float $amount
 * @property-read \Opotopo\SellerApi\Api\Model\SellerFiscalDocumentDto|null $fiscalDocument
 */
final class SellerReceiptResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'items' => [\Opotopo\SellerApi\Api\Model\SellerReceiptItemDto::class],
        'fiscalDocument' => \Opotopo\SellerApi\Api\Model\SellerFiscalDocumentDto::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     kind: string,
     *     status: string,
     *     items: list<\Opotopo\SellerApi\Api\Model\SellerReceiptItemDto>,
     *     amount: float,
     *     fiscalDocument?: \Opotopo\SellerApi\Api\Model\SellerFiscalDocumentDto,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
