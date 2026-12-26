<?php

namespace Opotopo\SellerApi\Api\Model;

final class ReturnReason
{
    public const NOT_SUITABLE = 'NOT_SUITABLE';

    public const CHANGED_MIND = 'CHANGED_MIND';

    public const ARRIVED_DEFECTIVE = 'ARRIVED_DEFECTIVE';

    public const BROKE_IN_USE = 'BROKE_IN_USE';

    public const USED = 'USED';

    public const INCOMPLETE = 'INCOMPLETE';

    public const COUNTERFEIT = 'COUNTERFEIT';

    public const NOT_AS_DESCRIBED = 'NOT_AS_DESCRIBED';

    public const WRONG_ITEM = 'WRONG_ITEM';

    public const ITEM_DAMAGED = 'ITEM_DAMAGED';

    public const PACKAGE_DAMAGED = 'PACKAGE_DAMAGED';

    public const ITEM_AND_PACKAGE_DAMAGED = 'ITEM_AND_PACKAGE_DAMAGED';

    public const SHELF_LIFE_EXPIRED = 'SHELF_LIFE_EXPIRED';

    public const DELIVERY_OVERDUE = 'DELIVERY_OVERDUE';
}
