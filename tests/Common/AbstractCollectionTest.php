<?php

declare(strict_types=1);

namespace App\Tests\Common;

use App\Domain\AbstractCollection;
use App\Tests\Fixtures\SimpleObject;
use PHPUnit\Framework\TestCase;

class AbstractCollectionTest extends TestCase
{
    public function testAddElement(): void
    {
        $collection = new class extends AbstractCollection {
            protected function getType(): string
            {
                return SimpleObject::class;
            }
        };

        $collection->add(new SimpleObject(name: 'name', value: 1));
        $collection->add(new SimpleObject(name: 'name', value: 2));
        $collection->add(new SimpleObject(name: 'name', value: 3));

        $this->assertEquals(
            expected: [
                new SimpleObject(name: 'name', value: 1),
                new SimpleObject(name: 'name', value: 2),
                new SimpleObject(name: 'name', value: 3),
            ],
            actual: $collection->toArray()
        );
    }

    public function testEmpty(): void
    {
        $collection = new class extends AbstractCollection {
            protected function getType(): string
            {
                return SimpleObject::class;
            }
        };

        $this->assertTrue($collection->isEmpty());
    }

    public function testValidateType(): void
    {
        $collection = new class extends AbstractCollection {
            protected function getType(): string
            {
                return SimpleObject::class;
            }
        };

        $this->expectException(\InvalidArgumentException::class);
        $collection->add(new \stdClass());
    }
}
