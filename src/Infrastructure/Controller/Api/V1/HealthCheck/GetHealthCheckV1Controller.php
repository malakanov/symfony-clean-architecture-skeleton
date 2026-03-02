<?php

declare(strict_types=1);

namespace App\Infrastructure\Controller\Api\V1\HealthCheck;

use App\Application\UseCase\HealthCheck\GetHealthCheckUseCase;
use App\Infrastructure\Controller\Api\ApiResponse;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Get(
    path: '/api/v1/health',
    tags: ['Health'],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Returns system health status',
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'data',
                        ref: '#/components/schemas/SystemStatusDto',
                    ),
                ],
            ),
        ),
    ],
)]
#[Route('/api/v1/health', name: 'health_check', methods: ['GET'])]
#[AsController]
readonly class GetHealthCheckV1Controller
{
    public function __construct(
        private GetHealthCheckUseCase $getHealthCheckUseCase,
    ) {
    }

    public function __invoke(): ApiResponse
    {
        return new ApiResponse($this->getHealthCheckUseCase->execute());
    }
}
