<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * @template T of object
 *
 * @implements CollectionInterface<T>
 */
abstract class AbstractCollection implements CollectionInterface
{
    /**
     * @var array<int, T>
     */
    protected array $items = [];

    /**
     * @param array<int, T> $items
     */
    final public function __construct(array $items = [])
    {
        foreach ($items as $item) {
            $this->add($item);
        }
    }

    /**
     * @return self<T>
     */
    #[\Override]
    public function add(object ...$objects): self
    {
        foreach ($objects as $object) {
            $this->validateType(object: $object);
            $this->items[] = $object;
        }

        return $this;
    }

    /**
     * @return T|null
     */
    #[\Override]
    public function get(int $index)
    {
        return $this->items[$index] ?? null;
    }

    #[\Override]
    public function count(): int
    {
        return \count($this->items);
    }

    #[\Override]
    public function isEmpty(): bool
    {
        return [] === $this->items;
    }

    #[\Override]
    public function getIterator(): \Traversable
    {
        return new \ArrayIterator($this->items);
    }

    /**
     * @return array<int, T>
     */
    #[\Override]
    public function toArray(): array
    {
        return $this->items;
    }

    #[\Override]
    public function jsonSerialize(): array
    {
        return $this->items;
    }

    /**
     * @param callable(T): bool $callback
     */
    #[\Override]
    public function filter(callable $callback): static
    {
        return new static(array_filter($this->items, $callback));
    }

    /**
     * @template U
     *
     * @param callable(T): U $callback
     *
     * @return array<int, U>
     */
    #[\Override]
    public function map(callable $callback): array
    {
        return array_map($callback, $this->items);
    }

    abstract protected function getType(): string;

    private function validateType(object $object): void
    {
        if ($object::class !== $this->getType()) {
            throw new \InvalidArgumentException('Invalid object type for collection, expected instance of '.$this->getType());
        }
    }
}
