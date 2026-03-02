<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Security;

use App\Domain\ApiToken\DTO\ApiTokenDto;
use App\Domain\ApiToken\Enum\RoleEnum;
use App\Domain\ApiToken\Repository\ApiTokenRepositoryInterface;
use App\Infrastructure\Security\ApiTokenAuthenticator;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\HeaderBag;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\User\InMemoryUser;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;

final class ApiTokenAuthenticatorTest extends TestCase
{
    public function testSupports(): void
    {
        $apiTokenRepository = $this->createStub(ApiTokenRepositoryInterface::class);
        $apiTokenAuthenticator = new ApiTokenAuthenticator($apiTokenRepository);
        $request = $this->createStub(Request::class);

        $this->assertTrue($apiTokenAuthenticator->supports($request));
    }

    public function testAuthenticateMissingHeader(): void
    {
        $apiTokenRepository = $this->createStub(ApiTokenRepositoryInterface::class);
        $apiTokenAuthenticator = new ApiTokenAuthenticator($apiTokenRepository);
        $request = $this->createStub(Request::class);
        $headers = $this->createMock(HeaderBag::class);
        $request->headers = $headers;

        $headers->expects($this->once())
            ->method('get')
            ->with('Authorization', '')
            ->willReturn('');

        $this->expectException(AuthenticationException::class);
        $this->expectExceptionMessage('Missing bearer token');

        $apiTokenAuthenticator->authenticate($request);
    }

    public function testAuthenticateInvalidHeaderFormat(): void
    {
        $apiTokenRepository = $this->createStub(ApiTokenRepositoryInterface::class);
        $apiTokenAuthenticator = new ApiTokenAuthenticator($apiTokenRepository);
        $request = $this->createStub(Request::class);
        $headers = $this->createMock(HeaderBag::class);
        $request->headers = $headers;

        $headers->expects($this->once())
            ->method('get')
            ->with('Authorization', '')
            ->willReturn('Basic token');

        $this->expectException(AuthenticationException::class);
        $this->expectExceptionMessage('Missing bearer token');

        $apiTokenAuthenticator->authenticate($request);
    }

    public function testAuthenticateEmptyToken(): void
    {
        $apiTokenRepository = $this->createStub(ApiTokenRepositoryInterface::class);
        $apiTokenAuthenticator = new ApiTokenAuthenticator($apiTokenRepository);
        $request = $this->createStub(Request::class);
        $headers = $this->createMock(HeaderBag::class);
        $request->headers = $headers;

        $headers->expects($this->once())
            ->method('get')
            ->with('Authorization', '')
            ->willReturn('Bearer ');

        $this->expectException(AuthenticationException::class);
        $this->expectExceptionMessage('Invalid bearer token');

        $apiTokenAuthenticator->authenticate($request);
    }

    public function testAuthenticateTokenNotFound(): void
    {
        $apiTokenRepository = $this->createMock(ApiTokenRepositoryInterface::class);
        $apiTokenAuthenticator = new ApiTokenAuthenticator($apiTokenRepository);
        $request = $this->createStub(Request::class);
        $headers = $this->createMock(HeaderBag::class);
        $request->headers = $headers;

        $headers->expects($this->once())
            ->method('get')
            ->with('Authorization', '')
            ->willReturn('Bearer invalid-token');

        $apiTokenRepository->expects($this->once())
            ->method('findValidToken')
            ->with('invalid-token')
            ->willReturn(null);

        $this->expectException(AuthenticationException::class);
        $this->expectExceptionMessage('Invalid bearer token');

        $apiTokenAuthenticator->authenticate($request);
    }

    public function testAuthenticateSuccess(): void
    {
        $apiTokenRepository = $this->createMock(ApiTokenRepositoryInterface::class);
        $apiTokenAuthenticator = new ApiTokenAuthenticator($apiTokenRepository);
        $request = $this->createStub(Request::class);
        $headers = $this->createMock(HeaderBag::class);
        $request->headers = $headers;

        $headers->expects($this->once())
            ->method('get')
            ->with('Authorization', '')
            ->willReturn('Bearer valid-token');

        $apiTokenDto = new ApiTokenDto(
            id: 1,
            token: 'valid-token',
            identifier: 'user-identifier',
            roles: [RoleEnum::ROLE_API],
            active: true,
            expiresAt: new \DateTimeImmutable('+1 hour'),
        );

        $apiTokenRepository->expects($this->once())
            ->method('findValidToken')
            ->with('valid-token')
            ->willReturn($apiTokenDto);

        $passport = $apiTokenAuthenticator->authenticate($request);

        $this->assertInstanceOf(SelfValidatingPassport::class, $passport);
        $badge = $passport->getBadge(UserBadge::class);
        $this->assertInstanceOf(UserBadge::class, $badge);
        $this->assertEquals('user-identifier', $badge->getUserIdentifier());

        // Test user loader
        $userLoader = $badge->getUserLoader();
        $user = $userLoader('user-identifier');
        $this->assertInstanceOf(InMemoryUser::class, $user);
        $this->assertEquals('user-identifier', $user->getUserIdentifier());
        $this->assertEquals(['ROLE_API'], $user->getRoles());
    }

    public function testOnAuthenticationSuccess(): void
    {
        $apiTokenRepository = $this->createStub(ApiTokenRepositoryInterface::class);
        $apiTokenAuthenticator = new ApiTokenAuthenticator($apiTokenRepository);
        $request = $this->createStub(Request::class);
        $token = $this->createStub(TokenInterface::class);

        $this->assertNull($apiTokenAuthenticator->onAuthenticationSuccess($request, $token, 'main'));
    }

    public function testOnAuthenticationFailure(): void
    {
        $apiTokenRepository = $this->createStub(ApiTokenRepositoryInterface::class);
        $apiTokenAuthenticator = new ApiTokenAuthenticator($apiTokenRepository);
        $request = $this->createStub(Request::class);
        $authenticationException = new AuthenticationException('Auth failed');

        $response = $apiTokenAuthenticator->onAuthenticationFailure($request, $authenticationException);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_UNAUTHORIZED, $response->getStatusCode());

        $content = json_decode($response->getContent(), true);
        $this->assertEquals('Unauthorized', $content['error']);
    }
}
