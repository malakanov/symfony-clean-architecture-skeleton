<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

return App::config(
    [
        'when@dev' => [
            'maker' => [
                'root_namespace' => 'App\Infrastructure',
                'generate_final_classes' => true,
                'generate_final_entities' => false,
            ],
        ],
    ]
);
