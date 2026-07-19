<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$k = $app->make(Illuminate\Contracts\Console\Kernel::class);
$k->bootstrap();
$token = trim(file_get_contents('C:/Users/k/Documents/ofijan-cms/token.txt'));
function probe($url, $token) {
  $ch = curl_init($url);
  curl_setopt_array($ch, [CURLOPT_HTTPHEADER=>['Accept: application/json','Authorization: Bearer '.$token],CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>15]);
  $resp = curl_exec($ch);
  $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);
  $d = json_decode($resp, true);
  $arr = null;
  if (isset($d['data']) && is_array($d['data'])) $arr = $d['data'];
  elseif (is_array($d)) $arr = $d;
  $sample = '';
  if ($arr && count($arr)) { $sample = json_encode(array_slice($arr[0], 0, 8)); }
  printf("%s => HTTP %d | count=%d | sample=%s\n", parse_url($url, PHP_URL_PATH), $http, $arr?count($arr):0, $sample ?? substr($resp,0,100));
}
probe('http://localhost:8000/api/departments', $token);
probe('http://localhost:8000/api/courses?department_id=1&per_page=500', $token);
probe('http://localhost:8000/api/chapters/course/1', $token);
probe('http://localhost:8000/api/topics/chapter/1', $token);
probe('http://localhost:8000/api/subtopics/topic/1', $token);
