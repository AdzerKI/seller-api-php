<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $repositoryUrl
 */
final class PackageGitSourceRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     repositoryUrl: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
