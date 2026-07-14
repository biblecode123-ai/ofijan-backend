<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HolisticMarketingQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'HOLISTIC INSTITUTIONAL ASSESSMENT MARKETING AND SALES MANAGEMENT Level II- IV';
        $examId = DB::table('exams')->where('exam_title', $examTitle)->value('id');
        if (! $examId) {
            $this->command->error("Exam '$examTitle' not found. Run HolisticMarketingExamSeeder first.");
            return;
        }

        $createdBy = 1;
        $now = now();

        $topicId = DB::table('topics')->where('topic_name', 'Marketing and Sales Management')->value('id');
        if (! $topicId) {
            $topicId = DB::table('topics')->insertGetId([
                'topic_name' => 'Marketing and Sales Management',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $questions = [
            // ========== MCQ SECTION (Questions 1-54) ==========
            [
                'text' => 'Which of the following information forms available to the marketing manager can usually be accessed more quickly and cheaply than other information sources?',
                'type' => 'multiple_choice',
                'answer' => 'Internal databases',
                'options' => [
                    ['text' => 'Marketing intelligence', 'correct' => false],
                    ['text' => 'Marketing research', 'correct' => false],
                    ['text' => 'Customer profiles', 'correct' => false],
                    ['text' => 'Internal databases', 'correct' => true],
                ],
            ],
            [
                'text' => 'All of the following are considered to be drawbacks of local marketing EXCEPT:',
                'type' => 'multiple_choice',
                'answer' => 'It can attract unwanted competition',
                'options' => [
                    ['text' => 'It can drive up manufacturing and marketing costs by reducing economies of scale', 'correct' => false],
                    ['text' => 'It can create logistical problems when the company tries to meet varied requirements', 'correct' => false],
                    ['text' => 'It can attract unwanted competition', 'correct' => true],
                    ['text' => 'It can dilute the brand\'s overall image', 'correct' => false],
                ],
            ],
            [
                'text' => 'Cognitive dissonance occurs in which stage of the buyer decision process model?',
                'type' => 'multiple_choice',
                'answer' => 'Post purchase behavior',
                'options' => [
                    ['text' => 'Need recognition', 'correct' => false],
                    ['text' => 'Information search', 'correct' => false],
                    ['text' => 'Evaluation of alternatives', 'correct' => false],
                    ['text' => 'Post purchase behavior', 'correct' => true],
                ],
            ],
            [
                'text' => 'That the company that overlooks new and better ways to do things will eventually lose customers to another company that has found a better way of serving customer needs is a major tenet of:',
                'type' => 'multiple_choice',
                'answer' => 'Innovative marketing',
                'options' => [
                    ['text' => 'Innovative marketing', 'correct' => true],
                    ['text' => 'Consumer-oriented marketing', 'correct' => false],
                    ['text' => 'Value marketing', 'correct' => false],
                    ['text' => 'Sense-of-mission marketing', 'correct' => false],
                ],
            ],
            [
                'text' => 'The biggest or greatest amount of involvement in a foreign market comes through which of the following?',
                'type' => 'multiple_choice',
                'answer' => 'Direct investment',
                'options' => [
                    ['text' => 'Exporting', 'correct' => false],
                    ['text' => 'Joint venturing', 'correct' => false],
                    ['text' => 'Licensing', 'correct' => false],
                    ['text' => 'Direct investment', 'correct' => true],
                ],
            ],
            [
                'text' => '--------is a good offered either free or at low cost as an incentive to buy a product.',
                'type' => 'multiple_choice',
                'answer' => 'Premium',
                'options' => [
                    ['text' => 'Patronage reward', 'correct' => false],
                    ['text' => 'Spiff', 'correct' => false],
                    ['text' => 'Price pack', 'correct' => false],
                    ['text' => 'Premium', 'correct' => true],
                ],
            ],
            [
                'text' => 'Setting call objectives is done during which of the following stages of the selling process?',
                'type' => 'multiple_choice',
                'answer' => 'Pre approach',
                'options' => [
                    ['text' => 'Prospecting', 'correct' => false],
                    ['text' => 'Pre approach', 'correct' => true],
                    ['text' => 'Approach', 'correct' => false],
                    ['text' => 'Handling objections', 'correct' => false],
                ],
            ],
            [
                'text' => 'Pricing to cover variable costs and some fixed costs, as in the case of some automobile distributorships that sell below total costs, is typical of which of the following pricing objectives?',
                'type' => 'multiple_choice',
                'answer' => 'Survival',
                'options' => [
                    ['text' => 'Current profit maximization', 'correct' => false],
                    ['text' => 'Product quality leadership', 'correct' => false],
                    ['text' => 'Market share leadership', 'correct' => false],
                    ['text' => 'Survival', 'correct' => true],
                ],
            ],
            [
                'text' => 'In determining sales force size, when a company groups accounts into different size classes and then determines the number of salespeople needed to call on them the desired number of times, it is called the:',
                'type' => 'multiple_choice',
                'answer' => 'Work-load approach',
                'options' => [
                    ['text' => 'Key-size approach', 'correct' => false],
                    ['text' => 'Work-load approach', 'correct' => true],
                    ['text' => 'Product-need approach', 'correct' => false],
                    ['text' => 'Call-service approach', 'correct' => false],
                ],
            ],
            [
                'text' => '----------is products bought by individuals and organizations for further processing or for use in conducting a business.',
                'type' => 'multiple_choice',
                'answer' => 'Industrial products',
                'options' => [
                    ['text' => 'Consumer products', 'correct' => false],
                    ['text' => 'Services', 'correct' => false],
                    ['text' => 'Industrial products', 'correct' => true],
                    ['text' => 'Specialty products', 'correct' => false],
                ],
            ],
            [
                'text' => 'All of the following would be ways to segment within the category of psychographic segmentation EXCEPT:',
                'type' => 'multiple_choice',
                'answer' => 'Occupation',
                'options' => [
                    ['text' => 'Social class', 'correct' => false],
                    ['text' => 'Occupation', 'correct' => true],
                    ['text' => 'Lifestyle', 'correct' => false],
                    ['text' => 'Personality', 'correct' => false],
                ],
            ],
            [
                'text' => 'The --------is a person within a reference group who, because of special skills, knowledge, personality, or other characteristics, exerts influence on others.',
                'type' => 'multiple_choice',
                'answer' => 'Opinion leader',
                'options' => [
                    ['text' => 'Facilitator', 'correct' => false],
                    ['text' => 'Referent actor', 'correct' => false],
                    ['text' => 'Opinion leader', 'correct' => true],
                    ['text' => 'Social role player', 'correct' => false],
                ],
            ],
            [
                'text' => '--------describes changes in an individual\'s behavior arising from experience.',
                'type' => 'multiple_choice',
                'answer' => 'Learning',
                'options' => [
                    ['text' => 'Modeling', 'correct' => false],
                    ['text' => 'Motivation', 'correct' => false],
                    ['text' => 'Perception', 'correct' => false],
                    ['text' => 'Learning', 'correct' => true],
                ],
            ],
            [
                'text' => 'Concerns that the manufacturers of harmful products such as tobacco have influence on lawmakers to the detriment of the public interest is used as evidence of which criticism of marketing?',
                'type' => 'multiple_choice',
                'answer' => 'Too much political power',
                'options' => [
                    ['text' => 'Too much advertising', 'correct' => false],
                    ['text' => 'Too few social goods', 'correct' => false],
                    ['text' => 'Cultural pollution', 'correct' => false],
                    ['text' => 'Too much political power', 'correct' => true],
                ],
            ],
            [
                'text' => 'The Internet evolved from a network created by --------during the 1960s.',
                'type' => 'multiple_choice',
                'answer' => 'The Defense Department',
                'options' => [
                    ['text' => 'The Commerce Department', 'correct' => false],
                    ['text' => 'The Massachusetts Institute of Technology (MIT)', 'correct' => false],
                    ['text' => 'Northwestern University', 'correct' => false],
                    ['text' => 'The Defense Department', 'correct' => true],
                ],
            ],
            [
                'text' => 'In terms of execution styles, a family seated at the dinner table enjoying the advertised product would be an example of which of the following types of advertising?',
                'type' => 'multiple_choice',
                'answer' => 'Slice of life',
                'options' => [
                    ['text' => 'Slice of life', 'correct' => true],
                    ['text' => 'Lifestyle', 'correct' => false],
                    ['text' => 'Mood or imagery', 'correct' => false],
                    ['text' => 'Personality symbol', 'correct' => false],
                ],
            ],
            [
                'text' => 'A child in the United States is normally exposed to all of the following values EXCEPT:',
                'type' => 'multiple_choice',
                'answer' => 'Collectivism',
                'options' => [
                    ['text' => 'Achievement and success', 'correct' => false],
                    ['text' => 'Activity and involvement', 'correct' => false],
                    ['text' => 'Material comfort', 'correct' => false],
                    ['text' => 'Collectivism', 'correct' => true],
                ],
            ],
            [
                'text' => '--------has contractual authority to sell a manufacturer\'s entire output.',
                'type' => 'multiple_choice',
                'answer' => 'Selling agents',
                'options' => [
                    ['text' => 'Selling agents', 'correct' => true],
                    ['text' => 'Rack jobbers', 'correct' => false],
                    ['text' => 'Manufacturer\'s agents', 'correct' => false],
                    ['text' => 'Purchasing agents', 'correct' => false],
                ],
            ],
            [
                'text' => 'Sellers that handle their own exports are engaged in:',
                'type' => 'multiple_choice',
                'answer' => 'Direct exporting',
                'options' => [
                    ['text' => 'Direct exporting', 'correct' => true],
                    ['text' => 'Indirect exporting', 'correct' => false],
                    ['text' => 'Licensing', 'correct' => false],
                    ['text' => 'Contract manufacture', 'correct' => false],
                ],
            ],
            [
                'text' => 'More and more salespeople are being evaluated and compensated based on different measures than in the past. All of the following are illustrations of those measures EXCEPT:',
                'type' => 'multiple_choice',
                'answer' => 'Competitive predatory pricing performance',
                'options' => [
                    ['text' => 'Long-term customer satisfaction', 'correct' => false],
                    ['text' => 'Competitive predatory pricing performance', 'correct' => true],
                    ['text' => 'Full customer service', 'correct' => false],
                    ['text' => 'Retention rates', 'correct' => false],
                ],
            ],
            [
                'text' => '--------includes practices such as overstating the product\'s features or performance, luring the customer to the store for a bargain that is out of stock, or running rigged contests.',
                'type' => 'multiple_choice',
                'answer' => 'Deceptive promotion',
                'options' => [
                    ['text' => 'Deceptive promotion', 'correct' => true],
                    ['text' => 'Deceptive packaging', 'correct' => false],
                    ['text' => 'Deceptive pricing', 'correct' => false],
                    ['text' => 'Deceptive cost structure', 'correct' => false],
                ],
            ],
            [
                'text' => 'The orange juice manufacturers know that orange juice is most often consumed in the mornings. However, they would like to change this and make the drink acceptable during other time periods during the day. Which form of segmentation would they need to work with?',
                'type' => 'multiple_choice',
                'answer' => 'Occasion segmentation',
                'options' => [
                    ['text' => 'Gender segmentation', 'correct' => false],
                    ['text' => 'Benefit segmentation', 'correct' => false],
                    ['text' => 'Occasion segmentation', 'correct' => true],
                    ['text' => 'Age and life-cycle segmentation', 'correct' => false],
                ],
            ],
            [
                'text' => 'The typical method of retail operation used by supermarkets and catalog showrooms is called:',
                'type' => 'multiple_choice',
                'answer' => 'Self-service retailing',
                'options' => [
                    ['text' => 'Self-service retailing', 'correct' => true],
                    ['text' => 'Limited-service retailing', 'correct' => false],
                    ['text' => 'Full-service retailing', 'correct' => false],
                    ['text' => 'Service-merchandiser', 'correct' => false],
                ],
            ],
            [
                'text' => 'A(n) --------are computerized collections of information obtained from data sources within the company.',
                'type' => 'multiple_choice',
                'answer' => 'Internal databases',
                'options' => [
                    ['text' => 'Retrieval systems', 'correct' => false],
                    ['text' => 'Marketing research reports', 'correct' => false],
                    ['text' => 'Flow diagrams and PERT charts', 'correct' => false],
                    ['text' => 'Internal databases', 'correct' => true],
                ],
            ],
            [
                'text' => 'The total number of items that the company carries within its product lines refers to the --------of the product mix.',
                'type' => 'multiple_choice',
                'answer' => 'Length',
                'options' => [
                    ['text' => 'Width', 'correct' => false],
                    ['text' => 'Depth', 'correct' => false],
                    ['text' => 'Length', 'correct' => true],
                    ['text' => 'Consistency', 'correct' => false],
                ],
            ],
            [
                'text' => 'The use of price points for reference to different levels of quality for a company\'s related products is typical of which product-mix pricing strategy?',
                'type' => 'multiple_choice',
                'answer' => 'Product line pricing',
                'options' => [
                    ['text' => 'Optional-product pricing', 'correct' => false],
                    ['text' => 'Captive-product pricing', 'correct' => false],
                    ['text' => 'By-product pricing', 'correct' => false],
                    ['text' => 'Product line pricing', 'correct' => true],
                ],
            ],
            [
                'text' => 'If a company\'s objective were to reach masses of buyers that were geographically dispersed at a low cost per exposure, the company would likely choose which of the following promotion forms?',
                'type' => 'multiple_choice',
                'answer' => 'Advertising',
                'options' => [
                    ['text' => 'Advertising', 'correct' => true],
                    ['text' => 'Personal selling', 'correct' => false],
                    ['text' => 'Public relations', 'correct' => false],
                    ['text' => 'Sales promotion', 'correct' => false],
                ],
            ],
            [
                'text' => 'Using a successful brand name to introduce additional items in a given product category under the same brand name is called a(n):',
                'type' => 'multiple_choice',
                'answer' => 'Line extension',
                'options' => [
                    ['text' => 'Line extension', 'correct' => true],
                    ['text' => 'Brand extension', 'correct' => false],
                    ['text' => 'Multi branding', 'correct' => false],
                    ['text' => 'New brands', 'correct' => false],
                ],
            ],
            [
                'text' => 'Successful service companies focus their attention on both their customers and their employees. They understand --------, which links service firm profits with employee and customer satisfaction.',
                'type' => 'multiple_choice',
                'answer' => 'Service-profit chains',
                'options' => [
                    ['text' => 'Internal marketing', 'correct' => false],
                    ['text' => 'Service-profit chains', 'correct' => true],
                    ['text' => 'Interactive marketing', 'correct' => false],
                    ['text' => 'Service differentiation', 'correct' => false],
                ],
            ],
            [
                'text' => '--------is quoted as saying that "everyone lives by selling something."',
                'type' => 'multiple_choice',
                'answer' => 'Robert Louis Stevenson',
                'options' => [
                    ['text' => 'Bill Gates', 'correct' => false],
                    ['text' => 'Robert Louis Stevenson', 'correct' => true],
                    ['text' => 'Arthur Miller', 'correct' => false],
                    ['text' => 'Henry Ford', 'correct' => false],
                ],
            ],
            [
                'text' => 'Anything that can be offered to a market for attention, acquisition, use, or consumption that might satisfy a want or need is called a(n):',
                'type' => 'multiple_choice',
                'answer' => 'Product',
                'options' => [
                    ['text' => 'Idea', 'correct' => false],
                    ['text' => 'Demand', 'correct' => false],
                    ['text' => 'Product', 'correct' => true],
                    ['text' => 'Service', 'correct' => false],
                ],
            ],
            [
                'text' => 'The type of sales presentation approach that requires good listening and problem solving skills is the:',
                'type' => 'multiple_choice',
                'answer' => 'Need-satisfaction approach',
                'options' => [
                    ['text' => 'Canned approach', 'correct' => false],
                    ['text' => 'Formula approach', 'correct' => false],
                    ['text' => 'Need-satisfaction approach', 'correct' => true],
                    ['text' => 'Critical-thinking approach', 'correct' => false],
                ],
            ],
            [
                'text' => 'Yahoo, Infoseek, and Excite are all called:',
                'type' => 'multiple_choice',
                'answer' => 'Search engines',
                'options' => [
                    ['text' => 'Browsers', 'correct' => false],
                    ['text' => 'Webcasters', 'correct' => false],
                    ['text' => 'Search engines', 'correct' => true],
                    ['text' => 'Software', 'correct' => false],
                ],
            ],
            [
                'text' => 'Successful --------depends on how well a company blends its people, organizational structure, decision and reward systems, and company culture into a cohesive program that supports its strategies.',
                'type' => 'multiple_choice',
                'answer' => 'Marketing implementation',
                'options' => [
                    ['text' => 'Marketing strategy', 'correct' => false],
                    ['text' => 'Marketing control', 'correct' => false],
                    ['text' => 'Marketing analysis', 'correct' => false],
                    ['text' => 'Marketing implementation', 'correct' => true],
                ],
            ],
            [
                'text' => 'Wal-Mart owned Sam\'s Club is an example of a retail form called a(n):',
                'type' => 'multiple_choice',
                'answer' => 'Warehouse club',
                'options' => [
                    ['text' => 'Factory outlet', 'correct' => false],
                    ['text' => 'Super specialty store', 'correct' => false],
                    ['text' => 'Seconds store', 'correct' => false],
                    ['text' => 'Warehouse club', 'correct' => true],
                ],
            ],
            [
                'text' => '--------is the general term for a buying and selling process that is supported by electronic means.',
                'type' => 'multiple_choice',
                'answer' => 'Electronic commerce',
                'options' => [
                    ['text' => 'Internet commerce', 'correct' => false],
                    ['text' => 'Web commerce', 'correct' => false],
                    ['text' => 'Computer commerce', 'correct' => false],
                    ['text' => 'Electronic commerce', 'correct' => true],
                ],
            ],
            [
                'text' => 'When a company enters a new product category for which its current brand names are not appropriate, it will likely follow which of the following brand strategies?',
                'type' => 'multiple_choice',
                'answer' => 'New brands',
                'options' => [
                    ['text' => 'Product extensions', 'correct' => false],
                    ['text' => 'Line extensions', 'correct' => false],
                    ['text' => 'Brand extensions', 'correct' => false],
                    ['text' => 'New brands', 'correct' => true],
                ],
            ],
            [
                'text' => '--------consists of dividing a market into distinct groups of buyers on the basis of needs, characteristics, or behavior who might require separate products or marketing mixes.',
                'type' => 'multiple_choice',
                'answer' => 'Market segmentation',
                'options' => [
                    ['text' => 'Product differentiation', 'correct' => false],
                    ['text' => 'Market segmentation', 'correct' => true],
                    ['text' => 'Market targeting', 'correct' => false],
                    ['text' => 'Market positioning', 'correct' => false],
                ],
            ],
            [
                'text' => '--------are ads that appear while subscribers are surfing online services or Web sites, including banners, pop-up windows, "tickers," and "roadblocks."',
                'type' => 'multiple_choice',
                'answer' => 'Online ads',
                'options' => [
                    ['text' => 'Online infomercials', 'correct' => false],
                    ['text' => 'Online ads', 'correct' => true],
                    ['text' => 'Online broadcasts', 'correct' => false],
                    ['text' => 'Online bullets', 'correct' => false],
                ],
            ],
            [
                'text' => 'In terms of special product life cycles, a --------is a basic and distinctive mode of expression.',
                'type' => 'multiple_choice',
                'answer' => 'Style',
                'options' => [
                    ['text' => 'Genre', 'correct' => false],
                    ['text' => 'Style', 'correct' => true],
                    ['text' => 'Fashion', 'correct' => false],
                    ['text' => 'Fad', 'correct' => false],
                ],
            ],
            [
                'text' => '--------is a principle of enlightened marketing that requires that a company seek real product and marketing improvements.',
                'type' => 'multiple_choice',
                'answer' => 'Innovative marketing',
                'options' => [
                    ['text' => 'Innovative marketing', 'correct' => true],
                    ['text' => 'Consumer-oriented marketing', 'correct' => false],
                    ['text' => 'Value marketing', 'correct' => false],
                    ['text' => 'Sense-of-mission marketing', 'correct' => false],
                ],
            ],
            [
                'text' => 'Many U.S. firms have sought relief from foreign competition by demanding protectionism policies. A better way for companies to compete is to expand into foreign markets and:',
                'type' => 'multiple_choice',
                'answer' => 'Continuously improve their products at home',
                'options' => [
                    ['text' => 'Lower prices', 'correct' => false],
                    ['text' => 'Increase promotion both at home and abroad', 'correct' => false],
                    ['text' => 'Continuously improve their products at home', 'correct' => true],
                    ['text' => 'Join into cartels at home', 'correct' => false],
                ],
            ],
            [
                'text' => '--------is the process of evaluating each market segment\'s attractiveness and selecting one or more segments to enter.',
                'type' => 'multiple_choice',
                'answer' => 'Market targeting',
                'options' => [
                    ['text' => 'Mass marketing', 'correct' => false],
                    ['text' => 'Market segmentation', 'correct' => false],
                    ['text' => 'Market targeting', 'correct' => true],
                    ['text' => 'Market positioning', 'correct' => false],
                ],
            ],
            [
                'text' => 'There are 24 million left-handed people in the United States, however, most marketers do not attempt to appeal to this group because there is little census data. This group fails in which requirement for effective segmentation?',
                'type' => 'multiple_choice',
                'answer' => 'Measurable',
                'options' => [
                    ['text' => 'Actionable', 'correct' => false],
                    ['text' => 'Substantial', 'correct' => false],
                    ['text' => 'Differentiable', 'correct' => false],
                    ['text' => 'Measurable', 'correct' => true],
                ],
            ],
            [
                'text' => 'The fact that services are sold, produced, and consumed at the same time refers to which service characteristic?',
                'type' => 'multiple_choice',
                'answer' => 'Inseparability',
                'options' => [
                    ['text' => 'Intangibility', 'correct' => false],
                    ['text' => 'Inseparability', 'correct' => true],
                    ['text' => 'Variability', 'correct' => false],
                    ['text' => 'Perishability', 'correct' => false],
                ],
            ],
            [
                'text' => '--------factors are the most popular bases for segmenting customer groups.',
                'type' => 'multiple_choice',
                'answer' => 'Demographic',
                'options' => [
                    ['text' => 'Geographic', 'correct' => false],
                    ['text' => 'Demographic', 'correct' => true],
                    ['text' => 'Psychographic', 'correct' => false],
                    ['text' => 'Behavioral', 'correct' => false],
                ],
            ],
            [
                'text' => 'A manufacturer has four sponsorship options. A --------is a brand created and owned by a reseller of a product or service.',
                'type' => 'multiple_choice',
                'answer' => 'Private brand',
                'options' => [
                    ['text' => 'Licensed brand', 'correct' => false],
                    ['text' => 'Manufacturer\'s brand', 'correct' => false],
                    ['text' => 'Private brand', 'correct' => true],
                    ['text' => 'Co-brand', 'correct' => false],
                ],
            ],
            [
                'text' => 'When Michael Jordan and Tiger Woods use marketing to promote their careers and improve their impact and incomes, they are using:',
                'type' => 'multiple_choice',
                'answer' => 'Person marketing',
                'options' => [
                    ['text' => 'Cause-related marketing', 'correct' => false],
                    ['text' => 'Idea marketing', 'correct' => false],
                    ['text' => 'Nonprofit marketing', 'correct' => false],
                    ['text' => 'Person marketing', 'correct' => true],
                ],
            ],
            [
                'text' => '3M runs a Pollution Prevention Pays program that has led to a substantial reduction in pollution and costs. This would be an example of responding to:',
                'type' => 'multiple_choice',
                'answer' => 'The "green movement"',
                'options' => [
                    ['text' => 'Nader\'s raiders', 'correct' => false],
                    ['text' => 'The "green movement"', 'correct' => true],
                    ['text' => 'Governmental regulation', 'correct' => false],
                    ['text' => 'International competition', 'correct' => false],
                ],
            ],
            [
                'text' => 'When an international seller sells a plant, equipment, or technology to another country and agrees to take payment in the resulting products, it is called:',
                'type' => 'multiple_choice',
                'answer' => 'Buy-back',
                'options' => [
                    ['text' => 'Barter', 'correct' => false],
                    ['text' => 'Buy-back', 'correct' => true],
                    ['text' => 'Counter purchase', 'correct' => false],
                    ['text' => 'Like-value exchange', 'correct' => false],
                ],
            ],
            [
                'text' => 'The stage in the product life cycle that focuses on expanding market and creating product awareness and trial is the:',
                'type' => 'multiple_choice',
                'answer' => 'Growth stage',
                'options' => [
                    ['text' => 'Decline stage', 'correct' => false],
                    ['text' => 'Introduction stage', 'correct' => false],
                    ['text' => 'Growth stage', 'correct' => true],
                    ['text' => 'Maturity stage', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which of the following promotional budget methods wrongly views sales as the cause of promotion rather than as the result?',
                'type' => 'multiple_choice',
                'answer' => 'Percentage-of-Sales method',
                'options' => [
                    ['text' => 'Affordable method', 'correct' => false],
                    ['text' => 'Percentage-of-Sales method', 'correct' => true],
                    ['text' => 'Competitive-parity method', 'correct' => false],
                    ['text' => 'Objective-and-task method', 'correct' => false],
                ],
            ],
            [
                'text' => 'If the field sales force has been supplied with new leads (via the telephone) that have been qualified, they have probably been assisted by:',
                'type' => 'multiple_choice',
                'answer' => 'Telemarketers',
                'options' => [
                    ['text' => 'Master salespersons', 'correct' => false],
                    ['text' => 'Sales assistants', 'correct' => false],
                    ['text' => 'Technical support persons', 'correct' => false],
                    ['text' => 'Telemarketers', 'correct' => true],
                ],
            ],
            [
                'text' => '--------is setting the price steps between various products in a product line based on cost differences between the products, customer evaluations of different features, and competitors\' prices.',
                'type' => 'multiple_choice',
                'answer' => 'Product line pricing',
                'options' => [
                    ['text' => 'Optional-product pricing', 'correct' => false],
                    ['text' => 'Captive-product pricing', 'correct' => false],
                    ['text' => 'Product line pricing', 'correct' => true],
                    ['text' => 'By-product pricing', 'correct' => false],
                ],
            ],
            [
                'text' => 'Rolls Royce uses which of the following distribution formats?',
                'type' => 'multiple_choice',
                'answer' => 'Exclusive distribution',
                'options' => [
                    ['text' => 'Intensive distribution', 'correct' => false],
                    ['text' => 'Exclusive distribution', 'correct' => true],
                    ['text' => 'Selective distribution', 'correct' => false],
                    ['text' => 'Open distribution', 'correct' => false],
                ],
            ],
            [
                'text' => 'Drop shippers perform which of the following functions?',
                'type' => 'multiple_choice',
                'answer' => 'Assumes title and ships coal, lumber, or heavy equipment to a buyer',
                'options' => [
                    ['text' => 'Assumes title and ships coal, lumber, or heavy equipment to a buyer', 'correct' => true],
                    ['text' => 'Stocks the bread rack in a grocery store', 'correct' => false],
                    ['text' => 'Maintains, owns, and stocks a CD display in a grocery store', 'correct' => false],
                    ['text' => 'Sells jewelry out of a catalog', 'correct' => false],
                ],
            ],
            [
                'text' => 'A set of interdependent organizations involved in the process of making a product or service available for use or consumption by the consumer or business user is called a(n):',
                'type' => 'multiple_choice',
                'answer' => 'Distribution channel',
                'options' => [
                    ['text' => 'Retailer', 'correct' => false],
                    ['text' => 'Wholesaler', 'correct' => false],
                    ['text' => 'Distribution channel', 'correct' => true],
                    ['text' => 'Logistics', 'correct' => false],
                ],
            ],
            [
                'text' => '--------beliefs and values are open to some degree of change.',
                'type' => 'multiple_choice',
                'answer' => 'Secondary',
                'options' => [
                    ['text' => 'Crucial', 'correct' => false],
                    ['text' => 'Core', 'correct' => false],
                    ['text' => 'Primary', 'correct' => false],
                    ['text' => 'Secondary', 'correct' => true],
                ],
            ],
            [
                'text' => 'According to Engel\'s law, as income rises:',
                'type' => 'multiple_choice',
                'answer' => 'The percentage spent on food declines',
                'options' => [
                    ['text' => 'The percentage spent on food rises', 'correct' => false],
                    ['text' => 'The percentage spent on housing increases', 'correct' => false],
                    ['text' => 'The percentage spent on food declines', 'correct' => true],
                    ['text' => 'The percentage spent on savings remains constant', 'correct' => false],
                ],
            ],
            [
                'text' => 'The Wheeler-Lea Act gives the Federal Trade Commission the power to regulate:',
                'type' => 'multiple_choice',
                'answer' => 'Unfair and deceptive acts or practices',
                'options' => [
                    ['text' => 'Interstate commerce', 'correct' => false],
                    ['text' => 'Marketing ethics', 'correct' => false],
                    ['text' => 'Unfair and deceptive acts or practices', 'correct' => true],
                    ['text' => 'Competitive advertising of objective product benefits', 'correct' => false],
                ],
            ],
            [
                'text' => 'In evaluating messages for advertising, telling how the product is better than the competing brands aims at making the ad:',
                'type' => 'multiple_choice',
                'answer' => 'Believable',
                'options' => [
                    ['text' => 'Meaningful', 'correct' => false],
                    ['text' => 'Distinctive', 'correct' => false],
                    ['text' => 'Believable', 'correct' => true],
                    ['text' => 'Remembered', 'correct' => false],
                ],
            ],
            [
                'text' => 'When an importing country sets limits on the amount of goods it will accept in certain product categories it is called a(n):',
                'type' => 'multiple_choice',
                'answer' => 'Quota',
                'options' => [
                    ['text' => 'Quota', 'correct' => true],
                    ['text' => 'Barrier', 'correct' => false],
                    ['text' => 'Tariff', 'correct' => false],
                    ['text' => 'Embargo', 'correct' => false],
                ],
            ],
            [
                'text' => 'According to the price/quality strategy matrix, when a company overprices its product in relation to its quality it is considered to be using which type of strategy?',
                'type' => 'multiple_choice',
                'answer' => 'Overcharging strategy',
                'options' => [
                    ['text' => 'Good-value strategy', 'correct' => false],
                    ['text' => 'Premium strategy', 'correct' => false],
                    ['text' => 'Overcharging strategy', 'correct' => true],
                    ['text' => 'Snob strategy', 'correct' => false],
                ],
            ],
            [
                'text' => '--------is the practice of adopting policies and developing strategies that both sustain the environment and produce profits for the company.',
                'type' => 'multiple_choice',
                'answer' => 'Environmental sustainability',
                'options' => [
                    ['text' => 'Environmentalism', 'correct' => false],
                    ['text' => 'Environmental sustainability', 'correct' => true],
                    ['text' => 'Consumerism', 'correct' => false],
                    ['text' => 'Consumer accountability', 'correct' => false],
                ],
            ],
            [
                'text' => 'It is an arrangement between two or more than two shipping lines to provide regular service on certain trade routes at uniform freight rates and common business terms:',
                'type' => 'multiple_choice',
                'answer' => 'Conference lines',
                'options' => [
                    ['text' => 'Break bulk', 'correct' => false],
                    ['text' => 'Conference lines', 'correct' => true],
                    ['text' => 'Full Container Load', 'correct' => false],
                    ['text' => 'Charter services', 'correct' => false],
                ],
            ],
            [
                'text' => '--------is a large gantry crane used to load and unload containers onto trucks or railway wagons or to store the containers on top of each other in stacks in a container yard.',
                'type' => 'multiple_choice',
                'answer' => 'Transtainer',
                'options' => [
                    ['text' => 'Transtainer', 'correct' => true],
                    ['text' => 'Tramp', 'correct' => false],
                    ['text' => 'Slot', 'correct' => false],
                    ['text' => 'Parcel', 'correct' => false],
                ],
            ],
            [
                'text' => '--------is a merchant ship specially designed to transport unpackaged bulk cargo such as grain, coal, ore, steel coils, and cement in its cargo holds.',
                'type' => 'multiple_choice',
                'answer' => 'Bulk carrier',
                'options' => [
                    ['text' => 'Charter services', 'correct' => false],
                    ['text' => 'Conference lines', 'correct' => false],
                    ['text' => 'Full Container Load', 'correct' => false],
                    ['text' => 'Bulk carrier', 'correct' => true],
                ],
            ],
            [
                'text' => '--------include vehicle ferries and cargo ships carrying truck trailers or cars:',
                'type' => 'multiple_choice',
                'answer' => 'Roll on/roll off',
                'options' => [
                    ['text' => 'Roll on/roll off', 'correct' => true],
                    ['text' => 'Freight All Kinds', 'correct' => false],
                    ['text' => 'Less than Container Load', 'correct' => false],
                    ['text' => 'Non-conference lines', 'correct' => false],
                ],
            ],
            [
                'text' => '--------is a kind of transportation system which is ideal for transporting large volumes of goods over long distances:',
                'type' => 'multiple_choice',
                'answer' => 'Sea freight',
                'options' => [
                    ['text' => 'Air freight', 'correct' => false],
                    ['text' => 'Sea freight', 'correct' => true],
                    ['text' => 'Road freight', 'correct' => false],
                    ['text' => 'Rail freight', 'correct' => false],
                ],
            ],
            [
                'text' => '--------is the process of securing goods for safe journey to the destination country (produced within one boundary and sold beyond it):',
                'type' => 'multiple_choice',
                'answer' => 'Packing',
                'options' => [
                    ['text' => 'Marking', 'correct' => false],
                    ['text' => 'Stowage', 'correct' => false],
                    ['text' => 'Packing', 'correct' => true],
                    ['text' => 'Transshipment', 'correct' => false],
                ],
            ],
            [
                'text' => '--------means a descriptive name, identification number, instructions, cautions, weight, specification, or combinations thereof, required on outer packaging of hazardous materials or dangerous goods.',
                'type' => 'multiple_choice',
                'answer' => 'Marking',
                'options' => [
                    ['text' => 'Transshipment', 'correct' => false],
                    ['text' => 'Packing', 'correct' => false],
                    ['text' => 'Stowage', 'correct' => false],
                    ['text' => 'Marking', 'correct' => true],
                ],
            ],
            [
                'text' => '--------means the proper placement of dangerous goods on board a ship in order to ensure safety and environmental protection during transport:',
                'type' => 'multiple_choice',
                'answer' => 'Stowage',
                'options' => [
                    ['text' => 'Stowage', 'correct' => true],
                    ['text' => 'Transshipment', 'correct' => false],
                    ['text' => 'Packing', 'correct' => false],
                    ['text' => 'Marking', 'correct' => false],
                ],
            ],
            [
                'text' => 'Identifying and eliminating all unnecessary items:',
                'type' => 'multiple_choice',
                'answer' => 'Sorting',
                'options' => [
                    ['text' => 'Sweeping', 'correct' => false],
                    ['text' => 'Sorting', 'correct' => true],
                    ['text' => 'Systematizing', 'correct' => false],
                    ['text' => 'Standardizing', 'correct' => false],
                ],
            ],
            [
                'text' => 'Arranging necessary items in good order and easy access:',
                'type' => 'multiple_choice',
                'answer' => 'Systematizing',
                'options' => [
                    ['text' => 'Standardizing', 'correct' => false],
                    ['text' => 'Sweeping', 'correct' => false],
                    ['text' => 'Systematizing', 'correct' => true],
                    ['text' => 'Sustain', 'correct' => false],
                ],
            ],
            [
                'text' => 'Cleaning workplace thoroughly:',
                'type' => 'multiple_choice',
                'answer' => 'Sweeping',
                'options' => [
                    ['text' => 'Sweeping', 'correct' => true],
                    ['text' => 'Standardizing', 'correct' => false],
                    ['text' => 'Sustain', 'correct' => false],
                    ['text' => 'Sorting', 'correct' => false],
                ],
            ],
            [
                'text' => 'Maintaining high standards of housekeeping and workplace organization at all times:',
                'type' => 'multiple_choice',
                'answer' => 'Sustaining',
                'options' => [
                    ['text' => 'Sorting', 'correct' => false],
                    ['text' => 'Sweeping', 'correct' => false],
                    ['text' => 'Standardizing', 'correct' => false],
                    ['text' => 'Sustaining', 'correct' => true],
                ],
            ],
            [
                'text' => 'Creating a culture wherein all members practice the other 5S:',
                'type' => 'multiple_choice',
                'answer' => 'Sustaining/self-discipline',
                'options' => [
                    ['text' => 'Sustaining/self-discipline', 'correct' => true],
                    ['text' => 'Sweeping', 'correct' => false],
                    ['text' => 'Standardizing', 'correct' => false],
                    ['text' => 'Sorting', 'correct' => false],
                ],
            ],
            [
                'text' => 'One of the following will not be the benefit of 5S implementation:',
                'type' => 'multiple_choice',
                'answer' => 'Customer complaints are increased',
                'options' => [
                    ['text' => 'Workplace becomes cleaner and better', 'correct' => false],
                    ['text' => 'Space usage is improved', 'correct' => false],
                    ['text' => 'Customer complaints are increased', 'correct' => true],
                    ['text' => 'Shop floor and office operation becomes safer', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which of following is an idea, a service or any combination that is an element of exchange to satisfy individual or business objectives?',
                'type' => 'multiple_choice',
                'answer' => 'Product',
                'options' => [
                    ['text' => 'Saving', 'correct' => false],
                    ['text' => 'Product', 'correct' => true],
                    ['text' => 'Customer', 'correct' => false],
                    ['text' => 'Placing', 'correct' => false],
                ],
            ],
            [
                'text' => 'One is different from others:',
                'type' => 'multiple_choice',
                'answer' => 'Specialty',
                'options' => [
                    ['text' => 'Specialty', 'correct' => true],
                    ['text' => 'Shopping', 'correct' => false],
                    ['text' => 'Unsought', 'correct' => false],
                    ['text' => 'Installation', 'correct' => false],
                ],
            ],

            // ========== PROJECT / ESSAY SECTION (Questions 55-80) ==========
            [
                'text' => 'Project 1 - TASK I: Monitor Advertising (Euro-Africa Packing Company). Euro-Africa Packing is a company established in 2020 in Duke City jointly by Italian and Ethiopian investors to produce packaging materials. Monitor the advertising activities of the company.',
                'type' => 'essay',
                'answer' => 'Monitor advertising by evaluating media selection, message content, frequency, reach, and cost-effectiveness. Assess advertising channels (print, digital, outdoor), measure ROI, track brand awareness, and ensure compliance with marketing communication standards.',
                'options' => [],
            ],
            [
                'text' => 'Project 1 - TASK 2: Manage distribution Channel (Euro-Africa Packing Company). Manage the distribution channels for packaging materials in domestic and foreign markets.',
                'type' => 'essay',
                'answer' => 'Manage distribution by selecting appropriate channel members, establishing distribution agreements, managing channel conflicts, optimizing logistics and supply chain, evaluating channel performance, and ensuring product availability in target markets.',
                'options' => [],
            ],
            [
                'text' => 'Project 1 - TASK 3: Present, Secure and Support Sales Solutions (Euro-Africa Packing Company). Present and secure sales solutions for new customer targets.',
                'type' => 'essay',
                'answer' => 'Present sales solutions by identifying customer needs, preparing proposals, negotiating terms, closing deals, providing after-sales support, building customer relationships, and developing tailored packaging solutions for both domestic and export markets.',
                'options' => [],
            ],
            [
                'text' => 'Project 1 - TASK 4: Understand and undertake marketing activities (Euro-Africa Packing Company). Demonstrate understanding of marketing activities for the company.',
                'type' => 'essay',
                'answer' => 'Undertake marketing activities including market research, competitive analysis, pricing strategy, promotional planning, customer segmentation, product positioning, and development of marketing mix (4Ps) for packaging products.',
                'options' => [],
            ],
            [
                'text' => 'Project 2 - TASK 1: Plan and market goods and services at international level (All Star Textile Company). Plan international marketing strategies for textile products exported 60% abroad and 40% locally.',
                'type' => 'essay',
                'answer' => 'Plan international marketing by analyzing target markets, adapting products for export, developing entry strategies, understanding trade regulations (CMESA, AGOA), setting export pricing, managing currency risks, and building international distribution networks.',
                'options' => [],
            ],
            [
                'text' => 'Project 2 - TASK 2: Conduct Online Transactions. Demonstrate how to conduct online business transactions for international trade.',
                'type' => 'essay',
                'answer' => 'Conduct online transactions using e-commerce platforms, secure payment gateways, digital contracts, online banking for international wire transfers, B2B marketplaces, and electronic documentation (e-invoices, e-bills of lading).',
                'options' => [],
            ],
            [
                'text' => 'Project 2 - TASK 3: Identify and Apply Risk Management. Identify and manage risks in international marketing and trade.',
                'type' => 'essay',
                'answer' => 'Identify risks including currency fluctuation, political instability, trade barriers, credit risk, shipping damage, and non-payment. Apply mitigation through trade credit insurance, hedging,Letters of Credit, diversification, and contingency planning.',
                'options' => [],
            ],
            [
                'text' => 'Project 2 - TASK 4: Maintain Business Relationship. Demonstrate how to maintain business relationships with international clients.',
                'type' => 'essay',
                'answer' => 'Maintain business relationships through regular communication, meeting commitments, providing quality products, handling complaints promptly, visiting clients, participating in trade fairs, CRM systems, and building long-term partnerships.',
                'options' => [],
            ],
            [
                'text' => 'Project 2 - TASK 5: Handle mail and Use Business Technologies. Demonstrate proper handling of business correspondence and use of modern business technologies.',
                'type' => 'essay',
                'answer' => 'Handle business mail professionally using proper formatting, email etiquette, formal letter writing, and utilize business technologies including ERP systems, CRM software, video conferencing, cloud computing, and collaborative tools.',
                'options' => [],
            ],
            [
                'text' => 'Project 2 - TASK 6: Apply Point of Sales Procedures. Apply point of sales procedures in a business context.',
                'type' => 'essay',
                'answer' => 'Apply POS procedures including processing transactions, managing inventory at point of sale, handling customer payments (cash, card, mobile), generating receipts, reconciling daily sales, and using POS software systems.',
                'options' => [],
            ],
            [
                'text' => 'Project 2 - TASK 7: Organize the Importing and Exporting of Goods. Organize the import and export processes for goods.',
                'type' => 'essay',
                'answer' => 'Organize import/export by preparing documentation (commercial invoice, packing list, bill of lading, certificate of origin), complying with customs regulations, managing freight and logistics, understanding Incoterms, and coordinating with clearing agents.',
                'options' => [],
            ],
            [
                'text' => 'Project 3 - TASK 1A: Calculate annual total cost of the company (Global Air Line). The company covers 500 miles annually, fixed cost Birr 6,500 per mile, variable cost Birr 1,250 per mile, planned 10% profit margin per mile.',
                'type' => 'essay',
                'answer' => 'Annual Total Cost = (Fixed cost + Variable cost) x Miles = (6,500 + 1,250) x 500 = 7,750 x 500 = Birr 3,875,000.',
                'options' => [],
            ],
            [
                'text' => 'Project 3 - TASK 1B: Calculate breakeven point of sales (Global Air Line). Using the same data: 500 miles, fixed cost Birr 6,500/mile, variable cost Birr 1,250/mile.',
                'type' => 'essay',
                'answer' => 'Breakeven Point = Fixed Costs / (Price per mile - Variable Cost per mile). Total Fixed Cost = 6,500 x 500 = 3,250,000. Price per mile = 7,750 + 10% = 8,525. Breakeven = 3,250,000 / (8,525 - 1,250) = 3,250,000 / 7,275 = approximately 446.74 miles.',
                'options' => [],
            ],
            [
                'text' => 'Project 3 - TASK 1C: Calculate profit per mile (Global Air Line). Using the same data.',
                'type' => 'essay',
                'answer' => 'Profit per mile = Revenue per mile - Total cost per mile = 8,525 - 7,750 = Birr 775 per mile.',
                'options' => [],
            ],
            [
                'text' => 'Project 3 - TASK 1D: Calculate annual Profit (Global Air Line). Using the same data.',
                'type' => 'essay',
                'answer' => 'Annual Profit = Profit per mile x Miles = 775 x 500 = Birr 387,500.',
                'options' => [],
            ],
            [
                'text' => 'Project 3 - TASK 2: Manage Financial Resources (Global Air Line). Discuss how to manage financial resources for the airline.',
                'type' => 'essay',
                'answer' => 'Manage financial resources through budgeting, cost control, revenue management, pricing optimization, cash flow management, financial reporting, investment planning, and performance monitoring using KPIs.',
                'options' => [],
            ],
            [
                'text' => 'Project 3 - TASK 3: Determine Price for Goods and Services (Global Air Line). Determine appropriate pricing strategies for airline services.',
                'type' => 'essay',
                'answer' => 'Determine pricing using cost-plus pricing, competitive analysis, demand-based pricing, yield management, tiered pricing (economy, business, first class), seasonal pricing, and dynamic pricing strategies.',
                'options' => [],
            ],
            [
                'text' => 'Project 3 - TASK 4: Plan and Implement Sales (Global Air Line). Plan and implement sales strategies for the airline.',
                'type' => 'essay',
                'answer' => 'Plan and implement sales through sales forecasting, target setting, sales team management, channel development (online, agents, corporate), promotional campaigns, loyalty programs, and performance evaluation.',
                'options' => [],
            ],
            [
                'text' => 'Project 4 - TASK 1: Implement customer service standards (Abyssinia General Business). Implement customer service standards for textile, leather, and furniture products.',
                'type' => 'essay',
                'answer' => 'Implement customer service standards by establishing service level agreements, training staff, creating feedback mechanisms, setting response time targets, quality assurance processes, and continuous improvement programs.',
                'options' => [],
            ],
            [
                'text' => 'Project 4 - TASK 2: Profile market (Abyssinia General Business). Profile markets for textile, leather, and furniture products both locally and internationally.',
                'type' => 'essay',
                'answer' => 'Profile markets through demographic, geographic, psychographic, and behavioral segmentation. Conduct market research, analyze competitors, identify target segments, assess market size and growth potential, and develop customer personas.',
                'options' => [],
            ],
            [
                'text' => 'Project 4 - TASK 3: Deliver and monitor customer\'s service (Abyssinia General Business). Deliver and monitor customer service for different product categories.',
                'type' => 'essay',
                'answer' => 'Deliver and monitor customer service using KPIs (CSAT, NPS, response time), CRM systems, regular audits, mystery shopping, complaint resolution processes, and service recovery strategies.',
                'options' => [],
            ],
            [
                'text' => 'Project 4 - TASK 4: Deliver customer service (Abyssinia General Business). Demonstrate delivery of quality customer service.',
                'type' => 'essay',
                'answer' => 'Deliver customer service through active listening, empathy, timely responses, product knowledge, problem-solving, follow-up, personalization, and maintaining professionalism across all customer touchpoints.',
                'options' => [],
            ],
            [
                'text' => 'Project 5 - TASK 1: Sales Budget (Ashish Engineering CO. Ltd). Prepare a sales budget for Products X and Y across West, South, and East divisions. Product X: West 40,000, South 10,000, East 20,000 units. Product Y: West 60,000, South 80,000, East Nil. Price X=RS 2, Y=RS 3. West division X increases by 20,000 units. Product Y in East: 100,000 units in second half. South estimates increase by 10%. Prices increase by Birr 1. Account for 5% revenue loss (3% returns, 2% bad debts).',
                'type' => 'essay',
                'answer' => 'Sales Budget Calculation: Product X revised: West 60,000 x RS 3 = RS 180,000; South 11,000 x RS 3 = RS 33,000; East 20,000 x RS 3 = RS 60,000. Product Y revised: West 60,000 x RS 4 = RS 240,000; South 88,000 x RS 4 = RS 352,000; East 100,000 x RS 4 = RS 400,000. Total Gross Revenue = RS 1,265,000. Less 5% loss = RS 63,250. Net Revenue = RS 1,201,750.',
                'options' => [],
            ],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $questionId = DB::table('questions')->insertGetId([
                'exam_id' => $examId,
                'topic_id' => $topicId,
                'question_text' => $q['text'],
                'question_type' => $q['type'],
                'answer' => $q['answer'],
                'approved' => 1,
                'points' => 1,
                'order_number' => $order,
                'created_by' => $createdBy,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('exam_questions')->insertOrIgnore([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'order_number' => $order,
                'points' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($q['options'] as $opt) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_text' => $opt['text'],
                    'is_correct' => $opt['correct'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $order++;
        }

        $this->command->info("Seeded " . count($questions) . " questions (MCQ + Essay) for '$examTitle'.");
    }
}
