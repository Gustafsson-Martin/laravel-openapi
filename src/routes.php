<?php

use Brocc\LaravelOpenApi\Http\Controllers\OpenApiController;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;

Route::group([], function (Router $router) {
    $configs = config('openapi.documentations', []);

    foreach ($configs as $documentation => $config) {
        if (! isset($config['routes'])) {
            continue;
        }

        $actions = [
            'documentation' => $documentation,
        ];

        $router->group($actions, function (Router $router) use ($documentation, $config) {
            $router->get($config['routes']['ui'], [OpenApiController::class, 'ui'])
                ->middleware($config['routes']['middleware']['ui'] ?? [])
                ->name("openapi.{$documentation}.ui");

            $router->get($config['routes']['openapi'], [OpenApiController::class, 'openapi'])
                ->middleware($config['routes']['middleware']['openapi'] ?? [])
                ->name("openapi.{$documentation}.openapi");
        });
    }
});
