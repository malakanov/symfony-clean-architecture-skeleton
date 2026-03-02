<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

return App::config(
    [
        'parameters' => [
            'app.name' => '%env(resolve:APP_NAME)%',
        ],
        'services' => [
            '_defaults' => [
                'autowire' => true,
                'autoconfigure' => true,
            ],
            'App\\' => [
                'resource' => '../src/',
                'exclude' => [
                    '../src/Infrastructure/Kernel.php',
                ],
            ],
        ],
    ]
);

