<?php

namespace Opotopo\SellerApi\Api\Model;

final class PaymentStatus
{
    public const PENDING = 'PENDING';

    public const INITIATED = 'INITIATED';

    public const PROCESSING = 'PROCESSING';

    public const SUCCEEDED = 'SUCCEEDED';

    public const FAILED = 'FAILED';

    public const CANCELLED = 'CANCELLED';
}
