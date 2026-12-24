<?php

namespace Opotopo\SellerApi\Api\Model;

final class StockMovementSource
{
    public const MANUAL = 'MANUAL';

    public const IMPORT = 'IMPORT';

    public const FEED = 'FEED';

    public const MARKETPLACE = 'MARKETPLACE';

    public const RESERVATION = 'RESERVATION';

    public const SELLER_API = 'SELLER_API';

    public const ENROLLMENT = 'ENROLLMENT';

    public const B2_B_DOCUMENT = 'B2B_DOCUMENT';

    public const INCOMING_DOCUMENT = 'INCOMING_DOCUMENT';

    public const SUPPLIER_ORDER = 'SUPPLIER_ORDER';

    public const SUPPLIER_CLAIM = 'SUPPLIER_CLAIM';

    public const LEAD = 'LEAD';

    public const PRODUCTION_RELEASE = 'PRODUCTION_RELEASE';

    public const PRODUCTION_SCRAP = 'PRODUCTION_SCRAP';

    public const PRODUCTION_TRANSFER = 'PRODUCTION_TRANSFER';

    public const TRANSFER_SHORTAGE = 'TRANSFER_SHORTAGE';

    public const TRANSFER_SURPLUS = 'TRANSFER_SURPLUS';

    public const MAINTENANCE_WORK = 'MAINTENANCE_WORK';
}
