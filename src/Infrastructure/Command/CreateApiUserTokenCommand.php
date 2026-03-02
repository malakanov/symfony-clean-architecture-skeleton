<?php

declare(strict_types=1);

namespace App\Infrastructure\Command;

use App\Domain\ApiToken\Enum\RoleEnum;
use App\Domain\ApiToken\Repository\ApiTokenRepositoryInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

#[AsCommand(
    name: 'app:create-api-user-token',
    description: 'Create an API token',
)]
final class CreateApiUserTokenCommand extends Command
{
    public function __construct(
        #[Autowire(service: ApiTokenRepositoryInterface::class)]
        private readonly ApiTokenRepositoryInterface $apiTokenRepository,
    ) {
        parent::__construct();
    }

    #[\Override]
    protected function configure(): void
    {
        $this
            ->addArgument('identifier', InputArgument::OPTIONAL, 'Identifier for the token', 'api-user')
            ->addArgument('token', InputArgument::OPTIONAL, 'Custom token value')
            ->addArgument('role', InputArgument::OPTIONAL, 'The role of the user', RoleEnum::ROLE_API->value)
            ->addOption('expires-in-days', null, InputOption::VALUE_OPTIONAL, 'Expiration in days (omit for no expiry)');
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $symfonyStyle = new SymfonyStyle($input, $output);

        $identifier = (string) $input->getArgument('identifier');
        $tokenValue = $input->getArgument('token');
        $expiresInDays = $input->getOption('expires-in-days');
        $roleValue = $input->getArgument('role');

        $role = RoleEnum::tryFrom($roleValue);
        if (!$role instanceof RoleEnum) {
            $symfonyStyle->error(\sprintf('Invalid role: %s. Allowed roles: %s', $roleValue, implode(', ', array_column(RoleEnum::cases(), 'value'))));

            return Command::FAILURE;
        }

        $expiresAt = null;
        if (null !== $expiresInDays) {
            $days = (int) $expiresInDays;
            if ($days > 0) {
                $expiresAt = new \DateTimeImmutable()->modify(\sprintf('+%d days', $days));
            }
        }

        $apiTokenDto = $this->apiTokenRepository->createToken($identifier, [$role], $expiresAt, $tokenValue);

        $symfonyStyle->success('API token created');
        $symfonyStyle->table(
            ['ID', 'Identifier', 'Token', 'Roles', 'Active', 'Expires At'],
            [[
                $apiTokenDto->id,
                $apiTokenDto->identifier,
                $apiTokenDto->token,
                implode(', ', array_map(static fn (RoleEnum $roleEnum) => $roleEnum->value, $apiTokenDto->roles)),
                $apiTokenDto->active ? 'yes' : 'no',
                $apiTokenDto->expiresAt?->format('c') ?? 'never',
            ]]
        );

        return Command::SUCCESS;
    }
}
