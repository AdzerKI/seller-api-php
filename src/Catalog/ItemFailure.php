<?php

namespace Opotopo\SellerApi\Catalog;

use Opotopo\SellerApi\ApiException;
use Opotopo\SellerApi\Problem;
use RuntimeException;

final class ItemFailure extends RuntimeException
{
    public const FILE_NOT_FOUND = 'FILE_NOT_FOUND';

    public const COVER_URL_AFTER_FILES = 'COVER_URL_AFTER_FILES';

    public const VALIDATION_ERROR = 'VALIDATION_ERROR';

    public const FILE_DETAIL = 'file';

    public function __construct(
        public readonly string $error,
        public readonly array $details = [],
        public readonly ?string $text = null,
    ) {
        parent::__construct($error);
    }

    public static function fromApi(ApiException $failure, array $details = []): self
    {
        $problem = $failure->problem();

        return new self(
            (string) ($problem['title'] ?? $failure->status()),
            array_merge($problem['errors'] ?? [], $problem['details'] ?? [], $details),
            Problem::message($failure, $details),
        );
    }
}
