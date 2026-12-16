<?php

namespace Opotopo\SellerApi\Api\Model;

final class EgaisRefusal
{
    public const REJECTED = 'REJECTED';

    public const COUNTERPARTY_REJECTED = 'COUNTERPARTY_REJECTED';

    public const COUNTERPARTY_DIFFERENCES = 'COUNTERPARTY_DIFFERENCES';

    public const CERTIFICATE_SHORTAGE = 'CERTIFICATE_SHORTAGE';

    public const MARKS_REQUIRED = 'MARKS_REQUIRED';

    public const OUTCOME_UNKNOWN = 'OUTCOME_UNKNOWN';

    public const WITHDRAWN = 'WITHDRAWN';

    public const DISCONNECTED = 'DISCONNECTED';
}
