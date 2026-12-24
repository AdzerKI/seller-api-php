<?php

namespace Opotopo\SellerApi\Api\Model;

final class FulfillmentCancellationCause
{
    public const PAYMENT_REFUSED = 'PAYMENT_REFUSED';

    public const PICKUP_EXPIRED = 'PICKUP_EXPIRED';

    public const BOOKING_PASS_WITHDRAWN = 'BOOKING_PASS_WITHDRAWN';
}
