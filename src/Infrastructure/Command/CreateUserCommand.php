<?php

declare(strict_types=1);

namespace App\Infrastructure\Command;

use App\Infrastructure\Entity\UserOrmEntity;
use App\Infrastructure\Repository\User\UserRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-user',
    description: 'Creates a new user',
)]
class CreateUserCommand extends Command
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly UserPasswordHasherInterface $userPasswordHasher,
    ) {
        parent::__construct();
    }

    #[\Override]
    protected function configure(): void
    {
        $this
            ->addArgument('email', InputArgument::REQUIRED, 'The email of the user')
            ->addArgument('password', InputArgument::REQUIRED, 'The password of the user')
            ->addArgument('role', InputArgument::OPTIONAL, 'The role of the user', 'ROLE_USER');
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $symfonyStyle = new SymfonyStyle($input, $output);
        $email = $input->getArgument('email');
        $password = $input->getArgument('password');
        $role = $input->getArgument('role');

        $userOrmEntity = new UserOrmEntity($email);
        $hashedPassword = $this->userPasswordHasher->hashPassword($userOrmEntity, $password);
        $userOrmEntity->password = $hashedPassword;
        $userOrmEntity->roles = [(string) $role];

        $this->userRepository->upgradePassword($userOrmEntity, $hashedPassword);

        $symfonyStyle->success(\sprintf('User %s created with role %s', $email, $role));

        return Command::SUCCESS;
    }
}
