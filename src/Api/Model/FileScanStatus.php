<?php

namespace Opotopo\SellerApi\Api\Model;

final class FileScanStatus
{
    public const UPLOADING = 'UPLOADING';

    public const PENDING = 'PENDING';

    public const CLEAN = 'CLEAN';

    public const QUARANTINED = 'QUARANTINED';

    public const REJECTED = 'REJECTED';
}
