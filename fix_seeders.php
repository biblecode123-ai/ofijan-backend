<?php
$dir = 'database/seeders/Refactored';
foreach (glob("$dir/*.php") as $file) {
    $content = file_get_contents($file);
    $changed = false;

    // Fix truncate issue
    if (strpos($content, '->truncate()') !== false && strpos($content, 'FOREIGN_KEY_CHECKS') === false) {
        $content = str_replace('public function run(): void', "public function run(): void\n    {\n        DB::statement('SET FOREIGN_KEY_CHECKS=0;');", $content);
        // Add it before the end of the run method
        $content = preg_replace('/(\$this->seed.*\(.*\);)/', "$1\n        DB::statement('SET FOREIGN_KEY_CHECKS=1;');", $content);
        $changed = true;
        echo "Fixed truncate in $file\n";
    }

    // Fix ' NULL' issue
    if (strpos($content, "' NULL'") !== false) {
        $content = str_replace("' NULL'", "null", $content);
        $changed = true;
        echo "Fixed ' NULL' in $file\n";
    }

    if ($changed) {
        file_put_contents($file, $content);
    }
}
echo "Done.\n";
