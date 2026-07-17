<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$cats = \App\Models\Category::all();
foreach($cats as $c) {
    echo $c->id . ' | ' . $c->name . ' | type: ' . $c->type . ' | active: ' . ($c->is_active ? 'yes' : 'no') . PHP_EOL;
}