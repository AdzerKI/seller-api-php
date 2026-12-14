<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $operation
 * @property-read float|null $creditPayment
 * @property-read string $state
 * @property-read int|null $fiscalDocumentNumber
 * @property-read int|null $fiscalSign
 * @property-read string|null $failureText
 */
final class MovementReceiptDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     id: string,
     *     operation: string,
     *     creditPayment?: float,
     *     state: string,
     *     fiscalDocumentNumber?: int,
     *     fiscalSign?: int,
     *     failureText?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
