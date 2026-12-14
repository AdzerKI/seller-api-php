<?php

namespace Opotopo\SellerApi;

use ArrayAccess;
use JsonSerializable;
use LogicException;

/**
 * @implements ArrayAccess<string, mixed>
 */
abstract class ApiModel implements ArrayAccess, JsonSerializable
{
    /**
     * @var array<string, class-string|array{class-string}>
     */
    protected const TYPES = [];

    /**
     * @param  array<string, mixed>  $data
     */
    public function __construct(private readonly array $data = []) {}

    /**
     * @param  list<array<string, mixed>>  $items
     * @return list<static>
     */
    public static function list(array $items): array
    {
        return array_map(static fn (array $item) => new static($item), $items);
    }

    public function __get(string $name): mixed
    {
        $value = $this->data[$name] ?? null;
        $type = static::TYPES[$name] ?? null;
        if ($value === null || $type === null) {
            return $value;
        }

        return is_array($type)
            ? array_map(static fn (mixed $item) => self::typed($type[0], $item), $value)
            : self::typed($type, $value);
    }

    public function __isset(string $name): bool
    {
        return isset($this->data[$name]);
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->data[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->data[$offset] ?? null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        throw new LogicException(static::class);
    }

    public function offsetUnset(mixed $offset): void
    {
        throw new LogicException(static::class);
    }

    public function jsonSerialize(): object
    {
        return (object) $this->data;
    }

    private static function typed(string $type, mixed $value): mixed
    {
        return $value instanceof $type ? $value : new $type($value);
    }
}
