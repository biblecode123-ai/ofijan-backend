<?php

/**
 * Fix IDE Helper Issues
 * 
 * This script fixes common issues with Laravel IDE Helper generation:
 * 1. Resource class method signatures
 * 2. Socialite facade issues
 */

// Fix Resource classes
function fixResourceClasses($directory) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));
    
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $content = file_get_contents($file->getPathname());
            
            // Fix toArray method signature
            $content = preg_replace(
                '/public function toArray\(Request \$request\): array/',
                'public function toArray($request): array',
                $content
            );
            
            file_put_contents($file->getPathname(), $content);
            echo "Fixed: " . $file->getPathname() . "\n";
        }
    }
}

// Fix Socialite facade in IDE helper
function fixSocialiteFacade($filePath) {
    if (!file_exists($filePath)) {
        return;
    }
    
    $content = file_get_contents($filePath);
    
    // Fix Socialite::fake() method signature
    $content = preg_replace(
        '/public static function fake\(\)/',
        'public static function fake($driver = null, $user = null)',
        $content
    );
    
    file_put_contents($filePath, $content);
    echo "Fixed Socialite facade in: " . $filePath . "\n";
}

// Main execution
echo "Starting IDE Helper fixes...\n\n";

// Fix Resource classes
fixResourceClasses(__DIR__ . '/app/Http/Resources');

// Fix Socialite facade if IDE helper exists
fixSocialiteFacade(__DIR__ . '/_ide_helper.php');

echo "\nIDE Helper fixes completed!\n";
echo "Now run: php artisan ide-helper:generate\n";
