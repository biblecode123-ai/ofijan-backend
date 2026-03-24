<?php
require 'vendor/autoload.php';
try {
    $class = new ReflectionClass('App\Http\Controllers\ScholarshipController');
    echo "Class loaded successfully\n";
    if ($class->hasMethod('checkExpirations')) {
        echo "Method checkExpirations exists\n";
    } else {
        echo "Method checkExpirations MISSING\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
