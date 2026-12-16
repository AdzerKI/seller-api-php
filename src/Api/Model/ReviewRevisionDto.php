<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read int|null $score
 * @property-read string|null $dealOutcome
 * @property-read string|null $comment
 * @property-read list<\Opotopo\SellerApi\Api\Model\FileDto>|null $photos
 * @property-read list<\Opotopo\SellerApi\Api\Model\FileDto>|null $productionPhotos
 */
final class ReviewRevisionDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'photos' => [\Opotopo\SellerApi\Api\Model\FileDto::class],
        'productionPhotos' => [\Opotopo\SellerApi\Api\Model\FileDto::class],
    ];

    /**
     * @param  array{
     *     score?: int,
     *     dealOutcome?: string,
     *     comment?: string,
     *     photos?: list<\Opotopo\SellerApi\Api\Model\FileDto>,
     *     productionPhotos?: list<\Opotopo\SellerApi\Api\Model\FileDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
