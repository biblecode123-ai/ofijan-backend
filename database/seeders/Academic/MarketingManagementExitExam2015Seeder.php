<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarketingManagementExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('name', 'like', '%Marketing%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Management%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Business%')->value('id')
            ?? 1;

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id')
            ?? DB::table('exam_categories')->where('name', 'like', '%Exit%')->value('id');

        $courseCode = 'MKT-EXIT-2015';
        $course = DB::table('courses')->where('code', $courseCode)->first();
        if (!$course) {
            $courseId = DB::table('courses')->insertGetId([
                'code' => $courseCode,
                'name' => 'Marketing Management Exit Exam 2015',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $courseId = $course->id;
        }

        if ($deptId) {
            DB::table('course_department')->updateOrInsert(
                ['course_id' => $courseId, 'department_id' => $deptId],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        $examTitle = 'Marketing Management Exit Exam 2015';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
        } else {
            $examId = max(10081, (int) DB::table('exams')->max('id') + 1);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => $examTitle,
            'description' => 'Marketing Management Exit Exam 2015 — complete questions with explanations covering market segmentation, distribution, branding, forecasting, e-business, product life cycle, service quality, international marketing, consumer behavior, and strategic management.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => $courseId,
            'total_time' => 180,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $existingQuestionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        if ($existingQuestionIds->isNotEmpty()) {
            DB::table('question_options')->whereIn('question_id', $existingQuestionIds)->delete();
            DB::table('questions')->whereIn('id', $existingQuestionIds)->delete();
        }

        $make = static function (string $text, string $answer, string $explanation, string $bloom, array $choices): array {
            $options = [];
            $labels = ['A', 'B', 'C', 'D', 'E', 'F'];
            foreach ($choices as $i => $choice) {
                $options[] = [
                    'option_label' => $labels[$i] ?? chr(65 + $i),
                    'option_text' => $choice,
                    'is_correct' => ($labels[$i] ?? chr(65 + $i)) === $answer ? 1 : 0,
                ];
            }

            return [
                'question_text' => $text,
                'answer' => $answer,
                'explanation' => $explanation,
                'bloom_level' => $bloom,
                'options' => $options,
            ];
        };

        $questions = [
            $make(
                'Which segmentation level is appropriate when customer have clustered performance as automobile industry rather than diffused or homogenous preference',
                'B',
                'When customers have clustered preferences (natural market segments), the appropriate strategy is segmentation marketing. In the automobile industry, buyers cluster into distinct groups (e.g., luxury, economy, SUV, sports), so firms target specific segments rather than the whole market (mass marketing) or tiny niches (niche marketing).',
                'understand',
                ['micro marketing', 'segmentation marketing', 'mass marketing', 'niche marketing']
            ),
            $make(
                'While trying to implement their promotion strategy for international markets firms face legal restriction in foreign markets and hence decide to customize their promotion to differ company requirements. Which of the following statement best describe the above situation',
                'D',
                '"Think globally, act locally" means the firm maintains a global strategic vision but adapts its marketing mix (including promotion) to local market conditions, including legal restrictions. This is the essence of the situation described.',
                'understand',
                ['apply globally standardized communication strategy', 'the world is big market', 'acts globally think locally', 'think globally act locally']
            ),
            $make(
                'The dominant method of distributing convenience product is',
                'D',
                'Convenience products (e.g., soft drinks, candy, newspapers) require maximum market coverage because consumers expect to find them easily. Intensive distribution places products in as many outlets as possible.',
                'remember',
                ['selective distribution', 'direct distribution', 'exclusive distribution', 'intensive distribution']
            ),
            $make(
                'Which of the following concept dividing a market into smaller groups of buyers with distinct needs characteristics or behavior who might separate products or marketing mixes',
                'A',
                'Market segmentation is the process of dividing a broad market into smaller subgroups of consumers with distinct needs, characteristics, or behaviors. Differentiation, targeting, and positioning come after segmentation.',
                'remember',
                ['Market segmentation', 'market differentiation', 'market targeting', 'market positioning']
            ),
            $make(
                'Assuming that sales forecasted for 2025 for coffee was 18000cuntals per year and actual sales for the coffee was 15000cuntals and smoothing constant of 0.70, what will be sales forecasted for the year 2024? FD(t + 1) = FDt + [ (ADt-FDt)',
                'A',
                'Using exponential smoothing: FD(t+1) = FDt + α(ADt − FDt) = 18000 + 0.70(15000 − 18000) = 18000 + 0.70(−3000) = 18000 − 2100 = 15900. So the forecast for the next period (2024) is 15900.',
                'apply',
                ['15900', '15890', '15750', '15100']
            ),
            $make(
                'Which of the following statement best explain branding',
                'A',
                'Branding is about creating and shaping perceptions, associations, and feelings about a product or company in the minds of consumers. It goes beyond naming or physical attributes.',
                'understand',
                [
                    'it is the process of bundling favorable perceptions about a brand',
                    'it is the function of naming new products',
                    'it focuses on the physical and tangible attributes of a product',
                    'it is the process of creating products that satisfy customers need',
                ]
            ),
            $make(
                'A local teff flour brand in Addis Ababa wants to measure how well consumers recognize its brand in the market. Using the hierarchy of effects model, which research question should the company ask to measure the awareness stage?',
                'A',
                'Awareness is the first stage in the hierarchy of effects model. The correct research question measures whether consumers know the brand exists (recognition/recall), not purchase intention, preference, or conviction—which are later stages.',
                'apply',
                [
                    'What percent of consumers in Addis Ababa have heard of our teff flour brand?',
                    'What percent of consumers intend to buy our teff flour brand next time they shop?',
                    'What percent of consumers prefer our teff flour brand over other brands?',
                    'What percent of consumers are convinced our teff flour brand is the best?',
                ]
            ),
            $make(
                'Types of E- business that involve a manufacturer and wholesaler, or wholesaler and retailer is',
                'B',
                'B2B (Business-to-Business) e-commerce involves transactions between businesses, such as manufacturer-to-wholesaler or wholesaler-to-retailer. B2C is business-to-consumer, C2C is consumer-to-consumer, and B2G is business-to-government.',
                'remember',
                ['B2C', 'B2B', 'C2C', 'B2G']
            ),
            $make(
                'If in a given market there are four manufacturer who contact four retailer directly, determine the number of contacts needed for all manufacturers to contact all retailer',
                'B',
                'Each of the 4 manufacturers must contact each of the 4 retailers: 4 × 4 = 16 contacts. (If intermediaries were used, the number would be 4 + 4 = 8, illustrating the efficiency of intermediaries.)',
                'apply',
                ['20', '16', '18', '14']
            ),
            $make(
                'Which of the following statement is NOT correct',
                'C',
                'Shopping goods (e.g., clothing, furniture, appliances) are typically distributed through selective distribution using intermediaries (retailers), not direct distribution. Direct distribution is more common for specialty goods or industrial products. Statement C is therefore incorrect.',
                'understand',
                [
                    'a form of indirect distribution is when firms sale via wholesaler',
                    'the less dense the market, the more likely it is that intermediary will be used',
                    'the dominant form of distributing shopping goods is direct',
                    'if the market is large, the use of intermediary is more likely to be needed because of the high transaction costs if serving large numbers of individual customers',
                ]
            ),
            $make(
                'Which of the following livestock and meat marketing functions brings together cattle for slaughter, for fattening, or for breeding herds?',
                'D',
                'Assembly (or concentration) is the marketing function that brings together livestock from scattered farms to central points for slaughter, fattening, or breeding. Processing, grading, and consumption are later stages.',
                'remember',
                ['livestock and meat processing', 'grading of livestock and carcasses', 'livestock and meat consumption', 'assembly of livestock and meat']
            ),
            $make(
                'Which of the following contracts provides the the old holder of the contract the right but NOT the obligation to buy or sell?',
                'B',
                'An option contract gives the holder the right, but not the obligation, to buy (call option) or sell (put option) an underlying asset at a specified price within a specified period. Futures and swaps are obligations.',
                'remember',
                ['swap contract', 'option contract', 'futures contract', 'sport contract']
            ),
            $make(
                'When a customer develops attitude towards a given brand as a result of prior knowledge of the brand. His attitude is said to be primarily influenced by the component of attitude?',
                'A',
                'The cognitive component of attitude refers to beliefs and knowledge about an object. Prior knowledge influences the cognitive component. (Affective = feelings; Behavioral = actions.)',
                'understand',
                ['cognitive', 'collective']
            ),
            $make(
                'According to BCG matrix a strategic business unit having high growth potential and low relative market share is called',
                'D',
                'In the BCG matrix: Star = high growth, high market share; Cash cow = low growth, high market share; Dog = low growth, low market share; Question mark (problem child) = high growth, low market share.',
                'remember',
                ['star', 'cash cow', 'dog', 'question mark']
            ),
            $make(
                'The microenvironment consists of',
                'C',
                'The microenvironment includes actors close to the company: the company itself, suppliers, marketing intermediaries, customers, competitors, and publics. Political, cultural, and technological environments are part of the macroenvironment.',
                'remember',
                ['the political environment', 'the cultural environment', 'the competitive environment', 'the technological environment']
            ),
            $make(
                'Which of the following tools offer marketers with the possibility of delivering personalized messages to customers',
                'B',
                'E-mail allows for personalized, targeted messages (e.g., using the customer\'s name, purchase history, preferences). Flyers, newspapers, and magazines are mass media and not personalized.',
                'remember',
                ['flyers', 'E-mail', 'news paper', 'magazine']
            ),
            $make(
                'Question is really two different questions posed in one question',
                'A',
                'A double-barreled question asks about two different issues in one question, making it difficult for the respondent to answer accurately. For example: "How satisfied are you with the price and quality of our product?"',
                'remember',
                ['a double barreled', 'a leading', 'a positively framed', 'an ambiguous']
            ),
            $make(
                'Strategic management is interdisciplinary; it might require changing organizational culture hence is involved',
                'C',
                'Changing organizational culture falls under organizational behavior, which studies how people and groups behave within organizations. Strategic management draws on OB when implementing culture change.',
                'understand',
                ['economics', 'information technology', 'organizational behavior', 'finance']
            ),
            $make(
                'Customers who are more likely to engage in negative word of mouth to friends and relatives and switch providers than are others with an average propensity to complain to the provider',
                'C',
                'In consumer complaint behavior typology: Activists complain to the provider and engage in negative word-of-mouth and switching. Voices complain to the provider but less likely to engage in negative WOM. Irates engage in negative WOM but less likely to complain to the provider. Passives do neither.',
                'remember',
                ['irates', 'passives', 'activists', 'voices']
            ),
            $make(
                'Which of the following is NOT a typical characteristic of Ethiopian agricultural products such as coffee, teff, and sesame?',
                'A',
                'Ethiopian agricultural products typically have inelastic supply in the short run—farmers cannot quickly increase or decrease output in response to price changes due to fixed land, seasonal cycles, and limited technology. Seasonality, perishability, and rainfall dependence are all typical characteristics. "Elasticity of supply" is NOT typical; inelasticity is.',
                'understand',
                ['Elasticity of supply', 'Seasonality', 'Perishability', 'Dependence on rainfall']
            ),
            $make(
                'Since strategic marketing management requires firms to assess their environment and take proactive decision to exploit opportunities, hence strategic marketing management involves;',
                'A',
                'Taking proactive decisions to exploit opportunities is the essence of entrepreneurship. Strategic marketing management involves an entrepreneurial mindset—identifying and pursuing opportunities in the environment.',
                'understand',
                ['entrepreneurship', 'multidiscipline', '.online analysis', 'global realities']
            ),
            $make(
                'Which of the following types of advertising includes message directed at retailer, wholesaler, and distributer as well as industrial purchasers !',
                'A',
                'B2B (business-to-business) advertising targets organizational buyers such as retailers, wholesalers, distributors, and industrial purchasers. Retail advertising targets consumers; institutional advertising promotes the organization\'s image.',
                'remember',
                ['b2b advertising', 'institutional advertising', 'brand advertising', 'retail advertising']
            ),
            $make(
                'If you are required to prepare documentation for the export of animal and food product you would process sanitary and health inspection of the export item and get',
                'B',
                'A quarantine certificate (or sanitary/phytosanitary certificate) is issued after inspection to certify that animal and food products meet health and sanitary standards for export. Consular invoice, import license, and insurance certificate serve different purposes.',
                'remember',
                ['A, consular invoice', 'B, quarantine certificate', 'C, import license', 'D, insurance certificate']
            ),
            $make(
                'Since employee satisfaction and customer satisfaction are inextricably linked, service providers must be enabled with the required level of skills, abilities, tools and motivations. This is reflection of ;',
                'B',
                'Internal marketing means treating employees as internal customers, ensuring they are trained, motivated, and equipped to serve external customers well. It recognizes the link between employee satisfaction and customer satisfaction.',
                'understand',
                ['interactive marketing', 'internal marketing', 'relation marketing', 'extranet marketing']
            ),
            $make(
                'Which of the following is NOT correct about the introduction stage of product life cycle.',
                'A',
                'During introduction, product availability at the final point of purchase is critical—customers must be able to find the product. Statement A is incorrect because availability is actually very important at this stage. B, C, and D are correct statements about the introduction stage.',
                'understand',
                [
                    'During the introductory stage, the need for product availability is less at final point of purchase',
                    'During the introductory stage, it is imperative for the channel manager to assure that the channel members can provide adequate market coverage for product',
                    'During the introductory stage, strong promotional efforts are needed to launch the product',
                    'During the introductory stage, company should build primary demand',
                ]
            ),
            $make(
                'Assume you are just hired as a marketing manager for a given firm and the CEO requested you to identify the strategic group of the firm. What criteria do you use to the same?',
                'B',
                'Strategic groups are sets of firms in an industry that follow similar strategies along key dimensions such as product line, target market, price, quality, and assets. Option B captures these dimensions more comprehensively.',
                'understand',
                [
                    'Firms operating in the same geographic market and having similar distribution strategies',
                    'Firms producing similar products, selling to the same market, at similar range of price and have similar assets',
                ]
            ),
            $make(
                'Safe and reliable transportation provided by rail travel service, career enhancement opportunities provided by learning institution and rest and recuperation provided by hotel are example of',
                'B',
                'The core product is the main benefit the customer seeks. For rail travel, it\'s safe and reliable transportation; for education, career enhancement; for hotels, rest and recuperation. These are the fundamental benefits, not augmentations or support services.',
                'understand',
                ['Service as an organization', 'Service as core product', 'Service as product augmentation', 'Service as product support']
            ),
            $make(
                'Brand might reflect different personality. A brand characterized by down to earth, honest and wholesome attributes is the best matched with which of the following personality',
                'A',
                'In Aaker\'s brand personality framework: Sincerity = down-to-earth, honest, wholesome, cheerful; Sophistication = upper-class, charming; Competence = reliable, intelligent, successful; Ruggedness = outdoorsy, tough.',
                'remember',
                ['Sincerity', 'Sophistication', 'Competence', 'Ruggedness']
            ),
            $make(
                'A movie theater offering 4sessions during the month of june for 200birr is an example of',
                'D',
                'A multiple-use price discount (or multi-pack/season ticket) allows customers to use a service multiple times for a single price. The theater offers 4 sessions for 200 birr—a discount for multiple uses. Price bundling involves different products together; yield management involves adjusting prices based on demand.',
                'understand',
                ['Price bundling', 'Yield management', 'Differential pricing', 'Multiple use price discount']
            ),
            $make(
                'Which of the following terms describes the relationship and the extend to which customers feel attached to the brand',
                'D',
                'Brand resonance describes the nature of the relationship customers have with the brand and the extent to which they feel "in sync" with it. It is the highest level of the brand equity pyramid (Keller). Brand image is perceptions; brand personality is human traits; brand mantra is a short phrase capturing the brand\'s essence.',
                'remember',
                ['Brand mantra', 'Brand image', 'Brand personality', 'Brand resonance']
            ),
            $make(
                'Which of following statement is correct',
                'D',
                'During maturity, sales reach their peak and then level off or begin to decline. During growth, sales are rising rapidly. A, B, and C are incorrect descriptions of the growth stage.',
                'understand',
                [
                    'At the growth stage of product life cycle sales is declining',
                    'At the growth stage of product life cycle sales has leveled off',
                    'At the growth stage of product life cycle sales is stagnant',
                    'At the maturity stage of product life cycle sales reach peak',
                ]
            ),
            $make(
                'In Ethiopian culture, communications are indirect and the context of the message is more important than the words in conveying meaning. Such kind of cultures is considered as in international marketing environment',
                'D',
                'In high-context cultures (e.g., Ethiopia, Japan, Arab countries), meaning is derived largely from context, non-verbal cues, and relationships rather than explicit words. Low-context cultures (e.g., USA, Germany) rely on explicit verbal communication.',
                'understand',
                ['National context culture', 'International context culture', 'Low context culture', 'High context culture']
            ),
            $make(
                'Cheverolet, an American car brand while trying to enter into middle east market, assessed the need to customize its cars\' engines to sustain the hot weather in the region. Chevrolet is trying to complying with:',
                'C',
                'Customizing engines to sustain hot weather is a response to climatic (environmental) conditions. Legal requirements would involve laws; technological would involve technical standards; economic would involve income levels.',
                'understand',
                ['Legal requirement', 'Technological requirement', 'Climatic requirement', 'Economic requirement']
            ),
            $make(
                'Which of the following is not true',
                'C',
                'Marketing deals primarily with customers, not suppliers. While suppliers are part of the microenvironment, marketing\'s main focus is on creating value for customers. Purchasing/procurement deals more directly with suppliers.',
                'understand',
                [
                    'One goal of marketing is to keep and grow current customers and by delivering value and satisfaction',
                    'Marketing is basically engage in serving customers',
                    'Marketing, more than any other business function deals with suppliers',
                    'One goal of marketing is to attract new customers by promising superior value',
                ]
            ),
            $make(
                'Which of the following is NOT a qualitative technique of making forecast',
                'A',
                'Time series analysis is a quantitative forecasting technique. Delphi method, executive opinion panels, and test marketing are qualitative (judgmental) techniques.',
                'remember',
                ['Time series analysis', 'Delphi method', 'Panels executive opinion', 'Product testing and test marketing']
            ),
            $make(
                'Identify the correct statement :',
                'A',
                'Market offerings include both tangible products and intangible services, as well as combinations. They can also include persons, places, organizations, information, and ideas. Options b, c, and d are all incorrect.',
                'understand',
                [
                    'Market offerings may include with intangible attributes',
                    'Market offerings are limited to physical products',
                    'Market offerings excludes entities ,such as persons, places, organizations, information and idea',
                    'Market offerings don\'t include service',
                ]
            ),
            $make(
                'Which sales promotion techniques does MOENCO apply if it offers consumers free laptops in return for purchasing a 4 wheel automobile',
                'C',
                'A premium is a merchandise item offered free or at a low cost as an incentive to purchase a product. Offering a free laptop with a car purchase is a premium. Coupons are price discounts; samples are free trials; rebates are cash refunds.',
                'remember',
                ['Coupons', 'Samples', 'Primmum', 'Rebates']
            ),
            $make(
                'Is accumulation of prior learning experience',
                'B',
                'Memory is the accumulation of prior learning experiences stored in the brain. Understanding is comprehension; extinction is the weakening of a learned response.',
                'remember',
                ['Understanding', 'Memory', 'Extinction']
            ),
            $make(
                'What is the main advantages associated with geographic based sales organization structure:',
                'B',
                'A geographic sales organization assigns salespeople to specific territories. Its main advantage is relatively low cost because travel is minimized and salespeople can cover their territory efficiently. Specialization of selling skill is an advantage of product-based structures; good knowledge of application is also product-based.',
                'remember',
                ['Specialization of selling skill', 'Relatively low cost', 'Greater attention given to new product', 'Good knowledge of application']
            ),
            $make(
                'Extranet are:',
                'C',
                'An extranet is a controlled private network that allows access to authorized external partners such as suppliers, customers, or collaborating companies. An intranet is limited to authorized employees only.',
                'remember',
                [
                    'Limited to information to pertinent to the company, often proprietary and sensitive information',
                    'Any individual with dial up access or LAN',
                    'Authorized group from collaborating companies',
                    'Authorized employees only',
                ]
            ),
            $make(
                'Is set of interdependent organization involved in the process of making a product or service available for use or consumption by the consumer or business users:',
                'A',
                'A marketing channel (distribution channel) is a set of interdependent organizations involved in making a product or service available for consumption. Piggybacking is using another firm\'s distribution; a jobber is a type of intermediary.',
                'remember',
                ['Marketing channel', 'Piggy back', 'Market participant', 'Jobber']
            ),
            $make(
                'Which of the following is a level of market segmentation known as the "shotgun" approach firms are scattering their marketing effort to unidentified or unclassified',
                'C',
                'Mass marketing (undifferentiated marketing) is the "shotgun" approach—firms scatter their marketing efforts to the entire market without segmentation. Concentrated, segment, and niche marketing are "rifle" approaches targeting specific groups.',
                'remember',
                ['Concentrated marketing', 'Segment marketing', 'Mass marketing', 'Niche marketing']
            ),
            $make(
                'Which of the following new product organization approach requires to move the new product from the idea generation stage to the product introduction stage complete with service, technical assistance, and performance feedback',
                'D',
                'A new product venture team is a cross-functional group that takes a new product from idea generation through to commercialization, providing all necessary support (service, technical assistance, feedback). It is more autonomous and comprehensive than a committee or department.',
                'remember',
                ['New product committee', 'Product manager', 'New product department', 'New product venture team']
            ),
            $make(
                'A dairy processing company in Ethiopia supplies milk and cheese to major supermarkets in Addis Ababa. These supermarkets account for 70% of the company\'s total revenue. If the company loses these supermarket contracts, its sales volume, profitability, and corporate image would be severely damaged. What are these supermarkets called?',
                'A',
                'Key accounts (or major accounts) are customers whose loss would significantly impair the seller\'s sales volume, profitability, or corporate image. In this Ethiopian dairy example, the major supermarkets are key accounts because they generate the majority of revenue and their loss would be devastating.',
                'understand',
                ['Key accounts', 'Marginal accounts', 'Prospects', 'Leads']
            ),
            $make(
                'Which of the following is the first step in the personal selling process',
                'C',
                'The personal selling process steps are: 1) Prospecting, 2) Preapproach, 3) Approach, 4) Presentation, 5) Handling objections, 6) Closing, 7) Follow-up. Prospecting (identifying potential customers) is the first step.',
                'remember',
                ['Presentation', 'Pre approach', 'Prospecting', 'Approaching']
            ),
            $make(
                'According to the gaps model ,of the service quality , different actually delivered by front line service personal on a day to day and specified by manager',
                'D',
                'In the SERVQUAL gaps model: Gap 1 = Customer expectations vs. management perceptions; Gap 2 = Management perceptions vs. service quality specifications; Gap 3 = Service quality specifications vs. service delivery (what is actually delivered by frontline staff vs. what management specified); Gap 4 = Service delivery vs. external communications.',
                'remember',
                ['gap 1', 'gap 4', 'gap 2', 'gap 3']
            ),
            $make(
                'Service is based on the assumption that all events have antecedents that are subject To identification and logical understanding,',
                'C',
                'Determinism is the philosophical assumption that all events have causes (antecedents) that can be identified and understood logically. This is a foundational assumption in scientific research, including service research.',
                'understand',
                ['cumulative', 'verifiable', 'deterministic', 'Empirical']
            ),
            $make(
                'If firm a NaCci directly engaged in manufactures marketing products and but sell products to foreign market the firm is used to be stages.',
                'A',
                'This question appears to be about the stages of international marketing involvement. A firm directly engaged in manufacturing and selling to foreign markets is in the "regular marketing" (or international marketing) stage. Infrequent marketing is occasional exporting; no direct marketing is indirect exporting.',
                'understand',
                ['regular marketing', 'infrequent marketing\'s', 'no direct marketing']
            ),
            $make(
                'How does timing and complexity influences consumer behaviors',
                'C',
                'Complex buying behavior occurs when consumers are highly involved and perceive significant differences among brands, requiring extensive information search and evaluation. Option C captures this. The other options are either incorrect or poorly worded.',
                'understand',
                [
                    'the shorter the timing the more complex behavior',
                    'if the decision is simple the customers are significantly time to consume product.',
                    'when customers buy complex product a lot of process',
                    'when customers have short time for purchase the are involved more process',
                ]
            ),
            $make(
                ', brand line philips and sony these products line are good example of',
                'A',
                'A family brand (or umbrella brand) is a brand name used across multiple product lines (e.g., Philips, Sony). Parent brand is similar but often refers to the corporate brand; product brand is for a specific product; sub-brand is a secondary brand under a parent.',
                'remember',
                ['family brand', 'parent brand', 'product brand', 'sub brand']
            ),
            $make(
                'Which of the following marketing mix directly relating to channel management',
                'B',
                '"Place" in the marketing mix (the 4 Ps) directly relates to distribution and channel management—getting the product to the right place at the right time.',
                'remember',
                ['promotion', 'place', 'product', 'price']
            ),
            $make(
                'Which cannot be considered brand elemental',
                'B',
                'Brand elements are devices used to identify and differentiate a brand: name, logo, symbol, design, packaging, etc. Price is not a brand element; it is a marketing mix variable.',
                'remember',
                ['design', 'price', 'logo', 'name']
            ),
            $make(
                'A brewery company in Ethiopia wants to enter a regional market in the Middle East where the production and sale of alcoholic beverages are prohibited by law. To enter this market, the company decides to introduce a non-alcoholic malt drink instead. This strategy is an example of:',
                'B',
                'The Ethiopian brewery is adapting its product (non-alcoholic malt drink) to comply with local laws prohibiting alcohol. This is primarily product adaptation driven by legal compliance. Both B and C are defensible; B is the broader marketing term, while C is the specific driver.',
                'understand',
                ['Technological management', 'Product adaptation', 'Legal compliance', 'Market diversification']
            ),
            $make(
                'Which of the following industrial products requires significant financially expenditure\'s So that marketer may have to credit to the buyer, assist buyer securing funds or loans Or the buyer licensing agreements .',
                'D',
                'Capital equipment (e.g., machinery, buildings, large installations) involves significant financial expenditure. Marketers often provide credit, assist with financing, or arrange leasing. Accessory equipment is less expensive; MRO items and process materials are routine purchases.',
                'remember',
                ['Accessory equipment', 'maintenance ,repair', 'process material', 'capital equipment and investment.']
            ),
            $make(
                'Which of the following is true about structured interviews',
                'C',
                'Structured interviews use standardized questions and procedures, making them more reliable (consistent) than unstructured interviews. They limit interviewer flexibility (B is wrong) and do not vary questions (D is wrong).',
                'understand',
                ['less reliable than unstructured', 'it gives interviewers more it deciding on the order and format questions during interview', 'it is more reliability than unstructured', 'it varies question form and type for each applicant']
            ),
            $make(
                'Which of the following is operational definition of construct :"demographics "',
                'C',
                'Demographics are statistical characteristics of a population: age, gender, income, education, occupation, etc. Option C is the operational definition of demographics.',
                'remember',
                ['the number who knows a product', 'the percent who bought product', 'how old ,what gender and so on the respondent', 'how number of respondent heard the product']
            ),
            $make(
                'Imagine that you target to customer based on intent to buy and not likelihoods of buy',
                'C',
                'Direct marketing allows targeting based on expressed intent to buy (e.g., responding to a catalog, visiting a website, requesting information). Store signage and SEO are less directly tied to purchase intent. (Note: The question is vaguely worded.)',
                'apply',
                ['store signage', 'search engine optimization', 'direct marketing']
            ),
            $make(
                'The service quality dimensions the ability to perform the promised service dependably and accurately',
                'A',
                'In SERVQUAL, reliability is the ability to perform the promised service dependably and accurately. Responsiveness = willingness to help; assurance = knowledge and courtesy; empathy = caring individualized attention.',
                'remember',
                ['reliability', 'responsiveness', 'assurance', 'empathy']
            ),
            $make(
                'Is system of economic action and business enterprise characterized by the absence of profit and the primary function of distribution of goods and services',
                'B',
                'A cooperative is a business organization owned and operated by its members, characterized by the absence of profit motive (or profit distribution based on patronage) and primarily focused on providing goods and services to members. Share companies, sole proprietorships, and PLCs are profit-oriented.',
                'remember',
                ['share company', 'cooperative', 'sole proprietorship', 'private limited company']
            ),
            $make(
                'Rolex whilst Hand and BMW to new automobile.',
                'A',
                'Specialty goods are products with unique characteristics or brand identification for which a significant group of buyers is willing to make a special purchase effort. Rolex watches and BMW automobiles are classic examples of specialty goods.',
                'remember',
                ['specialty goods', 'convenient goods', 'unsought goods', 'shopping goods']
            ),
            $make(
                'A type of sampling approach with the researcher ask respondent to promote the name of additional respondents',
                'B',
                'Snowball sampling is a non-probability technique where existing respondents refer additional respondents. It is useful for reaching hidden or difficult-to-find populations.',
                'remember',
                ['convenient sampling', 'snow ball', 'quota', 'simple random sample']
            ),
            $make(
                'In which of the following price discovery systems does the systems shift the locus of price discovery from gate in a public ,market price where all buyers and seller\'s and supply and demand represented ?',
                'D',
                'Organized central market pricing (e.g., commodity exchanges) shifts price discovery to a public marketplace where all buyers and sellers are represented and supply and demand forces determine prices. Administered pricing is set by firms; formula pricing uses a formula.',
                'understand',
                ['individual, decentralized regulation', 'formula pricing systems', 'administered pricing', 'organized ,central market pricing']
            ),
            $make(
                'Which of the following advantage of focus group researchers',
                'B',
                'Focus groups are good for exploring attitudes and getting rich qualitative data, and they work well with respondents because they allow interaction. However, they are not objective (A is wrong), they don\'t represent all populations (C is wrong), and cost per participant is not necessarily low (D is wrong). Option B is the best available answer.',
                'understand',
                ['integration of data from focus group is objective', 'the work well with respondent', 'focus group respondent represent all population', 'the cost per participant is low in focus group\'s']
            ),
            $make(
                ',this exists whenever one participant in a market more resources than other is',
                'D',
                'Asymmetry (information asymmetry) exists when one party in a market has more or better information/resources than another. First-mover advantage is a different concept.',
                'understand',
                ['imperfect market', 'complementary market', 'first -mover advantage', 'Asymmetry']
            ),
            $make(
                'The abilities to perform special task that involve certain method of practice',
                'A',
                'Technical skills are the abilities to perform specialized tasks using specific methods, processes, or techniques. Conceptual skills involve abstract thinking; interpersonal and communication skills involve working with people.',
                'remember',
                ['Technical skills', 'conceptual skill', 'interpersonal skill', 'communication skill']
            ),
            $make(
                'Which of the following is a key characteristic of consumer behavior in the Ethiopian market?',
                'C',
                'Consumer behavior in Ethiopia is dynamic and varies across regions, income levels, ethnic groups, and generations. It is influenced by culture, family, friends, income, and technology. It is not static, not the same for everyone, and not independent of external influences.',
                'understand',
                [
                    'Static behavior that never changes',
                    'Same behavior for everyone across all regions',
                    'Dynamic and ever-changing due to culture, income, and technology',
                    'Independent of external influences such as family and friends',
                ]
            ),
            $make(
                ', a type of studies witch measures population only one point in time are called',
                'A',
                'Cross-sectional studies measure a population at a single point in time. Longitudinal studies measure over time; panel studies follow the same respondents over time; omnibus studies cover multiple topics in one survey.',
                'remember',
                ['cross _sectional studies', 'longitudinal studies', 'panel studies', 'omnibus studies']
            ),
            $make(
                'An international entry mode which suitable for minerals exploration under contract construct facility ,provide technology ,train staff and hand of understanding of clients is',
                'B',
                'A turnkey project is a contract under which a firm agrees to fully design, construct, equip, and train personnel for a facility, then hand it over ("turn the key") to the client. It is common in minerals exploration, construction, and technology transfer.',
                'remember',
                ['joint venture', 'turnkey', 'management contract', 'franchising']
            ),
            $make(
                'A type of sales manager style that support s their sales team members through every step, from prospecting to closing deals.',
                'C',
                'A coaching sales manager style involves working closely with salespeople, providing guidance and support through every step of the selling process. Directive = telling; supportive = encouraging; participative = involving in decisions.',
                'remember',
                ['directive', 'supportive', 'coaching', 'participative']
            ),
            $make(
                'Which of the following is paid non-personnel communication by identified sponsor.',
                'A',
                'Advertising is defined as any paid form of non-personal presentation and promotion of ideas, goods, or services by an identified sponsor. Publicity is unpaid; sales promotion and direct marketing may be paid but advertising is the classic definition.',
                'remember',
                ['advertising', 'publicity', 'sales promotion', 'direct marketing']
            ),
            $make(
                'A company in Ethiopia offers a range of products—such as cooking oil, soap, and detergent—to different consumer segments (low-income, middle-income, and high-income households) with different formulations and prices. This is an example of:',
                'B',
                'The company targets multiple segments with different product offerings and prices—this is differentiated marketing. Undifferentiated = mass marketing (one product for all); concentrated = one segment only; micromarketing = local or individual customization.',
                'understand',
                ['Undifferentiated marketing', 'Differentiated marketing', 'Concentrated marketing', 'Micromarketing']
            ),
            $make(
                'If the costumer of age of 65 negative attitude towards an amusement park by youngsters, which of the following attitudes demonstration the best',
                'A',
                'The ego-defensive function of attitudes protects a person\'s self-image or ego. A 65-year-old who feels amusement parks are "for youngsters" may hold a negative attitude to protect their self-concept as a mature adult. Knowledge function organizes information; discrimination function is not a standard attitude function.',
                'understand',
                ['ego defensive function', 'age defensive function', 'knowledge function', 'discrimination function']
            ),
            $make(
                'The numbers of level in channel cannot be',
                'B',
                'The most direct channel is zero-level (manufacturer → user), not 2-level. The question asks which "cannot be" — a 2-level channel described as "most direct" is incorrect. Zero-level is the most direct. (Note: The options are somewhat confusingly worded.)',
                'understand',
                ['1 level_which is the most direct (manufactures _user)', '2 level_which is the most direct (manufactures _user)', '3 level_which involves one intermediate', '4 level_which involves two intermediary']
            ),
            $make(
                'According to the value prospective of a brand value refers to the psychological aspect of the customer, what they want to reveal to others to others through a brand.',
                'A',
                'The expressive value of a brand relates to what customers want to reveal about themselves to others through the brand (self-expression, social identity). Functional value is utilitarian; central value is core; behavioral value relates to actions.',
                'remember',
                ['Expressive', 'Behavioural', 'Central', 'Functional']
            ),
            $make(
                'Of transportation is the time required to complete a specific movement',
                'A',
                'Speed (or transit time) in transportation refers to the time required to complete a specific movement. Consistency refers to reliability of transit time; collaboration refers to working together.',
                'remember',
                ['Speed', 'Consistency', 'collaboration']
            ),
            $make(
                'Which of the following business product lines are different options of accessories and options to complement the catalog product offered',
                'B',
                'Proprietary and catalog products are standard items that can be complemented with different accessories and options. Custom-designed and custom-built products are made to order; industrial services are intangible.',
                'remember',
                ['Custom-designed products', 'Proprietary and catalog products', 'custom-built products', 'Industrial services']
            ),
            $make(
                'Which of the following is NOT a necessary reason driving firms to go for international marketing?',
                'A',
                'Trade restrictions (tariffs, quotas) are barriers to international marketing, not reasons driving firms to go international. Firms go international for market diversification, growth of overseas markets, and to moderate inflation/price differences.',
                'understand',
                ['trade restriction', 'market diversification', 'inflation and price moderation', 'growth of overseas market']
            ),
            $make(
                'Which of the following refers to the act of designing the company\'s offerings and image so that they may occupy a meaningful and competitive place on the target customer\'s minds',
                'B',
                'Positioning is the act of designing the company\'s offering and image to occupy a distinctive place in the target market\'s mind. Segmentation divides the market; differentiation creates unique differences; branding creates identity.',
                'remember',
                ['branding', 'positioning', 'segmentation', 'differentiation']
            ),
            $make(
                'Which of the following types of promotional mix is an interactive process where responses from buyers are recorded in a database for building profiles of potential customers and providing marketing information for more efficient targeting',
                'A',
                'Direct marketing involves direct communication with customers, recording responses in databases, building customer profiles, and using that information for targeted marketing. Advertising is mass communication; sales promotion is short-term incentives; PR manages reputation.',
                'remember',
                ['direct marketing', 'advertising', 'sales promotion', 'public relations']
            ),
            $make(
                'Consumers feel shy to make same purchase in some public sense marketers facilitate their purchase information to ne private or confidential ,which of the following characteristics best explains consumer motivation feel in their practice ?',
                'B',
                'Consumers often have hidden or private motives for purchases they may feel shy about. Marketers facilitate private/confidential purchasing to address these hidden motives. Thirst for variety, desire for order, and valence are different concepts.',
                'understand',
                ['consumers have thirst variety', 'consumers have hidden motives', 'consumers desire order in the world', 'consumers motivation are valence']
            ),
            $make(
                'Which of the following cannot be instance for diversification strategy',
                'C',
                'Diversification involves entering entirely new products and markets. A bakery starting a pastry business is related diversification (or product development) within the same industry—not true diversification. Furniture→real estate, paint→hospital, and food processing→computer maintenance are all unrelated diversification.',
                'understand',
                ['furniture company enter into real state business', 'painting factory acquire into hospital', 'bakery start pastry business', 'food processing enter into computer maintenance business']
            ),
            $make(
                'Identify the wrong statement about regarding characteristic of strategic management',
                'D',
                'Strategic management does NOT assume the future is a duplication of the past. It is proactive, long-term oriented, and externally focused. Assuming the future as duplication would be a static, non-strategic approach.',
                'understand',
                ['it is proactive', 'it is long term oriented', 'it is external market oriented', 'it assumes the future as duplication']
            ),
            $make(
                'Building personal relationship with costumer in such that the healthy club and Restaurant manager knows her customers personally or the private school principal knows the student parent and bank manger knows the business costumers and financing history ,and requirements helps to provide',
                'A',
                'Social benefits in relationship marketing refer to personal relationships, familiarity, and social bonds between the firm and customers. Knowing customers personally creates social benefits. Financial benefits = discounts; special treatment = priority service; confidence benefits = trust and reduced anxiety.',
                'understand',
                ['social benefits', 'financial benefits', 'special treatment', 'confidence benefit']
            ),
            $make(
                'In designing a marketing program for a new Ethiopian coffee brand, the company considers several investment multipliers. Which of the following does NOT belong to marketing program investment?',
                'D',
                'Marketing program investment multipliers typically include relevance, distinctiveness, and consistency. Complexity is not a multiplier—it generally hinders effective marketing program investment by making the program harder to understand and execute.',
                'understand',
                ['Relevance', 'Distinctiveness', 'Consistency', 'Complexity']
            ),
            $make(
                'Poultry brand named- kukullu, using the image of fancy chicken is applying the secondary brand association through:',
                'A',
                'Secondary brand associations link the brand to other entities. Using a character (fancy chicken) is linking the brand to a character symbol. Country of origin = linked to a country; event = sponsored event; licensing = using another brand\'s name.',
                'remember',
                ['character', 'country of origin', 'event', 'licensing']
            ),
            $make(
                'When a tv commercial interrupt a person while he is watching a football game, the commercial is said to be causing',
                'A',
                'Involuntary attention is attention that is captured without the person\'s intention or effort—such as a TV commercial interrupting a football game. Planned attention is deliberate; spontaneous attention is similar to involuntary but often used for novel stimuli.',
                'understand',
                ['involuntary attention', 'planned attention', 'spontaneous attention', 'no attention']
            ),
            $make(
                'Which of the following is correct?',
                'D',
                'A bullish view means the speculator expects prices to rise, so they take a long position (buy). A bearish view means expecting prices to fall, so they take a short position (sell). Options A, B, and C are incorrect.',
                'understand',
                [
                    'a speculator with a bearish view will buy commodities in the market',
                    'a speculator with a bullish market view will take a short position in the market',
                    'a speculator with a bearish view will take a long position in the market',
                    'a speculator with a bullish market view will take a long position in the market',
                ]
            ),
            $make(
                'A car assembly company in Ethiopia advertises the benefit the newly assembled automobiles in terms of it fuel consumption, availability of spare parts after sales service, and fair price value proposition. What type of advertising appeal used by the company',
                'B',
                'Rational appeals focus on functional benefits and utilitarian reasons to buy—such as fuel consumption, spare parts availability, after-sales service, and fair price. Fear and emotional appeals target feelings rather than logic.',
                'understand',
                ['fear appeal', 'rational appeal', 'emotional appeal']
            ),
            $make(
                'Give the following liner equation y = a + bx , where x is the result of an aptitude test and y is the job performance then aptitude test has',
                'A',
                'In the linear equation y = a + bx, if b is positive, then as x (aptitude test score) increases, y (job performance) increases—a positive effect. The question implies a positive relationship (b > 0).',
                'apply',
                ['a positive effect on job performance', 'a neutral effect on job performance', 'a negative effect on job performance', 'an unknown effect on job performance']
            ),
            $make(
                'Is a coordination of all marketing communication tools ,avenue and source within the company into seamless program that maximize the impact on consumer and end-user at a minimal cost',
                'C',
                'Integrated Marketing Communication (IMC) is the coordination of all marketing communication tools, channels, and sources into a seamless program to maximize impact at minimal cost. Promotion management is broader; advertising management focuses on ads; sales management focuses on sales force.',
                'remember',
                ['promotion management', 'advertising management', 'integrate marketing communication', 'sales management']
            ),
            $make(
                'Which one of the following is among the primary objective of conducting marketing analysis',
                'C',
                'The primary objective of marketing analysis is to understand market dynamics—trends, changes, and forces shaping the market. Identifying competitors is part of it, but understanding dynamic trends is the broader primary objective. Proposing strategies comes after analysis.',
                'understand',
                ['To learn the stakeholder in the market', 'To identify the competitor in the market', 'To understand the dynamic trend in the market', 'To propose market penetration strategy']
            ),
            $make(
                'In modern personal selling, organization emphasis is on',
                'C',
                'Modern personal selling emphasizes customer needs and relationship building rather than just making a sale. The focus is on solving customer problems and creating long-term satisfaction.',
                'understand',
                ['sale', 'cost', 'customer', 'profit']
            ),
            $make(
                'Which advertising objective is to be achieve when an electronic advertisement produce and broadcast for the purpose of making consumer know about the existence of the brand in the market',
                'A',
                'Awareness is the advertising objective of making consumers know about the existence of a brand. Action = purchase; conviction = preference; comprehension = understanding.',
                'remember',
                ['awareness', 'action', 'conviction', 'comprehension']
            ),
            $make(
                'A coffee exporter in Ethiopia is discussing the price, delivery date, and quality standards for a shipment of Yirgacheffe coffee with a buyer in Germany. Both parties go back and forth until they reach a mutually acceptable agreement. This process is called:',
                'A',
                'Negotiation is the process of reaching an agreement between buyer and seller on terms of exchange—such as price, delivery, quality, and warranty. In this Ethiopian coffee export example, the exporter and German buyer are negotiating the terms of the sale.',
                'understand',
                ['Negotiation', 'Advertising', 'Market segmentation', 'Price fixing']
            ),
            $make(
                'A researcher is studying how Ethiopian consumers in Addis Ababa choose which brand of cooking oil to buy—what influences their decision, how they use the product, and how they dispose of the packaging. This field of study is called:',
                'A',
                'Consumer behavior is the study of how individuals and groups select, buy, use, and dispose of goods and services to satisfy their needs and wants. The researcher is studying Ethiopian consumers\' buying, usage, and disposal behavior for cooking oil.',
                'remember',
                ['Consumer behavior', 'Production management', 'Government trade regulation', 'Employee satisfaction']
            ),
            $make(
                'A coffee export company in Ethiopia wants to track its coffee beans from the farm in Jimma all the way to the port of Djibouti and finally to the buyer in Europe. The company wants to know where the beans are at every stage of the supply chain. This ability is called:',
                'A',
                'Line visibility (or supply chain visibility) refers to the ability to track products through the supply chain from origin to final destination. The Ethiopian coffee exporter wants to track its beans from farm to port to buyer—this is line visibility.',
                'understand',
                ['Line visibility', 'Product line depth', 'Channel length', 'Market coverage']
            ),
            $make(
                'An Ethiopian leather goods manufacturer sells its shoes and bags directly to customers in Addis Ababa and abroad through its website, social media pages, and online marketplaces. This method of distribution is called:',
                'A',
                'E-distribution (electronic distribution) refers to the use of electronic channels such as websites, social media, and online marketplaces to distribute products. The Ethiopian leather goods manufacturer is using e-distribution to reach customers locally and internationally.',
                'remember',
                ['E-distribution', 'Physical retail distribution', 'Wholesale distribution', 'Direct mail catalog distribution']
            ),
            $make(
                'A company in Ethiopia produces and sells agricultural machinery, irrigation equipment, and seeds to large commercial farms, cooperatives, and government agricultural agencies. This type of marketing is called:',
                'A',
                'Business marketing (B2B marketing) refers to the marketing of goods and services to organizations—such as commercial farms, cooperatives, and government agencies—for use in production, resale, or operations. The Ethiopian company is selling to organizational buyers, not final consumers.',
                'understand',
                ['Business marketing', 'Consumer marketing', 'Retail marketing', 'Non-profit marketing']
            ),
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

        $this->command->info('Marketing Management Exit Exam 2015 seeded successfully with ' . count($questions) . ' questions.');
    }
}
