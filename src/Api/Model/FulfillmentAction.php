<?php

namespace Opotopo\SellerApi\Api\Model;

final class FulfillmentAction
{
    public const DISPATCH = 'DISPATCH';

    public const HAND_OVER = 'HAND_OVER';

    public const DELIVER_DATA = 'DELIVER_DATA';

    public const SUBMIT_TASK = 'SUBMIT_TASK';

    public const DELIVER_WORK = 'DELIVER_WORK';

    public const REQUEST_REVISION = 'REQUEST_REVISION';

    public const REQUEST_EXTENSION = 'REQUEST_EXTENSION';

    public const ANSWER_EXTENSION = 'ANSWER_EXTENSION';

    public const RECEIVE = 'RECEIVE';

    public const CANCEL = 'CANCEL';

    public const REFUSE = 'REFUSE';

    public const _RETURN = 'RETURN';

    public const CLAIM_RETURN = 'CLAIM_RETURN';

    public const OPEN_DISPUTE = 'OPEN_DISPUTE';
}
