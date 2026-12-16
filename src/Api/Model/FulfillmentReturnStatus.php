<?php

namespace Opotopo\SellerApi\Api\Model;

final class FulfillmentReturnStatus
{
    public const AWAITING_PAYMENT = 'AWAITING_PAYMENT';

    public const REVIEW = 'REVIEW';

    public const AWAITING_DROP_OFF = 'AWAITING_DROP_OFF';

    public const IN_TRANSIT = 'IN_TRANSIT';

    public const INSPECTION = 'INSPECTION';

    public const ACCEPTED = 'ACCEPTED';

    public const REJECTED = 'REJECTED';

    public const DELIVERED = 'DELIVERED';

    public const CANCELLED = 'CANCELLED';
}
