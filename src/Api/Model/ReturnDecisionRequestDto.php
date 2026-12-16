<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read bool $accepted
 * @property-read string|null $reason
 * @property-read list<string>|null $fileIds
 */
final class ReturnDecisionRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     accepted: bool,
     *     reason?: string|null,
     *     fileIds?: list<string>|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
