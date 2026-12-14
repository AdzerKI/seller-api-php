<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read list<\Opotopo\SellerApi\Api\Model\ArchiveEntryDto> $entries
 * @property-read bool $truncated
 */
final class ArchiveListingDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'entries' => [\Opotopo\SellerApi\Api\Model\ArchiveEntryDto::class],
    ];

    /**
     * @param  array{
     *     entries: list<\Opotopo\SellerApi\Api\Model\ArchiveEntryDto>,
     *     truncated: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
