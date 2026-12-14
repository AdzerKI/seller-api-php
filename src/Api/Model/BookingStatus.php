<?php

namespace Opotopo\SellerApi\Api\Model;

final class BookingStatus
{
    public const HOLD = 'HOLD';

    public const OFFERED = 'OFFERED';

    public const AWAITING_PAYMENT = 'AWAITING_PAYMENT';

    public const PENDING = 'PENDING';

    public const CONFIRMED = 'CONFIRMED';

    public const CANCELLED = 'CANCELLED';

    public const NO_SHOW = 'NO_SHOW';

    public const COMPLETED = 'COMPLETED';
}
