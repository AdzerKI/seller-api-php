<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read int $columns Grid columns across the image width
 * @property-read list<int> $spans Opaque span of each grid row top to bottom as left and right cell edges, empty row — equal edges
 */
final class ImageSilhouetteDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     columns: int,
     *     spans: list<int>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
