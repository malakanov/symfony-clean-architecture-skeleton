<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Database;

use Doctrine\DBAL\Connection;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class DatabaseConnectionTest extends KernelTestCase
{
    public function testSelectOneReturnsOne(): void
    {
        self::bootKernel();
        $connection = self::getContainer()->get(Connection::class);
        $result = $connection->fetchOne('SELECT 1');
        $this->assertSame(1, (int) $result);
    }
}
