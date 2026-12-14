<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $item
 * @property-read bool $done
 */
final class ScriptMark extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     item: string,
     *     done: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}
