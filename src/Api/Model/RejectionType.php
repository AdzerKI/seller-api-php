<?php

namespace Opotopo\SellerApi\Api\Model;

final class RejectionType
{
    public const INVALID_DOCUMENTS = 'INVALID_DOCUMENTS';

    public const INAPPROPRIATE_CONTENT = 'INAPPROPRIATE_CONTENT';

    public const SPAM = 'SPAM';

    public const FRAUD = 'FRAUD';

    public const MISLEADING = 'MISLEADING';

    public const KEYWORD_STUFFING = 'KEYWORD_STUFFING';

    public const CONTACT = 'CONTACT';

    public const OFFENSIVE_LANGUAGE = 'OFFENSIVE_LANGUAGE';

    public const DUPLICATE = 'DUPLICATE';

    public const LOW_QUALITY = 'LOW_QUALITY';

    public const POLICY_VIOLATION = 'POLICY_VIOLATION';

    public const COPYRIGHT_VIOLATION = 'COPYRIGHT_VIOLATION';

    public const WATERMARK = 'WATERMARK';

    public const OVERLAY_CONTACT = 'OVERLAY_CONTACT';

    public const FILE_SCAN_REJECTED = 'FILE_SCAN_REJECTED';

    public const CATEGORY_REQUIREMENTS = 'CATEGORY_REQUIREMENTS';

    public const OTHER = 'OTHER';
}
