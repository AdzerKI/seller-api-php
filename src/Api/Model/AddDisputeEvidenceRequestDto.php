<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $fileId
 * @property-read string|null $description
 */
final class AddDisputeEvidenceRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     fileId: string,
     *     description?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
