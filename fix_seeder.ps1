$path = "c:/Users/PC/Documents/ofijan-backend/database/seeders/Academic/QuestionSeeder.php"
$content = Get-Content $path
$content = $content -replace '<<<SQL', "<<<'SQL'"
$content | Set-Content $path
