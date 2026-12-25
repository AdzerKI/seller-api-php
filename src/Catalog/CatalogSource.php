<?php

namespace Opotopo\SellerApi\Catalog;

interface CatalogSource
{
    /**
     * @return array<string, mixed>
     */
    public function mapping(): array;

    /**
     * @return iterable<ItemRecord>
     */
    public function records(): iterable;
}
