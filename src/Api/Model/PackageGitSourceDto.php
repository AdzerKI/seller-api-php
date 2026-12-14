<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $repositoryUrl
 * @property-read string $deployPublicKey
 * @property-read string $webhookUrl
 * @property-read bool $syncRequested
 * @property-read \Opotopo\SellerApi\Api\Model\GitSyncFailureDto|null $failure
 * @property-read list<\Opotopo\SellerApi\Api\Model\PackageGitTagFailureDto> $tagFailures
 */
final class PackageGitSourceDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'failure' => \Opotopo\SellerApi\Api\Model\GitSyncFailureDto::class,
        'tagFailures' => [\Opotopo\SellerApi\Api\Model\PackageGitTagFailureDto::class],
    ];

    /**
     * @param  array{
     *     repositoryUrl: string,
     *     deployPublicKey: string,
     *     webhookUrl: string,
     *     syncRequested: bool,
     *     failure?: \Opotopo\SellerApi\Api\Model\GitSyncFailureDto,
     *     tagFailures: list<\Opotopo\SellerApi\Api\Model\PackageGitTagFailureDto>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
