<?php

namespace Opotopo\SellerApi\Api\Model;

final class FulfillmentCancellationCause
{
    public const PAYMENT_REFUSED = 'PAYMENT_REFUSED';

    public const PICKUP_EXPIRED = 'PICKUP_EXPIRED';

    public const BOOKING_PASS_WITHDRAWN = 'BOOKING_PASS_WITHDRAWN';

    public const BOOKING_CANCELLED = 'BOOKING_CANCELLED';

    public const SHIPMENT_RETURNED = 'SHIPMENT_RETURNED';

    public const SHIPMENT_LOST = 'SHIPMENT_LOST';

    public const RECEIPT_REFUSED = 'RECEIPT_REFUSED';
}
