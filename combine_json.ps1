$json1 = Get-Content seeder_1_10.json | ConvertFrom-Json
$json2 = Get-Content seeder_11_20.json | ConvertFrom-Json
$json3 = Get-Content seeder_21_30.json | ConvertFrom-Json
$json4 = Get-Content seeder_31_40.json | ConvertFrom-Json
$all = $json1 + $json2 + $json3 + $json4
$all | ConvertTo-Json -Depth 10 | Set-Content pharmacy_model_exam_combined.json
Write-Host "Combined $($all.Count) questions"
