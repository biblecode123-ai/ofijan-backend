<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarketingExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $examId = 10038;
        $deptId = DB::table('departments')
            ->whereIn('name', ['Marketing', 'Marketing Management', 'Marketing Managment'])
            ->value('id');
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        if (!$deptId) {
            $this->command->error('Marketing department not found. Seed departments first (name: Marketing Management).');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => 242, 'code' => 'MKTG-501', 'name' => 'Marketing Exit Exam 2015', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 242, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Marketing Exit Exam 2015 (MKTG-501).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Marketing Exit Exam 2015',
            'description' => '2015 Ethiopian Marketing Exit Examination covering Marketing Management, Consumer Behavior, Marketing Strategy, Digital Marketing, Sales Management, and International Marketing.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => 242,
            'total_time' => 120,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
            [
                'question_text' => 'Which segmentation level is appropriate when customers have clustered preference as automobile industry rather than diffused or homogenous preference?',
                'answer' => 'B',
                'explanation' => 'Clustered preference means consumers fall into distinct groups with similar needs within each group but different needs across groups. This calls for segmentation marketing (multi-segment targeting). Micro marketing (A) targets very small subsegments. Mass marketing (C) is for homogeneous preferences. Niche marketing (D) targets a single narrow segment.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Micro marketing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Segmentation marketing', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Mass marketing', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Niche marketing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'While trying to implement their promotion strategy for international markets firms face legal restriction in foreign markets and hence decide to customize their promotion to differ company requirements. Which of the following statement best describe the above situation?',
                'answer' => 'D',
                'explanation' => '"Think globally, act locally" means the firm maintains a global strategic vision but adapts its marketing/promotion to local market conditions and legal requirements. Option C reverses the phrase and is incorrect.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Apply globally standardized communication strategy', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The world is big market', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Acts globally think locally', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Think globally act locally', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The dominant method of distributing convenience product is',
                'answer' => 'D',
                'explanation' => 'Convenience products require maximum market coverage, so intensive distribution (through as many outlets as possible) is dominant.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Selective distribution', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Direct distribution', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Exclusive distribution', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Intensive distribution', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following concept dividing a market into smaller groups of buyers with distinct needs characteristics or behavior who might separate products or marketing mixes?',
                'answer' => 'A',
                'explanation' => 'Market segmentation is the process of dividing a market into smaller groups of buyers with distinct needs, characteristics, or behaviors. Targeting (C) is selecting which segments to serve. Positioning (D) is arranging the offer to occupy a clear place in the target customer\'s mind.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Market segmentation', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Market differentiation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Market targeting', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Market positioning', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assuming that sales forecasted for 2025 for coffee was 18,000 cuntals per year and actual sales for the coffee was 15,000 cuntals and smoothing constant of 0.70, what will be sales forecasted for the year 2024? FD(t+1) = FDt + α(ADt − FDt)',
                'answer' => 'A',
                'explanation' => 'Exponential smoothing: FD(t+1) = FDt + α(ADt − FDt) = 18,000 + 0.70(15,000 − 18,000) = 18,000 + 0.70(−3,000) = 18,000 − 2,100 = 15,900.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '15,900', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '15,890', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '15,750', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '15,100', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statement best explain branding',
                'answer' => 'A',
                'explanation' => 'Branding is about creating and bundling favorable perceptions, associations, and meanings about a brand in the minds of consumers. It is broader than just naming (B) or physical attributes (C).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is the process of bundling favorable perceptions about a brand', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'It is the function of naming new products', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It focuses on the physical and tangible attributes of a product', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It is the process of creating products that satisfy customers need', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When we frame in terms of the hierarchy of effect model, one hierarchy is awareness, the right research question to formulate for awareness is:',
                'answer' => 'B',
                'explanation' => 'Awareness in the hierarchy of effects model refers to brand knowledge. The correct research question is: "What percent of the market knows about your brand?" Option A measures intention/purchase (a later stage). Options C and D measure preference and loyalty (later stages).',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'What percent of the market intend to buy your brand the next time they purchase the product?', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'What percent of the market knows about your brand?', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'What percent of the market prefers your brand over competitors?', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'What percent of the market is loyal to your brand?', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Types of E-business that involve a manufacturer and wholesaler, or wholesaler and retailer is',
                'answer' => 'B',
                'explanation' => 'Transactions between a manufacturer and wholesaler, or wholesaler and retailer, are business-to-business (B2B) e-business.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'B2C', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'B2B', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'C2C', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'B2G', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If in a given market there are four manufacturers who contact four retailers directly, determine the number of contacts needed for all manufacturers to contact all retailers',
                'answer' => 'B',
                'explanation' => 'Number of contacts = number of manufacturers × number of retailers = 4 × 4 = 16.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '20', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '16', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '18', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '14', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statement is NOT correct',
                'answer' => 'C',
                'explanation' => 'The dominant form of distributing shopping goods is selective distribution through intermediaries, not direct distribution. A, B, and D are correct statements.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A form of indirect distribution is when firms sell via wholesaler', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The less dense the market, the more likely it is that intermediary will be used', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The dominant form of distributing shopping goods is direct', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'If the market is large, the use of intermediary is more likely to be needed because of the high transaction costs if serving large numbers of individual customers', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following livestock and meat marketing functions brings together cattle for slaughter, for fattening, or for breeding herds?',
                'answer' => 'D',
                'explanation' => 'Assembly of livestock brings together cattle for slaughter, fattening, or breeding herds.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Livestock and meat processing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Grading of livestock and carcasses', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Livestock and meat consumption', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Assembly of livestock and meat', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following contracts provides the old holder of the contract the right but NOT the obligation to buy or sell?',
                'answer' => 'B',
                'explanation' => 'An option contract gives the holder the right, but not the obligation, to buy or sell an underlying asset.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Swap contract', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Option contract', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Futures contract', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Spot contract', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When a customer develops attitude towards a given brand as a result of prior knowledge of the brand. His attitude is said to be primarily influenced by the component of attitude?',
                'answer' => 'A',
                'explanation' => 'The cognitive component of attitude relates to beliefs and knowledge. Prior knowledge influences the cognitive component. Affective (C) relates to feelings, and behavioral (D) relates to actions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cognitive', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Collective', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Affective', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Behavioral', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to BCG matrix a strategic business unit having high growth potential and low relative market share is called',
                'answer' => 'D',
                'explanation' => 'High growth + low relative market share = question mark (problem child). Star = high growth + high share. Cash cow = low growth + high share. Dog = low growth + low share.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Star', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Cash cow', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Dog', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Question mark', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The microenvironment consists of',
                'answer' => 'C',
                'explanation' => 'The microenvironment includes actors close to the company: the company itself, suppliers, intermediaries, customers, competitors, and publics. The competitive environment is part of the microenvironment. Political, cultural, and technological environments are part of the macroenvironment.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The political environment', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The cultural environment', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The competitive environment', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The technological environment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following tools offer marketers with the possibility of delivering personalized messages to customers',
                'answer' => 'B',
                'explanation' => 'E-mail allows personalized, targeted messages. Flyers, newspapers, and magazines are mass media.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Flyers', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'E-mail', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Newspaper', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Magazine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Question is really two different questions posed in one question',
                'answer' => 'A',
                'explanation' => 'A double-barreled question asks two questions in one, making it difficult to answer accurately.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A double barreled', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A leading', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A positively framed', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'An ambiguous', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Strategic management is interdisciplinary; it might require changing organizational culture hence is involved',
                'answer' => 'C',
                'explanation' => 'Changing organizational culture involves organizational behavior, which is interdisciplinary with strategic management.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Economics', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Information technology', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Organizational behavior', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Finance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Customers who are more likely to engage in negative word of mouth to friends and relatives and switch providers than are others with an average propensity to complain to the provider',
                'answer' => 'A',
                'explanation' => '"Irates" are customers who are more likely to engage in negative word of mouth and switch providers. Passives (B) are less likely to complain. Activists (C) complain to the provider. Voices (D) are not a standard category in this context.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Irates', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Passives', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Activists', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Voices', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is NOT a typical characteristics of agricultural products',
                'answer' => 'A',
                'explanation' => 'Agricultural products typically have inelastic supply in the short run (due to biological lags), not elastic supply. Seasonality and perishability are typical characteristics. Inelasticity of demand is also typical for food products.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Elasticity of supply', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Seasonality', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Perishability', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Inelasticity of demand', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Since strategic marketing management requires firms to assess their environment and take proactive decision to exploit opportunities, hence strategic marketing management involves;',
                'answer' => 'A',
                'explanation' => 'Taking proactive decisions to exploit opportunities is entrepreneurship. The other options are also involved in strategic marketing, but entrepreneurship best captures the proactive opportunity-seeking behavior described.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Entrepreneurship', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Multidiscipline', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Online analysis', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Global realities', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following types of advertising includes message directed at retailer, wholesaler, and distributer as well as industrial purchasers?',
                'answer' => 'A',
                'explanation' => 'B2B (business-to-business) advertising targets retailers, wholesalers, distributors, and industrial purchasers.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'B2B advertising', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Institutional advertising', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Brand advertising', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Retail advertising', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If you are required to prepare documentation for the export of animal and food product you would process sanitary and health inspection of the export item and get',
                'answer' => 'B',
                'explanation' => 'Sanitary and health inspection of animals and food products for export results in a quarantine certificate.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Consular invoice', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Quarantine certificate', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Import license', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Insurance certificate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Since employee satisfaction and customer satisfaction are inextricably linked, service providers must be enabled with the required level of skills, abilities, tools and motivations. This is reflection of;',
                'answer' => 'B',
                'explanation' => 'Internal marketing means enabling employees through training, motivation, and tools so they can deliver customer satisfaction.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Interactive marketing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Internal marketing', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Relation marketing', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Extranet marketing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is NOT correct about the introduction stage of product life cycle.',
                'answer' => 'A',
                'explanation' => 'During the introduction stage, product availability at the final point of purchase is critical, not less. B, C, and D are correct.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'During the introductory stage, the need for product availability is less at final point of purchase', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'During the introductory stage, it is imperative for the channel manager to assure that the channel members can provide adequate market coverage for product', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'During the introductory stage, strong promotional efforts are needed to launch the product', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'During the introductory stage, company should build primary demand', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assume you are just hired as a marketing manager for a given firm and the CEO requested you to identify the strategic group of the firm. What criteria do you use to the same?',
                'answer' => 'B',
                'explanation' => 'A strategic group consists of firms producing similar products, selling to the same market, at similar price ranges, and with similar assets. Option B captures this best.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Firms operating in the same geographic market and having similar distribution strategies', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Firms producing similar products, selling to the same market, at similar range of price and have similar assets', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Firms with similar organizational structures and management styles', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Firms with similar promotional strategies and advertising budgets', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Safe and reliable transportation provided by rail travel service, career enhancement opportunities provided by learning institution and rest and recuperation provided by hotel are example of',
                'answer' => 'B',
                'explanation' => 'These are core benefits that customers seek — the core product. Augmentation (C) would be additional services like warranties or loyalty programs.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Service as an organization', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Service as core product', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Service as product augmentation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Service as product support', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Brand might reflect different personality. A brand characterized by down to earth, honest and wholesome attributes is the best matched with which of the following personality',
                'answer' => 'A',
                'explanation' => 'Sincerity brand personality includes traits like down-to-earth, honest, wholesome, and cheerful.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sincerity', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Sophistication', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Competence', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ruggedness', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A movie theater offering 4 sessions during the month of June for 200 birr is an example of',
                'answer' => 'D',
                'explanation' => 'A multiple-use price discount (or multi-use ticket) allows repeated use over a period. Price bundling (A) combines different products. Yield management (B) adjusts prices based on demand. Differential pricing (C) charges different prices to different segments.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Price bundling', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Yield management', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Differential pricing', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Multiple use price discount', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following terms describes the relationship and the extent to which customers feel attached to the brand',
                'answer' => 'D',
                'explanation' => 'Brand resonance describes the nature of the relationship and the extent to which customers feel in sync/attached to the brand.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Brand mantra', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Brand image', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Brand personality', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Brand resonance', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of following statement is correct',
                'answer' => 'D',
                'explanation' => 'At maturity, sales reach their peak. At growth, sales are rising rapidly. A, B, and C describe maturity or decline, not growth.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'At the growth stage of product life cycle sales is declining', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'At the growth stage of product life cycle sales has leveled off', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'At the growth stage of product life cycle sales is stagnant', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'At the maturity stage of product life cycle sales reach peak', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In Ethiopian culture, communications are indirect and the context of the message is more important than the words in conveying meaning. Such kind of cultures is considered as in international marketing environment',
                'answer' => 'D',
                'explanation' => 'High-context cultures rely heavily on context, non-verbal cues, and indirect communication. Low-context cultures rely on explicit words.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'National context culture', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'International context culture', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Low context culture', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'High context culture', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Chevrolet, an American car brand while trying to enter into middle east market, assessed the need to customize its cars\' engines to sustain the hot weather in the region. Chevrolet is trying to complying with:',
                'answer' => 'C',
                'explanation' => 'Customizing engines for hot weather is a climatic (environmental) requirement.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Legal requirement', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Technological requirement', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Climatic requirement', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Economic requirement', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not true',
                'answer' => 'C',
                'explanation' => 'Marketing deals primarily with customers, not suppliers. While suppliers are part of the microenvironment, marketing\'s core focus is customer relationships. C is the false statement.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'One goal of marketing is to keep and grow current customers and by delivering value and satisfaction', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Marketing is basically engage in serving customers', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Marketing, more than any other business function deals with suppliers', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'One goal of marketing is to attract new customers by promising superior value', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is NOT a qualitative technique of making forecast',
                'answer' => 'A',
                'explanation' => 'Time series analysis is a quantitative forecasting technique. Delphi, executive opinion panels, and test marketing are qualitative.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Time series analysis', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Delphi method', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Panels executive opinion', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Product testing and test marketing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Identify the correct statement:',
                'answer' => 'A',
                'explanation' => 'Market offerings include both tangible and intangible attributes (goods, services, experiences). B, C, and D are incorrect because market offerings include services, persons, places, organizations, information, and ideas.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Market offerings may include with intangible attributes', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Market offerings are limited to physical products', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Market offerings excludes entities, such as persons, places, organizations, information and idea', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Market offerings don\'t include service', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which sales promotion techniques does MOENCO apply if it offers consumers free laptops in return for purchasing a 4 wheel automobile',
                'answer' => 'C',
                'explanation' => 'A premium is a gift or incentive offered for purchasing a product. A free laptop with a car purchase is a premium.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Coupons', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Samples', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Premium', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Rebates', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Is accumulation of prior learning experience',
                'answer' => 'B',
                'explanation' => 'Memory is the accumulation of prior learning experiences. Forgetting (D) is the loss of memory. Extinction (C) is the disappearance of a learned response.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Understanding', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Memory', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Extinction', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Forgetting', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the main advantages associated with geographic based sales organization structure:',
                'answer' => 'B',
                'explanation' => 'A geographic sales structure has relatively low cost because it minimizes travel and duplication. Specialization of selling skill (A) is an advantage of product-based structures.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Specialization of selling skill', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Relatively low cost', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Greater attention given to new product', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Good knowledge of application', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extranet are:',
                'answer' => 'C',
                'explanation' => 'An extranet is an intranet extended to authorized external parties such as suppliers, customers, or collaborating companies. Option D describes an intranet.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Limited to information to pertinent to the company, often proprietary and sensitive information', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Any individual with dial up access or LAN', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Authorized group from collaborating companies', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Authorized employees only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Is set of interdependent organization involved in the process of making a product or service available for use or consumption by the consumer or business users:',
                'answer' => 'A',
                'explanation' => 'A marketing channel is a set of interdependent organizations involved in making a product or service available for consumption.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Marketing channel', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Piggy back', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Market participant', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Jobber', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a level of market segmentation known as the "shotgun" approach firms are scattering their marketing effort to unidentified or unclassified',
                'answer' => 'C',
                'explanation' => 'Mass marketing (undifferentiated marketing) is the "shotgun" approach — scattering marketing effort broadly to all buyers.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Concentrated marketing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Segment marketing', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Mass marketing', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Niche marketing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following new product organization approach requires to move the new product from the idea generation stage to the product introduction stage complete with service, technical assistance, and performance feedback',
                'answer' => 'D',
                'explanation' => 'A new product venture team is a cross-functional group that takes a new product from idea generation through to introduction, including service, technical assistance, and feedback.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'New product committee', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Product manager', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'New product department', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'New product venture team', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Are firms whose business is so important and its loss could significantly impair the marketers\' sales volume, profitability or corporate image',
                'answer' => 'A',
                'explanation' => 'Key accounts (major accounts) are firms whose business is so important that its loss could significantly impair the marketer\'s sales volume, profitability, or corporate image.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Key accounts', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Marginal accounts', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Prospect accounts', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Regular accounts', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is the first step in the personal selling process',
                'answer' => 'C',
                'explanation' => 'Prospecting (identifying potential customers) is the first step in the personal selling process, followed by pre-approach, approach, presentation, handling objections, closing, and follow-up.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Presentation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Pre-approach', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Prospecting', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Approaching', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to the gaps model of the service quality, different actually delivered by front line service personal on a day to day and specified by manager',
                'answer' => 'D',
                'explanation' => 'Gap 3 is the difference between service quality specifications and the service actually delivered (service performance gap). Gap 1 = knowledge gap. Gap 2 = standards gap. Gap 4 = communication gap.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Gap 1', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Gap 4', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Gap 2', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Gap 3', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Service is based on the assumption that all events have antecedents that are subject to identification and logical understanding',
                'answer' => 'C',
                'explanation' => 'Deterministic service assumes all events have identifiable antecedents and can be logically understood.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cumulative', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Verifiable', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Deterministic', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Empirical', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If firm A is directly engaged in manufacturer\'s marketing products and but sell products to foreign market the firm is used to be ______ stages.',
                'answer' => 'A',
                'explanation' => 'If a firm is directly engaged in manufacturing and marketing products and also sells to foreign markets, it is in the regular/continuous exporting stage.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Regular marketing', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Infrequent marketing', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'No direct marketing', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Indirect marketing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'How does timing and complexity influences consumer behaviors',
                'answer' => 'C',
                'explanation' => 'Complex products involve more extensive decision processes (information search, evaluation, etc.). A is incorrect — shorter timing usually means simpler, more routine behavior. D is incorrectly worded.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The shorter the timing the more complex behavior', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'If the decision is simple the customers are significantly time to consume product', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'When customers buy complex product a lot of process', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'When customers have short time for purchase the are involved more process', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Brand line Philips and Sony these products line are good example of',
                'answer' => 'A',
                'explanation' => 'Philips and Sony are family brands — a single brand name used across multiple product lines. A parent brand (B) is the overarching brand, but family brand is the more precise term here.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Family brand', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Parent brand', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Product brand', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Sub brand', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following marketing mix directly relating to channel management',
                'answer' => 'B',
                'explanation' => 'Place (distribution) directly relates to channel management.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Promotion', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Place', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Product', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Price', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which cannot be considered brand elemental',
                'answer' => 'B',
                'explanation' => 'Brand elements include names, logos, symbols, characters, slogans, jingles, and packaging. Price is not a brand element.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Design', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Price', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Logo', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Name', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If brewery company introduce non alcoholic drink to enter into country that does not allow the production of alcoholic it trying to',
                'answer' => 'B',
                'explanation' => 'The brewery is adapting its product to comply with legal/regulatory requirements (countries that do not allow alcohol production). This is legal adaptation.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Technological management', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Legal adaptation', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Cultural adaptation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Economic adaptation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following industrial products requires significant financial expenditures so that marketer may have to credit to the buyer, assist buyer securing funds or loans or the buyer licensing agreements',
                'answer' => 'D',
                'explanation' => 'Capital equipment (installations) involves major financial expenditures and often requires financing assistance, loans, or leasing arrangements.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Accessory equipment', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Maintenance, repair', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Process material', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Capital equipment and investment', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is true about structured interviews',
                'answer' => 'C',
                'explanation' => 'Structured interviews are more reliable because they use a standardized set of questions and rating scales.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Less reliable than unstructured', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It gives interviewers more it deciding on the order and format questions during interview', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is more reliable than unstructured', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It varies question form and type for each applicant', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is operational definition of construct: "demographics"',
                'answer' => 'C',
                'explanation' => 'Demographics are operationalized as age, gender, income, education, etc.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The number who knows a product', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The percent who bought product', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'How old, what gender and so on the respondent', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'How number of respondent heard the product', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Imagine that you target to customer based on intent to buy and not likelihoods of buy',
                'answer' => 'C',
                'explanation' => 'Direct marketing targets customers based on intent to buy (e.g., response to direct mail, catalogs, or online ads) rather than general likelihood.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Store signage', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Search engine optimization', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Direct marketing', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Mass marketing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The service quality dimensions the ability to perform the promised service dependably and accurately',
                'answer' => 'A',
                'explanation' => 'Reliability is the ability to perform the promised service dependably and accurately.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Reliability', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Responsiveness', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Assurance', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Empathy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Is system of economic action and business enterprise characterized by the absence of profit and the primary function of distribution of goods and services',
                'answer' => 'B',
                'explanation' => 'A cooperative is characterized by the absence of profit as a primary motive and focuses on distributing goods and services to members.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Share company', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Cooperative', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Sole proprietorship', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Private limited company', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Rolex watch and BMW to new automobile.',
                'answer' => 'A',
                'explanation' => 'Rolex and BMW are specialty goods — high-priced, unique, and purchased with special effort and brand insistence.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Specialty goods', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Convenient goods', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Unsought goods', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Shopping goods', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A type of sampling approach with the researcher ask respondent to promote the name of additional respondents',
                'answer' => 'B',
                'explanation' => 'Snowball sampling asks respondents to refer additional respondents.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Convenient sampling', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Snow ball', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Quota', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Simple random sample', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In which of the following price discovery systems does the systems shift the locus of price discovery from gate in a public market price where all buyers and seller\'s and supply and demand represented?',
                'answer' => 'D',
                'explanation' => 'Organized, central market pricing brings buyers and sellers together in a public market where supply and demand determine prices.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Individual, decentralized regulation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Formula pricing systems', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Administered pricing', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Organized, central market pricing', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following advantage of focus group researchers',
                'answer' => 'B',
                'explanation' => 'Focus groups work well with respondents because they allow interaction and probing. A is false (data integration is subjective), C is false (focus groups are not representative), D is false (cost per participant can be high).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Integration of data from focus group is objective', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'They work well with respondent', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Focus group respondent represent all population', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The cost per participant is low in focus groups', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'This exists whenever one participant in a market more resources than other is',
                'answer' => 'D',
                'explanation' => 'Asymmetry exists when one market participant has more resources or information than another.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Imperfect market', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Complementary market', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'First-mover advantage', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Asymmetry', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The abilities to perform special task that involve certain method of practice',
                'answer' => 'A',
                'explanation' => 'Technical skills are the abilities to perform specialized tasks involving specific methods or practices.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Technical skills', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Conceptual skill', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Interpersonal skill', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Communication skill', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One the key characteristic of consumer behavior is',
                'answer' => 'C',
                'explanation' => 'Consumer behavior is dynamic — it changes over time and across situations. It is not static (A), not the same for everyone (B), and not independent of social influences (D).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Static behavior', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Same behavior everyone', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Dynamic behavior', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Independent behavior', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A type of studies which measures population only one point in time are called',
                'answer' => 'A',
                'explanation' => 'Cross-sectional studies measure a population at a single point in time. Longitudinal studies measure over time.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cross-sectional studies', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Longitudinal studies', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Panel studies', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Omnibus studies', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An international entry mode which suitable for minerals exploration under contract construct facility, provide technology, train staff and hand of understanding of clients is',
                'answer' => 'B',
                'explanation' => 'A turnkey operation involves constructing a facility, providing technology, training staff, and handing over the fully operational facility to the client.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Joint venture', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Turnkey', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Management contract', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Franchising', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A type of sales manager style that supports their sales team members through every step, from prospecting to closing deals.',
                'answer' => 'C',
                'explanation' => 'A coaching style supports team members through every step of the sales process, providing guidance and development.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Directive', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Supportive', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Coaching', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Participative', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is paid non-personnel communication by identified sponsor.',
                'answer' => 'A',
                'explanation' => 'Advertising is paid, non-personal communication by an identified sponsor. Publicity (B) is unpaid.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Advertising', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Publicity', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Sales promotion', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Direct marketing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'IBM, offers many hardware and software application to different segments of the computers markets is good examples of',
                'answer' => 'C',
                'explanation' => 'IBM offering many hardware and software applications to different segments of the computer market is an example of multi-segment targeting (differentiated marketing).',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Product-line stretching', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Market segmentation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Multi-segment targeting', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Product differentiation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If the customer of age of 65 negative attitude towards an amusement park by youngsters, which of the following attitudes demonstration the best',
                'answer' => 'A',
                'explanation' => 'The ego-defensive function of attitudes protects the person\'s self-image. An older person\'s negative attitude toward a park for youngsters may protect their self-concept.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ego defensive function', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Age defensive function', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Knowledge function', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Discrimination function', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The numbers of level in channel cannot be',
                'answer' => 'B',
                'explanation' => 'A 2-level channel is not the most direct; a 1-level (zero-level) channel is the most direct (manufacturer to user). The statement in B is incorrect, making it the answer to "cannot be."',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '1 level_which is the most direct (manufactures user)', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '2 level_which is the most direct (manufactures user)', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '3 level_which involves one intermediate', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '4 level_which involves two intermediary', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to the value prospective of a brand value refers to the psychological aspect of the customer, what they want to reveal to others through a brand.',
                'answer' => 'A',
                'explanation' => 'Expressive value refers to the psychological aspect of what customers want to reveal to others through a brand.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Expressive', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Behavioural', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Central', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Functional', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '______ of transportation is the time required to complete a specific movement',
                'answer' => 'A',
                'explanation' => 'Speed is the time required to complete a specific movement.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Speed', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Consistency', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Collaboration', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Reliability', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following business product lines are different options of accessories and options to complement the catalog product offered',
                'answer' => 'B',
                'explanation' => 'Proprietary and catalog products include accessories and options that complement the catalog products offered.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Custom-designed products', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Proprietary and catalog products', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Custom-built products', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Industrial services', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is NOT a necessary reason driving firms to go for international marketing?',
                'answer' => 'A',
                'explanation' => 'Trade restrictions are a barrier to international marketing, not a reason driving firms to go international. B, C, and D are reasons.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Trade restriction', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Market diversification', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Inflation and price moderation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Growth of overseas market', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following refers to the act of designing the company\'s offerings and image so that they may occupy a meaningful and competitive place on the target customer\'s minds',
                'answer' => 'B',
                'explanation' => 'Positioning is designing the company\'s offering and image to occupy a meaningful and competitive place in the target customer\'s mind.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Branding', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Positioning', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Segmentation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Differentiation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following types of promotional mix is an interactive process where responses from buyers are recorded in a database for building profiles of potential customers and providing marketing information for more efficient targeting',
                'answer' => 'A',
                'explanation' => 'Direct marketing is interactive and records buyer responses in a database for profiling and targeting.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Direct marketing', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Advertising', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Sales promotion', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Public relations', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Consumers feel shy to make same purchase in some public sense marketers facilitate their purchase information to be private or confidential, which of the following characteristics best explains consumer motivation feel in their practice?',
                'answer' => 'B',
                'explanation' => 'Hidden motives explain why consumers may feel shy about certain purchases and prefer privacy/confidentiality.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Consumers have thirst variety', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Consumers have hidden motives', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Consumers desire order in the world', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Consumers motivation are valance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following cannot be instance for diversification strategy',
                'answer' => 'C',
                'explanation' => 'A bakery starting a pastry business is related diversification (or product-line extension within the same industry), not true diversification. A, B, and D are unrelated diversification examples.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Furniture company enter into real state business', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Painting factory acquire into hospital', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Bakery start pastry business', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Food processing enter into computer maintenance business', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Identify the wrong statement about regarding characteristic of strategic management',
                'answer' => 'D',
                'explanation' => 'Strategic management does not assume the future as duplication of the past. It is proactive, long-term oriented, and external market oriented. D is the wrong statement.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is proactive', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It is long term oriented', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is external market oriented', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It assumes the future as duplication', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Building personal relationship with customer in such that the healthy club and Restaurant manager knows her customers personally or the private school principal knows the student parent and bank manager knows the business customers and financing history, and requirements helps to provide',
                'answer' => 'A',
                'explanation' => 'Personal relationships provide social benefits (familiarity, friendship, personal recognition).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Social benefits', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Financial benefits', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Special treatment', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Confidence benefit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Identify the program multiplier that does not belong to marketing program investment',
                'answer' => 'A',
                'explanation' => 'Marketing program investment multipliers include distinctiveness, consistency, and sustainability. Relevance is not typically listed as a program multiplier in this framework.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Relevance', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Distinctiveness', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Consistency', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Sustainability', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Poultry brand named Kukullu, using the image of fancy chicken is applying the secondary brand association through:',
                'answer' => 'A',
                'explanation' => 'Using a character (fancy chicken) creates secondary brand associations through characters.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Character', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Country of origin', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Event', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Licensing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When a tv commercial interrupt a person while he is watching a football game, the commercial is said to be causing',
                'answer' => 'A',
                'explanation' => 'Involuntary attention is captured without the viewer\'s intention, such as a commercial interrupting a game.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Involuntary attention', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Planned attention', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Spontaneous attention', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'No attention', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is correct?',
                'answer' => 'D',
                'explanation' => 'A bullish view means expecting prices to rise, so the speculator takes a long position (buys). A bearish view means expecting prices to fall, so the speculator takes a short position (sells).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A speculator with a bearish view will buy commodities in the market', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A speculator with a bullish market view will take a short position in the market', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A speculator with a bearish view will take a long position in the market', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A speculator with a bullish market view will take a long position in the market', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A car assembly company in Ethiopia advertises the benefit the newly assembled automobiles in terms of it fuel consumption, availability of spare parts after sales service, and fair price value proposition. What type of advertising appeal used by the company',
                'answer' => 'B',
                'explanation' => 'Rational appeal focuses on functional benefits such as fuel consumption, spare parts availability, after-sales service, and fair price.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Fear appeal', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Rational appeal', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Emotional appeal', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Scarcity appeal', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Given the following linear equation y = a + bx, where x is the result of an aptitude test and y is the job performance then aptitude test has',
                'answer' => 'A',
                'explanation' => 'If b is positive in the linear equation y = a + bx, then aptitude test (x) has a positive effect on job performance (y).',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A positive effect on job performance', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A neutral effect on job performance', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A negative effect on job performance', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'An unknown effect on job performance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Is a coordination of all marketing communication tools, avenue and source within the company into seamless program that maximize the impact on consumer and end-user at a minimal cost',
                'answer' => 'C',
                'explanation' => 'Integrated marketing communication (IMC) coordinates all marketing communication tools into a seamless program.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Promotion management', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Advertising management', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Integrated marketing communication', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Sales management', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is among the primary objective of conducting marketing analysis',
                'answer' => 'C',
                'explanation' => 'A primary objective of marketing analysis is to understand dynamic market trends. Identifying competitors (B) is part of it, but understanding trends is more fundamental.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To learn the stakeholder in the market', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'To identify the competitor in the market', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To understand the dynamic trend in the market', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'To propose market penetration strategy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In modern personal selling, organization emphasis is on',
                'answer' => 'C',
                'explanation' => 'Modern personal selling emphasizes the customer and building long-term relationships, not just making a sale.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sale', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Cost', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Customer', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Profit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which advertising objective is to be achieve when an electronic advertisement produce and broadcast for the purpose of making consumer know about the existence of the brand in the market',
                'answer' => 'A',
                'explanation' => 'Making consumers know about the brand\'s existence is the awareness objective.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Awareness', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Action', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Conviction', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Comprehension', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is the most appropriate definition of negotiation in a marketing context?',
                'answer' => 'B',
                'explanation' => 'Negotiation is a process of reaching an agreement between two or more parties with different interests. It is a key skill in business marketing and sales.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A process of convincing customers to buy a product at the highest possible price', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A process of reaching an agreement between two or more parties with different interests', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'A process of advertising a product to a target market', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A process of distributing products to retailers', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following best defines consumer behavior?',
                'answer' => 'A',
                'explanation' => 'Consumer behavior is the study of how individuals, groups, and organizations select, buy, use, and dispose of goods, services, ideas, or experiences to satisfy their needs and wants.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The study of how consumers make decisions to spend their available resources on consumption-related items', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The study of how products are manufactured and distributed', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The study of how companies set prices for their products', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The study of how advertising agencies create campaigns', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following best describes line visibility in retailing?',
                'answer' => 'B',
                'explanation' => 'Line visibility refers to the extent to which a product line is visible to shoppers in a retail environment, which affects purchase decisions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The number of products displayed on a shelf', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The extent to which a product line is visible to shoppers in a store', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The total sales of a product line', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The advertising budget for a product line', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following best describes e-distribution?',
                'answer' => 'B',
                'explanation' => 'E-distribution refers to the use of electronic channels (e.g., the internet, mobile apps) to distribute products and services to consumers.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The physical transportation of goods from manufacturer to retailer', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The use of electronic channels, such as the internet, to distribute products and services to consumers', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The distribution of electronic products such as computers and phones', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The distribution of electricity to homes and businesses', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following best defines business marketing?',
                'answer' => 'B',
                'explanation' => 'Business marketing (B2B marketing) refers to the marketing of products and services to organizations (businesses, governments, institutions) for use in the production of other goods and services or for resale.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Marketing of products and services to individuals for personal consumption', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Marketing of products and services to organizations for use in the production of other goods and services', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Marketing of products and services to government agencies only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Marketing of products and services to retailers only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is the correct sequence of the new product development process?',
                'answer' => 'A',
                'explanation' => 'The correct sequence is: Idea generation → Concept testing → Business analysis → Product development → Test marketing → Commercialization. Option C reverses concept testing and business analysis.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Idea generation → Concept testing → Business analysis → Product development → Test marketing → Commercialization', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Concept testing → Idea generation → Product development → Business analysis → Test marketing → Commercialization', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Idea generation → Business analysis → Concept testing → Product development → Test marketing → Commercialization', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Business analysis → Idea generation → Concept testing → Product development → Test marketing → Commercialization', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is the correct order of the consumer adoption process?',
                'answer' => 'A',
                'explanation' => 'The consumer adoption process follows: Awareness → Interest → Evaluation → Trial → Adoption. This is the standard Rogers adoption process model.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Awareness → Interest → Evaluation → Trial → Adoption', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Interest → Awareness → Trial → Evaluation → Adoption', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Awareness → Evaluation → Interest → Trial → Adoption', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Trial → Awareness → Interest → Evaluation → Adoption', 'is_correct' => 0],
                ]
            ],
        ];

        foreach ($questions as $questionData) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $questionData['question_text'],
                'answer' => $questionData['answer'],
                'explanation' => $questionData['explanation'],
                'bloom_level' => $questionData['bloom_level'],
                'question_type' => 'mcq',
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($questionData['options'] as $option) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_label' => $option['option_label'],
                    'option_text' => $option['option_text'],
                    'is_correct' => $option['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Marketing Exit Exam 2015 seeded successfully with ' . count($questions) . ' questions.');
    }
}
