<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read bool $edo
 * @property-read bool $original
 * @property-read list<\Opotopo\SellerApi\Api\Model\AttachmentResponseDto> $scans
 */
final class B2bDocumentCarrierResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'scans' => [\Opotopo\SellerApi\Api\Model\AttachmentResponseDto::class],
    ];

    /**
     * @param  array{
     *     edo: bool,
     *     original: bool,
     *     scans: list<\Opotopo\SellerApi\Api\Model\AttachmentResponseDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
