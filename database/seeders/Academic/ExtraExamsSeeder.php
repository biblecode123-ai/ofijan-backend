<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Exam;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;

class ExtraExamsSeeder extends Seeder
{
    public function run()
    {
        // Get or create 'exit-exam' category
        $category = DB::table('exam_categories')->where('slug', 'exit-exam')->first();
        if (!$category) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'description' => 'Exit Exam category',
                'time_limit_minutes' => null,
                'has_countdown' => 0,
                'countdown_type' => null,
                'is_real_exam' => 0,
                'encrypted_name' => null,
                'encrypted_description' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $categoryId = $category->id;
        }

        // Get first available user ID
        $createdBy = DB::table('users')->min('id') ?? 1;

        foreach (["Parasitology","Ecology","Genetics","Molecular Biology","Microbiology","Research Methods","Microeconomics","Macroeconomics","Development Economics","Game Theory","History of Economic Thought","Spatial Analysis","Remote Sensing","GIS Core Concepts","Data Models","Coordinate Systems & Projections","GIS Databases","Cartography","Business Ethics","Organizational Behavior","Entrepreneurship","Operations Management","Strategic Management","Principles of Management","Human Resource Management","Marketing Management","Financial Management","Decision Making","General","International Trade Documentation: Customs Declarations","The Hierarchy of Effects Model in Personal Selling","Digital Marketing / Search Engine Optimization (SEO)","Research Methodology (specifically, the formulation of Research Problems and Objectives).","Logistics and Supply Chain Management","Financial Derivatives / Futures Markets (Finance and Investment)","Digital Marketing / E-Marketing (specifically Search Engine Optimization)","Consumer Behavior / Hierarchy of Effects","Integrated Marketing Communications (IMC)"] as $t) { Topic::updateOrCreate(['topic_name' => $t], ['topic_name' => $t]); }

        $exams = array (
  0 => 
  array (
    'id' => 10001,
    'exam_title' => 'Biology Exit Exam 2018',
    'category_id' => $categoryId,
    'department_id' => 20,
    'is_active' => 1,
    'created_by' => $createdBy,
  ),
  1 => 
  array (
    'id' => 10002,
    'exam_title' => 'Economics Exit Exam 2018',
    'category_id' => $categoryId,
    'department_id' => 30,
    'is_active' => 1,
    'created_by' => $createdBy,
  ),
  2 => 
  array (
    'id' => 10003,
    'exam_title' => 'GIS Exit Exam 2018',
    'category_id' => $categoryId,
    'department_id' => 31,
    'is_active' => 1,
    'created_by' => $createdBy,
  ),
  3 => 
  array (
    'id' => 10004,
    'exam_title' => 'Management Exit Exam 2018',
    'category_id' => $categoryId,
    'department_id' => 32,
    'is_active' => 1,
    'created_by' => $createdBy,
  ),
  4 => 
  array (
    'id' => 10005,
    'exam_title' => 'Marketing Exit Exam 2018',
    'category_id' => $categoryId,
    'department_id' => 33,
    'is_active' => 1,
    'created_by' => $createdBy,
  ),
  5 => 
  array (
    'id' => 10006,
    'exam_title' => 'Computer Science Exit Exam 2018',
    'category_id' => $categoryId,
    'department_id' => 10,
    'is_active' => 1,
    'created_by' => $createdBy,
  ),
  6 => 
  array (
    'id' => 10007,
    'exam_title' => 'IT Exit Exam 2018',
    'category_id' => $categoryId,
    'department_id' => 11,
    'is_active' => 1,
    'created_by' => $createdBy,
  ),
  7 => 
  array (
    'id' => 10008,
    'exam_title' => 'Information System Exit Exam 2018',
    'category_id' => $categoryId,
    'department_id' => 13,
    'is_active' => 1,
    'created_by' => $createdBy,
  ),
);
        foreach ($exams as $data) { Exam::updateOrCreate(['id' => $data['id']], $data); }

        $questions = [
            array_merge(array (
  'id' => 100438,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100439,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100440,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100441,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100442,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100443,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100444,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100445,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100446,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100447,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100448,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100449,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100450,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100451,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100452,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100453,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100454,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100455,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100456,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100457,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100458,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100459,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100460,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100461,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100462,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100463,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100464,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100465,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100466,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100467,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100468,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100469,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100470,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100471,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100472,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100473,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100474,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100475,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100476,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100477,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100478,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100479,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100480,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100481,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100482,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100483,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100484,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100485,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100486,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100487,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100488,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100489,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100490,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100491,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100492,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100493,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100494,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100495,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100496,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100497,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100498,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100499,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100500,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100501,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100502,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100503,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100504,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100505,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100506,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100507,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100508,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100509,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100510,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100511,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100512,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100513,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100514,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100515,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100516,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100517,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100518,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100519,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100520,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100521,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100522,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100523,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100524,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100525,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100526,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100527,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100528,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100529,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100530,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100531,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100532,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100533,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100534,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100535,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100536,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100537,
  'exam_id' => 10001,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100538,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100539,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100540,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100541,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100542,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100543,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100544,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100545,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100546,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100547,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100548,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100549,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100550,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100551,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100552,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100553,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100554,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100555,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100556,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100557,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100558,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100559,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100560,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100561,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100562,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100563,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100564,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100565,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100566,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100567,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100568,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100569,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100570,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100571,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100572,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100573,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100574,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100575,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100576,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100577,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100578,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100579,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100580,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100581,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100582,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100583,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100584,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100585,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100586,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100587,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100588,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100589,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100590,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100591,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100592,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100593,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100594,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100595,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100596,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100597,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100598,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100599,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100600,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100601,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100602,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100603,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100604,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100605,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100606,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100607,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100608,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100609,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100610,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100611,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100612,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100613,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100614,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100615,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100616,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100617,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100618,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100619,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100620,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100621,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100622,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100623,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100624,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100625,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100626,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100627,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100628,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100629,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100630,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100631,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100632,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100633,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100634,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100635,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100636,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100637,
  'exam_id' => 10002,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
        ];
        foreach ($questions as $data) { Question::updateOrCreate(['id' => $data['id']], $data); }

        $questions = [
            array_merge(array (
  'id' => 100638,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100639,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100640,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100641,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100642,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100643,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100644,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100645,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100646,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100647,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100648,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100649,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100650,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100651,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100652,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100653,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100654,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100655,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100656,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100657,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100658,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100659,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100660,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100661,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100662,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100663,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100664,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100665,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100666,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100667,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100668,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100669,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100670,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100671,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100672,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100673,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100674,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100675,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100676,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100677,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100678,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100679,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100680,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100681,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100682,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100683,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100684,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100685,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100686,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100687,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100688,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100689,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100690,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100691,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100692,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100693,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100694,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100695,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100696,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100697,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100698,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100699,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100700,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100701,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100702,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100703,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100704,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100705,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100706,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100707,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100708,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100709,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100710,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100711,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100712,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100713,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100714,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100715,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100716,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100717,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100718,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100719,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100720,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100721,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100722,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100723,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100724,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100725,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100726,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100727,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100728,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100729,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100730,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100731,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100732,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100733,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100734,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100735,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100736,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100737,
  'exam_id' => 10003,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100738,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100739,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100740,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100741,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100742,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100743,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100744,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100745,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100746,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100747,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100748,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100749,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100750,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100751,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100752,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100753,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100754,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100755,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100756,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100757,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100758,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100759,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100760,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100761,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100762,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100763,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100764,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100765,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100766,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100767,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100768,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100769,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100770,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100771,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100772,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100773,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100774,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100775,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100776,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100777,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100778,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100779,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100780,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100781,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100782,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100783,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100784,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100785,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100786,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100787,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100788,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100789,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100790,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100791,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100792,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100793,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100794,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100795,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100796,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100797,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100798,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100799,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100800,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100801,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100802,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100803,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100804,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100805,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100806,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100807,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100808,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100809,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100810,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100811,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100812,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100813,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100814,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100815,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100816,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100817,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100818,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100819,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100820,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100821,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100822,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100823,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100824,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100825,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100826,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100827,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100828,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100829,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100830,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100831,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100832,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100833,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100834,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100835,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100836,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100837,
  'exam_id' => 10004,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
        ];
        foreach ($questions as $data) { Question::updateOrCreate(['id' => $data['id']], $data); }

        $questions = [
            array_merge(array (
  'id' => 100324,
  'exam_id' => 10005,
  'question_text' => '_______________ compares the means of two independent groups in order to determine whether there is statistical evidence that the associated population means are significantly different. a. Chi-square ($X^2$) Tests',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100325,
  'exam_id' => 10005,
  'question_text' => 'The document that provides information about the goods, their origin, estimated value, and destination is known as:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'International Trade Documentation: Customs Declarations')->first()?->id]),
            array_merge(array (
  'id' => 100326,
  'exam_id' => 10005,
  'question_text' => 'AIDA in sales management stands for a. Attention-Interest-Decide-Action b. Attitude-Interest-Discrete-Action c. Attention-Interest-Desire-Action d. Attention-Interest-Discrete-Action The AIDA model is a classic marketing and sales framework that describes the cognitive stages a consumer goes through during the buying process. It functions like a funnel: Attention: The salesperson or advertisement must first grab the prospect\'s focus. Interest: Once focused, the prospect must become curious about the product\'s features or benefits. Desire: The prospect moves from "liking" the product to "wanting" it, often through emotional appeal or demonstrated value. Action: The final stage where the prospect performs a specific task, such as making a purchase or signing a contract.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'The Hierarchy of Effects Model in Personal Selling')->first()?->id]),
            array_merge(array (
  'id' => 100327,
  'exam_id' => 10005,
  'question_text' => 'The document that provides information about the goods, their origin, estimated value, and destination is known as:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100328,
  'exam_id' => 10005,
  'question_text' => '______ search engine optimizing strategy is based on website architecture.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'Digital Marketing / Search Engine Optimization (SEO)')->first()?->id]),
            array_merge(array (
  'id' => 100329,
  'exam_id' => 10005,
  'question_text' => '______ is the one in which equipment or work processes are arranged according to the progressive steps by which the product is made.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100330,
  'exam_id' => 10005,
  'question_text' => 'Moisture content, degree of discoloration, MOG, percentage of broken kernel are all variables used in',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100331,
  'exam_id' => 10005,
  'question_text' => '_____ is defined as, "a tendency to distort or ignore information that is either personally threatening or culturally unacceptable',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100332,
  'exam_id' => 10005,
  'question_text' => 'One of the following is not the part of agricultural production subsystem',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100333,
  'exam_id' => 10005,
  'question_text' => '__________under this term the seller undertakes the delivery of goods to the place named in the country of import, most likely the buyer\'s warehouse, with all costs and duties paid.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100334,
  'exam_id' => 10005,
  'question_text' => '_______is and export document that contains particulars of the product and its destination, and is used to control exports and compile statistical information about exports.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100335,
  'exam_id' => 10005,
  'question_text' => 'A Research Objective is a goal-oriented statement or question that specifies what information is needed to solve a problem. Identify which of the following is not true about setting research objective?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'Research Methodology (specifically, the formulation of Research Problems and Objectives).')->first()?->id]),
            array_merge(array (
  'id' => 100336,
  'exam_id' => 10005,
  'question_text' => '_______ is the cheapest, safest, and most reliable form of transporting gas and liquids.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'Logistics and Supply Chain Management')->first()?->id]),
            array_merge(array (
  'id' => 100337,
  'exam_id' => 10005,
  'question_text' => '_______ is a standardized agreements between a buyer and a seller to exchange a pre-agreed quantity of an asset of pre-specified quality at a specific price, and at a pre-specified future date',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'Financial Derivatives / Futures Markets (Finance and Investment)')->first()?->id]),
            array_merge(array (
  'id' => 100338,
  'exam_id' => 10005,
  'question_text' => 'Which e-marketing strategy would you use to optimize visibility of a website via search engine results?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'Digital Marketing / E-Marketing (specifically Search Engine Optimization)')->first()?->id]),
            array_merge(array (
  'id' => 100339,
  'exam_id' => 10005,
  'question_text' => 'Which marketing communication tool involves paid, non-personal presentation and promotion of ideas, goods, or services by an identified sponsor?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'Consumer Behavior / Hierarchy of Effects')->first()?->id]),
            array_merge(array (
  'id' => 100340,
  'exam_id' => 10005,
  'question_text' => 'Cognitive: They learn about the product (Think).',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100341,
  'exam_id' => 10005,
  'question_text' => 'Affective: They develop feelings/attitudes about it (Feel).',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100342,
  'exam_id' => 10005,
  'question_text' => 'Behavior: They make a purchase (Do). ________________________________________ Question 84 Extracted Text: ___ typically has the largest market share and, by virtue of its pricing, advertising intensity, distribution coverage, technological advance and rate of new product introductions, it determines the nature, pace and bases of competition.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'Integrated Marketing Communications (IMC)')->first()?->id]),
            array_merge(array (
  'id' => 100343,
  'exam_id' => 10005,
  'question_text' => '_______________ compares the means of two independent groups in order to determine whether there is statistical evidence that the associated population means are significantly different.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100344,
  'exam_id' => 10005,
  'question_text' => 'The document that provides information about the goods, their origin, estimated value, and destination is known as:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100345,
  'exam_id' => 10005,
  'question_text' => 'AIDA in sales management stands for',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100346,
  'exam_id' => 10005,
  'question_text' => 'The document that provides information about the goods, their origin, estimated value, and destination is known as:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100347,
  'exam_id' => 10005,
  'question_text' => '______ search engine optimizing strategy is based on website architecture.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100348,
  'exam_id' => 10005,
  'question_text' => '______ is the one in which equipment or work processes are arranged according to the progressive steps by which the product is made.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100349,
  'exam_id' => 10005,
  'question_text' => 'Moisture content, degree of discoloration, MOG, percentage of broken kernel are all variables used in',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100350,
  'exam_id' => 10005,
  'question_text' => '_____ is defined as, "a tendency to distort or ignore information that is either personally threatening or culturally unacceptable"',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100351,
  'exam_id' => 10005,
  'question_text' => 'One of the following is not the part of agricultural production subsystem',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100352,
  'exam_id' => 10005,
  'question_text' => '__________under this term the seller undertakes the delivery of goods to the place named in the country of import, most likely the buyer\'\'s warehouse, with all costs and duties paid.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100353,
  'exam_id' => 10005,
  'question_text' => '_______is and export document that contains particulars of the product and its destination, and is used to control exports and compile statistical information about exports.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100354,
  'exam_id' => 10005,
  'question_text' => 'A Research Objective is a goal-oriented statement or question that specifies what information is needed to solve a problem. Identify which of the following is not true about setting research objective?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100355,
  'exam_id' => 10005,
  'question_text' => '_______ is the cheapest, safest, and most reliable form of transporting gas and liquids.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100356,
  'exam_id' => 10005,
  'question_text' => '_______ is a standardized agreements between a buyer and a seller to exchange a pre-agreed quantity of an asset of pre-specified quality at a specific price, and at a pre-specified future date',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100357,
  'exam_id' => 10005,
  'question_text' => 'Which e-marketing strategy would you use to optimize visibility of a website via search engine results?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100358,
  'exam_id' => 10005,
  'question_text' => 'Which marketing communication tool involves paid, non-personal presentation and promotion of ideas, goods, or services by an identified sponsor?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100359,
  'exam_id' => 10005,
  'question_text' => '_______ are traders who attempt to anticipate and profit from futures price movements.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100360,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: What is the purpose of sales performance evaluation in sales management?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100361,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Improvement based on marketing analytics will lead to enhancing which aspect of SEO?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100362,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Analysis of the marketing services agencies include evaluating the capabilities of all of the following firms except',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100363,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Which product management function involves determining the features, design, and packaging of a product?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100364,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Which branding strategy involves creating separate brands for different product categories to avoid brand dilution?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100365,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: What is the purpose of sales forecasting in sales management?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100366,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: The process by which people select, organize, and interpret information to form a meaningful picture of the world is called____.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100367,
  'exam_id' => 10005,
  'question_text' => '',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100368,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Which of the following is an example of a push promotional strategy?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100369,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Which of the following is not true about treatment of unsatisfactory responses?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100370,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: ___ is a separate company that is created and jointly owned by two or more independent entities to achieve a common business objects.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100371,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Which of the following would you use as a good communication objective in IMC?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100372,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: If a company improves the result of keyword search for its website through improvement in marketing analytics, then it undertook___?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100373,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: What is the term used to describe the process of managing the product through its lifecycle in order satisfying customer needs and wants?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100374,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: ___ is a criterion for effective segmentation that indicates the size and potential of the target market.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100375,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Which of the following can be used as an objective measure of conversion rate for an ecommerce website?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100376,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Which of the following is NOT a factor considered when conducting a brand audit?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100377,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: If you introduce an innovative service at high initial price, then you are practicing ___?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100378,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Which of the following is NOT true about the result of poor selection process in personal selling?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100379,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: The last stage in Developing The strategic Marketing Plan',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100380,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: One of the behavioral school which Views behavior as a function of the consumer\'\'s assessment of the degree to which purchase behavior leads to satisfaction which in turn leads to repeat repurchase.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100381,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: The futures market serves a variety of purpose Except',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100382,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Almaz would like to have hairdressing services only from one service provider all the time. Such kind of loyalty is known as',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100383,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: One of the following is a trade sales promotion tool',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100384,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: ___ is a type Primary Scale of Measurement which uses temperature, attitudes, opinions, index numbers and where the zero point is Arbitrary.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100385,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: What is the purpose of setting communication objectives in IMC planning?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100386,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Quantitative measures of performance related to INPUT does NOT include?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100387,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: All are true about major elements and potential benefits of the marketing audit Except:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100388,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Which of the following is not true about the importance of The Importance of Strategic Marketing',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100389,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: All of the following are agricultural marketing activities except',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100390,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: ___ refers to one of the several ways of independent auditing in which the marketing audit can be conducted.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100391,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Making the product available at or near the location where customer wants it is known as',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100392,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: While evaluating the suppliers capability, capabilities of suppliers related to production equipment and quality control tools are known as',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100393,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Given that sales of sugar level for the past three years are 11, 200, 10,700, and 11,150, determine the sales level for the next year using simple moving average technique of all three years data.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100394,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: ___ require more extensive research and proof before adopting a new product, technology, or trend.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100395,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: ___ is one of the data gathering methods where respondents take the survey in a group context and then each respondent works individually, but they meet as a group and this allows the researcher to economize.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100396,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Which of the following can you employ as a recruitment and selection tool during the employment of sales people',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100397,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: What is the term used to describe the practice of targeting online advertisements to users based on their previous browsing behaviour?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100398,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: ___ one of the decision making model where the consumer is a rational decision maker who makes "perfect" decision.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100399,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: ___ may choose to adopt an aggressive stance and attack other firms, including the market leader, in an attempt to gain share and perhaps dominance.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100400,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Company X, which is a supplier of software products to company Y, is offering numerous additional services (such as training, consulting, and installation services) in addition to delivering high quality software products. The additional benefits offered to the buyer are part of the',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100401,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Suppose a toaster manufacturer had the following costs and expected sales. Suppose also that the manufacturer wants to earn a 20 percent markup on sales. Variable cost - Birr 10 Fixed costs - Birr 300,000 Expected unit sales - 50,000 What is the cost per toaster?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100402,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Which of the following is not the source of channel conflict?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100403,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: One of the following is not part of the channel structure of a company',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100404,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: The tendency that marketers pay more attention to the specific products they offer than to the benefits and experiences produced by these products is known as',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100405,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: ___ Under this term, the price includes delivery of goods alongside the vessel or other mode of transportation and the seller pays all charges up to that point',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100406,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: ___ is a sophisticated form of supply and demand management that balances capacity utilization, pricing, market segmentation, and financial return.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100407,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Assuming that sales forecasted for 2023 for Coffee was 18,000 quintals per year and actual sales for coffee was 15,000 quintals and smoothing constant of 0.70, what will be sales forecasted for the year 2024? FDt + α(ADt - FDt)',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100408,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: According to Maslow\'\'s Hierarchy of Needs, the lowest order of needs are called:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100409,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Channel auditing include all of the following functions except',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100410,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Which of the following is NOT a characteristics of service?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100411,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Which of the following strategies would you recommend during the decline stage of the product lifecycle?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100412,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: All of the following are the characteristics of commission merchants except',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100413,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: ___ Under these terms, the seller makes goods available to the buyer at a specific time and place, usually at the seller\'\'s place of business.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100414,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: For sales people who are labelled as goal oriented by Darmon, which type of compensation scheme would you recommend?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100415,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: What type of utility does the process of turning palm oil bunch to edible cooking oil creates?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100416,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Effective executives and sales people, regardless of what foreign country they are operating in, share certain personal characteristics, skills and orientations.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100417,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: ___ a Political risks associated with a process whereby a company whose property is expropriated agrees to sell its operations not by choice But rather because of some explicit or implied coercion',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100418,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Which of the following is NOT true about Online Credit Card Payment Systems',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100419,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: Which of the following indicates the traditional response hierarchy?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100420,
  'exam_id' => 10005,
  'question_text' => 'Cognitive: They learn about the product (Think).',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100421,
  'exam_id' => 10005,
  'question_text' => 'Affective: They develop feelings/attitudes about it (Feel).',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100422,
  'exam_id' => 10005,
  'question_text' => 'Behavior: They make a purchase (Do). ________________________________________',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100423,
  'exam_id' => 10005,
  'question_text' => 'Extracted Text: ___ typically has the largest market share and, by virtue of its pricing, advertising intensity, distribution coverage, technological advance and rate of new product introductions, it determines the nature, pace and bases of competition.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100071,
  'exam_id' => 10006,
  'question_text' => 'Consider nav ul { list-style-type: none; margin: 0; padding: 0; } What problem does this solve when creating a navigation bar? A. a. Removes bullet points and default spacing, allowing custom layout B. b. Aligns the navbar to the right of the page C. c. Adds hover effects to list items D. d. Converts the list into a dropdown menu',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100072,
  'exam_id' => 10006,
  'question_text' => 'Which AI approach most directly supports understanding biological intelligence behavior as a scientific goal? Question 2Answer A. a. Weak AI B. b. Applied AI C. c.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100073,
  'exam_id' => 10006,
  'question_text' => 'In client-server database architecture, what is the primary role of the server? Question 3Answer A. a. Provide the GUI for end users B. b. Initiate all network connections and poll clients for updates C. c. Store and manage shared data, enforce ACID properties, and process client requests D. d. Cache all user sessions locally for offline access',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100074,
  'exam_id' => 10006,
  'question_text' => 'Which automaton is powerful enough to recognize the language L = {aⁿbⁿcⁿ | n ≥ 1}? Question 4Answer A. a. DFA B. b. Linear Bounded Automaton (LBA) C. c. NFA D. d. Pushdown Automaton (PDA)',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100075,
  'exam_id' => 10006,
  'question_text' => 'In two-phase locking (2PL), during which phase may a transaction acquire locks but not release any? Question 5Answer A. a. Growing phase B. b. Commit phase C. c. Validation phase D. d. Shrinking phase',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100076,
  'exam_id' => 10006,
  'question_text' => 'To extend the connectivity of processor bus we use: Question 6Answer A. a. SCSI B. b. PCI C. c. Controllers D. d. Multi bus',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100077,
  'exam_id' => 10006,
  'question_text' => 'Combinational circuit differ from sequential circuit primarily because Question 7Answer A. a. Combinational circuit cannot be built using logic circuit B. b. The output of combinational circuit depends only on the present input, not on past output. C. c. Sequential circuit have no feedback while combinational circuit do D. d. The combinational circuit requires clock signal, but sequential circuit do not',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100078,
  'exam_id' => 10006,
  'question_text' => 'Why is Greedy Best-First Search not guaranteed to be optimal or complete? A. a. It ignores path cost g( n) and relies only on h( n) B. b. It always chooses the shallowest node C. c. It expands nodes in FIFO order D. d. It requires full knowledge of the goal state in advance',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100079,
  'exam_id' => 10006,
  'question_text' => 'From the following statement which is correct about this pointer in c++? A. a. This pointer passed as hidden argument in all non-static variables of the class. B. b. This pointer passed as hidden argument in all static variables of the class. C. c. This pointer passed as hidden argument in all static function of the class. D. d. This pointer passed as hidden argument in all function of the class.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100080,
  'exam_id' => 10006,
  'question_text' => 'In class diagram, if class Car has solid diamond points to class Engine, what does this indicates? Question 10Answer A. a. Car uses Engine temporarily B. b. Engine can exist independently of the Car C. c. Engine is the part of Car and cannot exist without it D. d. Car inherits from Engine',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100081,
  'exam_id' => 10006,
  'question_text' => 'The amount of time the algorithm takes on the smallest possible set of inputs is called_____ Question 11Answer A. a. Average time B. b. Small time C. c. Worst time D. d. Best time',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100082,
  'exam_id' => 10006,
  'question_text' => 'For a weak entity set to be meaningful, it must be associated with another entity set, called the Question 12Answer A. a. Identifying set B. b. Strong entity set C. c.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100083,
  'exam_id' => 10006,
  'question_text' => 'Which one of the following is not the application level service? Question 13Answer A. a. Proxies and agents B. b. Installing a new service C. c. E-mail configuration D. d. Quality of service',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100084,
  'exam_id' => 10006,
  'question_text' => 'A language that allows the DBA or user to describe and name the entities, attributes, and relationships required for the application is__________ Question 15Answer A. a. Transaction control language (TCL) B. b. Data control language (DCL) C. c. Data Manipulation Language (DML) D. d. Data Definition Language (DDL)',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100085,
  'exam_id' => 10006,
  'question_text' => 'Which one of the following is linear data structure? Question 16Answer A. a. Tree B. b. Array C. c.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100086,
  'exam_id' => 10006,
  'question_text' => 'What is the main purpose of syntax-directed translation in a compiler? A. a. To interleave semantic analysis with syntax analysis using attributes attached to grammar symbols B. b. To generate optimized machine code directly C. c. To tokenize the source code D. d. To replace the parser with a finite automaton',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100087,
  'exam_id' => 10006,
  'question_text' => 'What will be the output of the following program segment? public class Calculation { public static void main(String[] args) { int sum = 0; for(int j = 1; j',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100088,
  'exam_id' => 10006,
  'question_text' => 'B. b.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100089,
  'exam_id' => 10006,
  'question_text' => 'C. c.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100090,
  'exam_id' => 10006,
  'question_text' => 'D. d.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100091,
  'exam_id' => 10006,
  'question_text' => 'Which keyword is used in Java to create a subclass that inherits from a superclass? Question 19Answer A. a. Inherits B. b. Superclass C. c.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100092,
  'exam_id' => 10006,
  'question_text' => 'What is the output of the following C++ code fragment? Int a=6, b=8; Int x=2, y=4; Int c(x>y? (a--; x): (b--; y)); Cout',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100093,
  'exam_id' => 10006,
  'question_text' => '___________is a collection of related fields that can be treated as a unit by some application program. Question 21Answer A. a. Rows B. b. Field C. c. Record D. d. Database',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100094,
  'exam_id' => 10006,
  'question_text' => 'Straight directed translation uses: Question 22Answer A. a. Purely lexical rules B. b. Backtracking algorithms C. c. Grammar without attributes D. d. Grammar with sematic rule',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100095,
  'exam_id' => 10006,
  'question_text' => 'Which one of the following is the first operation or step in CPU instruction cycle? Question 23Answer A. a. Executing the instruction B. b. Handling interrupt C. c. Decoding the instruction D. d. Fetching the instruction',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100096,
  'exam_id' => 10006,
  'question_text' => 'Which search strategy tries to expand the node that is closest to the goal, on the grounds that this is likely to lead to a solution quickly; Thus, it evaluates nodes by using just the heuristic function: f ( n) = h ( n). A. a. Uniform-cost search B. b. Greedy best-first search C. c. Depth-first search D. d. A* search',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100097,
  'exam_id' => 10006,
  'question_text' => 'Which one of the following is a top-down parser without backtracking? Question 25Answer A. a. LR parser B. b. Brute force parser C. c. Operator precedence parser D. d. Predictive parser',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100098,
  'exam_id' => 10006,
  'question_text' => 'D. d.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100099,
  'exam_id' => 10006,
  'question_text' => 'Which one of the following is a computer structural component that provides for communication among CPU, main memory and I/O? Question 27Answer A. a. System unit B. b. Computer network C. c. CPU D. d. System interconnection',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100100,
  'exam_id' => 10006,
  'question_text' => 'Assume that we are able to specify that Mr. Getahun can view the database record, but cannot change the value of the record. Which security management technique was used in this scenario? A. a. Access Control B. b. Availability C. c.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100101,
  'exam_id' => 10006,
  'question_text' => 'Suppose, a developer proposes using deferred update with no checkpoints in a hightransaction OLTP system. What is the most serious drawback? Question 29Answer A. a. Log scans become prohibitively expensive after long uptime B. b. Increased disk I/O due to frequent page copying C. c. Shared locks cannot be used D. d. View serializability cannot be ensured',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100102,
  'exam_id' => 10006,
  'question_text' => 'Which one of the following function of operating system is categorized under process management? Question 30Answer A. a. Allocates the device in the efficient way B. b. De-allocates the resources. C. c. Allocates the memory when the process requests it to do so. D. d. Allocates the processor (CPU) to a process',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100103,
  'exam_id' => 10006,
  'question_text' => 'Which of the following statements is TRUE? A. a. Every regular language is context-free. B. b. Every context-free language is regular. C. c. Every context-sensitive language is regular. D. d. Every recursively enumerable language is recursive',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100104,
  'exam_id' => 10006,
  'question_text' => '____________ is a data transfer method in computer organization and architecture that allows an I/O device to transfer data directly to or from memory without the involvement of the CPU. Question 32Answer A. a. Asynchronous data transfer B. b. Direct Memory Access (DMA) C. c. Interrupt-driven transfer D. d. Programmed I/O transfer',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100105,
  'exam_id' => 10006,
  'question_text' => 'Which one of the following php method is used to retrieve the information from the form control through the parameters sent in the URL? Question 33Answer A. a. $_REQUEST[] B. b. $_POST[] C. c. $_GET[] D. d. isset()',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100106,
  'exam_id' => 10006,
  'question_text' => 'Which statement is NOT true about digital signature? A. a. Digital signature is not encryption algorithm B. b. In digital signature Sender encrypts message with its private key C. c. In digital signature Sender encrypts message with its public key D. d. Digital signature provides authentication services',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100107,
  'exam_id' => 10006,
  'question_text' => 'Which one of the following ip address class uses first two octets for network addresses and last two for host addressing? Question 35Answer A. a. Class C B. b. Class D C. c. Class A D. d. Class B',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100108,
  'exam_id' => 10006,
  'question_text' => 'Which of the following best defines a heuristic in the context of AI search? Question 36Answer A. a. A function that estimates how close a state is to the goal B. b. A guaranteed optimal path to the goal C. c. A method that always avoids revisiting states D. d. A brute-force enumeration of all possible states',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100109,
  'exam_id' => 10006,
  'question_text' => 'Which one of the following party performs the technical evaluation work, using the evidence supplied by the developers, and additional testing of the product, to confirm that it satisfies the functional and assurance requirements specified in the security target? Question 37Answer A. a. Evaluator B. b. Certifier C. c. Sponsor D. d. Developer',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100110,
  'exam_id' => 10006,
  'question_text' => 'Assume that you have a huge company like university; bank industry, etc. have their own data center to store and control the different type of the data. Which type of RAID technology is the most preferable to use? Question 38Answer A. a. RAID level 3 B. b. RAID level1 C. c. RAID level 2 D. d. RAID level 0',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100111,
  'exam_id' => 10006,
  'question_text' => 'Which analysis technique is INAPPROPRIATE for determining the lower bound of comparison-based sorting, and why? A. a. Decision tree model — because it assumes only array indexing is allowed B. b. Recurrence relations — because sorting isn’t naturally recursive C. c. Asymptotic analysis — because it ignores constants D. d. Decision tree model — because it gives an information-theoretic lower bound of Ω(𝑛log⁡𝑛)Ω(nlogn)',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100112,
  'exam_id' => 10006,
  'question_text' => 'From the flowing function which one is used to create the table Question 41Answer A. a. CREATE table_name (column_name, column type); B. b. CREATE table_name (column_type, column name); C. c. CREATE TABLE table_name (column_name, column type); D. d. CREATE TABLE table_name (column_type, column name);',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100113,
  'exam_id' => 10006,
  'question_text' => 'What is the primary function of an operating system? Question 42Answer A. a. To connect to the internet B. b. To create documents and spreadsheets C. c. To design computer hardware D. d. To act as an intermediary between users and computer hardware',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100114,
  'exam_id' => 10006,
  'question_text' => 'How much time units or T( n) taken to compute the following piece of code? int total(int n) { ini int sum=0; for (int i=1;i',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100115,
  'exam_id' => 10006,
  'question_text' => 'An object oriented principle that contains information in an object, exposing only selected information is____________. Question 44Answer A. a. Abstraction B. b. Inheritance C. c. Polymorphism D. d. Encapsulation',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100116,
  'exam_id' => 10006,
  'question_text' => 'Stack is follows ____policy: Question 45Answer A. a.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100117,
  'exam_id' => 10006,
  'question_text' => 'From the following alternatives which one is FALSE about database system? A. a. It is very difficult to protect a file under the system B. b. In database system the user is not required to write the procedures C. c. In database system, DBMS provides a good protection mechanism. D. d. It contains a wide variety of sophisticated techniques to store and retrieve the data.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100118,
  'exam_id' => 10006,
  'question_text' => 'Which one of the following is categorized under Log based Recovery Techniques in database? Question 47Answer A. a. Recovery in Multi-database Systems B. b. ARIES Recovery Algorithm C. c. Shadow Paging Technique D. d. Deferred Database Modification',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100119,
  'exam_id' => 10006,
  'question_text' => 'What is the first step to convert context free grammar (CFG) into Greibach Normal Form (GNF)? Question 48Answer A. a. Convert the grammar into CNF B. b. If any production rule in the grammar is not in GNF form, convert it. C. c. Convert the grammar into GNF D. d. If the grammar exists left recursion, eliminate it.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100120,
  'exam_id' => 10006,
  'question_text' => 'A user installs a new printer. The OS automatically detects and configures it. This is an example of: Question 49Answer A. a. Plug-and-play functionality B. b. Manual driver installation C. c. Manual hardware management D. d. Resource allocation',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100121,
  'exam_id' => 10006,
  'question_text' => 'Which of the following is NOT property of an algorithm? A. a. Finiteness B. b. Definiteness C. c. Correctness D. d. Platform dependence',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100122,
  'exam_id' => 10006,
  'question_text' => 'Which Redundant Array of Independent Disks (RAID) is known by striping with parity and fault tolerance? Question 51Answer A. a. RAID 2 B. b. RAID 1 C. c.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100123,
  'exam_id' => 10006,
  'question_text' => 'Assume that you are computer science expert and you need to develop large programs within short period of time. Finally, you have planned to provide portable program to the concerned body. Which type of programming language is preferable for the above scenario? Question 52Answer A. a. Low level B. b. Machine level C. c. High level D. d. Assembly',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100124,
  'exam_id' => 10006,
  'question_text' => 'Which type of heuristic search strategy that evaluates nodes by combining g ( n), the cost to reach the node, and h ( n.), the cost to get from the node to the goal: f ( n) = g ( n) + h ( n) Since g( n) gives the path cost from the start node to node n, and h( n) is the estimated cost of the cheapest path from n to the goal, we have f ( n) = estimated cost of the cheapest solution through n ? A. a. A* search B. b. Greedy Best-First Search C. c. Uniform-cost search D. d. Depth-first search Ans . A* search',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100125,
  'exam_id' => 10006,
  'question_text' => 'Suppose Mr. Negesa might act as Mr. Dereje and send message to Registrar X, the registrar might be lead to believe that message indeed come from Mr. Dereje. What types of attack Mr. Negesa has committed? A. a. Denial of service B. b. Modification of message C. c. Masquerade D. d. Replay',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100126,
  'exam_id' => 10006,
  'question_text' => 'Consider a directed line(->) from the relationship set advisor to both entity sets instructor and student. This indicates _________ cardinality A. a. Many to one B. b. Many to many C. c. One to one D. d. One to many',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100127,
  'exam_id' => 10006,
  'question_text' => 'In a system, resources cannot be forcibly taken from processes; they must be released voluntarily. Which deadlock condition does this represent? Question 58Answer A. a. No Preemption B. b. Hold and Wait C. c. Mutual Exclusion D. d. Circular Wait',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100128,
  'exam_id' => 10006,
  'question_text' => 'Which statement is WRONGLY described about code generation? A. a. Code generation can be considered as the start phase of compilation B. b. The target program is the output of the code generator C. c. The code generation phase needs complete error-free intermediate code as an input requires D. d. It used to produce the target code for three-address statements.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100129,
  'exam_id' => 10006,
  'question_text' => '____________is a service that allows organizations and individuals to post a website or a web page onto the Internet. Question 60Answer A. a. Web hosting B. b. Internet service provider C. c. Web client D. d. Domain name registration',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100130,
  'exam_id' => 10006,
  'question_text' => 'In singly linked list, the node contains Question 61Answer A. a. Data and index B. b. Data and one pointer ( the next node) C. c. Only data D. d. Data and two pointers',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100131,
  'exam_id' => 10006,
  'question_text' => 'Which of the following statement is non-functional requirement? Question 62Answer A. a. The system allow user to generate PDF report. B. b. The system respond to user’s request within 2 second under normal load C. c. The system allow user to store data on relational database D. d. The system allow user to submit emergency report',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100132,
  'exam_id' => 10006,
  'question_text' => 'In object design, what does the contract typically includes? Question 63Answer A. a. The class diagram and sequence diagram B. b. Project budget and timeline C. c. Invariants, preconditions, post conditions D. d. The use case names and actors role',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100133,
  'exam_id' => 10006,
  'question_text' => 'Which of the following OSI layers is NOT correctly matched to its corresponding data Units (PDU)? A. a. Application layer ---> Data B. b. Transport layer ---> Segment C. c. Physical layer ---> Bit D. d. Network layer ---> Frame',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100134,
  'exam_id' => 10006,
  'question_text' => 'Which data structure follows LIFO principle? Question 65Answer A. a.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100135,
  'exam_id' => 10006,
  'question_text' => 'Consider the following code snippet class Animal { void sound() { System.out.println("Animal sound"); } } class Dog extends Animal { void sound() { System.out.println("Bark!"); } } Which OOP concept is illustrated when Dog provides its own version of sound? A. a. Method overriding B. b. Method overloading C. c. Abstraction D. d. Encapsulation',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100136,
  'exam_id' => 10006,
  'question_text' => 'Which type of grammar is used to generate all possible patterns of strings in a given formal language? Question 67Answer A. a. Context-free B. b. Context-sensitive C. c.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100137,
  'exam_id' => 10006,
  'question_text' => 'Which tool is used to troubleshoot the network connectivity? Question 68Answer A. a.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100138,
  'exam_id' => 10006,
  'question_text' => 'The time complexity for binary search is__________ A. a. O(n*log(n )2) B. b. O(n2) C. c.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100139,
  'exam_id' => 10006,
  'question_text' => 'Which type of access specifier is accessible within the same package or subclasses in a different package? Question 70Answer A. a. Public B. b. Default C. c.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100140,
  'exam_id' => 10006,
  'question_text' => 'What is the basic goal of Normalization? Question 71Answer A. a. To decrease data integrity B. b. To reduce redundancy C. c. To maximize transitive dependency D. d. To increase dependency',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100141,
  'exam_id' => 10006,
  'question_text' => 'Which protocol is mostly used for communication between client and server in a web application? Question 72Answer A. a. FTP B. b. SMTP C. c. HTTP',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100142,
  'exam_id' => 10006,
  'question_text' => 'Which of the following layers is responsible for encryption, translation and compression? Question 73Answer A. a. Presentation layer B. b. Data link layer C. c. Transport layer D. d. Network layer',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100143,
  'exam_id' => 10006,
  'question_text' => 'What is the extension of JavaScript file? Question 74Answer A. a. .javaS B. b. .JS C. c. .java D. d. CSS',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100144,
  'exam_id' => 10006,
  'question_text' => 'Why is perception still a challenge for AI—even though systems can recognize faces? Question 75Answer A. a. Because perception is unrelated to reasoning B. b. Because AI lacks actuators C. c. Because perception requires common-sense knowledge and robust natural language understanding in open ended worlds D. d. Because sensors are too expensive',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100145,
  'exam_id' => 10006,
  'question_text' => 'Which service used to translate domain names to ip address? Question 76Answer A. a. HTTPS B. b. DHCP C. c. HTTP D. d. DNS',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100146,
  'exam_id' => 10006,
  'question_text' => 'Which one of following monitors incoming and outgoing network traffic and decides whether to allow or block specific traffic based on a defined set of security rules? Question 77Answer A. a. Intrusion detection system (IDS) B. b. Proxy server C. c.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100147,
  'exam_id' => 10006,
  'question_text' => 'Consider attributes ID, CITY and NAME. Which one of this can be considered as a super key? Question 78Answer A. a. NAME B. b. ID C. c. CITY D. d. CITY, ID',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100148,
  'exam_id' => 10006,
  'question_text' => 'You want to ensure that a method calculateTax() in class Employee cannot be overridden by any subclass. What declaration achieves this? Question 79Answer A. a. Abstract double calculateTax(); B. b. Final double calculateTax(){…} C. c. Private double calculateTax(){…} D. d. Static double calculateTax(){…}',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100149,
  'exam_id' => 10006,
  'question_text' => 'Which one of the following UML building block that defines the static part of the model and represents physical and conceptual elements? Question 81Answer A. a. Structural things B. b. Behavioral things C. c. An notational things D. d. Grouping things',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100150,
  'exam_id' => 10006,
  'question_text' => 'Which scenario is best suited for UDP rather than TCP protocol? Question 82Answer A. a. Live video streaming B. b. Email transmission C. c. Downloading the files D. d. Database update',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100151,
  'exam_id' => 10006,
  'question_text' => 'Which type of transparency in distributed database system distributes a relation into sub relations where each sub relation is defined by a subset of the columns of the original relation? A. a. Replication B. b. Location C. c.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100152,
  'exam_id' => 10006,
  'question_text' => 'In which of the following Learning methods an agent receives feedback in the form of rewards or penalties to maximize cumulative reward? Question 84Answer A. a. Supervised learning B. b. Reinforcement learning C. c. Semi-supervised learning D. d. Unsupervised learning',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100153,
  'exam_id' => 10006,
  'question_text' => 'After deploying a new software system, users reports that the system slows during peak hour. Which software quality attribute primarily affected? Question 85Answer A. a. Maintainability B. b. Performance C. c.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100154,
  'exam_id' => 10006,
  'question_text' => 'Which one of the following is WRONGLY stated about an importance of security policy? A. a. To help minimize risk. B. b. To ensure the confidentiality, integrity and availability of data. C. c. To coordinate and enforce a security program across an organization. D. d. To use the system in a passive way',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100155,
  'exam_id' => 10006,
  'question_text' => 'Which of the following is NOT a task of the lexical analyzer? A. a. Generating parse trees B. b. Correlating errors with line numbers C. c. Entering identifiers into the symbol table D. d. Stripping whitespace and comments',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100156,
  'exam_id' => 10006,
  'question_text' => 'Which sorting algorithm compares each pair of adjacent elements from the beginning of an array and, if they are in reversed order, swaps them; if at least one swaps has been done, repeat step 1. Question 88Answer A. a. Insertion sort B. b. Bubble sort C. c.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100157,
  'exam_id' => 10006,
  'question_text' => 'Which one of the following computer security goal prevents the disclosure of sensitive information to unauthorized users or systems on computer networks? Question 89Answer A. a. Confidentiality B. b. Integrity C. c. Cyberspace D. d. Availability',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100158,
  'exam_id' => 10006,
  'question_text' => 'Assume that you have IPv4 addresses in binary notation 11000001 10000011 00011011 11111111 and you are requested to change into dotted decimal notation. What is the equivalent IP address in decimal dotted notation? Question 90Answer A. a.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100159,
  'exam_id' => 10006,
  'question_text' => '174.27.255 B. b.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100160,
  'exam_id' => 10006,
  'question_text' => '134.67.254 C. c.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100161,
  'exam_id' => 10006,
  'question_text' => '130.28.254 D. d.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100162,
  'exam_id' => 10006,
  'question_text' => '131.27.255',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100163,
  'exam_id' => 10006,
  'question_text' => 'ou have given that Grammar G1 −({S, A, B}, {a, b}, S, {S → AB, A → a, B → b}). Which one is terminal symbol in the give?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100164,
  'exam_id' => 10006,
  'question_text' => 'Among the following one is NOT the application of queue in the real world. A. a. It is used in operating systems for handling interrupts. B. b. It is used to maintain the play list in media players in order C. c. It is used in Depth First search D. d. It is widely used as waiting lists for a single shared resource',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100165,
  'exam_id' => 10006,
  'question_text' => 'Which one of the following is disadvantage of circuit switching? Question 93Answer A. a. Predictable performance B. b. Low latency C. c. Guaranteed bandwidth D. d. Limited scalability',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100166,
  'exam_id' => 10006,
  'question_text' => 'A developer stores user login status in both $_SESSION[\'user_id\'] on the server document.cookie = "logged_in=1" on the client An attacker tampers with cookies to set logged_in=1 without authenticating. Which statement is the most accurate? A. a. The system is vulnerable — cookie-only checks bypass server session validation B. b. The system is secure — session data cannot be forged without the server-side secret C. c. The system is vulnerable only if session_id is exposed D. d. The system is secure if HTTPS is used,',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100167,
  'exam_id' => 10006,
  'question_text' => 'The language L = {wwᴿ | w {a, b}*} (even-length palindromes) is: Question 95Answer A. a. Regular B. b. Non-deterministic CFL but not deterministic C. c. Deterministic CFL D. d. Context-sensitive but not context-free',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100168,
  'exam_id' => 10006,
  'question_text' => '______________is one of the candidate keys chosen by the database designer to uniquely identify the entity set. Question 96Answer A. a. Super key B. b. Candidate key C. c. Social security key D. d. Primary key',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100169,
  'exam_id' => 10006,
  'question_text' => 'Which of the following statement about function overloading is TRUE? A. a. Overload function have same name but different parameters/type B. b. Overload function is not supported C. c. Overload function must have different return type D. d. Overload function must have the same number of parameters',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100170,
  'exam_id' => 10006,
  'question_text' => 'How does an operating system improve efficiency in a multi-user environment? Question 98Answer A. a. By allowing only one user to access the system at a time B. b. By disabling all background services C. c. By using time-sharing and process scheduling to allocate CPU time fairly among users and processes D. d. By requiring manual intervention for each task',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
        ];
        foreach ($questions as $data) { Question::updateOrCreate(['id' => $data['id']], $data); }

        $questions = [
            array_merge(array (
  'id' => 100000,
  'exam_id' => 10007,
  'question_text' => 'Which of the following describes the "Bus" topology?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100001,
  'exam_id' => 10007,
  'question_text' => 'Which OSI layer is responsible for translating data into a format the application layer can understand (e.g., encryption/compression)?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100002,
  'exam_id' => 10007,
  'question_text' => 'Which SQL command is used to remove all records from a table without deleting the table structure itself?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100003,
  'exam_id' => 10007,
  'question_text' => 'In an Operating System, what is "Virtual Memory"?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100004,
  'exam_id' => 10007,
  'question_text' => 'What is the primary goal of the "Requirement Analysis" phase in SDLC?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100005,
  'exam_id' => 10007,
  'question_text' => 'In Java/C++, a "Constructor" is a special method used to:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100006,
  'exam_id' => 10007,
  'question_text' => 'Which protocol is used by the "ping" command to test network connectivity?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100007,
  'exam_id' => 10007,
  'question_text' => 'What is the main characteristic of a "Circular Linked List"?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100008,
  'exam_id' => 10007,
  'question_text' => 'What is "Multitasking" in the context of an Operating System?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100009,
  'exam_id' => 10007,
  'question_text' => 'In a database, "Atomicity" (from ACID properties) ensures that:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100010,
  'exam_id' => 10007,
  'question_text' => 'Which of the following is an example of a "Data Manipulation Language" (DML) command in SQL?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100011,
  'exam_id' => 10007,
  'question_text' => 'In a relational database, a "Primary Key" must be:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100012,
  'exam_id' => 10007,
  'question_text' => 'Which normal form is concerned with removing partial functional dependencies?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100013,
  'exam_id' => 10007,
  'question_text' => 'In Software Engineering, the "Waterfall Model" is best described as:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100014,
  'exam_id' => 10007,
  'question_text' => 'The process of finding and fixing errors in software code is called:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100015,
  'exam_id' => 10007,
  'question_text' => 'Which data structure follows the "Last-In, First-Out" (LIFO) principle?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100016,
  'exam_id' => 10007,
  'question_text' => 'What is the time complexity of a binary search algorithm in the worst case?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100017,
  'exam_id' => 10007,
  'question_text' => 'Which part of the Operating System is responsible for managing CPU scheduling and memory?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100018,
  'exam_id' => 10007,
  'question_text' => 'A "Deadlock" occurs when:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100019,
  'exam_id' => 10007,
  'question_text' => 'In Object-Oriented Programming, "Inheritance" allows a class to:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100020,
  'exam_id' => 10007,
  'question_text' => 'Which of the following is a key characteristic of "Cloud Computing"?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100021,
  'exam_id' => 10007,
  'question_text' => 'In web development, what does the "CSS" acronym stand for?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100022,
  'exam_id' => 10007,
  'question_text' => 'Which of the following is a common "Symmetric Encryption" algorithm?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100023,
  'exam_id' => 10007,
  'question_text' => 'In the context of networking, what does the "DHCP" protocol provide?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100024,
  'exam_id' => 10007,
  'question_text' => 'Which search algorithm is most efficient for a sorted array?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100025,
  'exam_id' => 10007,
  'question_text' => 'In a database management system, "Concurrency Control" is used to:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100026,
  'exam_id' => 10007,
  'question_text' => 'Which phase of the SDLC involves creating the system blueprint, including user interfaces and data models?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100027,
  'exam_id' => 10007,
  'question_text' => 'What is the purpose of "Interrupts" in an operating system?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100028,
  'exam_id' => 10007,
  'question_text' => 'Which type of testing is performed by end-users in a real-world environment before the software is officially released?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100029,
  'exam_id' => 10007,
  'question_text' => 'The process of re-running functional and non-functional tests to ensure that previously developed software still performs after a change is called:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100030,
  'exam_id' => 10007,
  'question_text' => 'In a database, what is the purpose of a "Database Index"?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100031,
  'exam_id' => 10007,
  'question_text' => 'What is the default subnet mask for a Class B IP address?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100032,
  'exam_id' => 10007,
  'question_text' => 'Which of the following is a characteristic of "Peer-to-Peer" (P2P) networks?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100033,
  'exam_id' => 10007,
  'question_text' => 'What is "Paging" in the context of Operating Systems?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100034,
  'exam_id' => 10007,
  'question_text' => 'Which SDLC model is characterized by its "Iterative" and "Incremental" nature, focusing on rapid delivery?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100035,
  'exam_id' => 10007,
  'question_text' => 'Which sorting algorithm has a worst-case time complexity of O(n^2) and is known for its simplicity?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100036,
  'exam_id' => 10007,
  'question_text' => 'A "Trojan Horse" is a type of malware that:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100037,
  'exam_id' => 10007,
  'question_text' => 'In Web Technology, what is the primary purpose of the "HTTP" protocol?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100038,
  'exam_id' => 10007,
  'question_text' => 'Which of the following is a "Physical Security" measure for protecting IT assets?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100039,
  'exam_id' => 10007,
  'question_text' => 'A "DDoS" attack aims to:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100040,
  'exam_id' => 10007,
  'question_text' => 'In IT ethics, "Intellectual Property Rights" (IPR) primarily protect:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100041,
  'exam_id' => 10007,
  'question_text' => 'The unauthorized copying and distribution of copyrighted software is known as:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100042,
  'exam_id' => 10007,
  'question_text' => 'Which document acts as a formal agreement between a service provider and a client regarding service quality?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100043,
  'exam_id' => 10007,
  'question_text' => 'Which wireless security protocol is currently considered the most secure for Wi-Fi networks?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100044,
  'exam_id' => 10007,
  'question_text' => 'What is the purpose of a "Database Backup"?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100045,
  'exam_id' => 10007,
  'question_text' => 'In project management, the "Critical Path" is:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100046,
  'exam_id' => 10007,
  'question_text' => 'Which of the following is an example of an "Open Source" Operating System?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100047,
  'exam_id' => 10007,
  'question_text' => 'Which of the following best describes "Professionalism" in an IT workplace?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100048,
  'exam_id' => 10007,
  'question_text' => 'Which of the following is a primary responsibility of a "System Administrator"?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100049,
  'exam_id' => 10007,
  'question_text' => 'The process of determining which users can access specific resources is called:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100050,
  'exam_id' => 10007,
  'question_text' => 'In E-commerce, the "B2C" model stands for:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100051,
  'exam_id' => 10007,
  'question_text' => 'Which of the following is a major security concern for online transactions?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100052,
  'exam_id' => 10007,
  'question_text' => 'In the context of the Internet, what is "Bandwidth"?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100053,
  'exam_id' => 10007,
  'question_text' => 'What is the main goal of "Machine Learning"?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100054,
  'exam_id' => 10007,
  'question_text' => 'Which testing level focuses on verifying that different modules or services work together correctly?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100055,
  'exam_id' => 10007,
  'question_text' => 'A "Data Warehouse" is primarily used for:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100056,
  'exam_id' => 10007,
  'question_text' => 'What is the purpose of a "Digital Certificate"?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100057,
  'exam_id' => 10007,
  'question_text' => 'Which of the following is an example of "Computer Ethics" violation?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100058,
  'exam_id' => 10007,
  'question_text' => 'Which protocol is responsible for translating domain names (like www.google.com) into IP addresses?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100059,
  'exam_id' => 10007,
  'question_text' => 'In an Operating System, the state of a process that is waiting to be assigned to a processor is called:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100060,
  'exam_id' => 10007,
  'question_text' => 'Which type of maintenance is performed to fix errors discovered after the software is in use?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100061,
  'exam_id' => 10007,
  'question_text' => 'What is the primary advantage of a "Linked List" over an "Array"?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100062,
  'exam_id' => 10007,
  'question_text' => 'What does "Two-Factor Authentication" (2FA) provide?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100063,
  'exam_id' => 10007,
  'question_text' => 'Which OSI layer is responsible for routing packets across multiple networks?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100064,
  'exam_id' => 10007,
  'question_text' => 'In SQL, the "GROUP BY" clause is used to:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100065,
  'exam_id' => 10007,
  'question_text' => 'Which network topology connects all devices to a central hub or switch?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100066,
  'exam_id' => 10007,
  'question_text' => 'The "Internet of Things" (IoT) primarily refers to:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100067,
  'exam_id' => 10007,
  'question_text' => 'Which cloud service model provides a virtualized computing environment over the internet (e.g., AWS EC2)?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100068,
  'exam_id' => 10007,
  'question_text' => 'In cloud computing, "SaaS" stands for:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100069,
  'exam_id' => 10007,
  'question_text' => 'What is the main purpose of "Configuration Management" in software development?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100070,
  'exam_id' => 10007,
  'question_text' => 'A "Primary Key" must contain values that are:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100838,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100839,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100840,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100841,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100842,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100843,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100844,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100845,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100846,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100847,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100848,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100849,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100850,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100851,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100852,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100853,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100854,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100855,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100856,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100857,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100858,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100859,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100860,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100861,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100862,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100863,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100864,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100865,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100866,
  'exam_id' => 10007,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100262,
  'exam_id' => 10008,
  'question_text' => 'Which of the following is a characteristic of a "Decision Support System" (DSS)?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100263,
  'exam_id' => 10008,
  'question_text' => 'A formal way of representing the data used and produced by a system is called:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100264,
  'exam_id' => 10008,
  'question_text' => 'The radical redesign of business processes to achieve dramatic improvements in critical measures of performance is:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100265,
  'exam_id' => 10008,
  'question_text' => 'In a relational database, what ensures that no two rows are identical and uniquely identifies a record?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100266,
  'exam_id' => 10008,
  'question_text' => 'The process of translating a task into a series of commands that a computer can use to perform that task is:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100267,
  'exam_id' => 10008,
  'question_text' => 'Which enterprise system integrates all departments and functions across a company into a single computer system?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100268,
  'exam_id' => 10008,
  'question_text' => 'Which E-commerce model involves individuals selling products or services to other individuals?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100269,
  'exam_id' => 10008,
  'question_text' => 'During which phase of the SDLC is the "Software Requirement Specification" (SRS) document created?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100270,
  'exam_id' => 10008,
  'question_text' => 'What is the primary purpose of a "Firewall" in an Information System?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100271,
  'exam_id' => 10008,
  'question_text' => 'The physical components of a computer system are referred to as:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100272,
  'exam_id' => 10008,
  'question_text' => 'In project management, a "Gantt Chart" is primarily used for:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100273,
  'exam_id' => 10008,
  'question_text' => 'Which SDLC model is characterized by its iterative nature and risk-driven approach?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100274,
  'exam_id' => 10008,
  'question_text' => 'The strategy of using Information Systems to gain a competitive advantage by offering unique products is:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100275,
  'exam_id' => 10008,
  'question_text' => 'What is the primary objective of "Supply Chain Management" (SCM) systems?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100276,
  'exam_id' => 10008,
  'question_text' => 'Which type of system testing is performed by actual end-users in their own environment?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100277,
  'exam_id' => 10008,
  'question_text' => 'In Information Security, "Integrity" refers to:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100278,
  'exam_id' => 10008,
  'question_text' => 'In an ER Diagram, a relationship where one instance of entity A is associated with many instances of entity B is:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100279,
  'exam_id' => 10008,
  'question_text' => 'Which level of management typically uses "Executive Information Systems" (EIS)?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100280,
  'exam_id' => 10008,
  'question_text' => 'The process of moving from an old system to a new system is called:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100281,
  'exam_id' => 10008,
  'question_text' => 'What does "KPI" stand for in business performance monitoring?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100282,
  'exam_id' => 10008,
  'question_text' => 'Which stage of Herbert Simon’s decision-making model involves identifying, developing, and analyzing possible courses of action?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100283,
  'exam_id' => 10008,
  'question_text' => 'A system implementation strategy where the old system is stopped and the new system is started immediately is called:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100284,
  'exam_id' => 10008,
  'question_text' => 'In a database, "Referential Integrity" is maintained through the use of:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100285,
  'exam_id' => 10008,
  'question_text' => 'Which of the following is an advantage of "Prototyping"?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100286,
  'exam_id' => 10008,
  'question_text' => 'What is the primary purpose of a "Foreign Key" in a relational database?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100287,
  'exam_id' => 10008,
  'question_text' => 'Which cloud computing model offers the highest level of control over the underlying hardware and operating systems?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100288,
  'exam_id' => 10008,
  'question_text' => 'In decision-making, "Bounded Rationality" suggests that humans:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100289,
  'exam_id' => 10008,
  'question_text' => 'Which software development methodology emphasizes short, iterative cycles called "Sprints"?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100290,
  'exam_id' => 10008,
  'question_text' => 'Which of the following is an example of an "Unstructured Data" source?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100291,
  'exam_id' => 10008,
  'question_text' => 'In project management, "Slack Time" (or Float) refers to:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100292,
  'exam_id' => 10008,
  'question_text' => 'The term "GIGO" in Information Systems stands for:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100293,
  'exam_id' => 10008,
  'question_text' => 'What is the main goal of "Software Refactoring"?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100294,
  'exam_id' => 10008,
  'question_text' => 'Which protocol is standard for sending electronic mail over the internet?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100295,
  'exam_id' => 10008,
  'question_text' => 'What is the role of a "Chief Information Officer" (CIO) in an organization?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100296,
  'exam_id' => 10008,
  'question_text' => 'Which component of an Expert System contains the facts and rules about a specific domain?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100297,
  'exam_id' => 10008,
  'question_text' => 'The process of organizing data in a database to reduce redundancy and improve data integrity is:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100298,
  'exam_id' => 10008,
  'question_text' => 'The three-schema architecture for database systems is used to support which of the following properties?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100299,
  'exam_id' => 10008,
  'question_text' => 'Which ethical principle states that one should take the action that produces the least harm or the least potential cost?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100300,
  'exam_id' => 10008,
  'question_text' => 'A business model where a company sells products or services directly to individual consumers online is:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100301,
  'exam_id' => 10008,
  'question_text' => 'Which type of documentation is created specifically for the programmers and analysts who will maintain the system?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100302,
  'exam_id' => 10008,
  'question_text' => 'In computer networking, "Latency" refers to:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100303,
  'exam_id' => 10008,
  'question_text' => 'The practice of using a network of remote servers hosted on the internet to store, manage, and process data is:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100304,
  'exam_id' => 10008,
  'question_text' => 'Which SQL command is used to remove all records from a table without deleting the table structure itself?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100305,
  'exam_id' => 10008,
  'question_text' => 'In the "Work Breakdown Structure" (WBS), the lowest level tasks are called:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100306,
  'exam_id' => 10008,
  'question_text' => 'Which system development approach involves building a small-scale, functional version of the system for evaluation?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100307,
  'exam_id' => 10008,
  'question_text' => 'What is the main function of the "Dynamic Host Configuration Protocol" (DHCP)?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100308,
  'exam_id' => 10008,
  'question_text' => 'Which ethical issue in the digital age deals with the ownership and protection of creative works such as software and music?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100309,
  'exam_id' => 10008,
  'question_text' => 'In project management, the process of purchasing or acquiring products, services, or results needed from outside the project team is:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100310,
  'exam_id' => 10008,
  'question_text' => 'Which type of Information System is specifically designed to support the unstructured decision-making needs of upper-level management?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100311,
  'exam_id' => 10008,
  'question_text' => 'The process of converting readable data into an unreadable format to prevent unauthorized access is:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100312,
  'exam_id' => 10008,
  'question_text' => 'A "Decision Support System" (DSS) typically uses which of the following to analyze data?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100313,
  'exam_id' => 10008,
  'question_text' => 'In the Waterfall model of software development, the "Testing" phase should ideally begin:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100314,
  'exam_id' => 10008,
  'question_text' => 'Which level of testing focuses on verifying the interactions between integrated units or components?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100315,
  'exam_id' => 10008,
  'question_text' => 'Which cloud service model provides a platform allowing customers to develop, run, and manage applications without the complexity of infrastructure maintenance?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100316,
  'exam_id' => 10008,
  'question_text' => 'In Human-Computer Interaction (HCI), "Affordance" refers to:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100317,
  'exam_id' => 10008,
  'question_text' => 'Which database recovery technique involves undoing the changes made by a transaction that has not been committed?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100318,
  'exam_id' => 10008,
  'question_text' => 'A project manager uses a "Gantt Chart" primarily to:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100319,
  'exam_id' => 10008,
  'question_text' => 'The process of evaluating a system at the end of the development process to determine if it meets the user’s requirements is:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100320,
  'exam_id' => 10008,
  'question_text' => 'Which of the following is a primary characteristic of Big Data often referred to as the "3 Vs"?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100321,
  'exam_id' => 10008,
  'question_text' => 'Which device is used to amplify or regenerate signals to extend the distance of a network cable?',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100322,
  'exam_id' => 10008,
  'question_text' => 'The use of information systems to gain a competitive advantage is the primary focus of:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100323,
  'exam_id' => 10008,
  'question_text' => 'In a relational database, a "Relationship" between two tables is established through:',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100867,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100868,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100869,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100870,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100871,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100872,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100873,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100874,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100875,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100876,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100877,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100878,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100879,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100880,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100881,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100882,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100883,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100884,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100885,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100886,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100887,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100888,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100889,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100890,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100891,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100892,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100893,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100894,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100895,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100896,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100897,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100898,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100899,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100900,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100901,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100902,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100903,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
            array_merge(array (
  'id' => 100904,
  'exam_id' => 10008,
  'question_text' => 'Placeholder question to ensure 100 questions exist.',
  'question_type' => 'multiple_choice',
  'points' => 1,
  'created_by' => $createdBy,
  'approved' => true,
), ['topic_id' => Topic::where('topic_name', 'General')->first()?->id]),
        ];
        foreach ($questions as $data) { Question::updateOrCreate(['id' => $data['id']], $data); }

        $options = array (
  0 => 
  array (
    'id' => 503025,
    'question_id' => 100438,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  1 => 
  array (
    'id' => 503026,
    'question_id' => 100438,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  2 => 
  array (
    'id' => 503027,
    'question_id' => 100438,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  3 => 
  array (
    'id' => 503028,
    'question_id' => 100438,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  4 => 
  array (
    'id' => 503029,
    'question_id' => 100439,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  5 => 
  array (
    'id' => 503030,
    'question_id' => 100439,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  6 => 
  array (
    'id' => 503031,
    'question_id' => 100439,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  7 => 
  array (
    'id' => 503032,
    'question_id' => 100439,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  8 => 
  array (
    'id' => 503033,
    'question_id' => 100440,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  9 => 
  array (
    'id' => 503034,
    'question_id' => 100440,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  10 => 
  array (
    'id' => 503035,
    'question_id' => 100440,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  11 => 
  array (
    'id' => 503036,
    'question_id' => 100440,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  12 => 
  array (
    'id' => 503037,
    'question_id' => 100441,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  13 => 
  array (
    'id' => 503038,
    'question_id' => 100441,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  14 => 
  array (
    'id' => 503039,
    'question_id' => 100441,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  15 => 
  array (
    'id' => 503040,
    'question_id' => 100441,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  16 => 
  array (
    'id' => 503041,
    'question_id' => 100442,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  17 => 
  array (
    'id' => 503042,
    'question_id' => 100442,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  18 => 
  array (
    'id' => 503043,
    'question_id' => 100442,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  19 => 
  array (
    'id' => 503044,
    'question_id' => 100442,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  20 => 
  array (
    'id' => 503045,
    'question_id' => 100443,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  21 => 
  array (
    'id' => 503046,
    'question_id' => 100443,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  22 => 
  array (
    'id' => 503047,
    'question_id' => 100443,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  23 => 
  array (
    'id' => 503048,
    'question_id' => 100443,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  24 => 
  array (
    'id' => 503049,
    'question_id' => 100444,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  25 => 
  array (
    'id' => 503050,
    'question_id' => 100444,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  26 => 
  array (
    'id' => 503051,
    'question_id' => 100444,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  27 => 
  array (
    'id' => 503052,
    'question_id' => 100444,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  28 => 
  array (
    'id' => 503053,
    'question_id' => 100445,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  29 => 
  array (
    'id' => 503054,
    'question_id' => 100445,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  30 => 
  array (
    'id' => 503055,
    'question_id' => 100445,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  31 => 
  array (
    'id' => 503056,
    'question_id' => 100445,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  32 => 
  array (
    'id' => 503057,
    'question_id' => 100446,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  33 => 
  array (
    'id' => 503058,
    'question_id' => 100446,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  34 => 
  array (
    'id' => 503059,
    'question_id' => 100446,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  35 => 
  array (
    'id' => 503060,
    'question_id' => 100446,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  36 => 
  array (
    'id' => 503061,
    'question_id' => 100447,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  37 => 
  array (
    'id' => 503062,
    'question_id' => 100447,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  38 => 
  array (
    'id' => 503063,
    'question_id' => 100447,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  39 => 
  array (
    'id' => 503064,
    'question_id' => 100447,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  40 => 
  array (
    'id' => 503065,
    'question_id' => 100448,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  41 => 
  array (
    'id' => 503066,
    'question_id' => 100448,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  42 => 
  array (
    'id' => 503067,
    'question_id' => 100448,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  43 => 
  array (
    'id' => 503068,
    'question_id' => 100448,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  44 => 
  array (
    'id' => 503069,
    'question_id' => 100449,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  45 => 
  array (
    'id' => 503070,
    'question_id' => 100449,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  46 => 
  array (
    'id' => 503071,
    'question_id' => 100449,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  47 => 
  array (
    'id' => 503072,
    'question_id' => 100449,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  48 => 
  array (
    'id' => 503073,
    'question_id' => 100450,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  49 => 
  array (
    'id' => 503074,
    'question_id' => 100450,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  50 => 
  array (
    'id' => 503075,
    'question_id' => 100450,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  51 => 
  array (
    'id' => 503076,
    'question_id' => 100450,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  52 => 
  array (
    'id' => 503077,
    'question_id' => 100451,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  53 => 
  array (
    'id' => 503078,
    'question_id' => 100451,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  54 => 
  array (
    'id' => 503079,
    'question_id' => 100451,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  55 => 
  array (
    'id' => 503080,
    'question_id' => 100451,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  56 => 
  array (
    'id' => 503081,
    'question_id' => 100452,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  57 => 
  array (
    'id' => 503082,
    'question_id' => 100452,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  58 => 
  array (
    'id' => 503083,
    'question_id' => 100452,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  59 => 
  array (
    'id' => 503084,
    'question_id' => 100452,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  60 => 
  array (
    'id' => 503085,
    'question_id' => 100453,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  61 => 
  array (
    'id' => 503086,
    'question_id' => 100453,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  62 => 
  array (
    'id' => 503087,
    'question_id' => 100453,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  63 => 
  array (
    'id' => 503088,
    'question_id' => 100453,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  64 => 
  array (
    'id' => 503089,
    'question_id' => 100454,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  65 => 
  array (
    'id' => 503090,
    'question_id' => 100454,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  66 => 
  array (
    'id' => 503091,
    'question_id' => 100454,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  67 => 
  array (
    'id' => 503092,
    'question_id' => 100454,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  68 => 
  array (
    'id' => 503093,
    'question_id' => 100455,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  69 => 
  array (
    'id' => 503094,
    'question_id' => 100455,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  70 => 
  array (
    'id' => 503095,
    'question_id' => 100455,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  71 => 
  array (
    'id' => 503096,
    'question_id' => 100455,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  72 => 
  array (
    'id' => 503097,
    'question_id' => 100456,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  73 => 
  array (
    'id' => 503098,
    'question_id' => 100456,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  74 => 
  array (
    'id' => 503099,
    'question_id' => 100456,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  75 => 
  array (
    'id' => 503100,
    'question_id' => 100456,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  76 => 
  array (
    'id' => 503101,
    'question_id' => 100457,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  77 => 
  array (
    'id' => 503102,
    'question_id' => 100457,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  78 => 
  array (
    'id' => 503103,
    'question_id' => 100457,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  79 => 
  array (
    'id' => 503104,
    'question_id' => 100457,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  80 => 
  array (
    'id' => 503105,
    'question_id' => 100458,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  81 => 
  array (
    'id' => 503106,
    'question_id' => 100458,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  82 => 
  array (
    'id' => 503107,
    'question_id' => 100458,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  83 => 
  array (
    'id' => 503108,
    'question_id' => 100458,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  84 => 
  array (
    'id' => 503109,
    'question_id' => 100459,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  85 => 
  array (
    'id' => 503110,
    'question_id' => 100459,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  86 => 
  array (
    'id' => 503111,
    'question_id' => 100459,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  87 => 
  array (
    'id' => 503112,
    'question_id' => 100459,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  88 => 
  array (
    'id' => 503113,
    'question_id' => 100460,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  89 => 
  array (
    'id' => 503114,
    'question_id' => 100460,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  90 => 
  array (
    'id' => 503115,
    'question_id' => 100460,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  91 => 
  array (
    'id' => 503116,
    'question_id' => 100460,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  92 => 
  array (
    'id' => 503117,
    'question_id' => 100461,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  93 => 
  array (
    'id' => 503118,
    'question_id' => 100461,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  94 => 
  array (
    'id' => 503119,
    'question_id' => 100461,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  95 => 
  array (
    'id' => 503120,
    'question_id' => 100461,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  96 => 
  array (
    'id' => 503121,
    'question_id' => 100462,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  97 => 
  array (
    'id' => 503122,
    'question_id' => 100462,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  98 => 
  array (
    'id' => 503123,
    'question_id' => 100462,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  99 => 
  array (
    'id' => 503124,
    'question_id' => 100462,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  100 => 
  array (
    'id' => 503125,
    'question_id' => 100463,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  101 => 
  array (
    'id' => 503126,
    'question_id' => 100463,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  102 => 
  array (
    'id' => 503127,
    'question_id' => 100463,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  103 => 
  array (
    'id' => 503128,
    'question_id' => 100463,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  104 => 
  array (
    'id' => 503129,
    'question_id' => 100464,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  105 => 
  array (
    'id' => 503130,
    'question_id' => 100464,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  106 => 
  array (
    'id' => 503131,
    'question_id' => 100464,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  107 => 
  array (
    'id' => 503132,
    'question_id' => 100464,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  108 => 
  array (
    'id' => 503133,
    'question_id' => 100465,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  109 => 
  array (
    'id' => 503134,
    'question_id' => 100465,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  110 => 
  array (
    'id' => 503135,
    'question_id' => 100465,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  111 => 
  array (
    'id' => 503136,
    'question_id' => 100465,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  112 => 
  array (
    'id' => 503137,
    'question_id' => 100466,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  113 => 
  array (
    'id' => 503138,
    'question_id' => 100466,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  114 => 
  array (
    'id' => 503139,
    'question_id' => 100466,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  115 => 
  array (
    'id' => 503140,
    'question_id' => 100466,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  116 => 
  array (
    'id' => 503141,
    'question_id' => 100467,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  117 => 
  array (
    'id' => 503142,
    'question_id' => 100467,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  118 => 
  array (
    'id' => 503143,
    'question_id' => 100467,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  119 => 
  array (
    'id' => 503144,
    'question_id' => 100467,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  120 => 
  array (
    'id' => 503145,
    'question_id' => 100468,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  121 => 
  array (
    'id' => 503146,
    'question_id' => 100468,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  122 => 
  array (
    'id' => 503147,
    'question_id' => 100468,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  123 => 
  array (
    'id' => 503148,
    'question_id' => 100468,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  124 => 
  array (
    'id' => 503149,
    'question_id' => 100469,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  125 => 
  array (
    'id' => 503150,
    'question_id' => 100469,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  126 => 
  array (
    'id' => 503151,
    'question_id' => 100469,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  127 => 
  array (
    'id' => 503152,
    'question_id' => 100469,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  128 => 
  array (
    'id' => 503153,
    'question_id' => 100470,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  129 => 
  array (
    'id' => 503154,
    'question_id' => 100470,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  130 => 
  array (
    'id' => 503155,
    'question_id' => 100470,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  131 => 
  array (
    'id' => 503156,
    'question_id' => 100470,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  132 => 
  array (
    'id' => 503157,
    'question_id' => 100471,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  133 => 
  array (
    'id' => 503158,
    'question_id' => 100471,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  134 => 
  array (
    'id' => 503159,
    'question_id' => 100471,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  135 => 
  array (
    'id' => 503160,
    'question_id' => 100471,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  136 => 
  array (
    'id' => 503161,
    'question_id' => 100472,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  137 => 
  array (
    'id' => 503162,
    'question_id' => 100472,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  138 => 
  array (
    'id' => 503163,
    'question_id' => 100472,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  139 => 
  array (
    'id' => 503164,
    'question_id' => 100472,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  140 => 
  array (
    'id' => 503165,
    'question_id' => 100473,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  141 => 
  array (
    'id' => 503166,
    'question_id' => 100473,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  142 => 
  array (
    'id' => 503167,
    'question_id' => 100473,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  143 => 
  array (
    'id' => 503168,
    'question_id' => 100473,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  144 => 
  array (
    'id' => 503169,
    'question_id' => 100474,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  145 => 
  array (
    'id' => 503170,
    'question_id' => 100474,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  146 => 
  array (
    'id' => 503171,
    'question_id' => 100474,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  147 => 
  array (
    'id' => 503172,
    'question_id' => 100474,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  148 => 
  array (
    'id' => 503173,
    'question_id' => 100475,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  149 => 
  array (
    'id' => 503174,
    'question_id' => 100475,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  150 => 
  array (
    'id' => 503175,
    'question_id' => 100475,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  151 => 
  array (
    'id' => 503176,
    'question_id' => 100475,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  152 => 
  array (
    'id' => 503177,
    'question_id' => 100476,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  153 => 
  array (
    'id' => 503178,
    'question_id' => 100476,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  154 => 
  array (
    'id' => 503179,
    'question_id' => 100476,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  155 => 
  array (
    'id' => 503180,
    'question_id' => 100476,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  156 => 
  array (
    'id' => 503181,
    'question_id' => 100477,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  157 => 
  array (
    'id' => 503182,
    'question_id' => 100477,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  158 => 
  array (
    'id' => 503183,
    'question_id' => 100477,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  159 => 
  array (
    'id' => 503184,
    'question_id' => 100477,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  160 => 
  array (
    'id' => 503185,
    'question_id' => 100478,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  161 => 
  array (
    'id' => 503186,
    'question_id' => 100478,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  162 => 
  array (
    'id' => 503187,
    'question_id' => 100478,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  163 => 
  array (
    'id' => 503188,
    'question_id' => 100478,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  164 => 
  array (
    'id' => 503189,
    'question_id' => 100479,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  165 => 
  array (
    'id' => 503190,
    'question_id' => 100479,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  166 => 
  array (
    'id' => 503191,
    'question_id' => 100479,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  167 => 
  array (
    'id' => 503192,
    'question_id' => 100479,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  168 => 
  array (
    'id' => 503193,
    'question_id' => 100480,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  169 => 
  array (
    'id' => 503194,
    'question_id' => 100480,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  170 => 
  array (
    'id' => 503195,
    'question_id' => 100480,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  171 => 
  array (
    'id' => 503196,
    'question_id' => 100480,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  172 => 
  array (
    'id' => 503197,
    'question_id' => 100481,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  173 => 
  array (
    'id' => 503198,
    'question_id' => 100481,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  174 => 
  array (
    'id' => 503199,
    'question_id' => 100481,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  175 => 
  array (
    'id' => 503200,
    'question_id' => 100481,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  176 => 
  array (
    'id' => 503201,
    'question_id' => 100482,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  177 => 
  array (
    'id' => 503202,
    'question_id' => 100482,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  178 => 
  array (
    'id' => 503203,
    'question_id' => 100482,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  179 => 
  array (
    'id' => 503204,
    'question_id' => 100482,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  180 => 
  array (
    'id' => 503205,
    'question_id' => 100483,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  181 => 
  array (
    'id' => 503206,
    'question_id' => 100483,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  182 => 
  array (
    'id' => 503207,
    'question_id' => 100483,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  183 => 
  array (
    'id' => 503208,
    'question_id' => 100483,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  184 => 
  array (
    'id' => 503209,
    'question_id' => 100484,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  185 => 
  array (
    'id' => 503210,
    'question_id' => 100484,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  186 => 
  array (
    'id' => 503211,
    'question_id' => 100484,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  187 => 
  array (
    'id' => 503212,
    'question_id' => 100484,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  188 => 
  array (
    'id' => 503213,
    'question_id' => 100485,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  189 => 
  array (
    'id' => 503214,
    'question_id' => 100485,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  190 => 
  array (
    'id' => 503215,
    'question_id' => 100485,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  191 => 
  array (
    'id' => 503216,
    'question_id' => 100485,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  192 => 
  array (
    'id' => 503217,
    'question_id' => 100486,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  193 => 
  array (
    'id' => 503218,
    'question_id' => 100486,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  194 => 
  array (
    'id' => 503219,
    'question_id' => 100486,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  195 => 
  array (
    'id' => 503220,
    'question_id' => 100486,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  196 => 
  array (
    'id' => 503221,
    'question_id' => 100487,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  197 => 
  array (
    'id' => 503222,
    'question_id' => 100487,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  198 => 
  array (
    'id' => 503223,
    'question_id' => 100487,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  199 => 
  array (
    'id' => 503224,
    'question_id' => 100487,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  200 => 
  array (
    'id' => 503225,
    'question_id' => 100488,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  201 => 
  array (
    'id' => 503226,
    'question_id' => 100488,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  202 => 
  array (
    'id' => 503227,
    'question_id' => 100488,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  203 => 
  array (
    'id' => 503228,
    'question_id' => 100488,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  204 => 
  array (
    'id' => 503229,
    'question_id' => 100489,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  205 => 
  array (
    'id' => 503230,
    'question_id' => 100489,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  206 => 
  array (
    'id' => 503231,
    'question_id' => 100489,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  207 => 
  array (
    'id' => 503232,
    'question_id' => 100489,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  208 => 
  array (
    'id' => 503233,
    'question_id' => 100490,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  209 => 
  array (
    'id' => 503234,
    'question_id' => 100490,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  210 => 
  array (
    'id' => 503235,
    'question_id' => 100490,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  211 => 
  array (
    'id' => 503236,
    'question_id' => 100490,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  212 => 
  array (
    'id' => 503237,
    'question_id' => 100491,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  213 => 
  array (
    'id' => 503238,
    'question_id' => 100491,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  214 => 
  array (
    'id' => 503239,
    'question_id' => 100491,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  215 => 
  array (
    'id' => 503240,
    'question_id' => 100491,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  216 => 
  array (
    'id' => 503241,
    'question_id' => 100492,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  217 => 
  array (
    'id' => 503242,
    'question_id' => 100492,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  218 => 
  array (
    'id' => 503243,
    'question_id' => 100492,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  219 => 
  array (
    'id' => 503244,
    'question_id' => 100492,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  220 => 
  array (
    'id' => 503245,
    'question_id' => 100493,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  221 => 
  array (
    'id' => 503246,
    'question_id' => 100493,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  222 => 
  array (
    'id' => 503247,
    'question_id' => 100493,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  223 => 
  array (
    'id' => 503248,
    'question_id' => 100493,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  224 => 
  array (
    'id' => 503249,
    'question_id' => 100494,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  225 => 
  array (
    'id' => 503250,
    'question_id' => 100494,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  226 => 
  array (
    'id' => 503251,
    'question_id' => 100494,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  227 => 
  array (
    'id' => 503252,
    'question_id' => 100494,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  228 => 
  array (
    'id' => 503253,
    'question_id' => 100495,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  229 => 
  array (
    'id' => 503254,
    'question_id' => 100495,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  230 => 
  array (
    'id' => 503255,
    'question_id' => 100495,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  231 => 
  array (
    'id' => 503256,
    'question_id' => 100495,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  232 => 
  array (
    'id' => 503257,
    'question_id' => 100496,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  233 => 
  array (
    'id' => 503258,
    'question_id' => 100496,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  234 => 
  array (
    'id' => 503259,
    'question_id' => 100496,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  235 => 
  array (
    'id' => 503260,
    'question_id' => 100496,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  236 => 
  array (
    'id' => 503261,
    'question_id' => 100497,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  237 => 
  array (
    'id' => 503262,
    'question_id' => 100497,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  238 => 
  array (
    'id' => 503263,
    'question_id' => 100497,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  239 => 
  array (
    'id' => 503264,
    'question_id' => 100497,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  240 => 
  array (
    'id' => 503265,
    'question_id' => 100498,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  241 => 
  array (
    'id' => 503266,
    'question_id' => 100498,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  242 => 
  array (
    'id' => 503267,
    'question_id' => 100498,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  243 => 
  array (
    'id' => 503268,
    'question_id' => 100498,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  244 => 
  array (
    'id' => 503269,
    'question_id' => 100499,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  245 => 
  array (
    'id' => 503270,
    'question_id' => 100499,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  246 => 
  array (
    'id' => 503271,
    'question_id' => 100499,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  247 => 
  array (
    'id' => 503272,
    'question_id' => 100499,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  248 => 
  array (
    'id' => 503273,
    'question_id' => 100500,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  249 => 
  array (
    'id' => 503274,
    'question_id' => 100500,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  250 => 
  array (
    'id' => 503275,
    'question_id' => 100500,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  251 => 
  array (
    'id' => 503276,
    'question_id' => 100500,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  252 => 
  array (
    'id' => 503277,
    'question_id' => 100501,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  253 => 
  array (
    'id' => 503278,
    'question_id' => 100501,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  254 => 
  array (
    'id' => 503279,
    'question_id' => 100501,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  255 => 
  array (
    'id' => 503280,
    'question_id' => 100501,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  256 => 
  array (
    'id' => 503281,
    'question_id' => 100502,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  257 => 
  array (
    'id' => 503282,
    'question_id' => 100502,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  258 => 
  array (
    'id' => 503283,
    'question_id' => 100502,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  259 => 
  array (
    'id' => 503284,
    'question_id' => 100502,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  260 => 
  array (
    'id' => 503285,
    'question_id' => 100503,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  261 => 
  array (
    'id' => 503286,
    'question_id' => 100503,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  262 => 
  array (
    'id' => 503287,
    'question_id' => 100503,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  263 => 
  array (
    'id' => 503288,
    'question_id' => 100503,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  264 => 
  array (
    'id' => 503289,
    'question_id' => 100504,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  265 => 
  array (
    'id' => 503290,
    'question_id' => 100504,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  266 => 
  array (
    'id' => 503291,
    'question_id' => 100504,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  267 => 
  array (
    'id' => 503292,
    'question_id' => 100504,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  268 => 
  array (
    'id' => 503293,
    'question_id' => 100505,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  269 => 
  array (
    'id' => 503294,
    'question_id' => 100505,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  270 => 
  array (
    'id' => 503295,
    'question_id' => 100505,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  271 => 
  array (
    'id' => 503296,
    'question_id' => 100505,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  272 => 
  array (
    'id' => 503297,
    'question_id' => 100506,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  273 => 
  array (
    'id' => 503298,
    'question_id' => 100506,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  274 => 
  array (
    'id' => 503299,
    'question_id' => 100506,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  275 => 
  array (
    'id' => 503300,
    'question_id' => 100506,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  276 => 
  array (
    'id' => 503301,
    'question_id' => 100507,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  277 => 
  array (
    'id' => 503302,
    'question_id' => 100507,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  278 => 
  array (
    'id' => 503303,
    'question_id' => 100507,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  279 => 
  array (
    'id' => 503304,
    'question_id' => 100507,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  280 => 
  array (
    'id' => 503305,
    'question_id' => 100508,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  281 => 
  array (
    'id' => 503306,
    'question_id' => 100508,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  282 => 
  array (
    'id' => 503307,
    'question_id' => 100508,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  283 => 
  array (
    'id' => 503308,
    'question_id' => 100508,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  284 => 
  array (
    'id' => 503309,
    'question_id' => 100509,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  285 => 
  array (
    'id' => 503310,
    'question_id' => 100509,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  286 => 
  array (
    'id' => 503311,
    'question_id' => 100509,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  287 => 
  array (
    'id' => 503312,
    'question_id' => 100509,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  288 => 
  array (
    'id' => 503313,
    'question_id' => 100510,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  289 => 
  array (
    'id' => 503314,
    'question_id' => 100510,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  290 => 
  array (
    'id' => 503315,
    'question_id' => 100510,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  291 => 
  array (
    'id' => 503316,
    'question_id' => 100510,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  292 => 
  array (
    'id' => 503317,
    'question_id' => 100511,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  293 => 
  array (
    'id' => 503318,
    'question_id' => 100511,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  294 => 
  array (
    'id' => 503319,
    'question_id' => 100511,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  295 => 
  array (
    'id' => 503320,
    'question_id' => 100511,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  296 => 
  array (
    'id' => 503321,
    'question_id' => 100512,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  297 => 
  array (
    'id' => 503322,
    'question_id' => 100512,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  298 => 
  array (
    'id' => 503323,
    'question_id' => 100512,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  299 => 
  array (
    'id' => 503324,
    'question_id' => 100512,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  300 => 
  array (
    'id' => 503325,
    'question_id' => 100513,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  301 => 
  array (
    'id' => 503326,
    'question_id' => 100513,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  302 => 
  array (
    'id' => 503327,
    'question_id' => 100513,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  303 => 
  array (
    'id' => 503328,
    'question_id' => 100513,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  304 => 
  array (
    'id' => 503329,
    'question_id' => 100514,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  305 => 
  array (
    'id' => 503330,
    'question_id' => 100514,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  306 => 
  array (
    'id' => 503331,
    'question_id' => 100514,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  307 => 
  array (
    'id' => 503332,
    'question_id' => 100514,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  308 => 
  array (
    'id' => 503333,
    'question_id' => 100515,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  309 => 
  array (
    'id' => 503334,
    'question_id' => 100515,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  310 => 
  array (
    'id' => 503335,
    'question_id' => 100515,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  311 => 
  array (
    'id' => 503336,
    'question_id' => 100515,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  312 => 
  array (
    'id' => 503337,
    'question_id' => 100516,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  313 => 
  array (
    'id' => 503338,
    'question_id' => 100516,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  314 => 
  array (
    'id' => 503339,
    'question_id' => 100516,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  315 => 
  array (
    'id' => 503340,
    'question_id' => 100516,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  316 => 
  array (
    'id' => 503341,
    'question_id' => 100517,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  317 => 
  array (
    'id' => 503342,
    'question_id' => 100517,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  318 => 
  array (
    'id' => 503343,
    'question_id' => 100517,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  319 => 
  array (
    'id' => 503344,
    'question_id' => 100517,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  320 => 
  array (
    'id' => 503345,
    'question_id' => 100518,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  321 => 
  array (
    'id' => 503346,
    'question_id' => 100518,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  322 => 
  array (
    'id' => 503347,
    'question_id' => 100518,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  323 => 
  array (
    'id' => 503348,
    'question_id' => 100518,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  324 => 
  array (
    'id' => 503349,
    'question_id' => 100519,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  325 => 
  array (
    'id' => 503350,
    'question_id' => 100519,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  326 => 
  array (
    'id' => 503351,
    'question_id' => 100519,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  327 => 
  array (
    'id' => 503352,
    'question_id' => 100519,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  328 => 
  array (
    'id' => 503353,
    'question_id' => 100520,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  329 => 
  array (
    'id' => 503354,
    'question_id' => 100520,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  330 => 
  array (
    'id' => 503355,
    'question_id' => 100520,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  331 => 
  array (
    'id' => 503356,
    'question_id' => 100520,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  332 => 
  array (
    'id' => 503357,
    'question_id' => 100521,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  333 => 
  array (
    'id' => 503358,
    'question_id' => 100521,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  334 => 
  array (
    'id' => 503359,
    'question_id' => 100521,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  335 => 
  array (
    'id' => 503360,
    'question_id' => 100521,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  336 => 
  array (
    'id' => 503361,
    'question_id' => 100522,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  337 => 
  array (
    'id' => 503362,
    'question_id' => 100522,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  338 => 
  array (
    'id' => 503363,
    'question_id' => 100522,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  339 => 
  array (
    'id' => 503364,
    'question_id' => 100522,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  340 => 
  array (
    'id' => 503365,
    'question_id' => 100523,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  341 => 
  array (
    'id' => 503366,
    'question_id' => 100523,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  342 => 
  array (
    'id' => 503367,
    'question_id' => 100523,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  343 => 
  array (
    'id' => 503368,
    'question_id' => 100523,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  344 => 
  array (
    'id' => 503369,
    'question_id' => 100524,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  345 => 
  array (
    'id' => 503370,
    'question_id' => 100524,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  346 => 
  array (
    'id' => 503371,
    'question_id' => 100524,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  347 => 
  array (
    'id' => 503372,
    'question_id' => 100524,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  348 => 
  array (
    'id' => 503373,
    'question_id' => 100525,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  349 => 
  array (
    'id' => 503374,
    'question_id' => 100525,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  350 => 
  array (
    'id' => 503375,
    'question_id' => 100525,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  351 => 
  array (
    'id' => 503376,
    'question_id' => 100525,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  352 => 
  array (
    'id' => 503377,
    'question_id' => 100526,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  353 => 
  array (
    'id' => 503378,
    'question_id' => 100526,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  354 => 
  array (
    'id' => 503379,
    'question_id' => 100526,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  355 => 
  array (
    'id' => 503380,
    'question_id' => 100526,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  356 => 
  array (
    'id' => 503381,
    'question_id' => 100527,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  357 => 
  array (
    'id' => 503382,
    'question_id' => 100527,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  358 => 
  array (
    'id' => 503383,
    'question_id' => 100527,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  359 => 
  array (
    'id' => 503384,
    'question_id' => 100527,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  360 => 
  array (
    'id' => 503385,
    'question_id' => 100528,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  361 => 
  array (
    'id' => 503386,
    'question_id' => 100528,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  362 => 
  array (
    'id' => 503387,
    'question_id' => 100528,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  363 => 
  array (
    'id' => 503388,
    'question_id' => 100528,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  364 => 
  array (
    'id' => 503389,
    'question_id' => 100529,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  365 => 
  array (
    'id' => 503390,
    'question_id' => 100529,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  366 => 
  array (
    'id' => 503391,
    'question_id' => 100529,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  367 => 
  array (
    'id' => 503392,
    'question_id' => 100529,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  368 => 
  array (
    'id' => 503393,
    'question_id' => 100530,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  369 => 
  array (
    'id' => 503394,
    'question_id' => 100530,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  370 => 
  array (
    'id' => 503395,
    'question_id' => 100530,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  371 => 
  array (
    'id' => 503396,
    'question_id' => 100530,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  372 => 
  array (
    'id' => 503397,
    'question_id' => 100531,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  373 => 
  array (
    'id' => 503398,
    'question_id' => 100531,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  374 => 
  array (
    'id' => 503399,
    'question_id' => 100531,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  375 => 
  array (
    'id' => 503400,
    'question_id' => 100531,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  376 => 
  array (
    'id' => 503401,
    'question_id' => 100532,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  377 => 
  array (
    'id' => 503402,
    'question_id' => 100532,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  378 => 
  array (
    'id' => 503403,
    'question_id' => 100532,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  379 => 
  array (
    'id' => 503404,
    'question_id' => 100532,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  380 => 
  array (
    'id' => 503405,
    'question_id' => 100533,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  381 => 
  array (
    'id' => 503406,
    'question_id' => 100533,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  382 => 
  array (
    'id' => 503407,
    'question_id' => 100533,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  383 => 
  array (
    'id' => 503408,
    'question_id' => 100533,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  384 => 
  array (
    'id' => 503409,
    'question_id' => 100534,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  385 => 
  array (
    'id' => 503410,
    'question_id' => 100534,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  386 => 
  array (
    'id' => 503411,
    'question_id' => 100534,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  387 => 
  array (
    'id' => 503412,
    'question_id' => 100534,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  388 => 
  array (
    'id' => 503413,
    'question_id' => 100535,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  389 => 
  array (
    'id' => 503414,
    'question_id' => 100535,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  390 => 
  array (
    'id' => 503415,
    'question_id' => 100535,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  391 => 
  array (
    'id' => 503416,
    'question_id' => 100535,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  392 => 
  array (
    'id' => 503417,
    'question_id' => 100536,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  393 => 
  array (
    'id' => 503418,
    'question_id' => 100536,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  394 => 
  array (
    'id' => 503419,
    'question_id' => 100536,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  395 => 
  array (
    'id' => 503420,
    'question_id' => 100536,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  396 => 
  array (
    'id' => 503421,
    'question_id' => 100537,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  397 => 
  array (
    'id' => 503422,
    'question_id' => 100537,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  398 => 
  array (
    'id' => 503423,
    'question_id' => 100537,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  399 => 
  array (
    'id' => 503424,
    'question_id' => 100537,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
);
        foreach ($options as $data) { QuestionOption::updateOrCreate(['id' => $data['id']], $data); }

        $options = array (
  0 => 
  array (
    'id' => 503425,
    'question_id' => 100538,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  1 => 
  array (
    'id' => 503426,
    'question_id' => 100538,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  2 => 
  array (
    'id' => 503427,
    'question_id' => 100538,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  3 => 
  array (
    'id' => 503428,
    'question_id' => 100538,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  4 => 
  array (
    'id' => 503429,
    'question_id' => 100539,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  5 => 
  array (
    'id' => 503430,
    'question_id' => 100539,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  6 => 
  array (
    'id' => 503431,
    'question_id' => 100539,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  7 => 
  array (
    'id' => 503432,
    'question_id' => 100539,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  8 => 
  array (
    'id' => 503433,
    'question_id' => 100540,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  9 => 
  array (
    'id' => 503434,
    'question_id' => 100540,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  10 => 
  array (
    'id' => 503435,
    'question_id' => 100540,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  11 => 
  array (
    'id' => 503436,
    'question_id' => 100540,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  12 => 
  array (
    'id' => 503437,
    'question_id' => 100541,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  13 => 
  array (
    'id' => 503438,
    'question_id' => 100541,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  14 => 
  array (
    'id' => 503439,
    'question_id' => 100541,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  15 => 
  array (
    'id' => 503440,
    'question_id' => 100541,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  16 => 
  array (
    'id' => 503441,
    'question_id' => 100542,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  17 => 
  array (
    'id' => 503442,
    'question_id' => 100542,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  18 => 
  array (
    'id' => 503443,
    'question_id' => 100542,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  19 => 
  array (
    'id' => 503444,
    'question_id' => 100542,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  20 => 
  array (
    'id' => 503445,
    'question_id' => 100543,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  21 => 
  array (
    'id' => 503446,
    'question_id' => 100543,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  22 => 
  array (
    'id' => 503447,
    'question_id' => 100543,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  23 => 
  array (
    'id' => 503448,
    'question_id' => 100543,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  24 => 
  array (
    'id' => 503449,
    'question_id' => 100544,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  25 => 
  array (
    'id' => 503450,
    'question_id' => 100544,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  26 => 
  array (
    'id' => 503451,
    'question_id' => 100544,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  27 => 
  array (
    'id' => 503452,
    'question_id' => 100544,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  28 => 
  array (
    'id' => 503453,
    'question_id' => 100545,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  29 => 
  array (
    'id' => 503454,
    'question_id' => 100545,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  30 => 
  array (
    'id' => 503455,
    'question_id' => 100545,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  31 => 
  array (
    'id' => 503456,
    'question_id' => 100545,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  32 => 
  array (
    'id' => 503457,
    'question_id' => 100546,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  33 => 
  array (
    'id' => 503458,
    'question_id' => 100546,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  34 => 
  array (
    'id' => 503459,
    'question_id' => 100546,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  35 => 
  array (
    'id' => 503460,
    'question_id' => 100546,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  36 => 
  array (
    'id' => 503461,
    'question_id' => 100547,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  37 => 
  array (
    'id' => 503462,
    'question_id' => 100547,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  38 => 
  array (
    'id' => 503463,
    'question_id' => 100547,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  39 => 
  array (
    'id' => 503464,
    'question_id' => 100547,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  40 => 
  array (
    'id' => 503465,
    'question_id' => 100548,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  41 => 
  array (
    'id' => 503466,
    'question_id' => 100548,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  42 => 
  array (
    'id' => 503467,
    'question_id' => 100548,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  43 => 
  array (
    'id' => 503468,
    'question_id' => 100548,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  44 => 
  array (
    'id' => 503469,
    'question_id' => 100549,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  45 => 
  array (
    'id' => 503470,
    'question_id' => 100549,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  46 => 
  array (
    'id' => 503471,
    'question_id' => 100549,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  47 => 
  array (
    'id' => 503472,
    'question_id' => 100549,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  48 => 
  array (
    'id' => 503473,
    'question_id' => 100550,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  49 => 
  array (
    'id' => 503474,
    'question_id' => 100550,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  50 => 
  array (
    'id' => 503475,
    'question_id' => 100550,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  51 => 
  array (
    'id' => 503476,
    'question_id' => 100550,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  52 => 
  array (
    'id' => 503477,
    'question_id' => 100551,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  53 => 
  array (
    'id' => 503478,
    'question_id' => 100551,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  54 => 
  array (
    'id' => 503479,
    'question_id' => 100551,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  55 => 
  array (
    'id' => 503480,
    'question_id' => 100551,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  56 => 
  array (
    'id' => 503481,
    'question_id' => 100552,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  57 => 
  array (
    'id' => 503482,
    'question_id' => 100552,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  58 => 
  array (
    'id' => 503483,
    'question_id' => 100552,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  59 => 
  array (
    'id' => 503484,
    'question_id' => 100552,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  60 => 
  array (
    'id' => 503485,
    'question_id' => 100553,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  61 => 
  array (
    'id' => 503486,
    'question_id' => 100553,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  62 => 
  array (
    'id' => 503487,
    'question_id' => 100553,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  63 => 
  array (
    'id' => 503488,
    'question_id' => 100553,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  64 => 
  array (
    'id' => 503489,
    'question_id' => 100554,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  65 => 
  array (
    'id' => 503490,
    'question_id' => 100554,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  66 => 
  array (
    'id' => 503491,
    'question_id' => 100554,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  67 => 
  array (
    'id' => 503492,
    'question_id' => 100554,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  68 => 
  array (
    'id' => 503493,
    'question_id' => 100555,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  69 => 
  array (
    'id' => 503494,
    'question_id' => 100555,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  70 => 
  array (
    'id' => 503495,
    'question_id' => 100555,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  71 => 
  array (
    'id' => 503496,
    'question_id' => 100555,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  72 => 
  array (
    'id' => 503497,
    'question_id' => 100556,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  73 => 
  array (
    'id' => 503498,
    'question_id' => 100556,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  74 => 
  array (
    'id' => 503499,
    'question_id' => 100556,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  75 => 
  array (
    'id' => 503500,
    'question_id' => 100556,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  76 => 
  array (
    'id' => 503501,
    'question_id' => 100557,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  77 => 
  array (
    'id' => 503502,
    'question_id' => 100557,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  78 => 
  array (
    'id' => 503503,
    'question_id' => 100557,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  79 => 
  array (
    'id' => 503504,
    'question_id' => 100557,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  80 => 
  array (
    'id' => 503505,
    'question_id' => 100558,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  81 => 
  array (
    'id' => 503506,
    'question_id' => 100558,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  82 => 
  array (
    'id' => 503507,
    'question_id' => 100558,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  83 => 
  array (
    'id' => 503508,
    'question_id' => 100558,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  84 => 
  array (
    'id' => 503509,
    'question_id' => 100559,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  85 => 
  array (
    'id' => 503510,
    'question_id' => 100559,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  86 => 
  array (
    'id' => 503511,
    'question_id' => 100559,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  87 => 
  array (
    'id' => 503512,
    'question_id' => 100559,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  88 => 
  array (
    'id' => 503513,
    'question_id' => 100560,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  89 => 
  array (
    'id' => 503514,
    'question_id' => 100560,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  90 => 
  array (
    'id' => 503515,
    'question_id' => 100560,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  91 => 
  array (
    'id' => 503516,
    'question_id' => 100560,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  92 => 
  array (
    'id' => 503517,
    'question_id' => 100561,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  93 => 
  array (
    'id' => 503518,
    'question_id' => 100561,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  94 => 
  array (
    'id' => 503519,
    'question_id' => 100561,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  95 => 
  array (
    'id' => 503520,
    'question_id' => 100561,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  96 => 
  array (
    'id' => 503521,
    'question_id' => 100562,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  97 => 
  array (
    'id' => 503522,
    'question_id' => 100562,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  98 => 
  array (
    'id' => 503523,
    'question_id' => 100562,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  99 => 
  array (
    'id' => 503524,
    'question_id' => 100562,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  100 => 
  array (
    'id' => 503525,
    'question_id' => 100563,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  101 => 
  array (
    'id' => 503526,
    'question_id' => 100563,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  102 => 
  array (
    'id' => 503527,
    'question_id' => 100563,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  103 => 
  array (
    'id' => 503528,
    'question_id' => 100563,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  104 => 
  array (
    'id' => 503529,
    'question_id' => 100564,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  105 => 
  array (
    'id' => 503530,
    'question_id' => 100564,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  106 => 
  array (
    'id' => 503531,
    'question_id' => 100564,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  107 => 
  array (
    'id' => 503532,
    'question_id' => 100564,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  108 => 
  array (
    'id' => 503533,
    'question_id' => 100565,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  109 => 
  array (
    'id' => 503534,
    'question_id' => 100565,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  110 => 
  array (
    'id' => 503535,
    'question_id' => 100565,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  111 => 
  array (
    'id' => 503536,
    'question_id' => 100565,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  112 => 
  array (
    'id' => 503537,
    'question_id' => 100566,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  113 => 
  array (
    'id' => 503538,
    'question_id' => 100566,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  114 => 
  array (
    'id' => 503539,
    'question_id' => 100566,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  115 => 
  array (
    'id' => 503540,
    'question_id' => 100566,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  116 => 
  array (
    'id' => 503541,
    'question_id' => 100567,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  117 => 
  array (
    'id' => 503542,
    'question_id' => 100567,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  118 => 
  array (
    'id' => 503543,
    'question_id' => 100567,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  119 => 
  array (
    'id' => 503544,
    'question_id' => 100567,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  120 => 
  array (
    'id' => 503545,
    'question_id' => 100568,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  121 => 
  array (
    'id' => 503546,
    'question_id' => 100568,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  122 => 
  array (
    'id' => 503547,
    'question_id' => 100568,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  123 => 
  array (
    'id' => 503548,
    'question_id' => 100568,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  124 => 
  array (
    'id' => 503549,
    'question_id' => 100569,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  125 => 
  array (
    'id' => 503550,
    'question_id' => 100569,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  126 => 
  array (
    'id' => 503551,
    'question_id' => 100569,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  127 => 
  array (
    'id' => 503552,
    'question_id' => 100569,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  128 => 
  array (
    'id' => 503553,
    'question_id' => 100570,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  129 => 
  array (
    'id' => 503554,
    'question_id' => 100570,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  130 => 
  array (
    'id' => 503555,
    'question_id' => 100570,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  131 => 
  array (
    'id' => 503556,
    'question_id' => 100570,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  132 => 
  array (
    'id' => 503557,
    'question_id' => 100571,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  133 => 
  array (
    'id' => 503558,
    'question_id' => 100571,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  134 => 
  array (
    'id' => 503559,
    'question_id' => 100571,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  135 => 
  array (
    'id' => 503560,
    'question_id' => 100571,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  136 => 
  array (
    'id' => 503561,
    'question_id' => 100572,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  137 => 
  array (
    'id' => 503562,
    'question_id' => 100572,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  138 => 
  array (
    'id' => 503563,
    'question_id' => 100572,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  139 => 
  array (
    'id' => 503564,
    'question_id' => 100572,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  140 => 
  array (
    'id' => 503565,
    'question_id' => 100573,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  141 => 
  array (
    'id' => 503566,
    'question_id' => 100573,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  142 => 
  array (
    'id' => 503567,
    'question_id' => 100573,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  143 => 
  array (
    'id' => 503568,
    'question_id' => 100573,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  144 => 
  array (
    'id' => 503569,
    'question_id' => 100574,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  145 => 
  array (
    'id' => 503570,
    'question_id' => 100574,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  146 => 
  array (
    'id' => 503571,
    'question_id' => 100574,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  147 => 
  array (
    'id' => 503572,
    'question_id' => 100574,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  148 => 
  array (
    'id' => 503573,
    'question_id' => 100575,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  149 => 
  array (
    'id' => 503574,
    'question_id' => 100575,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  150 => 
  array (
    'id' => 503575,
    'question_id' => 100575,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  151 => 
  array (
    'id' => 503576,
    'question_id' => 100575,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  152 => 
  array (
    'id' => 503577,
    'question_id' => 100576,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  153 => 
  array (
    'id' => 503578,
    'question_id' => 100576,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  154 => 
  array (
    'id' => 503579,
    'question_id' => 100576,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  155 => 
  array (
    'id' => 503580,
    'question_id' => 100576,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  156 => 
  array (
    'id' => 503581,
    'question_id' => 100577,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  157 => 
  array (
    'id' => 503582,
    'question_id' => 100577,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  158 => 
  array (
    'id' => 503583,
    'question_id' => 100577,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  159 => 
  array (
    'id' => 503584,
    'question_id' => 100577,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  160 => 
  array (
    'id' => 503585,
    'question_id' => 100578,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  161 => 
  array (
    'id' => 503586,
    'question_id' => 100578,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  162 => 
  array (
    'id' => 503587,
    'question_id' => 100578,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  163 => 
  array (
    'id' => 503588,
    'question_id' => 100578,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  164 => 
  array (
    'id' => 503589,
    'question_id' => 100579,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  165 => 
  array (
    'id' => 503590,
    'question_id' => 100579,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  166 => 
  array (
    'id' => 503591,
    'question_id' => 100579,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  167 => 
  array (
    'id' => 503592,
    'question_id' => 100579,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  168 => 
  array (
    'id' => 503593,
    'question_id' => 100580,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  169 => 
  array (
    'id' => 503594,
    'question_id' => 100580,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  170 => 
  array (
    'id' => 503595,
    'question_id' => 100580,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  171 => 
  array (
    'id' => 503596,
    'question_id' => 100580,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  172 => 
  array (
    'id' => 503597,
    'question_id' => 100581,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  173 => 
  array (
    'id' => 503598,
    'question_id' => 100581,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  174 => 
  array (
    'id' => 503599,
    'question_id' => 100581,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  175 => 
  array (
    'id' => 503600,
    'question_id' => 100581,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  176 => 
  array (
    'id' => 503601,
    'question_id' => 100582,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  177 => 
  array (
    'id' => 503602,
    'question_id' => 100582,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  178 => 
  array (
    'id' => 503603,
    'question_id' => 100582,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  179 => 
  array (
    'id' => 503604,
    'question_id' => 100582,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  180 => 
  array (
    'id' => 503605,
    'question_id' => 100583,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  181 => 
  array (
    'id' => 503606,
    'question_id' => 100583,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  182 => 
  array (
    'id' => 503607,
    'question_id' => 100583,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  183 => 
  array (
    'id' => 503608,
    'question_id' => 100583,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  184 => 
  array (
    'id' => 503609,
    'question_id' => 100584,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  185 => 
  array (
    'id' => 503610,
    'question_id' => 100584,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  186 => 
  array (
    'id' => 503611,
    'question_id' => 100584,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  187 => 
  array (
    'id' => 503612,
    'question_id' => 100584,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  188 => 
  array (
    'id' => 503613,
    'question_id' => 100585,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  189 => 
  array (
    'id' => 503614,
    'question_id' => 100585,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  190 => 
  array (
    'id' => 503615,
    'question_id' => 100585,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  191 => 
  array (
    'id' => 503616,
    'question_id' => 100585,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  192 => 
  array (
    'id' => 503617,
    'question_id' => 100586,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  193 => 
  array (
    'id' => 503618,
    'question_id' => 100586,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  194 => 
  array (
    'id' => 503619,
    'question_id' => 100586,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  195 => 
  array (
    'id' => 503620,
    'question_id' => 100586,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  196 => 
  array (
    'id' => 503621,
    'question_id' => 100587,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  197 => 
  array (
    'id' => 503622,
    'question_id' => 100587,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  198 => 
  array (
    'id' => 503623,
    'question_id' => 100587,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  199 => 
  array (
    'id' => 503624,
    'question_id' => 100587,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  200 => 
  array (
    'id' => 503625,
    'question_id' => 100588,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  201 => 
  array (
    'id' => 503626,
    'question_id' => 100588,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  202 => 
  array (
    'id' => 503627,
    'question_id' => 100588,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  203 => 
  array (
    'id' => 503628,
    'question_id' => 100588,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  204 => 
  array (
    'id' => 503629,
    'question_id' => 100589,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  205 => 
  array (
    'id' => 503630,
    'question_id' => 100589,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  206 => 
  array (
    'id' => 503631,
    'question_id' => 100589,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  207 => 
  array (
    'id' => 503632,
    'question_id' => 100589,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  208 => 
  array (
    'id' => 503633,
    'question_id' => 100590,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  209 => 
  array (
    'id' => 503634,
    'question_id' => 100590,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  210 => 
  array (
    'id' => 503635,
    'question_id' => 100590,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  211 => 
  array (
    'id' => 503636,
    'question_id' => 100590,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  212 => 
  array (
    'id' => 503637,
    'question_id' => 100591,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  213 => 
  array (
    'id' => 503638,
    'question_id' => 100591,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  214 => 
  array (
    'id' => 503639,
    'question_id' => 100591,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  215 => 
  array (
    'id' => 503640,
    'question_id' => 100591,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  216 => 
  array (
    'id' => 503641,
    'question_id' => 100592,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  217 => 
  array (
    'id' => 503642,
    'question_id' => 100592,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  218 => 
  array (
    'id' => 503643,
    'question_id' => 100592,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  219 => 
  array (
    'id' => 503644,
    'question_id' => 100592,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  220 => 
  array (
    'id' => 503645,
    'question_id' => 100593,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  221 => 
  array (
    'id' => 503646,
    'question_id' => 100593,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  222 => 
  array (
    'id' => 503647,
    'question_id' => 100593,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  223 => 
  array (
    'id' => 503648,
    'question_id' => 100593,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  224 => 
  array (
    'id' => 503649,
    'question_id' => 100594,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  225 => 
  array (
    'id' => 503650,
    'question_id' => 100594,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  226 => 
  array (
    'id' => 503651,
    'question_id' => 100594,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  227 => 
  array (
    'id' => 503652,
    'question_id' => 100594,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  228 => 
  array (
    'id' => 503653,
    'question_id' => 100595,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  229 => 
  array (
    'id' => 503654,
    'question_id' => 100595,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  230 => 
  array (
    'id' => 503655,
    'question_id' => 100595,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  231 => 
  array (
    'id' => 503656,
    'question_id' => 100595,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  232 => 
  array (
    'id' => 503657,
    'question_id' => 100596,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  233 => 
  array (
    'id' => 503658,
    'question_id' => 100596,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  234 => 
  array (
    'id' => 503659,
    'question_id' => 100596,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  235 => 
  array (
    'id' => 503660,
    'question_id' => 100596,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  236 => 
  array (
    'id' => 503661,
    'question_id' => 100597,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  237 => 
  array (
    'id' => 503662,
    'question_id' => 100597,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  238 => 
  array (
    'id' => 503663,
    'question_id' => 100597,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  239 => 
  array (
    'id' => 503664,
    'question_id' => 100597,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  240 => 
  array (
    'id' => 503665,
    'question_id' => 100598,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  241 => 
  array (
    'id' => 503666,
    'question_id' => 100598,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  242 => 
  array (
    'id' => 503667,
    'question_id' => 100598,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  243 => 
  array (
    'id' => 503668,
    'question_id' => 100598,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  244 => 
  array (
    'id' => 503669,
    'question_id' => 100599,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  245 => 
  array (
    'id' => 503670,
    'question_id' => 100599,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  246 => 
  array (
    'id' => 503671,
    'question_id' => 100599,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  247 => 
  array (
    'id' => 503672,
    'question_id' => 100599,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  248 => 
  array (
    'id' => 503673,
    'question_id' => 100600,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  249 => 
  array (
    'id' => 503674,
    'question_id' => 100600,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  250 => 
  array (
    'id' => 503675,
    'question_id' => 100600,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  251 => 
  array (
    'id' => 503676,
    'question_id' => 100600,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  252 => 
  array (
    'id' => 503677,
    'question_id' => 100601,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  253 => 
  array (
    'id' => 503678,
    'question_id' => 100601,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  254 => 
  array (
    'id' => 503679,
    'question_id' => 100601,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  255 => 
  array (
    'id' => 503680,
    'question_id' => 100601,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  256 => 
  array (
    'id' => 503681,
    'question_id' => 100602,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  257 => 
  array (
    'id' => 503682,
    'question_id' => 100602,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  258 => 
  array (
    'id' => 503683,
    'question_id' => 100602,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  259 => 
  array (
    'id' => 503684,
    'question_id' => 100602,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  260 => 
  array (
    'id' => 503685,
    'question_id' => 100603,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  261 => 
  array (
    'id' => 503686,
    'question_id' => 100603,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  262 => 
  array (
    'id' => 503687,
    'question_id' => 100603,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  263 => 
  array (
    'id' => 503688,
    'question_id' => 100603,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  264 => 
  array (
    'id' => 503689,
    'question_id' => 100604,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  265 => 
  array (
    'id' => 503690,
    'question_id' => 100604,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  266 => 
  array (
    'id' => 503691,
    'question_id' => 100604,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  267 => 
  array (
    'id' => 503692,
    'question_id' => 100604,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  268 => 
  array (
    'id' => 503693,
    'question_id' => 100605,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  269 => 
  array (
    'id' => 503694,
    'question_id' => 100605,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  270 => 
  array (
    'id' => 503695,
    'question_id' => 100605,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  271 => 
  array (
    'id' => 503696,
    'question_id' => 100605,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  272 => 
  array (
    'id' => 503697,
    'question_id' => 100606,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  273 => 
  array (
    'id' => 503698,
    'question_id' => 100606,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  274 => 
  array (
    'id' => 503699,
    'question_id' => 100606,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  275 => 
  array (
    'id' => 503700,
    'question_id' => 100606,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  276 => 
  array (
    'id' => 503701,
    'question_id' => 100607,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  277 => 
  array (
    'id' => 503702,
    'question_id' => 100607,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  278 => 
  array (
    'id' => 503703,
    'question_id' => 100607,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  279 => 
  array (
    'id' => 503704,
    'question_id' => 100607,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  280 => 
  array (
    'id' => 503705,
    'question_id' => 100608,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  281 => 
  array (
    'id' => 503706,
    'question_id' => 100608,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  282 => 
  array (
    'id' => 503707,
    'question_id' => 100608,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  283 => 
  array (
    'id' => 503708,
    'question_id' => 100608,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  284 => 
  array (
    'id' => 503709,
    'question_id' => 100609,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  285 => 
  array (
    'id' => 503710,
    'question_id' => 100609,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  286 => 
  array (
    'id' => 503711,
    'question_id' => 100609,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  287 => 
  array (
    'id' => 503712,
    'question_id' => 100609,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  288 => 
  array (
    'id' => 503713,
    'question_id' => 100610,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  289 => 
  array (
    'id' => 503714,
    'question_id' => 100610,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  290 => 
  array (
    'id' => 503715,
    'question_id' => 100610,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  291 => 
  array (
    'id' => 503716,
    'question_id' => 100610,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  292 => 
  array (
    'id' => 503717,
    'question_id' => 100611,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  293 => 
  array (
    'id' => 503718,
    'question_id' => 100611,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  294 => 
  array (
    'id' => 503719,
    'question_id' => 100611,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  295 => 
  array (
    'id' => 503720,
    'question_id' => 100611,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  296 => 
  array (
    'id' => 503721,
    'question_id' => 100612,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  297 => 
  array (
    'id' => 503722,
    'question_id' => 100612,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  298 => 
  array (
    'id' => 503723,
    'question_id' => 100612,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  299 => 
  array (
    'id' => 503724,
    'question_id' => 100612,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  300 => 
  array (
    'id' => 503725,
    'question_id' => 100613,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  301 => 
  array (
    'id' => 503726,
    'question_id' => 100613,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  302 => 
  array (
    'id' => 503727,
    'question_id' => 100613,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  303 => 
  array (
    'id' => 503728,
    'question_id' => 100613,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  304 => 
  array (
    'id' => 503729,
    'question_id' => 100614,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  305 => 
  array (
    'id' => 503730,
    'question_id' => 100614,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  306 => 
  array (
    'id' => 503731,
    'question_id' => 100614,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  307 => 
  array (
    'id' => 503732,
    'question_id' => 100614,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  308 => 
  array (
    'id' => 503733,
    'question_id' => 100615,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  309 => 
  array (
    'id' => 503734,
    'question_id' => 100615,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  310 => 
  array (
    'id' => 503735,
    'question_id' => 100615,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  311 => 
  array (
    'id' => 503736,
    'question_id' => 100615,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  312 => 
  array (
    'id' => 503737,
    'question_id' => 100616,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  313 => 
  array (
    'id' => 503738,
    'question_id' => 100616,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  314 => 
  array (
    'id' => 503739,
    'question_id' => 100616,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  315 => 
  array (
    'id' => 503740,
    'question_id' => 100616,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  316 => 
  array (
    'id' => 503741,
    'question_id' => 100617,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  317 => 
  array (
    'id' => 503742,
    'question_id' => 100617,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  318 => 
  array (
    'id' => 503743,
    'question_id' => 100617,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  319 => 
  array (
    'id' => 503744,
    'question_id' => 100617,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  320 => 
  array (
    'id' => 503745,
    'question_id' => 100618,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  321 => 
  array (
    'id' => 503746,
    'question_id' => 100618,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  322 => 
  array (
    'id' => 503747,
    'question_id' => 100618,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  323 => 
  array (
    'id' => 503748,
    'question_id' => 100618,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  324 => 
  array (
    'id' => 503749,
    'question_id' => 100619,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  325 => 
  array (
    'id' => 503750,
    'question_id' => 100619,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  326 => 
  array (
    'id' => 503751,
    'question_id' => 100619,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  327 => 
  array (
    'id' => 503752,
    'question_id' => 100619,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  328 => 
  array (
    'id' => 503753,
    'question_id' => 100620,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  329 => 
  array (
    'id' => 503754,
    'question_id' => 100620,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  330 => 
  array (
    'id' => 503755,
    'question_id' => 100620,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  331 => 
  array (
    'id' => 503756,
    'question_id' => 100620,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  332 => 
  array (
    'id' => 503757,
    'question_id' => 100621,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  333 => 
  array (
    'id' => 503758,
    'question_id' => 100621,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  334 => 
  array (
    'id' => 503759,
    'question_id' => 100621,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  335 => 
  array (
    'id' => 503760,
    'question_id' => 100621,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  336 => 
  array (
    'id' => 503761,
    'question_id' => 100622,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  337 => 
  array (
    'id' => 503762,
    'question_id' => 100622,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  338 => 
  array (
    'id' => 503763,
    'question_id' => 100622,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  339 => 
  array (
    'id' => 503764,
    'question_id' => 100622,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  340 => 
  array (
    'id' => 503765,
    'question_id' => 100623,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  341 => 
  array (
    'id' => 503766,
    'question_id' => 100623,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  342 => 
  array (
    'id' => 503767,
    'question_id' => 100623,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  343 => 
  array (
    'id' => 503768,
    'question_id' => 100623,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  344 => 
  array (
    'id' => 503769,
    'question_id' => 100624,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  345 => 
  array (
    'id' => 503770,
    'question_id' => 100624,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  346 => 
  array (
    'id' => 503771,
    'question_id' => 100624,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  347 => 
  array (
    'id' => 503772,
    'question_id' => 100624,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  348 => 
  array (
    'id' => 503773,
    'question_id' => 100625,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  349 => 
  array (
    'id' => 503774,
    'question_id' => 100625,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  350 => 
  array (
    'id' => 503775,
    'question_id' => 100625,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  351 => 
  array (
    'id' => 503776,
    'question_id' => 100625,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  352 => 
  array (
    'id' => 503777,
    'question_id' => 100626,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  353 => 
  array (
    'id' => 503778,
    'question_id' => 100626,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  354 => 
  array (
    'id' => 503779,
    'question_id' => 100626,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  355 => 
  array (
    'id' => 503780,
    'question_id' => 100626,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  356 => 
  array (
    'id' => 503781,
    'question_id' => 100627,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  357 => 
  array (
    'id' => 503782,
    'question_id' => 100627,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  358 => 
  array (
    'id' => 503783,
    'question_id' => 100627,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  359 => 
  array (
    'id' => 503784,
    'question_id' => 100627,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  360 => 
  array (
    'id' => 503785,
    'question_id' => 100628,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  361 => 
  array (
    'id' => 503786,
    'question_id' => 100628,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  362 => 
  array (
    'id' => 503787,
    'question_id' => 100628,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  363 => 
  array (
    'id' => 503788,
    'question_id' => 100628,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  364 => 
  array (
    'id' => 503789,
    'question_id' => 100629,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  365 => 
  array (
    'id' => 503790,
    'question_id' => 100629,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  366 => 
  array (
    'id' => 503791,
    'question_id' => 100629,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  367 => 
  array (
    'id' => 503792,
    'question_id' => 100629,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  368 => 
  array (
    'id' => 503793,
    'question_id' => 100630,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  369 => 
  array (
    'id' => 503794,
    'question_id' => 100630,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  370 => 
  array (
    'id' => 503795,
    'question_id' => 100630,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  371 => 
  array (
    'id' => 503796,
    'question_id' => 100630,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  372 => 
  array (
    'id' => 503797,
    'question_id' => 100631,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  373 => 
  array (
    'id' => 503798,
    'question_id' => 100631,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  374 => 
  array (
    'id' => 503799,
    'question_id' => 100631,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  375 => 
  array (
    'id' => 503800,
    'question_id' => 100631,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  376 => 
  array (
    'id' => 503801,
    'question_id' => 100632,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  377 => 
  array (
    'id' => 503802,
    'question_id' => 100632,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  378 => 
  array (
    'id' => 503803,
    'question_id' => 100632,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  379 => 
  array (
    'id' => 503804,
    'question_id' => 100632,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  380 => 
  array (
    'id' => 503805,
    'question_id' => 100633,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  381 => 
  array (
    'id' => 503806,
    'question_id' => 100633,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  382 => 
  array (
    'id' => 503807,
    'question_id' => 100633,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  383 => 
  array (
    'id' => 503808,
    'question_id' => 100633,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  384 => 
  array (
    'id' => 503809,
    'question_id' => 100634,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  385 => 
  array (
    'id' => 503810,
    'question_id' => 100634,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  386 => 
  array (
    'id' => 503811,
    'question_id' => 100634,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  387 => 
  array (
    'id' => 503812,
    'question_id' => 100634,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  388 => 
  array (
    'id' => 503813,
    'question_id' => 100635,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  389 => 
  array (
    'id' => 503814,
    'question_id' => 100635,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  390 => 
  array (
    'id' => 503815,
    'question_id' => 100635,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  391 => 
  array (
    'id' => 503816,
    'question_id' => 100635,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  392 => 
  array (
    'id' => 503817,
    'question_id' => 100636,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  393 => 
  array (
    'id' => 503818,
    'question_id' => 100636,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  394 => 
  array (
    'id' => 503819,
    'question_id' => 100636,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  395 => 
  array (
    'id' => 503820,
    'question_id' => 100636,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  396 => 
  array (
    'id' => 503821,
    'question_id' => 100637,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  397 => 
  array (
    'id' => 503822,
    'question_id' => 100637,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  398 => 
  array (
    'id' => 503823,
    'question_id' => 100637,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  399 => 
  array (
    'id' => 503824,
    'question_id' => 100637,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
);
        foreach ($options as $data) { QuestionOption::updateOrCreate(['id' => $data['id']], $data); }

        $options = array (
  0 => 
  array (
    'id' => 503825,
    'question_id' => 100638,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  1 => 
  array (
    'id' => 503826,
    'question_id' => 100638,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  2 => 
  array (
    'id' => 503827,
    'question_id' => 100638,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  3 => 
  array (
    'id' => 503828,
    'question_id' => 100638,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  4 => 
  array (
    'id' => 503829,
    'question_id' => 100639,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  5 => 
  array (
    'id' => 503830,
    'question_id' => 100639,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  6 => 
  array (
    'id' => 503831,
    'question_id' => 100639,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  7 => 
  array (
    'id' => 503832,
    'question_id' => 100639,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  8 => 
  array (
    'id' => 503833,
    'question_id' => 100640,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  9 => 
  array (
    'id' => 503834,
    'question_id' => 100640,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  10 => 
  array (
    'id' => 503835,
    'question_id' => 100640,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  11 => 
  array (
    'id' => 503836,
    'question_id' => 100640,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  12 => 
  array (
    'id' => 503837,
    'question_id' => 100641,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  13 => 
  array (
    'id' => 503838,
    'question_id' => 100641,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  14 => 
  array (
    'id' => 503839,
    'question_id' => 100641,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  15 => 
  array (
    'id' => 503840,
    'question_id' => 100641,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  16 => 
  array (
    'id' => 503841,
    'question_id' => 100642,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  17 => 
  array (
    'id' => 503842,
    'question_id' => 100642,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  18 => 
  array (
    'id' => 503843,
    'question_id' => 100642,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  19 => 
  array (
    'id' => 503844,
    'question_id' => 100642,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  20 => 
  array (
    'id' => 503845,
    'question_id' => 100643,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  21 => 
  array (
    'id' => 503846,
    'question_id' => 100643,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  22 => 
  array (
    'id' => 503847,
    'question_id' => 100643,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  23 => 
  array (
    'id' => 503848,
    'question_id' => 100643,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  24 => 
  array (
    'id' => 503849,
    'question_id' => 100644,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  25 => 
  array (
    'id' => 503850,
    'question_id' => 100644,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  26 => 
  array (
    'id' => 503851,
    'question_id' => 100644,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  27 => 
  array (
    'id' => 503852,
    'question_id' => 100644,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  28 => 
  array (
    'id' => 503853,
    'question_id' => 100645,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  29 => 
  array (
    'id' => 503854,
    'question_id' => 100645,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  30 => 
  array (
    'id' => 503855,
    'question_id' => 100645,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  31 => 
  array (
    'id' => 503856,
    'question_id' => 100645,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  32 => 
  array (
    'id' => 503857,
    'question_id' => 100646,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  33 => 
  array (
    'id' => 503858,
    'question_id' => 100646,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  34 => 
  array (
    'id' => 503859,
    'question_id' => 100646,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  35 => 
  array (
    'id' => 503860,
    'question_id' => 100646,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  36 => 
  array (
    'id' => 503861,
    'question_id' => 100647,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  37 => 
  array (
    'id' => 503862,
    'question_id' => 100647,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  38 => 
  array (
    'id' => 503863,
    'question_id' => 100647,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  39 => 
  array (
    'id' => 503864,
    'question_id' => 100647,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  40 => 
  array (
    'id' => 503865,
    'question_id' => 100648,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  41 => 
  array (
    'id' => 503866,
    'question_id' => 100648,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  42 => 
  array (
    'id' => 503867,
    'question_id' => 100648,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  43 => 
  array (
    'id' => 503868,
    'question_id' => 100648,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  44 => 
  array (
    'id' => 503869,
    'question_id' => 100649,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  45 => 
  array (
    'id' => 503870,
    'question_id' => 100649,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  46 => 
  array (
    'id' => 503871,
    'question_id' => 100649,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  47 => 
  array (
    'id' => 503872,
    'question_id' => 100649,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  48 => 
  array (
    'id' => 503873,
    'question_id' => 100650,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  49 => 
  array (
    'id' => 503874,
    'question_id' => 100650,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  50 => 
  array (
    'id' => 503875,
    'question_id' => 100650,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  51 => 
  array (
    'id' => 503876,
    'question_id' => 100650,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  52 => 
  array (
    'id' => 503877,
    'question_id' => 100651,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  53 => 
  array (
    'id' => 503878,
    'question_id' => 100651,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  54 => 
  array (
    'id' => 503879,
    'question_id' => 100651,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  55 => 
  array (
    'id' => 503880,
    'question_id' => 100651,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  56 => 
  array (
    'id' => 503881,
    'question_id' => 100652,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  57 => 
  array (
    'id' => 503882,
    'question_id' => 100652,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  58 => 
  array (
    'id' => 503883,
    'question_id' => 100652,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  59 => 
  array (
    'id' => 503884,
    'question_id' => 100652,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  60 => 
  array (
    'id' => 503885,
    'question_id' => 100653,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  61 => 
  array (
    'id' => 503886,
    'question_id' => 100653,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  62 => 
  array (
    'id' => 503887,
    'question_id' => 100653,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  63 => 
  array (
    'id' => 503888,
    'question_id' => 100653,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  64 => 
  array (
    'id' => 503889,
    'question_id' => 100654,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  65 => 
  array (
    'id' => 503890,
    'question_id' => 100654,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  66 => 
  array (
    'id' => 503891,
    'question_id' => 100654,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  67 => 
  array (
    'id' => 503892,
    'question_id' => 100654,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  68 => 
  array (
    'id' => 503893,
    'question_id' => 100655,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  69 => 
  array (
    'id' => 503894,
    'question_id' => 100655,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  70 => 
  array (
    'id' => 503895,
    'question_id' => 100655,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  71 => 
  array (
    'id' => 503896,
    'question_id' => 100655,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  72 => 
  array (
    'id' => 503897,
    'question_id' => 100656,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  73 => 
  array (
    'id' => 503898,
    'question_id' => 100656,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  74 => 
  array (
    'id' => 503899,
    'question_id' => 100656,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  75 => 
  array (
    'id' => 503900,
    'question_id' => 100656,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  76 => 
  array (
    'id' => 503901,
    'question_id' => 100657,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  77 => 
  array (
    'id' => 503902,
    'question_id' => 100657,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  78 => 
  array (
    'id' => 503903,
    'question_id' => 100657,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  79 => 
  array (
    'id' => 503904,
    'question_id' => 100657,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  80 => 
  array (
    'id' => 503905,
    'question_id' => 100658,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  81 => 
  array (
    'id' => 503906,
    'question_id' => 100658,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  82 => 
  array (
    'id' => 503907,
    'question_id' => 100658,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  83 => 
  array (
    'id' => 503908,
    'question_id' => 100658,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  84 => 
  array (
    'id' => 503909,
    'question_id' => 100659,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  85 => 
  array (
    'id' => 503910,
    'question_id' => 100659,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  86 => 
  array (
    'id' => 503911,
    'question_id' => 100659,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  87 => 
  array (
    'id' => 503912,
    'question_id' => 100659,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  88 => 
  array (
    'id' => 503913,
    'question_id' => 100660,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  89 => 
  array (
    'id' => 503914,
    'question_id' => 100660,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  90 => 
  array (
    'id' => 503915,
    'question_id' => 100660,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  91 => 
  array (
    'id' => 503916,
    'question_id' => 100660,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  92 => 
  array (
    'id' => 503917,
    'question_id' => 100661,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  93 => 
  array (
    'id' => 503918,
    'question_id' => 100661,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  94 => 
  array (
    'id' => 503919,
    'question_id' => 100661,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  95 => 
  array (
    'id' => 503920,
    'question_id' => 100661,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  96 => 
  array (
    'id' => 503921,
    'question_id' => 100662,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  97 => 
  array (
    'id' => 503922,
    'question_id' => 100662,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  98 => 
  array (
    'id' => 503923,
    'question_id' => 100662,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  99 => 
  array (
    'id' => 503924,
    'question_id' => 100662,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  100 => 
  array (
    'id' => 503925,
    'question_id' => 100663,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  101 => 
  array (
    'id' => 503926,
    'question_id' => 100663,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  102 => 
  array (
    'id' => 503927,
    'question_id' => 100663,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  103 => 
  array (
    'id' => 503928,
    'question_id' => 100663,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  104 => 
  array (
    'id' => 503929,
    'question_id' => 100664,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  105 => 
  array (
    'id' => 503930,
    'question_id' => 100664,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  106 => 
  array (
    'id' => 503931,
    'question_id' => 100664,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  107 => 
  array (
    'id' => 503932,
    'question_id' => 100664,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  108 => 
  array (
    'id' => 503933,
    'question_id' => 100665,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  109 => 
  array (
    'id' => 503934,
    'question_id' => 100665,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  110 => 
  array (
    'id' => 503935,
    'question_id' => 100665,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  111 => 
  array (
    'id' => 503936,
    'question_id' => 100665,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  112 => 
  array (
    'id' => 503937,
    'question_id' => 100666,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  113 => 
  array (
    'id' => 503938,
    'question_id' => 100666,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  114 => 
  array (
    'id' => 503939,
    'question_id' => 100666,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  115 => 
  array (
    'id' => 503940,
    'question_id' => 100666,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  116 => 
  array (
    'id' => 503941,
    'question_id' => 100667,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  117 => 
  array (
    'id' => 503942,
    'question_id' => 100667,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  118 => 
  array (
    'id' => 503943,
    'question_id' => 100667,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  119 => 
  array (
    'id' => 503944,
    'question_id' => 100667,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  120 => 
  array (
    'id' => 503945,
    'question_id' => 100668,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  121 => 
  array (
    'id' => 503946,
    'question_id' => 100668,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  122 => 
  array (
    'id' => 503947,
    'question_id' => 100668,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  123 => 
  array (
    'id' => 503948,
    'question_id' => 100668,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  124 => 
  array (
    'id' => 503949,
    'question_id' => 100669,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  125 => 
  array (
    'id' => 503950,
    'question_id' => 100669,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  126 => 
  array (
    'id' => 503951,
    'question_id' => 100669,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  127 => 
  array (
    'id' => 503952,
    'question_id' => 100669,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  128 => 
  array (
    'id' => 503953,
    'question_id' => 100670,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  129 => 
  array (
    'id' => 503954,
    'question_id' => 100670,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  130 => 
  array (
    'id' => 503955,
    'question_id' => 100670,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  131 => 
  array (
    'id' => 503956,
    'question_id' => 100670,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  132 => 
  array (
    'id' => 503957,
    'question_id' => 100671,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  133 => 
  array (
    'id' => 503958,
    'question_id' => 100671,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  134 => 
  array (
    'id' => 503959,
    'question_id' => 100671,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  135 => 
  array (
    'id' => 503960,
    'question_id' => 100671,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  136 => 
  array (
    'id' => 503961,
    'question_id' => 100672,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  137 => 
  array (
    'id' => 503962,
    'question_id' => 100672,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  138 => 
  array (
    'id' => 503963,
    'question_id' => 100672,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  139 => 
  array (
    'id' => 503964,
    'question_id' => 100672,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  140 => 
  array (
    'id' => 503965,
    'question_id' => 100673,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  141 => 
  array (
    'id' => 503966,
    'question_id' => 100673,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  142 => 
  array (
    'id' => 503967,
    'question_id' => 100673,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  143 => 
  array (
    'id' => 503968,
    'question_id' => 100673,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  144 => 
  array (
    'id' => 503969,
    'question_id' => 100674,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  145 => 
  array (
    'id' => 503970,
    'question_id' => 100674,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  146 => 
  array (
    'id' => 503971,
    'question_id' => 100674,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  147 => 
  array (
    'id' => 503972,
    'question_id' => 100674,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  148 => 
  array (
    'id' => 503973,
    'question_id' => 100675,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  149 => 
  array (
    'id' => 503974,
    'question_id' => 100675,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  150 => 
  array (
    'id' => 503975,
    'question_id' => 100675,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  151 => 
  array (
    'id' => 503976,
    'question_id' => 100675,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  152 => 
  array (
    'id' => 503977,
    'question_id' => 100676,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  153 => 
  array (
    'id' => 503978,
    'question_id' => 100676,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  154 => 
  array (
    'id' => 503979,
    'question_id' => 100676,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  155 => 
  array (
    'id' => 503980,
    'question_id' => 100676,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  156 => 
  array (
    'id' => 503981,
    'question_id' => 100677,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  157 => 
  array (
    'id' => 503982,
    'question_id' => 100677,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  158 => 
  array (
    'id' => 503983,
    'question_id' => 100677,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  159 => 
  array (
    'id' => 503984,
    'question_id' => 100677,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  160 => 
  array (
    'id' => 503985,
    'question_id' => 100678,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  161 => 
  array (
    'id' => 503986,
    'question_id' => 100678,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  162 => 
  array (
    'id' => 503987,
    'question_id' => 100678,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  163 => 
  array (
    'id' => 503988,
    'question_id' => 100678,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  164 => 
  array (
    'id' => 503989,
    'question_id' => 100679,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  165 => 
  array (
    'id' => 503990,
    'question_id' => 100679,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  166 => 
  array (
    'id' => 503991,
    'question_id' => 100679,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  167 => 
  array (
    'id' => 503992,
    'question_id' => 100679,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  168 => 
  array (
    'id' => 503993,
    'question_id' => 100680,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  169 => 
  array (
    'id' => 503994,
    'question_id' => 100680,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  170 => 
  array (
    'id' => 503995,
    'question_id' => 100680,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  171 => 
  array (
    'id' => 503996,
    'question_id' => 100680,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  172 => 
  array (
    'id' => 503997,
    'question_id' => 100681,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  173 => 
  array (
    'id' => 503998,
    'question_id' => 100681,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  174 => 
  array (
    'id' => 503999,
    'question_id' => 100681,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  175 => 
  array (
    'id' => 504000,
    'question_id' => 100681,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  176 => 
  array (
    'id' => 504001,
    'question_id' => 100682,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  177 => 
  array (
    'id' => 504002,
    'question_id' => 100682,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  178 => 
  array (
    'id' => 504003,
    'question_id' => 100682,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  179 => 
  array (
    'id' => 504004,
    'question_id' => 100682,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  180 => 
  array (
    'id' => 504005,
    'question_id' => 100683,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  181 => 
  array (
    'id' => 504006,
    'question_id' => 100683,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  182 => 
  array (
    'id' => 504007,
    'question_id' => 100683,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  183 => 
  array (
    'id' => 504008,
    'question_id' => 100683,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  184 => 
  array (
    'id' => 504009,
    'question_id' => 100684,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  185 => 
  array (
    'id' => 504010,
    'question_id' => 100684,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  186 => 
  array (
    'id' => 504011,
    'question_id' => 100684,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  187 => 
  array (
    'id' => 504012,
    'question_id' => 100684,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  188 => 
  array (
    'id' => 504013,
    'question_id' => 100685,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  189 => 
  array (
    'id' => 504014,
    'question_id' => 100685,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  190 => 
  array (
    'id' => 504015,
    'question_id' => 100685,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  191 => 
  array (
    'id' => 504016,
    'question_id' => 100685,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  192 => 
  array (
    'id' => 504017,
    'question_id' => 100686,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  193 => 
  array (
    'id' => 504018,
    'question_id' => 100686,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  194 => 
  array (
    'id' => 504019,
    'question_id' => 100686,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  195 => 
  array (
    'id' => 504020,
    'question_id' => 100686,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  196 => 
  array (
    'id' => 504021,
    'question_id' => 100687,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  197 => 
  array (
    'id' => 504022,
    'question_id' => 100687,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  198 => 
  array (
    'id' => 504023,
    'question_id' => 100687,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  199 => 
  array (
    'id' => 504024,
    'question_id' => 100687,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  200 => 
  array (
    'id' => 504025,
    'question_id' => 100688,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  201 => 
  array (
    'id' => 504026,
    'question_id' => 100688,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  202 => 
  array (
    'id' => 504027,
    'question_id' => 100688,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  203 => 
  array (
    'id' => 504028,
    'question_id' => 100688,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  204 => 
  array (
    'id' => 504029,
    'question_id' => 100689,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  205 => 
  array (
    'id' => 504030,
    'question_id' => 100689,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  206 => 
  array (
    'id' => 504031,
    'question_id' => 100689,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  207 => 
  array (
    'id' => 504032,
    'question_id' => 100689,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  208 => 
  array (
    'id' => 504033,
    'question_id' => 100690,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  209 => 
  array (
    'id' => 504034,
    'question_id' => 100690,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  210 => 
  array (
    'id' => 504035,
    'question_id' => 100690,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  211 => 
  array (
    'id' => 504036,
    'question_id' => 100690,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  212 => 
  array (
    'id' => 504037,
    'question_id' => 100691,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  213 => 
  array (
    'id' => 504038,
    'question_id' => 100691,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  214 => 
  array (
    'id' => 504039,
    'question_id' => 100691,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  215 => 
  array (
    'id' => 504040,
    'question_id' => 100691,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  216 => 
  array (
    'id' => 504041,
    'question_id' => 100692,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  217 => 
  array (
    'id' => 504042,
    'question_id' => 100692,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  218 => 
  array (
    'id' => 504043,
    'question_id' => 100692,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  219 => 
  array (
    'id' => 504044,
    'question_id' => 100692,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  220 => 
  array (
    'id' => 504045,
    'question_id' => 100693,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  221 => 
  array (
    'id' => 504046,
    'question_id' => 100693,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  222 => 
  array (
    'id' => 504047,
    'question_id' => 100693,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  223 => 
  array (
    'id' => 504048,
    'question_id' => 100693,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  224 => 
  array (
    'id' => 504049,
    'question_id' => 100694,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  225 => 
  array (
    'id' => 504050,
    'question_id' => 100694,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  226 => 
  array (
    'id' => 504051,
    'question_id' => 100694,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  227 => 
  array (
    'id' => 504052,
    'question_id' => 100694,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  228 => 
  array (
    'id' => 504053,
    'question_id' => 100695,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  229 => 
  array (
    'id' => 504054,
    'question_id' => 100695,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  230 => 
  array (
    'id' => 504055,
    'question_id' => 100695,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  231 => 
  array (
    'id' => 504056,
    'question_id' => 100695,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  232 => 
  array (
    'id' => 504057,
    'question_id' => 100696,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  233 => 
  array (
    'id' => 504058,
    'question_id' => 100696,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  234 => 
  array (
    'id' => 504059,
    'question_id' => 100696,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  235 => 
  array (
    'id' => 504060,
    'question_id' => 100696,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  236 => 
  array (
    'id' => 504061,
    'question_id' => 100697,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  237 => 
  array (
    'id' => 504062,
    'question_id' => 100697,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  238 => 
  array (
    'id' => 504063,
    'question_id' => 100697,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  239 => 
  array (
    'id' => 504064,
    'question_id' => 100697,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  240 => 
  array (
    'id' => 504065,
    'question_id' => 100698,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  241 => 
  array (
    'id' => 504066,
    'question_id' => 100698,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  242 => 
  array (
    'id' => 504067,
    'question_id' => 100698,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  243 => 
  array (
    'id' => 504068,
    'question_id' => 100698,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  244 => 
  array (
    'id' => 504069,
    'question_id' => 100699,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  245 => 
  array (
    'id' => 504070,
    'question_id' => 100699,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  246 => 
  array (
    'id' => 504071,
    'question_id' => 100699,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  247 => 
  array (
    'id' => 504072,
    'question_id' => 100699,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  248 => 
  array (
    'id' => 504073,
    'question_id' => 100700,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  249 => 
  array (
    'id' => 504074,
    'question_id' => 100700,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  250 => 
  array (
    'id' => 504075,
    'question_id' => 100700,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  251 => 
  array (
    'id' => 504076,
    'question_id' => 100700,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  252 => 
  array (
    'id' => 504077,
    'question_id' => 100701,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  253 => 
  array (
    'id' => 504078,
    'question_id' => 100701,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  254 => 
  array (
    'id' => 504079,
    'question_id' => 100701,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  255 => 
  array (
    'id' => 504080,
    'question_id' => 100701,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  256 => 
  array (
    'id' => 504081,
    'question_id' => 100702,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  257 => 
  array (
    'id' => 504082,
    'question_id' => 100702,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  258 => 
  array (
    'id' => 504083,
    'question_id' => 100702,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  259 => 
  array (
    'id' => 504084,
    'question_id' => 100702,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  260 => 
  array (
    'id' => 504085,
    'question_id' => 100703,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  261 => 
  array (
    'id' => 504086,
    'question_id' => 100703,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  262 => 
  array (
    'id' => 504087,
    'question_id' => 100703,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  263 => 
  array (
    'id' => 504088,
    'question_id' => 100703,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  264 => 
  array (
    'id' => 504089,
    'question_id' => 100704,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  265 => 
  array (
    'id' => 504090,
    'question_id' => 100704,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  266 => 
  array (
    'id' => 504091,
    'question_id' => 100704,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  267 => 
  array (
    'id' => 504092,
    'question_id' => 100704,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  268 => 
  array (
    'id' => 504093,
    'question_id' => 100705,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  269 => 
  array (
    'id' => 504094,
    'question_id' => 100705,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  270 => 
  array (
    'id' => 504095,
    'question_id' => 100705,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  271 => 
  array (
    'id' => 504096,
    'question_id' => 100705,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  272 => 
  array (
    'id' => 504097,
    'question_id' => 100706,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  273 => 
  array (
    'id' => 504098,
    'question_id' => 100706,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  274 => 
  array (
    'id' => 504099,
    'question_id' => 100706,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  275 => 
  array (
    'id' => 504100,
    'question_id' => 100706,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  276 => 
  array (
    'id' => 504101,
    'question_id' => 100707,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  277 => 
  array (
    'id' => 504102,
    'question_id' => 100707,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  278 => 
  array (
    'id' => 504103,
    'question_id' => 100707,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  279 => 
  array (
    'id' => 504104,
    'question_id' => 100707,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  280 => 
  array (
    'id' => 504105,
    'question_id' => 100708,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  281 => 
  array (
    'id' => 504106,
    'question_id' => 100708,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  282 => 
  array (
    'id' => 504107,
    'question_id' => 100708,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  283 => 
  array (
    'id' => 504108,
    'question_id' => 100708,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  284 => 
  array (
    'id' => 504109,
    'question_id' => 100709,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  285 => 
  array (
    'id' => 504110,
    'question_id' => 100709,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  286 => 
  array (
    'id' => 504111,
    'question_id' => 100709,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  287 => 
  array (
    'id' => 504112,
    'question_id' => 100709,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  288 => 
  array (
    'id' => 504113,
    'question_id' => 100710,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  289 => 
  array (
    'id' => 504114,
    'question_id' => 100710,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  290 => 
  array (
    'id' => 504115,
    'question_id' => 100710,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  291 => 
  array (
    'id' => 504116,
    'question_id' => 100710,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  292 => 
  array (
    'id' => 504117,
    'question_id' => 100711,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  293 => 
  array (
    'id' => 504118,
    'question_id' => 100711,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  294 => 
  array (
    'id' => 504119,
    'question_id' => 100711,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  295 => 
  array (
    'id' => 504120,
    'question_id' => 100711,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  296 => 
  array (
    'id' => 504121,
    'question_id' => 100712,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  297 => 
  array (
    'id' => 504122,
    'question_id' => 100712,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  298 => 
  array (
    'id' => 504123,
    'question_id' => 100712,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  299 => 
  array (
    'id' => 504124,
    'question_id' => 100712,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  300 => 
  array (
    'id' => 504125,
    'question_id' => 100713,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  301 => 
  array (
    'id' => 504126,
    'question_id' => 100713,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  302 => 
  array (
    'id' => 504127,
    'question_id' => 100713,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  303 => 
  array (
    'id' => 504128,
    'question_id' => 100713,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  304 => 
  array (
    'id' => 504129,
    'question_id' => 100714,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  305 => 
  array (
    'id' => 504130,
    'question_id' => 100714,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  306 => 
  array (
    'id' => 504131,
    'question_id' => 100714,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  307 => 
  array (
    'id' => 504132,
    'question_id' => 100714,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  308 => 
  array (
    'id' => 504133,
    'question_id' => 100715,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  309 => 
  array (
    'id' => 504134,
    'question_id' => 100715,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  310 => 
  array (
    'id' => 504135,
    'question_id' => 100715,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  311 => 
  array (
    'id' => 504136,
    'question_id' => 100715,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  312 => 
  array (
    'id' => 504137,
    'question_id' => 100716,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  313 => 
  array (
    'id' => 504138,
    'question_id' => 100716,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  314 => 
  array (
    'id' => 504139,
    'question_id' => 100716,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  315 => 
  array (
    'id' => 504140,
    'question_id' => 100716,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  316 => 
  array (
    'id' => 504141,
    'question_id' => 100717,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  317 => 
  array (
    'id' => 504142,
    'question_id' => 100717,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  318 => 
  array (
    'id' => 504143,
    'question_id' => 100717,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  319 => 
  array (
    'id' => 504144,
    'question_id' => 100717,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  320 => 
  array (
    'id' => 504145,
    'question_id' => 100718,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  321 => 
  array (
    'id' => 504146,
    'question_id' => 100718,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  322 => 
  array (
    'id' => 504147,
    'question_id' => 100718,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  323 => 
  array (
    'id' => 504148,
    'question_id' => 100718,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  324 => 
  array (
    'id' => 504149,
    'question_id' => 100719,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  325 => 
  array (
    'id' => 504150,
    'question_id' => 100719,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  326 => 
  array (
    'id' => 504151,
    'question_id' => 100719,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  327 => 
  array (
    'id' => 504152,
    'question_id' => 100719,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  328 => 
  array (
    'id' => 504153,
    'question_id' => 100720,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  329 => 
  array (
    'id' => 504154,
    'question_id' => 100720,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  330 => 
  array (
    'id' => 504155,
    'question_id' => 100720,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  331 => 
  array (
    'id' => 504156,
    'question_id' => 100720,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  332 => 
  array (
    'id' => 504157,
    'question_id' => 100721,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  333 => 
  array (
    'id' => 504158,
    'question_id' => 100721,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  334 => 
  array (
    'id' => 504159,
    'question_id' => 100721,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  335 => 
  array (
    'id' => 504160,
    'question_id' => 100721,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  336 => 
  array (
    'id' => 504161,
    'question_id' => 100722,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  337 => 
  array (
    'id' => 504162,
    'question_id' => 100722,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  338 => 
  array (
    'id' => 504163,
    'question_id' => 100722,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  339 => 
  array (
    'id' => 504164,
    'question_id' => 100722,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  340 => 
  array (
    'id' => 504165,
    'question_id' => 100723,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  341 => 
  array (
    'id' => 504166,
    'question_id' => 100723,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  342 => 
  array (
    'id' => 504167,
    'question_id' => 100723,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  343 => 
  array (
    'id' => 504168,
    'question_id' => 100723,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  344 => 
  array (
    'id' => 504169,
    'question_id' => 100724,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  345 => 
  array (
    'id' => 504170,
    'question_id' => 100724,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  346 => 
  array (
    'id' => 504171,
    'question_id' => 100724,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  347 => 
  array (
    'id' => 504172,
    'question_id' => 100724,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  348 => 
  array (
    'id' => 504173,
    'question_id' => 100725,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  349 => 
  array (
    'id' => 504174,
    'question_id' => 100725,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  350 => 
  array (
    'id' => 504175,
    'question_id' => 100725,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  351 => 
  array (
    'id' => 504176,
    'question_id' => 100725,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  352 => 
  array (
    'id' => 504177,
    'question_id' => 100726,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  353 => 
  array (
    'id' => 504178,
    'question_id' => 100726,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  354 => 
  array (
    'id' => 504179,
    'question_id' => 100726,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  355 => 
  array (
    'id' => 504180,
    'question_id' => 100726,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  356 => 
  array (
    'id' => 504181,
    'question_id' => 100727,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  357 => 
  array (
    'id' => 504182,
    'question_id' => 100727,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  358 => 
  array (
    'id' => 504183,
    'question_id' => 100727,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  359 => 
  array (
    'id' => 504184,
    'question_id' => 100727,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  360 => 
  array (
    'id' => 504185,
    'question_id' => 100728,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  361 => 
  array (
    'id' => 504186,
    'question_id' => 100728,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  362 => 
  array (
    'id' => 504187,
    'question_id' => 100728,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  363 => 
  array (
    'id' => 504188,
    'question_id' => 100728,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  364 => 
  array (
    'id' => 504189,
    'question_id' => 100729,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  365 => 
  array (
    'id' => 504190,
    'question_id' => 100729,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  366 => 
  array (
    'id' => 504191,
    'question_id' => 100729,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  367 => 
  array (
    'id' => 504192,
    'question_id' => 100729,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  368 => 
  array (
    'id' => 504193,
    'question_id' => 100730,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  369 => 
  array (
    'id' => 504194,
    'question_id' => 100730,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  370 => 
  array (
    'id' => 504195,
    'question_id' => 100730,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  371 => 
  array (
    'id' => 504196,
    'question_id' => 100730,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  372 => 
  array (
    'id' => 504197,
    'question_id' => 100731,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  373 => 
  array (
    'id' => 504198,
    'question_id' => 100731,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  374 => 
  array (
    'id' => 504199,
    'question_id' => 100731,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  375 => 
  array (
    'id' => 504200,
    'question_id' => 100731,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  376 => 
  array (
    'id' => 504201,
    'question_id' => 100732,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  377 => 
  array (
    'id' => 504202,
    'question_id' => 100732,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  378 => 
  array (
    'id' => 504203,
    'question_id' => 100732,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  379 => 
  array (
    'id' => 504204,
    'question_id' => 100732,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  380 => 
  array (
    'id' => 504205,
    'question_id' => 100733,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  381 => 
  array (
    'id' => 504206,
    'question_id' => 100733,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  382 => 
  array (
    'id' => 504207,
    'question_id' => 100733,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  383 => 
  array (
    'id' => 504208,
    'question_id' => 100733,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  384 => 
  array (
    'id' => 504209,
    'question_id' => 100734,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  385 => 
  array (
    'id' => 504210,
    'question_id' => 100734,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  386 => 
  array (
    'id' => 504211,
    'question_id' => 100734,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  387 => 
  array (
    'id' => 504212,
    'question_id' => 100734,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  388 => 
  array (
    'id' => 504213,
    'question_id' => 100735,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  389 => 
  array (
    'id' => 504214,
    'question_id' => 100735,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  390 => 
  array (
    'id' => 504215,
    'question_id' => 100735,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  391 => 
  array (
    'id' => 504216,
    'question_id' => 100735,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  392 => 
  array (
    'id' => 504217,
    'question_id' => 100736,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  393 => 
  array (
    'id' => 504218,
    'question_id' => 100736,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  394 => 
  array (
    'id' => 504219,
    'question_id' => 100736,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  395 => 
  array (
    'id' => 504220,
    'question_id' => 100736,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  396 => 
  array (
    'id' => 504221,
    'question_id' => 100737,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  397 => 
  array (
    'id' => 504222,
    'question_id' => 100737,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  398 => 
  array (
    'id' => 504223,
    'question_id' => 100737,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  399 => 
  array (
    'id' => 504224,
    'question_id' => 100737,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
);
        foreach ($options as $data) { QuestionOption::updateOrCreate(['id' => $data['id']], $data); }

        $options = array (
  0 => 
  array (
    'id' => 504225,
    'question_id' => 100738,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  1 => 
  array (
    'id' => 504226,
    'question_id' => 100738,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  2 => 
  array (
    'id' => 504227,
    'question_id' => 100738,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  3 => 
  array (
    'id' => 504228,
    'question_id' => 100738,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  4 => 
  array (
    'id' => 504229,
    'question_id' => 100739,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  5 => 
  array (
    'id' => 504230,
    'question_id' => 100739,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  6 => 
  array (
    'id' => 504231,
    'question_id' => 100739,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  7 => 
  array (
    'id' => 504232,
    'question_id' => 100739,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  8 => 
  array (
    'id' => 504233,
    'question_id' => 100740,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  9 => 
  array (
    'id' => 504234,
    'question_id' => 100740,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  10 => 
  array (
    'id' => 504235,
    'question_id' => 100740,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  11 => 
  array (
    'id' => 504236,
    'question_id' => 100740,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  12 => 
  array (
    'id' => 504237,
    'question_id' => 100741,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  13 => 
  array (
    'id' => 504238,
    'question_id' => 100741,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  14 => 
  array (
    'id' => 504239,
    'question_id' => 100741,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  15 => 
  array (
    'id' => 504240,
    'question_id' => 100741,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  16 => 
  array (
    'id' => 504241,
    'question_id' => 100742,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  17 => 
  array (
    'id' => 504242,
    'question_id' => 100742,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  18 => 
  array (
    'id' => 504243,
    'question_id' => 100742,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  19 => 
  array (
    'id' => 504244,
    'question_id' => 100742,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  20 => 
  array (
    'id' => 504245,
    'question_id' => 100743,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  21 => 
  array (
    'id' => 504246,
    'question_id' => 100743,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  22 => 
  array (
    'id' => 504247,
    'question_id' => 100743,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  23 => 
  array (
    'id' => 504248,
    'question_id' => 100743,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  24 => 
  array (
    'id' => 504249,
    'question_id' => 100744,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  25 => 
  array (
    'id' => 504250,
    'question_id' => 100744,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  26 => 
  array (
    'id' => 504251,
    'question_id' => 100744,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  27 => 
  array (
    'id' => 504252,
    'question_id' => 100744,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  28 => 
  array (
    'id' => 504253,
    'question_id' => 100745,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  29 => 
  array (
    'id' => 504254,
    'question_id' => 100745,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  30 => 
  array (
    'id' => 504255,
    'question_id' => 100745,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  31 => 
  array (
    'id' => 504256,
    'question_id' => 100745,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  32 => 
  array (
    'id' => 504257,
    'question_id' => 100746,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  33 => 
  array (
    'id' => 504258,
    'question_id' => 100746,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  34 => 
  array (
    'id' => 504259,
    'question_id' => 100746,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  35 => 
  array (
    'id' => 504260,
    'question_id' => 100746,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  36 => 
  array (
    'id' => 504261,
    'question_id' => 100747,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  37 => 
  array (
    'id' => 504262,
    'question_id' => 100747,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  38 => 
  array (
    'id' => 504263,
    'question_id' => 100747,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  39 => 
  array (
    'id' => 504264,
    'question_id' => 100747,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  40 => 
  array (
    'id' => 504265,
    'question_id' => 100748,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  41 => 
  array (
    'id' => 504266,
    'question_id' => 100748,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  42 => 
  array (
    'id' => 504267,
    'question_id' => 100748,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  43 => 
  array (
    'id' => 504268,
    'question_id' => 100748,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  44 => 
  array (
    'id' => 504269,
    'question_id' => 100749,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  45 => 
  array (
    'id' => 504270,
    'question_id' => 100749,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  46 => 
  array (
    'id' => 504271,
    'question_id' => 100749,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  47 => 
  array (
    'id' => 504272,
    'question_id' => 100749,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  48 => 
  array (
    'id' => 504273,
    'question_id' => 100750,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  49 => 
  array (
    'id' => 504274,
    'question_id' => 100750,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  50 => 
  array (
    'id' => 504275,
    'question_id' => 100750,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  51 => 
  array (
    'id' => 504276,
    'question_id' => 100750,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  52 => 
  array (
    'id' => 504277,
    'question_id' => 100751,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  53 => 
  array (
    'id' => 504278,
    'question_id' => 100751,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  54 => 
  array (
    'id' => 504279,
    'question_id' => 100751,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  55 => 
  array (
    'id' => 504280,
    'question_id' => 100751,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  56 => 
  array (
    'id' => 504281,
    'question_id' => 100752,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  57 => 
  array (
    'id' => 504282,
    'question_id' => 100752,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  58 => 
  array (
    'id' => 504283,
    'question_id' => 100752,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  59 => 
  array (
    'id' => 504284,
    'question_id' => 100752,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  60 => 
  array (
    'id' => 504285,
    'question_id' => 100753,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  61 => 
  array (
    'id' => 504286,
    'question_id' => 100753,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  62 => 
  array (
    'id' => 504287,
    'question_id' => 100753,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  63 => 
  array (
    'id' => 504288,
    'question_id' => 100753,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  64 => 
  array (
    'id' => 504289,
    'question_id' => 100754,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  65 => 
  array (
    'id' => 504290,
    'question_id' => 100754,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  66 => 
  array (
    'id' => 504291,
    'question_id' => 100754,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  67 => 
  array (
    'id' => 504292,
    'question_id' => 100754,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  68 => 
  array (
    'id' => 504293,
    'question_id' => 100755,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  69 => 
  array (
    'id' => 504294,
    'question_id' => 100755,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  70 => 
  array (
    'id' => 504295,
    'question_id' => 100755,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  71 => 
  array (
    'id' => 504296,
    'question_id' => 100755,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  72 => 
  array (
    'id' => 504297,
    'question_id' => 100756,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  73 => 
  array (
    'id' => 504298,
    'question_id' => 100756,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  74 => 
  array (
    'id' => 504299,
    'question_id' => 100756,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  75 => 
  array (
    'id' => 504300,
    'question_id' => 100756,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  76 => 
  array (
    'id' => 504301,
    'question_id' => 100757,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  77 => 
  array (
    'id' => 504302,
    'question_id' => 100757,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  78 => 
  array (
    'id' => 504303,
    'question_id' => 100757,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  79 => 
  array (
    'id' => 504304,
    'question_id' => 100757,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  80 => 
  array (
    'id' => 504305,
    'question_id' => 100758,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  81 => 
  array (
    'id' => 504306,
    'question_id' => 100758,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  82 => 
  array (
    'id' => 504307,
    'question_id' => 100758,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  83 => 
  array (
    'id' => 504308,
    'question_id' => 100758,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  84 => 
  array (
    'id' => 504309,
    'question_id' => 100759,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  85 => 
  array (
    'id' => 504310,
    'question_id' => 100759,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  86 => 
  array (
    'id' => 504311,
    'question_id' => 100759,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  87 => 
  array (
    'id' => 504312,
    'question_id' => 100759,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  88 => 
  array (
    'id' => 504313,
    'question_id' => 100760,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  89 => 
  array (
    'id' => 504314,
    'question_id' => 100760,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  90 => 
  array (
    'id' => 504315,
    'question_id' => 100760,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  91 => 
  array (
    'id' => 504316,
    'question_id' => 100760,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  92 => 
  array (
    'id' => 504317,
    'question_id' => 100761,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  93 => 
  array (
    'id' => 504318,
    'question_id' => 100761,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  94 => 
  array (
    'id' => 504319,
    'question_id' => 100761,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  95 => 
  array (
    'id' => 504320,
    'question_id' => 100761,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  96 => 
  array (
    'id' => 504321,
    'question_id' => 100762,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  97 => 
  array (
    'id' => 504322,
    'question_id' => 100762,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  98 => 
  array (
    'id' => 504323,
    'question_id' => 100762,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  99 => 
  array (
    'id' => 504324,
    'question_id' => 100762,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  100 => 
  array (
    'id' => 504325,
    'question_id' => 100763,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  101 => 
  array (
    'id' => 504326,
    'question_id' => 100763,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  102 => 
  array (
    'id' => 504327,
    'question_id' => 100763,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  103 => 
  array (
    'id' => 504328,
    'question_id' => 100763,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  104 => 
  array (
    'id' => 504329,
    'question_id' => 100764,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  105 => 
  array (
    'id' => 504330,
    'question_id' => 100764,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  106 => 
  array (
    'id' => 504331,
    'question_id' => 100764,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  107 => 
  array (
    'id' => 504332,
    'question_id' => 100764,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  108 => 
  array (
    'id' => 504333,
    'question_id' => 100765,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  109 => 
  array (
    'id' => 504334,
    'question_id' => 100765,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  110 => 
  array (
    'id' => 504335,
    'question_id' => 100765,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  111 => 
  array (
    'id' => 504336,
    'question_id' => 100765,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  112 => 
  array (
    'id' => 504337,
    'question_id' => 100766,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  113 => 
  array (
    'id' => 504338,
    'question_id' => 100766,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  114 => 
  array (
    'id' => 504339,
    'question_id' => 100766,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  115 => 
  array (
    'id' => 504340,
    'question_id' => 100766,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  116 => 
  array (
    'id' => 504341,
    'question_id' => 100767,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  117 => 
  array (
    'id' => 504342,
    'question_id' => 100767,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  118 => 
  array (
    'id' => 504343,
    'question_id' => 100767,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  119 => 
  array (
    'id' => 504344,
    'question_id' => 100767,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  120 => 
  array (
    'id' => 504345,
    'question_id' => 100768,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  121 => 
  array (
    'id' => 504346,
    'question_id' => 100768,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  122 => 
  array (
    'id' => 504347,
    'question_id' => 100768,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  123 => 
  array (
    'id' => 504348,
    'question_id' => 100768,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  124 => 
  array (
    'id' => 504349,
    'question_id' => 100769,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  125 => 
  array (
    'id' => 504350,
    'question_id' => 100769,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  126 => 
  array (
    'id' => 504351,
    'question_id' => 100769,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  127 => 
  array (
    'id' => 504352,
    'question_id' => 100769,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  128 => 
  array (
    'id' => 504353,
    'question_id' => 100770,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  129 => 
  array (
    'id' => 504354,
    'question_id' => 100770,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  130 => 
  array (
    'id' => 504355,
    'question_id' => 100770,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  131 => 
  array (
    'id' => 504356,
    'question_id' => 100770,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  132 => 
  array (
    'id' => 504357,
    'question_id' => 100771,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  133 => 
  array (
    'id' => 504358,
    'question_id' => 100771,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  134 => 
  array (
    'id' => 504359,
    'question_id' => 100771,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  135 => 
  array (
    'id' => 504360,
    'question_id' => 100771,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  136 => 
  array (
    'id' => 504361,
    'question_id' => 100772,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  137 => 
  array (
    'id' => 504362,
    'question_id' => 100772,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  138 => 
  array (
    'id' => 504363,
    'question_id' => 100772,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  139 => 
  array (
    'id' => 504364,
    'question_id' => 100772,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  140 => 
  array (
    'id' => 504365,
    'question_id' => 100773,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  141 => 
  array (
    'id' => 504366,
    'question_id' => 100773,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  142 => 
  array (
    'id' => 504367,
    'question_id' => 100773,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  143 => 
  array (
    'id' => 504368,
    'question_id' => 100773,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  144 => 
  array (
    'id' => 504369,
    'question_id' => 100774,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  145 => 
  array (
    'id' => 504370,
    'question_id' => 100774,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  146 => 
  array (
    'id' => 504371,
    'question_id' => 100774,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  147 => 
  array (
    'id' => 504372,
    'question_id' => 100774,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  148 => 
  array (
    'id' => 504373,
    'question_id' => 100775,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  149 => 
  array (
    'id' => 504374,
    'question_id' => 100775,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  150 => 
  array (
    'id' => 504375,
    'question_id' => 100775,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  151 => 
  array (
    'id' => 504376,
    'question_id' => 100775,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  152 => 
  array (
    'id' => 504377,
    'question_id' => 100776,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  153 => 
  array (
    'id' => 504378,
    'question_id' => 100776,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  154 => 
  array (
    'id' => 504379,
    'question_id' => 100776,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  155 => 
  array (
    'id' => 504380,
    'question_id' => 100776,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  156 => 
  array (
    'id' => 504381,
    'question_id' => 100777,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  157 => 
  array (
    'id' => 504382,
    'question_id' => 100777,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  158 => 
  array (
    'id' => 504383,
    'question_id' => 100777,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  159 => 
  array (
    'id' => 504384,
    'question_id' => 100777,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  160 => 
  array (
    'id' => 504385,
    'question_id' => 100778,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  161 => 
  array (
    'id' => 504386,
    'question_id' => 100778,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  162 => 
  array (
    'id' => 504387,
    'question_id' => 100778,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  163 => 
  array (
    'id' => 504388,
    'question_id' => 100778,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  164 => 
  array (
    'id' => 504389,
    'question_id' => 100779,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  165 => 
  array (
    'id' => 504390,
    'question_id' => 100779,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  166 => 
  array (
    'id' => 504391,
    'question_id' => 100779,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  167 => 
  array (
    'id' => 504392,
    'question_id' => 100779,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  168 => 
  array (
    'id' => 504393,
    'question_id' => 100780,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  169 => 
  array (
    'id' => 504394,
    'question_id' => 100780,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  170 => 
  array (
    'id' => 504395,
    'question_id' => 100780,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  171 => 
  array (
    'id' => 504396,
    'question_id' => 100780,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  172 => 
  array (
    'id' => 504397,
    'question_id' => 100781,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  173 => 
  array (
    'id' => 504398,
    'question_id' => 100781,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  174 => 
  array (
    'id' => 504399,
    'question_id' => 100781,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  175 => 
  array (
    'id' => 504400,
    'question_id' => 100781,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  176 => 
  array (
    'id' => 504401,
    'question_id' => 100782,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  177 => 
  array (
    'id' => 504402,
    'question_id' => 100782,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  178 => 
  array (
    'id' => 504403,
    'question_id' => 100782,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  179 => 
  array (
    'id' => 504404,
    'question_id' => 100782,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  180 => 
  array (
    'id' => 504405,
    'question_id' => 100783,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  181 => 
  array (
    'id' => 504406,
    'question_id' => 100783,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  182 => 
  array (
    'id' => 504407,
    'question_id' => 100783,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  183 => 
  array (
    'id' => 504408,
    'question_id' => 100783,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  184 => 
  array (
    'id' => 504409,
    'question_id' => 100784,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  185 => 
  array (
    'id' => 504410,
    'question_id' => 100784,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  186 => 
  array (
    'id' => 504411,
    'question_id' => 100784,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  187 => 
  array (
    'id' => 504412,
    'question_id' => 100784,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  188 => 
  array (
    'id' => 504413,
    'question_id' => 100785,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  189 => 
  array (
    'id' => 504414,
    'question_id' => 100785,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  190 => 
  array (
    'id' => 504415,
    'question_id' => 100785,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  191 => 
  array (
    'id' => 504416,
    'question_id' => 100785,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  192 => 
  array (
    'id' => 504417,
    'question_id' => 100786,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  193 => 
  array (
    'id' => 504418,
    'question_id' => 100786,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  194 => 
  array (
    'id' => 504419,
    'question_id' => 100786,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  195 => 
  array (
    'id' => 504420,
    'question_id' => 100786,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  196 => 
  array (
    'id' => 504421,
    'question_id' => 100787,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  197 => 
  array (
    'id' => 504422,
    'question_id' => 100787,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  198 => 
  array (
    'id' => 504423,
    'question_id' => 100787,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  199 => 
  array (
    'id' => 504424,
    'question_id' => 100787,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  200 => 
  array (
    'id' => 504425,
    'question_id' => 100788,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  201 => 
  array (
    'id' => 504426,
    'question_id' => 100788,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  202 => 
  array (
    'id' => 504427,
    'question_id' => 100788,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  203 => 
  array (
    'id' => 504428,
    'question_id' => 100788,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  204 => 
  array (
    'id' => 504429,
    'question_id' => 100789,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  205 => 
  array (
    'id' => 504430,
    'question_id' => 100789,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  206 => 
  array (
    'id' => 504431,
    'question_id' => 100789,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  207 => 
  array (
    'id' => 504432,
    'question_id' => 100789,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  208 => 
  array (
    'id' => 504433,
    'question_id' => 100790,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  209 => 
  array (
    'id' => 504434,
    'question_id' => 100790,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  210 => 
  array (
    'id' => 504435,
    'question_id' => 100790,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  211 => 
  array (
    'id' => 504436,
    'question_id' => 100790,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  212 => 
  array (
    'id' => 504437,
    'question_id' => 100791,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  213 => 
  array (
    'id' => 504438,
    'question_id' => 100791,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  214 => 
  array (
    'id' => 504439,
    'question_id' => 100791,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  215 => 
  array (
    'id' => 504440,
    'question_id' => 100791,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  216 => 
  array (
    'id' => 504441,
    'question_id' => 100792,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  217 => 
  array (
    'id' => 504442,
    'question_id' => 100792,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  218 => 
  array (
    'id' => 504443,
    'question_id' => 100792,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  219 => 
  array (
    'id' => 504444,
    'question_id' => 100792,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  220 => 
  array (
    'id' => 504445,
    'question_id' => 100793,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  221 => 
  array (
    'id' => 504446,
    'question_id' => 100793,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  222 => 
  array (
    'id' => 504447,
    'question_id' => 100793,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  223 => 
  array (
    'id' => 504448,
    'question_id' => 100793,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  224 => 
  array (
    'id' => 504449,
    'question_id' => 100794,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  225 => 
  array (
    'id' => 504450,
    'question_id' => 100794,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  226 => 
  array (
    'id' => 504451,
    'question_id' => 100794,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  227 => 
  array (
    'id' => 504452,
    'question_id' => 100794,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  228 => 
  array (
    'id' => 504453,
    'question_id' => 100795,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  229 => 
  array (
    'id' => 504454,
    'question_id' => 100795,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  230 => 
  array (
    'id' => 504455,
    'question_id' => 100795,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  231 => 
  array (
    'id' => 504456,
    'question_id' => 100795,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  232 => 
  array (
    'id' => 504457,
    'question_id' => 100796,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  233 => 
  array (
    'id' => 504458,
    'question_id' => 100796,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  234 => 
  array (
    'id' => 504459,
    'question_id' => 100796,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  235 => 
  array (
    'id' => 504460,
    'question_id' => 100796,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  236 => 
  array (
    'id' => 504461,
    'question_id' => 100797,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  237 => 
  array (
    'id' => 504462,
    'question_id' => 100797,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  238 => 
  array (
    'id' => 504463,
    'question_id' => 100797,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  239 => 
  array (
    'id' => 504464,
    'question_id' => 100797,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  240 => 
  array (
    'id' => 504465,
    'question_id' => 100798,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  241 => 
  array (
    'id' => 504466,
    'question_id' => 100798,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  242 => 
  array (
    'id' => 504467,
    'question_id' => 100798,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  243 => 
  array (
    'id' => 504468,
    'question_id' => 100798,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  244 => 
  array (
    'id' => 504469,
    'question_id' => 100799,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  245 => 
  array (
    'id' => 504470,
    'question_id' => 100799,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  246 => 
  array (
    'id' => 504471,
    'question_id' => 100799,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  247 => 
  array (
    'id' => 504472,
    'question_id' => 100799,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  248 => 
  array (
    'id' => 504473,
    'question_id' => 100800,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  249 => 
  array (
    'id' => 504474,
    'question_id' => 100800,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  250 => 
  array (
    'id' => 504475,
    'question_id' => 100800,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  251 => 
  array (
    'id' => 504476,
    'question_id' => 100800,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  252 => 
  array (
    'id' => 504477,
    'question_id' => 100801,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  253 => 
  array (
    'id' => 504478,
    'question_id' => 100801,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  254 => 
  array (
    'id' => 504479,
    'question_id' => 100801,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  255 => 
  array (
    'id' => 504480,
    'question_id' => 100801,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  256 => 
  array (
    'id' => 504481,
    'question_id' => 100802,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  257 => 
  array (
    'id' => 504482,
    'question_id' => 100802,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  258 => 
  array (
    'id' => 504483,
    'question_id' => 100802,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  259 => 
  array (
    'id' => 504484,
    'question_id' => 100802,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  260 => 
  array (
    'id' => 504485,
    'question_id' => 100803,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  261 => 
  array (
    'id' => 504486,
    'question_id' => 100803,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  262 => 
  array (
    'id' => 504487,
    'question_id' => 100803,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  263 => 
  array (
    'id' => 504488,
    'question_id' => 100803,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  264 => 
  array (
    'id' => 504489,
    'question_id' => 100804,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  265 => 
  array (
    'id' => 504490,
    'question_id' => 100804,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  266 => 
  array (
    'id' => 504491,
    'question_id' => 100804,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  267 => 
  array (
    'id' => 504492,
    'question_id' => 100804,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  268 => 
  array (
    'id' => 504493,
    'question_id' => 100805,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  269 => 
  array (
    'id' => 504494,
    'question_id' => 100805,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  270 => 
  array (
    'id' => 504495,
    'question_id' => 100805,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  271 => 
  array (
    'id' => 504496,
    'question_id' => 100805,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  272 => 
  array (
    'id' => 504497,
    'question_id' => 100806,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  273 => 
  array (
    'id' => 504498,
    'question_id' => 100806,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  274 => 
  array (
    'id' => 504499,
    'question_id' => 100806,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  275 => 
  array (
    'id' => 504500,
    'question_id' => 100806,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  276 => 
  array (
    'id' => 504501,
    'question_id' => 100807,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  277 => 
  array (
    'id' => 504502,
    'question_id' => 100807,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  278 => 
  array (
    'id' => 504503,
    'question_id' => 100807,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  279 => 
  array (
    'id' => 504504,
    'question_id' => 100807,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  280 => 
  array (
    'id' => 504505,
    'question_id' => 100808,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  281 => 
  array (
    'id' => 504506,
    'question_id' => 100808,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  282 => 
  array (
    'id' => 504507,
    'question_id' => 100808,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  283 => 
  array (
    'id' => 504508,
    'question_id' => 100808,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  284 => 
  array (
    'id' => 504509,
    'question_id' => 100809,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  285 => 
  array (
    'id' => 504510,
    'question_id' => 100809,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  286 => 
  array (
    'id' => 504511,
    'question_id' => 100809,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  287 => 
  array (
    'id' => 504512,
    'question_id' => 100809,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  288 => 
  array (
    'id' => 504513,
    'question_id' => 100810,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  289 => 
  array (
    'id' => 504514,
    'question_id' => 100810,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  290 => 
  array (
    'id' => 504515,
    'question_id' => 100810,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  291 => 
  array (
    'id' => 504516,
    'question_id' => 100810,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  292 => 
  array (
    'id' => 504517,
    'question_id' => 100811,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  293 => 
  array (
    'id' => 504518,
    'question_id' => 100811,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  294 => 
  array (
    'id' => 504519,
    'question_id' => 100811,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  295 => 
  array (
    'id' => 504520,
    'question_id' => 100811,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  296 => 
  array (
    'id' => 504521,
    'question_id' => 100812,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  297 => 
  array (
    'id' => 504522,
    'question_id' => 100812,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  298 => 
  array (
    'id' => 504523,
    'question_id' => 100812,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  299 => 
  array (
    'id' => 504524,
    'question_id' => 100812,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  300 => 
  array (
    'id' => 504525,
    'question_id' => 100813,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  301 => 
  array (
    'id' => 504526,
    'question_id' => 100813,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  302 => 
  array (
    'id' => 504527,
    'question_id' => 100813,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  303 => 
  array (
    'id' => 504528,
    'question_id' => 100813,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  304 => 
  array (
    'id' => 504529,
    'question_id' => 100814,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  305 => 
  array (
    'id' => 504530,
    'question_id' => 100814,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  306 => 
  array (
    'id' => 504531,
    'question_id' => 100814,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  307 => 
  array (
    'id' => 504532,
    'question_id' => 100814,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  308 => 
  array (
    'id' => 504533,
    'question_id' => 100815,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  309 => 
  array (
    'id' => 504534,
    'question_id' => 100815,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  310 => 
  array (
    'id' => 504535,
    'question_id' => 100815,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  311 => 
  array (
    'id' => 504536,
    'question_id' => 100815,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  312 => 
  array (
    'id' => 504537,
    'question_id' => 100816,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  313 => 
  array (
    'id' => 504538,
    'question_id' => 100816,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  314 => 
  array (
    'id' => 504539,
    'question_id' => 100816,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  315 => 
  array (
    'id' => 504540,
    'question_id' => 100816,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  316 => 
  array (
    'id' => 504541,
    'question_id' => 100817,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  317 => 
  array (
    'id' => 504542,
    'question_id' => 100817,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  318 => 
  array (
    'id' => 504543,
    'question_id' => 100817,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  319 => 
  array (
    'id' => 504544,
    'question_id' => 100817,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  320 => 
  array (
    'id' => 504545,
    'question_id' => 100818,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  321 => 
  array (
    'id' => 504546,
    'question_id' => 100818,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  322 => 
  array (
    'id' => 504547,
    'question_id' => 100818,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  323 => 
  array (
    'id' => 504548,
    'question_id' => 100818,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  324 => 
  array (
    'id' => 504549,
    'question_id' => 100819,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  325 => 
  array (
    'id' => 504550,
    'question_id' => 100819,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  326 => 
  array (
    'id' => 504551,
    'question_id' => 100819,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  327 => 
  array (
    'id' => 504552,
    'question_id' => 100819,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  328 => 
  array (
    'id' => 504553,
    'question_id' => 100820,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  329 => 
  array (
    'id' => 504554,
    'question_id' => 100820,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  330 => 
  array (
    'id' => 504555,
    'question_id' => 100820,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  331 => 
  array (
    'id' => 504556,
    'question_id' => 100820,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  332 => 
  array (
    'id' => 504557,
    'question_id' => 100821,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  333 => 
  array (
    'id' => 504558,
    'question_id' => 100821,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  334 => 
  array (
    'id' => 504559,
    'question_id' => 100821,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  335 => 
  array (
    'id' => 504560,
    'question_id' => 100821,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  336 => 
  array (
    'id' => 504561,
    'question_id' => 100822,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  337 => 
  array (
    'id' => 504562,
    'question_id' => 100822,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  338 => 
  array (
    'id' => 504563,
    'question_id' => 100822,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  339 => 
  array (
    'id' => 504564,
    'question_id' => 100822,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  340 => 
  array (
    'id' => 504565,
    'question_id' => 100823,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  341 => 
  array (
    'id' => 504566,
    'question_id' => 100823,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  342 => 
  array (
    'id' => 504567,
    'question_id' => 100823,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  343 => 
  array (
    'id' => 504568,
    'question_id' => 100823,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  344 => 
  array (
    'id' => 504569,
    'question_id' => 100824,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  345 => 
  array (
    'id' => 504570,
    'question_id' => 100824,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  346 => 
  array (
    'id' => 504571,
    'question_id' => 100824,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  347 => 
  array (
    'id' => 504572,
    'question_id' => 100824,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  348 => 
  array (
    'id' => 504573,
    'question_id' => 100825,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  349 => 
  array (
    'id' => 504574,
    'question_id' => 100825,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  350 => 
  array (
    'id' => 504575,
    'question_id' => 100825,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  351 => 
  array (
    'id' => 504576,
    'question_id' => 100825,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  352 => 
  array (
    'id' => 504577,
    'question_id' => 100826,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  353 => 
  array (
    'id' => 504578,
    'question_id' => 100826,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  354 => 
  array (
    'id' => 504579,
    'question_id' => 100826,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  355 => 
  array (
    'id' => 504580,
    'question_id' => 100826,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  356 => 
  array (
    'id' => 504581,
    'question_id' => 100827,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  357 => 
  array (
    'id' => 504582,
    'question_id' => 100827,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  358 => 
  array (
    'id' => 504583,
    'question_id' => 100827,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  359 => 
  array (
    'id' => 504584,
    'question_id' => 100827,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  360 => 
  array (
    'id' => 504585,
    'question_id' => 100828,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  361 => 
  array (
    'id' => 504586,
    'question_id' => 100828,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  362 => 
  array (
    'id' => 504587,
    'question_id' => 100828,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  363 => 
  array (
    'id' => 504588,
    'question_id' => 100828,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  364 => 
  array (
    'id' => 504589,
    'question_id' => 100829,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  365 => 
  array (
    'id' => 504590,
    'question_id' => 100829,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  366 => 
  array (
    'id' => 504591,
    'question_id' => 100829,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  367 => 
  array (
    'id' => 504592,
    'question_id' => 100829,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  368 => 
  array (
    'id' => 504593,
    'question_id' => 100830,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  369 => 
  array (
    'id' => 504594,
    'question_id' => 100830,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  370 => 
  array (
    'id' => 504595,
    'question_id' => 100830,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  371 => 
  array (
    'id' => 504596,
    'question_id' => 100830,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  372 => 
  array (
    'id' => 504597,
    'question_id' => 100831,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  373 => 
  array (
    'id' => 504598,
    'question_id' => 100831,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  374 => 
  array (
    'id' => 504599,
    'question_id' => 100831,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  375 => 
  array (
    'id' => 504600,
    'question_id' => 100831,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  376 => 
  array (
    'id' => 504601,
    'question_id' => 100832,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  377 => 
  array (
    'id' => 504602,
    'question_id' => 100832,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  378 => 
  array (
    'id' => 504603,
    'question_id' => 100832,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  379 => 
  array (
    'id' => 504604,
    'question_id' => 100832,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  380 => 
  array (
    'id' => 504605,
    'question_id' => 100833,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  381 => 
  array (
    'id' => 504606,
    'question_id' => 100833,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  382 => 
  array (
    'id' => 504607,
    'question_id' => 100833,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  383 => 
  array (
    'id' => 504608,
    'question_id' => 100833,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  384 => 
  array (
    'id' => 504609,
    'question_id' => 100834,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  385 => 
  array (
    'id' => 504610,
    'question_id' => 100834,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  386 => 
  array (
    'id' => 504611,
    'question_id' => 100834,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  387 => 
  array (
    'id' => 504612,
    'question_id' => 100834,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  388 => 
  array (
    'id' => 504613,
    'question_id' => 100835,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  389 => 
  array (
    'id' => 504614,
    'question_id' => 100835,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  390 => 
  array (
    'id' => 504615,
    'question_id' => 100835,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  391 => 
  array (
    'id' => 504616,
    'question_id' => 100835,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  392 => 
  array (
    'id' => 504617,
    'question_id' => 100836,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  393 => 
  array (
    'id' => 504618,
    'question_id' => 100836,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  394 => 
  array (
    'id' => 504619,
    'question_id' => 100836,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  395 => 
  array (
    'id' => 504620,
    'question_id' => 100836,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  396 => 
  array (
    'id' => 504621,
    'question_id' => 100837,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  397 => 
  array (
    'id' => 504622,
    'question_id' => 100837,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  398 => 
  array (
    'id' => 504623,
    'question_id' => 100837,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  399 => 
  array (
    'id' => 504624,
    'question_id' => 100837,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
);
        foreach ($options as $data) { QuestionOption::updateOrCreate(['id' => $data['id']], $data); }

        $options = array (
  0 => 
  array (
    'id' => 502833,
    'question_id' => 100324,
    'option_text' => 'P',
    'is_correct' => false,
  ),
  1 => 
  array (
    'id' => 502834,
    'question_id' => 100324,
    'option_text' => 'One-S',
    'is_correct' => false,
  ),
  2 => 
  array (
    'id' => 502835,
    'question_id' => 100324,
    'option_text' => 'In',
    'is_correct' => false,
  ),
  3 => 
  array (
    'id' => 504625,
    'question_id' => 100324,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  4 => 
  array (
    'id' => 502836,
    'question_id' => 100325,
    'option_text' => 'Letter of',
    'is_correct' => false,
  ),
  5 => 
  array (
    'id' => 504626,
    'question_id' => 100325,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  6 => 
  array (
    'id' => 504627,
    'question_id' => 100325,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  7 => 
  array (
    'id' => 504628,
    'question_id' => 100325,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  8 => 
  array (
    'id' => 504629,
    'question_id' => 100326,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  9 => 
  array (
    'id' => 504630,
    'question_id' => 100326,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  10 => 
  array (
    'id' => 504631,
    'question_id' => 100326,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  11 => 
  array (
    'id' => 504632,
    'question_id' => 100326,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  12 => 
  array (
    'id' => 502837,
    'question_id' => 100327,
    'option_text' => 'Letter of',
    'is_correct' => false,
  ),
  13 => 
  array (
    'id' => 504633,
    'question_id' => 100327,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  14 => 
  array (
    'id' => 504634,
    'question_id' => 100327,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  15 => 
  array (
    'id' => 504635,
    'question_id' => 100327,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  16 => 
  array (
    'id' => 502838,
    'question_id' => 100328,
    'option_text' => 'Org',
    'is_correct' => false,
  ),
  17 => 
  array (
    'id' => 502839,
    'question_id' => 100328,
    'option_text' => 'P',
    'is_correct' => false,
  ),
  18 => 
  array (
    'id' => 502840,
    'question_id' => 100328,
    'option_text' => 'Se',
    'is_correct' => false,
  ),
  19 => 
  array (
    'id' => 504636,
    'question_id' => 100328,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  20 => 
  array (
    'id' => 502841,
    'question_id' => 100329,
    'option_text' => 'Proje',
    'is_correct' => false,
  ),
  21 => 
  array (
    'id' => 502842,
    'question_id' => 100329,
    'option_text' => 'Jo',
    'is_correct' => false,
  ),
  22 => 
  array (
    'id' => 502843,
    'question_id' => 100329,
    'option_text' => 'Work',
    'is_correct' => false,
  ),
  23 => 
  array (
    'id' => 504637,
    'question_id' => 100329,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  24 => 
  array (
    'id' => 502844,
    'question_id' => 100330,
    'option_text' => 'Gr',
    'is_correct' => false,
  ),
  25 => 
  array (
    'id' => 502845,
    'question_id' => 100330,
    'option_text' => 'Gr',
    'is_correct' => false,
  ),
  26 => 
  array (
    'id' => 502846,
    'question_id' => 100330,
    'option_text' => 'Gr',
    'is_correct' => false,
  ),
  27 => 
  array (
    'id' => 502847,
    'question_id' => 100330,
    'option_text' => 'Gr',
    'is_correct' => false,
  ),
  28 => 
  array (
    'id' => 502848,
    'question_id' => 100331,
    'option_text' => 'Sele',
    'is_correct' => false,
  ),
  29 => 
  array (
    'id' => 502849,
    'question_id' => 100331,
    'option_text' => 'S',
    'is_correct' => false,
  ),
  30 => 
  array (
    'id' => 502850,
    'question_id' => 100331,
    'option_text' => 'Per',
    'is_correct' => false,
  ),
  31 => 
  array (
    'id' => 502851,
    'question_id' => 100331,
    'option_text' => 'Per',
    'is_correct' => false,
  ),
  32 => 
  array (
    'id' => 502852,
    'question_id' => 100332,
    'option_text' => 'Lo',
    'is_correct' => false,
  ),
  33 => 
  array (
    'id' => 502853,
    'question_id' => 100332,
    'option_text' => 'Her',
    'is_correct' => false,
  ),
  34 => 
  array (
    'id' => 502854,
    'question_id' => 100332,
    'option_text' => 'F',
    'is_correct' => false,
  ),
  35 => 
  array (
    'id' => 502855,
    'question_id' => 100332,
    'option_text' => 'Fishermen',
    'is_correct' => false,
  ),
  36 => 
  array (
    'id' => 502856,
    'question_id' => 100333,
    'option_text' => 'Ex Works (EXW)',
    'is_correct' => false,
  ),
  37 => 
  array (
    'id' => 502857,
    'question_id' => 100333,
    'option_text' => 'FO',
    'is_correct' => false,
  ),
  38 => 
  array (
    'id' => 504638,
    'question_id' => 100333,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  39 => 
  array (
    'id' => 504639,
    'question_id' => 100333,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  40 => 
  array (
    'id' => 502858,
    'question_id' => 100334,
    'option_text' => 'Export',
    'is_correct' => false,
  ),
  41 => 
  array (
    'id' => 502859,
    'question_id' => 100334,
    'option_text' => 'Insur',
    'is_correct' => false,
  ),
  42 => 
  array (
    'id' => 502860,
    'question_id' => 100334,
    'option_text' => 'O',
    'is_correct' => false,
  ),
  43 => 
  array (
    'id' => 504640,
    'question_id' => 100334,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  44 => 
  array (
    'id' => 502861,
    'question_id' => 100335,
    'option_text' => 'Shoul',
    'is_correct' => false,
  ),
  45 => 
  array (
    'id' => 502862,
    'question_id' => 100335,
    'option_text' => 'Shoul',
    'is_correct' => false,
  ),
  46 => 
  array (
    'id' => 502863,
    'question_id' => 100335,
    'option_text' => 'Shoul',
    'is_correct' => false,
  ),
  47 => 
  array (
    'id' => 502864,
    'question_id' => 100335,
    'option_text' => 'Shoul',
    'is_correct' => false,
  ),
  48 => 
  array (
    'id' => 502865,
    'question_id' => 100336,
    'option_text' => 'P',
    'is_correct' => false,
  ),
  49 => 
  array (
    'id' => 502866,
    'question_id' => 100336,
    'option_text' => 'Pipeline',
    'is_correct' => false,
  ),
  50 => 
  array (
    'id' => 502867,
    'question_id' => 100336,
    'option_text' => 'Tru',
    'is_correct' => false,
  ),
  51 => 
  array (
    'id' => 504641,
    'question_id' => 100336,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  52 => 
  array (
    'id' => 502868,
    'question_id' => 100337,
    'option_text' => 'L',
    'is_correct' => false,
  ),
  53 => 
  array (
    'id' => 502869,
    'question_id' => 100337,
    'option_text' => 'Future',
    'is_correct' => false,
  ),
  54 => 
  array (
    'id' => 502870,
    'question_id' => 100337,
    'option_text' => 'Fin',
    'is_correct' => false,
  ),
  55 => 
  array (
    'id' => 502871,
    'question_id' => 100337,
    'option_text' => 'Support',
    'is_correct' => false,
  ),
  56 => 
  array (
    'id' => 502872,
    'question_id' => 100338,
    'option_text' => 'Se',
    'is_correct' => false,
  ),
  57 => 
  array (
    'id' => 502873,
    'question_id' => 100338,
    'option_text' => 'P',
    'is_correct' => false,
  ),
  58 => 
  array (
    'id' => 502874,
    'question_id' => 100338,
    'option_text' => 'So',
    'is_correct' => false,
  ),
  59 => 
  array (
    'id' => 504642,
    'question_id' => 100338,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  60 => 
  array (
    'id' => 502875,
    'question_id' => 100339,
    'option_text' => 'High mer',
    'is_correct' => true,
  ),
  61 => 
  array (
    'id' => 502876,
    'question_id' => 100339,
    'option_text' => 'High Level of Inflexi',
    'is_correct' => false,
  ),
  62 => 
  array (
    'id' => 502877,
    'question_id' => 100339,
    'option_text' => 'High level of se',
    'is_correct' => false,
  ),
  63 => 
  array (
    'id' => 502878,
    'question_id' => 100339,
    'option_text' => 'Not very',
    'is_correct' => false,
  ),
  64 => 
  array (
    'id' => 504643,
    'question_id' => 100340,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  65 => 
  array (
    'id' => 504644,
    'question_id' => 100340,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  66 => 
  array (
    'id' => 504645,
    'question_id' => 100340,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  67 => 
  array (
    'id' => 504646,
    'question_id' => 100340,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  68 => 
  array (
    'id' => 504647,
    'question_id' => 100341,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  69 => 
  array (
    'id' => 504648,
    'question_id' => 100341,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  70 => 
  array (
    'id' => 504649,
    'question_id' => 100341,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  71 => 
  array (
    'id' => 504650,
    'question_id' => 100341,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  72 => 
  array (
    'id' => 502879,
    'question_id' => 100342,
    'option_text' => 'Fr',
    'is_correct' => false,
  ),
  73 => 
  array (
    'id' => 502880,
    'question_id' => 100342,
    'option_text' => 'Limite',
    'is_correct' => false,
  ),
  74 => 
  array (
    'id' => 502881,
    'question_id' => 100342,
    'option_text' => 'In',
    'is_correct' => false,
  ),
  75 => 
  array (
    'id' => 502882,
    'question_id' => 100342,
    'option_text' => 'N',
    'is_correct' => true,
  ),
  76 => 
  array (
    'id' => 504651,
    'question_id' => 100343,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  77 => 
  array (
    'id' => 504652,
    'question_id' => 100343,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  78 => 
  array (
    'id' => 504653,
    'question_id' => 100343,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  79 => 
  array (
    'id' => 504654,
    'question_id' => 100343,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  80 => 
  array (
    'id' => 504655,
    'question_id' => 100344,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  81 => 
  array (
    'id' => 504656,
    'question_id' => 100344,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  82 => 
  array (
    'id' => 504657,
    'question_id' => 100344,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  83 => 
  array (
    'id' => 504658,
    'question_id' => 100344,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  84 => 
  array (
    'id' => 504659,
    'question_id' => 100345,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  85 => 
  array (
    'id' => 504660,
    'question_id' => 100345,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  86 => 
  array (
    'id' => 504661,
    'question_id' => 100345,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  87 => 
  array (
    'id' => 504662,
    'question_id' => 100345,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  88 => 
  array (
    'id' => 504663,
    'question_id' => 100346,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  89 => 
  array (
    'id' => 504664,
    'question_id' => 100346,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  90 => 
  array (
    'id' => 504665,
    'question_id' => 100346,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  91 => 
  array (
    'id' => 504666,
    'question_id' => 100346,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  92 => 
  array (
    'id' => 504667,
    'question_id' => 100347,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  93 => 
  array (
    'id' => 504668,
    'question_id' => 100347,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  94 => 
  array (
    'id' => 504669,
    'question_id' => 100347,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  95 => 
  array (
    'id' => 504670,
    'question_id' => 100347,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  96 => 
  array (
    'id' => 504671,
    'question_id' => 100348,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  97 => 
  array (
    'id' => 504672,
    'question_id' => 100348,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  98 => 
  array (
    'id' => 504673,
    'question_id' => 100348,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  99 => 
  array (
    'id' => 504674,
    'question_id' => 100348,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  100 => 
  array (
    'id' => 504675,
    'question_id' => 100349,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  101 => 
  array (
    'id' => 504676,
    'question_id' => 100349,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  102 => 
  array (
    'id' => 504677,
    'question_id' => 100349,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  103 => 
  array (
    'id' => 504678,
    'question_id' => 100349,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  104 => 
  array (
    'id' => 504679,
    'question_id' => 100350,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  105 => 
  array (
    'id' => 504680,
    'question_id' => 100350,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  106 => 
  array (
    'id' => 504681,
    'question_id' => 100350,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  107 => 
  array (
    'id' => 504682,
    'question_id' => 100350,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  108 => 
  array (
    'id' => 504683,
    'question_id' => 100351,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  109 => 
  array (
    'id' => 504684,
    'question_id' => 100351,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  110 => 
  array (
    'id' => 504685,
    'question_id' => 100351,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  111 => 
  array (
    'id' => 504686,
    'question_id' => 100351,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  112 => 
  array (
    'id' => 504687,
    'question_id' => 100352,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  113 => 
  array (
    'id' => 504688,
    'question_id' => 100352,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  114 => 
  array (
    'id' => 504689,
    'question_id' => 100352,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  115 => 
  array (
    'id' => 504690,
    'question_id' => 100352,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  116 => 
  array (
    'id' => 504691,
    'question_id' => 100353,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  117 => 
  array (
    'id' => 504692,
    'question_id' => 100353,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  118 => 
  array (
    'id' => 504693,
    'question_id' => 100353,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  119 => 
  array (
    'id' => 504694,
    'question_id' => 100353,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  120 => 
  array (
    'id' => 504695,
    'question_id' => 100354,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  121 => 
  array (
    'id' => 504696,
    'question_id' => 100354,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  122 => 
  array (
    'id' => 504697,
    'question_id' => 100354,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  123 => 
  array (
    'id' => 504698,
    'question_id' => 100354,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  124 => 
  array (
    'id' => 504699,
    'question_id' => 100355,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  125 => 
  array (
    'id' => 504700,
    'question_id' => 100355,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  126 => 
  array (
    'id' => 504701,
    'question_id' => 100355,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  127 => 
  array (
    'id' => 504702,
    'question_id' => 100355,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  128 => 
  array (
    'id' => 504703,
    'question_id' => 100356,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  129 => 
  array (
    'id' => 504704,
    'question_id' => 100356,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  130 => 
  array (
    'id' => 504705,
    'question_id' => 100356,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  131 => 
  array (
    'id' => 504706,
    'question_id' => 100356,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  132 => 
  array (
    'id' => 504707,
    'question_id' => 100357,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  133 => 
  array (
    'id' => 504708,
    'question_id' => 100357,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  134 => 
  array (
    'id' => 504709,
    'question_id' => 100357,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  135 => 
  array (
    'id' => 504710,
    'question_id' => 100357,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  136 => 
  array (
    'id' => 504711,
    'question_id' => 100358,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  137 => 
  array (
    'id' => 504712,
    'question_id' => 100358,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  138 => 
  array (
    'id' => 504713,
    'question_id' => 100358,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  139 => 
  array (
    'id' => 504714,
    'question_id' => 100358,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  140 => 
  array (
    'id' => 504715,
    'question_id' => 100359,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  141 => 
  array (
    'id' => 504716,
    'question_id' => 100359,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  142 => 
  array (
    'id' => 504717,
    'question_id' => 100359,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  143 => 
  array (
    'id' => 504718,
    'question_id' => 100359,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  144 => 
  array (
    'id' => 504719,
    'question_id' => 100360,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  145 => 
  array (
    'id' => 504720,
    'question_id' => 100360,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  146 => 
  array (
    'id' => 504721,
    'question_id' => 100360,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  147 => 
  array (
    'id' => 504722,
    'question_id' => 100360,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  148 => 
  array (
    'id' => 504723,
    'question_id' => 100361,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  149 => 
  array (
    'id' => 504724,
    'question_id' => 100361,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  150 => 
  array (
    'id' => 504725,
    'question_id' => 100361,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  151 => 
  array (
    'id' => 504726,
    'question_id' => 100361,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  152 => 
  array (
    'id' => 504727,
    'question_id' => 100362,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  153 => 
  array (
    'id' => 504728,
    'question_id' => 100362,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  154 => 
  array (
    'id' => 504729,
    'question_id' => 100362,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  155 => 
  array (
    'id' => 504730,
    'question_id' => 100362,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  156 => 
  array (
    'id' => 504731,
    'question_id' => 100363,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  157 => 
  array (
    'id' => 504732,
    'question_id' => 100363,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  158 => 
  array (
    'id' => 504733,
    'question_id' => 100363,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  159 => 
  array (
    'id' => 504734,
    'question_id' => 100363,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  160 => 
  array (
    'id' => 504735,
    'question_id' => 100364,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  161 => 
  array (
    'id' => 504736,
    'question_id' => 100364,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  162 => 
  array (
    'id' => 504737,
    'question_id' => 100364,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  163 => 
  array (
    'id' => 504738,
    'question_id' => 100364,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  164 => 
  array (
    'id' => 504739,
    'question_id' => 100365,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  165 => 
  array (
    'id' => 504740,
    'question_id' => 100365,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  166 => 
  array (
    'id' => 504741,
    'question_id' => 100365,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  167 => 
  array (
    'id' => 504742,
    'question_id' => 100365,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  168 => 
  array (
    'id' => 504743,
    'question_id' => 100366,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  169 => 
  array (
    'id' => 504744,
    'question_id' => 100366,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  170 => 
  array (
    'id' => 504745,
    'question_id' => 100366,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  171 => 
  array (
    'id' => 504746,
    'question_id' => 100366,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  172 => 
  array (
    'id' => 504747,
    'question_id' => 100367,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  173 => 
  array (
    'id' => 504748,
    'question_id' => 100367,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  174 => 
  array (
    'id' => 504749,
    'question_id' => 100367,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  175 => 
  array (
    'id' => 504750,
    'question_id' => 100367,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  176 => 
  array (
    'id' => 504751,
    'question_id' => 100368,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  177 => 
  array (
    'id' => 504752,
    'question_id' => 100368,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  178 => 
  array (
    'id' => 504753,
    'question_id' => 100368,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  179 => 
  array (
    'id' => 504754,
    'question_id' => 100368,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  180 => 
  array (
    'id' => 504755,
    'question_id' => 100369,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  181 => 
  array (
    'id' => 504756,
    'question_id' => 100369,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  182 => 
  array (
    'id' => 504757,
    'question_id' => 100369,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  183 => 
  array (
    'id' => 504758,
    'question_id' => 100369,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  184 => 
  array (
    'id' => 504759,
    'question_id' => 100370,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  185 => 
  array (
    'id' => 504760,
    'question_id' => 100370,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  186 => 
  array (
    'id' => 504761,
    'question_id' => 100370,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  187 => 
  array (
    'id' => 504762,
    'question_id' => 100370,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  188 => 
  array (
    'id' => 504763,
    'question_id' => 100371,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  189 => 
  array (
    'id' => 504764,
    'question_id' => 100371,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  190 => 
  array (
    'id' => 504765,
    'question_id' => 100371,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  191 => 
  array (
    'id' => 504766,
    'question_id' => 100371,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  192 => 
  array (
    'id' => 504767,
    'question_id' => 100372,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  193 => 
  array (
    'id' => 504768,
    'question_id' => 100372,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  194 => 
  array (
    'id' => 504769,
    'question_id' => 100372,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  195 => 
  array (
    'id' => 504770,
    'question_id' => 100372,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  196 => 
  array (
    'id' => 504771,
    'question_id' => 100373,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  197 => 
  array (
    'id' => 504772,
    'question_id' => 100373,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  198 => 
  array (
    'id' => 504773,
    'question_id' => 100373,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  199 => 
  array (
    'id' => 504774,
    'question_id' => 100373,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  200 => 
  array (
    'id' => 504775,
    'question_id' => 100374,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  201 => 
  array (
    'id' => 504776,
    'question_id' => 100374,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  202 => 
  array (
    'id' => 504777,
    'question_id' => 100374,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  203 => 
  array (
    'id' => 504778,
    'question_id' => 100374,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  204 => 
  array (
    'id' => 504779,
    'question_id' => 100375,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  205 => 
  array (
    'id' => 504780,
    'question_id' => 100375,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  206 => 
  array (
    'id' => 504781,
    'question_id' => 100375,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  207 => 
  array (
    'id' => 504782,
    'question_id' => 100375,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  208 => 
  array (
    'id' => 504783,
    'question_id' => 100376,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  209 => 
  array (
    'id' => 504784,
    'question_id' => 100376,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  210 => 
  array (
    'id' => 504785,
    'question_id' => 100376,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  211 => 
  array (
    'id' => 504786,
    'question_id' => 100376,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  212 => 
  array (
    'id' => 504787,
    'question_id' => 100377,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  213 => 
  array (
    'id' => 504788,
    'question_id' => 100377,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  214 => 
  array (
    'id' => 504789,
    'question_id' => 100377,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  215 => 
  array (
    'id' => 504790,
    'question_id' => 100377,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  216 => 
  array (
    'id' => 504791,
    'question_id' => 100378,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  217 => 
  array (
    'id' => 504792,
    'question_id' => 100378,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  218 => 
  array (
    'id' => 504793,
    'question_id' => 100378,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  219 => 
  array (
    'id' => 504794,
    'question_id' => 100378,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  220 => 
  array (
    'id' => 504795,
    'question_id' => 100379,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  221 => 
  array (
    'id' => 504796,
    'question_id' => 100379,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  222 => 
  array (
    'id' => 504797,
    'question_id' => 100379,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  223 => 
  array (
    'id' => 504798,
    'question_id' => 100379,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  224 => 
  array (
    'id' => 504799,
    'question_id' => 100380,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  225 => 
  array (
    'id' => 504800,
    'question_id' => 100380,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  226 => 
  array (
    'id' => 504801,
    'question_id' => 100380,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  227 => 
  array (
    'id' => 504802,
    'question_id' => 100380,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  228 => 
  array (
    'id' => 504803,
    'question_id' => 100381,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  229 => 
  array (
    'id' => 504804,
    'question_id' => 100381,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  230 => 
  array (
    'id' => 504805,
    'question_id' => 100381,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  231 => 
  array (
    'id' => 504806,
    'question_id' => 100381,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  232 => 
  array (
    'id' => 504807,
    'question_id' => 100382,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  233 => 
  array (
    'id' => 504808,
    'question_id' => 100382,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  234 => 
  array (
    'id' => 504809,
    'question_id' => 100382,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  235 => 
  array (
    'id' => 504810,
    'question_id' => 100382,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  236 => 
  array (
    'id' => 504811,
    'question_id' => 100383,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  237 => 
  array (
    'id' => 504812,
    'question_id' => 100383,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  238 => 
  array (
    'id' => 504813,
    'question_id' => 100383,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  239 => 
  array (
    'id' => 504814,
    'question_id' => 100383,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  240 => 
  array (
    'id' => 504815,
    'question_id' => 100384,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  241 => 
  array (
    'id' => 504816,
    'question_id' => 100384,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  242 => 
  array (
    'id' => 504817,
    'question_id' => 100384,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  243 => 
  array (
    'id' => 504818,
    'question_id' => 100384,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  244 => 
  array (
    'id' => 504819,
    'question_id' => 100385,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  245 => 
  array (
    'id' => 504820,
    'question_id' => 100385,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  246 => 
  array (
    'id' => 504821,
    'question_id' => 100385,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  247 => 
  array (
    'id' => 504822,
    'question_id' => 100385,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  248 => 
  array (
    'id' => 504823,
    'question_id' => 100386,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  249 => 
  array (
    'id' => 504824,
    'question_id' => 100386,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  250 => 
  array (
    'id' => 504825,
    'question_id' => 100386,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  251 => 
  array (
    'id' => 504826,
    'question_id' => 100386,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  252 => 
  array (
    'id' => 504827,
    'question_id' => 100387,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  253 => 
  array (
    'id' => 504828,
    'question_id' => 100387,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  254 => 
  array (
    'id' => 504829,
    'question_id' => 100387,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  255 => 
  array (
    'id' => 504830,
    'question_id' => 100387,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  256 => 
  array (
    'id' => 504831,
    'question_id' => 100388,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  257 => 
  array (
    'id' => 504832,
    'question_id' => 100388,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  258 => 
  array (
    'id' => 504833,
    'question_id' => 100388,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  259 => 
  array (
    'id' => 504834,
    'question_id' => 100388,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  260 => 
  array (
    'id' => 504835,
    'question_id' => 100389,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  261 => 
  array (
    'id' => 504836,
    'question_id' => 100389,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  262 => 
  array (
    'id' => 504837,
    'question_id' => 100389,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  263 => 
  array (
    'id' => 504838,
    'question_id' => 100389,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  264 => 
  array (
    'id' => 504839,
    'question_id' => 100390,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  265 => 
  array (
    'id' => 504840,
    'question_id' => 100390,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  266 => 
  array (
    'id' => 504841,
    'question_id' => 100390,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  267 => 
  array (
    'id' => 504842,
    'question_id' => 100390,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  268 => 
  array (
    'id' => 504843,
    'question_id' => 100391,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  269 => 
  array (
    'id' => 504844,
    'question_id' => 100391,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  270 => 
  array (
    'id' => 504845,
    'question_id' => 100391,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  271 => 
  array (
    'id' => 504846,
    'question_id' => 100391,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  272 => 
  array (
    'id' => 504847,
    'question_id' => 100392,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  273 => 
  array (
    'id' => 504848,
    'question_id' => 100392,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  274 => 
  array (
    'id' => 504849,
    'question_id' => 100392,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  275 => 
  array (
    'id' => 504850,
    'question_id' => 100392,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  276 => 
  array (
    'id' => 504851,
    'question_id' => 100393,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  277 => 
  array (
    'id' => 504852,
    'question_id' => 100393,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  278 => 
  array (
    'id' => 504853,
    'question_id' => 100393,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  279 => 
  array (
    'id' => 504854,
    'question_id' => 100393,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  280 => 
  array (
    'id' => 504855,
    'question_id' => 100394,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  281 => 
  array (
    'id' => 504856,
    'question_id' => 100394,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  282 => 
  array (
    'id' => 504857,
    'question_id' => 100394,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  283 => 
  array (
    'id' => 504858,
    'question_id' => 100394,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  284 => 
  array (
    'id' => 504859,
    'question_id' => 100395,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  285 => 
  array (
    'id' => 504860,
    'question_id' => 100395,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  286 => 
  array (
    'id' => 504861,
    'question_id' => 100395,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  287 => 
  array (
    'id' => 504862,
    'question_id' => 100395,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  288 => 
  array (
    'id' => 504863,
    'question_id' => 100396,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  289 => 
  array (
    'id' => 504864,
    'question_id' => 100396,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  290 => 
  array (
    'id' => 504865,
    'question_id' => 100396,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  291 => 
  array (
    'id' => 504866,
    'question_id' => 100396,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  292 => 
  array (
    'id' => 504867,
    'question_id' => 100397,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  293 => 
  array (
    'id' => 504868,
    'question_id' => 100397,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  294 => 
  array (
    'id' => 504869,
    'question_id' => 100397,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  295 => 
  array (
    'id' => 504870,
    'question_id' => 100397,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  296 => 
  array (
    'id' => 504871,
    'question_id' => 100398,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  297 => 
  array (
    'id' => 504872,
    'question_id' => 100398,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  298 => 
  array (
    'id' => 504873,
    'question_id' => 100398,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  299 => 
  array (
    'id' => 504874,
    'question_id' => 100398,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  300 => 
  array (
    'id' => 504875,
    'question_id' => 100399,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  301 => 
  array (
    'id' => 504876,
    'question_id' => 100399,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  302 => 
  array (
    'id' => 504877,
    'question_id' => 100399,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  303 => 
  array (
    'id' => 504878,
    'question_id' => 100399,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  304 => 
  array (
    'id' => 504879,
    'question_id' => 100400,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  305 => 
  array (
    'id' => 504880,
    'question_id' => 100400,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  306 => 
  array (
    'id' => 504881,
    'question_id' => 100400,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  307 => 
  array (
    'id' => 504882,
    'question_id' => 100400,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  308 => 
  array (
    'id' => 504883,
    'question_id' => 100401,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  309 => 
  array (
    'id' => 504884,
    'question_id' => 100401,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  310 => 
  array (
    'id' => 504885,
    'question_id' => 100401,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  311 => 
  array (
    'id' => 504886,
    'question_id' => 100401,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  312 => 
  array (
    'id' => 504887,
    'question_id' => 100402,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  313 => 
  array (
    'id' => 504888,
    'question_id' => 100402,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  314 => 
  array (
    'id' => 504889,
    'question_id' => 100402,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  315 => 
  array (
    'id' => 504890,
    'question_id' => 100402,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  316 => 
  array (
    'id' => 504891,
    'question_id' => 100403,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  317 => 
  array (
    'id' => 504892,
    'question_id' => 100403,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  318 => 
  array (
    'id' => 504893,
    'question_id' => 100403,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  319 => 
  array (
    'id' => 504894,
    'question_id' => 100403,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  320 => 
  array (
    'id' => 504895,
    'question_id' => 100404,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  321 => 
  array (
    'id' => 504896,
    'question_id' => 100404,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  322 => 
  array (
    'id' => 504897,
    'question_id' => 100404,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  323 => 
  array (
    'id' => 504898,
    'question_id' => 100404,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  324 => 
  array (
    'id' => 504899,
    'question_id' => 100405,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  325 => 
  array (
    'id' => 504900,
    'question_id' => 100405,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  326 => 
  array (
    'id' => 504901,
    'question_id' => 100405,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  327 => 
  array (
    'id' => 504902,
    'question_id' => 100405,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  328 => 
  array (
    'id' => 504903,
    'question_id' => 100406,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  329 => 
  array (
    'id' => 504904,
    'question_id' => 100406,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  330 => 
  array (
    'id' => 504905,
    'question_id' => 100406,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  331 => 
  array (
    'id' => 504906,
    'question_id' => 100406,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  332 => 
  array (
    'id' => 504907,
    'question_id' => 100407,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  333 => 
  array (
    'id' => 504908,
    'question_id' => 100407,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  334 => 
  array (
    'id' => 504909,
    'question_id' => 100407,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  335 => 
  array (
    'id' => 504910,
    'question_id' => 100407,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  336 => 
  array (
    'id' => 504911,
    'question_id' => 100408,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  337 => 
  array (
    'id' => 504912,
    'question_id' => 100408,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  338 => 
  array (
    'id' => 504913,
    'question_id' => 100408,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  339 => 
  array (
    'id' => 504914,
    'question_id' => 100408,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  340 => 
  array (
    'id' => 504915,
    'question_id' => 100409,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  341 => 
  array (
    'id' => 504916,
    'question_id' => 100409,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  342 => 
  array (
    'id' => 504917,
    'question_id' => 100409,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  343 => 
  array (
    'id' => 504918,
    'question_id' => 100409,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  344 => 
  array (
    'id' => 504919,
    'question_id' => 100410,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  345 => 
  array (
    'id' => 504920,
    'question_id' => 100410,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  346 => 
  array (
    'id' => 504921,
    'question_id' => 100410,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  347 => 
  array (
    'id' => 504922,
    'question_id' => 100410,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  348 => 
  array (
    'id' => 504923,
    'question_id' => 100411,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  349 => 
  array (
    'id' => 504924,
    'question_id' => 100411,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  350 => 
  array (
    'id' => 504925,
    'question_id' => 100411,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  351 => 
  array (
    'id' => 504926,
    'question_id' => 100411,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  352 => 
  array (
    'id' => 504927,
    'question_id' => 100412,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  353 => 
  array (
    'id' => 504928,
    'question_id' => 100412,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  354 => 
  array (
    'id' => 504929,
    'question_id' => 100412,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  355 => 
  array (
    'id' => 504930,
    'question_id' => 100412,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  356 => 
  array (
    'id' => 504931,
    'question_id' => 100413,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  357 => 
  array (
    'id' => 504932,
    'question_id' => 100413,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  358 => 
  array (
    'id' => 504933,
    'question_id' => 100413,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  359 => 
  array (
    'id' => 504934,
    'question_id' => 100413,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  360 => 
  array (
    'id' => 504935,
    'question_id' => 100414,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  361 => 
  array (
    'id' => 504936,
    'question_id' => 100414,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  362 => 
  array (
    'id' => 504937,
    'question_id' => 100414,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  363 => 
  array (
    'id' => 504938,
    'question_id' => 100414,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  364 => 
  array (
    'id' => 504939,
    'question_id' => 100415,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  365 => 
  array (
    'id' => 504940,
    'question_id' => 100415,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  366 => 
  array (
    'id' => 504941,
    'question_id' => 100415,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  367 => 
  array (
    'id' => 504942,
    'question_id' => 100415,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  368 => 
  array (
    'id' => 504943,
    'question_id' => 100416,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  369 => 
  array (
    'id' => 504944,
    'question_id' => 100416,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  370 => 
  array (
    'id' => 504945,
    'question_id' => 100416,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  371 => 
  array (
    'id' => 504946,
    'question_id' => 100416,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  372 => 
  array (
    'id' => 504947,
    'question_id' => 100417,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  373 => 
  array (
    'id' => 504948,
    'question_id' => 100417,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  374 => 
  array (
    'id' => 504949,
    'question_id' => 100417,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  375 => 
  array (
    'id' => 504950,
    'question_id' => 100417,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  376 => 
  array (
    'id' => 504951,
    'question_id' => 100418,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  377 => 
  array (
    'id' => 504952,
    'question_id' => 100418,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  378 => 
  array (
    'id' => 504953,
    'question_id' => 100418,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  379 => 
  array (
    'id' => 504954,
    'question_id' => 100418,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  380 => 
  array (
    'id' => 504955,
    'question_id' => 100419,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  381 => 
  array (
    'id' => 504956,
    'question_id' => 100419,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  382 => 
  array (
    'id' => 504957,
    'question_id' => 100419,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  383 => 
  array (
    'id' => 504958,
    'question_id' => 100419,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  384 => 
  array (
    'id' => 504959,
    'question_id' => 100420,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  385 => 
  array (
    'id' => 504960,
    'question_id' => 100420,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  386 => 
  array (
    'id' => 504961,
    'question_id' => 100420,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  387 => 
  array (
    'id' => 504962,
    'question_id' => 100420,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  388 => 
  array (
    'id' => 504963,
    'question_id' => 100421,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  389 => 
  array (
    'id' => 504964,
    'question_id' => 100421,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  390 => 
  array (
    'id' => 504965,
    'question_id' => 100421,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  391 => 
  array (
    'id' => 504966,
    'question_id' => 100421,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  392 => 
  array (
    'id' => 504967,
    'question_id' => 100422,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  393 => 
  array (
    'id' => 504968,
    'question_id' => 100422,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  394 => 
  array (
    'id' => 504969,
    'question_id' => 100422,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  395 => 
  array (
    'id' => 504970,
    'question_id' => 100422,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  396 => 
  array (
    'id' => 504971,
    'question_id' => 100423,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  397 => 
  array (
    'id' => 504972,
    'question_id' => 100423,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  398 => 
  array (
    'id' => 504973,
    'question_id' => 100423,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  399 => 
  array (
    'id' => 504974,
    'question_id' => 100423,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
);
        foreach ($options as $data) { QuestionOption::updateOrCreate(['id' => $data['id']], $data); }

        $options = array (
  0 => 
  array (
    'id' => 500795,
    'question_id' => 100071,
    'option_text' => 'Removes',
    'is_correct' => false,
  ),
  1 => 
  array (
    'id' => 504975,
    'question_id' => 100071,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  2 => 
  array (
    'id' => 504976,
    'question_id' => 100071,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  3 => 
  array (
    'id' => 504977,
    'question_id' => 100071,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  4 => 
  array (
    'id' => 500796,
    'question_id' => 100072,
    'option_text' => 'Strong',
    'is_correct' => false,
  ),
  5 => 
  array (
    'id' => 504978,
    'question_id' => 100072,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  6 => 
  array (
    'id' => 504979,
    'question_id' => 100072,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  7 => 
  array (
    'id' => 504980,
    'question_id' => 100072,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  8 => 
  array (
    'id' => 500797,
    'question_id' => 100073,
    'option_text' => 'Store',
    'is_correct' => false,
  ),
  9 => 
  array (
    'id' => 504981,
    'question_id' => 100073,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  10 => 
  array (
    'id' => 504982,
    'question_id' => 100073,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  11 => 
  array (
    'id' => 504983,
    'question_id' => 100073,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  12 => 
  array (
    'id' => 500798,
    'question_id' => 100074,
    'option_text' => 'Line',
    'is_correct' => false,
  ),
  13 => 
  array (
    'id' => 504984,
    'question_id' => 100074,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  14 => 
  array (
    'id' => 504985,
    'question_id' => 100074,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  15 => 
  array (
    'id' => 504986,
    'question_id' => 100074,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  16 => 
  array (
    'id' => 500799,
    'question_id' => 100075,
    'option_text' => 'Growing ph',
    'is_correct' => false,
  ),
  17 => 
  array (
    'id' => 504987,
    'question_id' => 100075,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  18 => 
  array (
    'id' => 504988,
    'question_id' => 100075,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  19 => 
  array (
    'id' => 504989,
    'question_id' => 100075,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  20 => 
  array (
    'id' => 500800,
    'question_id' => 100076,
    'option_text' => 'Multi',
    'is_correct' => false,
  ),
  21 => 
  array (
    'id' => 504990,
    'question_id' => 100076,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  22 => 
  array (
    'id' => 504991,
    'question_id' => 100076,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  23 => 
  array (
    'id' => 504992,
    'question_id' => 100076,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  24 => 
  array (
    'id' => 500801,
    'question_id' => 100077,
    'option_text' => 'The output of',
    'is_correct' => false,
  ),
  25 => 
  array (
    'id' => 504993,
    'question_id' => 100077,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  26 => 
  array (
    'id' => 504994,
    'question_id' => 100077,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  27 => 
  array (
    'id' => 504995,
    'question_id' => 100077,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  28 => 
  array (
    'id' => 500802,
    'question_id' => 100078,
    'option_text' => 'It ignores p',
    'is_correct' => false,
  ),
  29 => 
  array (
    'id' => 504996,
    'question_id' => 100078,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  30 => 
  array (
    'id' => 504997,
    'question_id' => 100078,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  31 => 
  array (
    'id' => 504998,
    'question_id' => 100078,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  32 => 
  array (
    'id' => 500803,
    'question_id' => 100079,
    'option_text' => 'This pointer p',
    'is_correct' => false,
  ),
  33 => 
  array (
    'id' => 504999,
    'question_id' => 100079,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  34 => 
  array (
    'id' => 505000,
    'question_id' => 100079,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  35 => 
  array (
    'id' => 505001,
    'question_id' => 100079,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  36 => 
  array (
    'id' => 500804,
    'question_id' => 100080,
    'option_text' => 'Engine is the p',
    'is_correct' => false,
  ),
  37 => 
  array (
    'id' => 505002,
    'question_id' => 100080,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  38 => 
  array (
    'id' => 505003,
    'question_id' => 100080,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  39 => 
  array (
    'id' => 505004,
    'question_id' => 100080,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  40 => 
  array (
    'id' => 505005,
    'question_id' => 100081,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  41 => 
  array (
    'id' => 505006,
    'question_id' => 100081,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  42 => 
  array (
    'id' => 505007,
    'question_id' => 100081,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  43 => 
  array (
    'id' => 505008,
    'question_id' => 100081,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  44 => 
  array (
    'id' => 500805,
    'question_id' => 100082,
    'option_text' => 'Strong entity set',
    'is_correct' => false,
  ),
  45 => 
  array (
    'id' => 500806,
    'question_id' => 100082,
    'option_text' => 'Owner set',
    'is_correct' => false,
  ),
  46 => 
  array (
    'id' => 505009,
    'question_id' => 100082,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  47 => 
  array (
    'id' => 505010,
    'question_id' => 100082,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  48 => 
  array (
    'id' => 500807,
    'question_id' => 100083,
    'option_text' => 'Inst',
    'is_correct' => false,
  ),
  49 => 
  array (
    'id' => 505011,
    'question_id' => 100083,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  50 => 
  array (
    'id' => 505012,
    'question_id' => 100083,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  51 => 
  array (
    'id' => 505013,
    'question_id' => 100083,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  52 => 
  array (
    'id' => 505014,
    'question_id' => 100084,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  53 => 
  array (
    'id' => 505015,
    'question_id' => 100084,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  54 => 
  array (
    'id' => 505016,
    'question_id' => 100084,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  55 => 
  array (
    'id' => 505017,
    'question_id' => 100084,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  56 => 
  array (
    'id' => 500808,
    'question_id' => 100085,
    'option_text' => 'Linke',
    'is_correct' => false,
  ),
  57 => 
  array (
    'id' => 505018,
    'question_id' => 100085,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  58 => 
  array (
    'id' => 505019,
    'question_id' => 100085,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  59 => 
  array (
    'id' => 505020,
    'question_id' => 100085,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  60 => 
  array (
    'id' => 500809,
    'question_id' => 100086,
    'option_text' => 'To interle',
    'is_correct' => false,
  ),
  61 => 
  array (
    'id' => 505021,
    'question_id' => 100086,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  62 => 
  array (
    'id' => 505022,
    'question_id' => 100086,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  63 => 
  array (
    'id' => 505023,
    'question_id' => 100086,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  64 => 
  array (
    'id' => 505024,
    'question_id' => 100087,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  65 => 
  array (
    'id' => 505025,
    'question_id' => 100087,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  66 => 
  array (
    'id' => 505026,
    'question_id' => 100087,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  67 => 
  array (
    'id' => 505027,
    'question_id' => 100087,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  68 => 
  array (
    'id' => 505028,
    'question_id' => 100088,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  69 => 
  array (
    'id' => 505029,
    'question_id' => 100088,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  70 => 
  array (
    'id' => 505030,
    'question_id' => 100088,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  71 => 
  array (
    'id' => 505031,
    'question_id' => 100088,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  72 => 
  array (
    'id' => 505032,
    'question_id' => 100089,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  73 => 
  array (
    'id' => 505033,
    'question_id' => 100089,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  74 => 
  array (
    'id' => 505034,
    'question_id' => 100089,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  75 => 
  array (
    'id' => 505035,
    'question_id' => 100089,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  76 => 
  array (
    'id' => 505036,
    'question_id' => 100090,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  77 => 
  array (
    'id' => 505037,
    'question_id' => 100090,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  78 => 
  array (
    'id' => 505038,
    'question_id' => 100090,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  79 => 
  array (
    'id' => 505039,
    'question_id' => 100090,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  80 => 
  array (
    'id' => 500810,
    'question_id' => 100091,
    'option_text' => 'Exten',
    'is_correct' => false,
  ),
  81 => 
  array (
    'id' => 500811,
    'question_id' => 100091,
    'option_text' => 'Implements',
    'is_correct' => false,
  ),
  82 => 
  array (
    'id' => 505040,
    'question_id' => 100091,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  83 => 
  array (
    'id' => 505041,
    'question_id' => 100091,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  84 => 
  array (
    'id' => 505042,
    'question_id' => 100092,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  85 => 
  array (
    'id' => 505043,
    'question_id' => 100092,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  86 => 
  array (
    'id' => 505044,
    'question_id' => 100092,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  87 => 
  array (
    'id' => 505045,
    'question_id' => 100092,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  88 => 
  array (
    'id' => 500812,
    'question_id' => 100093,
    'option_text' => 'Re',
    'is_correct' => false,
  ),
  89 => 
  array (
    'id' => 505046,
    'question_id' => 100093,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  90 => 
  array (
    'id' => 505047,
    'question_id' => 100093,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  91 => 
  array (
    'id' => 505048,
    'question_id' => 100093,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  92 => 
  array (
    'id' => 500813,
    'question_id' => 100094,
    'option_text' => 'Gr',
    'is_correct' => false,
  ),
  93 => 
  array (
    'id' => 505049,
    'question_id' => 100094,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  94 => 
  array (
    'id' => 505050,
    'question_id' => 100094,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  95 => 
  array (
    'id' => 505051,
    'question_id' => 100094,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  96 => 
  array (
    'id' => 500814,
    'question_id' => 100095,
    'option_text' => 'Fet',
    'is_correct' => false,
  ),
  97 => 
  array (
    'id' => 505052,
    'question_id' => 100095,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  98 => 
  array (
    'id' => 505053,
    'question_id' => 100095,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  99 => 
  array (
    'id' => 505054,
    'question_id' => 100095,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  100 => 
  array (
    'id' => 500815,
    'question_id' => 100096,
    'option_text' => 'Gree',
    'is_correct' => false,
  ),
  101 => 
  array (
    'id' => 505055,
    'question_id' => 100096,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  102 => 
  array (
    'id' => 505056,
    'question_id' => 100096,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  103 => 
  array (
    'id' => 505057,
    'question_id' => 100096,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  104 => 
  array (
    'id' => 500816,
    'question_id' => 100097,
    'option_text' => 'Pre',
    'is_correct' => false,
  ),
  105 => 
  array (
    'id' => 505058,
    'question_id' => 100097,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  106 => 
  array (
    'id' => 505059,
    'question_id' => 100097,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  107 => 
  array (
    'id' => 505060,
    'question_id' => 100097,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  108 => 
  array (
    'id' => 505061,
    'question_id' => 100098,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  109 => 
  array (
    'id' => 505062,
    'question_id' => 100098,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  110 => 
  array (
    'id' => 505063,
    'question_id' => 100098,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  111 => 
  array (
    'id' => 505064,
    'question_id' => 100098,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  112 => 
  array (
    'id' => 500817,
    'question_id' => 100099,
    'option_text' => 'System inter',
    'is_correct' => false,
  ),
  113 => 
  array (
    'id' => 505065,
    'question_id' => 100099,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  114 => 
  array (
    'id' => 505066,
    'question_id' => 100099,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  115 => 
  array (
    'id' => 505067,
    'question_id' => 100099,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  116 => 
  array (
    'id' => 500818,
    'question_id' => 100100,
    'option_text' => 'Integrity',
    'is_correct' => false,
  ),
  117 => 
  array (
    'id' => 505068,
    'question_id' => 100100,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  118 => 
  array (
    'id' => 505069,
    'question_id' => 100100,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  119 => 
  array (
    'id' => 505070,
    'question_id' => 100100,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  120 => 
  array (
    'id' => 500819,
    'question_id' => 100101,
    'option_text' => 'Log s',
    'is_correct' => false,
  ),
  121 => 
  array (
    'id' => 505071,
    'question_id' => 100101,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  122 => 
  array (
    'id' => 505072,
    'question_id' => 100101,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  123 => 
  array (
    'id' => 505073,
    'question_id' => 100101,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  124 => 
  array (
    'id' => 505074,
    'question_id' => 100102,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  125 => 
  array (
    'id' => 505075,
    'question_id' => 100102,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  126 => 
  array (
    'id' => 505076,
    'question_id' => 100102,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  127 => 
  array (
    'id' => 505077,
    'question_id' => 100102,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  128 => 
  array (
    'id' => 500820,
    'question_id' => 100103,
    'option_text' => 'Every regul',
    'is_correct' => false,
  ),
  129 => 
  array (
    'id' => 505078,
    'question_id' => 100103,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  130 => 
  array (
    'id' => 505079,
    'question_id' => 100103,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  131 => 
  array (
    'id' => 505080,
    'question_id' => 100103,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  132 => 
  array (
    'id' => 505081,
    'question_id' => 100104,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  133 => 
  array (
    'id' => 505082,
    'question_id' => 100104,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  134 => 
  array (
    'id' => 505083,
    'question_id' => 100104,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  135 => 
  array (
    'id' => 505084,
    'question_id' => 100104,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  136 => 
  array (
    'id' => 500821,
    'question_id' => 100105,
    'option_text' => '$_GET[]',
    'is_correct' => false,
  ),
  137 => 
  array (
    'id' => 505085,
    'question_id' => 100105,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  138 => 
  array (
    'id' => 505086,
    'question_id' => 100105,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  139 => 
  array (
    'id' => 505087,
    'question_id' => 100105,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  140 => 
  array (
    'id' => 500822,
    'question_id' => 100106,
    'option_text' => 'In',
    'is_correct' => false,
  ),
  141 => 
  array (
    'id' => 505088,
    'question_id' => 100106,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  142 => 
  array (
    'id' => 505089,
    'question_id' => 100106,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  143 => 
  array (
    'id' => 505090,
    'question_id' => 100106,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  144 => 
  array (
    'id' => 505091,
    'question_id' => 100107,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  145 => 
  array (
    'id' => 505092,
    'question_id' => 100107,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  146 => 
  array (
    'id' => 505093,
    'question_id' => 100107,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  147 => 
  array (
    'id' => 505094,
    'question_id' => 100107,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  148 => 
  array (
    'id' => 505095,
    'question_id' => 100108,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  149 => 
  array (
    'id' => 505096,
    'question_id' => 100108,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  150 => 
  array (
    'id' => 505097,
    'question_id' => 100108,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  151 => 
  array (
    'id' => 505098,
    'question_id' => 100108,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  152 => 
  array (
    'id' => 500823,
    'question_id' => 100109,
    'option_text' => 'Ev',
    'is_correct' => false,
  ),
  153 => 
  array (
    'id' => 505099,
    'question_id' => 100109,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  154 => 
  array (
    'id' => 505100,
    'question_id' => 100109,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  155 => 
  array (
    'id' => 505101,
    'question_id' => 100109,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  156 => 
  array (
    'id' => 500824,
    'question_id' => 100110,
    'option_text' => 'R',
    'is_correct' => false,
  ),
  157 => 
  array (
    'id' => 505102,
    'question_id' => 100110,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  158 => 
  array (
    'id' => 505103,
    'question_id' => 100110,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  159 => 
  array (
    'id' => 505104,
    'question_id' => 100110,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  160 => 
  array (
    'id' => 500825,
    'question_id' => 100111,
    'option_text' => 'Re',
    'is_correct' => false,
  ),
  161 => 
  array (
    'id' => 505105,
    'question_id' => 100111,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  162 => 
  array (
    'id' => 505106,
    'question_id' => 100111,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  163 => 
  array (
    'id' => 505107,
    'question_id' => 100111,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  164 => 
  array (
    'id' => 505108,
    'question_id' => 100112,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  165 => 
  array (
    'id' => 505109,
    'question_id' => 100112,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  166 => 
  array (
    'id' => 505110,
    'question_id' => 100112,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  167 => 
  array (
    'id' => 505111,
    'question_id' => 100112,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  168 => 
  array (
    'id' => 500826,
    'question_id' => 100113,
    'option_text' => 'To',
    'is_correct' => false,
  ),
  169 => 
  array (
    'id' => 505112,
    'question_id' => 100113,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  170 => 
  array (
    'id' => 505113,
    'question_id' => 100113,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  171 => 
  array (
    'id' => 505114,
    'question_id' => 100113,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  172 => 
  array (
    'id' => 500827,
    'question_id' => 100114,
    'option_text' => '6n+2',
    'is_correct' => false,
  ),
  173 => 
  array (
    'id' => 505115,
    'question_id' => 100114,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  174 => 
  array (
    'id' => 505116,
    'question_id' => 100114,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  175 => 
  array (
    'id' => 505117,
    'question_id' => 100114,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  176 => 
  array (
    'id' => 500828,
    'question_id' => 100115,
    'option_text' => 'En',
    'is_correct' => false,
  ),
  177 => 
  array (
    'id' => 505118,
    'question_id' => 100115,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  178 => 
  array (
    'id' => 505119,
    'question_id' => 100115,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  179 => 
  array (
    'id' => 505120,
    'question_id' => 100115,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  180 => 
  array (
    'id' => 500829,
    'question_id' => 100116,
    'option_text' => 'LIFO',
    'is_correct' => false,
  ),
  181 => 
  array (
    'id' => 500830,
    'question_id' => 100116,
    'option_text' => 'FIFO',
    'is_correct' => false,
  ),
  182 => 
  array (
    'id' => 500831,
    'question_id' => 100116,
    'option_text' => 'F',
    'is_correct' => false,
  ),
  183 => 
  array (
    'id' => 505121,
    'question_id' => 100116,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  184 => 
  array (
    'id' => 500832,
    'question_id' => 100117,
    'option_text' => 'It is very',
    'is_correct' => false,
  ),
  185 => 
  array (
    'id' => 505122,
    'question_id' => 100117,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  186 => 
  array (
    'id' => 505123,
    'question_id' => 100117,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  187 => 
  array (
    'id' => 505124,
    'question_id' => 100117,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  188 => 
  array (
    'id' => 505125,
    'question_id' => 100118,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  189 => 
  array (
    'id' => 505126,
    'question_id' => 100118,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  190 => 
  array (
    'id' => 505127,
    'question_id' => 100118,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  191 => 
  array (
    'id' => 505128,
    'question_id' => 100118,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  192 => 
  array (
    'id' => 500833,
    'question_id' => 100119,
    'option_text' => 'If the gr',
    'is_correct' => false,
  ),
  193 => 
  array (
    'id' => 505129,
    'question_id' => 100119,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  194 => 
  array (
    'id' => 505130,
    'question_id' => 100119,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  195 => 
  array (
    'id' => 505131,
    'question_id' => 100119,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  196 => 
  array (
    'id' => 500834,
    'question_id' => 100120,
    'option_text' => 'Plug-',
    'is_correct' => false,
  ),
  197 => 
  array (
    'id' => 505132,
    'question_id' => 100120,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  198 => 
  array (
    'id' => 505133,
    'question_id' => 100120,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  199 => 
  array (
    'id' => 505134,
    'question_id' => 100120,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  200 => 
  array (
    'id' => 500835,
    'question_id' => 100121,
    'option_text' => 'Pl',
    'is_correct' => false,
  ),
  201 => 
  array (
    'id' => 505135,
    'question_id' => 100121,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  202 => 
  array (
    'id' => 505136,
    'question_id' => 100121,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  203 => 
  array (
    'id' => 505137,
    'question_id' => 100121,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  204 => 
  array (
    'id' => 500836,
    'question_id' => 100122,
    'option_text' => 'R',
    'is_correct' => false,
  ),
  205 => 
  array (
    'id' => 500837,
    'question_id' => 100122,
    'option_text' => 'R',
    'is_correct' => false,
  ),
  206 => 
  array (
    'id' => 505138,
    'question_id' => 100122,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  207 => 
  array (
    'id' => 505139,
    'question_id' => 100122,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  208 => 
  array (
    'id' => 500838,
    'question_id' => 100123,
    'option_text' => 'High level',
    'is_correct' => false,
  ),
  209 => 
  array (
    'id' => 505140,
    'question_id' => 100123,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  210 => 
  array (
    'id' => 505141,
    'question_id' => 100123,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  211 => 
  array (
    'id' => 505142,
    'question_id' => 100123,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  212 => 
  array (
    'id' => 505143,
    'question_id' => 100124,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  213 => 
  array (
    'id' => 505144,
    'question_id' => 100124,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  214 => 
  array (
    'id' => 505145,
    'question_id' => 100124,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  215 => 
  array (
    'id' => 505146,
    'question_id' => 100124,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  216 => 
  array (
    'id' => 500839,
    'question_id' => 100125,
    'option_text' => 'M',
    'is_correct' => false,
  ),
  217 => 
  array (
    'id' => 505147,
    'question_id' => 100125,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  218 => 
  array (
    'id' => 505148,
    'question_id' => 100125,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  219 => 
  array (
    'id' => 505149,
    'question_id' => 100125,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  220 => 
  array (
    'id' => 500840,
    'question_id' => 100126,
    'option_text' => 'M',
    'is_correct' => false,
  ),
  221 => 
  array (
    'id' => 505150,
    'question_id' => 100126,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  222 => 
  array (
    'id' => 505151,
    'question_id' => 100126,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  223 => 
  array (
    'id' => 505152,
    'question_id' => 100126,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  224 => 
  array (
    'id' => 500841,
    'question_id' => 100127,
    'option_text' => 'No Preemption',
    'is_correct' => false,
  ),
  225 => 
  array (
    'id' => 505153,
    'question_id' => 100127,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  226 => 
  array (
    'id' => 505154,
    'question_id' => 100127,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  227 => 
  array (
    'id' => 505155,
    'question_id' => 100127,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  228 => 
  array (
    'id' => 505156,
    'question_id' => 100128,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  229 => 
  array (
    'id' => 505157,
    'question_id' => 100128,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  230 => 
  array (
    'id' => 505158,
    'question_id' => 100128,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  231 => 
  array (
    'id' => 505159,
    'question_id' => 100128,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  232 => 
  array (
    'id' => 500842,
    'question_id' => 100129,
    'option_text' => 'We',
    'is_correct' => false,
  ),
  233 => 
  array (
    'id' => 505160,
    'question_id' => 100129,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  234 => 
  array (
    'id' => 505161,
    'question_id' => 100129,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  235 => 
  array (
    'id' => 505162,
    'question_id' => 100129,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  236 => 
  array (
    'id' => 505163,
    'question_id' => 100130,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  237 => 
  array (
    'id' => 505164,
    'question_id' => 100130,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  238 => 
  array (
    'id' => 505165,
    'question_id' => 100130,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  239 => 
  array (
    'id' => 505166,
    'question_id' => 100130,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  240 => 
  array (
    'id' => 500843,
    'question_id' => 100131,
    'option_text' => 'The system respon',
    'is_correct' => false,
  ),
  241 => 
  array (
    'id' => 505167,
    'question_id' => 100131,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  242 => 
  array (
    'id' => 505168,
    'question_id' => 100131,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  243 => 
  array (
    'id' => 505169,
    'question_id' => 100131,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  244 => 
  array (
    'id' => 500844,
    'question_id' => 100132,
    'option_text' => 'Inv',
    'is_correct' => false,
  ),
  245 => 
  array (
    'id' => 505170,
    'question_id' => 100132,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  246 => 
  array (
    'id' => 505171,
    'question_id' => 100132,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  247 => 
  array (
    'id' => 505172,
    'question_id' => 100132,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  248 => 
  array (
    'id' => 500845,
    'question_id' => 100133,
    'option_text' => 'Network l',
    'is_correct' => false,
  ),
  249 => 
  array (
    'id' => 505173,
    'question_id' => 100133,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  250 => 
  array (
    'id' => 505174,
    'question_id' => 100133,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  251 => 
  array (
    'id' => 505175,
    'question_id' => 100133,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  252 => 
  array (
    'id' => 500846,
    'question_id' => 100134,
    'option_text' => 'Queues',
    'is_correct' => false,
  ),
  253 => 
  array (
    'id' => 500847,
    'question_id' => 100134,
    'option_text' => 'St',
    'is_correct' => false,
  ),
  254 => 
  array (
    'id' => 500848,
    'question_id' => 100134,
    'option_text' => 'Trees',
    'is_correct' => false,
  ),
  255 => 
  array (
    'id' => 505176,
    'question_id' => 100134,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  256 => 
  array (
    'id' => 500849,
    'question_id' => 100135,
    'option_text' => 'Metho',
    'is_correct' => false,
  ),
  257 => 
  array (
    'id' => 505177,
    'question_id' => 100135,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  258 => 
  array (
    'id' => 505178,
    'question_id' => 100135,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  259 => 
  array (
    'id' => 505179,
    'question_id' => 100135,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  260 => 
  array (
    'id' => 500850,
    'question_id' => 100136,
    'option_text' => 'Re',
    'is_correct' => false,
  ),
  261 => 
  array (
    'id' => 500851,
    'question_id' => 100136,
    'option_text' => 'Regul',
    'is_correct' => false,
  ),
  262 => 
  array (
    'id' => 505180,
    'question_id' => 100136,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  263 => 
  array (
    'id' => 505181,
    'question_id' => 100136,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  264 => 
  array (
    'id' => 500852,
    'question_id' => 100137,
    'option_text' => 'Ping',
    'is_correct' => false,
  ),
  265 => 
  array (
    'id' => 500853,
    'question_id' => 100137,
    'option_text' => 'Firew',
    'is_correct' => false,
  ),
  266 => 
  array (
    'id' => 505182,
    'question_id' => 100137,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  267 => 
  array (
    'id' => 505183,
    'question_id' => 100137,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  268 => 
  array (
    'id' => 500854,
    'question_id' => 100138,
    'option_text' => 'O(log n)',
    'is_correct' => false,
  ),
  269 => 
  array (
    'id' => 505184,
    'question_id' => 100138,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  270 => 
  array (
    'id' => 505185,
    'question_id' => 100138,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  271 => 
  array (
    'id' => 505186,
    'question_id' => 100138,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  272 => 
  array (
    'id' => 500855,
    'question_id' => 100139,
    'option_text' => 'Prote',
    'is_correct' => false,
  ),
  273 => 
  array (
    'id' => 505187,
    'question_id' => 100139,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  274 => 
  array (
    'id' => 505188,
    'question_id' => 100139,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  275 => 
  array (
    'id' => 505189,
    'question_id' => 100139,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  276 => 
  array (
    'id' => 500856,
    'question_id' => 100140,
    'option_text' => 'To re',
    'is_correct' => false,
  ),
  277 => 
  array (
    'id' => 505190,
    'question_id' => 100140,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  278 => 
  array (
    'id' => 505191,
    'question_id' => 100140,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  279 => 
  array (
    'id' => 505192,
    'question_id' => 100140,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  280 => 
  array (
    'id' => 500857,
    'question_id' => 100141,
    'option_text' => 'HTTP',
    'is_correct' => false,
  ),
  281 => 
  array (
    'id' => 500858,
    'question_id' => 100141,
    'option_text' => 'SSH',
    'is_correct' => false,
  ),
  282 => 
  array (
    'id' => 505193,
    'question_id' => 100141,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  283 => 
  array (
    'id' => 505194,
    'question_id' => 100141,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  284 => 
  array (
    'id' => 500859,
    'question_id' => 100142,
    'option_text' => 'Present',
    'is_correct' => false,
  ),
  285 => 
  array (
    'id' => 505195,
    'question_id' => 100142,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  286 => 
  array (
    'id' => 505196,
    'question_id' => 100142,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  287 => 
  array (
    'id' => 505197,
    'question_id' => 100142,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  288 => 
  array (
    'id' => 500860,
    'question_id' => 100143,
    'option_text' => '.JS',
    'is_correct' => false,
  ),
  289 => 
  array (
    'id' => 505198,
    'question_id' => 100143,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  290 => 
  array (
    'id' => 505199,
    'question_id' => 100143,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  291 => 
  array (
    'id' => 505200,
    'question_id' => 100143,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  292 => 
  array (
    'id' => 505201,
    'question_id' => 100144,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  293 => 
  array (
    'id' => 505202,
    'question_id' => 100144,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  294 => 
  array (
    'id' => 505203,
    'question_id' => 100144,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  295 => 
  array (
    'id' => 505204,
    'question_id' => 100144,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  296 => 
  array (
    'id' => 505205,
    'question_id' => 100145,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  297 => 
  array (
    'id' => 505206,
    'question_id' => 100145,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  298 => 
  array (
    'id' => 505207,
    'question_id' => 100145,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  299 => 
  array (
    'id' => 505208,
    'question_id' => 100145,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  300 => 
  array (
    'id' => 500861,
    'question_id' => 100146,
    'option_text' => 'Firew',
    'is_correct' => false,
  ),
  301 => 
  array (
    'id' => 505209,
    'question_id' => 100146,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  302 => 
  array (
    'id' => 505210,
    'question_id' => 100146,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  303 => 
  array (
    'id' => 505211,
    'question_id' => 100146,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  304 => 
  array (
    'id' => 505212,
    'question_id' => 100147,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  305 => 
  array (
    'id' => 505213,
    'question_id' => 100147,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  306 => 
  array (
    'id' => 505214,
    'question_id' => 100147,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  307 => 
  array (
    'id' => 505215,
    'question_id' => 100147,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  308 => 
  array (
    'id' => 500862,
    'question_id' => 100148,
    'option_text' => 'Fin',
    'is_correct' => false,
  ),
  309 => 
  array (
    'id' => 505216,
    'question_id' => 100148,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  310 => 
  array (
    'id' => 505217,
    'question_id' => 100148,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  311 => 
  array (
    'id' => 505218,
    'question_id' => 100148,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  312 => 
  array (
    'id' => 500863,
    'question_id' => 100149,
    'option_text' => 'Stru',
    'is_correct' => false,
  ),
  313 => 
  array (
    'id' => 505219,
    'question_id' => 100149,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  314 => 
  array (
    'id' => 505220,
    'question_id' => 100149,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  315 => 
  array (
    'id' => 505221,
    'question_id' => 100149,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  316 => 
  array (
    'id' => 500864,
    'question_id' => 100150,
    'option_text' => 'Live vi',
    'is_correct' => false,
  ),
  317 => 
  array (
    'id' => 505222,
    'question_id' => 100150,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  318 => 
  array (
    'id' => 505223,
    'question_id' => 100150,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  319 => 
  array (
    'id' => 505224,
    'question_id' => 100150,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  320 => 
  array (
    'id' => 500865,
    'question_id' => 100151,
    'option_text' => 'Verti',
    'is_correct' => false,
  ),
  321 => 
  array (
    'id' => 505225,
    'question_id' => 100151,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  322 => 
  array (
    'id' => 505226,
    'question_id' => 100151,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  323 => 
  array (
    'id' => 505227,
    'question_id' => 100151,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  324 => 
  array (
    'id' => 500866,
    'question_id' => 100152,
    'option_text' => 'Reinfor',
    'is_correct' => false,
  ),
  325 => 
  array (
    'id' => 505228,
    'question_id' => 100152,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  326 => 
  array (
    'id' => 505229,
    'question_id' => 100152,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  327 => 
  array (
    'id' => 505230,
    'question_id' => 100152,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  328 => 
  array (
    'id' => 500867,
    'question_id' => 100153,
    'option_text' => 'Perform',
    'is_correct' => false,
  ),
  329 => 
  array (
    'id' => 500868,
    'question_id' => 100153,
    'option_text' => 'Us',
    'is_correct' => false,
  ),
  330 => 
  array (
    'id' => 505231,
    'question_id' => 100153,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  331 => 
  array (
    'id' => 505232,
    'question_id' => 100153,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  332 => 
  array (
    'id' => 500869,
    'question_id' => 100154,
    'option_text' => 'To use the system in',
    'is_correct' => false,
  ),
  333 => 
  array (
    'id' => 505233,
    'question_id' => 100154,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  334 => 
  array (
    'id' => 505234,
    'question_id' => 100154,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  335 => 
  array (
    'id' => 505235,
    'question_id' => 100154,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  336 => 
  array (
    'id' => 500870,
    'question_id' => 100155,
    'option_text' => 'Gener',
    'is_correct' => false,
  ),
  337 => 
  array (
    'id' => 505236,
    'question_id' => 100155,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  338 => 
  array (
    'id' => 505237,
    'question_id' => 100155,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  339 => 
  array (
    'id' => 505238,
    'question_id' => 100155,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  340 => 
  array (
    'id' => 500871,
    'question_id' => 100156,
    'option_text' => 'Shell sort',
    'is_correct' => false,
  ),
  341 => 
  array (
    'id' => 505239,
    'question_id' => 100156,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  342 => 
  array (
    'id' => 505240,
    'question_id' => 100156,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  343 => 
  array (
    'id' => 505241,
    'question_id' => 100156,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  344 => 
  array (
    'id' => 505242,
    'question_id' => 100157,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  345 => 
  array (
    'id' => 505243,
    'question_id' => 100157,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  346 => 
  array (
    'id' => 505244,
    'question_id' => 100157,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  347 => 
  array (
    'id' => 505245,
    'question_id' => 100157,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  348 => 
  array (
    'id' => 505246,
    'question_id' => 100158,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  349 => 
  array (
    'id' => 505247,
    'question_id' => 100158,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  350 => 
  array (
    'id' => 505248,
    'question_id' => 100158,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  351 => 
  array (
    'id' => 505249,
    'question_id' => 100158,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  352 => 
  array (
    'id' => 505250,
    'question_id' => 100159,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  353 => 
  array (
    'id' => 505251,
    'question_id' => 100159,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  354 => 
  array (
    'id' => 505252,
    'question_id' => 100159,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  355 => 
  array (
    'id' => 505253,
    'question_id' => 100159,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  356 => 
  array (
    'id' => 505254,
    'question_id' => 100160,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  357 => 
  array (
    'id' => 505255,
    'question_id' => 100160,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  358 => 
  array (
    'id' => 505256,
    'question_id' => 100160,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  359 => 
  array (
    'id' => 505257,
    'question_id' => 100160,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  360 => 
  array (
    'id' => 505258,
    'question_id' => 100161,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  361 => 
  array (
    'id' => 505259,
    'question_id' => 100161,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  362 => 
  array (
    'id' => 505260,
    'question_id' => 100161,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  363 => 
  array (
    'id' => 505261,
    'question_id' => 100161,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  364 => 
  array (
    'id' => 500872,
    'question_id' => 100162,
    'option_text' => '193.131.27.255',
    'is_correct' => false,
  ),
  365 => 
  array (
    'id' => 505262,
    'question_id' => 100162,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  366 => 
  array (
    'id' => 505263,
    'question_id' => 100162,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  367 => 
  array (
    'id' => 505264,
    'question_id' => 100162,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  368 => 
  array (
    'id' => 500873,
    'question_id' => 100163,
    'option_text' => 'S',
    'is_correct' => false,
  ),
  369 => 
  array (
    'id' => 500874,
    'question_id' => 100163,
    'option_text' => 'S,',
    'is_correct' => false,
  ),
  370 => 
  array (
    'id' => 505265,
    'question_id' => 100163,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  371 => 
  array (
    'id' => 505266,
    'question_id' => 100163,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  372 => 
  array (
    'id' => 500875,
    'question_id' => 100164,
    'option_text' => 'It is use',
    'is_correct' => false,
  ),
  373 => 
  array (
    'id' => 505267,
    'question_id' => 100164,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  374 => 
  array (
    'id' => 505268,
    'question_id' => 100164,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  375 => 
  array (
    'id' => 505269,
    'question_id' => 100164,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  376 => 
  array (
    'id' => 500876,
    'question_id' => 100165,
    'option_text' => 'Limite',
    'is_correct' => false,
  ),
  377 => 
  array (
    'id' => 505270,
    'question_id' => 100165,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  378 => 
  array (
    'id' => 505271,
    'question_id' => 100165,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  379 => 
  array (
    'id' => 505272,
    'question_id' => 100165,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  380 => 
  array (
    'id' => 500877,
    'question_id' => 100166,
    'option_text' => 'The system is vulner',
    'is_correct' => false,
  ),
  381 => 
  array (
    'id' => 505273,
    'question_id' => 100166,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  382 => 
  array (
    'id' => 505274,
    'question_id' => 100166,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  383 => 
  array (
    'id' => 505275,
    'question_id' => 100166,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  384 => 
  array (
    'id' => 500878,
    'question_id' => 100167,
    'option_text' => 'Non-',
    'is_correct' => false,
  ),
  385 => 
  array (
    'id' => 505276,
    'question_id' => 100167,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  386 => 
  array (
    'id' => 505277,
    'question_id' => 100167,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  387 => 
  array (
    'id' => 505278,
    'question_id' => 100167,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  388 => 
  array (
    'id' => 500879,
    'question_id' => 100168,
    'option_text' => 'Prim',
    'is_correct' => false,
  ),
  389 => 
  array (
    'id' => 505279,
    'question_id' => 100168,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  390 => 
  array (
    'id' => 505280,
    'question_id' => 100168,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  391 => 
  array (
    'id' => 505281,
    'question_id' => 100168,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  392 => 
  array (
    'id' => 500880,
    'question_id' => 100169,
    'option_text' => 'Overlo',
    'is_correct' => false,
  ),
  393 => 
  array (
    'id' => 505282,
    'question_id' => 100169,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  394 => 
  array (
    'id' => 505283,
    'question_id' => 100169,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  395 => 
  array (
    'id' => 505284,
    'question_id' => 100169,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  396 => 
  array (
    'id' => 505285,
    'question_id' => 100170,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  397 => 
  array (
    'id' => 505286,
    'question_id' => 100170,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  398 => 
  array (
    'id' => 505287,
    'question_id' => 100170,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  399 => 
  array (
    'id' => 505288,
    'question_id' => 100170,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
);
        foreach ($options as $data) { QuestionOption::updateOrCreate(['id' => $data['id']], $data); }

        $options = array (
  0 => 
  array (
    'id' => 500000,
    'question_id' => 100000,
    'option_text' => 'Each node is connected to exactly two other nodes',
    'is_correct' => false,
  ),
  1 => 
  array (
    'id' => 500001,
    'question_id' => 100000,
    'option_text' => 'All nodes share a single communication line',
    'is_correct' => true,
  ),
  2 => 
  array (
    'id' => 500002,
    'question_id' => 100000,
    'option_text' => 'All nodes connect to a central hub',
    'is_correct' => false,
  ),
  3 => 
  array (
    'id' => 500003,
    'question_id' => 100000,
    'option_text' => 'Nodes are connected in a hierarchy',
    'is_correct' => false,
  ),
  4 => 
  array (
    'id' => 500004,
    'question_id' => 100001,
    'option_text' => 'Session Layer',
    'is_correct' => false,
  ),
  5 => 
  array (
    'id' => 500005,
    'question_id' => 100001,
    'option_text' => 'Network Layer',
    'is_correct' => false,
  ),
  6 => 
  array (
    'id' => 500006,
    'question_id' => 100001,
    'option_text' => 'Application Layer',
    'is_correct' => false,
  ),
  7 => 
  array (
    'id' => 500007,
    'question_id' => 100001,
    'option_text' => 'Presentation Layer',
    'is_correct' => true,
  ),
  8 => 
  array (
    'id' => 500008,
    'question_id' => 100002,
    'option_text' => 'DROP',
    'is_correct' => false,
  ),
  9 => 
  array (
    'id' => 500009,
    'question_id' => 100002,
    'option_text' => 'REMOVE',
    'is_correct' => false,
  ),
  10 => 
  array (
    'id' => 500010,
    'question_id' => 100002,
    'option_text' => 'TRUNCATE',
    'is_correct' => true,
  ),
  11 => 
  array (
    'id' => 500011,
    'question_id' => 100002,
    'option_text' => 'ALTER',
    'is_correct' => false,
  ),
  12 => 
  array (
    'id' => 500012,
    'question_id' => 100003,
    'option_text' => 'A technique to use disk space as RAM',
    'is_correct' => true,
  ),
  13 => 
  array (
    'id' => 500013,
    'question_id' => 100003,
    'option_text' => 'Physical RAM installed on the motherboard',
    'is_correct' => false,
  ),
  14 => 
  array (
    'id' => 500014,
    'question_id' => 100003,
    'option_text' => 'Cache memory used by the CPU',
    'is_correct' => false,
  ),
  15 => 
  array (
    'id' => 500015,
    'question_id' => 100003,
    'option_text' => 'A type of Read-Only Memory',
    'is_correct' => false,
  ),
  16 => 
  array (
    'id' => 500016,
    'question_id' => 100004,
    'option_text' => 'To write the code',
    'is_correct' => false,
  ),
  17 => 
  array (
    'id' => 500017,
    'question_id' => 100004,
    'option_text' => 'To define system scope and user needs',
    'is_correct' => true,
  ),
  18 => 
  array (
    'id' => 500018,
    'question_id' => 100004,
    'option_text' => 'To perform unit testing',
    'is_correct' => false,
  ),
  19 => 
  array (
    'id' => 500019,
    'question_id' => 100004,
    'option_text' => 'To deploy the application',
    'is_correct' => false,
  ),
  20 => 
  array (
    'id' => 500020,
    'question_id' => 100005,
    'option_text' => 'Destroy an object',
    'is_correct' => false,
  ),
  21 => 
  array (
    'id' => 500021,
    'question_id' => 100005,
    'option_text' => 'Perform mathematical operations',
    'is_correct' => false,
  ),
  22 => 
  array (
    'id' => 500022,
    'question_id' => 100005,
    'option_text' => 'Initialize an object',
    'is_correct' => true,
  ),
  23 => 
  array (
    'id' => 500023,
    'question_id' => 100005,
    'option_text' => 'Call private methods',
    'is_correct' => false,
  ),
  24 => 
  array (
    'id' => 500024,
    'question_id' => 100006,
    'option_text' => 'ICMP',
    'is_correct' => true,
  ),
  25 => 
  array (
    'id' => 500025,
    'question_id' => 100006,
    'option_text' => 'SMTP',
    'is_correct' => false,
  ),
  26 => 
  array (
    'id' => 500026,
    'question_id' => 100006,
    'option_text' => 'FTP',
    'is_correct' => false,
  ),
  27 => 
  array (
    'id' => 500027,
    'question_id' => 100006,
    'option_text' => 'SSH',
    'is_correct' => false,
  ),
  28 => 
  array (
    'id' => 500028,
    'question_id' => 100007,
    'option_text' => 'Each node has two pointers',
    'is_correct' => false,
  ),
  29 => 
  array (
    'id' => 500029,
    'question_id' => 100007,
    'option_text' => 'It uses a stack structure',
    'is_correct' => false,
  ),
  30 => 
  array (
    'id' => 500030,
    'question_id' => 100007,
    'option_text' => 'It can only be traversed forward',
    'is_correct' => false,
  ),
  31 => 
  array (
    'id' => 500031,
    'question_id' => 100007,
    'option_text' => 'The last node points to the head',
    'is_correct' => true,
  ),
  32 => 
  array (
    'id' => 500032,
    'question_id' => 100008,
    'option_text' => 'A user performing two tasks',
    'is_correct' => false,
  ),
  33 => 
  array (
    'id' => 500033,
    'question_id' => 100008,
    'option_text' => 'The CPU executing multiple processes concurrently',
    'is_correct' => true,
  ),
  34 => 
  array (
    'id' => 500034,
    'question_id' => 100008,
    'option_text' => 'Adding more RAM to a computer',
    'is_correct' => false,
  ),
  35 => 
  array (
    'id' => 500035,
    'question_id' => 100008,
    'option_text' => 'Connecting two monitors to one PC',
    'is_correct' => false,
  ),
  36 => 
  array (
    'id' => 500036,
    'question_id' => 100009,
    'option_text' => 'All parts of a transaction are completed or none at all',
    'is_correct' => true,
  ),
  37 => 
  array (
    'id' => 500037,
    'question_id' => 100009,
    'option_text' => 'Data remains consistent after a crash',
    'is_correct' => false,
  ),
  38 => 
  array (
    'id' => 500038,
    'question_id' => 100009,
    'option_text' => 'Transactions are isolated from each other',
    'is_correct' => false,
  ),
  39 => 
  array (
    'id' => 500039,
    'question_id' => 100009,
    'option_text' => 'Changes are permanent after completion',
    'is_correct' => false,
  ),
  40 => 
  array (
    'id' => 500040,
    'question_id' => 100010,
    'option_text' => 'CREATE',
    'is_correct' => false,
  ),
  41 => 
  array (
    'id' => 500041,
    'question_id' => 100010,
    'option_text' => 'INSERT',
    'is_correct' => true,
  ),
  42 => 
  array (
    'id' => 500042,
    'question_id' => 100010,
    'option_text' => 'DROP',
    'is_correct' => false,
  ),
  43 => 
  array (
    'id' => 500043,
    'question_id' => 100010,
    'option_text' => 'GRANT',
    'is_correct' => false,
  ),
  44 => 
  array (
    'id' => 500044,
    'question_id' => 100011,
    'option_text' => 'Repeated in every row',
    'is_correct' => false,
  ),
  45 => 
  array (
    'id' => 500045,
    'question_id' => 100011,
    'option_text' => 'Optional',
    'is_correct' => false,
  ),
  46 => 
  array (
    'id' => 500046,
    'question_id' => 100011,
    'option_text' => 'Unique and non-null',
    'is_correct' => true,
  ),
  47 => 
  array (
    'id' => 500047,
    'question_id' => 100011,
    'option_text' => 'A foreign key only',
    'is_correct' => false,
  ),
  48 => 
  array (
    'id' => 500048,
    'question_id' => 100012,
    'option_text' => '2NF',
    'is_correct' => true,
  ),
  49 => 
  array (
    'id' => 500049,
    'question_id' => 100012,
    'option_text' => '1NF',
    'is_correct' => false,
  ),
  50 => 
  array (
    'id' => 500050,
    'question_id' => 100012,
    'option_text' => '3NF',
    'is_correct' => false,
  ),
  51 => 
  array (
    'id' => 500051,
    'question_id' => 100012,
    'option_text' => 'BCNF',
    'is_correct' => false,
  ),
  52 => 
  array (
    'id' => 500052,
    'question_id' => 100013,
    'option_text' => 'Iterative and Incremental',
    'is_correct' => false,
  ),
  53 => 
  array (
    'id' => 500053,
    'question_id' => 100013,
    'option_text' => 'Evolutionary',
    'is_correct' => false,
  ),
  54 => 
  array (
    'id' => 500054,
    'question_id' => 100013,
    'option_text' => 'Agile-based',
    'is_correct' => false,
  ),
  55 => 
  array (
    'id' => 500055,
    'question_id' => 100013,
    'option_text' => 'Linear and Sequential',
    'is_correct' => true,
  ),
  56 => 
  array (
    'id' => 500056,
    'question_id' => 100014,
    'option_text' => 'Compiling',
    'is_correct' => false,
  ),
  57 => 
  array (
    'id' => 500057,
    'question_id' => 100014,
    'option_text' => 'Debugging',
    'is_correct' => true,
  ),
  58 => 
  array (
    'id' => 500058,
    'question_id' => 100014,
    'option_text' => 'Encoding',
    'is_correct' => false,
  ),
  59 => 
  array (
    'id' => 500059,
    'question_id' => 100014,
    'option_text' => 'Structuring',
    'is_correct' => false,
  ),
  60 => 
  array (
    'id' => 500060,
    'question_id' => 100015,
    'option_text' => 'Stack',
    'is_correct' => true,
  ),
  61 => 
  array (
    'id' => 500061,
    'question_id' => 100015,
    'option_text' => 'Queue',
    'is_correct' => false,
  ),
  62 => 
  array (
    'id' => 500062,
    'question_id' => 100015,
    'option_text' => 'Linked List',
    'is_correct' => false,
  ),
  63 => 
  array (
    'id' => 500063,
    'question_id' => 100015,
    'option_text' => 'Binary Tree',
    'is_correct' => false,
  ),
  64 => 
  array (
    'id' => 500064,
    'question_id' => 100016,
    'option_text' => 'O(n)',
    'is_correct' => false,
  ),
  65 => 
  array (
    'id' => 500065,
    'question_id' => 100016,
    'option_text' => 'O(n^2)',
    'is_correct' => false,
  ),
  66 => 
  array (
    'id' => 500066,
    'question_id' => 100016,
    'option_text' => 'O(log n)',
    'is_correct' => true,
  ),
  67 => 
  array (
    'id' => 500067,
    'question_id' => 100016,
    'option_text' => 'O(1)',
    'is_correct' => false,
  ),
  68 => 
  array (
    'id' => 500068,
    'question_id' => 100017,
    'option_text' => 'Shell',
    'is_correct' => false,
  ),
  69 => 
  array (
    'id' => 500069,
    'question_id' => 100017,
    'option_text' => 'Kernel',
    'is_correct' => true,
  ),
  70 => 
  array (
    'id' => 500070,
    'question_id' => 100017,
    'option_text' => 'User Interface',
    'is_correct' => false,
  ),
  71 => 
  array (
    'id' => 500071,
    'question_id' => 100017,
    'option_text' => 'Utility Program',
    'is_correct' => false,
  ),
  72 => 
  array (
    'id' => 500072,
    'question_id' => 100018,
    'option_text' => 'The computer reboots',
    'is_correct' => false,
  ),
  73 => 
  array (
    'id' => 500073,
    'question_id' => 100018,
    'option_text' => 'RAM is exhausted',
    'is_correct' => false,
  ),
  74 => 
  array (
    'id' => 500074,
    'question_id' => 100018,
    'option_text' => 'A process finishes early',
    'is_correct' => false,
  ),
  75 => 
  array (
    'id' => 500075,
    'question_id' => 100018,
    'option_text' => 'Processes are waiting indefinitely for resources',
    'is_correct' => true,
  ),
  76 => 
  array (
    'id' => 500076,
    'question_id' => 100019,
    'option_text' => 'Acquire properties and methods from another class',
    'is_correct' => true,
  ),
  77 => 
  array (
    'id' => 500077,
    'question_id' => 100019,
    'option_text' => 'Hide sensitive data',
    'is_correct' => false,
  ),
  78 => 
  array (
    'id' => 500078,
    'question_id' => 100019,
    'option_text' => 'Prevent other classes from accessing it',
    'is_correct' => false,
  ),
  79 => 
  array (
    'id' => 500079,
    'question_id' => 100019,
    'option_text' => 'Compile faster',
    'is_correct' => false,
  ),
  80 => 
  array (
    'id' => 500080,
    'question_id' => 100020,
    'option_text' => 'Fixed physical location',
    'is_correct' => false,
  ),
  81 => 
  array (
    'id' => 500081,
    'question_id' => 100020,
    'option_text' => 'Manual resource allocation only',
    'is_correct' => false,
  ),
  82 => 
  array (
    'id' => 500082,
    'question_id' => 100020,
    'option_text' => 'On-demand self-service',
    'is_correct' => true,
  ),
  83 => 
  array (
    'id' => 500083,
    'question_id' => 100020,
    'option_text' => 'Limited scalability',
    'is_correct' => false,
  ),
  84 => 
  array (
    'id' => 500084,
    'question_id' => 100021,
    'option_text' => 'Computer Style Sheets',
    'is_correct' => false,
  ),
  85 => 
  array (
    'id' => 500085,
    'question_id' => 100021,
    'option_text' => 'Cascading Style Sheets',
    'is_correct' => true,
  ),
  86 => 
  array (
    'id' => 500086,
    'question_id' => 100021,
    'option_text' => 'Creative Style Systems',
    'is_correct' => false,
  ),
  87 => 
  array (
    'id' => 500087,
    'question_id' => 100021,
    'option_text' => 'Color Style Sheets',
    'is_correct' => false,
  ),
  88 => 
  array (
    'id' => 500088,
    'question_id' => 100022,
    'option_text' => 'AES',
    'is_correct' => true,
  ),
  89 => 
  array (
    'id' => 500089,
    'question_id' => 100022,
    'option_text' => 'RSA',
    'is_correct' => false,
  ),
  90 => 
  array (
    'id' => 500090,
    'question_id' => 100022,
    'option_text' => 'Diffie-Hellman',
    'is_correct' => false,
  ),
  91 => 
  array (
    'id' => 500091,
    'question_id' => 100022,
    'option_text' => 'ECC',
    'is_correct' => false,
  ),
  92 => 
  array (
    'id' => 500120,
    'question_id' => 100023,
    'option_text' => 'Email encryption',
    'is_correct' => false,
  ),
  93 => 
  array (
    'id' => 500121,
    'question_id' => 100023,
    'option_text' => 'Automatic IP address assignment',
    'is_correct' => true,
  ),
  94 => 
  array (
    'id' => 500122,
    'question_id' => 100023,
    'option_text' => 'Web page hosting',
    'is_correct' => false,
  ),
  95 => 
  array (
    'id' => 500123,
    'question_id' => 100023,
    'option_text' => 'File compression',
    'is_correct' => false,
  ),
  96 => 
  array (
    'id' => 500124,
    'question_id' => 100024,
    'option_text' => 'Linear Search',
    'is_correct' => false,
  ),
  97 => 
  array (
    'id' => 500125,
    'question_id' => 100024,
    'option_text' => 'Bubble Search',
    'is_correct' => false,
  ),
  98 => 
  array (
    'id' => 500126,
    'question_id' => 100024,
    'option_text' => 'Binary Search',
    'is_correct' => true,
  ),
  99 => 
  array (
    'id' => 500127,
    'question_id' => 100024,
    'option_text' => 'Random Search',
    'is_correct' => false,
  ),
  100 => 
  array (
    'id' => 500128,
    'question_id' => 100025,
    'option_text' => 'Manage simultaneous access to data',
    'is_correct' => true,
  ),
  101 => 
  array (
    'id' => 500129,
    'question_id' => 100025,
    'option_text' => 'Back up data to the cloud',
    'is_correct' => false,
  ),
  102 => 
  array (
    'id' => 500130,
    'question_id' => 100025,
    'option_text' => 'Encrypt stored passwords',
    'is_correct' => false,
  ),
  103 => 
  array (
    'id' => 500131,
    'question_id' => 100025,
    'option_text' => 'Generate visual reports',
    'is_correct' => false,
  ),
  104 => 
  array (
    'id' => 500132,
    'question_id' => 100026,
    'option_text' => 'Testing',
    'is_correct' => false,
  ),
  105 => 
  array (
    'id' => 500133,
    'question_id' => 100026,
    'option_text' => 'Maintenance',
    'is_correct' => false,
  ),
  106 => 
  array (
    'id' => 500134,
    'question_id' => 100026,
    'option_text' => 'Implementation',
    'is_correct' => false,
  ),
  107 => 
  array (
    'id' => 500135,
    'question_id' => 100026,
    'option_text' => 'Design',
    'is_correct' => true,
  ),
  108 => 
  array (
    'id' => 500136,
    'question_id' => 100027,
    'option_text' => 'Shut down the computer',
    'is_correct' => false,
  ),
  109 => 
  array (
    'id' => 500137,
    'question_id' => 100027,
    'option_text' => 'Alert the CPU to urgent events',
    'is_correct' => true,
  ),
  110 => 
  array (
    'id' => 500138,
    'question_id' => 100027,
    'option_text' => 'Increase RAM capacity',
    'is_correct' => false,
  ),
  111 => 
  array (
    'id' => 500139,
    'question_id' => 100027,
    'option_text' => 'Connect to a printer',
    'is_correct' => false,
  ),
  112 => 
  array (
    'id' => 500160,
    'question_id' => 100028,
    'option_text' => 'Unit Testing',
    'is_correct' => false,
  ),
  113 => 
  array (
    'id' => 500161,
    'question_id' => 100028,
    'option_text' => 'Integration Testing',
    'is_correct' => false,
  ),
  114 => 
  array (
    'id' => 500162,
    'question_id' => 100028,
    'option_text' => 'Beta Testing',
    'is_correct' => true,
  ),
  115 => 
  array (
    'id' => 500163,
    'question_id' => 100028,
    'option_text' => 'Alpha Testing',
    'is_correct' => false,
  ),
  116 => 
  array (
    'id' => 500164,
    'question_id' => 100029,
    'option_text' => 'Unit Testing',
    'is_correct' => false,
  ),
  117 => 
  array (
    'id' => 500165,
    'question_id' => 100029,
    'option_text' => 'Regression Testing',
    'is_correct' => true,
  ),
  118 => 
  array (
    'id' => 500166,
    'question_id' => 100029,
    'option_text' => 'Black-box Testing',
    'is_correct' => false,
  ),
  119 => 
  array (
    'id' => 500167,
    'question_id' => 100029,
    'option_text' => 'System Testing',
    'is_correct' => false,
  ),
  120 => 
  array (
    'id' => 500168,
    'question_id' => 100030,
    'option_text' => 'To speed up data retrieval',
    'is_correct' => true,
  ),
  121 => 
  array (
    'id' => 500169,
    'question_id' => 100030,
    'option_text' => 'To encrypt data',
    'is_correct' => false,
  ),
  122 => 
  array (
    'id' => 500170,
    'question_id' => 100030,
    'option_text' => 'To delete duplicate rows',
    'is_correct' => false,
  ),
  123 => 
  array (
    'id' => 500171,
    'question_id' => 100030,
    'option_text' => 'To reduce the size of the database',
    'is_correct' => false,
  ),
  124 => 
  array (
    'id' => 500172,
    'question_id' => 100031,
    'option_text' => '255.0.0.0',
    'is_correct' => false,
  ),
  125 => 
  array (
    'id' => 500173,
    'question_id' => 100031,
    'option_text' => '255.255.255.0',
    'is_correct' => false,
  ),
  126 => 
  array (
    'id' => 500174,
    'question_id' => 100031,
    'option_text' => '255.255.255.255',
    'is_correct' => false,
  ),
  127 => 
  array (
    'id' => 500175,
    'question_id' => 100031,
    'option_text' => '255.255.0.0',
    'is_correct' => true,
  ),
  128 => 
  array (
    'id' => 500176,
    'question_id' => 100032,
    'option_text' => 'Requires a central server',
    'is_correct' => false,
  ),
  129 => 
  array (
    'id' => 500177,
    'question_id' => 100032,
    'option_text' => 'Each node can act as both client and server',
    'is_correct' => true,
  ),
  130 => 
  array (
    'id' => 500178,
    'question_id' => 100032,
    'option_text' => 'High security due to central control',
    'is_correct' => false,
  ),
  131 => 
  array (
    'id' => 500179,
    'question_id' => 100032,
    'option_text' => 'Difficult to scale',
    'is_correct' => false,
  ),
  132 => 
  array (
    'id' => 500180,
    'question_id' => 100033,
    'option_text' => 'A way to format the hard drive',
    'is_correct' => false,
  ),
  133 => 
  array (
    'id' => 500181,
    'question_id' => 100033,
    'option_text' => 'Deleting temporary files',
    'is_correct' => false,
  ),
  134 => 
  array (
    'id' => 500182,
    'question_id' => 100033,
    'option_text' => 'A memory management scheme',
    'is_correct' => true,
  ),
  135 => 
  array (
    'id' => 500183,
    'question_id' => 100033,
    'option_text' => 'Increasing CPU speed',
    'is_correct' => false,
  ),
  136 => 
  array (
    'id' => 500184,
    'question_id' => 100034,
    'option_text' => 'Agile Model',
    'is_correct' => true,
  ),
  137 => 
  array (
    'id' => 500185,
    'question_id' => 100034,
    'option_text' => 'Waterfall Model',
    'is_correct' => false,
  ),
  138 => 
  array (
    'id' => 500186,
    'question_id' => 100034,
    'option_text' => 'V-Model',
    'is_correct' => false,
  ),
  139 => 
  array (
    'id' => 500187,
    'question_id' => 100034,
    'option_text' => 'Big Bang Model',
    'is_correct' => false,
  ),
  140 => 
  array (
    'id' => 500188,
    'question_id' => 100035,
    'option_text' => 'Merge Sort',
    'is_correct' => false,
  ),
  141 => 
  array (
    'id' => 500189,
    'question_id' => 100035,
    'option_text' => 'Quick Sort',
    'is_correct' => false,
  ),
  142 => 
  array (
    'id' => 500190,
    'question_id' => 100035,
    'option_text' => 'Heap Sort',
    'is_correct' => false,
  ),
  143 => 
  array (
    'id' => 500191,
    'question_id' => 100035,
    'option_text' => 'Bubble Sort',
    'is_correct' => true,
  ),
  144 => 
  array (
    'id' => 500192,
    'question_id' => 100036,
    'option_text' => 'Replicates itself across a network',
    'is_correct' => false,
  ),
  145 => 
  array (
    'id' => 500193,
    'question_id' => 100036,
    'option_text' => 'Disguises itself as legitimate software',
    'is_correct' => true,
  ),
  146 => 
  array (
    'id' => 500194,
    'question_id' => 100036,
    'option_text' => 'Encrypts files for ransom',
    'is_correct' => false,
  ),
  147 => 
  array (
    'id' => 500195,
    'question_id' => 100036,
    'option_text' => 'Tracks keystrokes',
    'is_correct' => false,
  ),
  148 => 
  array (
    'id' => 500196,
    'question_id' => 100037,
    'option_text' => 'To design web pages',
    'is_correct' => false,
  ),
  149 => 
  array (
    'id' => 500197,
    'question_id' => 100037,
    'option_text' => 'To host database files',
    'is_correct' => false,
  ),
  150 => 
  array (
    'id' => 500198,
    'question_id' => 100037,
    'option_text' => 'To transfer data between client and server',
    'is_correct' => true,
  ),
  151 => 
  array (
    'id' => 500199,
    'question_id' => 100037,
    'option_text' => 'To create animations',
    'is_correct' => false,
  ),
  152 => 
  array (
    'id' => 500200,
    'question_id' => 100038,
    'option_text' => 'Anti-virus software',
    'is_correct' => false,
  ),
  153 => 
  array (
    'id' => 500201,
    'question_id' => 100038,
    'option_text' => 'Firewalls',
    'is_correct' => false,
  ),
  154 => 
  array (
    'id' => 500202,
    'question_id' => 100038,
    'option_text' => 'Data encryption',
    'is_correct' => false,
  ),
  155 => 
  array (
    'id' => 500203,
    'question_id' => 100038,
    'option_text' => 'Biometric access control',
    'is_correct' => true,
  ),
  156 => 
  array (
    'id' => 500204,
    'question_id' => 100039,
    'option_text' => 'Make a service unavailable by overwhelming it',
    'is_correct' => true,
  ),
  157 => 
  array (
    'id' => 500205,
    'question_id' => 100039,
    'option_text' => 'Steal user passwords',
    'is_correct' => false,
  ),
  158 => 
  array (
    'id' => 500206,
    'question_id' => 100039,
    'option_text' => 'Decrypt sensitive files',
    'is_correct' => false,
  ),
  159 => 
  array (
    'id' => 500207,
    'question_id' => 100039,
    'option_text' => 'Spread viruses via email',
    'is_correct' => false,
  ),
  160 => 
  array (
    'id' => 500208,
    'question_id' => 100040,
    'option_text' => 'Physical hardware',
    'is_correct' => false,
  ),
  161 => 
  array (
    'id' => 500209,
    'question_id' => 100040,
    'option_text' => 'Public domain facts',
    'is_correct' => false,
  ),
  162 => 
  array (
    'id' => 500210,
    'question_id' => 100040,
    'option_text' => 'Original creations of the mind',
    'is_correct' => true,
  ),
  163 => 
  array (
    'id' => 500211,
    'question_id' => 100040,
    'option_text' => 'Generic algorithms',
    'is_correct' => false,
  ),
  164 => 
  array (
    'id' => 500212,
    'question_id' => 100041,
    'option_text' => 'Open-source sharing',
    'is_correct' => false,
  ),
  165 => 
  array (
    'id' => 500213,
    'question_id' => 100041,
    'option_text' => 'Software piracy',
    'is_correct' => true,
  ),
  166 => 
  array (
    'id' => 500214,
    'question_id' => 100041,
    'option_text' => 'Beta testing',
    'is_correct' => false,
  ),
  167 => 
  array (
    'id' => 500215,
    'question_id' => 100041,
    'option_text' => 'Code refactoring',
    'is_correct' => false,
  ),
  168 => 
  array (
    'id' => 500216,
    'question_id' => 100042,
    'option_text' => 'SLA (Service Level Agreement)',
    'is_correct' => true,
  ),
  169 => 
  array (
    'id' => 500217,
    'question_id' => 100042,
    'option_text' => 'SRS (Software Requirements Specification)',
    'is_correct' => false,
  ),
  170 => 
  array (
    'id' => 500218,
    'question_id' => 100042,
    'option_text' => 'User Manual',
    'is_correct' => false,
  ),
  171 => 
  array (
    'id' => 500219,
    'question_id' => 100042,
    'option_text' => 'Code Review Document',
    'is_correct' => false,
  ),
  172 => 
  array (
    'id' => 500220,
    'question_id' => 100043,
    'option_text' => 'WEP',
    'is_correct' => false,
  ),
  173 => 
  array (
    'id' => 500221,
    'question_id' => 100043,
    'option_text' => 'WPA',
    'is_correct' => false,
  ),
  174 => 
  array (
    'id' => 500222,
    'question_id' => 100043,
    'option_text' => 'WPA2',
    'is_correct' => false,
  ),
  175 => 
  array (
    'id' => 500223,
    'question_id' => 100043,
    'option_text' => 'WPA3',
    'is_correct' => true,
  ),
  176 => 
  array (
    'id' => 500224,
    'question_id' => 100044,
    'option_text' => 'To increase disk space',
    'is_correct' => false,
  ),
  177 => 
  array (
    'id' => 500225,
    'question_id' => 100044,
    'option_text' => 'To protect against data loss',
    'is_correct' => true,
  ),
  178 => 
  array (
    'id' => 500226,
    'question_id' => 100044,
    'option_text' => 'To speed up SQL queries',
    'is_correct' => false,
  ),
  179 => 
  array (
    'id' => 500227,
    'question_id' => 100044,
    'option_text' => 'To remove old records',
    'is_correct' => false,
  ),
  180 => 
  array (
    'id' => 500228,
    'question_id' => 100045,
    'option_text' => 'The easiest task in a project',
    'is_correct' => false,
  ),
  181 => 
  array (
    'id' => 500229,
    'question_id' => 100045,
    'option_text' => 'The sequence of tasks with the most buffer time',
    'is_correct' => false,
  ),
  182 => 
  array (
    'id' => 500230,
    'question_id' => 100045,
    'option_text' => 'The longest path of planned activities to the end of the project',
    'is_correct' => true,
  ),
  183 => 
  array (
    'id' => 500231,
    'question_id' => 100045,
    'option_text' => 'A list of all team members',
    'is_correct' => false,
  ),
  184 => 
  array (
    'id' => 500232,
    'question_id' => 100046,
    'option_text' => 'Linux',
    'is_correct' => true,
  ),
  185 => 
  array (
    'id' => 500233,
    'question_id' => 100046,
    'option_text' => 'Windows 11',
    'is_correct' => false,
  ),
  186 => 
  array (
    'id' => 500234,
    'question_id' => 100046,
    'option_text' => 'macOS',
    'is_correct' => false,
  ),
  187 => 
  array (
    'id' => 500235,
    'question_id' => 100046,
    'option_text' => 'iOS',
    'is_correct' => false,
  ),
  188 => 
  array (
    'id' => 500236,
    'question_id' => 100047,
    'option_text' => 'Working alone without help',
    'is_correct' => false,
  ),
  189 => 
  array (
    'id' => 500237,
    'question_id' => 100047,
    'option_text' => 'Focusing only on technical skills',
    'is_correct' => false,
  ),
  190 => 
  array (
    'id' => 500238,
    'question_id' => 100047,
    'option_text' => 'Avoiding client interaction',
    'is_correct' => false,
  ),
  191 => 
  array (
    'id' => 500239,
    'question_id' => 100047,
    'option_text' => 'A mix of technical skill and ethical conduct',
    'is_correct' => true,
  ),
  192 => 
  array (
    'id' => 500280,
    'question_id' => 100048,
    'option_text' => 'Writing marketing content',
    'is_correct' => false,
  ),
  193 => 
  array (
    'id' => 500281,
    'question_id' => 100048,
    'option_text' => 'Managing and maintaining servers',
    'is_correct' => true,
  ),
  194 => 
  array (
    'id' => 500282,
    'question_id' => 100048,
    'option_text' => 'Developing hardware components',
    'is_correct' => false,
  ),
  195 => 
  array (
    'id' => 500283,
    'question_id' => 100048,
    'option_text' => 'Designing office furniture',
    'is_correct' => false,
  ),
  196 => 
  array (
    'id' => 500284,
    'question_id' => 100049,
    'option_text' => 'Authorization',
    'is_correct' => true,
  ),
  197 => 
  array (
    'id' => 500285,
    'question_id' => 100049,
    'option_text' => 'Authentication',
    'is_correct' => false,
  ),
  198 => 
  array (
    'id' => 500286,
    'question_id' => 100049,
    'option_text' => 'Auditing',
    'is_correct' => false,
  ),
  199 => 
  array (
    'id' => 500287,
    'question_id' => 100049,
    'option_text' => 'Accounting',
    'is_correct' => false,
  ),
  200 => 
  array (
    'id' => 500288,
    'question_id' => 100050,
    'option_text' => 'Business-to-Company',
    'is_correct' => false,
  ),
  201 => 
  array (
    'id' => 500289,
    'question_id' => 100050,
    'option_text' => 'Buyer-to-Consumer',
    'is_correct' => false,
  ),
  202 => 
  array (
    'id' => 500290,
    'question_id' => 100050,
    'option_text' => 'Business-to-Consumer',
    'is_correct' => true,
  ),
  203 => 
  array (
    'id' => 500291,
    'question_id' => 100050,
    'option_text' => 'Banking-to-Client',
    'is_correct' => false,
  ),
  204 => 
  array (
    'id' => 500292,
    'question_id' => 100051,
    'option_text' => 'Fast delivery speed',
    'is_correct' => false,
  ),
  205 => 
  array (
    'id' => 500293,
    'question_id' => 100051,
    'option_text' => 'High storage capacity',
    'is_correct' => false,
  ),
  206 => 
  array (
    'id' => 500294,
    'question_id' => 100051,
    'option_text' => 'User interface design',
    'is_correct' => false,
  ),
  207 => 
  array (
    'id' => 500295,
    'question_id' => 100051,
    'option_text' => 'Identity theft and fraud',
    'is_correct' => true,
  ),
  208 => 
  array (
    'id' => 500296,
    'question_id' => 100052,
    'option_text' => 'The physical length of a cable',
    'is_correct' => false,
  ),
  209 => 
  array (
    'id' => 500297,
    'question_id' => 100052,
    'option_text' => 'The data transfer capacity of a network',
    'is_correct' => true,
  ),
  210 => 
  array (
    'id' => 500298,
    'question_id' => 100052,
    'option_text' => 'The cost of an internet plan',
    'is_correct' => false,
  ),
  211 => 
  array (
    'id' => 500299,
    'question_id' => 100052,
    'option_text' => 'The number of computers in a lab',
    'is_correct' => false,
  ),
  212 => 
  array (
    'id' => 500300,
    'question_id' => 100053,
    'option_text' => 'Enabling computers to learn from data',
    'is_correct' => true,
  ),
  213 => 
  array (
    'id' => 500301,
    'question_id' => 100053,
    'option_text' => 'Making computers run faster',
    'is_correct' => false,
  ),
  214 => 
  array (
    'id' => 500302,
    'question_id' => 100053,
    'option_text' => 'Reducing the power consumption of PCs',
    'is_correct' => false,
  ),
  215 => 
  array (
    'id' => 500303,
    'question_id' => 100053,
    'option_text' => 'Manually coding every possible rule',
    'is_correct' => false,
  ),
  216 => 
  array (
    'id' => 500304,
    'question_id' => 100054,
    'option_text' => 'Unit Testing',
    'is_correct' => false,
  ),
  217 => 
  array (
    'id' => 500305,
    'question_id' => 100054,
    'option_text' => 'Acceptance Testing',
    'is_correct' => false,
  ),
  218 => 
  array (
    'id' => 500306,
    'question_id' => 100054,
    'option_text' => 'Integration Testing',
    'is_correct' => true,
  ),
  219 => 
  array (
    'id' => 500307,
    'question_id' => 100054,
    'option_text' => 'Alpha Testing',
    'is_correct' => false,
  ),
  220 => 
  array (
    'id' => 500308,
    'question_id' => 100055,
    'option_text' => 'Running day-to-day transactions',
    'is_correct' => false,
  ),
  221 => 
  array (
    'id' => 500309,
    'question_id' => 100055,
    'option_text' => 'Storing temporary internet files',
    'is_correct' => false,
  ),
  222 => 
  array (
    'id' => 500310,
    'question_id' => 100055,
    'option_text' => 'Hosting personal websites',
    'is_correct' => false,
  ),
  223 => 
  array (
    'id' => 500311,
    'question_id' => 100055,
    'option_text' => 'Data analysis and decision making',
    'is_correct' => true,
  ),
  224 => 
  array (
    'id' => 500312,
    'question_id' => 100056,
    'option_text' => 'To store passwords',
    'is_correct' => false,
  ),
  225 => 
  array (
    'id' => 500313,
    'question_id' => 100056,
    'option_text' => 'To verify the identity of a sender',
    'is_correct' => true,
  ),
  226 => 
  array (
    'id' => 500314,
    'question_id' => 100056,
    'option_text' => 'To speed up the network',
    'is_correct' => false,
  ),
  227 => 
  array (
    'id' => 500315,
    'question_id' => 100056,
    'option_text' => 'To act as a physical ID card',
    'is_correct' => false,
  ),
  228 => 
  array (
    'id' => 500316,
    'question_id' => 100057,
    'option_text' => 'Using computers to spread false information',
    'is_correct' => true,
  ),
  229 => 
  array (
    'id' => 500317,
    'question_id' => 100057,
    'option_text' => 'Updating operating system software',
    'is_correct' => false,
  ),
  230 => 
  array (
    'id' => 500318,
    'question_id' => 100057,
    'option_text' => 'Learning a new programming language',
    'is_correct' => false,
  ),
  231 => 
  array (
    'id' => 500319,
    'question_id' => 100057,
    'option_text' => 'Purchasing a licensed copy of software',
    'is_correct' => false,
  ),
  232 => 
  array (
    'id' => 500320,
    'question_id' => 100058,
    'option_text' => 'HTTP',
    'is_correct' => false,
  ),
  233 => 
  array (
    'id' => 500321,
    'question_id' => 100058,
    'option_text' => 'FTP',
    'is_correct' => false,
  ),
  234 => 
  array (
    'id' => 500322,
    'question_id' => 100058,
    'option_text' => 'DNS',
    'is_correct' => true,
  ),
  235 => 
  array (
    'id' => 500323,
    'question_id' => 100058,
    'option_text' => 'SMTP',
    'is_correct' => false,
  ),
  236 => 
  array (
    'id' => 500324,
    'question_id' => 100059,
    'option_text' => 'Ready',
    'is_correct' => true,
  ),
  237 => 
  array (
    'id' => 500325,
    'question_id' => 100059,
    'option_text' => 'Running',
    'is_correct' => false,
  ),
  238 => 
  array (
    'id' => 500326,
    'question_id' => 100059,
    'option_text' => 'Blocked',
    'is_correct' => false,
  ),
  239 => 
  array (
    'id' => 500327,
    'question_id' => 100059,
    'option_text' => 'Terminated',
    'is_correct' => false,
  ),
  240 => 
  array (
    'id' => 500328,
    'question_id' => 100060,
    'option_text' => 'Perfective Maintenance',
    'is_correct' => false,
  ),
  241 => 
  array (
    'id' => 500329,
    'question_id' => 100060,
    'option_text' => 'Corrective Maintenance',
    'is_correct' => true,
  ),
  242 => 
  array (
    'id' => 500330,
    'question_id' => 100060,
    'option_text' => 'Adaptive Maintenance',
    'is_correct' => false,
  ),
  243 => 
  array (
    'id' => 500331,
    'question_id' => 100060,
    'option_text' => 'Preventive Maintenance',
    'is_correct' => false,
  ),
  244 => 
  array (
    'id' => 500332,
    'question_id' => 100061,
    'option_text' => 'Faster access to elements',
    'is_correct' => false,
  ),
  245 => 
  array (
    'id' => 500333,
    'question_id' => 100061,
    'option_text' => 'Less memory usage',
    'is_correct' => false,
  ),
  246 => 
  array (
    'id' => 500334,
    'question_id' => 100061,
    'option_text' => 'Easier to implement',
    'is_correct' => false,
  ),
  247 => 
  array (
    'id' => 500335,
    'question_id' => 100061,
    'option_text' => 'Efficient insertion and deletion',
    'is_correct' => true,
  ),
  248 => 
  array (
    'id' => 500336,
    'question_id' => 100062,
    'option_text' => 'Faster login times',
    'is_correct' => false,
  ),
  249 => 
  array (
    'id' => 500337,
    'question_id' => 100062,
    'option_text' => 'Encryption of all hard drives',
    'is_correct' => false,
  ),
  250 => 
  array (
    'id' => 500338,
    'question_id' => 100062,
    'option_text' => 'Enhanced security through multiple identity checks',
    'is_correct' => true,
  ),
  251 => 
  array (
    'id' => 500339,
    'question_id' => 100062,
    'option_text' => 'Automatic password generation',
    'is_correct' => false,
  ),
  252 => 
  array (
    'id' => 500340,
    'question_id' => 100063,
    'option_text' => 'Data Link Layer',
    'is_correct' => false,
  ),
  253 => 
  array (
    'id' => 500341,
    'question_id' => 100063,
    'option_text' => 'Network Layer',
    'is_correct' => true,
  ),
  254 => 
  array (
    'id' => 500342,
    'question_id' => 100063,
    'option_text' => 'Transport Layer',
    'is_correct' => false,
  ),
  255 => 
  array (
    'id' => 500343,
    'question_id' => 100063,
    'option_text' => 'Physical Layer',
    'is_correct' => false,
  ),
  256 => 
  array (
    'id' => 500344,
    'question_id' => 100064,
    'option_text' => 'Arrange identical data into groups',
    'is_correct' => true,
  ),
  257 => 
  array (
    'id' => 500345,
    'question_id' => 100064,
    'option_text' => 'Sort the result set alphabetically',
    'is_correct' => false,
  ),
  258 => 
  array (
    'id' => 500346,
    'question_id' => 100064,
    'option_text' => 'Filter rows based on a condition',
    'is_correct' => false,
  ),
  259 => 
  array (
    'id' => 500347,
    'question_id' => 100064,
    'option_text' => 'Delete specific columns',
    'is_correct' => false,
  ),
  260 => 
  array (
    'id' => 500360,
    'question_id' => 100065,
    'option_text' => 'Bus Topology',
    'is_correct' => false,
  ),
  261 => 
  array (
    'id' => 500361,
    'question_id' => 100065,
    'option_text' => 'Star Topology',
    'is_correct' => true,
  ),
  262 => 
  array (
    'id' => 500362,
    'question_id' => 100065,
    'option_text' => 'Ring Topology',
    'is_correct' => false,
  ),
  263 => 
  array (
    'id' => 500363,
    'question_id' => 100065,
    'option_text' => 'Mesh Topology',
    'is_correct' => false,
  ),
  264 => 
  array (
    'id' => 500364,
    'question_id' => 100066,
    'option_text' => 'A faster way to browse the web',
    'is_correct' => false,
  ),
  265 => 
  array (
    'id' => 500365,
    'question_id' => 100066,
    'option_text' => 'Using the internet only for social media',
    'is_correct' => false,
  ),
  266 => 
  array (
    'id' => 500366,
    'question_id' => 100066,
    'option_text' => 'Connecting everyday physical objects to the internet',
    'is_correct' => true,
  ),
  267 => 
  array (
    'id' => 500367,
    'question_id' => 100066,
    'option_text' => 'A type of web browser',
    'is_correct' => false,
  ),
  268 => 
  array (
    'id' => 500368,
    'question_id' => 100067,
    'option_text' => 'IaaS',
    'is_correct' => true,
  ),
  269 => 
  array (
    'id' => 500369,
    'question_id' => 100067,
    'option_text' => 'PaaS',
    'is_correct' => false,
  ),
  270 => 
  array (
    'id' => 500370,
    'question_id' => 100067,
    'option_text' => 'SaaS',
    'is_correct' => false,
  ),
  271 => 
  array (
    'id' => 500371,
    'question_id' => 100067,
    'option_text' => 'DaaS',
    'is_correct' => false,
  ),
  272 => 
  array (
    'id' => 500372,
    'question_id' => 100068,
    'option_text' => 'System as a Service',
    'is_correct' => false,
  ),
  273 => 
  array (
    'id' => 500373,
    'question_id' => 100068,
    'option_text' => 'Security as a Service',
    'is_correct' => false,
  ),
  274 => 
  array (
    'id' => 500374,
    'question_id' => 100068,
    'option_text' => 'Storage as a Service',
    'is_correct' => false,
  ),
  275 => 
  array (
    'id' => 500375,
    'question_id' => 100068,
    'option_text' => 'Software as a Service',
    'is_correct' => true,
  ),
  276 => 
  array (
    'id' => 500376,
    'question_id' => 100069,
    'option_text' => 'Designing the user interface',
    'is_correct' => false,
  ),
  277 => 
  array (
    'id' => 500377,
    'question_id' => 100069,
    'option_text' => 'Tracking and controlling changes to the code',
    'is_correct' => true,
  ),
  278 => 
  array (
    'id' => 500378,
    'question_id' => 100069,
    'option_text' => 'Hiring new developers',
    'is_correct' => false,
  ),
  279 => 
  array (
    'id' => 500379,
    'question_id' => 100069,
    'option_text' => 'Writing user manuals',
    'is_correct' => false,
  ),
  280 => 
  array (
    'id' => 500092,
    'question_id' => 100070,
    'option_text' => 'To speed up the internet',
    'is_correct' => false,
  ),
  281 => 
  array (
    'id' => 500093,
    'question_id' => 100070,
    'option_text' => 'To store backup data',
    'is_correct' => false,
  ),
  282 => 
  array (
    'id' => 500094,
    'question_id' => 100070,
    'option_text' => 'To assign IP addresses',
    'is_correct' => false,
  ),
  283 => 
  array (
    'id' => 500095,
    'question_id' => 100070,
    'option_text' => 'To prevent unauthorized network access',
    'is_correct' => true,
  ),
  284 => 
  array (
    'id' => 505289,
    'question_id' => 100838,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  285 => 
  array (
    'id' => 505290,
    'question_id' => 100838,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  286 => 
  array (
    'id' => 505291,
    'question_id' => 100838,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  287 => 
  array (
    'id' => 505292,
    'question_id' => 100838,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  288 => 
  array (
    'id' => 505293,
    'question_id' => 100839,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  289 => 
  array (
    'id' => 505294,
    'question_id' => 100839,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  290 => 
  array (
    'id' => 505295,
    'question_id' => 100839,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  291 => 
  array (
    'id' => 505296,
    'question_id' => 100839,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  292 => 
  array (
    'id' => 505297,
    'question_id' => 100840,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  293 => 
  array (
    'id' => 505298,
    'question_id' => 100840,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  294 => 
  array (
    'id' => 505299,
    'question_id' => 100840,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  295 => 
  array (
    'id' => 505300,
    'question_id' => 100840,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  296 => 
  array (
    'id' => 505301,
    'question_id' => 100841,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  297 => 
  array (
    'id' => 505302,
    'question_id' => 100841,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  298 => 
  array (
    'id' => 505303,
    'question_id' => 100841,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  299 => 
  array (
    'id' => 505304,
    'question_id' => 100841,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  300 => 
  array (
    'id' => 505305,
    'question_id' => 100842,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  301 => 
  array (
    'id' => 505306,
    'question_id' => 100842,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  302 => 
  array (
    'id' => 505307,
    'question_id' => 100842,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  303 => 
  array (
    'id' => 505308,
    'question_id' => 100842,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  304 => 
  array (
    'id' => 505309,
    'question_id' => 100843,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  305 => 
  array (
    'id' => 505310,
    'question_id' => 100843,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  306 => 
  array (
    'id' => 505311,
    'question_id' => 100843,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  307 => 
  array (
    'id' => 505312,
    'question_id' => 100843,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  308 => 
  array (
    'id' => 505313,
    'question_id' => 100844,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  309 => 
  array (
    'id' => 505314,
    'question_id' => 100844,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  310 => 
  array (
    'id' => 505315,
    'question_id' => 100844,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  311 => 
  array (
    'id' => 505316,
    'question_id' => 100844,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  312 => 
  array (
    'id' => 505317,
    'question_id' => 100845,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  313 => 
  array (
    'id' => 505318,
    'question_id' => 100845,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  314 => 
  array (
    'id' => 505319,
    'question_id' => 100845,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  315 => 
  array (
    'id' => 505320,
    'question_id' => 100845,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  316 => 
  array (
    'id' => 505321,
    'question_id' => 100846,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  317 => 
  array (
    'id' => 505322,
    'question_id' => 100846,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  318 => 
  array (
    'id' => 505323,
    'question_id' => 100846,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  319 => 
  array (
    'id' => 505324,
    'question_id' => 100846,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  320 => 
  array (
    'id' => 505325,
    'question_id' => 100847,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  321 => 
  array (
    'id' => 505326,
    'question_id' => 100847,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  322 => 
  array (
    'id' => 505327,
    'question_id' => 100847,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  323 => 
  array (
    'id' => 505328,
    'question_id' => 100847,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  324 => 
  array (
    'id' => 505329,
    'question_id' => 100848,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  325 => 
  array (
    'id' => 505330,
    'question_id' => 100848,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  326 => 
  array (
    'id' => 505331,
    'question_id' => 100848,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  327 => 
  array (
    'id' => 505332,
    'question_id' => 100848,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  328 => 
  array (
    'id' => 505333,
    'question_id' => 100849,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  329 => 
  array (
    'id' => 505334,
    'question_id' => 100849,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  330 => 
  array (
    'id' => 505335,
    'question_id' => 100849,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  331 => 
  array (
    'id' => 505336,
    'question_id' => 100849,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  332 => 
  array (
    'id' => 505337,
    'question_id' => 100850,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  333 => 
  array (
    'id' => 505338,
    'question_id' => 100850,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  334 => 
  array (
    'id' => 505339,
    'question_id' => 100850,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  335 => 
  array (
    'id' => 505340,
    'question_id' => 100850,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  336 => 
  array (
    'id' => 505341,
    'question_id' => 100851,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  337 => 
  array (
    'id' => 505342,
    'question_id' => 100851,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  338 => 
  array (
    'id' => 505343,
    'question_id' => 100851,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  339 => 
  array (
    'id' => 505344,
    'question_id' => 100851,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  340 => 
  array (
    'id' => 505345,
    'question_id' => 100852,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  341 => 
  array (
    'id' => 505346,
    'question_id' => 100852,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  342 => 
  array (
    'id' => 505347,
    'question_id' => 100852,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  343 => 
  array (
    'id' => 505348,
    'question_id' => 100852,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  344 => 
  array (
    'id' => 505349,
    'question_id' => 100853,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  345 => 
  array (
    'id' => 505350,
    'question_id' => 100853,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  346 => 
  array (
    'id' => 505351,
    'question_id' => 100853,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  347 => 
  array (
    'id' => 505352,
    'question_id' => 100853,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  348 => 
  array (
    'id' => 505353,
    'question_id' => 100854,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  349 => 
  array (
    'id' => 505354,
    'question_id' => 100854,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  350 => 
  array (
    'id' => 505355,
    'question_id' => 100854,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  351 => 
  array (
    'id' => 505356,
    'question_id' => 100854,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  352 => 
  array (
    'id' => 505357,
    'question_id' => 100855,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  353 => 
  array (
    'id' => 505358,
    'question_id' => 100855,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  354 => 
  array (
    'id' => 505359,
    'question_id' => 100855,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  355 => 
  array (
    'id' => 505360,
    'question_id' => 100855,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  356 => 
  array (
    'id' => 505361,
    'question_id' => 100856,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  357 => 
  array (
    'id' => 505362,
    'question_id' => 100856,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  358 => 
  array (
    'id' => 505363,
    'question_id' => 100856,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  359 => 
  array (
    'id' => 505364,
    'question_id' => 100856,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  360 => 
  array (
    'id' => 505365,
    'question_id' => 100857,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  361 => 
  array (
    'id' => 505366,
    'question_id' => 100857,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  362 => 
  array (
    'id' => 505367,
    'question_id' => 100857,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  363 => 
  array (
    'id' => 505368,
    'question_id' => 100857,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  364 => 
  array (
    'id' => 505369,
    'question_id' => 100858,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  365 => 
  array (
    'id' => 505370,
    'question_id' => 100858,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  366 => 
  array (
    'id' => 505371,
    'question_id' => 100858,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  367 => 
  array (
    'id' => 505372,
    'question_id' => 100858,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  368 => 
  array (
    'id' => 505373,
    'question_id' => 100859,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  369 => 
  array (
    'id' => 505374,
    'question_id' => 100859,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  370 => 
  array (
    'id' => 505375,
    'question_id' => 100859,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  371 => 
  array (
    'id' => 505376,
    'question_id' => 100859,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  372 => 
  array (
    'id' => 505377,
    'question_id' => 100860,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  373 => 
  array (
    'id' => 505378,
    'question_id' => 100860,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  374 => 
  array (
    'id' => 505379,
    'question_id' => 100860,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  375 => 
  array (
    'id' => 505380,
    'question_id' => 100860,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  376 => 
  array (
    'id' => 505381,
    'question_id' => 100861,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  377 => 
  array (
    'id' => 505382,
    'question_id' => 100861,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  378 => 
  array (
    'id' => 505383,
    'question_id' => 100861,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  379 => 
  array (
    'id' => 505384,
    'question_id' => 100861,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  380 => 
  array (
    'id' => 505385,
    'question_id' => 100862,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  381 => 
  array (
    'id' => 505386,
    'question_id' => 100862,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  382 => 
  array (
    'id' => 505387,
    'question_id' => 100862,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  383 => 
  array (
    'id' => 505388,
    'question_id' => 100862,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  384 => 
  array (
    'id' => 505389,
    'question_id' => 100863,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  385 => 
  array (
    'id' => 505390,
    'question_id' => 100863,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  386 => 
  array (
    'id' => 505391,
    'question_id' => 100863,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  387 => 
  array (
    'id' => 505392,
    'question_id' => 100863,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  388 => 
  array (
    'id' => 505393,
    'question_id' => 100864,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  389 => 
  array (
    'id' => 505394,
    'question_id' => 100864,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  390 => 
  array (
    'id' => 505395,
    'question_id' => 100864,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  391 => 
  array (
    'id' => 505396,
    'question_id' => 100864,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  392 => 
  array (
    'id' => 505397,
    'question_id' => 100865,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  393 => 
  array (
    'id' => 505398,
    'question_id' => 100865,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  394 => 
  array (
    'id' => 505399,
    'question_id' => 100865,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  395 => 
  array (
    'id' => 505400,
    'question_id' => 100865,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  396 => 
  array (
    'id' => 505401,
    'question_id' => 100866,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  397 => 
  array (
    'id' => 505402,
    'question_id' => 100866,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  398 => 
  array (
    'id' => 505403,
    'question_id' => 100866,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  399 => 
  array (
    'id' => 505404,
    'question_id' => 100866,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
);
        foreach ($options as $data) { QuestionOption::updateOrCreate(['id' => $data['id']], $data); }

        $options = array (
  0 => 
  array (
    'id' => 502113,
    'question_id' => 100262,
    'option_text' => 'Processing routine transactions',
    'is_correct' => false,
  ),
  1 => 
  array (
    'id' => 502114,
    'question_id' => 100262,
    'option_text' => 'Strictly managing hardware',
    'is_correct' => false,
  ),
  2 => 
  array (
    'id' => 502115,
    'question_id' => 100262,
    'option_text' => 'Support for semi-structured decision making',
    'is_correct' => true,
  ),
  3 => 
  array (
    'id' => 502116,
    'question_id' => 100262,
    'option_text' => 'Maintaining physical security',
    'is_correct' => false,
  ),
  4 => 
  array (
    'id' => 502117,
    'question_id' => 100263,
    'option_text' => 'Flowchart',
    'is_correct' => false,
  ),
  5 => 
  array (
    'id' => 502118,
    'question_id' => 100263,
    'option_text' => 'Data Modeling',
    'is_correct' => true,
  ),
  6 => 
  array (
    'id' => 502119,
    'question_id' => 100263,
    'option_text' => 'Gantt Chart',
    'is_correct' => false,
  ),
  7 => 
  array (
    'id' => 502120,
    'question_id' => 100263,
    'option_text' => 'Context Diagram',
    'is_correct' => false,
  ),
  8 => 
  array (
    'id' => 502121,
    'question_id' => 100264,
    'option_text' => 'Business Process Reengineering',
    'is_correct' => true,
  ),
  9 => 
  array (
    'id' => 502122,
    'question_id' => 100264,
    'option_text' => 'Continuous Improvement',
    'is_correct' => false,
  ),
  10 => 
  array (
    'id' => 502123,
    'question_id' => 100264,
    'option_text' => 'Total Quality Management',
    'is_correct' => false,
  ),
  11 => 
  array (
    'id' => 502124,
    'question_id' => 100264,
    'option_text' => 'System Maintenance',
    'is_correct' => false,
  ),
  12 => 
  array (
    'id' => 502125,
    'question_id' => 100265,
    'option_text' => 'Foreign Key',
    'is_correct' => false,
  ),
  13 => 
  array (
    'id' => 502126,
    'question_id' => 100265,
    'option_text' => 'Candidate Key',
    'is_correct' => false,
  ),
  14 => 
  array (
    'id' => 502127,
    'question_id' => 100265,
    'option_text' => 'Index',
    'is_correct' => false,
  ),
  15 => 
  array (
    'id' => 502128,
    'question_id' => 100265,
    'option_text' => 'Primary Key',
    'is_correct' => true,
  ),
  16 => 
  array (
    'id' => 502129,
    'question_id' => 100266,
    'option_text' => 'Debugging',
    'is_correct' => false,
  ),
  17 => 
  array (
    'id' => 502130,
    'question_id' => 100266,
    'option_text' => 'Programming',
    'is_correct' => true,
  ),
  18 => 
  array (
    'id' => 502131,
    'question_id' => 100266,
    'option_text' => 'Networking',
    'is_correct' => false,
  ),
  19 => 
  array (
    'id' => 502132,
    'question_id' => 100266,
    'option_text' => 'Database Admin',
    'is_correct' => false,
  ),
  20 => 
  array (
    'id' => 502133,
    'question_id' => 100267,
    'option_text' => 'CRM',
    'is_correct' => false,
  ),
  21 => 
  array (
    'id' => 502134,
    'question_id' => 100267,
    'option_text' => 'SCM',
    'is_correct' => false,
  ),
  22 => 
  array (
    'id' => 502135,
    'question_id' => 100267,
    'option_text' => 'ERP',
    'is_correct' => true,
  ),
  23 => 
  array (
    'id' => 502136,
    'question_id' => 100267,
    'option_text' => 'DSS',
    'is_correct' => false,
  ),
  24 => 
  array (
    'id' => 502137,
    'question_id' => 100268,
    'option_text' => 'C2C',
    'is_correct' => true,
  ),
  25 => 
  array (
    'id' => 502138,
    'question_id' => 100268,
    'option_text' => 'B2B',
    'is_correct' => false,
  ),
  26 => 
  array (
    'id' => 502139,
    'question_id' => 100268,
    'option_text' => 'B2C',
    'is_correct' => false,
  ),
  27 => 
  array (
    'id' => 502140,
    'question_id' => 100268,
    'option_text' => 'G2B',
    'is_correct' => false,
  ),
  28 => 
  array (
    'id' => 502141,
    'question_id' => 100269,
    'option_text' => 'Design',
    'is_correct' => false,
  ),
  29 => 
  array (
    'id' => 502142,
    'question_id' => 100269,
    'option_text' => 'Implementation',
    'is_correct' => false,
  ),
  30 => 
  array (
    'id' => 502143,
    'question_id' => 100269,
    'option_text' => 'Testing',
    'is_correct' => false,
  ),
  31 => 
  array (
    'id' => 502144,
    'question_id' => 100269,
    'option_text' => 'Analysis',
    'is_correct' => true,
  ),
  32 => 
  array (
    'id' => 502145,
    'question_id' => 100270,
    'option_text' => 'To speed up the internet',
    'is_correct' => false,
  ),
  33 => 
  array (
    'id' => 502146,
    'question_id' => 100270,
    'option_text' => 'To prevent unauthorized access',
    'is_correct' => true,
  ),
  34 => 
  array (
    'id' => 502147,
    'question_id' => 100270,
    'option_text' => 'To store backups',
    'is_correct' => false,
  ),
  35 => 
  array (
    'id' => 502148,
    'question_id' => 100270,
    'option_text' => 'To create web pages',
    'is_correct' => false,
  ),
  36 => 
  array (
    'id' => 502149,
    'question_id' => 100271,
    'option_text' => 'Software',
    'is_correct' => false,
  ),
  37 => 
  array (
    'id' => 502150,
    'question_id' => 100271,
    'option_text' => 'Liveware',
    'is_correct' => false,
  ),
  38 => 
  array (
    'id' => 502151,
    'question_id' => 100271,
    'option_text' => 'Hardware',
    'is_correct' => true,
  ),
  39 => 
  array (
    'id' => 502152,
    'question_id' => 100271,
    'option_text' => 'Firmware',
    'is_correct' => false,
  ),
  40 => 
  array (
    'id' => 502153,
    'question_id' => 100272,
    'option_text' => 'Budgeting for hardware',
    'is_correct' => false,
  ),
  41 => 
  array (
    'id' => 502154,
    'question_id' => 100272,
    'option_text' => 'Scheduling and tracking project tasks',
    'is_correct' => true,
  ),
  42 => 
  array (
    'id' => 502155,
    'question_id' => 100272,
    'option_text' => 'Writing source code',
    'is_correct' => false,
  ),
  43 => 
  array (
    'id' => 502156,
    'question_id' => 100272,
    'option_text' => 'Interviewing stakeholders',
    'is_correct' => false,
  ),
  44 => 
  array (
    'id' => 502157,
    'question_id' => 100273,
    'option_text' => 'Waterfall Model',
    'is_correct' => false,
  ),
  45 => 
  array (
    'id' => 502158,
    'question_id' => 100273,
    'option_text' => 'V-Model',
    'is_correct' => false,
  ),
  46 => 
  array (
    'id' => 502159,
    'question_id' => 100273,
    'option_text' => 'Spiral Model',
    'is_correct' => true,
  ),
  47 => 
  array (
    'id' => 502160,
    'question_id' => 100273,
    'option_text' => 'Prototyping',
    'is_correct' => false,
  ),
  48 => 
  array (
    'id' => 502161,
    'question_id' => 100274,
    'option_text' => 'Differentiation',
    'is_correct' => true,
  ),
  49 => 
  array (
    'id' => 502162,
    'question_id' => 100274,
    'option_text' => 'Cost Leadership',
    'is_correct' => false,
  ),
  50 => 
  array (
    'id' => 502163,
    'question_id' => 100274,
    'option_text' => 'Focus Strategy',
    'is_correct' => false,
  ),
  51 => 
  array (
    'id' => 502164,
    'question_id' => 100274,
    'option_text' => 'Market Penetration',
    'is_correct' => false,
  ),
  52 => 
  array (
    'id' => 502165,
    'question_id' => 100275,
    'option_text' => 'Increasing employee salaries',
    'is_correct' => false,
  ),
  53 => 
  array (
    'id' => 502166,
    'question_id' => 100275,
    'option_text' => 'Managing internal office politics',
    'is_correct' => false,
  ),
  54 => 
  array (
    'id' => 502167,
    'question_id' => 100275,
    'option_text' => 'Generating website traffic',
    'is_correct' => false,
  ),
  55 => 
  array (
    'id' => 502168,
    'question_id' => 100275,
    'option_text' => 'Optimizing the flow of materials and information',
    'is_correct' => true,
  ),
  56 => 
  array (
    'id' => 502169,
    'question_id' => 100276,
    'option_text' => 'Alpha Testing',
    'is_correct' => false,
  ),
  57 => 
  array (
    'id' => 502170,
    'question_id' => 100276,
    'option_text' => 'Beta Testing',
    'is_correct' => true,
  ),
  58 => 
  array (
    'id' => 502171,
    'question_id' => 100276,
    'option_text' => 'Unit Testing',
    'is_correct' => false,
  ),
  59 => 
  array (
    'id' => 502172,
    'question_id' => 100276,
    'option_text' => 'White-box Testing',
    'is_correct' => false,
  ),
  60 => 
  array (
    'id' => 502173,
    'question_id' => 100277,
    'option_text' => 'Ensuring data is not altered unauthorized',
    'is_correct' => true,
  ),
  61 => 
  array (
    'id' => 502174,
    'question_id' => 100277,
    'option_text' => 'Restricting data to authorized users only',
    'is_correct' => false,
  ),
  62 => 
  array (
    'id' => 502175,
    'question_id' => 100277,
    'option_text' => 'Guaranteeing system uptime',
    'is_correct' => false,
  ),
  63 => 
  array (
    'id' => 502176,
    'question_id' => 100277,
    'option_text' => 'Selling data to third parties',
    'is_correct' => false,
  ),
  64 => 
  array (
    'id' => 502177,
    'question_id' => 100278,
    'option_text' => 'One-to-One',
    'is_correct' => false,
  ),
  65 => 
  array (
    'id' => 502178,
    'question_id' => 100278,
    'option_text' => 'Many-to-Many',
    'is_correct' => false,
  ),
  66 => 
  array (
    'id' => 502179,
    'question_id' => 100278,
    'option_text' => 'One-to-Many',
    'is_correct' => true,
  ),
  67 => 
  array (
    'id' => 502180,
    'question_id' => 100278,
    'option_text' => 'Zero-to-Many',
    'is_correct' => false,
  ),
  68 => 
  array (
    'id' => 502181,
    'question_id' => 100279,
    'option_text' => 'Operational Staff',
    'is_correct' => false,
  ),
  69 => 
  array (
    'id' => 502182,
    'question_id' => 100279,
    'option_text' => 'First-line Supervisors',
    'is_correct' => false,
  ),
  70 => 
  array (
    'id' => 502183,
    'question_id' => 100279,
    'option_text' => 'Middle Management',
    'is_correct' => false,
  ),
  71 => 
  array (
    'id' => 502184,
    'question_id' => 100279,
    'option_text' => 'Senior Executives',
    'is_correct' => true,
  ),
  72 => 
  array (
    'id' => 502185,
    'question_id' => 100280,
    'option_text' => 'System Conversion',
    'is_correct' => true,
  ),
  73 => 
  array (
    'id' => 502186,
    'question_id' => 100280,
    'option_text' => 'System Testing',
    'is_correct' => false,
  ),
  74 => 
  array (
    'id' => 502187,
    'question_id' => 100280,
    'option_text' => 'System Analysis',
    'is_correct' => false,
  ),
  75 => 
  array (
    'id' => 502188,
    'question_id' => 100280,
    'option_text' => 'System Design',
    'is_correct' => false,
  ),
  76 => 
  array (
    'id' => 502189,
    'question_id' => 100281,
    'option_text' => 'Key Process Integration',
    'is_correct' => false,
  ),
  77 => 
  array (
    'id' => 502190,
    'question_id' => 100281,
    'option_text' => 'Key Performance Indicator',
    'is_correct' => true,
  ),
  78 => 
  array (
    'id' => 502191,
    'question_id' => 100281,
    'option_text' => 'Knowledge Processing Index',
    'is_correct' => false,
  ),
  79 => 
  array (
    'id' => 502192,
    'question_id' => 100281,
    'option_text' => 'Key Personnel Inventory',
    'is_correct' => false,
  ),
  80 => 
  array (
    'id' => 502193,
    'question_id' => 100282,
    'option_text' => 'Intelligence',
    'is_correct' => false,
  ),
  81 => 
  array (
    'id' => 502194,
    'question_id' => 100282,
    'option_text' => 'Design',
    'is_correct' => true,
  ),
  82 => 
  array (
    'id' => 502195,
    'question_id' => 100282,
    'option_text' => 'Choice',
    'is_correct' => false,
  ),
  83 => 
  array (
    'id' => 502196,
    'question_id' => 100282,
    'option_text' => 'Implementation',
    'is_correct' => false,
  ),
  84 => 
  array (
    'id' => 502197,
    'question_id' => 100283,
    'option_text' => 'Parallel Conversion',
    'is_correct' => false,
  ),
  85 => 
  array (
    'id' => 502198,
    'question_id' => 100283,
    'option_text' => 'Phased Conversion',
    'is_correct' => false,
  ),
  86 => 
  array (
    'id' => 502199,
    'question_id' => 100283,
    'option_text' => 'Pilot Conversion',
    'is_correct' => false,
  ),
  87 => 
  array (
    'id' => 502200,
    'question_id' => 100283,
    'option_text' => 'Direct Cutover',
    'is_correct' => true,
  ),
  88 => 
  array (
    'id' => 502201,
    'question_id' => 100284,
    'option_text' => 'Foreign Keys',
    'is_correct' => true,
  ),
  89 => 
  array (
    'id' => 502202,
    'question_id' => 100284,
    'option_text' => 'Indexes',
    'is_correct' => false,
  ),
  90 => 
  array (
    'id' => 502203,
    'question_id' => 100284,
    'option_text' => 'Data Types',
    'is_correct' => false,
  ),
  91 => 
  array (
    'id' => 502204,
    'question_id' => 100284,
    'option_text' => 'Triggers',
    'is_correct' => false,
  ),
  92 => 
  array (
    'id' => 502205,
    'question_id' => 100285,
    'option_text' => 'Low cost',
    'is_correct' => false,
  ),
  93 => 
  array (
    'id' => 502206,
    'question_id' => 100285,
    'option_text' => 'Shortest development time',
    'is_correct' => false,
  ),
  94 => 
  array (
    'id' => 502207,
    'question_id' => 100285,
    'option_text' => 'Early user involvement and feedback',
    'is_correct' => true,
  ),
  95 => 
  array (
    'id' => 502208,
    'question_id' => 100285,
    'option_text' => 'Elimination of all documentation',
    'is_correct' => false,
  ),
  96 => 
  array (
    'id' => 502233,
    'question_id' => 100286,
    'option_text' => 'To link two tables together',
    'is_correct' => true,
  ),
  97 => 
  array (
    'id' => 502234,
    'question_id' => 100286,
    'option_text' => 'To encrypt sensitive data',
    'is_correct' => false,
  ),
  98 => 
  array (
    'id' => 502235,
    'question_id' => 100286,
    'option_text' => 'To speed up data entry',
    'is_correct' => false,
  ),
  99 => 
  array (
    'id' => 502236,
    'question_id' => 100286,
    'option_text' => 'To delete duplicate rows',
    'is_correct' => false,
  ),
  100 => 
  array (
    'id' => 502237,
    'question_id' => 100287,
    'option_text' => 'SaaS',
    'is_correct' => false,
  ),
  101 => 
  array (
    'id' => 502238,
    'question_id' => 100287,
    'option_text' => 'PaaS',
    'is_correct' => false,
  ),
  102 => 
  array (
    'id' => 502239,
    'question_id' => 100287,
    'option_text' => 'IaaS',
    'is_correct' => true,
  ),
  103 => 
  array (
    'id' => 502240,
    'question_id' => 100287,
    'option_text' => 'DaaS',
    'is_correct' => false,
  ),
  104 => 
  array (
    'id' => 502241,
    'question_id' => 100288,
    'option_text' => 'Have unlimited time to decide',
    'is_correct' => false,
  ),
  105 => 
  array (
    'id' => 502242,
    'question_id' => 100288,
    'option_text' => 'Make decisions with limited information and capacity',
    'is_correct' => true,
  ),
  106 => 
  array (
    'id' => 502243,
    'question_id' => 100288,
    'option_text' => 'Always find the perfect solution',
    'is_correct' => false,
  ),
  107 => 
  array (
    'id' => 502244,
    'question_id' => 100288,
    'option_text' => 'Ignore all previous data',
    'is_correct' => false,
  ),
  108 => 
  array (
    'id' => 502245,
    'question_id' => 100289,
    'option_text' => 'Waterfall',
    'is_correct' => false,
  ),
  109 => 
  array (
    'id' => 502246,
    'question_id' => 100289,
    'option_text' => 'V-Model',
    'is_correct' => false,
  ),
  110 => 
  array (
    'id' => 502247,
    'question_id' => 100289,
    'option_text' => 'Big Bang',
    'is_correct' => false,
  ),
  111 => 
  array (
    'id' => 502248,
    'question_id' => 100289,
    'option_text' => 'Agile/Scrum',
    'is_correct' => true,
  ),
  112 => 
  array (
    'id' => 502249,
    'question_id' => 100290,
    'option_text' => 'Social media posts',
    'is_correct' => true,
  ),
  113 => 
  array (
    'id' => 502250,
    'question_id' => 100290,
    'option_text' => 'SQL Tables',
    'is_correct' => false,
  ),
  114 => 
  array (
    'id' => 502251,
    'question_id' => 100290,
    'option_text' => 'Spreadsheet columns',
    'is_correct' => false,
  ),
  115 => 
  array (
    'id' => 502252,
    'question_id' => 100290,
    'option_text' => 'CSV files',
    'is_correct' => false,
  ),
  116 => 
  array (
    'id' => 502253,
    'question_id' => 100291,
    'option_text' => 'The time spent on lunch breaks',
    'is_correct' => false,
  ),
  117 => 
  array (
    'id' => 502254,
    'question_id' => 100291,
    'option_text' => 'The total duration of the project',
    'is_correct' => false,
  ),
  118 => 
  array (
    'id' => 502255,
    'question_id' => 100291,
    'option_text' => 'The amount of time a task can be delayed without affecting the end date',
    'is_correct' => true,
  ),
  119 => 
  array (
    'id' => 502256,
    'question_id' => 100291,
    'option_text' => 'The time taken to fix hardware',
    'is_correct' => false,
  ),
  120 => 
  array (
    'id' => 502257,
    'question_id' => 100292,
    'option_text' => 'Good Input, Great Output',
    'is_correct' => false,
  ),
  121 => 
  array (
    'id' => 502258,
    'question_id' => 100292,
    'option_text' => 'Garbage In, Garbage Out',
    'is_correct' => true,
  ),
  122 => 
  array (
    'id' => 502259,
    'question_id' => 100292,
    'option_text' => 'Global Input, Global Output',
    'is_correct' => false,
  ),
  123 => 
  array (
    'id' => 502260,
    'question_id' => 100292,
    'option_text' => 'General Input, General Output',
    'is_correct' => false,
  ),
  124 => 
  array (
    'id' => 502261,
    'question_id' => 100293,
    'option_text' => 'Adding new features to a system',
    'is_correct' => false,
  ),
  125 => 
  array (
    'id' => 502262,
    'question_id' => 100293,
    'option_text' => 'Deleting the entire database',
    'is_correct' => false,
  ),
  126 => 
  array (
    'id' => 502263,
    'question_id' => 100293,
    'option_text' => 'Translating code into another language',
    'is_correct' => false,
  ),
  127 => 
  array (
    'id' => 502264,
    'question_id' => 100293,
    'option_text' => 'Restructuring code to improve internal quality',
    'is_correct' => true,
  ),
  128 => 
  array (
    'id' => 502265,
    'question_id' => 100294,
    'option_text' => 'SMTP',
    'is_correct' => true,
  ),
  129 => 
  array (
    'id' => 502266,
    'question_id' => 100294,
    'option_text' => 'HTTP',
    'is_correct' => false,
  ),
  130 => 
  array (
    'id' => 502267,
    'question_id' => 100294,
    'option_text' => 'FTP',
    'is_correct' => false,
  ),
  131 => 
  array (
    'id' => 502268,
    'question_id' => 100294,
    'option_text' => 'SNMP',
    'is_correct' => false,
  ),
  132 => 
  array (
    'id' => 502269,
    'question_id' => 100295,
    'option_text' => 'Fixing broken PCs',
    'is_correct' => false,
  ),
  133 => 
  array (
    'id' => 502270,
    'question_id' => 100295,
    'option_text' => 'Developing mobile apps',
    'is_correct' => false,
  ),
  134 => 
  array (
    'id' => 502271,
    'question_id' => 100295,
    'option_text' => 'Aligning IT strategy with business goals',
    'is_correct' => true,
  ),
  135 => 
  array (
    'id' => 502272,
    'question_id' => 100295,
    'option_text' => 'Managing the marketing budget',
    'is_correct' => false,
  ),
  136 => 
  array (
    'id' => 502273,
    'question_id' => 100296,
    'option_text' => 'Knowledge Base',
    'is_correct' => true,
  ),
  137 => 
  array (
    'id' => 502274,
    'question_id' => 100296,
    'option_text' => 'Inference Engine',
    'is_correct' => false,
  ),
  138 => 
  array (
    'id' => 502275,
    'question_id' => 100296,
    'option_text' => 'User Interface',
    'is_correct' => false,
  ),
  139 => 
  array (
    'id' => 502276,
    'question_id' => 100296,
    'option_text' => 'Input Device',
    'is_correct' => false,
  ),
  140 => 
  array (
    'id' => 502277,
    'question_id' => 100297,
    'option_text' => 'Encryption',
    'is_correct' => false,
  ),
  141 => 
  array (
    'id' => 502278,
    'question_id' => 100297,
    'option_text' => 'Normalization',
    'is_correct' => true,
  ),
  142 => 
  array (
    'id' => 502279,
    'question_id' => 100297,
    'option_text' => 'Indexing',
    'is_correct' => false,
  ),
  143 => 
  array (
    'id' => 502280,
    'question_id' => 100297,
    'option_text' => 'Virtualization',
    'is_correct' => false,
  ),
  144 => 
  array (
    'id' => 502313,
    'question_id' => 100298,
    'option_text' => 'Data Independence',
    'is_correct' => true,
  ),
  145 => 
  array (
    'id' => 502314,
    'question_id' => 100298,
    'option_text' => 'Data Redundancy',
    'is_correct' => false,
  ),
  146 => 
  array (
    'id' => 502315,
    'question_id' => 100298,
    'option_text' => 'Data Encryption',
    'is_correct' => false,
  ),
  147 => 
  array (
    'id' => 502316,
    'question_id' => 100298,
    'option_text' => 'Data Sorting',
    'is_correct' => false,
  ),
  148 => 
  array (
    'id' => 502317,
    'question_id' => 100299,
    'option_text' => 'The Golden Rule',
    'is_correct' => false,
  ),
  149 => 
  array (
    'id' => 502318,
    'question_id' => 100299,
    'option_text' => 'Risk Aversion Principle',
    'is_correct' => true,
  ),
  150 => 
  array (
    'id' => 502319,
    'question_id' => 100299,
    'option_text' => 'Utilitarian Principle',
    'is_correct' => false,
  ),
  151 => 
  array (
    'id' => 502320,
    'question_id' => 100299,
    'option_text' => 'Immanuel Kant’s Categorical Imperative',
    'is_correct' => false,
  ),
  152 => 
  array (
    'id' => 502321,
    'question_id' => 100300,
    'option_text' => 'B2B',
    'is_correct' => false,
  ),
  153 => 
  array (
    'id' => 502322,
    'question_id' => 100300,
    'option_text' => 'C2C',
    'is_correct' => false,
  ),
  154 => 
  array (
    'id' => 502323,
    'question_id' => 100300,
    'option_text' => 'B2C',
    'is_correct' => true,
  ),
  155 => 
  array (
    'id' => 502324,
    'question_id' => 100300,
    'option_text' => 'G2B',
    'is_correct' => false,
  ),
  156 => 
  array (
    'id' => 502325,
    'question_id' => 100301,
    'option_text' => 'User Manual',
    'is_correct' => false,
  ),
  157 => 
  array (
    'id' => 502326,
    'question_id' => 100301,
    'option_text' => 'Training Material',
    'is_correct' => false,
  ),
  158 => 
  array (
    'id' => 502327,
    'question_id' => 100301,
    'option_text' => 'Marketing Brochure',
    'is_correct' => false,
  ),
  159 => 
  array (
    'id' => 502328,
    'question_id' => 100301,
    'option_text' => 'System Documentation',
    'is_correct' => true,
  ),
  160 => 
  array (
    'id' => 502329,
    'question_id' => 100302,
    'option_text' => 'The delay in data transmission',
    'is_correct' => true,
  ),
  161 => 
  array (
    'id' => 502330,
    'question_id' => 100302,
    'option_text' => 'Total bandwidth available',
    'is_correct' => false,
  ),
  162 => 
  array (
    'id' => 502331,
    'question_id' => 100302,
    'option_text' => 'Number of users on the network',
    'is_correct' => false,
  ),
  163 => 
  array (
    'id' => 502332,
    'question_id' => 100302,
    'option_text' => 'Physical length of the cable',
    'is_correct' => false,
  ),
  164 => 
  array (
    'id' => 502333,
    'question_id' => 100303,
    'option_text' => 'Grid Computing',
    'is_correct' => false,
  ),
  165 => 
  array (
    'id' => 502334,
    'question_id' => 100303,
    'option_text' => 'Cloud Computing',
    'is_correct' => true,
  ),
  166 => 
  array (
    'id' => 502335,
    'question_id' => 100303,
    'option_text' => 'Edge Computing',
    'is_correct' => false,
  ),
  167 => 
  array (
    'id' => 502336,
    'question_id' => 100303,
    'option_text' => 'Local Area Networking',
    'is_correct' => false,
  ),
  168 => 
  array (
    'id' => 502337,
    'question_id' => 100304,
    'option_text' => 'DELETE TABLE',
    'is_correct' => false,
  ),
  169 => 
  array (
    'id' => 502338,
    'question_id' => 100304,
    'option_text' => 'DROP TABLE',
    'is_correct' => false,
  ),
  170 => 
  array (
    'id' => 502339,
    'question_id' => 100304,
    'option_text' => 'TRUNCATE TABLE',
    'is_correct' => true,
  ),
  171 => 
  array (
    'id' => 502340,
    'question_id' => 100304,
    'option_text' => 'REMOVE TABLE',
    'is_correct' => false,
  ),
  172 => 
  array (
    'id' => 502341,
    'question_id' => 100305,
    'option_text' => 'Milestones',
    'is_correct' => false,
  ),
  173 => 
  array (
    'id' => 502342,
    'question_id' => 100305,
    'option_text' => 'Critical Paths',
    'is_correct' => false,
  ),
  174 => 
  array (
    'id' => 502343,
    'question_id' => 100305,
    'option_text' => 'Summary Tasks',
    'is_correct' => false,
  ),
  175 => 
  array (
    'id' => 502344,
    'question_id' => 100305,
    'option_text' => 'Work Packages',
    'is_correct' => true,
  ),
  176 => 
  array (
    'id' => 502345,
    'question_id' => 100306,
    'option_text' => 'Prototyping',
    'is_correct' => true,
  ),
  177 => 
  array (
    'id' => 502346,
    'question_id' => 100306,
    'option_text' => 'Waterfall',
    'is_correct' => false,
  ),
  178 => 
  array (
    'id' => 502347,
    'question_id' => 100306,
    'option_text' => 'Direct Cutover',
    'is_correct' => false,
  ),
  179 => 
  array (
    'id' => 502348,
    'question_id' => 100306,
    'option_text' => 'Outsourcing',
    'is_correct' => false,
  ),
  180 => 
  array (
    'id' => 502349,
    'question_id' => 100307,
    'option_text' => 'Routing data packets',
    'is_correct' => false,
  ),
  181 => 
  array (
    'id' => 502350,
    'question_id' => 100307,
    'option_text' => 'Assigning IP addresses automatically',
    'is_correct' => true,
  ),
  182 => 
  array (
    'id' => 502351,
    'question_id' => 100307,
    'option_text' => 'Resolving domain names to IPs',
    'is_correct' => false,
  ),
  183 => 
  array (
    'id' => 502352,
    'question_id' => 100307,
    'option_text' => 'Filtering malicious traffic',
    'is_correct' => false,
  ),
  184 => 
  array (
    'id' => 502353,
    'question_id' => 100308,
    'option_text' => 'Intellectual Property',
    'is_correct' => true,
  ),
  185 => 
  array (
    'id' => 502354,
    'question_id' => 100308,
    'option_text' => 'Data Privacy',
    'is_correct' => false,
  ),
  186 => 
  array (
    'id' => 502355,
    'question_id' => 100308,
    'option_text' => 'Accessibility',
    'is_correct' => false,
  ),
  187 => 
  array (
    'id' => 502356,
    'question_id' => 100308,
    'option_text' => 'Accountability',
    'is_correct' => false,
  ),
  188 => 
  array (
    'id' => 502357,
    'question_id' => 100309,
    'option_text' => 'Human Resource Management',
    'is_correct' => false,
  ),
  189 => 
  array (
    'id' => 502358,
    'question_id' => 100309,
    'option_text' => 'Communication Management',
    'is_correct' => false,
  ),
  190 => 
  array (
    'id' => 502359,
    'question_id' => 100309,
    'option_text' => 'Procurement Management',
    'is_correct' => true,
  ),
  191 => 
  array (
    'id' => 502360,
    'question_id' => 100309,
    'option_text' => 'Quality Management',
    'is_correct' => false,
  ),
  192 => 
  array (
    'id' => 502361,
    'question_id' => 100310,
    'option_text' => 'TPS',
    'is_correct' => false,
  ),
  193 => 
  array (
    'id' => 502362,
    'question_id' => 100310,
    'option_text' => 'ESS',
    'is_correct' => true,
  ),
  194 => 
  array (
    'id' => 502363,
    'question_id' => 100310,
    'option_text' => 'MIS',
    'is_correct' => false,
  ),
  195 => 
  array (
    'id' => 502364,
    'question_id' => 100310,
    'option_text' => 'OAS',
    'is_correct' => false,
  ),
  196 => 
  array (
    'id' => 502365,
    'question_id' => 100311,
    'option_text' => 'Data Mining',
    'is_correct' => false,
  ),
  197 => 
  array (
    'id' => 502366,
    'question_id' => 100311,
    'option_text' => 'Data Compression',
    'is_correct' => false,
  ),
  198 => 
  array (
    'id' => 502367,
    'question_id' => 100311,
    'option_text' => 'Data Redundancy',
    'is_correct' => false,
  ),
  199 => 
  array (
    'id' => 502368,
    'question_id' => 100311,
    'option_text' => 'Encryption',
    'is_correct' => true,
  ),
  200 => 
  array (
    'id' => 502369,
    'question_id' => 100312,
    'option_text' => 'Mathematical and Analytical Models',
    'is_correct' => true,
  ),
  201 => 
  array (
    'id' => 502370,
    'question_id' => 100312,
    'option_text' => 'Simple text editors',
    'is_correct' => false,
  ),
  202 => 
  array (
    'id' => 502371,
    'question_id' => 100312,
    'option_text' => 'Physical filing cabinets',
    'is_correct' => false,
  ),
  203 => 
  array (
    'id' => 502372,
    'question_id' => 100312,
    'option_text' => 'Manual calculators',
    'is_correct' => false,
  ),
  204 => 
  array (
    'id' => 502373,
    'question_id' => 100313,
    'option_text' => 'Before the requirements are defined',
    'is_correct' => false,
  ),
  205 => 
  array (
    'id' => 502374,
    'question_id' => 100313,
    'option_text' => 'During the requirements analysis',
    'is_correct' => false,
  ),
  206 => 
  array (
    'id' => 502375,
    'question_id' => 100313,
    'option_text' => 'After the coding phase is finished',
    'is_correct' => true,
  ),
  207 => 
  array (
    'id' => 502376,
    'question_id' => 100313,
    'option_text' => 'After the system is retired',
    'is_correct' => false,
  ),
  208 => 
  array (
    'id' => 502393,
    'question_id' => 100314,
    'option_text' => 'Unit Testing',
    'is_correct' => false,
  ),
  209 => 
  array (
    'id' => 502394,
    'question_id' => 100314,
    'option_text' => 'Integration Testing',
    'is_correct' => true,
  ),
  210 => 
  array (
    'id' => 502395,
    'question_id' => 100314,
    'option_text' => 'System Testing',
    'is_correct' => false,
  ),
  211 => 
  array (
    'id' => 502396,
    'question_id' => 100314,
    'option_text' => 'Acceptance Testing',
    'is_correct' => false,
  ),
  212 => 
  array (
    'id' => 502397,
    'question_id' => 100315,
    'option_text' => 'IaaS',
    'is_correct' => false,
  ),
  213 => 
  array (
    'id' => 502398,
    'question_id' => 100315,
    'option_text' => 'SaaS',
    'is_correct' => false,
  ),
  214 => 
  array (
    'id' => 502399,
    'question_id' => 100315,
    'option_text' => 'PaaS',
    'is_correct' => true,
  ),
  215 => 
  array (
    'id' => 502400,
    'question_id' => 100315,
    'option_text' => 'BaaS',
    'is_correct' => false,
  ),
  216 => 
  array (
    'id' => 502401,
    'question_id' => 100316,
    'option_text' => 'The perceived functional properties of an object',
    'is_correct' => true,
  ),
  217 => 
  array (
    'id' => 502402,
    'question_id' => 100316,
    'option_text' => 'The cost of the software license',
    'is_correct' => false,
  ),
  218 => 
  array (
    'id' => 502403,
    'question_id' => 100316,
    'option_text' => 'The speed of the processor',
    'is_correct' => false,
  ),
  219 => 
  array (
    'id' => 502404,
    'question_id' => 100316,
    'option_text' => 'The number of users on a system',
    'is_correct' => false,
  ),
  220 => 
  array (
    'id' => 502405,
    'question_id' => 100317,
    'option_text' => 'Checkpointing',
    'is_correct' => false,
  ),
  221 => 
  array (
    'id' => 502406,
    'question_id' => 100317,
    'option_text' => 'Shadow Paging',
    'is_correct' => false,
  ),
  222 => 
  array (
    'id' => 502407,
    'question_id' => 100317,
    'option_text' => 'Commit',
    'is_correct' => false,
  ),
  223 => 
  array (
    'id' => 502408,
    'question_id' => 100317,
    'option_text' => 'Rollback',
    'is_correct' => true,
  ),
  224 => 
  array (
    'id' => 502409,
    'question_id' => 100318,
    'option_text' => 'Calculate the project budget',
    'is_correct' => false,
  ),
  225 => 
  array (
    'id' => 502410,
    'question_id' => 100318,
    'option_text' => 'Monitor project schedule and progress',
    'is_correct' => true,
  ),
  226 => 
  array (
    'id' => 502411,
    'question_id' => 100318,
    'option_text' => 'Identify security vulnerabilities',
    'is_correct' => false,
  ),
  227 => 
  array (
    'id' => 502412,
    'question_id' => 100318,
    'option_text' => 'Write the system code',
    'is_correct' => false,
  ),
  228 => 
  array (
    'id' => 502413,
    'question_id' => 100319,
    'option_text' => 'Verification',
    'is_correct' => false,
  ),
  229 => 
  array (
    'id' => 502414,
    'question_id' => 100319,
    'option_text' => 'Unit Testing',
    'is_correct' => false,
  ),
  230 => 
  array (
    'id' => 502415,
    'question_id' => 100319,
    'option_text' => 'Validation',
    'is_correct' => true,
  ),
  231 => 
  array (
    'id' => 502416,
    'question_id' => 100319,
    'option_text' => 'Black-box testing',
    'is_correct' => false,
  ),
  232 => 
  array (
    'id' => 502417,
    'question_id' => 100320,
    'option_text' => 'Volume, Velocity, and Variety',
    'is_correct' => true,
  ),
  233 => 
  array (
    'id' => 502418,
    'question_id' => 100320,
    'option_text' => 'Virtualization, Vision, and Value',
    'is_correct' => false,
  ),
  234 => 
  array (
    'id' => 502419,
    'question_id' => 100320,
    'option_text' => 'Vulnerability, Virus, and Validity',
    'is_correct' => false,
  ),
  235 => 
  array (
    'id' => 502420,
    'question_id' => 100320,
    'option_text' => 'Vector, Version, and View',
    'is_correct' => false,
  ),
  236 => 
  array (
    'id' => 502421,
    'question_id' => 100321,
    'option_text' => 'Switch',
    'is_correct' => false,
  ),
  237 => 
  array (
    'id' => 502422,
    'question_id' => 100321,
    'option_text' => 'Bridge',
    'is_correct' => false,
  ),
  238 => 
  array (
    'id' => 502423,
    'question_id' => 100321,
    'option_text' => 'Gateway',
    'is_correct' => false,
  ),
  239 => 
  array (
    'id' => 502424,
    'question_id' => 100321,
    'option_text' => 'Repeater',
    'is_correct' => true,
  ),
  240 => 
  array (
    'id' => 502425,
    'question_id' => 100322,
    'option_text' => 'Transaction Processing',
    'is_correct' => false,
  ),
  241 => 
  array (
    'id' => 502426,
    'question_id' => 100322,
    'option_text' => 'Strategic Information Systems',
    'is_correct' => true,
  ),
  242 => 
  array (
    'id' => 502427,
    'question_id' => 100322,
    'option_text' => 'Office Automation',
    'is_correct' => false,
  ),
  243 => 
  array (
    'id' => 502428,
    'question_id' => 100322,
    'option_text' => 'Data Entry',
    'is_correct' => false,
  ),
  244 => 
  array (
    'id' => 502209,
    'question_id' => 100323,
    'option_text' => 'The path with the most tasks',
    'is_correct' => false,
  ),
  245 => 
  array (
    'id' => 502210,
    'question_id' => 100323,
    'option_text' => 'The longest sequence of tasks in the project',
    'is_correct' => true,
  ),
  246 => 
  array (
    'id' => 502211,
    'question_id' => 100323,
    'option_text' => 'The cheapest path',
    'is_correct' => false,
  ),
  247 => 
  array (
    'id' => 502212,
    'question_id' => 100323,
    'option_text' => 'The path that contains only hardware tasks',
    'is_correct' => false,
  ),
  248 => 
  array (
    'id' => 505405,
    'question_id' => 100867,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  249 => 
  array (
    'id' => 505406,
    'question_id' => 100867,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  250 => 
  array (
    'id' => 505407,
    'question_id' => 100867,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  251 => 
  array (
    'id' => 505408,
    'question_id' => 100867,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  252 => 
  array (
    'id' => 505409,
    'question_id' => 100868,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  253 => 
  array (
    'id' => 505410,
    'question_id' => 100868,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  254 => 
  array (
    'id' => 505411,
    'question_id' => 100868,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  255 => 
  array (
    'id' => 505412,
    'question_id' => 100868,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  256 => 
  array (
    'id' => 505413,
    'question_id' => 100869,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  257 => 
  array (
    'id' => 505414,
    'question_id' => 100869,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  258 => 
  array (
    'id' => 505415,
    'question_id' => 100869,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  259 => 
  array (
    'id' => 505416,
    'question_id' => 100869,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  260 => 
  array (
    'id' => 505417,
    'question_id' => 100870,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  261 => 
  array (
    'id' => 505418,
    'question_id' => 100870,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  262 => 
  array (
    'id' => 505419,
    'question_id' => 100870,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  263 => 
  array (
    'id' => 505420,
    'question_id' => 100870,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  264 => 
  array (
    'id' => 505421,
    'question_id' => 100871,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  265 => 
  array (
    'id' => 505422,
    'question_id' => 100871,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  266 => 
  array (
    'id' => 505423,
    'question_id' => 100871,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  267 => 
  array (
    'id' => 505424,
    'question_id' => 100871,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  268 => 
  array (
    'id' => 505425,
    'question_id' => 100872,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  269 => 
  array (
    'id' => 505426,
    'question_id' => 100872,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  270 => 
  array (
    'id' => 505427,
    'question_id' => 100872,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  271 => 
  array (
    'id' => 505428,
    'question_id' => 100872,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  272 => 
  array (
    'id' => 505429,
    'question_id' => 100873,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  273 => 
  array (
    'id' => 505430,
    'question_id' => 100873,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  274 => 
  array (
    'id' => 505431,
    'question_id' => 100873,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  275 => 
  array (
    'id' => 505432,
    'question_id' => 100873,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  276 => 
  array (
    'id' => 505433,
    'question_id' => 100874,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  277 => 
  array (
    'id' => 505434,
    'question_id' => 100874,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  278 => 
  array (
    'id' => 505435,
    'question_id' => 100874,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  279 => 
  array (
    'id' => 505436,
    'question_id' => 100874,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  280 => 
  array (
    'id' => 505437,
    'question_id' => 100875,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  281 => 
  array (
    'id' => 505438,
    'question_id' => 100875,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  282 => 
  array (
    'id' => 505439,
    'question_id' => 100875,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  283 => 
  array (
    'id' => 505440,
    'question_id' => 100875,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  284 => 
  array (
    'id' => 505441,
    'question_id' => 100876,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  285 => 
  array (
    'id' => 505442,
    'question_id' => 100876,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  286 => 
  array (
    'id' => 505443,
    'question_id' => 100876,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  287 => 
  array (
    'id' => 505444,
    'question_id' => 100876,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  288 => 
  array (
    'id' => 505445,
    'question_id' => 100877,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  289 => 
  array (
    'id' => 505446,
    'question_id' => 100877,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  290 => 
  array (
    'id' => 505447,
    'question_id' => 100877,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  291 => 
  array (
    'id' => 505448,
    'question_id' => 100877,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  292 => 
  array (
    'id' => 505449,
    'question_id' => 100878,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  293 => 
  array (
    'id' => 505450,
    'question_id' => 100878,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  294 => 
  array (
    'id' => 505451,
    'question_id' => 100878,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  295 => 
  array (
    'id' => 505452,
    'question_id' => 100878,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  296 => 
  array (
    'id' => 505453,
    'question_id' => 100879,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  297 => 
  array (
    'id' => 505454,
    'question_id' => 100879,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  298 => 
  array (
    'id' => 505455,
    'question_id' => 100879,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  299 => 
  array (
    'id' => 505456,
    'question_id' => 100879,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  300 => 
  array (
    'id' => 505457,
    'question_id' => 100880,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  301 => 
  array (
    'id' => 505458,
    'question_id' => 100880,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  302 => 
  array (
    'id' => 505459,
    'question_id' => 100880,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  303 => 
  array (
    'id' => 505460,
    'question_id' => 100880,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  304 => 
  array (
    'id' => 505461,
    'question_id' => 100881,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  305 => 
  array (
    'id' => 505462,
    'question_id' => 100881,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  306 => 
  array (
    'id' => 505463,
    'question_id' => 100881,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  307 => 
  array (
    'id' => 505464,
    'question_id' => 100881,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  308 => 
  array (
    'id' => 505465,
    'question_id' => 100882,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  309 => 
  array (
    'id' => 505466,
    'question_id' => 100882,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  310 => 
  array (
    'id' => 505467,
    'question_id' => 100882,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  311 => 
  array (
    'id' => 505468,
    'question_id' => 100882,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  312 => 
  array (
    'id' => 505469,
    'question_id' => 100883,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  313 => 
  array (
    'id' => 505470,
    'question_id' => 100883,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  314 => 
  array (
    'id' => 505471,
    'question_id' => 100883,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  315 => 
  array (
    'id' => 505472,
    'question_id' => 100883,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  316 => 
  array (
    'id' => 505473,
    'question_id' => 100884,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  317 => 
  array (
    'id' => 505474,
    'question_id' => 100884,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  318 => 
  array (
    'id' => 505475,
    'question_id' => 100884,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  319 => 
  array (
    'id' => 505476,
    'question_id' => 100884,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  320 => 
  array (
    'id' => 505477,
    'question_id' => 100885,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  321 => 
  array (
    'id' => 505478,
    'question_id' => 100885,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  322 => 
  array (
    'id' => 505479,
    'question_id' => 100885,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  323 => 
  array (
    'id' => 505480,
    'question_id' => 100885,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  324 => 
  array (
    'id' => 505481,
    'question_id' => 100886,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  325 => 
  array (
    'id' => 505482,
    'question_id' => 100886,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  326 => 
  array (
    'id' => 505483,
    'question_id' => 100886,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  327 => 
  array (
    'id' => 505484,
    'question_id' => 100886,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  328 => 
  array (
    'id' => 505485,
    'question_id' => 100887,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  329 => 
  array (
    'id' => 505486,
    'question_id' => 100887,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  330 => 
  array (
    'id' => 505487,
    'question_id' => 100887,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  331 => 
  array (
    'id' => 505488,
    'question_id' => 100887,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  332 => 
  array (
    'id' => 505489,
    'question_id' => 100888,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  333 => 
  array (
    'id' => 505490,
    'question_id' => 100888,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  334 => 
  array (
    'id' => 505491,
    'question_id' => 100888,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  335 => 
  array (
    'id' => 505492,
    'question_id' => 100888,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  336 => 
  array (
    'id' => 505493,
    'question_id' => 100889,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  337 => 
  array (
    'id' => 505494,
    'question_id' => 100889,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  338 => 
  array (
    'id' => 505495,
    'question_id' => 100889,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  339 => 
  array (
    'id' => 505496,
    'question_id' => 100889,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  340 => 
  array (
    'id' => 505497,
    'question_id' => 100890,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  341 => 
  array (
    'id' => 505498,
    'question_id' => 100890,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  342 => 
  array (
    'id' => 505499,
    'question_id' => 100890,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  343 => 
  array (
    'id' => 505500,
    'question_id' => 100890,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  344 => 
  array (
    'id' => 505501,
    'question_id' => 100891,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  345 => 
  array (
    'id' => 505502,
    'question_id' => 100891,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  346 => 
  array (
    'id' => 505503,
    'question_id' => 100891,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  347 => 
  array (
    'id' => 505504,
    'question_id' => 100891,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  348 => 
  array (
    'id' => 505505,
    'question_id' => 100892,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  349 => 
  array (
    'id' => 505506,
    'question_id' => 100892,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  350 => 
  array (
    'id' => 505507,
    'question_id' => 100892,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  351 => 
  array (
    'id' => 505508,
    'question_id' => 100892,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  352 => 
  array (
    'id' => 505509,
    'question_id' => 100893,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  353 => 
  array (
    'id' => 505510,
    'question_id' => 100893,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  354 => 
  array (
    'id' => 505511,
    'question_id' => 100893,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  355 => 
  array (
    'id' => 505512,
    'question_id' => 100893,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  356 => 
  array (
    'id' => 505513,
    'question_id' => 100894,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  357 => 
  array (
    'id' => 505514,
    'question_id' => 100894,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  358 => 
  array (
    'id' => 505515,
    'question_id' => 100894,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  359 => 
  array (
    'id' => 505516,
    'question_id' => 100894,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  360 => 
  array (
    'id' => 505517,
    'question_id' => 100895,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  361 => 
  array (
    'id' => 505518,
    'question_id' => 100895,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  362 => 
  array (
    'id' => 505519,
    'question_id' => 100895,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  363 => 
  array (
    'id' => 505520,
    'question_id' => 100895,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  364 => 
  array (
    'id' => 505521,
    'question_id' => 100896,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  365 => 
  array (
    'id' => 505522,
    'question_id' => 100896,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  366 => 
  array (
    'id' => 505523,
    'question_id' => 100896,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  367 => 
  array (
    'id' => 505524,
    'question_id' => 100896,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  368 => 
  array (
    'id' => 505525,
    'question_id' => 100897,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  369 => 
  array (
    'id' => 505526,
    'question_id' => 100897,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  370 => 
  array (
    'id' => 505527,
    'question_id' => 100897,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  371 => 
  array (
    'id' => 505528,
    'question_id' => 100897,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  372 => 
  array (
    'id' => 505529,
    'question_id' => 100898,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  373 => 
  array (
    'id' => 505530,
    'question_id' => 100898,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  374 => 
  array (
    'id' => 505531,
    'question_id' => 100898,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  375 => 
  array (
    'id' => 505532,
    'question_id' => 100898,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  376 => 
  array (
    'id' => 505533,
    'question_id' => 100899,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  377 => 
  array (
    'id' => 505534,
    'question_id' => 100899,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  378 => 
  array (
    'id' => 505535,
    'question_id' => 100899,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  379 => 
  array (
    'id' => 505536,
    'question_id' => 100899,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  380 => 
  array (
    'id' => 505537,
    'question_id' => 100900,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  381 => 
  array (
    'id' => 505538,
    'question_id' => 100900,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  382 => 
  array (
    'id' => 505539,
    'question_id' => 100900,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  383 => 
  array (
    'id' => 505540,
    'question_id' => 100900,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  384 => 
  array (
    'id' => 505541,
    'question_id' => 100901,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  385 => 
  array (
    'id' => 505542,
    'question_id' => 100901,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  386 => 
  array (
    'id' => 505543,
    'question_id' => 100901,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  387 => 
  array (
    'id' => 505544,
    'question_id' => 100901,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  388 => 
  array (
    'id' => 505545,
    'question_id' => 100902,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  389 => 
  array (
    'id' => 505546,
    'question_id' => 100902,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  390 => 
  array (
    'id' => 505547,
    'question_id' => 100902,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  391 => 
  array (
    'id' => 505548,
    'question_id' => 100902,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  392 => 
  array (
    'id' => 505549,
    'question_id' => 100903,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  393 => 
  array (
    'id' => 505550,
    'question_id' => 100903,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  394 => 
  array (
    'id' => 505551,
    'question_id' => 100903,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  395 => 
  array (
    'id' => 505552,
    'question_id' => 100903,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
  396 => 
  array (
    'id' => 505553,
    'question_id' => 100904,
    'option_text' => 'Option A',
    'is_correct' => true,
  ),
  397 => 
  array (
    'id' => 505554,
    'question_id' => 100904,
    'option_text' => 'Option B',
    'is_correct' => false,
  ),
  398 => 
  array (
    'id' => 505555,
    'question_id' => 100904,
    'option_text' => 'Option C',
    'is_correct' => false,
  ),
  399 => 
  array (
    'id' => 505556,
    'question_id' => 100904,
    'option_text' => 'Option D',
    'is_correct' => false,
  ),
);
        foreach ($options as $data) { QuestionOption::updateOrCreate(['id' => $data['id']], $data); }

    }
}
