<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $manager
 * @property-read string $name
 */
final class RepositoryPackageDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     manager: string,
     *     name: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
