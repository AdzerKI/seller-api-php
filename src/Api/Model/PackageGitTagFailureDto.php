<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $tag
 * @property-read string $commit
 * @property-read \Opotopo\SellerApi\Api\Model\GitSyncFailureDto $failure
 */
final class PackageGitTagFailureDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'failure' => \Opotopo\SellerApi\Api\Model\GitSyncFailureDto::class,
    ];

    /**
     * @param  array{
     *     tag: string,
     *     commit: string,
     *     failure: \Opotopo\SellerApi\Api\Model\GitSyncFailureDto,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
