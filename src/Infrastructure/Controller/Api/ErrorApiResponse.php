<?php

declare(strict_types=1);

namespace App\Infrastructure\Controller\Api;

use Symfony\Component\HttpFoundation\JsonResponse;

class ErrorApiResponse extends JsonResponse
{
    /**
     * @param array<string, string|string[]> $headers
     */
    public function __construct(mixed $error = null, int $status = 500, array $headers = [], bool $json = false)
    {
        parent::__construct(['data' => null, 'error' => $error], $status, $headers, $json);
    }
}
