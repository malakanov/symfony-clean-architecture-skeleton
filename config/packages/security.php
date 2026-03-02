<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

return App::config(
    [
        'security' => [
            'password_hashers' => [
                'Symfony\\Component\\Security\\Core\\User\\PasswordAuthenticatedUserInterface' => 'auto',
            ],
            'providers' => [
                'app_user_provider' => [
                    'entity' => [
                        'class' => 'App\\Infrastructure\\Entity\\UserOrmEntity',
                        'property' => 'email',
                    ],
                ],
                'api_users' => [
                    'memory' => [
                        'users' => [
                            'api-user' => [
                                'password' => null,
                                'roles' => 'ROLE_API',
                            ],
                        ],
                    ],
                ],
            ],
            'firewalls' => [
                'dev' => [
                    'pattern' => '^/(_profiler|_wdt|assets|build)/',
                    'security' => false,
                ],
                'api_doc' => [
                    'pattern' => '^/docs/api/v1',
                ],
                'api_health' => [
                    'pattern' => '^/api/v1/health',
                ],
                'api' => [
                    'pattern' => '^/api',
                    'stateless' => true,
                    'provider' => 'api_users',
                    'custom_authenticators' => [
                        'App\\Infrastructure\\Security\\ApiTokenAuthenticator',
                    ],
                ],
                'main' => [
                    'lazy' => true,
                    'provider' => 'app_user_provider',
                    'form_login' => [
                        'login_path' => 'login',
                        'check_path' => 'login',
                        'enable_csrf' => true,
                    ],
                    'logout' => [
                        'path' => 'logout',
                    ],
                ],
            ],
            'access_control' => [
                [
                    'path' => '^/login',
                    'roles' => 'PUBLIC_ACCESS',
                ],
                [
                    'path' => '^/docs/api/v1',
                    'roles' => 'PUBLIC_ACCESS',
                ],
                [
                    'path' => '^/api/v1/health',
                    'roles' => 'PUBLIC_ACCESS',
                ],
                [
                    'path' => '^/api',
                    'roles' => 'ROLE_API',
                ],
                [
                    'path' => '^/admin',
                    'roles' => 'ROLE_ADMIN',
                ],
            ],
        ],
        'when@test' => [
            'security' => [
                'password_hashers' => [
                    'Symfony\\Component\\Security\\Core\\User\\PasswordAuthenticatedUserInterface' => [
                        'algorithm' => 'auto',
                        'cost' => 4,
                    ],
                ],
            ],
        ],
    ]
);
