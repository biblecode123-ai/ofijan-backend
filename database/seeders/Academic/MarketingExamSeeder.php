<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MarketingExamSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $examTitle = 'Marketing Exit Exam 2018';
        
        // 1. Get or Create Category
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        if (!$categoryId) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'created_at' => $now,
                'updated_at' => $now
            ]);
        }

        // 2. Create Exam
        DB::table('exams')->where('exam_title', $examTitle)->delete();
        $examId = DB::table('exams')->insertGetId([
            'exam_title' => $examTitle,
            'category_id' => $categoryId,
            'department_id' => null,
            'is_active' => 1,
            'total_time' => 120,
            'created_by' => 1,
            'created_at' => $now,
            'updated_at' => $now
        ]);

        // 3. Questions Data
        $questions = [
            [
                'topic' => 'General Marketing',
                'text' => '_______________ compares the means of two independent groups in order to determine whether there is statistical evidence that the associated population means are significantly different.',
                'explanation' => '_______________ compares the means of two independent groups in order to determine whether there is statistical evidence that the associated population means are significantly different.',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Chi-square ($X^2$) Tests', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Paired Samples T-Test', 'is_correct' => false],
                ['label' => 'c', 'text' => 'One-Sample Test', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Independent Samples T-test', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'International Trade Documentation: Customs Declarations',
                'text' => 'The document that provides information about the goods, their origin, estimated value, and destination is known as:',
                'explanation' => 'The document that provides information about the goods, their origin, estimated value, and destination is known as:',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Letter of credit', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Certificate of origin', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Customs entry', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Delivery order', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'The Hierarchy of Effects Model in Personal Selling',
                'text' => 'AIDA in sales management stands for',
                'explanation' => 'AIDA in sales management stands for',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Attention-Interest-Decide-Action', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Attitude-Interest-Discrete-Action', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Attention-Interest-Desire-Action', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Attention-Interest-Discrete-Action', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'General Marketing',
                'text' => 'The document that provides information about the goods, their origin, estimated value, and destination is known as:',
                'explanation' => 'The document that provides information about the goods, their origin, estimated value, and destination is known as:',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Letter of credit', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Certificate of origin', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Customs entry', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Delivery order', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Digital Marketing / Search Engine Optimization (SEO)',
                'text' => '______ search engine optimizing strategy is based on website architecture.',
                'explanation' => '______ search engine optimizing strategy is based on website architecture.',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'Organic search', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Paid search', 'is_correct' => false],
                ['label' => 'c', 'text' => 'A/B search', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Search engine', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'General Marketing',
                'text' => '______ is the one in which equipment or work processes are arranged according to the progressive steps by which the product is made.',
                'explanation' => '______ is the one in which equipment or work processes are arranged according to the progressive steps by which the product is made.',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Project layout', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Assembly line', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Job shops', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Work center', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'General Marketing',
                'text' => 'Moisture content, degree of discoloration, MOG, percentage of broken kernel are all variables used in',
                'explanation' => 'Moisture content, degree of discoloration, MOG, percentage of broken kernel are all variables used in',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Grading Poultry', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Grading grain', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Grading livestock', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Grading milk', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'General Marketing',
                'text' => '_____ is defined as, "a tendency to distort or ignore information that is either personally threatening or culturally unacceptable"',
                'explanation' => '_____ is defined as, "a tendency to distort or ignore information that is either personally threatening or culturally unacceptable"',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'Selective Retention', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Salience bias', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Perceptual vigilance', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Perceptual defense', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'General Marketing',
                'text' => 'One of the following is not the part of agricultural production subsystem',
                'explanation' => 'One of the following is not the part of agricultural production subsystem',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Local governments', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Herders', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Farmers', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Fishermen', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'General Marketing',
                'text' => '__________under this term the seller undertakes the delivery of goods to the place named in the country of import, most likely the buyer\'s warehouse, with all costs and duties paid.',
                'explanation' => '__________under this term the seller undertakes the delivery of goods to the place named in the country of import, most likely the buyer\'s warehouse, with all costs and duties paid.',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Ex Works (EXW)', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Delivered Duty Unpaid (DDU)', 'is_correct' => false],
                ['label' => 'c', 'text' => 'DDP-Delivered Duty Paid', 'is_correct' => true],
                ['label' => 'd', 'text' => 'FOB-Named Point', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'General Marketing',
                'text' => '_______is and export document that contains particulars of the product and its destination, and is used to control exports and compile statistical information about exports.',
                'explanation' => '_______is and export document that contains particulars of the product and its destination, and is used to control exports and compile statistical information about exports.',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Export declaration', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Delivery order', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Insurance certificate', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Ocean bill of lading', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Research Methodology (specifically, the formulation of Research Problems and Objectives).',
                'text' => 'A Research Objective is a goal-oriented statement or question that specifies what information is needed to solve a problem. Identify which of the following is not true about setting research objective?',
                'explanation' => 'A Research Objective is a goal-oriented statement or question that specifies what information is needed to solve a problem. Identify which of the following is not true about setting research objective?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Should be actionable', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Should be clear,', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Should be specific,', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Should be broad', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Logistics and Supply Chain Management',
                'text' => '_______ is the cheapest, safest, and most reliable form of transporting gas and liquids.',
                'explanation' => '_______ is the cheapest, safest, and most reliable form of transporting gas and liquids.',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Parcel', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Pipeline', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Trucks', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Cargo', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Financial Derivatives / Futures Markets (Finance and Investment)',
                'text' => '_______ is a standardized agreements between a buyer and a seller to exchange a pre-agreed quantity of an asset of pre-specified quality at a specific price, and at a pre-specified future date',
                'explanation' => '_______ is a standardized agreements between a buyer and a seller to exchange a pre-agreed quantity of an asset of pre-specified quality at a specific price, and at a pre-specified future date',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Labor contract', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Future contract', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Financing contract', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Support contract', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Digital Marketing / E-Marketing (specifically Search Engine Optimization)',
                'text' => 'Which e-marketing strategy would you use to optimize visibility of a website via search engine results?',
                'explanation' => 'Which e-marketing strategy would you use to optimize visibility of a website via search engine results?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Search engine optimization (SEO)', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Affiliate', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Pay-per-click (PPC) advertising', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Social media marketing', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Marketing Management (specifically, Marketing Communications or the Promotion Mix)',
                'text' => 'Which marketing communication tool involves paid, non-personal presentation and promotion of ideas, goods, or services by an identified sponsor?',
                'explanation' => 'Which marketing communication tool involves paid, non-personal presentation and promotion of ideas, goods, or services by an identified sponsor?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Personal Selling', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Advertising', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Direct Marketing', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Public Relations', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Financial Markets / Futures Trading',
                'text' => '_______ are traders who attempt to anticipate and profit from futures price movements.',
                'explanation' => '_______ are traders who attempt to anticipate and profit from futures price movements.',
                'answer' => 'c',
                'options' => [
                
                ['label' => 'a', 'text' => 'futures contracts', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Hedgers', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Speculators', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Risk Management', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Sales Management',
                'text' => 'What is the purpose of sales performance evaluation in sales management?',
                'explanation' => 'What is the purpose of sales performance evaluation in sales management?',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'To assess the effectiveness and efficiency of sales efforts', 'is_correct' => true],
                ['label' => 'b', 'text' => 'To decrease duplication of effort', 'is_correct' => false],
                ['label' => 'c', 'text' => 'To determine competitors\' marketing strategies', 'is_correct' => false],
                ['label' => 'd', 'text' => 'To increase territory coverage', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Digital Marketing / SEO',
                'text' => 'Improvement based on marketing analytics will lead to enhancing which aspect of SEO?',
                'explanation' => 'Improvement based on marketing analytics will lead to enhancing which aspect of SEO?',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'Paid search', 'is_correct' => false],
                ['label' => 'b', 'text' => 'A/B search', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Search engine', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Organic search', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'Marketing Management / Marketing Services',
                'text' => 'Analysis of the marketing services agencies include evaluating the capabilities of all of the following firms except',
                'explanation' => 'Analysis of the marketing services agencies include evaluating the capabilities of all of the following firms except',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'advertising agencies', 'is_correct' => false],
                ['label' => 'b', 'text' => 'warehousing firms', 'is_correct' => true],
                ['label' => 'c', 'text' => 'media firms', 'is_correct' => false],
                ['label' => 'd', 'text' => 'the marketing research firms', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Product Management / Marketing',
                'text' => 'Which product management function involves determining the features, design, and packaging of a product?',
                'explanation' => 'Which product management function involves determining the features, design, and packaging of a product?',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'Positioning', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Branding', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Product positioning', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Product development', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'Brand Management / Marketing Strategy',
                'text' => 'Which branding strategy involves creating separate brands for different product categories to avoid brand dilution?',
                'explanation' => 'Which branding strategy involves creating separate brands for different product categories to avoid brand dilution?',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'Umbrella branding', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Line extension', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Co-branding', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Individual branding', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'Sales Management',
                'text' => 'What is the purpose of sales forecasting in sales management?',
                'explanation' => 'What is the purpose of sales forecasting in sales management?',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'To predict future sales level based on historical data', 'is_correct' => true],
                ['label' => 'b', 'text' => 'To increase marketing expenses', 'is_correct' => false],
                ['label' => 'c', 'text' => 'To decrease production costs', 'is_correct' => false],
                ['label' => 'd', 'text' => 'To analyze competitors\' marketing strategies', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Consumer Behavior / Marketing Psychology',
                'text' => 'The process by which people select, organize, and interpret information to form a meaningful picture of the world is called____.',
                'explanation' => 'The process by which people select, organize, and interpret information to form a meaningful picture of the world is called____.',
                'answer' => 'c',
                'options' => [
                
                ['label' => 'a', 'text' => 'Readiness', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Selectivity', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Perception', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Exposure', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Marketing Research / Qualitative Research Methods',
                'text' => 'Which of the following is NOT true about focus group moderators?',
                'explanation' => 'This question appears to ask which statement is NOT true. Statement b is false because focus group moderators SHOULD be empathetic and sensitive to participants. Options a, c, and d all describe proper moderator behaviors.',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'The moderator must be prepared, experienced, and armed with a detailed list of topics to be discussed.', 'is_correct' => false],
                ['label' => 'b', 'text' => 'The moderator should not be empathetic or sensitive to the participants\' situations and comments.', 'is_correct' => true],
                ['label' => 'c', 'text' => 'The focus group moderator has to eliminate any preconceptions on the topic from his or her mind.', 'is_correct' => false],
                ['label' => 'd', 'text' => 'The moderator must strive for a very delicate balance between stimulating natural discussions among all of the group members while ensuring that the focus of the discussion does not stray too far from the topic.', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Marketing Management / Promotional Strategy',
                'text' => 'Which of the following is an example of a push promotional strategy?',
                'explanation' => 'Which of the following is an example of a push promotional strategy?',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'Giving discount for consumers', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Buy one get one free promotion', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Distributing coupons to consumers', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Trade sales promotion', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'Marketing Research / Data Analysis',
                'text' => 'Which of the following is not true about treatment of unsatisfactory responses?',
                'explanation' => 'Which of the following is not true about treatment of unsatisfactory responses?',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'Assign missing values', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Return to field', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Discard unsatisfactory respondents', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Substitute the highest value in a given likert scale.', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'International Business / Strategic Alliances',
                'text' => '___ is a separate company that is created and jointly owned by two or more independent entities to achieve a common business objects.',
                'explanation' => '___ is a separate company that is created and jointly owned by two or more independent entities to achieve a common business objects.',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'Management contracts', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Joint Venture', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Turnkey Operations', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Manufacturing', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Integrated Marketing Communications (IMC)',
                'text' => 'Which of the following would you use as a good communication objective in IMC?',
                'explanation' => 'Which of the following would you use as a good communication objective in IMC?',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'Increasing level of recognition', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Increasing revenue level', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Increasing sales level', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Increasing market share level', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Digital Marketing / SEO',
                'text' => 'If a company improves the result of keyword search for its website through improvement in marketing analytics, then it undertook___?',
                'explanation' => 'If a company improves the result of keyword search for its website through improvement in marketing analytics, then it undertook___?',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'Search engine optimization (SEO)', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Influencer marketing', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Remarketing', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Pay-per-click (PPC)', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Product Management / Marketing Management',
                'text' => 'What is the term used to describe the process of managing the product through its lifecycle in order satisfying customer needs and wants?',
                'explanation' => 'What is the term used to describe the process of managing the product through its lifecycle in order satisfying customer needs and wants?',
                'answer' => 'c',
                'options' => [
                
                ['label' => 'a', 'text' => 'Marketing mix', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Market segmentation', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Product management', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Product positioning', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Market Segmentation / Marketing Strategy',
                'text' => '___ is a criterion for effective segmentation that indicates the size and potential of the target market.',
                'explanation' => '___ is a criterion for effective segmentation that indicates the size and potential of the target market.',
                'answer' => 'c',
                'options' => [
                
                ['label' => 'a', 'text' => 'Reach', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Meaningfulness', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Substantiality', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Accessibility', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'E-commerce / Digital Marketing Analytics',
                'text' => 'Which of the following can be used as an objective measure of conversion rate for an ecommerce website?',
                'explanation' => 'Which of the following can be used as an objective measure of conversion rate for an ecommerce website?',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'Number of visitor to the website', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Level of sales', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Abandonment rates', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Number of leads generated', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Brand Management / Marketing Research',
                'text' => 'Which of the following is NOT a factor considered when conducting a brand audit?',
                'explanation' => 'Which of the following is NOT a factor considered when conducting a brand audit?',
                'answer' => 'c',
                'options' => [
                
                ['label' => 'a', 'text' => 'Brand awareness', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Brand loyalty', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Brand depth', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Brand performance', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Pricing Strategy / Marketing Management',
                'text' => 'If you introduce an innovative service at high initial price, then you are practicing ___?',
                'explanation' => 'If you introduce an innovative service at high initial price, then you are practicing ___?',
                'answer' => 'c',
                'options' => [
                
                ['label' => 'a', 'text' => 'Premium pricing', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Penetration pricing', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Skimming pricing', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Value-based pricing', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Sales Management / Personal Selling',
                'text' => 'Which of the following is NOT true about the result of poor selection process in personal selling?',
                'explanation' => 'Which of the following is NOT true about the result of poor selection process in personal selling?',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'Management may rule by management by exception', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Additional training need by the sales team', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Under-performance in sales activities', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Managers may need to make more supervision of the sales people', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Strategic Marketing Planning',
                'text' => 'The last stage in Developing The strategic Marketing Plan',
                'explanation' => 'The last stage in Developing The strategic Marketing Plan',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'Situational Analysis', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Competitor Analysis', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Market Analysis', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Strategies and Action Plans', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'Consumer Behavior / Learning Theory',
                'text' => 'One of the behavioral school which Views behavior as a function of the consumer\'s assessment of the degree to which purchase behavior leads to satisfaction which in turn leads to repeat repurchase.',
                'explanation' => 'One of the behavioral school which Views behavior as a function of the consumer\'s assessment of the degree to which purchase behavior leads to satisfaction which in turn leads to repeat repurchase.',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'Cognitive school', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Conditioned stimulus', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Classical conditioning', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Instrumental conditioning:', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'Financial Markets / Futures Markets',
                'text' => 'The futures market serves a variety of purpose Except',
                'explanation' => 'The futures market serves a variety of purpose Except',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'Hinder the financing of stored commodities', 'is_correct' => true],
                ['label' => 'b', 'text' => 'A price-discovery mechanism', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Lock in profitable prices', 'is_correct' => false],
                ['label' => 'd', 'text' => 'A speculative medium', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Consumer Behavior / Brand Loyalty',
                'text' => 'Almaz would like to have hairdressing services only from one service provider all the time. Such kind of loyalty is known as',
                'explanation' => 'Almaz would like to have hairdressing services only from one service provider all the time. Such kind of loyalty is known as',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'Switcher', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Hard-core Loyalty', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Shifting Loyalty', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Split Loyalty', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Sales Promotion / Marketing Management',
                'text' => 'One of the following is a trade sales promotion tool',
                'explanation' => 'One of the following is a trade sales promotion tool',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'Samples', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Coupon', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Free trial', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Allowances', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'Marketing Research / Measurement and Scaling',
                'text' => '___ is a type Primary Scale of Measurement which uses temperature, attitudes, opinions, index numbers and where the zero point is Arbitrary.',
                'explanation' => '___ is a type Primary Scale of Measurement which uses temperature, attitudes, opinions, index numbers and where the zero point is Arbitrary.',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'Interval Scale', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Nominal Scale', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Ordinal Scale', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Ratio Scale', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Integrated Marketing Communications (IMC) / Marketing Planning',
                'text' => 'What is the purpose of setting communication objectives in IMC planning?',
                'explanation' => 'What is the purpose of setting communication objectives in IMC planning?',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'To develop product pricing strategies', 'is_correct' => false],
                ['label' => 'b', 'text' => 'To establish criteria for evaluating campaign effectiveness', 'is_correct' => true],
                ['label' => 'c', 'text' => 'To identify target audience demographics', 'is_correct' => false],
                ['label' => 'd', 'text' => 'To determine the budget allocation', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Sales Management / Performance Measurement',
                'text' => 'Quantitative measures of performance related to INPUT does NOT include?',
                'explanation' => 'Quantitative measures of performance related to INPUT does NOT include?',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'Number of calls made', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Profits generated', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Calls per potential account', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Calls per active account', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Marketing Audit / Marketing Management',
                'text' => 'All are true about major elements and potential benefits of the marketing audit Except:',
                'explanation' => 'All are true about major elements and potential benefits of the marketing audit Except:',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'Sales Forecasting', 'is_correct' => true],
                ['label' => 'b', 'text' => 'The clearer identification of future opportunities and threats', 'is_correct' => false],
                ['label' => 'c', 'text' => 'The objective evaluation of past performance and present activities', 'is_correct' => false],
                ['label' => 'd', 'text' => 'The detailed analysis of the external environment and internal situation', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Strategic Marketing Management',
                'text' => 'Which of the following is not true about the importance of The Importance of Strategic Marketing',
                'explanation' => 'Which of the following is not true about the importance of The Importance of Strategic Marketing',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'Make visible the resource allocation decision.', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Provide a strategic management and control system', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Aid strategic analysis and decision making', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Force a Long Range View.', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'Agricultural Marketing',
                'text' => 'All of the following are agricultural marketing activities except',
                'explanation' => 'All of the following are agricultural marketing activities except',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'Growing and harvesting', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Producing and marketing agricultural software', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Providing information', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Grading products', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Marketing Audit / Marketing Control',
                'text' => '___ refers to one of the several ways of independent auditing in which the marketing audit can be conducted.',
                'explanation' => '___ refers to one of the several ways of independent auditing in which the marketing audit can be conducted.',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'An audit by a manager of the same status but drawn from a different department or division within the organization', 'is_correct' => true],
                ['label' => 'b', 'text' => 'An audit by a more senior manager within the same department or division.', 'is_correct' => false],
                ['label' => 'c', 'text' => 'An audit conducted by an outside specialist is not recommended.', 'is_correct' => false],
                ['label' => 'd', 'text' => 'A self-audit in which managers use a checklist to assess their own results and methods of operation', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Marketing Utilities / Distribution',
                'text' => 'Making the product available at or near the location where customer wants it is known as',
                'explanation' => 'Making the product available at or near the location where customer wants it is known as',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'Location utility', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Assortment utility', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Time utility', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Place utility', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'Marketing Research',
                'text' => '___ is the function that links the consumer, customer, and public to the marketer through information—information used to identify and define marketing opportunities and problems; generate, refine, and evaluate marketing actions; monitor marketing performance; and improve understanding of marketing as a process',
                'explanation' => '___ is the function that links the consumer, customer, and public to the marketer through information—information used to identify and define marketing opportunities and problems; generate, refine, and evaluate marketing actions; monitor marketing performance; and improve understanding of marketing as a process',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'Market Potential Research', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Problem identification research', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Problem-Solving Research', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Market Share Research', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Supply Chain Management / Supplier Evaluation',
                'text' => 'While evaluating the suppliers capability, capabilities of suppliers related to production equipment and quality control tools are known as',
                'explanation' => 'While evaluating the suppliers capability, capabilities of suppliers related to production equipment and quality control tools are known as',
                'answer' => 'c',
                'options' => [
                
                ['label' => 'a', 'text' => 'Financial capabilities', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Strategic planning capabilities', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Technical capabilities', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Managerial capabilities', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Sales Forecasting / Quantitative Methods',
                'text' => 'Given that sales of sugar level for the past three years are 11, 200, 10,700, and 11,150, determine the sales level for the next year using simple moving average technique of all three years data.',
                'explanation' => 'Given that sales of sugar level for the past three years are 11, 200, 10,700, and 11,150, determine the sales level for the next year using simple moving average technique of all three years data.',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => '11,016.67', 'is_correct' => true],
                ['label' => 'b', 'text' => '11,500.56', 'is_correct' => false],
                ['label' => 'c', 'text' => '12,046.33', 'is_correct' => false],
                ['label' => 'd', 'text' => '11, 050.76', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Innovation Adoption / Diffusion of Innovation Theory',
                'text' => '___ require more extensive research and proof before adopting a new product, technology, or trend.',
                'explanation' => '___ require more extensive research and proof before adopting a new product, technology, or trend.',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'Late Majority(Skeptical);', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Early Majority(Deliberate);', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Early Adopters (Respectable);', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Laggards(Traditional):', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Marketing Research / Data Collection Methods',
                'text' => '___ is one of the data gathering methods where respondents take the survey in a group context and then each respondent works individually, but they meet as a group and this allows the researcher to economize.',
                'explanation' => '___ is one of the data gathering methods where respondents take the survey in a group context and then each respondent works individually, but they meet as a group and this allows the researcher to economize.',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'Group self-administered survey', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Mall-intercept interview', 'is_correct' => false],
                ['label' => 'c', 'text' => 'In-office interview', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Drop off survey', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Sales Management / Human Resource Management',
                'text' => 'Which of the following can you employ as a recruitment and selection tool during the employment of sales people',
                'explanation' => 'Which of the following can you employ as a recruitment and selection tool during the employment of sales people',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'Bio-data', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Closing technique', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Prospecting technique', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Presentation technique', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Digital Marketing / Online Advertising',
                'text' => 'What is the term used to describe the practice of targeting online advertisements to users based on their previous browsing behaviour?',
                'explanation' => 'What is the term used to describe the practice of targeting online advertisements to users based on their previous browsing behaviour?',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'Behavioral targeting', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Native advertising', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Geo-targeting', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Retargeting', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Consumer Behavior / Decision Making Models',
                'text' => '___ one of the decision making model where the consumer is a rational decision maker who makes "perfect" decision.',
                'explanation' => '___ one of the decision making model where the consumer is a rational decision maker who makes "perfect" decision.',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'An Economic View', 'is_correct' => true],
                ['label' => 'b', 'text' => 'An Emotional or Impulsive View', 'is_correct' => false],
                ['label' => 'c', 'text' => 'A Passive View', 'is_correct' => false],
                ['label' => 'd', 'text' => 'A Cognitive View', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Competitive Strategy / Market Positioning',
                'text' => '___ may choose to adopt an aggressive stance and attack other firms, including the market leader, in an attempt to gain share and perhaps dominance.',
                'explanation' => '___ may choose to adopt an aggressive stance and attack other firms, including the market leader, in an attempt to gain share and perhaps dominance.',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'Market nicher', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Market challengers', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Market leaders', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Market followers', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Product Management / Product Levels',
                'text' => 'Company X, which is a supplier of software products to company Y, is offering numerous additional services (such as training, consulting, and installation services) in addition to delivering high quality software products. The additional benefits offered to the buyer are part of the',
                'explanation' => 'Company X, which is a supplier of software products to company Y, is offering numerous additional services (such as training, consulting, and installation services) in addition to delivering high quality software products. The additional benefits offered to the buyer are part of the',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'Core product', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Augmented product', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Expected product', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Physical product', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Pricing Strategy / Cost Analysis',
                'text' => 'Suppose a toaster manufacturer had the following costs and expected sales. Suppose also that the manufacturer wants to earn a 20 percent markup on sales. Variable cost - Birr 10 Fixed costs - Birr 300,000 Expected unit sales - 50,000 What is the cost per toaster?',
                'explanation' => 'Suppose a toaster manufacturer had the following costs and expected sales. Suppose also that the manufacturer wants to earn a 20 percent markup on sales. Variable cost - Birr 10 Fixed costs - Birr 300,000 Expected unit sales - 50,000 What is the cost per toaster?',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => '16 birr', 'is_correct' => true],
                ['label' => 'b', 'text' => '18 birr', 'is_correct' => false],
                ['label' => 'c', 'text' => '12 birr', 'is_correct' => false],
                ['label' => 'd', 'text' => '6 birr', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Distribution Channel Management / Channel Conflict',
                'text' => 'Which of the following is not the source of channel conflict?',
                'explanation' => 'Which of the following is not the source of channel conflict?',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'Decision Domain Disagreements', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Perceptual harmony', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Role Incongruities', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Resource Scarcities', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Distribution Channel Management / Marketing Channels',
                'text' => 'One of the following is not part of the channel structure of a company',
                'explanation' => 'One of the following is not part of the channel structure of a company',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'The promotion strategy of the manufacturer', 'is_correct' => true],
                ['label' => 'b', 'text' => 'The number of levels in the distribution channel', 'is_correct' => false],
                ['label' => 'c', 'text' => 'The intensity of channels at various levels', 'is_correct' => false],
                ['label' => 'd', 'text' => 'The types of channel intermediaries involved', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'ly on their products rather than on the underlying customer needs and benefits. This shortsightedness can lead to business failure as companies miss market shifts and changing customer preferences.',
                'text' => 'The tendency that marketers pay more attention to the specific products they offer than to the benefits and experiences produced by these products is known as',
                'explanation' => 'The tendency that marketers pay more attention to the specific products they offer than to the benefits and experiences produced by these products is known as',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'Marketing plan', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Value creation', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Value upgrading', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Marketing myopia', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'International Trade / Incoterms',
                'text' => '___ Under this term, the price includes delivery of goods alongside the vessel or other mode of transportation and the seller pays all charges up to that point',
                'explanation' => '___ Under this term, the price includes delivery of goods alongside the vessel or other mode of transportation and the seller pays all charges up to that point',
                'answer' => 'c',
                'options' => [
                
                ['label' => 'a', 'text' => 'C & F- To Named Point of Destination', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Ex Works (EXW)', 'is_correct' => false],
                ['label' => 'c', 'text' => 'FAS-Named Port of Shipment', 'is_correct' => true],
                ['label' => 'd', 'text' => 'FOB-Named Point', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Revenue Management / Services Marketing',
                'text' => '___ is a sophisticated form of supply and demand management that balances capacity utilization, pricing, market segmentation, and financial return.',
                'explanation' => '___ is a sophisticated form of supply and demand management that balances capacity utilization, pricing, market segmentation, and financial return.',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'Service management', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Capacity management', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Production management', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Yield management', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'Sales Forecasting / Exponential Smoothing',
                'text' => 'Assuming that sales forecasted for 2023 for Coffee was 18,000 quintals per year and actual sales for coffee was 15,000 quintals and smoothing constant of 0.70, what will be sales forecasted for the year 2024? FDt + α(ADt - FDt)',
                'explanation' => 'Assuming that sales forecasted for 2023 for Coffee was 18,000 quintals per year and actual sales for coffee was 15,000 quintals and smoothing constant of 0.70, what will be sales forecasted for the year 2024? FDt + α(ADt - FDt)',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => '15,800', 'is_correct' => false],
                ['label' => 'b', 'text' => '15,600', 'is_correct' => false],
                ['label' => 'c', 'text' => '16,000', 'is_correct' => false],
                ['label' => 'd', 'text' => '15,900', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'Motivation Theory / Consumer Behavior',
                'text' => 'According to Maslow\'s Hierarchy of Needs, the lowest order of needs are called:',
                'explanation' => 'According to Maslow\'s Hierarchy of Needs, the lowest order of needs are called:',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'Self-actualization needs.', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Safety needs.', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Social needs.', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Physiological needs', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'Distribution Channel Management / Channel Auditing',
                'text' => 'Channel auditing include all of the following functions except',
                'explanation' => 'Channel auditing include all of the following functions except',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'Evaluate the nature of relationship between the manufacturer and intermediaries', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Evaluating how channel members perceive the manufacturer', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Suggest strategies to the manufacturer used to make the channel relationship viable and optimal', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Designing incentive package', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'Services Marketing / Service Characteristics',
                'text' => 'Which of the following is NOT a characteristics of service?',
                'explanation' => 'Which of the following is NOT a characteristics of service?',
                'answer' => 'c',
                'options' => [
                
                ['label' => 'a', 'text' => 'Inseparability', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Perishability', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Homogeneity', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Intangibility', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Product Life Cycle / Marketing Strategy',
                'text' => 'Which of the following strategies would you recommend during the decline stage of the product lifecycle?',
                'explanation' => 'Which of the following strategies would you recommend during the decline stage of the product lifecycle?',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'Differentiation strategy', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Harvest strategy', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Building secondary demand strategy', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Building retailers support', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Marketing Intermediaries / Agricultural Marketing',
                'text' => 'All of the following are the characteristics of commission merchants except',
                'explanation' => 'All of the following are the characteristics of commission merchants except',
                'answer' => 'c',
                'options' => [
                
                ['label' => 'a', 'text' => 'Conclude sales contract', 'is_correct' => false],
                ['label' => 'b', 'text' => 'providing market coverage', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Physical holding of inventory', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Take title to the goods in which they deal', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'International Trade / Incoterms',
                'text' => '___ Under these terms, the seller makes goods available to the buyer at a specific time and place, usually at the seller\'s place of business.',
                'explanation' => '___ Under these terms, the seller makes goods available to the buyer at a specific time and place, usually at the seller\'s place of business.',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'C & F- To Named Point of Destination', 'is_correct' => false],
                ['label' => 'b', 'text' => 'FOB-Named Point', 'is_correct' => false],
                ['label' => 'c', 'text' => 'DDP-Delivered Duty Paid', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Ex Works (EXW)', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'Sales Management / Sales Force Compensation',
                'text' => 'For sales people who are labelled as goal oriented by Darmon, which type of compensation scheme would you recommend?',
                'explanation' => 'For sales people who are labelled as goal oriented by Darmon, which type of compensation scheme would you recommend?',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'Commission based', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Linear compensation', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Fixed salary based', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Nonlinear compensation', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Marketing Utilities / Production',
                'text' => 'What type of utility does the process of turning palm oil bunch to edible cooking oil creates?',
                'explanation' => 'What type of utility does the process of turning palm oil bunch to edible cooking oil creates?',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'Quantity utility', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Assortment utility', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Place utility', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Form utility', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'International Marketing / Global Sales Management',
                'text' => 'Effective executives and sales people, regardless of what foreign country they are operating in, share certain personal characteristics, skills and orientations.',
                'explanation' => 'Effective executives and sales people, regardless of what foreign country they are operating in, share certain personal characteristics, skills and orientations.',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'Emotional Stability', 'is_correct' => false],
                ['label' => 'b', 'text' => 'High Level of Inflexibility', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Considerable Breadth of Knowledge', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Positive Outlook On International Assignment', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'International Business / Political Risk',
                'text' => '___ a Political risks associated with a process whereby a company whose property is expropriated agrees to sell its operations not by choice But rather because of some explicit or implied coercion',
                'explanation' => '___ a Political risks associated with a process whereby a company whose property is expropriated agrees to sell its operations not by choice But rather because of some explicit or implied coercion',
                'answer' => 'c',
                'options' => [
                
                ['label' => 'a', 'text' => 'Nationalization', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Domestication', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Expropriation', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Creeping Expropriation', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'E-Commerce / Payment Systems',
                'text' => 'Which of the following is NOT true about Online Credit Card Payment Systems',
                'explanation' => 'Which of the following is NOT true about Online Credit Card Payment Systems',
                'answer' => 'c',
                'options' => [
                
                ['label' => 'a', 'text' => 'high merchant risk', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Adults with low income cannot be qualified for credit card', 'is_correct' => false],
                ['label' => 'c', 'text' => 'High level of security', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Credit cards are not very democratic, even though they seem ubiquitous.', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Consumer Behavior / Hierarchy of Effects',
                'text' => 'Which of the following indicates the traditional response hierarchy?',
                'explanation' => 'Which of the following indicates the traditional response hierarchy?',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'Cognitive-affective – behavior', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Behavior – affective – cognitive', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Affective- cognitive- behavior', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Cognitive – behavior – affective', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'General Marketing',
                'text' => 'Cognitive: They learn about the product (Think).',
                'explanation' => 'Cognitive: They learn about the product (Think).',
                'answer' => 'd',
                'options' => [
                ]
            ],
            [
                'topic' => 'General Marketing',
                'text' => 'Affective: They develop feelings/attitudes about it (Feel).',
                'explanation' => 'Affective: They develop feelings/attitudes about it (Feel).',
                'answer' => 'c',
                'options' => [
                ]
            ],
            [
                'topic' => 'General Marketing',
                'text' => 'Behavior: They make a purchase (Do). ________________________________________',
                'explanation' => 'Behavior: They make a purchase (Do). ________________________________________',
                'answer' => 'a',
                'options' => [
                ]
            ],
            [
                'topic' => 'Competitive Strategies / Market Structure',
                'text' => '___ typically has the largest market share and, by virtue of its pricing, advertising intensity, distribution coverage, technological advance and rate of new product introductions, it determines the nature, pace and bases of competition.',
                'explanation' => '___ typically has the largest market share and, by virtue of its pricing, advertising intensity, distribution coverage, technological advance and rate of new product introductions, it determines the nature, pace and bases of competition.',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'Market leaders', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Market nicher', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Market followers', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Market challengers', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Competitive Analysis / Industry Rivalry',
                'text' => 'The intensity of competition from existing competitors will depend on several factors Except',
                'explanation' => 'The intensity of competition from existing competitors will depend on several factors Except',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'The existence of high fixed costs.', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Whether or not competitor\'s product offerings and strategies are dissimilar.', 'is_correct' => true],
                ['label' => 'c', 'text' => 'The relative size of competitors.', 'is_correct' => false],
                ['label' => 'd', 'text' => 'The number of competitors.', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Brand Management / Branding',
                'text' => 'What is the term used to describe the set of tangible and intangible attributes that represent what a brand stands for and how the company perceives itself?',
                'explanation' => 'What is the term used to describe the set of tangible and intangible attributes that represent what a brand stands for and how the company perceives itself?',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'Brand identity', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Brand image', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Brand persona', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Brand essence', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Marketing Communications / Promotional Effectiveness',
                'text' => 'Which of the following metrics would you employ in order measure the effectives of a promotional campaign?',
                'explanation' => 'Which of the following metrics would you employ in order measure the effectives of a promotional campaign?',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'Level of advertising promotion', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Level of retailer promotion', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Level of consumer sale promotion', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Level of awareness', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'International Marketing / Market Segmentation',
                'text' => 'All of the following criteria\'s have a positive contribution to measure the degree of attractiveness of an international market segment Except',
                'explanation' => 'All of the following criteria\'s have a positive contribution to measure the degree of attractiveness of an international market segment Except',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'Early stages of an industry\'s life cycle.', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Segments where consumers have high price sensitivity', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Long term potential for Segment Rate of Growth', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Huge Potential to create a differentiated position.', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Sales Management / Evolution of Selling',
                'text' => '___ stage in the evolution of selling offers customers customization on every element of the marketing mix',
                'explanation' => '___ stage in the evolution of selling offers customers customization on every element of the marketing mix',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'Prospector', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Procreator', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Provider', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Persuader', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Personal Selling / Communication Process',
                'text' => 'Noise in personal selling communication process may NOT refer to',
                'explanation' => 'Noise in personal selling communication process may NOT refer to',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'Misunderstanding', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Correct encoding', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Internet connection problem', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Incorrect decoding', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Organizational Buying Behavior / Decision Making Unit',
                'text' => 'While evaluating the buying motives of people in the Decision Making Unit (DMU), those members emphasizing the impact of purchased item\'s compatibility with existing facilities and equipment are representatives of',
                'explanation' => 'While evaluating the buying motives of people in the Decision Making Unit (DMU), those members emphasizing the impact of purchased item\'s compatibility with existing facilities and equipment are representatives of',
                'answer' => 'a',
                'options' => [
                
                ['label' => 'a', 'text' => 'Maintenance unit', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Marketing unit', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Finance unit', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Purchasing unit', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Strategic Analysis / PESTLE Analysis',
                'text' => 'All of the following questions are relevant about The PESTLE analysis EXCEPT',
                'explanation' => 'All of the following questions are relevant about The PESTLE analysis EXCEPT',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'To what extent are existing technologies maturing?', 'is_correct' => false],
                ['label' => 'b', 'text' => 'What are the existing organizational assets and competencies?', 'is_correct' => true],
                ['label' => 'c', 'text' => 'What tax or other incentives are being developed that might affect strategy?', 'is_correct' => false],
                ['label' => 'd', 'text' => 'What are economic prospects and inflation outlets for the countries in which the firm operates?', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Services Marketing / Marketing Mix',
                'text' => 'Which of the following is NOT part of the extended service marketing mix (7Ps)?',
                'explanation' => 'Which of the following is NOT part of the extended service marketing mix (7Ps)?',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'People', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Product', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Physical evidence', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Process', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Digital Marketing / E-Commerce',
                'text' => 'What is the term used to describe the process of converting website visitors into customers?',
                'explanation' => 'What is the term used to describe the process of converting website visitors into customers?',
                'answer' => 'c',
                'options' => [
                
                ['label' => 'a', 'text' => 'Traffic analysis', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Content creation', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Conversion optimization', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Lead generation', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Services Marketing / Customer Relationship Management',
                'text' => 'What is the significance of customer relationship management (CRM) in services marketing?',
                'explanation' => 'What is the significance of customer relationship management (CRM) in services marketing?',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'To streamline internal operations so as to improve service capacity', 'is_correct' => false],
                ['label' => 'b', 'text' => 'To decrease the availability of services so as to improve customers perception of service', 'is_correct' => false],
                ['label' => 'c', 'text' => 'To increase prices of services so as to improve profit margin', 'is_correct' => false],
                ['label' => 'd', 'text' => 'To improve customer satisfaction and loyalty so as to improve profit margin', 'is_correct' => true]
                
                ]
            ],
            [
                'topic' => 'Strategic Management / Strategic Planning',
                'text' => 'One of the following statement is not true about basic criteria for selecting strategic alternatives',
                'explanation' => 'One of the following statement is not true about basic criteria for selecting strategic alternatives',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'They involve a sustainable competitive advantage.', 'is_correct' => false],
                ['label' => 'b', 'text' => 'They provide inadequate flexibility for the business and the organization.', 'is_correct' => true],
                ['label' => 'c', 'text' => 'They are responsive to the external environment.', 'is_correct' => false],
                ['label' => 'd', 'text' => 'They are consistent with other strategies in the organization.', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Marketing Environment Analysis',
                'text' => 'One of the following is not part of the microenvironment of a company',
                'explanation' => 'One of the following is not part of the microenvironment of a company',
                'answer' => 'b',
                'options' => [
                
                ['label' => 'a', 'text' => 'Competitive environment', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Technological environment', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Economic environment', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Natural environment', 'is_correct' => false]
                
                ]
            ],
            [
                'topic' => 'Integrated Marketing Communications (IMC)',
                'text' => 'Which of the following is a characteristic of a successful IMC strategy?',
                'explanation' => 'Which of the following is a characteristic of a successful IMC strategy?',
                'answer' => 'd',
                'options' => [
                
                ['label' => 'a', 'text' => 'Fragmented messaging', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Limited use of multiple channels', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Inconsistent branding', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Complementarity effect', 'is_correct' => true]
                
                ]
            ],
        ];

        // 4. Insert Questions and Options
        foreach ($questions as $qData) {
            $topicId = DB::table('topics')->where('topic_name', $qData['topic'])->value('id');
            if (!$topicId) {
                $topicId = DB::table('topics')->insertGetId([
                    'topic_name' => $qData['topic'],
                    'created_at' => $now,
                    'updated_at' => $now
                ]);
            }

            $questionId = DB::table('questions')->insertGetId([
                'exam_id' => $examId,
                'topic_id' => $topicId,
                'question_text' => $qData['text'],
                'explanation' => $qData['explanation'],
                'answer' => $qData['answer'],
                'question_type' => 'multiple_choice',
                'approved' => 1,
                'points' => 1,
                'created_by' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ]);

            foreach ($qData['options'] as $opt) {
                DB::table('question_options')->insertOrIgnore([
                    'question_id' => $questionId,
                    'option_label' => $opt['label'],
                    'option_text' => $opt['text'],
                    'is_correct' => $opt['is_correct']
                ]);
            }
        }
    }
}