<?php

namespace Opotopo\SellerApi\Api\Model;

final class LeadRuleFailure
{
    public const MEMBER_LEFT = 'MEMBER_LEFT';

    public const QUEUE_EMPTY = 'QUEUE_EMPTY';

    public const NO_MANAGER = 'NO_MANAGER';

    public const NO_CHANNEL = 'NO_CHANNEL';

    public const NO_CLIENT = 'NO_CLIENT';

    public const STAGE_OUTSIDE_PIPELINE = 'STAGE_OUTSIDE_PIPELINE';

    public const TEMPLATE_REMOVED = 'TEMPLATE_REMOVED';

    public const SPECIFICATION_LIMIT = 'SPECIFICATION_LIMIT';

    public const SEQUENCE_REMOVED = 'SEQUENCE_REMOVED';

    public const SEQUENCE_RUNNING = 'SEQUENCE_RUNNING';

    public const LEAD_CLOSED = 'LEAD_CLOSED';

    public const DELIVERY_FAILED = 'DELIVERY_FAILED';
}
