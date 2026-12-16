<?php

namespace Opotopo\SellerApi\Api\Model;

final class StockMovementType
{
    public const RECEIPT = 'RECEIPT';

    public const SALE = 'SALE';

    public const CUSTOMER_RETURN = 'CUSTOMER_RETURN';

    public const SUPPLIER_RETURN = 'SUPPLIER_RETURN';

    public const WRITE_OFF = 'WRITE_OFF';

    public const TRANSFER = 'TRANSFER';

    public const STOCKTAKE = 'STOCKTAKE';

    public const ASSEMBLY = 'ASSEMBLY';

    public const PLACEMENT = 'PLACEMENT';

    public const REVALUATION = 'REVALUATION';
}
