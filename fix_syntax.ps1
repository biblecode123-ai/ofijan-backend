$file = 'database\seeders\Refactored\QuestionsSeeder.php'
$content = Get-Content $file -Raw
$content = [regex]::Replace($content, "'question_type'\s*=>\s*'multiple_choice',\s*.*?',\s*'topic_id'", "'question_type' => 'multiple_choice', 'topic_id'")
Set-Content -Path $file -Value $content
