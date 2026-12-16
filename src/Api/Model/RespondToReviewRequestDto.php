<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $response
 */
final class RespondToReviewRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     response: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
