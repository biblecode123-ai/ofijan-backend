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
                'category_name' => 'Exit Exam',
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
                ['label' => 'a', 'text' => 'Organic search b. Paid search c. A/B search d. Search engine', 'is_correct' => true],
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
                ['label' => 'a', 'text' => 'Selective Retention b. Salience bias c. Perceptual vigilance d. Perceptual defense', 'is_correct' => false],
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
                ['label' => 'a', 'text' => 'futures contracts b. Hedgers c. Speculators d. Risk Management', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Sales Management',
                'text' => 'Extracted Text: What is the purpose of sales performance evaluation in sales management?',
                'explanation' => 'Extracted Text: What is the purpose of sales performance evaluation in sales management?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'To assess the effectiveness and efficiency of sales efforts b. To decrease duplication of effort c. To determine competitors\' marketing strategies d. To increase territory coverage', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Digital Marketing / SEO',
                'text' => 'Extracted Text: Improvement based on marketing analytics will lead to enhancing which aspect of SEO?',
                'explanation' => 'Extracted Text: Improvement based on marketing analytics will lead to enhancing which aspect of SEO?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Paid search b. A/B search c. Search engine d. Organic search', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Marketing Management / Marketing Services',
                'text' => 'Extracted Text: Analysis of the marketing services agencies include evaluating the capabilities of all of the following firms except',
                'explanation' => 'Extracted Text: Analysis of the marketing services agencies include evaluating the capabilities of all of the following firms except',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'advertising agencies b. warehousing firms c. media firms d. the marketing research firms', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Product Management / Marketing',
                'text' => 'Extracted Text: Which product management function involves determining the features, design, and packaging of a product?',
                'explanation' => 'Extracted Text: Which product management function involves determining the features, design, and packaging of a product?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Positioning b. Branding c. Product positioning d. Product development', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Brand Management / Marketing Strategy',
                'text' => 'Extracted Text: Which branding strategy involves creating separate brands for different product categories to avoid brand dilution?',
                'explanation' => 'Extracted Text: Which branding strategy involves creating separate brands for different product categories to avoid brand dilution?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Umbrella branding b. Line extension c. Co-branding d. Individual branding', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Sales Management',
                'text' => 'Extracted Text: What is the purpose of sales forecasting in sales management?',
                'explanation' => 'Extracted Text: What is the purpose of sales forecasting in sales management?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'To predict future sales level based on historical data b. To increase marketing expenses c. To decrease production costs d. To analyze competitors\' marketing strategies', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Consumer Behavior / Marketing Psychology',
                'text' => 'Extracted Text: The process by which people select, organize, and interpret information to form a meaningful picture of the world is called____.',
                'explanation' => 'Extracted Text: The process by which people select, organize, and interpret information to form a meaningful picture of the world is called____.',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Readiness b. Selectivity c. Perception d. Exposure', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Marketing Research / Qualitative Research Methods',
                'text' => '',
                'explanation' => 'This question appears to ask which statement is NOT true. Statement b is false because focus group moderators SHOULD be empathetic and sensitive to participants. Options a, c, and d all describe proper moderator behaviors.',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'The moderator must be prepared, experienced, and armed with a detailed list of topics to be discussed. b. The moderator should not be empathetic or sensitive to the participants\' situations and comments. c. The focus group moderator has to eliminate any preconceptions on the topic from his or her mind. d. The moderator must strive for a very delicate balance between stimulating natural discussions among all of the group members while ensuring that the focus of the discussion does not stray too far from the topic.', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Marketing Management / Promotional Strategy',
                'text' => 'Extracted Text: Which of the following is an example of a push promotional strategy?',
                'explanation' => 'Extracted Text: Which of the following is an example of a push promotional strategy?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Giving discount for consumers b. Buy one get one free promotion c. Distributing coupons to consumers d. Trade sales promotion', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Marketing Research / Data Analysis',
                'text' => 'Extracted Text: Which of the following is not true about treatment of unsatisfactory responses?',
                'explanation' => 'Extracted Text: Which of the following is not true about treatment of unsatisfactory responses?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Assign missing values b. Return to field c. Discard unsatisfactory respondents d. Substitute the highest value in a given likert scale.', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'International Business / Strategic Alliances',
                'text' => 'Extracted Text: ___ is a separate company that is created and jointly owned by two or more independent entities to achieve a common business objects.',
                'explanation' => 'Extracted Text: ___ is a separate company that is created and jointly owned by two or more independent entities to achieve a common business objects.',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Management contracts b. Joint Venture c. Turnkey Operations d. Manufacturing', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Integrated Marketing Communications (IMC)',
                'text' => 'Extracted Text: Which of the following would you use as a good communication objective in IMC?',
                'explanation' => 'Extracted Text: Which of the following would you use as a good communication objective in IMC?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Increasing level of recognition b. Increasing revenue level c. Increasing sales level d. Increasing market share level', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Digital Marketing / SEO',
                'text' => 'Extracted Text: If a company improves the result of keyword search for its website through improvement in marketing analytics, then it undertook___?',
                'explanation' => 'Extracted Text: If a company improves the result of keyword search for its website through improvement in marketing analytics, then it undertook___?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Search engine optimization (SEO) b. Influencer marketing c. Remarketing d. Pay-per-click (PPC)', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Product Management / Marketing Management',
                'text' => 'Extracted Text: What is the term used to describe the process of managing the product through its lifecycle in order satisfying customer needs and wants?',
                'explanation' => 'Extracted Text: What is the term used to describe the process of managing the product through its lifecycle in order satisfying customer needs and wants?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Marketing mix b. Market segmentation c. Product management d. Product positioning', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Market Segmentation / Marketing Strategy',
                'text' => 'Extracted Text: ___ is a criterion for effective segmentation that indicates the size and potential of the target market.',
                'explanation' => 'Extracted Text: ___ is a criterion for effective segmentation that indicates the size and potential of the target market.',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Reach b. Meaningfulness c. Substantiality d. Accessibility', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'E-commerce / Digital Marketing Analytics',
                'text' => 'Extracted Text: Which of the following can be used as an objective measure of conversion rate for an ecommerce website?',
                'explanation' => 'Extracted Text: Which of the following can be used as an objective measure of conversion rate for an ecommerce website?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Number of visitor to the website b. Level of sales c. Abandonment rates d. Number of leads generated', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Brand Management / Marketing Research',
                'text' => 'Extracted Text: Which of the following is NOT a factor considered when conducting a brand audit?',
                'explanation' => 'Extracted Text: Which of the following is NOT a factor considered when conducting a brand audit?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Brand awareness b. Brand loyalty c. Brand depth d. Brand performance', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Pricing Strategy / Marketing Management',
                'text' => 'Extracted Text: If you introduce an innovative service at high initial price, then you are practicing ___?',
                'explanation' => 'Extracted Text: If you introduce an innovative service at high initial price, then you are practicing ___?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Premium pricing b. Penetration pricing c. Skimming pricing d. Value-based pricing', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Sales Management / Personal Selling',
                'text' => 'Extracted Text: Which of the following is NOT true about the result of poor selection process in personal selling?',
                'explanation' => 'Extracted Text: Which of the following is NOT true about the result of poor selection process in personal selling?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Management may rule by management by exception b. Additional training need by the sales team c. Under-performance in sales activities d. Managers may need to make more supervision of the sales people', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Strategic Marketing Planning',
                'text' => 'Extracted Text: The last stage in Developing The strategic Marketing Plan',
                'explanation' => 'Extracted Text: The last stage in Developing The strategic Marketing Plan',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Situational Analysis b. Competitor Analysis c. Market Analysis d. Strategies and Action Plans', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Consumer Behavior / Learning Theory',
                'text' => 'Extracted Text: One of the behavioral school which Views behavior as a function of the consumer\'s assessment of the degree to which purchase behavior leads to satisfaction which in turn leads to repeat repurchase.',
                'explanation' => 'Extracted Text: One of the behavioral school which Views behavior as a function of the consumer\'s assessment of the degree to which purchase behavior leads to satisfaction which in turn leads to repeat repurchase.',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Cognitive school b. Conditioned stimulus c. Classical conditioning d. Instrumental conditioning:', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Financial Markets / Futures Markets',
                'text' => 'Extracted Text: The futures market serves a variety of purpose Except',
                'explanation' => 'Extracted Text: The futures market serves a variety of purpose Except',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Hinder the financing of stored commodities b. A price-discovery mechanism c. Lock in profitable prices d. A speculative medium', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Consumer Behavior / Brand Loyalty',
                'text' => 'Extracted Text: Almaz would like to have hairdressing services only from one service provider all the time. Such kind of loyalty is known as',
                'explanation' => 'Extracted Text: Almaz would like to have hairdressing services only from one service provider all the time. Such kind of loyalty is known as',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Switcher b. Hard-core Loyalty c. Shifting Loyalty d. Split Loyalty', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Sales Promotion / Marketing Management',
                'text' => 'Extracted Text: One of the following is a trade sales promotion tool',
                'explanation' => 'Extracted Text: One of the following is a trade sales promotion tool',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Samples b. Coupon c. Free trial d. Allowances', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Marketing Research / Measurement and Scaling',
                'text' => 'Extracted Text: ___ is a type Primary Scale of Measurement which uses temperature, attitudes, opinions, index numbers and where the zero point is Arbitrary.',
                'explanation' => 'Extracted Text: ___ is a type Primary Scale of Measurement which uses temperature, attitudes, opinions, index numbers and where the zero point is Arbitrary.',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Interval Scale b. Nominal Scale c. Ordinal Scale d. Ratio Scale', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Integrated Marketing Communications (IMC) / Marketing Planning',
                'text' => 'Extracted Text: What is the purpose of setting communication objectives in IMC planning?',
                'explanation' => 'Extracted Text: What is the purpose of setting communication objectives in IMC planning?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'To develop product pricing strategies b. To establish criteria for evaluating campaign effectiveness c. To identify target audience demographics d. To determine the budget allocation', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Sales Management / Performance Measurement',
                'text' => 'Extracted Text: Quantitative measures of performance related to INPUT does NOT include?',
                'explanation' => 'Extracted Text: Quantitative measures of performance related to INPUT does NOT include?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Number of calls made b. Profits generated c. Calls per potential account d. Calls per active account', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Marketing Audit / Marketing Management',
                'text' => 'Extracted Text: All are true about major elements and potential benefits of the marketing audit Except:',
                'explanation' => 'Extracted Text: All are true about major elements and potential benefits of the marketing audit Except:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Sales Forecasting b. The clearer identification of future opportunities and threats c. The objective evaluation of past performance and present activities d. The detailed analysis of the external environment and internal situation', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Strategic Marketing Management',
                'text' => 'Extracted Text: Which of the following is not true about the importance of The Importance of Strategic Marketing',
                'explanation' => 'Extracted Text: Which of the following is not true about the importance of The Importance of Strategic Marketing',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Make visible the resource allocation decision. b. Provide a strategic management and control system c. Aid strategic analysis and decision making d. Force a Long Range View.', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Agricultural Marketing',
                'text' => 'Extracted Text: All of the following are agricultural marketing activities except',
                'explanation' => 'Extracted Text: All of the following are agricultural marketing activities except',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Growing and harvesting b. Producing and marketing agricultural software c. Providing information d. Grading products', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Marketing Audit / Marketing Control',
                'text' => 'Extracted Text: ___ refers to one of the several ways of independent auditing in which the marketing audit can be conducted.',
                'explanation' => 'Extracted Text: ___ refers to one of the several ways of independent auditing in which the marketing audit can be conducted.',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'An audit by a manager of the same status but drawn from a different department or division within the organization b. An audit by a more senior manager within the same department or division. c. An audit conducted by an outside specialist is not recommended. d. A self-audit in which managers use a checklist to assess their own results and methods of operation', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Marketing Utilities / Distribution',
                'text' => 'Extracted Text: Making the product available at or near the location where customer wants it is known as',
                'explanation' => 'Extracted Text: Making the product available at or near the location where customer wants it is known as',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Location utility b. Assortment utility c. Time utility d. Place utility', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Marketing Research',
                'text' => 'Extracted Text: ___ is the function that links the consumer, customer, and public to the marketer through information—information used to identify and define marketing opportunities and problems; generate, refine, and evaluate marketing actions; monitor marketing performance; and improve understanding of marketing as a process',
                'explanation' => 'Extracted Text: ___ is the function that links the consumer, customer, and public to the marketer through information—information used to identify and define marketing opportunities and problems; generate, refine, and evaluate marketing actions; monitor marketing performance; and improve understanding of marketing as a process',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Market Potential Research b. Problem identification research c. Problem-Solving Research d. Market Share Research', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Supply Chain Management / Supplier Evaluation',
                'text' => 'Extracted Text: While evaluating the suppliers capability, capabilities of suppliers related to production equipment and quality control tools are known as',
                'explanation' => 'Extracted Text: While evaluating the suppliers capability, capabilities of suppliers related to production equipment and quality control tools are known as',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Financial capabilities b. Strategic planning capabilities c. Technical capabilities d. Managerial capabilities', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Sales Forecasting / Quantitative Methods',
                'text' => 'Extracted Text: Given that sales of sugar level for the past three years are 11, 200, 10,700, and 11,150, determine the sales level for the next year using simple moving average technique of all three years data.',
                'explanation' => 'Extracted Text: Given that sales of sugar level for the past three years are 11, 200, 10,700, and 11,150, determine the sales level for the next year using simple moving average technique of all three years data.',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => '11,016.67 b. 11,500.56 c. 12,046.33 d. 11, 050.76', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Innovation Adoption / Diffusion of Innovation Theory',
                'text' => 'Extracted Text: ___ require more extensive research and proof before adopting a new product, technology, or trend.',
                'explanation' => 'Extracted Text: ___ require more extensive research and proof before adopting a new product, technology, or trend.',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Late Majority(Skeptical); b. Early Majority(Deliberate); c. Early Adopters (Respectable); d. Laggards(Traditional):', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Marketing Research / Data Collection Methods',
                'text' => 'Extracted Text: ___ is one of the data gathering methods where respondents take the survey in a group context and then each respondent works individually, but they meet as a group and this allows the researcher to economize.',
                'explanation' => 'Extracted Text: ___ is one of the data gathering methods where respondents take the survey in a group context and then each respondent works individually, but they meet as a group and this allows the researcher to economize.',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Group self-administered survey b. Mall-intercept interview c. In-office interview d. Drop off survey', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Sales Management / Human Resource Management',
                'text' => 'Extracted Text: Which of the following can you employ as a recruitment and selection tool during the employment of sales people',
                'explanation' => 'Extracted Text: Which of the following can you employ as a recruitment and selection tool during the employment of sales people',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Bio-data b. Closing technique c. Prospecting technique d. Presentation technique', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Digital Marketing / Online Advertising',
                'text' => 'Extracted Text: What is the term used to describe the practice of targeting online advertisements to users based on their previous browsing behaviour?',
                'explanation' => 'Extracted Text: What is the term used to describe the practice of targeting online advertisements to users based on their previous browsing behaviour?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Behavioral targeting b. Native advertising c. Geo-targeting d. Retargeting', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Consumer Behavior / Decision Making Models',
                'text' => 'Extracted Text: ___ one of the decision making model where the consumer is a rational decision maker who makes "perfect" decision.',
                'explanation' => 'Extracted Text: ___ one of the decision making model where the consumer is a rational decision maker who makes "perfect" decision.',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'An Economic View b. An Emotional or Impulsive View c. A Passive View d. A Cognitive View', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Competitive Strategy / Market Positioning',
                'text' => 'Extracted Text: ___ may choose to adopt an aggressive stance and attack other firms, including the market leader, in an attempt to gain share and perhaps dominance.',
                'explanation' => 'Extracted Text: ___ may choose to adopt an aggressive stance and attack other firms, including the market leader, in an attempt to gain share and perhaps dominance.',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Market nicher b. Market challengers c. Market leaders d. Market followers', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Product Management / Product Levels',
                'text' => 'Extracted Text: Company X, which is a supplier of software products to company Y, is offering numerous additional services (such as training, consulting, and installation services) in addition to delivering high quality software products. The additional benefits offered to the buyer are part of the',
                'explanation' => 'Extracted Text: Company X, which is a supplier of software products to company Y, is offering numerous additional services (such as training, consulting, and installation services) in addition to delivering high quality software products. The additional benefits offered to the buyer are part of the',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Core product b. Augmented product c. Expected product d. Physical product', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Pricing Strategy / Cost Analysis',
                'text' => 'Extracted Text: Suppose a toaster manufacturer had the following costs and expected sales. Suppose also that the manufacturer wants to earn a 20 percent markup on sales. Variable cost - Birr 10 Fixed costs - Birr 300,000 Expected unit sales - 50,000 What is the cost per toaster?',
                'explanation' => 'Extracted Text: Suppose a toaster manufacturer had the following costs and expected sales. Suppose also that the manufacturer wants to earn a 20 percent markup on sales. Variable cost - Birr 10 Fixed costs - Birr 300,000 Expected unit sales - 50,000 What is the cost per toaster?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => '16 birr b. 18 birr c. 12 birr d. 6 birr', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Distribution Channel Management / Channel Conflict',
                'text' => 'Extracted Text: Which of the following is not the source of channel conflict?',
                'explanation' => 'Extracted Text: Which of the following is not the source of channel conflict?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Decision Domain Disagreements b. Perceptual harmony c. Role Incongruities d. Resource Scarcities', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Distribution Channel Management / Marketing Channels',
                'text' => 'Extracted Text: One of the following is not part of the channel structure of a company',
                'explanation' => 'Extracted Text: One of the following is not part of the channel structure of a company',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'The promotion strategy of the manufacturer b. The number of levels in the distribution channel c. The intensity of channels at various levels d. The types of channel intermediaries involved', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'ly on their products rather than on the underlying customer needs and benefits. This shortsightedness can lead to business failure as companies miss market shifts and changing customer preferences.',
                'text' => 'Extracted Text: The tendency that marketers pay more attention to the specific products they offer than to the benefits and experiences produced by these products is known as',
                'explanation' => 'Extracted Text: The tendency that marketers pay more attention to the specific products they offer than to the benefits and experiences produced by these products is known as',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Marketing plan b. Value creation c. Value upgrading d. Marketing myopia', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'International Trade / Incoterms',
                'text' => 'Extracted Text: ___ Under this term, the price includes delivery of goods alongside the vessel or other mode of transportation and the seller pays all charges up to that point',
                'explanation' => 'Extracted Text: ___ Under this term, the price includes delivery of goods alongside the vessel or other mode of transportation and the seller pays all charges up to that point',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'C & F- To Named Point of Destination b. Ex Works (EXW) c. FAS-Named Port of Shipment d. FOB-Named Point', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Revenue Management / Services Marketing',
                'text' => 'Extracted Text: ___ is a sophisticated form of supply and demand management that balances capacity utilization, pricing, market segmentation, and financial return.',
                'explanation' => 'Extracted Text: ___ is a sophisticated form of supply and demand management that balances capacity utilization, pricing, market segmentation, and financial return.',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Service management b. Capacity management c. Production management d. Yield management', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Sales Forecasting / Exponential Smoothing',
                'text' => 'Extracted Text: Assuming that sales forecasted for 2023 for Coffee was 18,000 quintals per year and actual sales for coffee was 15,000 quintals and smoothing constant of 0.70, what will be sales forecasted for the year 2024? FDt + α(ADt - FDt)',
                'explanation' => 'Extracted Text: Assuming that sales forecasted for 2023 for Coffee was 18,000 quintals per year and actual sales for coffee was 15,000 quintals and smoothing constant of 0.70, what will be sales forecasted for the year 2024? FDt + α(ADt - FDt)',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => '15,800 b. 15,600 c. 16,000 d. 15,900', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Motivation Theory / Consumer Behavior',
                'text' => 'Extracted Text: According to Maslow\'s Hierarchy of Needs, the lowest order of needs are called:',
                'explanation' => 'Extracted Text: According to Maslow\'s Hierarchy of Needs, the lowest order of needs are called:',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Self-actualization needs. b. Safety needs. c. Social needs. d. Physiological needs', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Distribution Channel Management / Channel Auditing',
                'text' => 'Extracted Text: Channel auditing include all of the following functions except',
                'explanation' => 'Extracted Text: Channel auditing include all of the following functions except',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Evaluate the nature of relationship between the manufacturer and intermediaries b. Evaluating how channel members perceive the manufacturer c. Suggest strategies to the manufacturer used to make the channel relationship viable and optimal d. Designing incentive package', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Services Marketing / Service Characteristics',
                'text' => 'Extracted Text: Which of the following is NOT a characteristics of service?',
                'explanation' => 'Extracted Text: Which of the following is NOT a characteristics of service?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Inseparability b. Perishability c. Homogeneity d. Intangibility', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Product Life Cycle / Marketing Strategy',
                'text' => 'Extracted Text: Which of the following strategies would you recommend during the decline stage of the product lifecycle?',
                'explanation' => 'Extracted Text: Which of the following strategies would you recommend during the decline stage of the product lifecycle?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Differentiation strategy b. Harvest strategy c. Building secondary demand strategy d. Building retailers support', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Marketing Intermediaries / Agricultural Marketing',
                'text' => 'Extracted Text: All of the following are the characteristics of commission merchants except',
                'explanation' => 'Extracted Text: All of the following are the characteristics of commission merchants except',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Conclude sales contract b. providing market coverage c. Physical holding of inventory d. Take title to the goods in which they deal', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'International Trade / Incoterms',
                'text' => 'Extracted Text: ___ Under these terms, the seller makes goods available to the buyer at a specific time and place, usually at the seller\'s place of business.',
                'explanation' => 'Extracted Text: ___ Under these terms, the seller makes goods available to the buyer at a specific time and place, usually at the seller\'s place of business.',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'C & F- To Named Point of Destination b. FOB-Named Point c. DDP-Delivered Duty Paid d. Ex Works (EXW)', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Sales Management / Sales Force Compensation',
                'text' => 'Extracted Text: For sales people who are labelled as goal oriented by Darmon, which type of compensation scheme would you recommend?',
                'explanation' => 'Extracted Text: For sales people who are labelled as goal oriented by Darmon, which type of compensation scheme would you recommend?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Commission based b. Linear compensation c. Fixed salary based d. Nonlinear compensation', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Marketing Utilities / Production',
                'text' => 'Extracted Text: What type of utility does the process of turning palm oil bunch to edible cooking oil creates?',
                'explanation' => 'Extracted Text: What type of utility does the process of turning palm oil bunch to edible cooking oil creates?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Quantity utility b. Assortment utility c. Place utility d. Form utility', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'International Marketing / Global Sales Management',
                'text' => 'Extracted Text: Effective executives and sales people, regardless of what foreign country they are operating in, share certain personal characteristics, skills and orientations.',
                'explanation' => 'Extracted Text: Effective executives and sales people, regardless of what foreign country they are operating in, share certain personal characteristics, skills and orientations.',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Emotional Stability b. High Level of Inflexibility c. Considerable Breadth of Knowledge d. Positive Outlook On International Assignment', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'International Business / Political Risk',
                'text' => 'Extracted Text: ___ a Political risks associated with a process whereby a company whose property is expropriated agrees to sell its operations not by choice But rather because of some explicit or implied coercion',
                'explanation' => 'Extracted Text: ___ a Political risks associated with a process whereby a company whose property is expropriated agrees to sell its operations not by choice But rather because of some explicit or implied coercion',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Nationalization b. Domestication c. Expropriation d. Creeping Expropriation', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'E-Commerce / Payment Systems',
                'text' => 'Extracted Text: Which of the following is NOT true about Online Credit Card Payment Systems',
                'explanation' => 'Extracted Text: Which of the following is NOT true about Online Credit Card Payment Systems',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'high merchant risk b. Adults with low income cannot be qualified for credit card c. High level of security d. Credit cards are not very democratic, even though they seem ubiquitous.', 'is_correct' => false],
                ['label' => 'a', 'text' => 'High merchant risk: This is True. Merchants face risks like chargebacks and fraud.', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Adults with low income cannot be qualified: This is True. Credit cards require creditworthiness, excluding low-income individuals.', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Not very democratic: This is True. Because they exclude those without credit history or income.', 'is_correct' => false],
                ['label' => 'c', 'text' => 'High level of security: In the context of this question (likely from a textbook discussing limitations), this is considered the False statement. While encryption exists, online credit card transactions are often cited as having security risks (fraud, identity theft) compared to other methods, or the statement implies a level of security that eliminates risk, which is not true.', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Consumer Behavior / Hierarchy of Effects',
                'text' => 'Extracted Text: Which of the following indicates the traditional response hierarchy?',
                'explanation' => 'Extracted Text: Which of the following indicates the traditional response hierarchy?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Cognitive-affective – behavior b. Behavior – affective – cognitive c. Affective- cognitive- behavior d. Cognitive – behavior – affective', 'is_correct' => true],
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
                'text' => 'Extracted Text: ___ typically has the largest market share and, by virtue of its pricing, advertising intensity, distribution coverage, technological advance and rate of new product introductions, it determines the nature, pace and bases of competition.',
                'explanation' => 'Extracted Text: ___ typically has the largest market share and, by virtue of its pricing, advertising intensity, distribution coverage, technological advance and rate of new product introductions, it determines the nature, pace and bases of competition.',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Market leaders b. Market nicher c. Market followers d. Market challengers', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Competitive Analysis / Industry Rivalry',
                'text' => 'Extracted Text: The intensity of competition from existing competitors will depend on several factors Except',
                'explanation' => 'Extracted Text: The intensity of competition from existing competitors will depend on several factors Except',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'The existence of high fixed costs. b. Whether or not competitor\'s product offerings and strategies are dissimilar. c. The relative size of competitors. d. The number of competitors.', 'is_correct' => false],
                ['label' => 'b', 'text' => 'The intensity of competition typically depends on the similarity of products (commodities lead to high competition). If products/strategies are dissimilar (differentiated), competition is usually lower. Therefore, phrasing it as depending on whether they are "dissimilar" is likely the intended "Except" answer, as the driving factor for high intensity is similarity/lack of differentiation.', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Brand Management / Branding',
                'text' => 'Extracted Text: What is the term used to describe the set of tangible and intangible attributes that represent what a brand stands for and how the company perceives itself?',
                'explanation' => 'Extracted Text: What is the term used to describe the set of tangible and intangible attributes that represent what a brand stands for and how the company perceives itself?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Brand identity b. Brand image c. Brand persona d. Brand essence', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Marketing Communications / Promotional Effectiveness',
                'text' => 'Extracted Text: Which of the following metrics would you employ in order measure the effectives of a promotional campaign?',
                'explanation' => 'Extracted Text: Which of the following metrics would you employ in order measure the effectives of a promotional campaign?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Level of advertising promotion b. Level of retailer promotion c. Level of consumer sale promotion d. Level of awareness', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'International Marketing / Market Segmentation',
                'text' => 'Extracted Text: All of the following criteria\'s have a positive contribution to measure the degree of attractiveness of an international market segment Except',
                'explanation' => 'Extracted Text: All of the following criteria\'s have a positive contribution to measure the degree of attractiveness of an international market segment Except',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Early stages of an industry\'s life cycle. b. Segments where consumers have high price sensitivity c. Long term potential for Segment Rate of Growth d. Huge Potential to create a differentiated position.', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Sales Management / Evolution of Selling',
                'text' => 'Extracted Text: ___ stage in the evolution of selling offers customers customization on every element of the marketing mix',
                'explanation' => 'Extracted Text: ___ stage in the evolution of selling offers customers customization on every element of the marketing mix',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Prospector b. Procreator c. Provider d. Persuader', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Personal Selling / Communication Process',
                'text' => 'Extracted Text: Noise in personal selling communication process may NOT refer to',
                'explanation' => 'Extracted Text: Noise in personal selling communication process may NOT refer to',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Misunderstanding b. Correct encoding c. Internet connection problem d. Incorrect decoding', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Organizational Buying Behavior / Decision Making Unit',
                'text' => 'Extracted Text: While evaluating the buying motives of people in the Decision Making Unit (DMU), those members emphasizing the impact of purchased item\'s compatibility with existing facilities and equipment are representatives of',
                'explanation' => 'Extracted Text: While evaluating the buying motives of people in the Decision Making Unit (DMU), those members emphasizing the impact of purchased item\'s compatibility with existing facilities and equipment are representatives of',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Maintenance unit b. Marketing unit c. Finance unit d. Purchasing unit', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Strategic Analysis / PESTLE Analysis',
                'text' => 'Extracted Text: All of the following questions are relevant about The PESTLE analysis EXCEPT',
                'explanation' => 'Extracted Text: All of the following questions are relevant about The PESTLE analysis EXCEPT',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'To what extent are existing technologies maturing? b. What are the existing organizational assets and competencies? c. What tax or other incentives are being developed that might affect strategy? d. What are economic prospects and inflation outlets for the countries in which the firm operates?', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Services Marketing / Marketing Mix',
                'text' => 'Extracted Text: Which of the following is NOT part of the extended service marketing mix (7Ps)?',
                'explanation' => 'Extracted Text: Which of the following is NOT part of the extended service marketing mix (7Ps)?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'People b. Product c. Physical evidence d. Process', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Digital Marketing / E-Commerce',
                'text' => 'Extracted Text: What is the term used to describe the process of converting website visitors into customers?',
                'explanation' => 'Extracted Text: What is the term used to describe the process of converting website visitors into customers?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Traffic analysis b. Content creation c. Conversion optimization d. Lead generation', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Services Marketing / Customer Relationship Management',
                'text' => 'Extracted Text: What is the significance of customer relationship management (CRM) in services marketing?',
                'explanation' => 'Extracted Text: What is the significance of customer relationship management (CRM) in services marketing?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'To streamline internal operations so as to improve service capacity b. To decrease the availability of services so as to improve customers perception of service c. To increase prices of services so as to improve profit margin d. To improve customer satisfaction and loyalty so as to improve profit margin', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Strategic Management / Strategic Planning',
                'text' => 'Extracted Text: One of the following statement is not true about basic criteria for selecting strategic alternatives',
                'explanation' => 'Extracted Text: One of the following statement is not true about basic criteria for selecting strategic alternatives',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'They involve a sustainable competitive advantage. b. They provide inadequate flexibility for the business and the organization. c. They are responsive to the external environment. d. They are consistent with other strategies in the organization.', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Marketing Environment Analysis',
                'text' => 'Extracted Text: One of the following is not part of the microenvironment of a company',
                'explanation' => 'Extracted Text: One of the following is not part of the microenvironment of a company',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Competitive environment b. Technological environment c. Economic environment d. Natural environment', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Integrated Marketing Communications (IMC)',
                'text' => 'Extracted Text: Which of the following is a characteristic of a successful IMC strategy?',
                'explanation' => 'Extracted Text: Which of the following is a characteristic of a successful IMC strategy?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Fragmented messaging b. Limited use of multiple channels c. Inconsistent branding d. Complementarity effect', 'is_correct' => false],
                ['label' => 'a', 'text' => 'Fragmented messaging - IMC requires unified, consistent messaging', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Limited use of multiple channels - IMC leverages multiple channels effectively', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Inconsistent branding - IMC requires consistent branding across all touchpoints', 'is_correct' => false],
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
                    'is_correct' => $opt['is_correct'],
                    'created_at' => $now,
                    'updated_at' => $now
                ]);
            }
        }
    }
}