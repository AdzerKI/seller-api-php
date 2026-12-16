<?php

namespace Opotopo\SellerApi\Api\Model;

final class DisputeReason
{
    public const NOT_RECEIVED = 'NOT_RECEIVED';

    public const NOT_AS_DESCRIBED = 'NOT_AS_DESCRIBED';

    public const FILE_NOT_OPENING = 'FILE_NOT_OPENING';

    public const INCOMPLETE_PACKAGE = 'INCOMPLETE_PACKAGE';

    public const WRONG_FORMAT = 'WRONG_FORMAT';

    public const DAMAGED_IN_DELIVERY = 'DAMAGED_IN_DELIVERY';

    public const RETURN_REJECTED = 'RETURN_REJECTED';

    public const OTHER = 'OTHER';
}
