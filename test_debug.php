<?php
// Debug script to test file access
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->boot();

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

echo "Testing file access...\n";

// Check database content
echo "Checking database for test reports...\n";
$tests = DB::table('tests')
    ->select('id', 'patient_id', 'report_file_path', 'report_file_name')
    ->whereNotNull('report_file_path')
    ->get();

foreach ($tests as $test) {
    echo "Test ID: {$test->id}, Patient ID: {$test->patient_id}\n";
    echo "File Path: {$test->report_file_path}\n";
    echo "File Name: {$test->report_file_name}\n";
    
    // Check if file exists
    $fullPath = 'public/' . $test->report_file_path;
    $fileExists = Storage::exists($fullPath);
    echo "File exists (public/{$test->report_file_path}): " . ($fileExists ? 'YES' : 'NO') . "\n";
    
    // Check direct path
    $directExists = Storage::exists($test->report_file_path);
    echo "File exists (direct path): " . ($directExists ? 'YES' : 'NO') . "\n";
    
    // Check physical file
    $physicalPath = storage_path('app/public/' . $test->report_file_path);
    echo "Physical path: {$physicalPath}\n";
    echo "Physical file exists: " . (file_exists($physicalPath) ? 'YES' : 'NO') . "\n";
    echo "---\n";
}
