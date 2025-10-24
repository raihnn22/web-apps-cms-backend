<?php

namespace App\Http;

use Illuminate\Foundation\Configuration\Middleware;

class AppMiddleware {
    public function __invoke(Middleware $middleware) {

        $middleware->validateCsrfTokens(except: [
            '*',
        ]);

        $middleware->append([
            \App\Http\Middleware\ForceJsonResponse::class,
        ]);

        $middleware->alias([
            'role'               => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission'         => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    }
}
