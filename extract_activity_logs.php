<?php
// Stream-parse the UserActivityLogSeeder to extract data to CSV
$file = __DIR__ . '/database/seeders/Activity/UserActivityLogSeeder.php';
$csvFile = __DIR__ . '/database/seeders/Activity/user_activity_logs_data.csv';

$fp = fopen($file, 'r');
$csv = fopen($csvFile, 'w');

$count = 0;
$inData = false;
$headers = [];

while (($line = fgets($fp)) !== false) {
    $line = rtrim($line, "\r\n");
    
    if (strpos($line, '$data = [') !== false) {
        $inData = true;
        continue;
    }
    
    if ($inData && trim($line) === '];') {
        break;
    }
    
    if (!$inData) continue;
    
    if (preg_match_all("/'(\w+)'\\s*=>\\s*('([^']*)'|null)/", $line, $matches)) {
        $rowData = [];
        for ($i = 0; $i < count($matches[1]); $i++) {
            $key = $matches[1][$i];
            $value = $matches[3][$i] ?? '';
            $rowData[$key] = $value;
        }
        
        if (!empty($rowData) && $count === 0) {
            $headers = array_keys($rowData);
            fputcsv($csv, $headers);
        }
        
        if (!empty($rowData)) {
            fputcsv($csv, array_values($rowData));
            $count++;
        }
    }
}

fclose($fp);
fclose($csv);
echo "Extracted $count rows to user_activity_logs_data.csv\n";
echo "File size: " . filesize($csvFile) . " bytes\n";
echo "Headers: " . implode(', ', $headers) . "\n";
