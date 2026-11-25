<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;

$exams = DB::table('exams')->whereNull('academic_year')->orWhere('academic_year', '')->get(['id', 'exam_title']);
$updatedCount = 0;

foreach ($exams as $exam) {
    $title = $exam->exam_title;
    
    // Try to match "20XX E.C."
    if (preg_match('/(\d{4}\s*E\.C\.)/i', $title, $matches)) {
        $academicYear = $matches[1];
    } 
    // Try to match "20XX"
    elseif (preg_match('/(\d{4})/', $title, $matches)) {
        $academicYear = $matches[1];
    } 
    else {
        continue; // No year found
    }
    
    DB::table('exams')->where('id', $exam->id)->update(['academic_year' => $academicYear]);
    $updatedCount++;
    echo "Updated exam " . $exam->id . " to " . $academicYear . PHP_EOL;
}

echo "Total exams updated: " . $updatedCount . PHP_EOL;
