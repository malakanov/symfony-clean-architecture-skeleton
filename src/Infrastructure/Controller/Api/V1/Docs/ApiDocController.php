<?php

declare(strict_types=1);

namespace App\Infrastructure\Controller\Api\V1\Docs;

use OpenApi\Attributes as OA;
use OpenApi\Generator;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Info(version: '1.0.0', description: 'This is an awesome app!', title: 'Symfony skeleton application')]
#[AsController]
final readonly class ApiDocController
{
    public function __construct(private KernelInterface $kernel)
    {
    }

    #[Route('/docs/api/v1/doc.json', name: 'swagger_json', methods: ['GET'])]
    public function json(): Response
    {
        $generator = new Generator();
        $openApi = $generator->generate([$this->kernel->getProjectDir().'/src']);

        return new Response($openApi->toJson(), Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    #[Route('/docs/api/v1', name: 'swagger_ui', methods: ['GET'])]
    public function ui(): Response
    {
        $html = <<<'HTML'
          <!DOCTYPE html>
          <html lang="en">
          <head>
            <meta charset="UTF-8">
            <title>API Docs</title>
            <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css">
          </head>
          <body>
            <div id="swagger-ui"></div>
            <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js"></script>
            <script>
              window.onload = () => {
                SwaggerUIBundle({ url: '/docs/api/v1/doc.json', dom_id: '#swagger-ui' });
              };
            </script>
          </body>
          </html>
        HTML;

        return new Response($html);
    }
}
