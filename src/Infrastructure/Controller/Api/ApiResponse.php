<?php

declare(strict_types=1);

namespace App\Infrastructure\Controller\Api;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ApiResponse extends JsonResponse
{
    /**
     * @param array<string, string|string[]> $headers
     */
    public function __construct(mixed $data = null, int $status = Response::HTTP_OK, array $headers = [], bool $json = false)
    {
        parent::__construct(['data' => $data], $status, $headers, $json);
    }
}
