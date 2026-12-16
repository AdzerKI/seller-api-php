<?php

namespace Opotopo\SellerApi\Api\Model;

final class ReviewExclusionReason
{
    public const DEAL_NOT_COMPLETED = 'DEAL_NOT_COMPLETED';

    public const LINKED_PARTIES = 'LINKED_PARTIES';

    public const SUSPECTED_MANIPULATION = 'SUSPECTED_MANIPULATION';

    public const REPEATED_AUTHOR = 'REPEATED_AUTHOR';

    public const SERVICE_ACCOUNT = 'SERVICE_ACCOUNT';

    public const UNVERIFIED_AUTHOR = 'UNVERIFIED_AUTHOR';
}
