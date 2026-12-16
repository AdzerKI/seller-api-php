<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $driveNumber
 * @property-read int $documentNumber
 * @property-read int $sign
 * @property-read \DateTimeImmutable $issuedAt
 * @property-read string|null $qr
 */
final class SellerFiscalDocumentDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'issuedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     driveNumber: string,
     *     documentNumber: int,
     *     sign: int,
     *     issuedAt: string,
     *     qr?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
