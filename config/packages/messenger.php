<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use App\Domain\HealthCheck\Event\HealthCheckedEvent;

return App::config(
    [
        'framework' => [
            'messenger' => [
                'transports' => [
                    'async' => env('MESSENGER_TRANSPORT_DSN'),
                    'failed' => 'doctrine://default?queue_name=failed',
                    'sync' => 'sync://',
                ],
                'failure_transport' => 'failed',
                'routing' => [
                    HealthCheckedEvent::class => 'async',
                ],
            ],
        ],
    ]
);
