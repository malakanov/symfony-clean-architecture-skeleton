<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Domain\ApiToken\DTO\ApiTokenDto;
use App\Domain\ApiToken\Enum\RoleEnum;
use App\Domain\ApiToken\Repository\ApiTokenRepositoryInterface;
use App\Infrastructure\Controller\Api\ErrorApiResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\User\InMemoryUser;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;

final class ApiTokenAuthenticator extends AbstractAuthenticator
{
    public function __construct(private readonly ApiTokenRepositoryInterface $apiTokenRepository)
    {
    }

    #[\Override]
    public function supports(Request $request): bool
    {
        return true;
    }

    #[\Override]
    public function authenticate(Request $request): SelfValidatingPassport
    {
        $header = (string) $request->headers->get('Authorization', '');

        if (!str_starts_with($header, 'Bearer ')) {
            throw new AuthenticationException('Missing bearer token');
        }

        $token = trim(substr($header, 7));

        if ('' === $token) {
            throw new AuthenticationException('Invalid bearer token');
        }

        $apiToken = $this->apiTokenRepository->findValidToken($token);

        if (!$apiToken instanceof ApiTokenDto) {
            throw new AuthenticationException('Invalid bearer token');
        }

        $identifier = $apiToken->identifier;
        $roles = RoleEnum::toStrings($apiToken->roles);

        return new SelfValidatingPassport(
            new UserBadge(
                $identifier,
                static fn (string $userIdentifier): InMemoryUser => new InMemoryUser(username: $userIdentifier, password: null, roles: $roles),
            ),
        );
    }

    #[\Override]
    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        return null;
    }

    #[\Override]
    public function onAuthenticationFailure(Request $request, AuthenticationException $authenticationException): ErrorApiResponse
    {
        return new ErrorApiResponse('Unauthorized', Response::HTTP_UNAUTHORIZED);
    }
}
