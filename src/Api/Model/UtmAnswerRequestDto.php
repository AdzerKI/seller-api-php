<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $instanceId
 * @property-read \Opotopo\SellerApi\Api\Model\UtmAnswerDto $answer
 */
final class UtmAnswerRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'answer' => \Opotopo\SellerApi\Api\Model\UtmAnswerDto::class,
    ];

    /**
     * @param  array{
     *     instanceId: string,
     *     answer: \Opotopo\SellerApi\Api\Model\UtmAnswerDto,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
