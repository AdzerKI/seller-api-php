<?php

namespace Opotopo\SellerApi\Api\Model;

final class ProductCardCheckReason
{
    public const CODE_UNKNOWN = 'CODE_UNKNOWN';

    public const MARKED_PRODUCT = 'MARKED_PRODUCT';

    public const SELLER_NOT_PARTICIPANT = 'SELLER_NOT_PARTICIPANT';

    public const GTIN_MISSING = 'GTIN_MISSING';

    public const GTIN_NOT_FOUND = 'GTIN_NOT_FOUND';

    public const DOCUMENT_MISSING = 'DOCUMENT_MISSING';

    public const DOCUMENT_NOT_FOUND = 'DOCUMENT_NOT_FOUND';

    public const DOCUMENT_DATE_MISMATCH = 'DOCUMENT_DATE_MISMATCH';

    public const DOCUMENT_STATUS = 'DOCUMENT_STATUS';

    public const DOCUMENT_COUNTRY = 'DOCUMENT_COUNTRY';

    public const DOCUMENT_LINK_MISMATCH = 'DOCUMENT_LINK_MISMATCH';

    public const DOCUMENT_CODE_MISMATCH = 'DOCUMENT_CODE_MISMATCH';

    public const DOCUMENT_SUSPENDED_IN_RF = 'DOCUMENT_SUSPENDED_IN_RF';

    public const REGISTRY_UNAVAILABLE = 'REGISTRY_UNAVAILABLE';
}
