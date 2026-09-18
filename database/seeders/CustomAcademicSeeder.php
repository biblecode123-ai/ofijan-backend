<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CustomAcademicSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding Custom Academic Data...');
        
        $this->call([
            \Database\Seeders\Academic\CourseSeeder::class,
            \Database\Seeders\Academic\ChapterSeeder::class,
            \Database\Seeders\Academic\AnthTopicSeeder::class,
            \Database\Seeders\Academic\AnthSubTopicSeeder::class,
            \Database\Seeders\Academic\BioChapterSeeder::class,
            \Database\Seeders\Academic\BioTopicSeeder::class,
            \Database\Seeders\Academic\BioSubTopicSeeder::class,
            \Database\Seeders\Academic\EngChapterSeeder::class,
            \Database\Seeders\Academic\EngTopicSeeder::class,
            \Database\Seeders\Academic\EngSubTopicSeeder::class,
            \Database\Seeders\Academic\PhyChapterSeeder::class,
            \Database\Seeders\Academic\PhyTopicSeeder::class,
            \Database\Seeders\Academic\PhySubTopicSeeder::class,
            \Database\Seeders\Academic\PsyChapterSeeder::class,
            \Database\Seeders\Academic\PsyTopicSeeder::class,
            \Database\Seeders\Academic\PsySubTopicSeeder::class,
            \Database\Seeders\Academic\ChemChapterSeeder::class,
            \Database\Seeders\Academic\ChemTopicSeeder::class,
            \Database\Seeders\Academic\ChemSubTopicSeeder::class,
            \Database\Seeders\Academic\GlafChapterSeeder::class,
            \Database\Seeders\Academic\GlafTopicSeeder::class,
            \Database\Seeders\Academic\GlafSubTopicSeeder::class,
            \Database\Seeders\Academic\SnieChapterSeeder::class,
            \Database\Seeders\Academic\SnieTopicSeeder::class,
            \Database\Seeders\Academic\SnieSubTopicSeeder::class,
            \Database\Seeders\Academic\EconChapterSeeder::class,
            \Database\Seeders\Academic\EconTopicSeeder::class,
            \Database\Seeders\Academic\EconSubTopicSeeder::class,
            \Database\Seeders\Academic\MathChapterSeeder::class,
            \Database\Seeders\Academic\MathTopicSeeder::class,
            \Database\Seeders\Academic\MathSubTopicSeeder::class,
            \Database\Seeders\Academic\Math2ChapterSeeder::class,
            \Database\Seeders\Academic\Math2TopicSeeder::class,
            \Database\Seeders\Academic\Math2SubTopicSeeder::class,
            \Database\Seeders\Academic\McedChapterSeeder::class,
            \Database\Seeders\Academic\McedTopicSeeder::class,
            \Database\Seeders\Academic\McedSubTopicSeeder::class,
            \Database\Seeders\Academic\SpScChapterSeeder::class,
            \Database\Seeders\Academic\SpScTopicSeeder::class,
            \Database\Seeders\Academic\SpScSubTopicSeeder::class,
            \Database\Seeders\Academic\EnteChapterSeeder::class,
            \Database\Seeders\Academic\EnteTopicSeeder::class,
            \Database\Seeders\Academic\EnteSubTopicSeeder::class,
            \Database\Seeders\Academic\HistChapterSeeder::class,
            \Database\Seeders\Academic\HistTopicSeeder::class,
            \Database\Seeders\Academic\HistSubTopicSeeder::class,
            \Database\Seeders\Academic\FlenChapterSeeder::class,
            \Database\Seeders\Academic\FlenTopicSeeder::class,
            \Database\Seeders\Academic\FlenSubTopicSeeder::class,
        ]);
        
        $this->command->info('Custom Academic Seeding Complete!');
    }
}
