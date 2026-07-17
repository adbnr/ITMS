<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$cats = \App\Models\Category::where('type', 'ticket')->get();
foreach($cats as $c) {
    echo "ID: {$c->id} | {$c->name} | active: " . ($c->is_active ? 'yes' : 'no') . PHP_EOL;
}