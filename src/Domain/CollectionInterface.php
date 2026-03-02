<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * @template T of object
 *
 * @extends \IteratorAggregate<int, T>
 */
interface CollectionInterface extends \Countable, \IteratorAggregate, \JsonSerializable
{
    /**
     * @param T ...$objects
     *
     * @return self<T>
     */
    public function add(object ...$objects): self;

    /**
     * @return T|null
     */
    public function get(int $index);

    public function count(): int;

    public function isEmpty(): bool;

    /**
     * @return \Traversable<int, T>
     */
    public function getIterator(): \Traversable;

    /**
     * @return array<int, T>
     */
    public function toArray(): array;

    /**
     * @return array<int, T>
     */
    public function jsonSerialize(): array;

    /**
     * @param callable(T): bool $callback
     *
     * @return static<T>
     */
    public function filter(callable $callback): self;

    /**
     * @template U
     *
     * @param callable(T): U $callback
     *
     * @return array<int, U>
     */
    public function map(callable $callback): array;
}
