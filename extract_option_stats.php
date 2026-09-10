<?php
// Stream-parse the OptionStatisticSeeder to extract data to CSV
$file = __DIR__ . '/database/seeders/Activity/OptionStatisticSeeder.php';
$csvFile = __DIR__ . '/database/seeders/Activity/option_statistics_data.csv';

$fp = fopen($file, 'r');
$csv = fopen($csvFile, 'w');
fputcsv($csv, ['id', 'question_id', 'option_id', 'selected_count', 'created_at', 'updated_at', 'deleted_at']);

$count = 0;
$row = [];
$inData = false;

while (($line = fgets($fp)) !== false) {
    $line = rtrim($line, "\r\n");
    
    // Detect start of data array
    if (strpos($line, '$data = [') !== false) {
        $inData = true;
        continue;
    }
    
    // Detect end of data array
    if ($inData && trim($line) === '];') {
        break;
    }
    
    if (!$inData) continue;
    
    // Extract array values from each row like: ['id' => '1', 'question_id' => '1', ...]
    if (preg_match_all("/'(\w+)'\\s*=>\\s*('([^']*)'|null)/", $line, $matches)) {
        $rowData = [];
        for ($i = 0; $i < count($matches[1]); $i++) {
            $key = $matches[1][$i];
            $value = $matches[3][$i] ?? '';
            $rowData[$key] = $value;
        }
        if (!empty($rowData)) {
            fputcsv($csv, [
                $rowData['id'] ?? '',
                $rowData['question_id'] ?? '',
                $rowData['option_id'] ?? '',
                $rowData['selected_count'] ?? '',
                $rowData['created_at'] ?? '',
                $rowData['updated_at'] ?? '',
                $rowData['deleted_at'] ?? '',
            ]);
            $count++;
        }
    }
}

fclose($fp);
fclose($csv);
echo "Extracted $count rows to option_statistics_data.csv\n";
echo "File size: " . filesize($csvFile) . " bytes\n";
