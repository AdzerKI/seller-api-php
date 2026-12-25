<?php

namespace Opotopo\SellerApi\Catalog;

interface KeyedCatalogSource extends CatalogSource
{
    /**
     * @param  list<string>  $keys
     * @return iterable<ItemRecord>
     */
    public function recordsOf(array $keys): iterable;
}
