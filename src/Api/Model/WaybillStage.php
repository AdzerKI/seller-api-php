<?php

namespace Opotopo\SellerApi\Api\Model;

final class WaybillStage
{
    public const LOADED = 'LOADED';

    public const CARRIER_ACCEPTED = 'CARRIER_ACCEPTED';

    public const CARRIER_REJECTED = 'CARRIER_REJECTED';

    public const RECEIVED = 'RECEIVED';

    public const PARTIALLY_RECEIVED = 'PARTIALLY_RECEIVED';

    public const CONSIGNEE_REJECTED = 'CONSIGNEE_REJECTED';

    public const DELIVERED = 'DELIVERED';

    public const PARTIALLY_DELIVERED = 'PARTIALLY_DELIVERED';

    public const NOT_DELIVERED = 'NOT_DELIVERED';
}
