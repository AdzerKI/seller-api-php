<?php

namespace Opotopo\SellerApi\Api\Model;

final class FulfillmentReturnCancelCause
{
    public const WITHDRAWN = 'WITHDRAWN';

    public const UNPAID = 'UNPAID';

    public const DROP_OFF_OVERDUE = 'DROP_OFF_OVERDUE';

    public const CARRIER_REFUSED = 'CARRIER_REFUSED';

    public const RETURNED_TO_SENDER = 'RETURNED_TO_SENDER';

    public const LOST = 'LOST';

    public const RECEIVED = 'RECEIVED';
}
