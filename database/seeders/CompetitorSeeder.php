<?php

namespace Database\Seeders;

use App\Models\Intelligence\Competitor;
use App\Models\Intelligence\CompetitorCategory;
use App\Models\Intelligence\DigitalChannel;
use App\Models\Intelligence\CompetitorFeature;
use App\Models\Intelligence\CompetitorPricing;
use App\Models\Intelligence\CompetitorSocialAccount;
use App\Models\Intelligence\CompetitorProduct;
use App\Models\Intelligence\CompetitorApp;
use App\Models\Intelligence\AppReview;
use App\Models\Intelligence\CompetitorContent;
use App\Models\Intelligence\ContentTopic;
use App\Models\Intelligence\FeatureChange;
use App\Models\Intelligence\PricingHistory;
use App\Models\Intelligence\SocialMetric;
use App\Models\Intelligence\DiscoveredEntity;
use App\Models\Intelligence\IntelligenceReport;
use App\Models\Intelligence\IntelligenceAlert;
use App\Models\Intelligence\MarketingCampaign;
use App\Models\Intelligence\AIInsight;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CompetitorSeeder extends Seeder
{
    public function run(): void
    {
        $edTech = CompetitorCategory::updateOrCreate(
            ['slug' => 'edtech'],
            ['name' => 'EdTech', 'description' => 'Educational Technology / Exam Preparation']
        );

        $govTech = CompetitorCategory::updateOrCreate(
            ['slug' => 'government-edtech'],
            ['name' => 'Government EdTech', 'description' => 'Government-affiliated education technology']
        );

        $channels = $this->seedDigitalChannels();

        $competitors = [
            [
                'name' => 'ET EXAM',
                'slug' => 'et-exam',
                'website' => 'https://etexam.com',
                'email' => 'info@etexam.et',
                'phone' => '+251 965 817 086',
                'category_id' => $edTech->id,
                'description' => 'AI-powered multi-exam preparation platform covering Grade 6, 8, 12 and University Exit Exams. Claims 33,000+ questions with AI-powered practice and performance analytics.',
                'target_market' => 'Grade 6, Grade 8, Grade 12, University Exit Exam students across Ethiopia',
                'business_model' => 'Freemium subscription',
                'threat_score' => 9.5,
                'threat_level' => 'CRITICAL',
                'notes' => 'Closest overall competitor to Ofijan. Combines multi-exam coverage, large question bank, and AI positioning.',
                'social' => [
                    ['channel' => 'Telegram', 'username' => 'etexam', 'account_name' => 'ET EXAM', 'url' => 'https://t.me/etexam'],
                    ['channel' => 'TikTok', 'username' => 'etexam', 'account_name' => 'ET EXAM', 'url' => 'https://tiktok.com/@etexam'],
                ],
                'features' => [
                    'Question Bank (33,000+)',
                    'Grade 6 Preparation',
                    'Grade 8 Preparation',
                    'Grade 12 Preparation',
                    'Exit Exam Preparation',
                    'Mock Exams',
                    'Timed Tests',
                    'Performance Analytics',
                    'AI-Powered Practice',
                ],
                'pricing' => [
                    ['plan_name' => 'Monthly', 'price' => 200, 'currency' => 'ETB', 'billing_cycle' => 'monthly'],
                    ['plan_name' => 'Annual', 'price' => 1500, 'currency' => 'ETB', 'billing_cycle' => 'yearly'],
                    ['plan_name' => 'Premium AI', 'price' => 500, 'currency' => 'ETB', 'billing_cycle' => 'monthly'],
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'ET EXAM is Ofijan\'s closest competitor with overlapping multi-exam coverage and AI branding.'],
                    ['category' => 'weakness', 'insight' => 'AI features may lack deep personalization and curriculum intelligence compared to Ofijan\'s vision.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should differentiate through deeper AI tutoring, blueprint mapping, and personalized study plans.'],
                ],
                'products' => [
                    ['name' => 'ET EXAM Platform', 'description' => 'AI-powered multi-exam preparation platform'],
                    ['name' => 'ET EXAM Mobile App', 'description' => 'Android mobile exam prep application'],
                ],
            ],
            [
                'name' => 'Ethio Matric',
                'slug' => 'ethio-matric',
                'website' => 'https://ethiomatric.com',
                'email' => 'addismatric1@gmail.com',
                'phone' => null,
                'category_id' => $edTech->id,
                'description' => 'One of the strongest Grade 12 exam preparation brands in Ethiopia. 500,000+ Android installs with strong offline capability and past exam archive spanning 10+ years.',
                'target_market' => 'Grade 11-12 Ethiopian students preparing for University Entrance Examination',
                'business_model' => 'Freemium + Ads + Premium unlock',
                'threat_score' => 9.0,
                'threat_level' => 'CRITICAL',
                'notes' => 'Largest Grade 12 brand with huge student trust. Weak on AI and personalization but dominates mindshare.',
                'social' => [
                    ['channel' => 'Telegram', 'username' => 'ethiomatric_support', 'account_name' => 'Ethio Matric Support', 'url' => 'https://t.me/ethiomatric_support', 'followers' => 74000],
                ],
                'features' => [
                    'Grade 12 Question Bank',
                    'Past National Exams (10+ years)',
                    'Chapter & Subject Filtering',
                    'Mock Exams',
                    'Timed Exams',
                    'Progress Tracking',
                    'Score History',
                    'Offline Learning',
                    'Streak System',
                ],
                'pricing' => [
                    ['plan_name' => 'Monthly', 'price' => 150, 'currency' => 'ETB', 'billing_cycle' => 'monthly'],
                    ['plan_name' => 'Annual', 'price' => 800, 'currency' => 'ETB', 'billing_cycle' => 'yearly'],
                    ['plan_name' => 'Premium Package', 'price' => 500, 'currency' => 'ETB', 'billing_cycle' => 'one-time'],
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'Ethio Matric owns the Grade 12 student mindshare with 500K+ installs and strong brand recognition.'],
                    ['category' => 'weakness', 'insight' => 'Limited to Grade 12 only - students leave after exams. No AI tutor, personalization, or exit exam coverage.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should not compete on question quantity alone. Win through AI intelligence, full student journey, and personalized learning.'],
                ],
            ],
            [
                'name' => 'UniExit',
                'slug' => 'uniexit',
                'website' => 'https://uniexits.com',
                'email' => null,
                'phone' => null,
                'category_id' => $edTech->id,
                'description' => 'Specialized university exit exam preparation platform covering 68+ departments with 42,000+ past questions. Strong in department-specific content.',
                'target_market' => 'Final-year Ethiopian university students preparing for exit examinations',
                'business_model' => 'Premium department packages + subscription',
                'threat_score' => 9.0,
                'threat_level' => 'CRITICAL',
                'notes' => 'Direct competitor in university exit exam space. Strong department coverage but limited AI and personalization.',
                'social' => [
                    ['channel' => 'Telegram', 'username' => 'Uniexit', 'account_name' => 'UniExit', 'url' => 'https://t.me/Uniexit'],
                ],
                'features' => [
                    'Exit Exam Questions (42,000+)',
                    '68+ Department Coverage',
                    'Course-Based Practice',
                    'Mock Exams',
                    'Timed Exams',
                    'Answer Keys',
                    'Mobile Access',
                    'Telegram Support',
                ],
                'pricing' => [
                    ['plan_name' => 'Monthly', 'price' => 350, 'currency' => 'ETB', 'billing_cycle' => 'monthly'],
                    ['plan_name' => 'Semester Package', 'price' => 1000, 'currency' => 'ETB', 'billing_cycle' => 'semester'],
                    ['plan_name' => 'Full Department Package', 'price' => 2500, 'currency' => 'ETB', 'billing_cycle' => 'one-time'],
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'UniExit directly competes in Ofijan\'s university exit exam market with strong department specialization.'],
                    ['category' => 'weakness', 'insight' => 'Limited AI learning, no personalized study plans, and no student journey before final year.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should win through AI exit exam coaching, blueprint mapping, and capturing students earlier (Grade 12 → University → Exit).'],
                ],
            ],
            [
                'name' => 'Zegju',
                'slug' => 'zegju',
                'website' => null,
                'email' => 'zegjuapp@gmail.com',
                'phone' => '+251 928 665 592',
                'category_id' => $edTech->id,
                'description' => 'Smart exam preparation platform with strong performance analytics, exam simulation, and GAT/NGAT preparation focus.',
                'target_market' => 'Grade 12 students, university applicants, GAT/NGAT candidates',
                'business_model' => 'Freemium with premium analytics',
                'threat_score' => 8.8,
                'threat_level' => 'HIGH',
                'notes' => 'Closest to Ofijan in analytics approach. Strong GAT/NGAT niche. Telegram community of ~7.9K.',
                'social' => [
                    ['channel' => 'Telegram', 'username' => 'zegju', 'account_name' => 'Zegju', 'url' => 'https://t.me/zegju', 'followers' => 7900],
                ],
                'features' => [
                    'Question Bank',
                    'Grade 12 Preparation',
                    'GAT Preparation',
                    'NGAT Preparation',
                    'Timed Mock Exams',
                    'Performance Analytics',
                    'Score Tracking',
                    'Ranking/Competition',
                    'Exam Simulation',
                ],
                'pricing' => [
                    ['plan_name' => 'Monthly', 'price' => 250, 'currency' => 'ETB', 'billing_cycle' => 'monthly'],
                    ['plan_name' => 'Annual', 'price' => 1200, 'currency' => 'ETB', 'billing_cycle' => 'yearly'],
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'Zegju is closest to Ofijan\'s analytics-driven approach with strong exam simulation and GAT/NGAT focus.'],
                    ['category' => 'weakness', 'insight' => 'Limited full learning system - tells students what is wrong but not how to fix it. No deep AI tutoring.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should move from analytics to intelligence: not just "your score is 60%" but "here is why and how to improve."'],
                ],
            ],
            [
                'name' => 'Fetena.net',
                'slug' => 'fetena',
                'website' => 'https://fetena.net',
                'email' => 'netfetena@gmail.com',
                'phone' => null,
                'category_id' => $edTech->id,
                'description' => 'One of Ethiopia\'s most recognized education platforms. Digital textbooks, educational resources, national exam preparation, and teacher support. Strong SEO and content library.',
                'target_market' => 'KG-12 students, teachers, parents across Ethiopian curriculum',
                'business_model' => 'Advertising + Premium content + Institutional partnerships',
                'threat_score' => 8.5,
                'threat_level' => 'HIGH',
                'notes' => 'Strongest education content platform. Brand trust + textbook library + SEO advantage. Weak on exam intelligence.',
                'social' => [
                    ['channel' => 'Telegram', 'username' => 'fetenanet', 'account_name' => 'Fetena.net', 'url' => 'https://t.me/fetenanet'],
                ],
                'features' => [
                    'Digital Textbooks',
                    'Curriculum Resources',
                    'Grade 8 Exam Preparation',
                    'Grade 12 Exam Preparation',
                    'Video Lessons',
                    'Past Questions',
                    'Teacher Resources',
                    'Study Notes',
                    'Practice Tests',
                ],
                'pricing' => [
                    ['plan_name' => 'Premium Student', 'price' => 300, 'currency' => 'ETB', 'billing_cycle' => 'monthly'],
                    ['plan_name' => 'Annual Student', 'price' => 2000, 'currency' => 'ETB', 'billing_cycle' => 'yearly'],
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'Fetena has the strongest education brand and content library. Owns student attention through textbooks and resources.'],
                    ['category' => 'weakness', 'insight' => 'Not exam-intelligence focused. Provides resources but lacks personalized learning, AI tutoring, and exam prediction.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should become the AI intelligence layer above educational content - turning textbooks into personalized learning.'],
                ],
            ],
            [
                'name' => 'EthioExit',
                'slug' => 'ethioexit',
                'website' => 'https://ethioexit.com',
                'email' => 'support@ethioexit.com',
                'phone' => '+251 989 303 340',
                'category_id' => $edTech->id,
                'description' => 'Specialized university exit exam preparation platform with strong health science and professional exam focus. Also offers NGAT/GAT preparation.',
                'target_market' => 'Final-year university students, especially health science fields',
                'business_model' => 'Premium exam packages + subscription',
                'threat_score' => 8.5,
                'threat_level' => 'HIGH',
                'notes' => 'Direct competitor in exit exam space with strong health science specialization.',
                'features' => [
                    'Exit Exam Questions',
                    'Department Categories',
                    'Health Science Exams',
                    'NGAT/GAT Preparation',
                    'Practice Tests',
                    'Mock Exams',
                    'Question Explanations',
                    'Progress Tracking',
                ],
                'pricing' => [
                    ['plan_name' => 'Monthly', 'price' => 300, 'currency' => 'ETB', 'billing_cycle' => 'monthly'],
                    ['plan_name' => 'Annual', 'price' => 2000, 'currency' => 'ETB', 'billing_cycle' => 'yearly'],
                    ['plan_name' => 'Medicine Package', 'price' => 3000, 'currency' => 'ETB', 'billing_cycle' => 'one-time'],
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'EthioExit directly competes in Ofijan\'s exit exam market with strong health science specialization.'],
                    ['category' => 'weakness', 'insight' => 'Narrow market (exit only), limited AI, no full student journey from school through career.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should capture students earlier (Grade 12 → University → Exit) and add AI medical/professional tutoring.'],
                ],
            ],
            [
                'name' => 'NOViQ',
                'slug' => 'noviq',
                'website' => 'https://noviq.et',
                'email' => 'contact@noviq.et',
                'phone' => '+251 910 564 316',
                'category_id' => $edTech->id,
                'description' => 'AI-first education platform with AI tutor, personalized learning, and curriculum-based exam preparation. Represents the next generation of AI-powered EdTech in Ethiopia.',
                'target_market' => 'School students, university students, and self-learners seeking AI-powered education',
                'business_model' => 'AI subscription + school licensing',
                'threat_score' => 8.0,
                'threat_level' => 'HIGH',
                'notes' => 'Most strategically important competitor. AI-native product with personalized learning vision. Weaker on exam-specific data.',
                'features' => [
                    'AI Tutor (Core Feature)',
                    'Question Answering',
                    'Curriculum Learning',
                    'Exam Preparation',
                    'Personalized Explanations',
                    'Chat-Based Learning',
                    'Question Bank',
                    'AI Question Generation',
                ],
                'pricing' => [
                    ['plan_name' => 'Monthly', 'price' => 300, 'currency' => 'ETB', 'billing_cycle' => 'monthly'],
                    ['plan_name' => 'Annual', 'price' => 2500, 'currency' => 'ETB', 'billing_cycle' => 'yearly'],
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'NOViQ is Ofijan\'s most strategically important competitor - AI-native product competing in the future of education.'],
                    ['category' => 'weakness', 'insight' => 'Limited Ethiopian exam specialization, no blueprint intelligence, no exit exam ecosystem, potential accuracy/trust issues.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should combine AI + exam intelligence + Ethiopian curriculum knowledge graph + exam prediction to win.'],
                ],
            ],
            [
                'name' => 'Geez Education (GET)',
                'slug' => 'geez-education',
                'website' => 'https://geezedtech.com',
                'email' => 'info@geezinstitute.com',
                'phone' => '+251 952 272 829',
                'category_id' => $edTech->id,
                'description' => 'Broad digital education provider covering KG-12 learning, online courses, bootcamps, and exam preparation. Video-first learning approach with strong education ecosystem.',
                'target_market' => 'KG-12 students, university students, professionals seeking courses and training',
                'business_model' => 'Course sales + subscription + school partnership + bootcamps',
                'threat_score' => 8.0,
                'threat_level' => 'HIGH',
                'notes' => 'Strongest education ecosystem approach. Video learning + courses + bootcamps. Less exam-specialized.',
                'features' => [
                    'Online Courses',
                    'KG-12 Learning',
                    'Exam Preparation',
                    'Bootcamps',
                    'Video Lessons',
                    'Learning Materials',
                    'Practice Questions',
                    'Teacher Support',
                ],
                'pricing' => [
                    ['plan_name' => 'Monthly', 'price' => 300, 'currency' => 'ETB', 'billing_cycle' => 'monthly'],
                    ['plan_name' => 'Course Package', 'price' => 1500, 'currency' => 'ETB', 'billing_cycle' => 'one-time'],
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'Geez owns the learning relationship through video courses and bootcamps, not just exam questions.'],
                    ['category' => 'weakness', 'insight' => 'Less exam specialization, scaling teachers is difficult, limited AI assessment intelligence.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should combine AI + exam intelligence + video learning rather than becoming another online school.'],
                ],
            ],
            [
                'name' => 'SmartEthio',
                'slug' => 'smartethio',
                'website' => 'https://smartethio.com',
                'email' => 'programmerab@gmail.com',
                'phone' => '+251 978 174 434',
                'category_id' => $edTech->id,
                'description' => 'Complete K-12 digital learning platform with 25,000+ questions covering Grade 1-12 Ethiopian curriculum. Strong curriculum alignment and question database.',
                'target_market' => 'Grade 1-12 students, teachers, parents',
                'business_model' => 'Freemium subscription + school licensing',
                'threat_score' => 7.5,
                'threat_level' => 'HIGH',
                'notes' => 'Strongest in curriculum coverage from Grade 1-12. Less exam-intelligence focused.',
                'features' => [
                    'Grade 1-12 Content Coverage',
                    'Question Bank (25,000+)',
                    'Curriculum-Aligned Learning',
                    'Chapter-Based Questions',
                    'Practice Exams',
                    'Student Progress Tracking',
                    'Interactive Lessons',
                ],
                'pricing' => [
                    ['plan_name' => 'Monthly', 'price' => 200, 'currency' => 'ETB', 'billing_cycle' => 'monthly'],
                    ['plan_name' => 'Annual', 'price' => 1500, 'currency' => 'ETB', 'billing_cycle' => 'yearly'],
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'SmartEthio covers the full K-12 journey, creating long-term student relationships. Strong curriculum alignment.'],
                    ['category' => 'weakness', 'insight' => 'Less exam intelligence, limited AI personalization, high content maintenance cost across all grades.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should combine learning + exam intelligence and connect school → university → career journey.'],
                ],
            ],
            [
                'name' => 'SmartPrep',
                'slug' => 'smartprep',
                'website' => 'https://smartprep.et',
                'email' => 'Smartprep@gmail.com',
                'phone' => '+251 114 34554',
                'category_id' => $edTech->id,
                'description' => 'Focused Grade 12 university entrance exam preparation platform with mock exams, past papers, and subject-based practice.',
                'target_market' => 'Grade 11-12 Ethiopian students preparing for university entrance exam',
                'business_model' => 'Freemium subscription',
                'threat_score' => 7.5,
                'threat_level' => 'HIGH',
                'features' => [
                    'Grade 12 Exam Preparation',
                    'Question Bank',
                    'Past Papers',
                    'Mock Exams',
                    'Subject Filtering',
                    'Exam Simulation',
                    'Score Tracking',
                ],
                'pricing' => [
                    ['plan_name' => 'Monthly', 'price' => 200, 'currency' => 'ETB', 'billing_cycle' => 'monthly'],
                    ['plan_name' => 'Annual', 'price' => 1000, 'currency' => 'ETB', 'billing_cycle' => 'yearly'],
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'SmartPrep has clear Grade 12 focus with strong mock exam experience and local market understanding.'],
                    ['category' => 'weakness', 'insight' => 'Grade 12 only dependency, limited AI personalization, intense competition from larger platforms.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should offer AI exam coaching, blueprint intelligence, and capture students before and after Grade 12.'],
                ],
            ],
            [
                'name' => 'Exam Galaxy',
                'slug' => 'exam-galaxy',
                'website' => null,
                'email' => 'ibroshifa@gmail.com',
                'phone' => null,
                'category_id' => $edTech->id,
                'description' => 'Popular Grade 12 exam preparation Android app with past exams (2000-2017 EC), short notes, and offline learning. ~4.8★ rating with strong user satisfaction.',
                'target_market' => 'Grade 11-12 Ethiopian students',
                'business_model' => 'Free + Ads + Premium unlock',
                'threat_score' => 7.0,
                'threat_level' => 'MEDIUM',
                'features' => [
                    'Grade 12 Past Exams (2000-2017 EC)',
                    'Subject Filtering',
                    'Unit/Chapter Filtering',
                    'Short Notes',
                    'Practice Mode',
                    'Timed Exams',
                    'Score Tracking',
                    'Offline Access',
                ],
                'pricing' => [
                    ['plan_name' => 'Remove Ads', 'price' => 200, 'currency' => 'ETB', 'billing_cycle' => 'one-time'],
                    ['plan_name' => 'Premium', 'price' => 500, 'currency' => 'ETB', 'billing_cycle' => 'yearly'],
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'Exam Galaxy has strong historical exam data and excellent user ratings. Simple, effective UX.'],
                    ['category' => 'weakness', 'insight' => 'Static learning model - no AI, no explanation beyond correct answer, limited to Grade 12.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should convert past questions into learning intelligence - explaining why answers are correct and identifying weak areas.'],
                ],
            ],
            [
                'name' => 'Qelem Meda Tech (QMT)',
                'slug' => 'qmt',
                'website' => null,
                'email' => null,
                'phone' => null,
                'category_id' => $govTech->id,
                'description' => 'Government-affiliated education technology platform providing exam administration and digital learning tools for Ethiopian schools.',
                'target_market' => 'Ethiopian schools, teachers, students through government education programs',
                'business_model' => 'Government-funded / Institutional',
                'threat_score' => 7.0,
                'threat_level' => 'MEDIUM',
                'features' => [
                    'Exam Administration',
                    'Digital Learning Tools',
                    'School Management',
                    'Government Integration',
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'QMT has government backing and institutional access to schools that Ofijan cannot easily replicate.'],
                    ['category' => 'weakness', 'insight' => 'May lack consumer-grade UX, AI capabilities, and exam intelligence features.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should build complementary B2B tools for schools while maintaining consumer AI advantage.'],
                ],
            ],
            [
                'name' => 'EthioExam Platform',
                'slug' => 'ethioexam',
                'website' => 'https://ethioexam.et',
                'email' => 'info@ethioexam.et',
                'phone' => null,
                'category_id' => $edTech->id,
                'description' => 'Digital archive and practice platform for Ethiopian examinations. Provides free access to past exams, model exams, and practice materials.',
                'target_market' => 'Grade 6, Grade 8, Grade 12 students and teachers',
                'business_model' => 'Free access + advertising + premium services',
                'threat_score' => 6.8,
                'threat_level' => 'MEDIUM',
                'features' => [
                    'Past Exam Papers',
                    '10+ Years Exam Archive',
                    'Model Exams',
                    'Practice Tests',
                    'Subject Filtering',
                    'Exam Categories',
                    'Performance Analytics',
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'Free access model with strong SEO attracts large student traffic for past exam papers.'],
                    ['category' => 'weakness', 'insight' => 'Static content model - PDF downloads without guidance. No AI, weak personalization, difficult monetization.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should turn exam archives into intelligence: analyze past exams, predict topics, create personalized study plans.'],
                ],
            ],
            [
                'name' => 'Dream Technologies Exit Exam',
                'slug' => 'dream-tech-exit',
                'website' => null,
                'email' => null,
                'phone' => null,
                'category_id' => $edTech->id,
                'description' => 'Android mobile app focused on university exit exam preparation with large question collection across multiple departments.',
                'target_market' => 'Final-year university students preparing for exit exams',
                'business_model' => 'Free + Ads + Premium',
                'threat_score' => 6.5,
                'threat_level' => 'MEDIUM',
                'features' => [
                    'Exit Exam Questions',
                    'Department-Based Content',
                    'Practice Tests',
                    'Mock Exams',
                    'Mobile Learning',
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'Competes in same exit exam niche with department-based content and mobile accessibility.'],
                    ['category' => 'weakness', 'insight' => 'Likely limited AI, basic analytics, and no personalized learning or full student journey.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should differentiate through AI exit exam coaching, blueprint mapping, and university analytics dashboards.'],
                ],
            ],
            [
                'name' => 'ExitPass Ethiopia',
                'slug' => 'exitpass-ethiopia',
                'website' => null,
                'email' => 'exitpassethiopia@gmail.com',
                'phone' => '+251 945 554 399',
                'category_id' => $edTech->id,
                'description' => 'Mobile app focused on university exit exam preparation with department-based questions, practice tests, and mock exams.',
                'target_market' => 'Final-year Ethiopian university students',
                'business_model' => 'Free + Premium access',
                'threat_score' => 6.5,
                'threat_level' => 'MEDIUM',
                'features' => [
                    'Exit Exam Questions',
                    'Practice Tests',
                    'Department-Based Preparation',
                    'Mock Exams',
                    'Answer Keys',
                    'Mobile Learning',
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'Direct competitor in exit exam space with mobile-first approach and department content.'],
                    ['category' => 'weakness', 'insight' => 'Limited AI, narrow lifecycle (exit only), question-centered model without deeper learning support.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should own exit exam intelligence by adding AI coaching, department analytics, and connecting to broader student journey.'],
                ],
            ],
            [
                'name' => 'LearnEthiopia GAT',
                'slug' => 'learnethiopia-gat',
                'website' => null,
                'email' => null,
                'phone' => null,
                'category_id' => $edTech->id,
                'description' => 'Specialized GAT (General Aptitude Test) preparation platform for Ethiopian university applicants.',
                'target_market' => 'Ethiopian university applicants preparing for GAT/NGAT',
                'business_model' => 'Free + Premium',
                'threat_score' => 6.5,
                'threat_level' => 'MEDIUM',
                'features' => [
                    'GAT Preparation',
                    'Practice Questions',
                    'Mock Tests',
                    'Score Tracking',
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'Niche GAT/NGAT competitor in a segment Ofijan should also target.'],
                    ['category' => 'weakness', 'insight' => 'Narrow focus without broader exam ecosystem or AI capabilities.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should include GAT/NGAT as part of comprehensive multi-exam platform with AI tutoring.'],
                ],
            ],
            [
                'name' => 'PulsAddis / Aterira',
                'slug' => 'pulsaddis-aterira',
                'website' => null,
                'email' => null,
                'phone' => null,
                'category_id' => $edTech->id,
                'description' => 'GAT and Grade 12 exam preparation platform serving the Ethiopian student market.',
                'target_market' => 'Grade 12 and GAT candidates',
                'business_model' => 'Free + Premium',
                'threat_score' => 6.5,
                'threat_level' => 'MEDIUM',
                'features' => [
                    'GAT Preparation',
                    'Grade 12 Preparation',
                    'Practice Questions',
                ],
            ],
            [
                'name' => 'GATPrep Ethiopia',
                'slug' => 'gatprep-ethiopia',
                'website' => null,
                'email' => null,
                'phone' => null,
                'category_id' => $edTech->id,
                'description' => 'Specialized GAT (General Aptitude Test) preparation app for Ethiopian university admission tests.',
                'target_market' => 'Ethiopian GAT/NGAT candidates',
                'business_model' => 'Free + Premium',
                'threat_score' => 6.0,
                'threat_level' => 'MEDIUM',
                'features' => [
                    'GAT Practice Questions',
                    'Mock Tests',
                ],
            ],
            [
                'name' => 'Nexora Exam',
                'slug' => 'nexora-exam',
                'website' => 'https://nexoraexam.com',
                'email' => null,
                'phone' => null,
                'category_id' => $edTech->id,
                'description' => 'Multi-exam preparation platform covering Grade 6, Grade 8, Grade 12, and University Exit Exam. Strategically close to Ofijan\'s long-term vision.',
                'target_market' => 'Ethiopian students across all education levels (Grade 6 through University)',
                'business_model' => 'Freemium subscription',
                'threat_score' => 8.5,
                'threat_level' => 'HIGH',
                'notes' => 'Follows same multi-exam strategic direction as Ofijan. Student retention through complete lifecycle.',
                'features' => [
                    'Grade 6 Preparation',
                    'Grade 8 Preparation',
                    'Grade 12 Preparation',
                    'Exit Exam Preparation',
                    'Question Bank',
                    'Practice Tests',
                    'Mock Exams',
                    'Subject Filtering',
                ],
                'pricing' => [
                    ['plan_name' => 'Monthly', 'price' => 200, 'currency' => 'ETB', 'billing_cycle' => 'monthly'],
                    ['plan_name' => 'Annual', 'price' => 1000, 'currency' => 'ETB', 'billing_cycle' => 'yearly'],
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'Nexora follows the same multi-exam strategic direction as Ofijan, covering entire student journey.'],
                    ['category' => 'weakness', 'insight' => 'Content complexity across grades, quality control challenges, limited AI and personalization depth.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should build the Education Operating System - not just an exam app, but an AI student intelligence platform.'],
                ],
            ],
            [
                'name' => 'Ethio Exam Prep',
                'slug' => 'ethio-exam-prep',
                'website' => null,
                'email' => 'iconaddis5@gmail.com',
                'phone' => null,
                'category_id' => $edTech->id,
                'description' => 'Mobile exam practice app with past questions, subject summaries, practice quizzes, streak system, and progress tracking.',
                'target_market' => 'Ethiopian students preparing for national exams',
                'business_model' => 'Free + Ads + Premium',
                'threat_score' => 5.5,
                'threat_level' => 'LOW',
                'features' => [
                    'Past Exam Questions',
                    'Subject Categories',
                    'Practice Quizzes',
                    'Subject Summaries',
                    'Score Tracking',
                    'Learning Streaks',
                    'Progress Statistics',
                ],
                'pricing' => [
                    ['plan_name' => 'Monthly Premium', 'price' => 150, 'currency' => 'ETB', 'billing_cycle' => 'monthly'],
                    ['plan_name' => 'Annual', 'price' => 500, 'currency' => 'ETB', 'billing_cycle' => 'yearly'],
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'Gamification through streak system creates good engagement. Simple mobile experience.'],
                    ['category' => 'weakness', 'insight' => 'Limited differentiation, weak learning intelligence, no deep personalization or AI.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should use better gamification (XP, levels, badges) combined with AI coaching and exam prediction.'],
                ],
            ],
            [
                'name' => 'ADStudios Grade 12 Prep',
                'slug' => 'adstudios-grade12',
                'website' => null,
                'email' => 'adstudios36@gmail.com',
                'phone' => '+251 918 056 824',
                'category_id' => $edTech->id,
                'description' => 'Simple Android mobile question bank for Grade 11 and 12 university entrance exam preparation.',
                'target_market' => 'Grade 11-12 Ethiopian students',
                'business_model' => 'Free + Ads + Premium',
                'threat_score' => 5.5,
                'threat_level' => 'LOW',
                'features' => [
                    'Grade 11 Questions',
                    'Grade 12 Questions',
                    'Subject Practice',
                    'Multiple Choice Questions',
                    'Answer Checking',
                    'Offline Access',
                ],
                'insights' => [
                    ['category' => 'threat', 'insight' => 'Represents large category of simple mobile question bank apps - commodity product.'],
                    ['category' => 'weakness', 'insight' => 'No AI, no analytics, no personalization. Easy to copy. Weak monetization.'],
                    ['category' => 'strategy', 'insight' => 'Ofijan should compete on intelligence, not question count. Build student AI profiles and social competition.'],
                ],
            ],
            [
                'name' => 'Star Exams',
                'slug' => 'star-exams',
                'website' => null,
                'email' => null,
                'phone' => null,
                'category_id' => $edTech->id,
                'description' => 'Basic exam preparation mobile app with limited differentiation in the Ethiopian EdTech market.',
                'target_market' => 'Ethiopian students',
                'business_model' => 'Free + Ads',
                'threat_score' => 5.0,
                'threat_level' => 'LOW',
                'features' => [
                    'Basic Exam Practice',
                    'Question Bank',
                ],
            ],
            [
                'name' => 'Exam Time',
                'slug' => 'exam-time',
                'website' => null,
                'email' => null,
                'phone' => null,
                'category_id' => $edTech->id,
                'description' => 'Basic exam practice application for Ethiopian students.',
                'target_market' => 'Ethiopian students',
                'business_model' => 'Free + Ads',
                'threat_score' => 5.0,
                'threat_level' => 'LOW',
                'features' => [
                    'Basic Exam Practice',
                ],
            ],
            [
                'name' => 'Qeleme Exams',
                'slug' => 'qeleme-exams',
                'website' => null,
                'email' => null,
                'phone' => null,
                'category_id' => $edTech->id,
                'description' => 'Freshman preparation niche platform for Ethiopian students entering university.',
                'target_market' => 'Freshman/Ethiopian university preparatory students',
                'business_model' => 'Free + Premium',
                'threat_score' => 5.0,
                'threat_level' => 'LOW',
            ],
            [
                'name' => 'Entrance Tricks',
                'slug' => 'entrance-tricks',
                'website' => null,
                'email' => null,
                'phone' => null,
                'category_id' => $edTech->id,
                'description' => 'Content and community-focused Ethiopian exam preparation platform.',
                'target_market' => 'Ethiopian students',
                'business_model' => 'Community + Content',
                'threat_score' => 4.5,
                'threat_level' => 'LOW',
            ],
            [
                'name' => 'Enlight Softwares',
                'slug' => 'enlight-softwares',
                'website' => null,
                'email' => null,
                'phone' => null,
                'category_id' => $edTech->id,
                'description' => 'App-based Ethiopian exam question collection for student practice.',
                'target_market' => 'Ethiopian students',
                'business_model' => 'Free + Ads',
                'threat_score' => 4.5,
                'threat_level' => 'LOW',
            ],
            [
                'name' => 'Exam Navigator',
                'slug' => 'exam-navigator',
                'website' => null,
                'email' => null,
                'phone' => null,
                'category_id' => $edTech->id,
                'description' => 'Exit exam materials provider for Ethiopian university students.',
                'target_market' => 'Final-year university students',
                'business_model' => 'Free + Premium',
                'threat_score' => 4.5,
                'threat_level' => 'LOW',
                'features' => [
                    'Exit Exam Materials',
                ],
            ],
            [
                'name' => 'HuluLearn',
                'slug' => 'hululearn',
                'website' => null,
                'email' => null,
                'phone' => null,
                'category_id' => $edTech->id,
                'description' => 'Smaller mobile learning app in the Ethiopian EdTech space.',
                'target_market' => 'Ethiopian students',
                'business_model' => 'Free + Premium',
                'threat_score' => 5.5,
                'threat_level' => 'LOW',
            ],
        ];

        foreach ($competitors as $data) {
            $socialData = $data['social'] ?? [];
            $featuresData = $data['features'] ?? [];
            $pricingData = $data['pricing'] ?? [];
            $insightsData = $data['insights'] ?? [];

            $competitor = Competitor::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'category_id' => $data['category_id'],
                    'name' => $data['name'],
                    'description' => $data['description'] ?? null,
                    'website' => $data['website'] ?? null,
                    'country' => 'Ethiopia',
                    'target_market' => $data['target_market'] ?? null,
                    'business_model' => $data['business_model'] ?? null,
                    'threat_score' => $data['threat_score'] ?? 0,
                    'threat_level' => $data['threat_level'] ?? 'LOW',
                    'status' => 'ACTIVE',
                    'notes' => $data['notes'] ?? null,
                ]
            );

            foreach ($featuresData as $featureName) {
                CompetitorFeature::updateOrCreate(
                    [
                        'competitor_id' => $competitor->id,
                        'name' => $featureName,
                    ],
                    ['description' => null]
                );
            }

            foreach ($pricingData as $price) {
                CompetitorPricing::updateOrCreate(
                    [
                        'competitor_id' => $competitor->id,
                        'plan_name' => $price['plan_name'],
                    ],
                    [
                        'price' => $price['price'],
                        'currency' => $price['currency'],
                        'billing_cycle' => $price['billing_cycle'],
                    ]
                );
            }

            foreach ($socialData as $social) {
                $channel = $channels[$social['channel']] ?? null;
                if ($channel) {
                    CompetitorSocialAccount::updateOrCreate(
                        [
                            'competitor_id' => $competitor->id,
                            'channel_id' => $channel,
                            'username' => $social['username'],
                        ],
                        [
                            'account_name' => $social['account_name'],
                            'url' => $social['url'],
                            'followers' => $social['followers'] ?? 0,
                            'status' => 'ACTIVE',
                        ]
                    );
                }
            }

            foreach ($insightsData as $insight) {
                AIInsight::updateOrCreate(
                    [
                        'competitor_id' => $competitor->id,
                        'category' => $insight['category'],
                    ],
                    ['insight' => $insight['insight']]
                );
            }

            if (isset($data['products'])) {
                foreach ($data['products'] as $product) {
                    CompetitorProduct::updateOrCreate(
                        ['competitor_id' => $competitor->id, 'name' => $product['name']],
                        ['description' => $product['description'] ?? null, 'price' => $product['price'] ?? null]
                    );
                }
            }

            if (isset($data['apps'])) {
                foreach ($data['apps'] as $appData) {
                    $app = CompetitorApp::updateOrCreate(
                        ['competitor_id' => $competitor->id, 'name' => $appData['name']],
                        ['app_store_url' => $appData['app_store_url'] ?? null, 'play_store_url' => $appData['play_store_url'] ?? null]
                    );
                    if (isset($appData['reviews'])) {
                        foreach ($appData['reviews'] as $review) {
                            AppReview::updateOrCreate(
                                ['app_id' => $app->id, 'reviewer_name' => $review['reviewer_name'] ?? 'Anonymous'],
                                ['rating' => $review['rating'], 'comment' => $review['comment'] ?? null, 'review_date' => $review['review_date'] ?? now()]
                            );
                        }
                    }
                }
            }

            if (isset($data['content'])) {
                foreach ($data['content'] as $contentData) {
                    $content = CompetitorContent::updateOrCreate(
                        ['competitor_id' => $competitor->id, 'title' => $contentData['title']],
                        ['url' => $contentData['url'] ?? '#', 'type' => $contentData['type']]
                    );
                    if (isset($contentData['topics'])) {
                        foreach ($contentData['topics'] as $topicName) {
                            ContentTopic::firstOrCreate(['name' => $topicName]);
                        }
                    }
                }
            }

            if (isset($data['feature_changes'])) {
                foreach ($data['feature_changes'] as $fc) {
                    $feature = CompetitorFeature::where('competitor_id', $competitor->id)->where('name', $fc['feature_name'])->first();
                    if ($feature) {
                        FeatureChange::updateOrCreate(
                            ['feature_id' => $feature->id, 'change_type' => $fc['change_type']],
                            ['description' => $fc['description'], 'change_date' => $fc['change_date']]
                        );
                    }
                }
            }

            if (isset($data['pricing_history'])) {
                foreach ($data['pricing_history'] as $ph) {
                    $pricing = CompetitorPricing::where('competitor_id', $competitor->id)->where('plan_name', $ph['plan_name'])->first();
                    if ($pricing) {
                        PricingHistory::updateOrCreate(
                            ['pricing_id' => $pricing->id, 'old_price' => $ph['old_price']],
                            ['new_price' => $ph['new_price'], 'changed_at' => $ph['changed_at']]
                        );
                    }
                }
            }

            if (isset($data['social_metrics'])) {
                foreach ($data['social_metrics'] as $sm) {
                    SocialMetric::updateOrCreate(
                        ['competitor_id' => $competitor->id, 'platform' => $sm['platform']],
                        ['followers_count' => $sm['followers_count'], 'engagement_rate' => $sm['engagement_rate'] ?? 0, 'recorded_at' => $sm['recorded_at'] ?? now()]
                    );
                }
            }
        }

        $this->seedProductsForAll();
        $this->seedAppsAndReviews();
        $this->seedContentAndTopics();
        $this->seedDiscoveredEntities();
        $this->seedIntelligenceReports();
        $this->seedIntelligenceAlerts();
        $this->seedMarketingCampaigns();
    }

    private function seedProductsForAll(): void
    {
        $products = [
            'et-exam' => ['ET EXAM Platform' => 'AI-powered multi-exam preparation covering Grade 6-12 and Exit Exams'],
            'ethio-matric' => ['Ethio Matric App' => 'Grade 12 university entrance exam preparation with 500K+ installs'],
            'uniexit' => ['UniExit Platform' => 'University exit exam preparation for 68+ departments'],
            'zegju' => ['Zegju App' => 'Smart exam preparation with analytics and GAT/NGAT focus'],
            'fetena' => ['Fetena.net' => 'Digital textbooks, educational resources, and exam preparation'],
            'ethioexit' => ['EthioExit Platform' => 'University exit exam preparation with health science specialization'],
            'noviq' => ['NOViQ Platform' => 'AI-powered personalized learning and exam preparation'],
            'geez-education' => ['Geez Education Platform' => 'Digital education with courses, bootcamps, and exam prep'],
            'smartethio' => ['SmartEthio Platform' => 'K-12 digital learning with 25K+ curriculum-aligned questions'],
            'smartprep' => ['SmartPrep App' => 'Grade 12 entrance exam preparation with mock exams'],
            'exam-galaxy' => ['Exam Galaxy App' => 'Grade 12 past exams app with offline access and notes'],
            'qmt' => ['QMT Platform' => 'Government-affiliated exam administration and digital learning tools'],
            'ethioexam' => ['EthioExam Platform' => 'Digital archive of past exams and practice materials'],
            'dream-tech-exit' => ['Dream Technologies Exit Exam App' => 'University exit exam preparation mobile app'],
            'exitpass-ethiopia' => ['ExitPass Ethiopia App' => 'University exit exam preparation mobile app'],
            'learnethiopia-gat' => ['LearnEthiopia GAT' => 'Specialized GAT/NGAT preparation platform'],
            'pulsaddis-aterira' => ['PulsAddis / Aterira' => 'GAT and Grade 12 exam preparation platform'],
            'gatprep-ethiopia' => ['GATPrep Ethiopia App' => 'Specialized GAT preparation app'],
            'nexora-exam' => ['Nexora Exam Platform' => 'Multi-exam preparation covering Grade 6 through University'],
            'ethio-exam-prep' => ['Ethio Exam Prep App' => 'Mobile exam practice with past questions and streak system'],
            'adstudios-grade12' => ['ADStudios Grade 12 Prep' => 'Simple Android question bank for Grade 11-12 exams'],
        ];
        foreach ($products as $slug => $items) {
            $competitor = Competitor::where('slug', $slug)->first();
            if (!$competitor) continue;
            foreach ($items as $name => $desc) {
                CompetitorProduct::updateOrCreate(
                    ['competitor_id' => $competitor->id, 'name' => $name],
                    ['description' => $desc, 'price' => null]
                );
            }
        }
    }

    private function seedAppsAndReviews(): void
    {
        $apps = [
            'ethio-matric' => [
                ['name' => 'Ethio Matric', 'play_store_url' => 'com.ethiomatric', 'reviews' => [
                    ['rating' => 4, 'comment' => 'Best app for Grade 12 preparation', 'reviewer_name' => 'Student', 'review_date' => '2026-01-15'],
                    ['rating' => 5, 'comment' => 'Excellent past exam collection', 'reviewer_name' => 'User', 'review_date' => '2026-03-20'],
                ]],
            ],
            'exam-galaxy' => [
                ['name' => 'Exam Galaxy', 'play_store_url' => 'com.examgalaxy', 'reviews' => [
                    ['rating' => 5, 'comment' => 'Great for Grade 12 exam practice', 'reviewer_name' => 'Tigist', 'review_date' => '2026-02-10'],
                    ['rating' => 5, 'comment' => 'Love the offline mode and past exams', 'reviewer_name' => 'Abel', 'review_date' => '2026-04-05'],
                ]],
            ],
            'smartethio' => [
                ['name' => 'SmartEthio', 'play_store_url' => 'com.smartethio', 'reviews' => [
                    ['rating' => 4, 'comment' => 'Good curriculum coverage from Grade 1-12', 'reviewer_name' => 'Teacher', 'review_date' => '2026-01-30'],
                ]],
            ],
            'smartprep' => [
                ['name' => 'SmartPrep', 'play_store_url' => 'com.smartprep', 'reviews' => [
                    ['rating' => 4, 'comment' => 'Good mock exam experience', 'reviewer_name' => 'Student', 'review_date' => '2026-02-28'],
                ]],
            ],
        ];
        foreach ($apps as $slug => $appList) {
            $competitor = Competitor::where('slug', $slug)->first();
            if (!$competitor) continue;
            foreach ($appList as $appData) {
                $app = CompetitorApp::updateOrCreate(
                    ['competitor_id' => $competitor->id, 'name' => $appData['name']],
                    ['app_store_url' => $appData['app_store_url'] ?? null, 'play_store_url' => $appData['play_store_url'] ?? null]
                );
                if (isset($appData['reviews'])) {
                    foreach ($appData['reviews'] as $review) {
                        AppReview::updateOrCreate(
                            ['app_id' => $app->id, 'reviewer_name' => $review['reviewer_name']],
                            ['rating' => $review['rating'], 'comment' => $review['comment'], 'review_date' => $review['review_date']]
                        );
                    }
                }
            }
        }
    }

    private function seedContentAndTopics(): void
    {
        $subjects = [
            'Mathematics', 'English', 'Biology', 'Chemistry', 'Physics', 'History',
            'Geography', 'Economics', 'Civics', 'Amharic', 'ICT', 'General Science',
        ];
        foreach ($subjects as $subject) {
            ContentTopic::firstOrCreate(['name' => $subject]);
        }

        $contentItems = [
            'et-exam' => [
                ['title' => 'Grade 12 Past Exam Collection', 'type' => 'past-exam', 'topics' => ['Mathematics', 'English', 'Biology', 'Chemistry', 'Physics']],
                ['title' => 'University Exit Exam Database', 'type' => 'question-bank', 'topics' => []],
                ['title' => 'AI-Powered Practice Tests', 'type' => 'practice-test', 'topics' => ['Mathematics', 'English']],
            ],
            'fetena' => [
                ['title' => 'Digital Textbook Library', 'type' => 'textbook', 'topics' => $subjects],
                ['title' => 'Video Lesson Collection', 'type' => 'video', 'topics' => ['Mathematics', 'English', 'Biology']],
                ['title' => 'National Exam Past Papers', 'type' => 'past-exam', 'topics' => ['Mathematics', 'English', 'History', 'Geography']],
            ],
            'ethio-matric' => [
                ['title' => 'Grade 12 Past Exams (10+ Years)', 'type' => 'past-exam', 'topics' => ['Mathematics', 'English', 'Biology', 'Chemistry', 'Physics', 'History', 'Geography', 'Economics', 'Civics']],
                ['title' => 'Short Notes Collection', 'type' => 'study-notes', 'topics' => ['Mathematics', 'English', 'Biology', 'Chemistry', 'Physics']],
            ],
            'exam-galaxy' => [
                ['title' => 'Past Exams 2000-2017 EC', 'type' => 'past-exam', 'topics' => ['Mathematics', 'English', 'Biology', 'Chemistry', 'Physics', 'History', 'Geography']],
                ['title' => 'Short Notes by Subject', 'type' => 'study-notes', 'topics' => ['Mathematics', 'English', 'History']],
            ],
            'smartethio' => [
                ['title' => 'Grade 1-12 Curriculum Content', 'type' => 'curriculum', 'topics' => $subjects],
                ['title' => 'Chapter-Based Question Bank', 'type' => 'question-bank', 'topics' => ['Mathematics', 'English', 'Biology', 'Chemistry', 'Physics', 'History', 'Geography']],
            ],
            'geez-education' => [
                ['title' => 'Online Course Library', 'type' => 'course', 'topics' => ['ICT', 'English', 'Mathematics']],
                ['title' => 'Bootcamp Training Materials', 'type' => 'course', 'topics' => ['ICT']],
                ['title' => 'KG-12 Video Lessons', 'type' => 'video', 'topics' => ['Mathematics', 'English', 'General Science']],
            ],
        ];
        foreach ($contentItems as $slug => $items) {
            $competitor = Competitor::where('slug', $slug)->first();
            if (!$competitor) continue;
            foreach ($items as $item) {
                CompetitorContent::updateOrCreate(
                    ['competitor_id' => $competitor->id, 'title' => $item['title']],
                    ['url' => $item['url'] ?? '#', 'type' => $item['type']]
                );
            }
        }
    }

    private function seedDiscoveredEntities(): void
    {
        $entities = [
            ['name' => 'AI-Powered Exam Preparation', 'type' => 'trend'],
            ['name' => 'University Exit Exam Market', 'type' => 'market'],
            ['name' => 'GAT/NGAT Preparation', 'type' => 'segment'],
            ['name' => 'K-12 Digital Learning', 'type' => 'segment'],
            ['name' => 'Telegram-Based EdTech', 'type' => 'channel'],
            ['name' => 'Ethiopian EdTech Ecosystem', 'type' => 'market'],
            ['name' => 'Mobile-First Exam Apps', 'type' => 'trend'],
            ['name' => 'Freemium Education Model', 'type' => 'business-model'],
            ['name' => 'AI Tutoring in Ethiopia', 'type' => 'technology'],
            ['name' => 'Digital Textbook Market', 'type' => 'segment'],
        ];
        foreach ($entities as $entity) {
            DiscoveredEntity::firstOrCreate(
                ['name' => $entity['name'], 'type' => $entity['type']]
            );
        }
    }

    private function seedIntelligenceReports(): void
    {
        IntelligenceReport::updateOrCreate(
            ['title' => 'Ethiopian EdTech Competitive Landscape 2026'],
            [
                'summary' => 'Comprehensive analysis of 27 competitors in the Ethiopian EdTech market. The market is segmented into multi-exam platforms (ET EXAM, Nexora), Grade 12 specialists (Ethio Matric, SmartPrep, Exam Galaxy), exit exam platforms (UniExit, EthioExit, ExitPass, Dream Technologies), AI-first platforms (NOViQ), content platforms (Fetena, Geez Education), K-12 platforms (SmartEthio), and niche players. Key threats identified: ET EXAM (CRITICAL, 9.5), Ethio Matric (CRITICAL, 9.0), UniExit (CRITICAL, 9.0), Zegju (HIGH, 8.8), and NEXORA (HIGH, 8.5).',
                'generated_at' => now(),
            ]
        );
        IntelligenceReport::updateOrCreate(
            ['title' => 'Strategic Recommendations - Ofijan Market Positioning'],
            [
                'summary' => 'Ofijan should differentiate through: (1) AI-powered exam intelligence and blueprint mapping, (2) Full student journey coverage from Grade 6 through university exit exams, (3) Personalized AI tutoring with curriculum knowledge graph, (4) Social competition and gamification, (5) B2B institutional partnerships alongside B2C consumer product.',
                'generated_at' => now(),
            ]
        );
        IntelligenceReport::updateOrCreate(
            ['title' => 'Emerging Threats and Opportunities Report'],
            [
                'summary' => 'NOViQ represents the most strategically important competitor as an AI-native platform. Fetena and Geez Education dominate content and learning relationships. UniExit and EthioExit lead the exit exam niche. Opportunity gap: No Ethiopian EdTech platform combines AI intelligence, multi-exam coverage, personalized learning, and student journey tracking - Ofijan\'s target position.',
                'generated_at' => now(),
            ]
        );
    }

    private function seedIntelligenceAlerts(): void
    {
        $alerts = [
            ['message' => 'ET EXAM has launched new AI-powered features that directly compete with Ofijan\'s value proposition', 'severity' => 'high'],
            ['message' => 'Ethio Matric has reached 500K+ installs - dominant Grade 12 market share', 'severity' => 'high'],
            ['message' => 'UniExit expanded department coverage to 68+ - increasing exit exam market gap', 'severity' => 'medium'],
            ['message' => 'NOViQ is gaining traction as an AI-first education platform in Ethiopia', 'severity' => 'medium'],
            ['message' => 'Fetena.net maintains strong SEO dominance in education content space', 'severity' => 'low'],
            ['message' => 'Nexora Exam is following multi-exam strategy similar to Ofijan\'s roadmap', 'severity' => 'high'],
            ['message' => 'Zegju analytics-driven approach is closest to Ofijan\'s planned intelligence features', 'severity' => 'medium'],
            ['message' => 'Telegram remains the primary distribution channel for EdTech competitors', 'severity' => 'low'],
        ];
        foreach ($alerts as $alert) {
            IntelligenceAlert::updateOrCreate(
                ['message' => $alert['message']],
                ['severity' => $alert['severity'], 'is_read' => false]
            );
        }
    }

    private function seedMarketingCampaigns(): void
    {
        $campaigns = [
            ['name' => 'ET EXAM Social Media Campaign - Q1 2026', 'start_date' => '2026-01-15', 'end_date' => '2026-03-15'],
            ['name' => 'Ethio Matric Exit Exam Push - Q2 2026', 'start_date' => '2026-04-01', 'end_date' => '2026-06-30'],
            ['name' => 'UniExit Department Expansion Campaign', 'start_date' => '2026-02-01', 'end_date' => '2026-05-31'],
            ['name' => 'NOViQ AI Tutor Public Launch', 'start_date' => '2026-03-01', 'end_date' => null],
            ['name' => 'Fetena Textbook Partnership Drive', 'start_date' => '2026-01-01', 'end_date' => '2026-12-31'],
            ['name' => 'Nexora Multi-Exam Platform Launch', 'start_date' => '2026-02-15', 'end_date' => '2026-04-30'],
            ['name' => 'Zegju GAT/NGAT Season Campaign', 'start_date' => '2026-05-01', 'end_date' => '2026-08-31'],
        ];
        foreach ($campaigns as $campaign) {
            MarketingCampaign::updateOrCreate(
                ['name' => $campaign['name']],
                ['start_date' => $campaign['start_date'], 'end_date' => $campaign['end_date']]
            );
        }
    }

    private function seedDigitalChannels(): array
    {
        $channels = [
            ['name' => 'Telegram', 'type' => 'messaging', 'base_url' => 'https://t.me/'],
            ['name' => 'TikTok', 'type' => 'social-video', 'base_url' => 'https://tiktok.com/@'],
            ['name' => 'Facebook', 'type' => 'social-network', 'base_url' => 'https://facebook.com/'],
            ['name' => 'YouTube', 'type' => 'video', 'base_url' => 'https://youtube.com/@'],
            ['name' => 'Twitter/X', 'type' => 'social-network', 'base_url' => 'https://x.com/'],
            ['name' => 'Google Play', 'type' => 'app-store', 'base_url' => 'https://play.google.com/store/apps/'],
            ['name' => 'Website', 'type' => 'web', 'base_url' => ''],
            ['name' => 'Email', 'type' => 'email', 'base_url' => 'mailto:'],
        ];

        $result = [];
        foreach ($channels as $channel) {
            $model = DigitalChannel::updateOrCreate(
                ['name' => $channel['name']],
                $channel
            );
            $result[$channel['name']] = $model->id;
        }
        return $result;
    }
}
