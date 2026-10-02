<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CapitalStructureAndFinancingExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10060;
        $courseId = 2725;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $deptId = DB::table('departments')->where('topic_name', 'Accounting')->orderBy('id')->value('id');

        if (! $deptId) {
            $this->command->error('Accounting department not found.');

            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => $courseId, 'code' => 'ACFN-3042', 'name' => 'Financial Management: Capital Structure and Financing', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => $courseId, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Financial Management: Capital Structure and Financing (ACFN-3042).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Financial Management: Capital Structure and Financing',
            'description' => 'Question bank for Financial Management (Questions 1-50), covering capital structure and homemade leverage, the Modigliani-Miller propositions with and without taxes, the interest tax shield and levered firm valuation, short-term financing policy and the cost of forgoing cash discounts, working capital management, credit policy and inventory management including the EOQ model, and cash management.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => $courseId,
            'total_time' => 150,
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
                'question_text' => 'The use of personal borrowing to change the overall amount of financial leverage to which an individual is exposed is called:',
                'answer' => 'A',
                'explanation' => 'Homemade leverage occurs when an individual investor uses personal borrowing or lending to adjust the financial leverage associated with an investment, offsetting the leverage created by the firm. It is a central concept in the Modigliani-Miller framework, because it explains why investors need not restrict themselves to the capital structure the firm chooses.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Homemade leverage', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Dividend recapture', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The weighted average cost of capital', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Private debt placement', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'Personal offset', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The proposition that the cost of equity is a positive linear function of capital structure is called:',
                'answer' => 'C',
                'explanation' => 'MM Proposition II states that the required return on equity increases linearly with the firm\'s debt-equity ratio, because financial leverage raises the financial risk borne by equity holders. Proposition I deals with total firm value rather than the cost of equity, and the capital asset pricing model, the law of one price and the efficient markets hypothesis are separate frameworks.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The capital asset pricing model', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'MM Proposition I', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'MM Proposition II', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The law of one price', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'The efficient markets hypothesis', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The unlevered cost of capital is:',
                'answer' => 'B',
                'explanation' => 'An unlevered firm is financed entirely by equity and carries no debt, so it has no interest tax shield and no financial leverage. Its required return on equity is therefore the unlevered cost of capital, which measures the return on the firm\'s assets before the effect of financing.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The cost of capital for a firm with no equity in its capital structure', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The cost of capital for a firm with no debt in its capital structure', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The interest tax shield times pretax net income', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The cost of preferred stock for a firm with equal parts debt and common stock in its capital structure', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'Equal to the profit margin for a firm with some debt in its capital structure', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The firm\'s capital structure refers to:',
                'answer' => 'D',
                'explanation' => 'Capital structure is the mix of debt and equity financing that a firm uses to finance its assets and operations. The way a firm invests those assets is an investment decision rather than a financing decision, and the total amount of capital, the dividend level and the cash balance are separate matters.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The way a firm invests its assets', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The amount of capital in the firm', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The amount of dividends a firm pays', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The mix of debt and equity used to finance the firm\'s assets', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'How much cash the firm holds', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A levered firm is a company that:',
                'answer' => 'B',
                'explanation' => 'A levered firm uses debt financing, and financial leverage arises precisely because fixed interest obligations are present in its capital structure. A firm financed entirely by equity is unlevered, and the presence of ordinary trade payables such as accounts payable does not by itself make a firm levered in the technical sense used here.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Has accounts payable as the only liability on the balance sheet', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Has some debt in the capital structure', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Has all equity in the capital structure', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The Modigliani-Miller Proposition I without taxes states:',
                'answer' => 'A',
                'explanation' => 'MM Proposition I without taxes holds that, under idealised assumptions, the total value of a firm is independent of its capital structure. Changing the mix of debt and equity therefore cannot change the total value of the firm\'s outstanding securities, and this is the direct implication of investors being able to adjust their own leverage through homemade leverage.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A firm cannot change the total value of its outstanding securities by changing its capital structure proportions', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'When new projects are added to the firm, the firm value is the sum of the old value plus the new', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Managers can make correct corporate decisions that will satisfy all shareholders if they select projects that maximize value', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The determination of value must consider the timing and risk of the cash flows', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'MM Proposition I without taxes is used to illustrate that:',
                'answer' => 'E',
                'explanation' => 'Under the MM assumptions without taxes, leverage does not change total firm value, and because investors can replicate any capital structure themselves through homemade leverage, all capital structures are equally acceptable to both the firm and its investors. It follows that stockholders\' wealth is unaffected by the financing mix, so each of these statements is correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The value of an unlevered firm equals that of a levered firm', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'One capital structure is as good as another', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Leverage does not affect the value of the firm', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Capital structure changes have no effect on stockholders\' welfare', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'In an EPS-EBIT graphical relationship, the debt and equity lines cross. At this point:',
                'answer' => 'B',
                'explanation' => 'The crossing point is the EBIT-EPS indifference point, the level of EBIT at which the alternative financing plans produce identical earnings per share. Above that point of indifference the fixed interest burden is more than offset by having fewer shares outstanding, so leverage increases EPS, while below it the fixed interest burden reduces EPS.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Equivalent with respect to EPS but above and below this point equity is always superior', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'At breakeven in EPS, but above this point debt increases EPS via leverage and decreases EPS below this point', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Equal, but away from breakeven equity is better as fewer shares are outstanding', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'At breakeven and MM Proposition II states that debt is the better choice', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'At breakeven and debt is the better choice below breakeven because small payments can be made', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When comparing levered versus unlevered capital structures, leverage works to increase EPS at high levels of EBIT because:',
                'answer' => 'C',
                'explanation' => 'Interest expense is fixed and does not vary with EBIT. When EBIT is sufficiently high, the income remaining after that fixed interest charge is larger than it would be for an all-equity firm, and because debt financing has reduced the number of shares outstanding, this larger residual income is distributed over fewer shares, raising EPS.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Interest payments on the debt vary with EBIT levels', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Interest payments on the debt stay fixed, leaving less income to be distributed over less shares', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Interest payments on the debt stay fixed, leaving more income to be distributed over less shares', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Interest payments on the debt stay fixed, leaving less income to be distributed over more shares', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'Interest payments on the debt stay fixed, leaving more income to be distributed over more shares', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Financial leverage impacts the performance of a firm by:',
                'answer' => 'D',
                'explanation' => 'Financial leverage does not directly change EBIT, because EBIT is measured before interest expense. However, fixed interest payments mean that any change in EBIT produces a proportionally larger change in the income available to equity holders, so the volatility of net income and EPS rises with financial leverage.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Increasing the volatility of the firm\'s EBIT', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Decreasing the volatility of the firm\'s EBIT', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Decreasing the volatility of the firm\'s net income', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Increasing the volatility of the firm\'s net income', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The increase in risk to equity holders when financial leverage is introduced is evidenced by:',
                'answer' => 'B',
                'explanation' => 'Debt introduces fixed interest obligations, so changes in EBIT produce larger changes in the earnings available to shareholders when debt is present than when the firm is all equity. This greater variability of EPS is precisely the evidence that equity risk has increased. Homemade leverage is an investor response to that risk rather than evidence of it.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Higher EPS as EBIT increases', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A higher variability of EPS with debt than with all equity', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Increased use of homemade leverage', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Equivalence in value between levered and unlevered firms in the presence of taxes', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'MM Proposition I does not hold in the presence of corporate taxation because:',
                'answer' => 'A',
                'explanation' => 'Interest payments are deductible in computing corporate taxable income, so a levered firm receives an interest tax shield and pays less corporate tax than an otherwise identical unlevered firm. Because the equity value of the tax shield accrues to shareholders, total firm value does depend on the capital structure once taxes are introduced.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Levered firms pay less tax compared with identical unlevered firms', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Bondholders require higher rates of return compared with stockholders', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Earnings per share are no longer relevant with taxes', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Dividends are no longer relevant with taxes', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'MM Proposition I with corporate taxes states that:',
                'answer' => 'D',
                'explanation' => 'Under the simplified MM model with corporate taxes and absent the costs of financial distress, debt creates a valuable interest tax shield, so firm value does depend on the capital structure. Raising the debt-to-equity ratio increases the tax shield and therefore total firm value, and if that continues without limit the model implies an all-debt structure as the theoretical maximum. All of these statements are correct.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Capital structure can affect firm value', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'By raising the debt-to-equity ratio, the firm can lower its taxes and thereby increase its total value', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Firm value is maximized at an all-debt capital structure', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A firm should select the capital structure which:',
                'answer' => 'B',
                'explanation' => 'The objective of capital structure management is to choose the financing mix that maximises the market value of the firm, which is generally associated with minimising the overall cost of capital subject to relevant risks and constraints. Minimising taxes alone, or eliminating debt altogether, would sacrifice value in other respects and so is not the objective.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Produces the highest cost of capital', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Maximizes the value of the firm', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Minimizes taxes', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Is fully unlevered', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'Has no debt', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Bryan invested in Bryco, Inc. stock when the firm was financed solely with equity. The firm is now utilizing debt in its capital structure. To unlever his personal position, Bryan should:',
                'answer' => 'D',
                'explanation' => 'To unlever a position, an investor offsets the firm\'s leverage at the personal level by selling part of the holding and lending the proceeds, thereby creating a personal debt-equity ratio that matches the firm\'s. The reverse of this action would be to borrow and buy additional shares, which would lever the personal position further.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Borrow some money and purchase additional shares of Bryco stock', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Maintain his current position as the debt of the firm did not affect his personal leverage position', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Sell some shares of Bryco stock and hold the proceeds in cash', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Sell some shares of Bryco stock and loan it out such that he creates a personal debt-equity ratio equal to that of the firm', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'Create a personal debt-equity ratio that is equal to exactly 50% of the debt-equity ratio of the firm', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The concept of homemade leverage is most associated with:',
                'answer' => 'B',
                'explanation' => 'Homemade leverage is closely tied to the Modigliani-Miller no-tax framework, and especially to Proposition II, which explains that investors can adjust their personal borrowing to offset whatever leverage the firm adopts. This is why the required return on equity rises with leverage while the weighted average cost of capital is unchanged.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'MM Proposition I with no tax', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'MM Proposition II with no tax', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'MM Proposition I with tax', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'MM Proposition II with tax', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'Static theory proposition', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'MM Proposition I with taxes supports the theory that:',
                'answer' => 'A',
                'explanation' => 'Under MM with corporate taxes, the levered value of the firm equals the unlevered value plus the present value of the interest tax shield, which equals the tax rate times the amount of debt. Because the tax shield increases with the amount of debt, there is a positive linear relationship between debt and firm value. The other statements describe propositions that the model with taxes explicitly rejects.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'There is a positive linear relationship between the amount of debt in a levered firm and its value', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The value of a firm is inversely related to the amount of leverage used by the firm', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The value of an unlevered firm is equal to the value of a levered firm plus the value of the interest tax shield', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A firm\'s cost of capital is the same regardless of the mix of debt and equity used by the firm', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'A firm\'s weighted average cost of capital increases as the debt-equity ratio rises', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'MM Proposition I with taxes is based on the concept that:',
                'answer' => 'D',
                'explanation' => 'Debt creates an interest tax shield because interest expense is deductible for corporate tax purposes. Under the basic MM model with taxes, the present value of that tax shield increases with the amount of debt and therefore increases firm value. The proposition does not claim that capital structure is irrelevant once taxes are present, because investors cannot replicate a tax shield privately.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The optimal capital structure is the one that is totally financed with equity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The capital structure of the firm does not matter because investors can use homemade leverage', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The firm is better off with debt based on the weighted average cost of capital', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The value of the firm increases as total debt increases because of the interest tax shield', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'The cost of equity increases as the debt-equity ratio increases', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Thompson & Thomson is an all-equity firm with 500,000 shares outstanding. It is borrowing $8 million at 9 per cent to repurchase 200,000 shares of its outstanding stock. Ignoring taxes, what is the total value of the firm?',
                'answer' => 'A',
                'explanation' => 'The repurchase price reveals the share price: $8 million divided by 200,000 shares gives $40 per share. Multiplying that price by the 500,000 shares outstanding gives a total firm value of $20 million, which is unchanged by the borrowing under MM Proposition I without taxes. The value is therefore determinable from the information given.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$20.0 million', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '$20.8 million', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$21.0 million', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$21.2 million', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => '$21.3 million', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Uptown Interior Designs is an all-equity firm with 40,000 shares outstanding. The firm has decided to borrow $1 million to buy out the shares of a deceased stockholder who holds 2,500 shares. Ignoring taxes, what is the total value of the firm?',
                'answer' => 'C',
                'explanation' => 'The buyout price reveals the share price: $1 million divided by 2,500 shares gives $400 per share. Multiplying that price by the 40,000 shares outstanding gives a total firm value of $16 million, unchanged by the borrowing under MM Proposition I without taxes. The value is therefore determinable from the information given.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$15.5 million', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$15.6 million', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$16.0 million', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '$16.8 million', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => '$17.2 million', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'You own 25 per cent of Unique Vacations, Inc., a closely held all-equity firm. The other shareholders have agreed that the firm will borrow $1.5 million to purchase your 1,000 shares. Ignoring taxes, what is the total value of the firm today?',
                'answer' => 'E',
                'explanation' => 'The repurchase price reveals the value of your holding: $1.5 million divided by 1,000 shares gives $1,500 per share. Since your 1,000 shares represent 25 per cent of the firm, the firm has 4,000 shares in total, and 4,000 multiplied by $1,500 gives a total value of $6 million, unchanged by the borrowing under MM Proposition I without taxes.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$4.8 million', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$5.1 million', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$5.4 million', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$5.7 million', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => '$6.0 million', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Your firm has a debt-equity ratio of 0.75, a pre-tax cost of debt of 8.5 per cent and a required return on assets of 15 per cent. Ignoring taxes, what is the cost of equity under MM Proposition II?',
                'answer' => 'D',
                'explanation' => 'MM Proposition II without taxes states that the cost of equity equals the return on assets plus the asset risk premium multiplied by the debt-equity ratio. Substituting the figures gives 15 per cent plus (15 minus 8.5) multiplied by 0.75, which is 15 per cent plus 4.875 per cent, giving a cost of equity of approximately 19.88 per cent.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '11.25%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '12.21%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '16.67%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '19.88%', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => '21.38%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Bigelow, Inc. has a cost of equity of 13.56 per cent, a pre-tax cost of debt of 7 per cent and a required return on assets of 11 per cent. Based on MM Proposition II with no taxes, what is the firm\'s debt-equity ratio?',
                'answer' => 'B',
                'explanation' => 'Rearranging MM Proposition II gives the debt-equity ratio as the cost of equity less the return on assets, divided by the return on assets less the cost of debt. Substituting the figures gives (13.56 minus 11) divided by (11 minus 7), which is 2.56 divided by 4, giving a debt-equity ratio of 0.64.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '0.60', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '0.64', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '0.72', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '0.75', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => '0.80', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The Backwoods Lumber Co. has a debt-equity ratio of 0.80, a required return on assets of 12 per cent and a cost of equity of 15.68 per cent. Based on MM Proposition II with no taxes, what is the pre-tax cost of debt?',
                'answer' => 'D',
                'explanation' => 'Rearranging MM Proposition II, the pre-tax cost of debt equals the return on assets less the excess of the cost of equity over the return on assets divided by the debt-equity ratio. Substituting the figures gives 12 per cent minus (15.68 minus 12) divided by 0.80, which is 12 per cent minus 4.60 per cent, giving a pre-tax cost of debt of 7.40 per cent.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '6.76%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '7.00%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '7.25%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '7.40%', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => '7.50%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The Winter Wear Company has expected EBIT of $2,100, an unlevered cost of capital of 14 per cent and a tax rate of 34 per cent. It also has $2,800 of debt carrying a 7 per cent coupon, sold at par value. What is the value of the firm?',
                'answer' => 'B',
                'explanation' => 'The unlevered value is EBIT after tax divided by the unlevered cost of capital, so 2,100 multiplied by (1 minus 0.34) divided by 0.14 gives $9,900. Because the debt is permanent and sold at par, the value of the interest tax shield equals the tax rate times the debt, so 0.34 multiplied by $2,800 gives $952. The levered firm value is therefore $9,900 plus $952, which is $10,852.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$9,900', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$10,852', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '$11,748', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$12,054', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => '$12,700', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => "Gail's Dance Studio is an all-equity firm with 80,000 shares outstanding at a market price of $42 a share. The current cost of equity is 12 per cent and the tax rate is 34 per cent. Gail is considering adding $1 million of debt with an 8 per cent coupon, sold at par value. What is the levered value of the equity?",
                'answer' => 'B',
                'explanation' => 'The unlevered equity value is 80,000 shares multiplied by $42, giving $3.36 million. Because the debt is permanent and at par, the interest tax shield is worth the tax rate times the debt, which is 0.34 multiplied by $1 million, or $340,000. The levered firm value is therefore $3.70 million, and deducting the $1 million of debt leaves a levered equity value of $2.70 million.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$2.4 million', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$2.7 million', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '$3.3 million', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$3.7 million', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => '$3.9 million', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The Montana Hills Co. has expected EBIT of $8,100, an unlevered cost of capital of 11 per cent, and debt with both a book and face value of $12,000 bearing an 8 per cent annual coupon. The tax rate is 34 per cent. What is the value of the firm?',
                'answer' => 'C',
                'explanation' => 'The unlevered value is EBIT after tax divided by the unlevered cost of capital, so 8,100 multiplied by 0.66 divided by 0.11 gives $48,600. Because the debt is permanent and at par, the interest tax shield is worth the tax rate times the debt, which is 0.34 multiplied by $12,000, or $4,080. The levered firm value is therefore $48,600 plus $4,080, which is $52,680.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$48,600', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$50,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$52,680', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '$56,667', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => '$60,600', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => "Scott's Leisure Time Sports is an unlevered firm with after-tax net income of $86,000. The unlevered cost of capital is 10 per cent and the tax rate is 34 per cent. What is the value of this firm?",
                'answer' => 'C',
                'explanation' => 'Because the firm is unlevered, its after-tax net income represents a perpetual after-tax cash flow available to capital providers. Capitalising that flow at the unlevered cost of capital gives $86,000 divided by 0.10, which is $860,000. The tax rate requires no separate adjustment because the income figure is already stated after tax.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$567,600', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$781,818', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$860,000', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '$946,000', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => '$1,152,400', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An unlevered firm has a cost of capital of 14 per cent and EBIT of $150,000. A levered firm with the same operations and assets has debt with both a book value and a face value of $700,000 bearing a 7 per cent annual coupon. The applicable tax rate is 35 per cent. What is the value of the levered firm?',
                'answer' => 'C',
                'explanation' => 'The unlevered value is EBIT after tax divided by the unlevered cost of capital, so 150,000 multiplied by 0.65 divided by 0.14 gives approximately $696,429. Because the debt is permanent and at par, the interest tax shield is worth the tax rate times the debt, which is 0.35 multiplied by $700,000, or $245,000. The levered firm value is therefore about $696,429 plus $245,000, which is approximately $941,429.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$696,429', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$907,679', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$941,429', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '$1,184,929', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => '$1,396,429', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Accounts payable is considered as:',
                'answer' => 'B',
                'explanation' => 'Accounts payable arises automatically from ordinary purchases made on credit, without any separate negotiation. It is therefore classified as a spontaneous source of unsecured short-term financing, because it grows naturally with the firm\'s operating activity and is normally unsecured.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Permanent sources of financing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Spontaneous sources of unsecured short-term financing', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Secured sources of short-term financing', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Current assets', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Jones Company owes its suppliers $200,000 on credit terms of 3/10 net 30, but does not have the cash to pay within the discount period. Jones can borrow $200,000 at an annual rate of 40 per cent. Should Jones borrow the money to pay its accounts payable?',
                'answer' => 'A',
                'explanation' => 'The cost of forgoing the discount is 3 divided by 97, multiplied by 360 divided by 20, which gives approximately 55.67 per cent. Because this cost is greater than the 40 per cent borrowing rate, borrowing to take the discount is cheaper than forgoing it, so Jones should borrow the money and pay within the discount period.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Yes, the effective cost of forgoing the discount is greater than 40%', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'No, additional borrowing will cost more in interest than the discount is worth', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'No, the effective cost of forgoing the discount is less than 40%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It does not matter because the present value of the cost of borrowing is exactly equal to the amount of the discount for paying within 10 days', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'As an accounts payable manager, which of the following credit terms carries the lowest annualised cost of forgoing the cash discount?',
                'answer' => 'E',
                'explanation' => 'The annualised cost of forgoing each discount is the discount divided by the amount paid in full, multiplied by 360 divided by the number of additional days the firm would have to wait. For 1/15 net 90 this is 1/99 multiplied by 360/75, which is approximately 4.85 per cent, the lowest of the five options and therefore the most attractive set of terms.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '1/10 net 45', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '2/10 net 60', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '1/10 net 30', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '2/10 net 90', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => '1/15 net 90', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Permanent sources of financing include all of the following EXCEPT:',
                'answer' => 'B',
                'explanation' => 'Commercial paper is an unsecured promissory note with a maturity of generally one year or less, so it is a short-term source of financing. Corporate bonds, common stock, preferred stock and retained earnings are long-term or permanent sources that do not require periodic refinancing.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Corporate bonds', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Commercial paper', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Common stock', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Preferred stock', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'Retained earnings', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A toy manufacturer following the hedging principle will generally finance a seasonal inventory build-up prior to the Christmas season with:',
                'answer' => 'C',
                'explanation' => 'The hedging principle states that permanent current assets, which are held throughout the year, should be financed with permanent sources, while temporary or seasonal current assets should be matched with temporary financing. A seasonal pre-Christmas inventory build-up is temporary, so it should be financed with trade credit or another short-term source such as a line of credit.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Issuing new common equity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Selling old equipment', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Trade credit', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Issuing long-term bonds', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'Borrowing a long-term bank loan', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following actions would increase a firm\'s liquidity?',
                'answer' => 'D',
                'explanation' => 'Issuing bonds and holding the proceeds in the cash account raises current assets without increasing current liabilities, so the firm\'s current position improves. The other actions either exchange a liquid asset for an illiquid one, as when collecting receivables to buy bonds or selling stock to buy machinery, or reduce long-term financing without adding current assets.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Selling stock and buying machinery', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Selling machinery and using proceeds to retire bonds', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Collecting accounts receivable and buying corporate bonds', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Issuing bonds and holding proceeds in the cash account', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'According to the hedging principle, which of the following assets should be financed with permanent sources of financing?',
                'answer' => 'C',
                'explanation' => 'Permanent current assets are those maintained at a relatively stable level throughout the year, and they should be financed with permanent capital such as equity or long-term debt. Seasonal expansions of inventory and seasonal increases in accounts receivable are temporary and should instead be financed with temporary sources.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Seasonal expansions of inventory', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Seasonal increases in accounts receivable', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Levels of inventory and accounts receivable the firm maintains throughout the year', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A company that forgoes the discount when credit terms are 2/15 net 60 because of insufficient cash flow would be better off borrowing funds and taking the discount if it could borrow at any rate:',
                'answer' => 'A',
                'explanation' => 'The annualised cost of forgoing the discount is 2 divided by 98, multiplied by 360 divided by 45, which gives approximately 16.33 per cent. The company should therefore borrow at any rate below 16.33 per cent and take the discount, since the cost of forgoing the discount would then exceed the borrowing cost.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Less than 16.33%', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Less than 17.99%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Less than 23.38%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Less than 28.50%', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Boeing Corp. buys on 2/10 net 30 days. Assuming a 360-day year, what is the annualised cost of interest if Boeing does not take advantage of the trade discount offered?',
                'answer' => 'D',
                'explanation' => 'The cost of forgoing the discount is the 2 per cent discount divided by 98, multiplied by 360 divided by the 20 additional days the firm would have to wait. That gives 2/98 multiplied by 360/20, which is approximately 36.73 per cent, and this is the annualised cost of choosing not to take the trade discount.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '2.00%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '72.32%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '48.12%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '36.73%', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If the EOQ is 360 units, order costs are $5 per order and carrying costs are $0.20 per unit, what is the annual usage in units?',
                'answer' => 'B',
                'explanation' => 'Squaring the economic order quantity formula and rearranging gives annual demand as the EOQ squared multiplied by the holding cost, divided by twice the ordering cost. Substituting the figures gives 360 squared multiplied by 0.20, divided by twice 5, which is 129,600 multiplied by 0.20 divided by 10, giving annual usage of 2,592 units.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '129,600 units', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '2,592 units', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '25,920 units', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '18,720 units', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Costs of carrying insufficient inventory include all of the following EXCEPT:',
                'answer' => 'C',
                'explanation' => 'Insufficient inventory leads to lost sales, customer dissatisfaction and stock-outs, and in production settings it can force work stoppages that lead to worker layoffs. Obsolescence is instead a cost of carrying excessive inventory, because items held too long become outdated or deteriorate, so it is the exception.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Lost sales', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Customer disappointment', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Obsolescence of inventory', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Possible worker layoffs', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'All of these', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Increasing the credit period from 30 to 60 days, in response to a similar action taken by all competitors, would likely result in:',
                'answer' => 'C',
                'explanation' => 'Extending the credit period gives customers more time to pay, so the firm\'s average collection period necessarily increases. The effects on sales, bad debt losses and firm value depend on how customers respond, on the cost of the funds tied up in receivables and on the marginal benefit of incremental sales, so none of those outcomes is guaranteed.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A decrease in bad debt losses', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'An increase in sales', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'An increase in the average collection period', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'An increase in firm value', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'All of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The inventory management technique that involves receiving a required inventory item at the exact time it is needed is termed:',
                'answer' => 'B',
                'explanation' => 'The Just-in-Time system aims to have inventory delivered or available close to the time it is needed for production or sale, thereby minimising the holding cost of inventory. The ABC system classifies items by value, the material requirements planning system schedules production from a bill of materials, and the EOQ model determines the optimal order quantity.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'ABC system', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Just-in-time system', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'MRP system', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'EOQ model', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'You join a medium-sized manufacturer and observe that several inventory items make up a small percentage of the overall physical inventory but represent a large percentage of the inventory value. Which inventory management technique would you suggest?',
                'answer' => 'A',
                'explanation' => 'The ABC system classifies inventory by importance and value, assigning the highest control to items that represent a small proportion of units but a large proportion of total value. Those items are classified as A items and receive tighter control and more frequent review, so the ABC system is the appropriate technique here.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'ABC system', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Just-in-time system', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'MRP system', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'EOQ model', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'LMN Medical Supply maintains an average inventory of 2,000 medical kits, with an estimated carrying cost of $1 per kit per year. The firm orders 4,000 kits in each quarter and the ordering cost is $80 per order. What will LMN\'s total carrying costs be if the firm switches to the EOQ method?',
                'answer' => 'A',
                'explanation' => 'Annual demand is 4,000 kits in each of four quarters, giving 16,000 units. The economic order quantity is the square root of twice demand times ordering cost divided by holding cost, which is the square root of 2 times 16,000 times 80 divided by 1, or 1,600 units. Average inventory is then half the order quantity, or 800 units, and at $1 per kit the total carrying cost is $800.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$800', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '$1,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$2,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$1,600', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Big Toys, Inc. has a 34-day inventory period and a 23-day receivables period. The company purchases the toys it sells from a manufacturer under a 45-day payment arrangement. What is the cash conversion cycle, in days?',
                'answer' => 'C',
                'explanation' => 'The cash conversion cycle is the inventory period plus the receivables period less the payables period, so 34 days plus 23 days less 45 days gives 12 days. This means the firm must finance twelve days of operations before it collects cash from its customers.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '23 days', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '102 days', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '12 days', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In monitoring collection policy, the firm should look at all of the following EXCEPT:',
                'answer' => 'E',
                'explanation' => 'All of the listed measures provide useful information about receivables management. The average collection period indicates how quickly receivables are converted into cash, the ratio of bad debts to credit sales indicates collection quality, the ageing schedule shows which balances are overdue, and the credit standard defines the terms offered. None of them is an exception.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Average collection period', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Ratio of bad debts to credit sales', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Aging of accounts receivable', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Credit standard', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one of the following is true regarding cash management?',
                'answer' => 'D',
                'explanation' => 'The objective of cash management is to hold only as much cash as the firm needs to operate efficiently while avoiding unnecessary idle balances. Holding cash provides liquidity, but it also carries an opportunity cost equal to the interest income forgone on the outstanding balance. All three statements are therefore correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The basic objective in cash management is to keep the investment in cash as low as possible while still operating efficiently and effectively', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The benefit of holding cash is the liquidity it gives to the firm', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The cost of holding cash is the interest income that has not been earned on the outstanding balance of cash', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following measures the length of time that it takes from the firm paying its suppliers for inventory until it collects the cash from customers?',
                'answer' => 'C',
                'explanation' => 'The cash conversion cycle measures the period between the firm\'s cash payment to suppliers and its subsequent collection of cash from customers, and it is calculated as the inventory period plus the receivables period less the payables period. The operating cycle measures only the inventory and receivables periods and does not net off supplier credit.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Operating cycle', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Inventory period', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Cash conversion cycle', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Accounts receivable period', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Commercial paper may best be defined as:',
                'answer' => 'B',
                'explanation' => 'Commercial paper is an unsecured promissory note issued by large financially strong corporations to obtain short-term financing, generally with a maturity of one year or less. Treasury bills are an obligation of the government, long-term corporate bonds are a different instrument, and the debt obligations of chartered banks are deposits rather than issued paper.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A short-term obligation of the government issued to commercial investors', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Short-term unsecured promissory notes issued by large corporations', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Long-term debt securities issued by large corporations', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The debt obligations of chartered banks', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The "bird-in-the-hand" dividend theory suggests that:',
                'answer' => 'B',
                'explanation' => 'The bird-in-the-hand theory, associated with Gordon and Lintner, argues that investors may value certain current dividends more highly than uncertain future capital gains, because the dividend is known while future value depends on expectations. On this view a higher payout can reduce perceived uncertainty and support a higher share price. The claim that shareholders can reinvest the dividend at a higher return belongs to the residual theory instead.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'High dividends increase stock value because shareholders believe they can earn a higher return than the company', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'High dividends increase stock value because shareholders are more certain of the dividend yield than of potential future capital gains', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'High dividends increase stock value because capital markets are inefficient, and dividends are the only sure way to get money from an equity investment', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'High dividends decrease stock value because dividend payments take money out of the corporate "nest" and reduce the ability of the corporation to function effectively', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
        ];

        $order = 1;
        DB::beginTransaction();
        try {
            foreach ($questions as $q) {
                $questionId = DB::table('questions')->insertGetId([
                    'question_text' => $q['question_text'],
                    'question_type' => 'mcq',
                    'answer' => $q['answer'],
                    'explanation' => $q['explanation'],
                    'bloom_level' => $q['bloom_level'],
                    'approved' => 1,
                    'points' => 1,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $opt) {
                    DB::table('question_options')->insert([
                        'question_id' => $questionId,
                        'option_label' => $opt['option_label'],
                        'option_text' => $opt['option_text'],
                        'is_correct' => $opt['is_correct'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('exam_questions')->insert([
                    'exam_id' => $examId,
                    'question_id' => $questionId,
                    'order_number' => $order,
                    'points' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $order++;
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        $this->command->info('Financial Management: Capital Structure and Financing seeded successfully with '.($order - 1).' questions.');
    }
}

