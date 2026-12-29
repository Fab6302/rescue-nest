<?php
use Illuminate\Foundation\Application;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php')
    ->withMiddleware(function ($middleware) {
        $middleware->redirectUsersTo('/');
    })
    ->withExceptions(function ($exceptions) {
        // Use Laravel's standard exception reporting and rendering.
    })
    ->create();
// PHP's built-in test server and Artisan can share a temporary storage tree.
if (PHP_SAPI === 'cli' || PHP_SAPI === 'cli-server') {
    if ($storage = getenv('NEST_TEST_STORAGE')) $app->useStoragePath($storage);
}
return $app;
