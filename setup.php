<?php
if (PHP_SAPI !== 'cli') exit(1);
chdir(__DIR__);
foreach (['bootstrap/cache','storage/framework/cache/data','storage/framework/views',
    'storage/framework/sessions','storage/logs','storage/app/community-photos'] as $path) {
    if (!is_dir($path) && !mkdir($path, 0775, true)) exit(1);
}
if (!file_exists('vendor/autoload.php')) { fwrite(STDERR, "Run composer install first.\n"); exit(1); }
if (!file_exists('.env')) {
    $content = str_replace('APP_KEY=', 'APP_KEY=base64:'.base64_encode(random_bytes(32)), file_get_contents('.env.demo'));
    if (!file_put_contents('.env', $content)) exit(1);
}
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
if (!$app->environment('local') || !config('community.demo')) {
    fwrite(STDERR, "Use this launcher only for the local demo. See README for standard installation.\n");
    exit(1);
}
if (!config('app.key')) { fwrite(STDERR, "Run php artisan key:generate first.\n"); exit(1); }
if (config('database.default') === 'sqlite') {
    $db = config('database.connections.sqlite.database');
    if (!is_file($db) && !touch($db)) exit(1);
}
foreach (['migrate','rescue:demo'] as $cmd) {
    $status = $kernel->call($cmd, ['--no-interaction'=>true]);
    echo $kernel->output();
    if ($status) exit($status);
}
echo "Ready on ".config('database.default').PHP_EOL;
