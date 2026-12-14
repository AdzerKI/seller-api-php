<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read list<string>|null $advertisementIds
 * @property-read list<string>|null $modelNodeIds
 * @property-read string|null $collectionId
 */
final class MoveCollectionItemsRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     advertisementIds?: list<string>|null,
     *     modelNodeIds?: list<string>|null,
     *     collectionId?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
