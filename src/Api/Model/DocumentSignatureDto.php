<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $signerName
 * @property-read string $signerContact
 * @property-read bool $issued
 * @property-read \DateTimeImmutable|null $completedAt
 * @property-read list<\Opotopo\SellerApi\Api\Model\Signature> $signatures
 */
final class DocumentSignatureDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'completedAt' => \DateTimeImmutable::class,
        'signatures' => [\Opotopo\SellerApi\Api\Model\Signature::class],
    ];

    /**
     * @param  array{
     *     id: string,
     *     signerName: string,
     *     signerContact: string,
     *     issued: bool,
     *     completedAt?: string,
     *     signatures: list<\Opotopo\SellerApi\Api\Model\Signature>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
