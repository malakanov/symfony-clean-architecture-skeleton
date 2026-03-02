<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

return App::config(
    [
        'framework' => [
            'default_locale' => 'ru',
            'translator' => [
                'default_path' => '%kernel.project_dir%/src/Infrastructure/Translations',
                'providers' => [],
            ],
        ],
    ]
);
