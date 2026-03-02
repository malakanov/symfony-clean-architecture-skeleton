<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Command;

use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Tester\CommandTester;

class HealthCheckCommandTest extends KernelTestCase
{
    public function testSomething(): void
    {
        $kernel = self::bootKernel();
        $application = new Application($kernel);
        $command = $application->find('app:health-check');
        $commandTester = new CommandTester($command);

        $commandTester->execute(['command' => $command->getName()]);

        $output = $commandTester->getDisplay();
        $this->assertStringContainsString('[OK]', $output);
        $this->assertStringContainsString('"status":"healthy"', $output);
        $this->assertEquals(0, $commandTester->getStatusCode());
    }
}
