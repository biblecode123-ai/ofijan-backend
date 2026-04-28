$path = "c:/Users/PC/Documents/ofijan-backend/database/seeders/Academic/QuestionSeeder.php"
$content = Get-Content $path
# Replace all backslash-escaped single quotes with double-single quotes (standard SQL)
# This removes the '\' character that is confusing the IDE/Parser
$content = $content.Replace("\'", "''")
$content | Set-Content $path
