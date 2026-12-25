<?php

namespace Opotopo\SellerApi\Sync;

interface ItemStore
{
    public const LISTED_FAILURES = 100;

    public const SKU_LENGTH = 64;

    /**
     * @return array<array-key, ItemState>
     */
    public function load(string $catalog): array;

    public function save(string $catalog, ItemState $state): void;

    /**
     * @param  list<string>  $keys
     */
    public function delete(string $catalog, array $keys): void;
}
