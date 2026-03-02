<?php

declare(strict_types=1);

namespace App\Infrastructure\Command;

use App\Application\UseCase\HealthCheck\GetHealthCheckUseCase;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:health-check',
    description: 'Execute health check action',
)]
class HealthCheckCommand extends Command
{
    public function __construct(
        private readonly GetHealthCheckUseCase $getHealthCheckUseCase,
    ) {
        parent::__construct();
    }

    #[\Override]
    protected function configure(): void
    {
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $symfonyStyle = new SymfonyStyle($input, $output);
        $systemStatusDto = $this->getHealthCheckUseCase->execute();
        $symfonyStyle->success(json_encode($systemStatusDto));

        return Command::SUCCESS;
    }
}
