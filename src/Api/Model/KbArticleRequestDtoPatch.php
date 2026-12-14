<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $categoryId
 * @property-read string|null $kind
 * @property-read string|null $title
 * @property-read string|null $titleEn
 * @property-read string|null $content
 * @property-read string|null $contentEn
 * @property-read string|null $status
 * @property-read string|null $visibility
 * @property-read list<string>|null $catalogCategoryIds
 * @property-read string|null $advertiser
 * @property-read string|null $erid
 * @property-read string|null $verifierId
 * @property-read string|null $verificationPeriod
 * @property-read bool|null $commentsDisabled
 */
final class KbArticleRequestDtoPatch extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     categoryId?: string|null,
     *     kind?: string|null,
     *     title?: string,
     *     titleEn?: string|null,
     *     content?: string,
     *     contentEn?: string|null,
     *     status?: string|null,
     *     visibility?: string|null,
     *     catalogCategoryIds?: list<string>|null,
     *     advertiser?: string|null,
     *     erid?: string|null,
     *     verifierId?: string|null,
     *     verificationPeriod?: string|null,
     *     commentsDisabled?: bool|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
