<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Template;
use App\Models\TemplateCategory;

echo "Categories: " . TemplateCategory::count() . "\n";
echo "Templates: " . Template::count() . "\n";
foreach (Template::with('category')->get() as $t) {
    echo "- {$t->title} (Category: " . ($t->category ? $t->category->name : 'NULL') . ")\n";
}
