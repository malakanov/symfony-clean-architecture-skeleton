<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

return App::config(
    [
        'framework' => [
            'secret' => '%env(APP_SECRET)%',
            'serializer' => [
                'name_converter' => 'serializer.name_converter.camel_case_to_snake_case',
            ],
            'session' => true,
        ],
        'when@test' => [
            'framework' => [
                'test' => true,
                'session' => [
                    'storage_factory_id' => 'session.storage.factory.mock_file',
                ],
            ],
        ],
    ]
);

