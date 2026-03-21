<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$data = [
    'question_text' => 'test test test',
    'question_type' => 'multiple_choice',
    'explanation' => 'test',
    'points' => 1,
    'approved' => true,
    'topic' => 'Geography'
];

$rules = [
    'question_text' => 'required|string',
    'question_image' => 'nullable|string',
    'question_type' => 'required|in:multiple_choice,true_false,matching,essay,blank',
    'topic_id' => 'nullable|exists:topics,id',
    'topic' => 'nullable|string',
    'answer' => 'nullable|string',
    'explanation' => 'nullable|string',
    'points' => 'nullable|integer|min:1',
    'created_by' => 'sometimes|nullable|exists:users,id',
    'approved' => 'nullable|boolean',
    'images' => 'nullable|array',
    'images.*' => 'nullable|image|max:5120|mimes:jpg,jpeg,png,gif,webp,svg',
    'existing_images' => 'nullable|array',
];

$validator = Illuminate\Support\Facades\Validator::make($data, $rules);

if ($validator->fails()) {
    echo "FAILS: \n";
    print_r($validator->errors()->toArray());
} else {
    echo "PASSES\n";
}
