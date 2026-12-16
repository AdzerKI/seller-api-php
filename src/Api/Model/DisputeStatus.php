<?php

namespace Opotopo\SellerApi\Api\Model;

final class DisputeStatus
{
    public const OPEN = 'OPEN';

    public const IN_MEDIATION = 'IN_MEDIATION';

    public const AWAITING_EVIDENCE = 'AWAITING_EVIDENCE';

    public const APPEALED = 'APPEALED';

    public const CANCELLED = 'CANCELLED';

    public const RESOLVED = 'RESOLVED';
}
