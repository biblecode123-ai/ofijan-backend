<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class MarketingExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10005;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Marketing Exit Exam 2018', 'category_id' => $categoryId, 'department_id' => 33,
            'total_time' => 120, 'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
            [
                'question_text' => '_______________ compares the means of two independent groups in order to determine whether there is statistical evidence that the associated population means are significantly different.', 'answer' => 'Independent Samples T-test', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Chi-square ($X^2$) Tests', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Paired Samples T-Test', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'One-Sample Test', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Independent Samples T-test', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The document that provides information about the goods, their origin, estimated value, and destination is known as:', 'answer' => 'Customs entry', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Letter of credit', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Certificate of origin', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Customs entry', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Delivery order', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'AIDA in sales management stands for', 'answer' => 'Attention-Interest-Desire-Action', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Attention-Interest-Decide-Action', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Attitude-Interest-Discrete-Action', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Attention-Interest-Desire-Action', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Attention-Interest-Discrete-Action', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '______ search engine optimizing strategy is based on website architecture.', 'answer' => 'Organic search b. Paid search c. A/B search d. Search engine', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Organic search b. Paid search c. A/B search d. Search engine', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '______ is the one in which equipment or work processes are arranged according to the progressive steps by which the product is made.', 'answer' => 'Assembly line', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Project layout', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Assembly line', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Job shops', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Work center', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Moisture content, degree of discoloration, MOG, percentage of broken kernel are all variables used in', 'answer' => 'Grading grain', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Grading Poultry', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Grading grain', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Grading livestock', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Grading milk', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_____ is defined as, "a tendency to distort or ignore information that is either personally threatening or culturally unacceptable', 'answer' => 'Perceptual defense is a psychological concept where individuals unconsciously protect themselves by distorting, blocking, or ignoring information that they find threatening, anxiety-provoking, or culturally unacceptable. This is a defense mechanism that helps people avoid psychological discomfort. Selective Retention refers to remembering only information that supports existing beliefs Salience bias is focusing on prominent or standout items Perceptual vigilance is being more aware of information relevant to current needs', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Selective Retention b. Salience bias c. Perceptual vigilance d. Perceptual defense', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following is not the part of agricultural production subsystem', 'answer' => 'Local governments', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Local governments', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Herders', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Farmers', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Fishermen', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '__________under this term the seller undertakes the delivery of goods to the place named in the country of import, most likely the buyer\'s warehouse, with all costs and duties paid.', 'answer' => 'DDP-Delivered Duty Paid', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Ex Works (EXW)', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Delivered Duty Unpaid (DDU)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'DDP-Delivered Duty Paid', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'FOB-Named Point', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_______is and export document that contains particulars of the product and its destination, and is used to control exports and compile statistical information about exports.', 'answer' => 'Export declaration', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Export declaration', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Delivery order', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Insurance certificate', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ocean bill of lading', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A Research Objective is a goal-oriented statement or question that specifies what information is needed to solve a problem. Identify which of the following is not true about setting research objective?', 'answer' => 'Should be broad', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Should be actionable', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Should be clear,', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Should be specific,', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Should be broad', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '_______ is the cheapest, safest, and most reliable form of transporting gas and liquids.', 'answer' => 'Pipeline', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Parcel', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Pipeline', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Trucks', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Cargo', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_______ is a standardized agreements between a buyer and a seller to exchange a pre-agreed quantity of an asset of pre-specified quality at a specific price, and at a pre-specified future date', 'answer' => 'Future contract', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Labor contract', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Future contract', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Financing contract', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Support contract', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which e-marketing strategy would you use to optimize visibility of a website via search engine results?', 'answer' => 'Search engine optimization (SEO)', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Search engine optimization (SEO)', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Affiliate', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Pay-per-click (PPC) advertising', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Social media marketing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which marketing communication tool involves paid, non-personal presentation and promotion of ideas, goods, or services by an identified sponsor?', 'answer' => 'Advertising', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Personal Selling', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Advertising', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Direct Marketing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Public Relations', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_______ are traders who attempt to anticipate and profit from futures price movements.', 'answer' => 'Speculators are traders who take on risk by betting on future price movements to make profits. Hedgers, in contrast, use futures to reduce or eliminate risk. ________________________________________', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'futures contracts b. Hedgers c. Speculators d. Risk Management', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: What is the purpose of sales performance evaluation in sales management?', 'answer' => 'To assess the effectiveness and efficiency of sales efforts b. To decrease duplication of effort c. To determine competitors\' marketing strategies d. To increase territory coverage', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'To assess the effectiveness and efficiency of sales efforts b. To decrease duplication of effort c. To determine competitors\' marketing strategies d. To increase territory coverage', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Improvement based on marketing analytics will lead to enhancing which aspect of SEO?', 'answer' => 'SEO (Search Engine Optimization) specifically focuses on improving organic (non-paid) search results. Marketing analytics helps optimize content and strategies to rank higher in organic search results. ________________________________________', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Paid search b. A/B search c. Search engine d. Organic search', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Analysis of the marketing services agencies include evaluating the capabilities of all of the following firms except', 'answer' => 'Warehousing firms are part of logistics and supply chain management, not marketing services agencies. Advertising agencies, media firms, and marketing research firms all provide marketing-related services.', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'advertising agencies b. warehousing firms c. media firms d. the marketing research firms', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Which product management function involves determining the features, design, and packaging of a product?', 'answer' => 'Product development is the function that involves determining the features, design, and packaging of a product. This is the stage where product specifications and characteristics are defined. ________________________________________', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Positioning b. Branding c. Product positioning d. Product development', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Which branding strategy involves creating separate brands for different product categories to avoid brand dilution?', 'answer' => 'Individual branding (also called multi-branding) involves creating separate, distinct brands for different products or product categories. This strategy helps avoid brand dilution and allows each product to have its own unique identity. ________________________________________', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Umbrella branding b. Line extension c. Co-branding d. Individual branding', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: What is the purpose of sales forecasting in sales management?', 'answer' => 'To predict future sales level based on historical data b. To increase marketing expenses c. To decrease production costs d. To analyze competitors\' marketing strategies', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'To predict future sales level based on historical data b. To increase marketing expenses c. To decrease production costs d. To analyze competitors\' marketing strategies', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: The process by which people select, organize, and interpret information to form a meaningful picture of the world is called____.', 'answer' => 'Perception is defined as the process by which individuals select, organize, and interpret sensory information to create a meaningful picture of the world. This is a fundamental concept in understanding consumer behavior. ________________________________________', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Readiness b. Selectivity c. Perception d. Exposure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Which of the following is an example of a push promotional strategy?', 'answer' => 'A push strategy focuses on promoting products to intermediaries (wholesalers, retailers) to "push" the product through the distribution channel. Trade sales promotion targets these intermediaries. Options a, b, and c are consumer promotions, which are pull strategies. ________________________________________', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Giving discount for consumers b. Buy one get one free promotion c. Distributing coupons to consumers d. Trade sales promotion', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Which of the following is not true about treatment of unsatisfactory responses?', 'answer' => 'Proper treatments for unsatisfactory responses include assigning missing values, returning to the field for re-collection, or discarding the response. Arbitrarily substituting the highest value would introduce bias and is not an acceptable data cleaning practice. ________________________________________', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Assign missing values b. Return to field c. Discard unsatisfactory respondents d. Substitute the highest value in a given likert scale.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: ___ is a separate company that is created and jointly owned by two or more independent entities to achieve a common business objects.', 'answer' => 'A joint venture is a business arrangement where two or more parties create a separate entity that they jointly own to achieve common business objectives. ________________________________________', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Management contracts b. Joint Venture c. Turnkey Operations d. Manufacturing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Which of the following would you use as a good communication objective in IMC?', 'answer' => 'Increasing level of recognition b. Increasing revenue level c. Increasing sales level d. Increasing market share level', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Increasing level of recognition b. Increasing revenue level c. Increasing sales level d. Increasing market share level', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: If a company improves the result of keyword search for its website through improvement in marketing analytics, then it undertook___?', 'answer' => 'Search engine optimization (SEO) b. Influencer marketing c. Remarketing d. Pay-per-click (PPC)', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Search engine optimization (SEO) b. Influencer marketing c. Remarketing d. Pay-per-click (PPC)', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: What is the term used to describe the process of managing the product through its lifecycle in order satisfying customer needs and wants?', 'answer' => 'Product management is the organizational function that manages the development, marketing, and ongoing support of a product throughout its entire lifecycle, from conception to discontinuation, with the goal of satisfying customer needs and wants. ________________________________________', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Marketing mix b. Market segmentation c. Product management d. Product positioning', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: ___ is a criterion for effective segmentation that indicates the size and potential of the target market.', 'answer' => 'Substantiality is one of the key criteria for effective market segmentation. It refers to the segment being large enough and profitable enough to serve - it must have sufficient size and purchasing potential to justify the development of a tailored marketing program. ________________________________________', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Reach b. Meaningfulness c. Substantiality d. Accessibility', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Which of the following can be used as an objective measure of conversion rate for an ecommerce website?', 'answer' => 'For an ecommerce website, conversion rate is primarily measured by the percentage of visitors who complete a purchase. Level of sales directly measures this conversion from visitor to customer. While other metrics are useful, sales level is the most direct measure of ecommerce conversion. ________________________________________', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Number of visitor to the website b. Level of sales c. Abandonment rates d. Number of leads generated', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Which of the following is NOT a factor considered when conducting a brand audit?', 'answer' => 'A brand audit typically examines factors such as brand awareness, brand loyalty, brand performance, perceived quality, and brand associations. "Brand depth" is not a standard metric used in brand audits. Brand audits focus on measuring the health and strength of a brand in the marketplace.', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Brand awareness b. Brand loyalty c. Brand depth d. Brand performance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: If you introduce an innovative service at high initial price, then you are practicing ___?', 'answer' => 'Price skimming involves setting a high initial price for a new or innovative product/service to "skim" maximum revenue from early adopters who are willing to pay more. The price is typically lowered over time as the product moves through its lifecycle. ________________________________________', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Premium pricing b. Penetration pricing c. Skimming pricing d. Value-based pricing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Which of the following is NOT true about the result of poor selection process in personal selling?', 'answer' => 'Management may rule by management by exception b. Additional training need by the sales team c. Under-performance in sales activities d. Managers may need to make more supervision of the sales people', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Management may rule by management by exception b. Additional training need by the sales team c. Under-performance in sales activities d. Managers may need to make more supervision of the sales people', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: The last stage in Developing The strategic Marketing Plan', 'answer' => 'The strategic marketing planning process typically follows this sequence: 1) Situational Analysis (which includes market analysis and competitor analysis), followed by 2) Developing Strategies and Action Plans. Strategies and action plans represent the final stage where objectives are translated into specific marketing tactics and implementation plans. ________________________________________', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Situational Analysis b. Competitor Analysis c. Market Analysis d. Strategies and Action Plans', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: One of the behavioral school which Views behavior as a function of the consumer\'s assessment of the degree to which purchase behavior leads to satisfaction which in turn leads to repeat repurchase.', 'answer' => 'Instrumental conditioning (also called operant conditioning) is a learning theory where behavior is modified by its consequences. In consumer behavior, when a purchase leads to satisfaction (positive reinforcement), the consumer learns to repeat that behavior. This differs from classical conditioning, which involves learned associations between stimuli.', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Cognitive school b. Conditioned stimulus c. Classical conditioning d. Instrumental conditioning:', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: The futures market serves a variety of purpose Except', 'answer' => 'Hinder the financing of stored commodities b. A price-discovery mechanism c. Lock in profitable prices d. A speculative medium', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Hinder the financing of stored commodities b. A price-discovery mechanism c. Lock in profitable prices d. A speculative medium', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Almaz would like to have hairdressing services only from one service provider all the time. Such kind of loyalty is known as', 'answer' => 'Hard-core loyalty (also called absolute loyalty) describes consumers who are committed to a single brand or service provider and purchase exclusively from them. Switchers have no loyalty, shifting loyalty moves between brands, and split loyalty involves dividing purchases among several brands. ________________________________________', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Switcher b. Hard-core Loyalty c. Shifting Loyalty d. Split Loyalty', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: One of the following is a trade sales promotion tool', 'answer' => 'Allowances (such as trade allowances, slotting allowances, or promotional allowances) are trade sales promotion tools directed at intermediaries like wholesalers and retailers. Samples, coupons, and free trials are consumer sales promotion tools directed at end consumers. ________________________________________', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Samples b. Coupon c. Free trial d. Allowances', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: ___ is a type Primary Scale of Measurement which uses temperature, attitudes, opinions, index numbers and where the zero point is Arbitrary.', 'answer' => 'Interval Scale b. Nominal Scale c. Ordinal Scale d. Ratio Scale', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Interval Scale b. Nominal Scale c. Ordinal Scale d. Ratio Scale', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: What is the purpose of setting communication objectives in IMC planning?', 'answer' => 'Communication objectives in IMC planning establish clear, measurable goals that serve as criteria for evaluating whether the campaign was successful. They provide benchmarks against which campaign effectiveness can be assessed. Pricing strategies, demographics identification, and budget allocation are separate marketing decisions. ________________________________________', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'To develop product pricing strategies b. To establish criteria for evaluating campaign effectiveness c. To identify target audience demographics d. To determine the budget allocation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Quantitative measures of performance related to INPUT does NOT include?', 'answer' => 'Input measures track the effort and activities put into the sales process (calls made, calls per account). Profits generated are an OUTPUT measure - they represent the results or outcomes of the sales efforts, not the inputs or activities. ________________________________________', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Number of calls made b. Profits generated c. Calls per potential account d. Calls per active account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: All are true about major elements and potential benefits of the marketing audit Except:', 'answer' => 'Sales Forecasting b. The clearer identification of future opportunities and threats c. The objective evaluation of past performance and present activities d. The detailed analysis of the external environment and internal situation', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Sales Forecasting b. The clearer identification of future opportunities and threats c. The objective evaluation of past performance and present activities d. The detailed analysis of the external environment and internal situation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Which of the following is not true about the importance of The Importance of Strategic Marketing', 'answer' => 'While strategic marketing does encourage long-term thinking, it doesn\'t necessarily "force" a long-range view - strategic marketing can address both short-term and long-term objectives. The other options are definite benefits: strategic marketing makes resource allocation visible, provides management and control systems, and aids in strategic analysis and decision-making.', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Make visible the resource allocation decision. b. Provide a strategic management and control system c. Aid strategic analysis and decision making d. Force a Long Range View.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: All of the following are agricultural marketing activities except', 'answer' => 'Growing and harvesting b. Producing and marketing agricultural software c. Providing information d. Grading products', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Growing and harvesting b. Producing and marketing agricultural software c. Providing information d. Grading products', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: ___ refers to one of the several ways of independent auditing in which the marketing audit can be conducted.', 'answer' => 'An audit by a manager of the same status but drawn from a different department or division within the organization b. An audit by a more senior manager within the same department or division. c. An audit conducted by an outside specialist is not recommended. d. A self-audit in which managers use a checklist to assess their own results and methods of operation', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'An audit by a manager of the same status but drawn from a different department or division within the organization b. An audit by a more senior manager within the same department or division. c. An audit conducted by an outside specialist is not recommended. d. A self-audit in which managers use a checklist to assess their own results and methods of operation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Making the product available at or near the location where customer wants it is known as', 'answer' => 'Place utility is created by making products available where customers want them. Time utility (c) is about having products available when customers want them. Assortment utility (b) is about having the right mix of products. "Location utility" (a) is not a standard marketing term. ________________________________________', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Location utility b. Assortment utility c. Time utility d. Place utility', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: ___ is the function that links the consumer, customer, and public to the marketer through information—information used to identify and define marketing opportunities and problems; generate, refine, and evaluate marketing actions; monitor marketing performance; and improve understanding of marketing as a process', 'answer' => 'Correct Answer: This is the definition of Marketing Research (None of the options perfectly match, but the question appears incomplete or the answer should be "Marketing Research") This is the official American Marketing Association (AMA) definition of Marketing Research. The options provided (a, b, c, d) are all TYPES of marketing research, but none of them is the complete definition provided. If forced to choose, this question may have an error or missing option for "Marketing Research" itself.', 'explanation' => '',
                'options' => [
                    ['label' => 'a', 'text' => 'Market Potential Research b. Problem identification research c. Problem-Solving Research d. Market Share Research', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: While evaluating the suppliers capability, capabilities of suppliers related to production equipment and quality control tools are known as', 'answer' => 'Technical capabilities refer to a supplier\'s production equipment, quality control tools, technical expertise, and manufacturing processes. Financial capabilities relate to financial stability, strategic planning to long-term planning ability, and managerial capabilities to management competence. ________________________________________', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Financial capabilities b. Strategic planning capabilities c. Technical capabilities d. Managerial capabilities', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Given that sales of sugar level for the past three years are 11, 200, 10,700, and 11,150, determine the sales level for the next year using simple moving average technique of all three years data.', 'answer' => '11,016.67 b. 11,500.56 c. 12,046.33 d. 11, 050.76', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => '11,016.67 b. 11,500.56 c. 12,046.33 d. 11, 050.76', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: ___ require more extensive research and proof before adopting a new product, technology, or trend.', 'answer' => 'Late Majority(Skeptical); b. Early Majority(Deliberate); c. Early Adopters (Respectable); d. Laggards(Traditional):', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Late Majority(Skeptical); b. Early Majority(Deliberate); c. Early Adopters (Respectable); d. Laggards(Traditional):', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: ___ is one of the data gathering methods where respondents take the survey in a group context and then each respondent works individually, but they meet as a group and this allows the researcher to economize.', 'answer' => 'Group self-administered survey b. Mall-intercept interview c. In-office interview d. Drop off survey', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Group self-administered survey b. Mall-intercept interview c. In-office interview d. Drop off survey', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Which of the following can you employ as a recruitment and selection tool during the employment of sales people', 'answer' => 'Bio-data b. Closing technique c. Prospecting technique d. Presentation technique', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Bio-data b. Closing technique c. Prospecting technique d. Presentation technique', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: What is the term used to describe the practice of targeting online advertisements to users based on their previous browsing behaviour?', 'answer' => 'Behavioral targeting b. Native advertising c. Geo-targeting d. Retargeting', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Behavioral targeting b. Native advertising c. Geo-targeting d. Retargeting', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: ___ one of the decision making model where the consumer is a rational decision maker who makes "perfect" decision.', 'answer' => 'An Economic View b. An Emotional or Impulsive View c. A Passive View d. A Cognitive View', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'An Economic View b. An Emotional or Impulsive View c. A Passive View d. A Cognitive View', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: ___ may choose to adopt an aggressive stance and attack other firms, including the market leader, in an attempt to gain share and perhaps dominance.', 'answer' => 'Market challengers are firms in second or lower positions that aggressively attack market leaders and competitors to gain market share and improve their position. Market leaders (c) dominate the market, market followers (d) maintain their position without aggressive attacks, and market nichers (a) focus on small, specialized segments.', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Market nicher b. Market challengers c. Market leaders d. Market followers', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Company X, which is a supplier of software products to company Y, is offering numerous additional services (such as training, consulting, and installation services) in addition to delivering high quality software products. The additional benefits offered to the buyer are part of the', 'answer' => 'The augmented product includes additional features, benefits, and services that go beyond the core and expected product. Training, consulting, and installation services are value-added services that augment the core software product. ________________________________________', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Core product b. Augmented product c. Expected product d. Physical product', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Suppose a toaster manufacturer had the following costs and expected sales. Suppose also that the manufacturer wants to earn a 20 percent markup on sales. Variable cost - Birr 10 Fixed costs - Birr 300,000 Expected unit sales - 50,000 What is the cost per toaster?', 'answer' => '16 birr b. 18 birr c. 12 birr d. 6 birr', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => '16 birr b. 18 birr c. 12 birr d. 6 birr', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Which of the following is not the source of channel conflict?', 'answer' => 'Perceptual harmony refers to agreement and shared understanding among channel members, which actually REDUCES conflict rather than causing it. Decision domain disagreements, role incongruities, and resource scarcities are all common sources of channel conflict.', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Decision Domain Disagreements b. Perceptual harmony c. Role Incongruities d. Resource Scarcities', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: One of the following is not part of the channel structure of a company', 'answer' => 'The promotion strategy of the manufacturer b. The number of levels in the distribution channel c. The intensity of channels at various levels d. The types of channel intermediaries involved', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'The promotion strategy of the manufacturer b. The number of levels in the distribution channel c. The intensity of channels at various levels d. The types of channel intermediaries involved', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: The tendency that marketers pay more attention to the specific products they offer than to the benefits and experiences produced by these products is known as', 'answer' => '________________________________________', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Marketing plan b. Value creation c. Value upgrading d. Marketing myopia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: ___ Under this term, the price includes delivery of goods alongside the vessel or other mode of transportation and the seller pays all charges up to that point', 'answer' => 'FAS (Free Alongside Ship) means the seller delivers when the goods are placed alongside the vessel at the named port of shipment. The seller is responsible for all costs and risks up to that point. EXW places minimum obligation on the seller, FOB requires delivery on board the vessel, and C&F (CFR) includes cost and freight to the destination port.', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'C & F- To Named Point of Destination b. Ex Works (EXW) c. FAS-Named Port of Shipment d. FOB-Named Point', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: ___ is a sophisticated form of supply and demand management that balances capacity utilization, pricing, market segmentation, and financial return.', 'answer' => 'Yield management (also called revenue management) is a sophisticated pricing and capacity management strategy that balances supply and demand by adjusting prices based on market segmentation, capacity utilization, and expected financial returns. It\'s commonly used in industries like airlines, hotels, and car rentals. ________________________________________', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Service management b. Capacity management c. Production management d. Yield management', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Assuming that sales forecasted for 2023 for Coffee was 18,000 quintals per year and actual sales for coffee was 15,000 quintals and smoothing constant of 0.70, what will be sales forecasted for the year 2024? FDt + α(ADt - FDt)', 'answer' => 'Using the exponential smoothing formula: • FDt+1 = FDt + α(ADt - FDt) • FDt+1 = 18,000 + 0.70(15,000 - 18,000) • FDt+1 = 18,000 + 0.70(-3,000) • FDt+1 = 18,000 - 2,100 • FDt+1 = 15,900 ________________________________________', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => '15,800 b. 15,600 c. 16,000 d. 15,900', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: According to Maslow\'s Hierarchy of Needs, the lowest order of needs are called:', 'answer' => 'Maslow\'s Hierarchy of Needs is arranged in a pyramid with physiological needs (food, water, shelter, sleep) at the bottom as the most basic needs. Above these are safety needs, social needs, esteem needs, and finally self-actualization at the top. ________________________________________', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Self-actualization needs. b. Safety needs. c. Social needs. d. Physiological needs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Channel auditing include all of the following functions except', 'answer' => 'Channel auditing involves evaluating and assessing channel relationships, perceptions, and performance. It includes analyzing relationships, member perceptions, and suggesting improvements. Designing incentive packages is a channel management/implementation activity, not an auditing function.', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Evaluate the nature of relationship between the manufacturer and intermediaries b. Evaluating how channel members perceive the manufacturer c. Suggest strategies to the manufacturer used to make the channel relationship viable and optimal d. Designing incentive package', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Which of the following is NOT a characteristics of service?', 'answer' => 'Services are characterized by four main features (IHIP): Intangibility, Inseparability, Heterogeneity (variability), and Perishability. Services are NOT homogeneous - they are heterogeneous, meaning they vary in quality and delivery. Homogeneity (uniformity/consistency) is actually a characteristic of physical goods, not services. ________________________________________', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Inseparability b. Perishability c. Homogeneity d. Intangibility', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Which of the following strategies would you recommend during the decline stage of the product lifecycle?', 'answer' => 'During the decline stage, sales and profits are falling. A harvest strategy involves reducing marketing and other costs while continuing to sell the product to maximize short-term profits before eventually discontinuing it. Differentiation, building secondary demand, and building retailer support are strategies more appropriate for introduction, growth, or maturity stages. ________________________________________', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Differentiation strategy b. Harvest strategy c. Building secondary demand strategy d. Building retailers support', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: All of the following are the characteristics of commission merchants except', 'answer' => 'Commission merchants take title to goods, conclude sales contracts, and provide market coverage, but they typically do NOT physically hold inventory. They arrange sales and transactions on commission without taking physical possession of the goods. They work more as facilitators who connect buyers and sellers. ________________________________________', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Conclude sales contract b. providing market coverage c. Physical holding of inventory d. Take title to the goods in which they deal', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: ___ Under these terms, the seller makes goods available to the buyer at a specific time and place, usually at the seller\'s place of business.', 'answer' => 'Ex Works (EXW) means the seller makes the goods available at their premises (factory, warehouse, place of business), and the buyer is responsible for all transportation costs and risks from that point onward. This represents minimum obligation for the seller. C&F, FOB, and DDP all involve the seller taking more responsibility for transportation and delivery.', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'C & F- To Named Point of Destination b. FOB-Named Point c. DDP-Delivered Duty Paid d. Ex Works (EXW)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: For sales people who are labelled as goal oriented by Darmon, which type of compensation scheme would you recommend?', 'answer' => 'Commission based b. Linear compensation c. Fixed salary based d. Nonlinear compensation', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Commission based b. Linear compensation c. Fixed salary based d. Nonlinear compensation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: What type of utility does the process of turning palm oil bunch to edible cooking oil creates?', 'answer' => 'Form utility is created by transforming raw materials or components into finished products that customers want. Converting palm oil bunches (raw material) into edible cooking oil (finished product) changes the form of the product, making it usable and valuable to consumers. ________________________________________', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Quantity utility b. Assortment utility c. Place utility d. Form utility', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Effective executives and sales people, regardless of what foreign country they are operating in, share certain personal characteristics, skills and orientations.', 'answer' => 'Effective international executives and salespeople need emotional stability, breadth of knowledge, and a positive outlook on international assignments. High inflexibility would be a DISADVANTAGE in international business, where adaptability and cultural sensitivity are crucial. This appears to be asking which is NOT a shared characteristic. ________________________________________', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Emotional Stability b. High Level of Inflexibility c. Considerable Breadth of Knowledge d. Positive Outlook On International Assignment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: ___ a Political risks associated with a process whereby a company whose property is expropriated agrees to sell its operations not by choice But rather because of some explicit or implied coercion', 'answer' => 'Expropriation occurs when a host government takes control of a company\'s assets or operations, often with some compensation, but under coercion rather than voluntary choice. Nationalization is broader industry-wide takeover, domestication involves transferring ownership to locals, and creeping expropriation is gradual interference rather than direct takeover.', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Nationalization b. Domestication c. Expropriation d. Creeping Expropriation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Which of the following is NOT true about Online Credit Card Payment Systems', 'answer' => 'High level of security: In the context of this question (likely from a textbook discussing limitations), this is considered the False statement. While encryption exists, online credit card transactions are often cited as having security risks (fraud, identity theft) compared to other methods, or the statement implies a level of security that eliminates risk, which is not true.', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'high merchant risk b. Adults with low income cannot be qualified for credit card c. High level of security d. Credit cards are not very democratic, even though they seem ubiquitous.', 'is_correct' => 0],
                    ['label' => 'a', 'text' => 'High merchant risk: This is True. Merchants face risks like chargebacks and fraud.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Adults with low income cannot be qualified: This is True. Credit cards require creditworthiness, excluding low-income individuals.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Not very democratic: This is True. Because they exclude those without credit history or income.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'High level of security: In the context of this question (likely from a textbook discussing limitations), this is considered the False statement. While encryption exists, online credit card transactions are often cited as having security risks (fraud, identity theft) compared to other methods, or the statement implies a level of security that eliminates risk, which is not true.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Which of the following indicates the traditional response hierarchy?', 'answer' => 'Cognitive-affective – behavior b. Behavior – affective – cognitive c. Affective- cognitive- behavior d. Cognitive – behavior – affective', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Cognitive-affective – behavior b. Behavior – affective – cognitive c. Affective- cognitive- behavior d. Cognitive – behavior – affective', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Cognitive: They learn about the product (Think).', 'answer' => 'Independent Samples T-test compares the means of two independent groups.', 'explanation' => 'd',
                'options' => [
                ]
            ],
            [
                'question_text' => 'Affective: They develop feelings/attitudes about it (Feel).', 'answer' => 'Customs entry is a formal declaration made to customs authorities.', 'explanation' => 'c',
                'options' => [
                ]
            ],
            [
                'question_text' => 'Behavior: They make a purchase (Do). ________________________________________', 'answer' => '', 'explanation' => '',
                'options' => [
                ]
            ],
            [
                'question_text' => 'Extracted Text: ___ typically has the largest market share and, by virtue of its pricing, advertising intensity, distribution coverage, technological advance and rate of new product introductions, it determines the nature, pace and bases of competition.', 'answer' => 'Market leaders b. Market nicher c. Market followers d. Market challengers', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Market leaders b. Market nicher c. Market followers d. Market challengers', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: The intensity of competition from existing competitors will depend on several factors Except', 'answer' => 'The intensity of competition typically depends on the similarity of products (commodities lead to high competition). If products/strategies are dissimilar (differentiated), competition is usually lower. Therefore, phrasing it as depending on whether they are "dissimilar" is likely the intended "Except" answer, as the driving factor for high intensity is similarity/lack of differentiation.', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'The existence of high fixed costs. b. Whether or not competitor\'s product offerings and strategies are dissimilar. c. The relative size of competitors. d. The number of competitors.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The intensity of competition typically depends on the similarity of products (commodities lead to high competition). If products/strategies are dissimilar (differentiated), competition is usually lower. Therefore, phrasing it as depending on whether they are "dissimilar" is likely the intended "Except" answer, as the driving factor for high intensity is similarity/lack of differentiation.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: What is the term used to describe the set of tangible and intangible attributes that represent what a brand stands for and how the company perceives itself?', 'answer' => 'Brand identity b. Brand image c. Brand persona d. Brand essence', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Brand identity b. Brand image c. Brand persona d. Brand essence', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Which of the following metrics would you employ in order measure the effectives of a promotional campaign?', 'answer' => 'Level of awareness is an outcome metric that measures whether the promotional campaign successfully increased consumer knowledge and recognition of the product or brand. Options a, b, and c are inputs (activities) rather than effectiveness measures. Awareness is a key indicator of whether promotional efforts are reaching and impacting the target audience. ________________________________________', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Level of advertising promotion b. Level of retailer promotion c. Level of consumer sale promotion d. Level of awareness', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: All of the following criteria\'s have a positive contribution to measure the degree of attractiveness of an international market segment Except', 'answer' => 'High price sensitivity is generally UNATTRACTIVE for market segments because it leads to: • Lower profit margins • Intense price competition • Difficulty in building brand loyalty • Pressure to constantly reduce prices The other options are all positive attractiveness factors: early industry life cycle stages offer growth opportunities, long-term growth potential is desirable, and the ability to create differentiation is a key success factor.', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Early stages of an industry\'s life cycle. b. Segments where consumers have high price sensitivity c. Long term potential for Segment Rate of Growth d. Huge Potential to create a differentiated position.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: ___ stage in the evolution of selling offers customers customization on every element of the marketing mix', 'answer' => 'The Procreator stage represents the most advanced stage in the evolution of selling, where salespeople offer complete customization of every element of the marketing mix to meet individual customer needs. The Prospector focuses on finding customers, Persuader on convincing customers, and Provider on providing solutions, but Procreator goes further with full customization. ________________________________________', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Prospector b. Procreator c. Provider d. Persuader', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Noise in personal selling communication process may NOT refer to', 'answer' => 'Noise in communication refers to anything that interferes with or distorts the message transmission. Misunderstanding, internet connection problems, and incorrect decoding are all forms of noise that disrupt communication. Correct encoding is NOT noise - it means the message is properly prepared and formatted for transmission, which facilitates rather than hinders communication. ________________________________________', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Misunderstanding b. Correct encoding c. Internet connection problem d. Incorrect decoding', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: While evaluating the buying motives of people in the Decision Making Unit (DMU), those members emphasizing the impact of purchased item\'s compatibility with existing facilities and equipment are representatives of', 'answer' => 'Maintenance unit b. Marketing unit c. Finance unit d. Purchasing unit', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Maintenance unit b. Marketing unit c. Finance unit d. Purchasing unit', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Extracted Text: All of the following questions are relevant about The PESTLE analysis EXCEPT', 'answer' => 'PESTLE analysis examines the external macro-environment: • Political (tax, incentives - option c) • Economic (economic prospects, inflation - option d) • Social • Technological (technology maturing - option a) • Legal • Environmental Option b asks about internal organizational assets and competencies, which is part of internal analysis (like SWOT), not external PESTLE analysis.', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'To what extent are existing technologies maturing? b. What are the existing organizational assets and competencies? c. What tax or other incentives are being developed that might affect strategy? d. What are economic prospects and inflation outlets for the countries in which the firm operates?', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Which of the following is NOT part of the extended service marketing mix (7Ps)?', 'answer' => 'The 7Ps consist of the original 4Ps (Product, Price, Place, Promotion) plus the extended 3Ps (People, Process, Physical evidence). The question asks about the "extended" service marketing mix, which specifically refers to the additional 3Ps added for services. Product is part of the original 4Ps, not the extended portion. ________________________________________', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'People b. Product c. Physical evidence d. Process', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: What is the term used to describe the process of converting website visitors into customers?', 'answer' => 'Conversion optimization (or conversion rate optimization - CRO) is the systematic process of increasing the percentage of website visitors who take a desired action, such as making a purchase or becoming customers. Traffic analysis (a) measures visitor behavior, content creation (b) is about producing content, and lead generation (d) is about attracting potential customers. ________________________________________', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Traffic analysis b. Content creation c. Conversion optimization d. Lead generation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: What is the significance of customer relationship management (CRM) in services marketing?', 'answer' => 'CRM focuses on building and maintaining long-term relationships with customers by improving satisfaction and loyalty. This leads to repeat business, customer retention, and ultimately improved profitability. The other options do not represent the primary purpose of CRM. ________________________________________', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'To streamline internal operations so as to improve service capacity b. To decrease the availability of services so as to improve customers perception of service c. To increase prices of services so as to improve profit margin d. To improve customer satisfaction and loyalty so as to improve profit margin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: One of the following statement is not true about basic criteria for selecting strategic alternatives', 'answer' => 'This statement is NOT TRUE. Good strategic alternatives should provide ADEQUATE flexibility, not inadequate flexibility. Strategic alternatives should: • Provide sustainable competitive advantage (a - true) • Be responsive to external environment (c - true) • Be consistent with other organizational strategies (d - true) • Provide adequate flexibility to adapt to changes (b is false because it says "inadequate")', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'They involve a sustainable competitive advantage. b. They provide inadequate flexibility for the business and the organization. c. They are responsive to the external environment. d. They are consistent with other strategies in the organization.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: One of the following is not part of the microenvironment of a company', 'answer' => 'The microenvironment consists of actors close to the company that directly affect its ability to serve customers: the company itself, suppliers, marketing intermediaries, customer markets, competitors, and publics. The macroenvironment includes larger societal forces: demographic, economic, natural, technological, political, and cultural environments. Options b, c, and d are all macroenvironment factors. However, if only one answer is expected, technological environment is typically the answer in this type of question, though economic and natural environments are equally valid macroenvironment factors. ________________________________________', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Competitive environment b. Technological environment c. Economic environment d. Natural environment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extracted Text: Which of the following is a characteristic of a successful IMC strategy?', 'answer' => 'A successful IMC strategy creates a complementarity effect where different communication tools and channels work together synergistically to reinforce the message and maximize impact. The other options are characteristics of POOR/FAILED IMC:', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Fragmented messaging b. Limited use of multiple channels c. Inconsistent branding d. Complementarity effect', 'is_correct' => 0],
                    ['label' => 'a', 'text' => 'Fragmented messaging - IMC requires unified, consistent messaging', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Limited use of multiple channels - IMC leverages multiple channels effectively', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Inconsistent branding - IMC requires consistent branding across all touchpoints', 'is_correct' => 0],
                ]
            ],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'topic_id' => 1, 'question_text' => $q['question_text'], 'answer' => $q['answer'], 'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice', 'points' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
            
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $qId,
                'order_number' => $order++,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $o) {
                DB::table('question_options')->insert([
                    'question_id' => $qId, 'option_label' => $o['label'], 'option_text' => $o['text'], 'is_correct' => $o['is_correct'],
                ]);
            }
        }
    }
}
