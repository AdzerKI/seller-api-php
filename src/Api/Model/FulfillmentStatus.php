<?php

namespace Opotopo\SellerApi\Api\Model;

final class FulfillmentStatus
{
    public const PENDING = 'PENDING';

    public const SHIPPED = 'SHIPPED';

    public const READY_FOR_PICKUP = 'READY_FOR_PICKUP';

    public const DELIVERED = 'DELIVERED';

    public const RECEIVED = 'RECEIVED';

    public const CANCELLED = 'CANCELLED';
}
