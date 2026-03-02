<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Repository\User;

use App\Infrastructure\Entity\UserOrmEntity;
use App\Infrastructure\Repository\User\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

class UserRepositoryTest extends KernelTestCase
{
    private UserRepository $userRepository;
    private EntityManagerInterface $entityManager;

    #[\Override]
    protected function setUp(): void
    {
        self::bootKernel();

        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $this->userRepository = self::getContainer()->get(UserRepository::class);
    }

    public function testUpgradePasswordUpdatesPassword(): void
    {
        // Create a user first
        $userOrmEntity = new UserOrmEntity('test@example.com');
        $userOrmEntity->password = 'old_hash';

        $this->entityManager->persist($userOrmEntity);
        $this->entityManager->flush();

        // Upgrade password
        $newHash = 'new_hash_123';
        $this->userRepository->upgradePassword($userOrmEntity, $newHash);

        // Verify changes
        $this->entityManager->refresh($userOrmEntity);
        $this->assertSame($newHash, $userOrmEntity->getPassword());
    }

    public function testUpgradePasswordThrowsExceptionForUnsupportedUser(): void
    {
        $unsupportedUser = new class implements PasswordAuthenticatedUserInterface {
            public function getPassword(): ?string
            {
                return null;
            }
        };

        $this->expectException(UnsupportedUserException::class);
        $this->expectExceptionMessage('Instances of "');

        $this->userRepository->upgradePassword($unsupportedUser, 'new_hash');
    }
}
