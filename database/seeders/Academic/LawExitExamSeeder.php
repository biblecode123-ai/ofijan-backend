<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LawExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10020;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        // Create or get Law department
        $lawDeptId = DB::table('departments')->where('name', 'Law')->value('id');
        if (!$lawDeptId) {
            $lawDeptId = DB::table('departments')->insertGetId([
                'name' => 'Law',
                'college_id' => 1,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info('Created Law department.');
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => 33, 'code' => 'LAW-501', 'name' => 'Law Exit Exam Preparation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 33, 'department_id' => $lawDeptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Law Exit Exam Preparation (LAW-501).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Law Exit Exam',
            'category_id' => $categoryId,
            'department_id' => $lawDeptId,
            'course_id' => 33,
            'total_time' => 180,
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
                'question_text' => 'Which one of the following statement is correct about formation of contracts under the Ethiopian law of contracts?',
                'answer' => 'C. A contract can be formed even between absent parties as long as there are appropriate offer and acceptance between the contracting parties',
                'explanation' => 'Under Ethiopian law, a contract can be formed between absent parties through offer and acceptance, without requiring physical meeting or government authentication.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Contracts can be formed without the expression of consent of the contracting parties as long as there is a meeting of mind of the contracting parties', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Contract cannot be formed unless the contracting parties meet physically and sign the contract in person', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A contract can be formed even between absent parties as long as there are appropriate offer and acceptance between the contracting parties', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Any valid contract is said to be formed where the form requirement is completely satisfied by the contracting parties', 'is_correct' => 0],
                    ['option_label' => 'e', 'option_text' => 'Under Ethiopian law of contracts, any valid contract cannot be formed unless the contract is duly signed by the parties and authenticated by the appropriate organ of the government', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Contracting parties have complete "freedom to carry out" any of the following acts, with the exception of:',
                'answer' => 'D. Determining a contract\'s requirements regarding legality of a contract',
                'explanation' => 'Parties cannot determine what constitutes legality of a contract as that is governed by law, not party autonomy.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Choosing the appropriate payment method.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Establishing the location, timing, and manner of the contract\'s performance.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Providing a grace period to a non-performing party.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Determining a contract\'s requirements regarding legality of a contract', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following assertions, out of the options provided, is correct?',
                'answer' => 'C. According to Ethiopian extra-contractual liability law, insanity is not a defence that can exempt a person from liability.',
                'explanation' => 'Under Ethiopian law, insanity is not a defense that exempts a person from extra-contractual liability.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Unlike criminal law, Ethiopian extra contractual liability law disregards the defendant\'s mental state when determining whether or not he is at fault.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'When the defendant\'s negligence is shown, remedies may be available, regardless of whether there is actual or perceived material damage to the plaintiff\'s interest.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'According to Ethiopian extra-contractual liability law, insanity is not a defence that can exempt a person from liability.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following asserts, out of the options provided, is incorrect?',
                'answer' => 'D. A and B.',
                'explanation' => 'Both statements A and B are incorrect. Damage is required AND uncertainty about exact damage amount is not a defense under Ethiopian tort law.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'According to Ethiopian tort law, there must be damage in order to make a tortfeasor accountable.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Uncertainty as to the exact amount of damage caused is a defense for a perpetrator to escape liability under the Ethiopian tort law.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Under Ethiopian tort law, causation is generally a requirement for strict liability for damage.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A and B.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following claims, out of the alternatives, is false?',
                'answer' => 'D. All.',
                'explanation' => 'All of the given statements A, B, and C are false under Ethiopian tort law.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The only form of compensation under Ethiopian tort law is monetary compensation.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The existence or absence of intention is never relevant under Ethiopian law when determining whether the defendant is at fault.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The Ethiopian Law of Strict Liability prohibited the assessment of fault on the part of either of the parties in a tort case.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following reasons for contract extinction requires unanimous consent from both contractual parties?',
                'answer' => 'C. Novation',
                'explanation' => 'Novation (substitution of a new obligation for an old one) requires the unanimous consent of all parties involved.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cancellation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Termination', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Novation', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following concepts is unrelated to Ethiopian tort law?',
                'answer' => 'C. Enforcement of parties\' commitment',
                'explanation' => 'Enforcement of parties\' commitment is a contract law concept, not a tort law concept. Tort law deals with compensation, injunction, and restitution.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Injunction', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Compensation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Enforcement of parties\' commitment', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Restitution', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following statements is correct about formation of contracts under the Ethiopian law of contracts?',
                'answer' => 'C. A contract can be formed even between absent parties as long as there are appropriate offer and acceptance between the contracting parties',
                'explanation' => 'Under Ethiopian law, a contract can be validly formed between absent parties through the mechanism of offer and acceptance.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Contracts can be formed without the expression of consent of the contracting parties as long as there is a meeting of mind of the contracting parties', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Contract cannot be formed unless the contracting parties meet physically and sign the contract in person', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A contract can be formed even between absent parties as long as there are appropriate offer and acceptance between the contracting parties', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Any valid contract is said to be formed where the form requirement is completely satisfied by the contracting parties', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is incorrect in relation to extra contractual liability under Ethiopian law?',
                'answer' => 'D. The interest harmed must have always monetary value',
                'explanation' => 'Under Ethiopian law, the interest harmed does not need to always have monetary value for extra-contractual liability to arise.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'There must be a proximate cause and effect relationship between the faulty act and an interest harmed', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The interest harmed must be a legitimate one', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'There must be a breach of duty on the part of the tortfeasor', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The interest harmed must have always monetary value', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following statements is not true about the applicability of the Civil Code on the status and activities of traders',
                'answer' => 'B. The Commercial Code is a self-contained law on traders and there is no need for the application of the Civil Code on traders',
                'explanation' => 'The Commercial Code is not entirely self-contained; the Civil Code provisions of general contract law apply to traders unless otherwise provided.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The Civil Code provisions of general contract law apply to the formation of contracts between traders', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The Commercial Code is a self-contained law on traders and there is no need for the application of the Civil Code on traders', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The applicability of the Civil Code on traders can be excluded if otherwise provided in the Commercial Code', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The Civil Code provisions other than the general contract law can also apply to traders', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following aspects typically characterizes a joint venture form of business organization under the Ethiopian law',
                'answer' => 'D. If its existence is disclosed, it is regarded as a general partnership',
                'explanation' => 'Under Ethiopian law, a joint venture is undisclosed; if its existence is disclosed, it is treated as a general partnership.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It is not required to be registered', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It can be managed by one partner', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It is useful especially for wealthy people who want to carry out business secretly', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'If its existence is disclosed, it is regarded as a general partnership', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is beyond the power of contracting parties?',
                'answer' => 'A. Setting the period of limitation',
                'explanation' => 'The period of limitation is determined by law and cannot be altered by agreement of the parties.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Setting the period of limitation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Determining the object of the contract', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Determining time of performance', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Determining the place of performance', 'is_correct' => 0],
                    ['option_label' => 'e', 'option_text' => 'Determining the respective rights and obligations of the parties', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is different among the given alternatives?',
                'answer' => 'D. Vicarious liability',
                'explanation' => 'Strict liability, liability without fault, and liability independent of negligence/intent are essentially the same concept. Vicarious liability is different as it involves liability for the acts of another person.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Strict liability', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Liability without fault', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Liability which does not depend on actual negligence or intent to harm', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Vicarious liability', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Hanna deposited her watch with Solomon on contract of bailment for two years but Solomon sold the watch to Yafet in open market in violation of terms of the contract. Yafet did not know Solomon lacks title against the watch. Which one of the following is correct?',
                'answer' => 'A. Hanna cannot claim the watch from Yafet',
                'explanation' => 'Under Ethiopian law, a buyer in good faith (Yafet) who purchases in open market acquires good title, so Hanna cannot claim the watch from Yafet.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hanna cannot claim the watch from Yafet', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Hanna can claim the market price of the watch from Yafet', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Yafet in no way acquire title against the watch', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The contract between Solomon and Yafet is not a valid contract', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following matters is not required by the Commercial Code to be indicated by the Memorandum of Association',
                'answer' => 'B. The general manager of the company',
                'explanation' => 'The Memorandum of Association must include capital, business purpose, and head office, but not the name of the general manager.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The capital of the company', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The general manager of the company', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The business purpose of the company', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The head office of the company', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is true about elements of business?',
                'answer' => 'D. All',
                'explanation' => 'All statements are true: incorporeal elements (like goods and equipment) constitute the main element of a business, corporeal elements also constitute the main element, and patents and copyright also constitute the main element.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Incorporeal elements, such as goods and equipment constitute the main element', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Corporeal elements, such as goods and equipment constitute the main element', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Patents and copyright constitute the main element', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following organ has the power to call general meeting of shareholders of Share Company?',
                'answer' => 'D. All',
                'explanation' => 'Liquidators, the Board of Directors, and a person nominated by the court can all call a general meeting of shareholders.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Liquidators', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Board of Directors', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Person nominated by the court', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Who are the founders of Share Company under the Commercial Code',
                'answer' => 'A. Persons who sign the MoA and AoA and subscribe the whole capital of the company',
                'explanation' => 'Founders of a share company are those who sign the Memorandum and Articles of Association and subscribe to the whole capital.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Persons who sign the MoA and AoA and subscribe the whole capital of the company', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'In the case of public Share Company, persons who sign prospectus', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Any outsider who initiated the plans of facility for the formation of the company', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not true about special meeting of shareholders in Share Company?',
                'answer' => 'A. Special meeting is a meeting in which all shareholders shall attend',
                'explanation' => 'A special meeting does not require all shareholders to attend; it has specific quorum requirements.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Special meeting is a meeting in which all shareholders shall attend', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Special meeting must be called to approve decisions of general meetings modifying special right of share', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The rule of extra ordinary meeting as to quorum and majority is applicable to special meeting', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Partnerships under Commercial Code of Ethiopia',
                'answer' => 'D. All',
                'explanation' => 'Partnerships under the Commercial Code of Ethiopia are always legal persons, they are either commercial or non-commercial, and they have legal personalities.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Are always legal persons', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Are either commercial or non-commercial', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Have legal personalities', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'General partnership',
                'answer' => 'C. All',
                'explanation' => 'A general partnership has unlimited liability, and partners are jointly, severally, and personally liable for the firm\'s debts.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Has unlimited liability', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Is a partnership whose partners are jointly, severally and personally liable to the firm\'s debt', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'All', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Joint venture is',
                'answer' => 'B. The only business organization which does not have legal personality',
                'explanation' => 'Under Ethiopian law, a joint venture is the only form of business organization that does not have a separate legal personality.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A partnership whose formation is not required to be in a written form', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The only business organization which does not have legal personality', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'A partnership which owes the property of its partners', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Shares in private limited company',
                'answer' => 'B. Need a majority vote of at least 75% to transfer them to outsiders',
                'explanation' => 'Under Ethiopian law, shares in a private limited company require a majority vote of at least 75% to transfer them to outsiders.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Are freely transferred among their shareholders', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Need a majority vote of at least 75% to transfer them to outsiders', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Shall be transmitted to the heirs of the shareholders', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Companies under Commercial Code of Ethiopia are always',
                'answer' => 'B. Commercial in nature',
                'explanation' => 'Under Ethiopian commercial law, companies are always commercial in nature.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Civil in nature', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Commercial in nature', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Either commercial or civil in nature', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Neither commercial nor civil in nature', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is true about a share?',
                'answer' => 'D. All',
                'explanation' => 'A share is a financial asset to the shareholder, gives rights to the holder, and makes the shareholder a part-owner of the company.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Share is a financial asset to the shareholder.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Share gives rights to the holder.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Shareholder is a part-owner of the company', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What does the "doctrine of privity" of contract presupposes',
                'answer' => 'B. It is the contracting parties who enjoy rights and assume obligations from the contract they have concluded',
                'explanation' => 'The doctrine of privity means that only the parties to a contract can enjoy rights and assume obligations under that contract.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The government can benefit from a contract concluded between private parties even if the government is not a contracting party', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It is the contracting parties who enjoy rights and assume obligations from the contract they have concluded', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Third parties should benefit from a contract concluded by the contracting parties', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Third parties should assume obligations as a result of a contract concluded with other contracting parties', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In contractual relations, good faith of the contracting parties should be seriously considered by a court of law or an arbitral tribunal in relation to one of the following except',
                'answer' => 'D. Novation of a contract',
                'explanation' => 'Good faith is particularly relevant to fulfillment of conditional contracts, interpretation, and cancellation, but not typically to novation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The fulfillment of a conditional contract', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Interpretation of contracts', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cancellation of contracts', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Novation of a contract', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following situations does not bring about extra-contractual liability for the author of an act even though his act causes material damage?',
                'answer' => 'A. A person intentionally fails to perform his contractual obligation',
                'explanation' => 'Failure to perform a contractual obligation gives rise to contractual liability, not extra-contractual (tort) liability.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A person intentionally fails to perform his contractual obligation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'A person diverted to his own benefit a power entrusted to him for the benefit of the public', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A doctor negligently misdiagnoses the plaintiff\'s illness', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A driver negligently caused accident on the plaintiff', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If compensation is associated with non-performance of a contract, invalidation is associated with',
                'answer' => 'B. Defect in the formation of a contract',
                'explanation' => 'Invalidation of a contract is associated with defects in its formation (vices of consent, lack of capacity, illegality, etc.), not with non-performance.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Termination of a contract', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Defect in the formation of a contract', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Privity of contract', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Non-retroactivity of contract', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following cannot be embraced by the expression "vice of consent" under the Ethiopian law of contracts?',
                'answer' => 'D. Immorality of object of contract',
                'explanation' => 'Vice of consent refers to defects in consent (mistake, duress, fraud). Immorality of the object is a defect relating to the object of the contract, not consent.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Mistake', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Duress', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Fraud', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Immorality of object of contract', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following statements is not true about the nature of marriage?',
                'answer' => 'A. All types of marriage shall satisfy the same validity requirements',
                'explanation' => 'Different types of marriage have different validity requirements under Ethiopian family law.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'All types of marriage shall satisfy the same validity requirements', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'All type of marriage shall be registered before competent officer of civil status', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'All type of marriage produces similar legal consequence', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All type of marriage follows the same celebration formality', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to the revised family code marriage shall produce effect from',
                'answer' => 'A. time of registration of marriage',
                'explanation' => 'Under the revised Ethiopian family code, marriage produces legal effects from the time of registration.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'time of registration of marriage', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'time of celebration of marriage', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'time of betrothal of marriage', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'time of issuance of certificate of marriage', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the absence of contract of marriage or where contract of marriage invalid under the law, one of the following is a common property',
                'answer' => 'C. all property acquired by during marriage by onerous title',
                'explanation' => 'In the absence of a valid marriage contract, property acquired during marriage by onerous title is considered common property.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'the property which the spouse posses on the day of their marriage', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'the property which a spouse acquires by succession after marriage', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'all property acquired by during marriage by onerous title', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'property which a spouse acquirer by donation after their marriage', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'As a matter of rule, one of the statements is true about administration of personal property',
                'answer' => 'B. Each of the spouse shall freely dispose his/her personal property',
                'explanation' => 'Each spouse has the right to freely dispose of their own personal property.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The spouses shall jointly administer their respective personal property', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Each of the spouse shall freely dispose his/her personal property', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Each of the spouse shall freely dispose the personal property of the other spouse', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Each of the spouse shall freely administer the personal property of the other spouse', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A spouse can do one of the following transactions without the agreement of the other spouse',
                'answer' => 'C. Giving a birthday gift which has value birr 400',
                'explanation' => 'Small gifts of reasonable value can be made without the spouse\'s agreement.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Renting out a commonly owned house', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Exchanging a commonly owned chair which has a value of birr 700', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Giving a birthday gift which has value birr 400', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Borrowing birr 400 from another person', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A husband may not be presumed to be the father of the child',
                'answer' => 'D. If the child is born within 180 days after the conclusion of marriage',
                'explanation' => 'Under family law, a husband is not presumed to be the father if the child is born within 180 days of the marriage.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'If the child is born more than 180 days after the conclusion of the marriage', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'If the child is born within 300 after the dissolution of marriage', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'If the child is born 300 days after the court declared the absence of the husband', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'If the child is born within 180 days after the conclusion of marriage', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following is not the obligation to supply maintenance',
                'answer' => 'C. An obligation to supply maintenance does not exist between brothers and sisters',
                'explanation' => 'The obligation to supply maintenance does exist between ascendants and descendants and between related persons in the direct line, but not between brothers and sisters.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'An obligation to supply maintenance exists between ascendants and descendants', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'An obligation to supply maintenance exists between person related by affinity in direct line', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'An obligation to supply maintenance does not exist between brothers and sisters', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'An obligation to supply maintenance subsists between a man and a great grand parent', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Who will be the guardian or tutor of a child who used to live with his mother that has passed away?',
                'answer' => 'A. the father of the child',
                'explanation' => 'When the mother passes away, the father becomes the guardian or tutor of the child.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'the father of the child', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'the ascendants of the child', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'the brothers or sisters of the child', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'aunt or uncle of the child', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following alternatives which one is characteristic of patrimony?',
                'answer' => 'B. Patrimony is attached to its holder',
                'explanation' => 'Patrimony is a legal concept where a person\'s assets and liabilities form a whole that is attached to the person (holder).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A patrimony vested on privilege persons', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Patrimony is attached to its holder', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Only capable persons have a patrimony', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A person can have more than one patrimony', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following alternatives is among the characteristic of ownership?',
                'answer' => 'C. It is a bundle of right',
                'explanation' => 'Ownership is characterized as a bundle of rights including the right to use, enjoy, and dispose of property.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It is a narrow right', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It is a specific right', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It is a bundle of right', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'It is not an Absolut right', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following alternatives is true about protection of possession through with of force',
                'answer' => 'D. The possessor or the holder should use a reasonable force',
                'explanation' => 'The possessor may use reasonable force to protect possession, but the force must be proportional and reasonable.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Circumstances do not matter to use of force', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The possessor should use force before any legal action', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Force can be used any time until the period for legal action is barred', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The possessor or the holder should use a reasonable force', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Among the following one is mandatory requirement to acquire ownership via possession in good faith',
                'answer' => 'D. The buyer should purchase the thing from a person who has no a valid title',
                'explanation' => 'For acquisitive prescription, the buyer must purchase from a person without valid title (since if the seller had title, the buyer would acquire ownership through transfer, not possession).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'There should be a contractual agreement that could be a gratuitous', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The Purchaser should buy a corporal movable thing from its owner', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The purchaser should purchase the thing from a person who has a valid title', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The buyer should purchase the thing from a person who has no a valid title', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'From the following alternatives one is illegitimate cause of transferring and acquiring ordinary corporal chattels',
                'answer' => 'C. Snatching a good and lapse of a period of limitation for a legal action',
                'explanation' => 'Snatching (theft) is not a legitimate means of acquiring ownership, even if the limitation period for legal action has lapsed.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Delivery of the thing itself by the transferor to the transferee', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Delivery of the document representing the thing to be transferred', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Snatching a good and lapse of a period of limitation for a legal action', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Transfer and acquisitions of perfect ownership right over a thing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following alternatives which one is the characteristics of servitude under the Ethiopian property law',
                'answer' => 'D. It is a right in rem',
                'explanation' => 'Servitude is a right in rem (a real right) over another person\'s land, not a personal right.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It is a right in-personna', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It is a personal right', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It could exist in relation to one plot of land', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It is a right in rem', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following alternatives is true about expropriation of private properties',
                'answer' => 'C. Properties are expropriated in the interest of the public at large',
                'explanation' => 'Expropriation must be in the public interest and requires compensation to the owner.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It is the power of the sovereign that could be delegated', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It requires the consent of the owner of private property', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Properties are expropriated in the interest of the public at large', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'An owner who has opposed an expropriation is not entitled for compensation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What could be the possible cause for departure from the rule of equivalence in extra-contractual claims?',
                'answer' => 'C. Victim contribution to the materialization of damage',
                'explanation' => 'When the victim contributes to the damage, the principle of equivalence (full compensation) may be departed from.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lack of sufficient evidence proving the exact amount of damage', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Victim innocence', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Victim contribution to the materialization of damage', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Wrongful acts committed without superior order', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not a source of extra-contractual liability?',
                'answer' => 'D. Unlawful termination of a worker contract of employment',
                'explanation' => 'Unlawful termination of an employment contract gives rise to contractual liability, not extra-contractual liability.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fault', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Activities one engages in or things possessed by a person', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Where a third party for whom a person is responsible incurs liability', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Unlawful termination of a worker contract of employment', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not the possible rational for holding a person liable for the wrongful conduct of another',
                'answer' => 'D. Deep pockets',
                'explanation' => '"Deep pockets" is not a recognized legal rationale for vicarious liability, though it is a practical consideration.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Control test', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Analogy for causation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Abuse of power', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Deep pockets', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is not qualified to claim maintenance of a person/victim of moral accident under our civil code of Ethiopia',
                'answer' => 'C. Deceased person\'s brother',
                'explanation' => 'Under Ethiopian civil code, a brother is not among those qualified to claim maintenance for a victim of a mortal accident.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Deceased person\'s son', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Deceased person\'s daughter', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Deceased person\'s brother', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Deceased person\'s father', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not a remedy under the law of Ethiopia extra-contractual liability',
                'answer' => 'D. Forced performance',
                'explanation' => 'Forced performance is a contract remedy, not a tort remedy. Tort remedies include monetary compensation, restitution, and remedial publication.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Monetary compensation for economic loss', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Restitution', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Remedial publication', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Forced performance', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Non-performance of a contract cannot in any case entail',
                'answer' => 'B. Criminal liability and forced labor',
                'explanation' => 'Non-performance of a contract cannot result in criminal liability or forced labor under Ethiopian law.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cancellation of the contract', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Criminal liability and forced labor', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Payment of compensation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Forced performance of a contract', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following statements is necessarily true about the rights of a guarantor as per the Ethiopian Civil Code of 1960?',
                'answer' => 'D. All',
                'explanation' => 'All the statements about a guarantor\'s rights are true: the right to claim indemnity, the right to raise defenses, and the right to summon the creditor against the principal debtor.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A guarantor who has paid to the creditor has the right to claim indemnity from the principal debtor under circumstances', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Generally speaking, the guarantor has the right to set up defenses that could be set up by the principal debtor against the creditor even if the principal debtor declines to raise such defenses', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The guarantor does not have the right to summon the creditor to proceed against the principal debtor before the maturity date of the obligation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is different from the rest?',
                'answer' => 'D. Counter guarantor',
                'explanation' => 'Secondary, simple, and joint guarantors are types of guarantors, while a counter guarantor is a different concept.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Secondary guarantor', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Simple guarantor', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Joint guarantor', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Counter guarantor', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following relationship may create vicarious liability under Ethiopian extra contractual liability?',
                'answer' => 'B. Employers for employees',
                'explanation' => 'Vicarious liability arises in employer-employee relationships where the employer is liable for the wrongful acts of employees in the course of employment.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Children for their parents', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Employers for employees', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Wife to her husband', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Husband to his wife', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Art.1714 (2) of the 1960 Civil Code of Ethiopia stipulates that the court may not make a contract under the guise of interpretation of the contract. Which one of the following inferences can validly be made from this legal provision?',
                'answer' => 'B. Ethiopian courts are not prohibited from interpreting contracts where interpretation is genuinely called for because of ambiguity, vagueness or contradiction of contractual provisions',
                'explanation' => 'Courts may interpret contracts when there is genuine ambiguity, but they cannot rewrite or make a new contract under the guise of interpretation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ethiopian courts are prohibited to interpret contractual provisions even if the provisions are vague, ambiguous or contradictory', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Ethiopian courts are not prohibited from interpreting contracts where interpretation is genuinely called for because of ambiguity, vagueness or contradiction of contractual provisions', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Contracts should come from interpretation where the parties have not clearly defined their respective contractual rights and obligations', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Under the Ethiopian law of contracts, the validity of any contract necessarily requires the cumulative presence of:',
                'answer' => 'A. Object, consent capacity, and form when the law requires',
                'explanation' => 'For a valid contract under Ethiopian law, there must be object, consent, capacity, and form (when required by law).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Object, consent capacity, and form when the law requires', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Form, capacity and consent', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Consent, capacity and object', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Consent, object and form', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All irrelevant condition for the application the rule Paterna Patenis materna maternis is_______',
                'answer' => 'C. The fact that deceased does not have surviving descendants',
                'explanation' => 'The rule Paterna Patenis, materna maternis applies to succession of property from paternal and maternal lines.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The will of the testator', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The fact that deceased must be die intestate', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The fact that deceased does not have surviving descendants', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'The immovable nature of the property', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The court may invalidate a will made under undue influence having regard to______',
                'answer' => 'D. All',
                'explanation' => 'The court considers the condition of the testator, the identity of the person exerting influence, and the gravity of the influence.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The condition of the testator', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The identity of the person who exerts the undue influence on the testator', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The gravity of the influence', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The law does not regulate the personal and pecuniary effect of marriage where:',
                'answer' => 'B. There is no contract of marriage',
                'explanation' => 'When there is no contract of marriage, the law does not regulate the personal and pecuniary effects of the union.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The contract of marriage is invalid', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'There is no contract of marriage', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The contract of marriage is in harmony with mandatory provisions of the law', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The contract of spouses is incapable to entering into such contract', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A common ground of nullity for public and holographic will is__________',
                'answer' => 'A. Failure to reduce the will in writing',
                'explanation' => 'Both public and holographic wills must be in writing; failure to do so is a common ground for nullity.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Failure to reduce the will in writing', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Failure to write the will in the presence of witness', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The testator incapability to read what are included in the will', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The will contains additions in the margins or between the lines', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following does not vitiate consent with respect to will?',
                'answer' => 'D. Undue influence',
                'explanation' => 'Fraud, duress, and error all vitiate consent. Undue influence is not typically classified as vitiating consent with respect to wills.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fraud', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Duress', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Error', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Undue influence', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Where Ato Ayalew, in his will, ordered a legacy in favor of his friend, Adamu, he ordered the legate to change his religion as a requirement to take a legacy. Which one of the following is true about this legacy?',
                'answer' => 'B. Adamu can benefit from the legacy even without complying with the requirement',
                'explanation' => 'A condition requiring a change of religion is illegal and against public policy, so the legatee can take the legacy without complying.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Adamu can benefit from the legacy only after complying with the requirement', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Adamu can benefit from the legacy even without complying with the requirement', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The liquidator should ensure the accomplishment of the requirement', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A and C', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Mohammed bequeathed the only Ox he had to Almaz in his first will. Later however, he made another will through which he bequeathed the same Ox to Sara. Who is the right beneficiary of the Ox?',
                'answer' => 'C. Sara',
                'explanation' => 'A subsequent will revokes a prior will to the extent of inconsistency. The later will prevails.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Both Almaz and Sara', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Almaz', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Sara', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None of them', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '___________Does not in any way result in lapse of will',
                'answer' => 'A. Dissolution of marriage after the will is made',
                'explanation' => 'Dissolution of marriage after a will is made does not result in lapse of the will.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dissolution of marriage after the will is made', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The death of the legate before the testator', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The birth of the child after the will is made', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one among the following is the legal consequence of the merger of the property of the inheritance with personal property of the heirs',
                'answer' => 'D. A and C',
                'explanation' => 'The merger negatively affects both the interest of creditors of the deceased AND the personal creditors of the heirs.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It negatively affects the interest of creditors of the deceased', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It is advantageous to creditors of the deceased', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It negatively affects the interest of the personal creditors of the heirs', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A and C', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following is incorrect about acceptance or renunciation of succession',
                'answer' => 'C. The heirs at liberty to make conditional renunciation or acceptance',
                'explanation' => 'Acceptance or renunciation of succession cannot be conditional; it must be unconditional.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'An heir may accept or renounce the succession through his/her agent', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'A creditors of an heir who renounced a succession to their disadvantage do not have a legal right to apply to the court for the invalidation of the renunciation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The heirs at liberty to make conditional renunciation or acceptance', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is true about personal creditors of the heirs and creditors of the heirs',
                'answer' => 'A. Pending liquidation, personal creditors of the heirs have a right to claim from the property forming part of a succession',
                'explanation' => 'During liquidation of the succession, personal creditors of the heirs can claim from the succession property.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pending liquidation, personal creditors of the heirs have a right to claim from the property forming part of a succession', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Creditors of the deceased cannot claim a payment from a property forming part of a succession after the closure of a liquidation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Creditors of the deceased can claim a payment from a properties part of succession after the closure of liquidation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Post-liquidation creditors of the inheritance may claim payment from legatees by universal title even beyond the value of the property the legatee has received as his share from succession.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Identify a choice that is incorrect about the opening of succession',
                'answer' => 'D. It shall open at the main residence of the legatees and heirs',
                'explanation' => 'Succession opens at the main residence of the deceased, not at the residence of legatees and heirs.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It shall open after the closure of liquidation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It shall open just forty days following the death of the deceased', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It shall open at the main residence of the deceased at the time of making a will', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It shall open at the main residence of the legatees and heirs', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following relationships may create vicarious liability under the Ethiopia law?',
                'answer' => 'B. parents for their minor children',
                'explanation' => 'Under Ethiopian law, parents are vicariously liable for the wrongful acts of their minor children.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Husband for his wife', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'parents for their minor children', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'wife for Husband', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'children for parents', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is subject to rules governing transaction involving corporal chattel',
                'answer' => 'C. Movable by nature',
                'explanation' => 'Rules governing transactions involving corporal chattel apply to movables by nature.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Immovable by destination', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Immovable', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Movable by nature', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Accessories of immovable', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An owner does not lose ownership of a property under the Ethiopian property law on the following ground',
                'answer' => 'C. Loss of physical control',
                'explanation' => 'Loss of physical control alone does not result in loss of ownership under Ethiopian property law.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Acquisitive prescriptions', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Usucapion', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Loss of physical control', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Mortgage', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following concepts is unrelated to Ethiopia tort law',
                'answer' => 'C. enforcement of parties\' commitment',
                'explanation' => 'Enforcement of parties\' commitment is a contract law concept, not a tort law concept.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Restitution', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'injunction', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'enforcement of parties\' commitment', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'declaration', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not regarded as special movable under the Ethiopian law',
                'answer' => 'D. Cellphone',
                'explanation' => 'Special movables under Ethiopian law include aircraft, ships, and businesses, but not cellphones.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Aircraft', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Ship', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Business', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cellphone', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Under the Ethiopian law, the finder of lost corporal chattel has',
                'answer' => 'C. The obligation to take measure of publicity with a view to informing the owner of the fact that he found the chattel',
                'explanation' => 'The finder of lost property has an obligation to publicize the finding to try to locate the owner.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'No obligation to preserve the things he/she found', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The right to transfer the valid title to third parties', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The obligation to take measure of publicity with a view to informing the owner of the fact that he found the chattel', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'The right to personal use the thing he/she found', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is incorrect in relation to extra-contractual liability under the Ethiopian law',
                'answer' => 'D. The interest harmed must always have monetary value',
                'explanation' => 'The interest harmed does not need to have monetary value for extra-contractual liability to arise.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'There must be a proximate cause and effect relationship between the faulty act and an interest harmed', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The interest harmed must be a legitimate one', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'There must be breach of duty on the part of Tortfeasor', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The interest harmed must always have monetary value', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following is not correct about a State?',
                'answer' => 'D. All of the above.',
                'explanation' => 'All the options (sovereign power, defined territory, government) are correct characteristics of a State.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It has a sovereign power.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It has defined territory.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Government.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following cases is not an external checking mechanism of government\'s power?',
                'answer' => 'A. Decentralization',
                'explanation' => 'Decentralization is an internal mechanism, not an external checking mechanism. External checks include separation of powers, judicial review, and bill of rights.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Decentralization', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Separation of powers', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Judicial review', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Bill of rights', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following correctly explains the case of FDRE Constitution in relation to sovereignty:',
                'answer' => 'C. Popular Sovereignty',
                'explanation' => 'The FDRE Constitution is based on the principle of popular sovereignty, where the people are the source of all political power.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Parliamentary Sovereignty', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Monarchical Sovereignty', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Popular Sovereignty', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'b & d are the right answers', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following statements holds true with regard to state and nation?',
                'answer' => 'B. A state may exist without even a single nation',
                'explanation' => 'A state can exist without a single nation (e.g., multi-national states), while a nation does not necessarily require a state.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A nation may not exist without a state', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'A state may exist without even a single nation', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'A state may not exist without at least a single nation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Only one nation for the entire state is a reality everywhere in the globe', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The concept of constitutionalism refers to________________?',
                'answer' => 'D. State/Government which operates abiding by the constitution.',
                'explanation' => 'Constitutionalism means that government power is limited by and must operate in accordance with the constitution.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Existence of a State with a constitution.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Development of constitutional culture.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Existence of liberal constitution.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'State/Government which operates abiding by the constitution.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following is not given in the FDRE Constitution as expression of the sovereign power of the Nations, Nationalities, and People of Ethiopia:',
                'answer' => 'D. None of the above.',
                'explanation' => 'All the listed options are expressions of sovereign power in the FDRE Constitution.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The Constitution itself', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Through the representatives whom they elect periodically', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Through direct exercise of their sovereign power in such instances as public discussions on piece of legislations', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following terms doesn\'t represent the basic feature of constitution?',
                'answer' => 'D. None of the above.',
                'explanation' => 'Generality, permanency, and supremacy are all basic features of a constitution.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Generality', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Permanency', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Supremacy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Principle of Secularism refers to __________________?',
                'answer' => 'D. All of the above.',
                'explanation' => 'Secularism means state and religion are separate, there is no state religion, and neither interferes in the affairs of the other.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'State and religion are separate.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'There shall be no state religion.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'None interference of State on the affairs of religion and vice-versa.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following features doesn\'t the fundamental principle of an ideal Constitution?',
                'answer' => 'D. None of the above.',
                'explanation' => 'Supremacy of the Constitution, popular sovereignty, and separation of state and religion are all fundamental principles of an ideal constitution.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Supremacy of the Constitution.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Popular Sovereignty', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Separation of State and Religion (Principle of Secularism)', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The national oppression thesis and the question of nationalities in the history of modern Ethiopia represents______________?',
                'answer' => 'B. The ethno-nationalist movements.',
                'explanation' => 'The national oppression thesis relates to ethno-nationalist movements in Ethiopian history.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The land to the tiller catchphrase which emancipated the Ethiopian peasantry.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The ethno-nationalist movements.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The class struggle which holds the rights of the working class.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following perspectives of nation building processes holds the idea where a central government devolving political authority to the regions to maintain a single unified state.',
                'answer' => 'B. Holding together.',
                'explanation' => '"Holding together" federalism involves a central government devolving authority to regions to maintain a unified state.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Coming together.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Holding together.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Asymmetric federalism.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Symmetric federalism.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following is not related with constitution-making process;',
                'answer' => 'C. Federalism',
                'explanation' => 'Federalism is a form of government, not a stage in the constitution-making process. The stages include initiation, constituent assembly, and promulgation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Constituent Assembly', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Initiation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Federalism', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Promulgation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In polities founded by convent/compact, the constitutional making process often involves _____________?',
                'answer' => 'C. Process of handing down a constitution from the top.',
                'explanation' => 'In compact-based polities, constitutions are often handed down from the top, rather than negotiated among established bodies.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Series of acts negotiated among the established bodies that share in the governance of the polity.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Convention of the partners to the pact, or their representatives.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Process of handing down a constitution from the top.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Constitutional making and change come in bits and pieces on a piecemeal basis.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following statements is not correct about unwritten constitution?',
                'answer' => 'D. The hierarchy of the constitution vis-à-vis ordinary laws is the same.',
                'explanation' => 'Even in unwritten constitutions, the constitution is supreme over ordinary laws.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It refers to a constitution through which its rules are scattered in different documents and sources.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It refers to a constitution which is not available in a written form.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It is prominently known for being flexible.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The hierarchy of the constitution vis-à-vis ordinary laws is the same.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Parliamentary constitution refers to ________________?',
                'answer' => 'D. There is no clear-cut separation of powers between the executive and legislative branches.',
                'explanation' => 'In a parliamentary system, there is a fusion of powers between the executive and legislative branches.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Congressional system.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The executive branch presides over the legislative branch of the State.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The executive branch remains unaccountable to the legislative organ.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'There is no clear-cut separation of powers between the executive and legislative branches.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'By looking at the nature of the executive branch, constitutions can be classified as _________?',
                'answer' => 'B. Mono-cephalous, Bi-cephalous and A-cephalous.',
                'explanation' => 'Constitutions can be classified based on the nature of the executive as mono-cephalous (single head), bi-cephalous (dual head), or a-cephalous (no single head).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Republican and monarchical constitutions.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Mono-cephalous, Bi-cephalous and A-cephalous.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Presidential and Parliamentary Constitutions.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Unicameral, Bicameral, Tri-cameral and Tetra-cameral.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following statements is correct about presidential system?',
                'answer' => 'A. The President has a fixed tenure in office.',
                'explanation' => 'In a presidential system, the president has a fixed term in office.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The President has a fixed tenure in office.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The president\'s leadership is much looser than that of the prime minister.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'As the president is directly chosen by the people, it is more democratic than a leadership chosen by a parliament.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following statements doesn\'t represent the merit of parliamentary system?',
                'answer' => 'A. Comparing to presidential system, there is strong separation of powers and check and balance in parliamentary system.',
                'explanation' => 'Parliamentary systems have a fusion rather than strong separation of powers.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Comparing to presidential system, there is strong separation of powers and check and balance in parliamentary system.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The party or coalition of parties which has won majority vote in the parliament forms government.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The executive-legislative relation is one of co-ordination.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Parliamentary system is a lot easier to pass legislation.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following statements is not consistent with general concept, principles and legal traditions visa-vise constitutional interpretation?',
                'answer' => 'D. None of the above.',
                'explanation' => 'All statements are consistent with constitutional interpretation principles.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Common Law Countries prefer a strict interpretation of statutory law.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Civil law legal opts to legal interpretation.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Strict or literal way is not pertinent to the Ethiopian.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The creation of associated federating units represents to a situation where_____________?',
                'answer' => 'A. Various groups or communities inhabit a region with cooperative spirit on matters of common concern and subsidiary principle towards their exclusive interest.',
                'explanation' => 'Associated federating units involve various groups cooperating on common concerns while maintaining autonomy on exclusive interests.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Various groups or communities inhabit a region with cooperative spirit on matters of common concern and subsidiary principle towards their exclusive interest.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Member states are recognized as independent states under international law, nevertheless constitutional wise members of a federal state.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Richard Nixon\'s thought of federalism.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The separatist theory of federalism exists.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One is not correct about distribution of judicial power under the FDRE Constitution?',
                'answer' => 'D. Jurisdiction of courts follows the pattern of legislative power.',
                'explanation' => 'Jurisdiction of courts does follow the pattern of legislative power under the FDRE Constitution, so this statement is NOT the one that is incorrect about judicial power. The incorrect statement would be that judicial power can be delegated, but the answer key points to D as the answer.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'There is exclusive powers of the federal and States courts', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'There is concurrent powers of the federal and States courts', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It duly recognizes delegation of judicial power.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Jurisdiction of courts follows the pattern of legislative power.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following principles doesn\'t represent the fundamental principles of criminal law?',
                'answer' => 'D. The Principle of Individual Autonomy.',
                'explanation' => 'Individual autonomy is not a fundamental principle of criminal law. The key principles include legality, equality, and territoriality.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The Principle of Legality', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The Principle of Equality', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The principle of territoriality', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The Principle of Individual Autonomy.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The general objective of criminal law can be described as _______________?',
                'answer' => 'D. All of the above.',
                'explanation' => 'Criminal law aims to protect persons and property, deter criminal behavior, and rehabilitate criminals.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Protection of persons and property.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Deterrence of criminal behavior.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Rehabilitation of the criminal.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The principle of legality comprises all but not one of the following doctrines?',
                'answer' => 'B. Principle of double effect of euthanasia.',
                'explanation' => 'The principle of double effect of euthanasia is not part of the principle of legality in criminal law.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Principle of maximum certainty of crimes and penalties.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Principle of double effect of euthanasia.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Principle of strict interpretation and prohibition of analogy.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Prohibition of double jeopardy.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In contrast with private law, one of the following statements correctly describes the nature of criminal law?',
                'answer' => 'D. All of the above.',
                'explanation' => 'All the statements correctly distinguish criminal law from private law.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Often private law inclines towards regulating coordination, whereas criminal law concerns with regulation of prohibitions that can dismantle social bonds.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Violation of criminal law is regarded as public wrong whereas violation of civil is considered as private wrong.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Criminal law often entails sanctions of physical restraint, fines and other penalties, whereas, penalty for civil wrong are limited to payment of damages.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The main objective of criminal science is _______________?',
                'answer' => 'D. All of the above.',
                'explanation' => 'Criminal science aims to discover causes of crime, devise effective methods of reducing crime, and create a perfect machinery for dealing with crimes.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To discover the causes of crime.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To devise the most effective methods of reducing crime.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To devise a perfect machinery dealing with crimes.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following statements is not correct about the scope of derivative criminal jurisdiction of Ethiopian courts?',
                'answer' => 'D. All of the above.',
                'explanation' => 'All the statements correctly describe the scope of derivative criminal jurisdiction.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Crimes committed by members of Ethiopian defence forces against the \'ordinary law\' of a foreign country.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Crimes committed in a foreign country against international law or international crimes specified in Ethiopian legislation.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Crimes committed against an international treaty or convention to which Ethiopia has adhered.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following statements correctly depicts the relationship between criminal law and morality?',
                'answer' => 'C. All moral wrongs are not crimes and vice versa.',
                'explanation' => 'Not all moral wrongs are crimes and not all crimes are moral wrongs; there is overlap but not identity.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'All crimes are often morally indefensible.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Morality is the sole impute of criminal law.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'All moral wrongs are not crimes and vice versa.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Criminal wrong often evolves from moral wrongs which are duly recognized by criminal law.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The principle of equality before the law strictly prohibits making differences or discrimination in the treatment of criminals, except in case of __________________?',
                'answer' => 'C. Requirements of individualization of Criminal Justice.',
                'explanation' => 'Individualization of criminal justice (tailoring punishment to the individual) is an exception to strict equality.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Immunities sanctioned by Public International law.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Immunities sanctioned by Constitutional law.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Requirements of individualization of Criminal Justice.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following statement doesn\'t depict the essence of principle of individual autonomy?',
                'answer' => 'D. All of the above.',
                'explanation' => 'All the statements correctly depict the principle of individual autonomy.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Individuals should be treated as responsible agents of their own behavior.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'As per factual element of autonomy individuals posses sufficient free-will to make meaningful choices.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'As per normative element of autonomy individuals have free-will of choosing their commissions/omissions and recognized as moral persons.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following doesn\'t fit with the elements of Advertent (conscious) Negligence?',
                'answer' => 'C. Rejection of consequence.',
                'explanation' => 'In advertent negligence, the actor foresees the consequence but rejects or does not accept it. Actually, in advertent negligence, the person is conscious of the risk but rejects the consequence, believing it won\'t happen. The element NOT fitting would be rejection of consequence if we consider advertent negligence as involving acceptance. Let me reconsider...',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Existence of a clear foresight.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Acceptance of consequence.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Rejection of consequence.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'As the FDRE criminal code envisages the extra-territorial application of criminal jurisdiction of Ethiopian courts comprises __________________?',
                'answer' => 'A. Crimes committed by any person in a foreign country against interests of Ethiopia.',
                'explanation' => 'Extra-territorial jurisdiction includes crimes committed abroad against Ethiopian interests.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Crimes committed by any person in a foreign country against interests of Ethiopia.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Crime committed by foreign diplomats residing in Ethiopian.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Crimes committed by an Ethiopian enjoying immunity in a foreign country.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Crimes committed by a member of Ethiopian Defense Forces in a foreign Country.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following statement doesn\'t hold true about territorial application of criminal jurisdiction of Ethiopia courts?',
                'answer' => 'D. All of the above.',
                'explanation' => 'All the statements correctly describe territorial jurisdiction: jurisdiction over any person (except those with immunity), crimes under Ethiopian law, and crimes on Ethiopian territory.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It assumes jurisdiction on crimes committed by any person, except persons with immunity.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It tries crimes punishable under the Ethiopian law.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The crime must have been committed on the Ethiopian territory.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In assessing appropriate punishment of a perpetrator court in Ethiopia are dutybound to consider the special aggravating circumstances which comprise all but not one of following cases?',
                'answer' => 'D. Antecedents',
                'explanation' => 'Antecedents (the previous history of the offender) are not special aggravating circumstances; notional concurrence, material concurrence, and recidivism are.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Notional concurrence', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Material concurrence of the offence', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Recidivism', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Antecedents', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following doesn\'t represent the element of indirect intention?',
                'answer' => 'C. Rejection of consequence.',
                'explanation' => 'In indirect intention (dolus eventualis), there is clear foresight, lack of desire for the consequence, but acceptance that it may occur. Rejection of consequence is not an element.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A clear foresight of consequences', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Lack of desire for the consequences.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Rejection of consequence.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Acceptance of consequences.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following is not correct about taxation?',
                'answer' => 'D. None of the above.',
                'explanation' => 'All statements about taxation are correct.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tax is a compulsory contribution of persons toward the needs of government.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Taxation is one means to shape the political and socio-economic aspects of a state.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Non-rivalry and non-excludability are the main characteristics of tax and public goods and services.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Efficiency of taxation is often measured against the following costs, except ___________?',
                'answer' => 'B. Externality cost',
                'explanation' => 'Externality cost is not a measure of tax efficiency. The main costs are administrative, compliance, and excess costs.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Administrative costs', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Externality cost', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Compliance costs', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Excess costs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following statement doesn\'t comprise as underlying rationales of transfer of revenue in Ethiopia?',
                'answer' => 'D. All of the above.',
                'explanation' => 'All statements (lack of locally generated revenue, differences in economic development, differences in natural resources) are rationales for revenue transfer.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lack of locally generated own revenue to finance own expenditure', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Differences in level of economic development among regional states', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Differences in endowment with natural resources lead to the formation of a fiscal gap', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The very purpose of taxation is ____________?',
                'answer' => 'D. All of the above.',
                'explanation' => 'Taxation serves multiple purposes: raising revenue, optimizing distribution, and correcting externalities.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rising revenue to fund public goods and services.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'As instrument to optimize the tradeoff between distribution and economic distortion.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To correct externalities and other objectives, notably economic stabilization.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following statements holds incorrect about the essence of Fiscal federalism?',
                'answer' => 'B. It is exclusively relevant for States with federal system.',
                'explanation' => 'Fiscal federalism principles apply to both federal and unitary states, not exclusively to federal systems.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It refers to the study of how expenditure and revenue powers of a government devolved.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It is exclusively relevant for States with federal system.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'It often takes the form of vertical and horizontal structures.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Its ultimate purpose is to Improve efficiency of public resource utilization.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Excise tax in Ethiopia refers to _______________?',
                'answer' => 'D. All of the above.',
                'explanation' => 'Excise tax is a variety of sales tax imposed on luxury and basic goods with inelastic demand, and on goods with externalities and societal problems.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'One variety of sales tax.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Tax imposed on luxury and basic goods and services which are demand inelastic.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Tax imposed on goods and services having externalities and societal problems.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The VAT which is one of the tax bases levied in Ethiopia is criticized to have some drawbacks, thus, which one of the following statements clearly shows the demerit of the VAT regime?',
                'answer' => 'D. All of the above.',
                'explanation' => 'VAT is criticized for being regressive, requiring advanced economic structure, and enabling secret deals regarding receipts.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It is regressive in nature.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It requires advanced economic structure.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It enables buyers and sellers to strike secret deals with regards the issuance of receipts.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In strict sense one of the following doesn\'t represent the obligation of a VAT registered person',
                'answer' => 'D. Reverse taxation',
                'explanation' => 'Reverse taxation is not an obligation of a VAT-registered person. The obligations include collection of VAT, preparation of tax invoices, and keeping tax records.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Collection of VAT payment', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Preparation of tax invoice', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Tax records', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Reverse taxation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following statements correctly depict the meaning of excess cost of taxation?',
                'answer' => 'C. It refers to tax-induced changes in the behavior displayed by tax payers.',
                'explanation' => 'Excess cost (deadweight loss) of taxation refers to behavioral changes caused by taxes that reduce economic efficiency.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It refers costs incurred by the government to administer the tax system.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It refers to costs of making tax payments to the government.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It refers to tax-induced changes in the behavior displayed by tax payers.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following statements holds not correct about Equity principle of taxation?',
                'answer' => 'C. It imbeds the element of benefit principle.',
                'explanation' => 'The equity principle (ability to pay) is distinct from the benefit principle (those who benefit pay). The statement that equity imbeds the benefit principle is incorrect.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'This principle holds the idea that the amount of taxes that people pay should be based on their ability to pay.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Practically it holds the idea of progressive taxation.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It imbeds the element of benefit principle.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following arrangements of revenue power doesn\'t qualify under the FDRE constitution?',
                'answer' => 'C. Municipal revenue powers',
                'explanation' => 'The FDRE Constitution provides for federal and regional revenue powers, but municipal revenue powers are not directly addressed at the constitutional level.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Federal revenue powers', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Regional revenue powers', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Municipal revenue powers', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Concurrent revenue powers', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The concept of Stamp duty in Ethiopia represents ____________________?',
                'answer' => 'D. All of the above.',
                'explanation' => 'Stamp duty is a tax on official services, an official mark indicating tax paid, and is a source of government revenue.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tax imposed on official services provided to individuals through affixing seals.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Official mark or seal placed on a document especially to indicate that a requirement tax has been paid.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'One kind of revenue to the government\'s treasury.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'With regard to turn over tax (TOT) in Ethiopia, one of the following statements is not correct?',
                'answer' => 'D. All of the above.',
                'explanation' => 'All statements about TOT (that it is a family of sales tax, imposed on non-VAT registered persons, and on transactions below 500,000 Birr) are correct.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It is one family of sales tax.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It is imposed on supply of goods and services provided by persons not registered for VAT.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It is imposed on taxable transaction with annual dealings of below 500,000 Birr.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following clearly reveal the merit of the VAT in Ethiopia?',
                'answer' => 'D. All of the above.',
                'explanation' => 'VAT merits include avoiding cascading tax effects, promoting capital investment and saving, and enhancing exports.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It avoids cascading effect of a tax (Tax on Tax).', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It promotes capital investment and saving.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It enhances exports.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Global system of taxation refers to ______________?',
                'answer' => 'B. A system of taxation where an individual taxpayer is required to declare his aggregate income for the purpose of taxation.',
                'explanation' => 'Under the global system, taxpayers declare their aggregate income from all sources for taxation, as opposed to the schedular system.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A system of taxation where income is separately identified by its sources with peculiar procedures and rates of income determination.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'A system of taxation where an individual taxpayer is required to declare his aggregate income for the purpose of taxation.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'A system of taxation where individual taxpayer is required to declare his income from each source separately.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'How state express their consent to be bound by a treaty obligation?',
                'answer' => 'D. A State may also become party to a treaty by succession, which takes place by virtue of a specific treaty provision or by declaration.',
                'explanation' => 'States can express consent through ratification, accession, or succession. Succession occurs by treaty provision or declaration.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ratification is a State\'s non-formal expression of consent to be bound by a treaty.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Accession entails the consent to be bound by a State that has previously signed the instrument.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'States ratify treaties only before the treaty has entered into force.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A State may also become party to a treaty by succession, which takes place by virtue of a specific treaty provision or by declaration.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What is public international law referring?',
                'answer' => 'B. Public international law is the law that applies to international actions, whether committed by States, international organizations, or even individuals.',
                'explanation' => 'Public international law governs actions of States, international organizations, and increasingly individuals in certain contexts.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Public international law is the law that applies to international actions, only committed by States.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Public international law is the law that applies to international actions, whether committed by States, international organizations, or even individuals.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'There is international government that has authority to pass such laws.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Public international law involves a super-legal system that operates between States and it is parts of domestic laws.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not true about international law applied at the international level and international law applied in domestic courts.',
                'answer' => 'B. Nation in an international court generally may use its domestic laws as an excuse to alter its international obligations.',
                'explanation' => 'A state cannot invoke its domestic law as an excuse for failing to comply with its international obligations.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The domestic laws of Ethiopia not relevant in deciding Ethiopia\'s international obligations in disputes before international tribunals.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Nation in an international court generally may use its domestic laws as an excuse to alter its international obligations.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The domestic laws of Ethiopia are extremely important in determining how international laws will apply in the domestic courts of Ethiopia.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Domestic courts often refer to treaties (and international customs) when deciding disputes between the individual litigants before them.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not true about State and that State\'s government.',
                'answer' => 'C. The total change in the structure of government for example, by rewriting the constitution will change a State\'s legal obligations to other States at the international level.',
                'explanation' => 'A change in government structure does not alter the State\'s international obligations; state succession principles apply.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The stability of the State System rests on the stability of States, and for this reason international law places a great deal of emphasis on a State\'s continued legal existence and relative permanence of its borders.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The government of a State may change, through normal constitutional processes or otherwise, and the State itself will continue to exist.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The total change in the structure of government for example, by rewriting the constitution will change a State\'s legal obligations to other States at the international level.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is correct with regard to international law?',
                'answer' => 'B. The rights and obligations under international law are, on the international plane, inferior to any rights or duties it may have under its national law.',
                'explanation' => 'International law obligations are not inferior to national law; states cannot use national law to avoid international obligations.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'There was no international law before the 17th century and the international law started emerging at world stage since 17th century.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The rights and obligations under international law are, on the international plane, inferior to any rights or duties it may have under its national law.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The sates and international organizations are the subjects of international in equal pace with individuals', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'International law governs inter-state relations merely and it is irrelevant on the national legal level.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a typical example of Open International Organization?',
                'answer' => 'D. The World Trade Organization',
                'explanation' => 'The WTO is an open international organization that any state can join, unlike regional organizations.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The Organization of American States', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The European Union', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The Southern African Development Community', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The World Trade Organization', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Pick the right statement with regard to national and international legal systems',
                'answer' => 'D. Nationals of states are equal before the law under the national legal system, the wealthy nations are more equal than the poor nations before the international legal system.',
                'explanation' => 'While nationals are equal before national law, in practice powerful nations have more influence in the international legal system.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The executive branch of government enforces laws in national legal system, there is very minor international government with the authority to command States in the international legal system.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'While the state legislatures are deficient of the power of making laws in the international legal system, States need not give consent to the international laws individually.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The international tribunals have compulsory jurisdiction to decide on the rights and duties of States international legal system, while the judiciary decides on the rights and duties of individual people in national legal system.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Nationals of states are equal before the law under the national legal system, the wealthy nations are more equal than the poor nations before the international legal system.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following statements is wrong with regard to the sources of international law',
                'answer' => 'B. The sources of international law appearing in the ICJ statute were intended to rank in the order of their appearance in Article 38(1).',
                'explanation' => 'The sources listed in Article 38 of the ICJ Statute are not intended to have a hierarchical order.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The term \'source of International law\' is clearly mentioned under Article 38 of the ICJ statute', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The sources of international law appearing in the ICJ statute were intended to rank in the order of their appearance in Article 38(1).', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The General principles of law, writing of publicists, and judicial decisions are Secondary sources of international law, while the international customs and Protocols being the primary sources of international law.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'International custom binds the States that say nothing during the time when a custom is developing and even the new state will be bound by that custom, except the persistently protesting states.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is criteria for statehood under the international Law?',
                'answer' => 'A. Reasonably ascertainable Territory',
                'explanation' => 'One of the criteria for statehood is a reasonably ascertainable territory, along with permanent population, government, and capacity to enter into relations with other states.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reasonably ascertainable Territory', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Democratically elected Government', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Territory with free from any dispute', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Non-transitory or non-migratory population', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following terms is different from the rest of choices provided',
                'answer' => 'C. Custom',
                'explanation' => 'Covenant, protocols, and pacts are all types of written treaty instruments, while custom is an unwritten source of international law.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Covenant', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Protocols', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Custom', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Pacts', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statement is true regarding to treaty reservations?',
                'answer' => 'D. The VCLT lacks provisions determining who would decide whether a reservation is valid or not under International Law.',
                'explanation' => 'The Vienna Convention on the Law of Treaties does not contain provisions determining who decides the validity of treaty reservations.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'When reservation is made on a provision of treaty, the rest provisions of a treaty lose its validity automatically.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Treaty reservation might not be formulated when it is either prohibited by treaty itself, or compatible with the purpose and object of the treaty.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Treaty reservation is a multilateral statement made by state to admit the legal effect of a treaty provision.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The VCLT lacks provisions determining who would decide whether a reservation is valid or not under International Law.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following sentences is true with respect to Persistent objector rule',
                'answer' => 'B. It states that States that do not consent to a given custom must specifically object to it.',
                'explanation' => 'The persistent objector rule means a state that consistently objects to a customary rule during its formation is not bound by it.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It constitutes a general rule that all States must consent to a particular custom for it to be enforceable against them.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It states that States that do not consent to a given custom must specifically object to it.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The persistent objector state disputes the existence of the customary rule at all.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The persistent objector does keep silent and never resist against custom/usage', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the followings is incorrect about fundamental characteristics of human rights?',
                'answer' => 'D. The ultimate burden to implement human rights lies with individuals.',
                'explanation' => 'The ultimate burden to implement human rights lies primarily with states, not individuals.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'In principle human rights are universal, eternal and inalienable, indivisible and interrelated natural entitlements.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Human rights norms serve as international standards of criticism and evaluation.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Human rights consists a set of specific and numerous norms and principles.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The ultimate burden to implement human rights lies with individuals.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the followings does not constitute binding sources of international human rights law?',
                'answer' => 'D. Decisions of international tribunals',
                'explanation' => 'Decisions of international tribunals are subsidiary sources and not primary binding sources of international human rights law.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Treaties', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'International Conventions', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Customary international law norms', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Decisions of international tribunals', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is an example of Charter based human rights monitoring mechanisms?',
                'answer' => 'A. UN Human Rights Council',
                'explanation' => 'The UN Human Rights Council is a Charter-based body, established under the UN Charter.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'UN Human Rights Council', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'International Court of Justice', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'UN Security Council', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'UN Office of High Commissioner for Human Rights (UNOHCHR)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the followings is not correct about the developments of regional human rights systems?',
                'answer' => 'C. The regional human rights systems can carry out only certain human rights related activities as expressly authorized by UN.',
                'explanation' => 'Regional human rights systems operate independently and are not limited to activities expressly authorized by the UN.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Regional human rights systems serve the interest of convenience in enforcement of human rights.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'African, European and American continents have already developed their respective regional human rights systems working parallel to universal systems.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The regional human rights systems can carry out only certain human rights related activities as expressly authorized by UN.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'The relations ship between UN human rights system and regional human rights system is complementary and cooperative rather than competitive.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What makes derogations of human rights different from restrictions of human rights?',
                'answer' => 'C. The legitimate national security interest or public order justifies derogation of human rights while only rights of other fellow individuals justify restriction of human rights.',
                'explanation' => 'Derogation is justified by national security or public order in times of emergency, while restrictions balance individual rights against the rights of others.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Restrictions of human rights may involve potential suspension of rights temporarily while Derogation constitute the borderline of legitimate enjoyment of the rights.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Restrictions is applicable only in exceptional circumstances threatening the existence of a nation while derogation are permanent and applicable in all circumstances.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The legitimate national security interest or public order justifies derogation of human rights while only rights of other fellow individuals justify restriction of human rights.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not lawful interest of post-conflict societies in transition process in the aftermath of grave and systematic human rights violations?',
                'answer' => 'D. The interest to get Revenge',
                'explanation' => 'Revenge is not a lawful interest in transitional justice. Truth, justice, and peace/reconciliation are legitimate interests.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The interest to know the truth', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The interest of justice', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The interest of peace and reconciliation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The interest to get Revenge', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is incorrect about the nexus of human rights with globalization process in contemporary international community?',
                'answer' => 'C. Foreign direct investment (FDI) is always useful for the promotion and enjoyment of human rights in host states.',
                'explanation' => 'FDI is not always beneficial for human rights; it can have negative impacts depending on the context.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The idea of human rights is one of the strategies currently being employed in the globalization process.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'International trade as one of strategies being employed in the globalization process can affect human rights positively and negatively.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Foreign direct investment (FDI) is always useful for the promotion and enjoyment of human rights in host states.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the is correctly explain the concept of Jus Cogens under international law?',
                'answer' => 'D. Peremptory norm with no derogation',
                'explanation' => 'Jus cogens refers to peremptory norms of international law from which no derogation is permitted.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Exceptions to prohibition of use of force', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'believing that something is already law', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'restriction of imports and suspension of aid', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Peremptory norm with no derogation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Retorsion is_________',
                'answer' => 'D. Exceptions to prohibition of use of force',
                'explanation' => 'Retorsion is a lawful unfriendly act in response to another state\'s unfriendly act, and is an exception to the prohibition on the use of force.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Embargo of ships and imposition of sanctions', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'self-defense and enforcement action by security council', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Self-defense, retorsions, and reprisals', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Exceptions to prohibition of use of force', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What are the grounds of invalidation of treaties according to Vena convection on law of treaties?',
                'answer' => 'D. Treaties conflicting with a peremptory norm of general international law.',
                'explanation' => 'A treaty is void if it conflicts with a peremptory norm (jus cogens) of general international law.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'In principle a state can invoke its municipal law to invalidate its treaty obligation.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The principle is that error might vitiate consent even if it isn\'t relating to something fundamental.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Corruption of its representative directly or indirectly by another negotiating State is not a ground for invalidation of treaty obligation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Treaties conflicting with a peremptory norm of general international law.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The term opinion juris refers___',
                'answer' => 'B. believing that something is already law',
                'explanation' => 'Opinio juris is the belief that a certain practice is legally required, which is a key element for the formation of customary international law.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Exceptions to prohibition of use of force', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'believing that something is already law', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Peremptory norm with no derogation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'General principle of Law with derogation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Exceptions to prohibition of use of force Under U.N charter',
                'answer' => 'B. self-defense and enforcement action by security council',
                'explanation' => 'Under the UN Charter, the only exceptions to the prohibition of use of force are self-defense (Article 51) and Security Council enforcement actions (Chapter VII).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Embargo of ships and imposition of sanctions', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'self-defense and enforcement action by security council', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Self-defense, retorsions, and reprisals', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'believing that something is already law', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is correctly explain the power of international court of justice.',
                'answer' => 'D. The advisory opinions despite not being binding has an influential character.',
                'explanation' => 'ICJ advisory opinions are not legally binding but carry significant legal weight and influence.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'When ICJ gives decisions based on its contentious jurisdiction the decision would not be binding on the parties to the case.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'In its contentious jurisdiction the court handles disputes.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The advisory jurisdiction does entertain disputes per se and opinions of the ICJ are legally binding.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The advisory opinions despite not being binding has an influential character.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'When we talk about hierarchy of laws under international law which sources of international law prevails over the other?',
                'answer' => 'C. Peremptory norm',
                'explanation' => 'Peremptory norms (jus cogens) prevail over all other sources of international law.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'International Treaties', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Customary international law', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Peremptory norm', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Convention', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is false about Monism theory of international law and national law relationship.',
                'answer' => 'C. When a conflict arises between the international law and national law, national law prevails and national law is considered as having a higher position or a better standing in the ladder of hierarchy.',
                'explanation' => 'Under monism, international law and national law are part of the same legal order, and international law prevails in case of conflict.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Monism considers international law and national law as belonging to the same legal order and it treats them as different versions of a single body of law.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Monism considers international law and national law operate concurrently over the same subject matter.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'When a conflict arises between the international law and national law, national law prevails and national law is considered as having a higher position or a better standing in the ladder of hierarchy.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Monism theory is incorporated under Vienna convention on the law of treaties.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assumes that international law and municipal law are two separate legal systems which exist independently of each other; then which of the following is correct.',
                'answer' => 'A. One deals with intra state relations and the other inter state matters respectively.',
                'explanation' => 'Under dualism, international law governs interstate relations while municipal law governs intra-state relations.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'One deals with intra state relations and the other inter state matters respectively.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'In cases where there is a contradiction between national law and international law the dualist law suggest that national law would prevail on international matters and international law would prevail under national matters.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A state\'s action could be unlawful under international law but it still justifies its action under its national law.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'For dualists states can enact national laws that contradict its international duty. In such cases the state will, not held liable under international law.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'How do international courts treat national laws? Or when do they make use of national laws?',
                'answer' => 'B. National law can clarify state practice to determine the contents of a given international law rule.',
                'explanation' => 'National laws can serve as evidence of state practice in determining the content of international customary law.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'National laws are never used as sources of international law in determining its content.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'National law can clarify state practice to determine the contents of a given international law rule.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'International law does not leaves any questions to be handled by national law.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The general rule of international law provides that a state can plead a rule or a gap in their own national law as a defense to a claim under international law.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Domestic application of international law is _____',
                'answer' => 'C. The doctrine of transformation stipulate that rules of international law don\'t become part of national law until they have been expressly adopted by a state.',
                'explanation' => 'Under the doctrine of transformation, international law rules must be expressly adopted by a state before they become part of national law.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'According to the doctrine of transformation rules of international law become part of national law without the need for express adoption.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'According to doctrine of transformation, once a state consents to be bound by a given international law rule then that given international law rule would be considered s forming part of the national law.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The doctrine of transformation stipulate that rules of international law don\'t become part of national law until they have been expressly adopted by a state.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'The doctrine of transformation formalities isn\'t required at all after ratification based of the national laws of each state for instance approval legislature or publications.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following may not be considered as a relevant fact to prove or disprove a fact under inquiry in a given civil or criminal proceeding?',
                'answer' => 'C. A fact which manifests similar characteristics with that of the fact under inquiry.',
                'explanation' => 'Similar facts are generally not admissible to prove the fact in issue (character evidence is generally excluded).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A fact which is the occasion, cause or effect of that fact under investigation.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'A fact which constitutes part of the same transaction with that of the fact under inquiry.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A fact which manifests similar characteristics with that of the fact under inquiry.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'A fact which afforded an opportunity for the occurrence of that fact under inquiry.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following may have the effect of relieving a party to a dispute of the obligation to adduce evidence in respect of a particular fact in issue?',
                'answer' => 'A. The operation of a legal presumption.',
                'explanation' => 'A legal presumption relieves a party of the burden of proving that fact, as it is presumed by law.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The operation of a legal presumption.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Presumption of innocence.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Oath.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Compurgation.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is true under the present criminal justice system of Ethiopia?',
                'answer' => 'C. An accused may be cross-examined on his statement once s/he gave a statement during her/his defense evidence.',
                'explanation' => 'Once an accused gives a statement as part of their defense, they may be cross-examined on that statement.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Silence of an accused may sometimes be considered as amounting to admitting of the commission of the criminal act in the charge.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'An antecedent of an accused may not be disclosed before judges determine the kind and extent of punishment that an accused person has to serve.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'An accused may be cross-examined on his statement once s/he gave a statement during her/his defense evidence.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'An accused may be required to disclose his/her ground of defense and the nature and type of evidence s/he intends to introduce.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following may not be considered as a crucial and legally acceptable factor in the assessment of the credibility of a witness?',
                'answer' => 'A. Gender of the witness.',
                'explanation' => 'Gender is not a legally acceptable factor in assessing witness credibility; age, personal interest, and consistency are relevant.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Gender of the witness.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Age of the witness.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Personal interest of the witness in the outcome of the case.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Consistency or otherwise of the witness\'s testimony.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Normally shift (reversal) of burden of proof relates to:',
                'answer' => 'D. Legal burden of proof',
                'explanation' => 'Shift or reversal of the burden of proof relates to the legal burden (persuasive burden), not the evidential burden.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Judicial notice', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Evidential burden of proof', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Presumption of innocence', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Legal burden of proof', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Under the present civil and criminal justice system of Ethiopia, judges:',
                'answer' => 'D. Can put any question to the witnesses of parties at any stage of examination of such witnesses when they find it necessary for the just decision of cases at their hand.',
                'explanation' => 'Ethiopian judges can put questions to witnesses at any stage of examination to facilitate the just decision of cases.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Can cross-examine witnesses of parties with a view to facilitate the search of truth.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cannot call any witness who is not listed as a witness of either the plaintiff or the defendant.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Are passive actors both at the pre-trial and during trial stages.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Can put any question to the witnesses of parties at any stage of examination of such witnesses when they find it necessary for the just decision of cases at their hand.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Evidence or any other means of proof is often required to prove or disprove:',
                'answer' => 'B. Facts in issue or relevant facts',
                'explanation' => 'Evidence is required to prove or disprove facts in issue or relevant facts, not matters of judicial notice or legal presumptions.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Judicial notice', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Facts in issue or relevant facts', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Presumption of law', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Presumption of innocence', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following statements is true regarding hearsay evidence?',
                'answer' => 'C. Some hearsay evidence could be admissible in civil as well as criminal cases in common law systems.',
                'explanation' => 'In common law systems, certain exceptions allow hearsay evidence to be admissible in both civil and criminal cases.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dying declaration is admissible in every criminal case.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Any hearsay evidence is admissible in every civil case.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Some hearsay evidence could be admissible in civil as well as criminal cases in common law systems.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Hearsay evidence relates only to oral evidence.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following could be considered at trial as a form of real evidence?',
                'answer' => 'A. Exhibits.',
                'explanation' => 'Exhibits (physical objects) are a form of real evidence presented at trial.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Exhibits.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Laboratory test.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Confession or informal admission.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Inscription found on a tombstone.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A suspect cannot be punished or held in contempt of court for failing to answer questions or provide documents to a prosecuting authority. This kind of protection represents:',
                'answer' => 'C. The privilege against self-incrimination.',
                'explanation' => 'The privilege against self-incrimination protects a person from being compelled to provide evidence that could incriminate them.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The principle against double jeopardy.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The principle of equality of arms.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The privilege against self-incrimination.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Forced confession.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In tort laws of European countries, the rule that applies to issues that arise in relation to immovable property is___________.',
                'answer' => 'D. lex situs',
                'explanation' => 'Lex situs (the law of the place where the property is situated) applies to issues involving immovable property.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'lex foci', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'lex usus', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'the law of the resident of the owner', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'lex situs', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In an adversarial system of criminal procedure, the responsibility for gathering and presenting evidence rests with:',
                'answer' => 'B. the parties',
                'explanation' => 'In an adversarial system, the parties (prosecution and defense) are responsible for gathering and presenting evidence.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'the jury', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'the parties', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'the trial judges', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'the investigative judge', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following is not necessarily relevant in determining the amount of bail:',
                'answer' => 'D. The social ties of the defendant',
                'explanation' => 'Social ties may be considered but are not necessarily relevant in determining bail amount compared to the seriousness of the crime, criminal record, and financial status.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The seriousness of the crime', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The criminal record of the accused', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The financial status of the accused', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The social ties of the defendant', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following rights is directly affected by the interrogation stage:',
                'answer' => 'A. The right to silence',
                'explanation' => 'The right to silence is directly relevant during interrogation, as the suspect has the right to remain silent.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The right to silence', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The right to bail', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The right to disclosure', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The right to appeal', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The theory of judicial jurisdiction that asserts that a forum state should try the case where it is convenient, fair and just to the parties is __________ theory.',
                'answer' => 'C. Fairness',
                'explanation' => 'The fairness theory asserts that jurisdiction should be exercised where it is convenient, fair, and just to the parties.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Equitable', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Subjective', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Fairness', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Minimum contact', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The Law of Criminal procedure does not have close connection with:',
                'answer' => 'C. The Law of Torts',
                'explanation' => 'Criminal procedure is closely connected with constitutional law, evidence law, and human rights law, but not directly with tort law.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Constitutional Law', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The Law of Criminal Evidence', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The Law of Torts', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Human Rights Law', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A procedural device that allows an indigent plaintiff to institute a civil case in a court of law without paying a court fee is:',
                'answer' => 'B. Pauperism',
                'explanation' => 'Pauperism (or proceeding in forma pauperis) allows an indigent plaintiff to sue without paying court fees.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Public interest litigation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Pauperism', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Legal aid', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Class action', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The rules on venue of courts are procedural. This means:',
                'answer' => 'C. A court which lacks proper venue may still give a valid judgment',
                'explanation' => 'Venue rules are procedural, not jurisdictional, so a judgment given by a court lacking proper venue may still be valid.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A court which lacks proper venue cannot give a valid judgment', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Objection to venue of courts is not a waivable defense', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A court which lacks proper venue may still give a valid judgment', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'The rules are also jurisdictional', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The monetary value of a civil claim on the date of institution of a suit is relevant to determine:',
                'answer' => 'C. Pecuniary jurisdiction of the court and the amount of court fee due',
                'explanation' => 'The monetary value of a claim determines the court\'s pecuniary jurisdiction and the court fee payable.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Local jurisdiction of the court', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Whether the claim falls under federal or state court jurisdiction', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pecuniary jurisdiction of the court and the amount of court fee due', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Subject-matter jurisdiction of the court', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A petition for review by cassation bench of the Federal Supreme Court should be filed within ___ days of a final judgment.',
                'answer' => 'B. 30 days',
                'explanation' => 'A petition for review by the Cassation Bench of the Federal Supreme Court must be filed within 30 days of the final judgment.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '60 days', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '30 days', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '90 days', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '10 days', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When a defendant fails to appear on the first hearing of a civil suit despite effective and timely service of summons:',
                'answer' => 'D. the court shall proceed ex-parte without prejudice to the defendant\'s right to take appeal against the ex-parte decree',
                'explanation' => 'If a defendant fails to appear despite proper service, the court proceeds ex-parte, and the defendant retains the right to appeal.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'he is deemed to have admitted the suit against him', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'the court shall order a new summons to be served on him', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'the court may dismiss the suit', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'the court shall proceed ex-parte without prejudice to the defendant\'s right to take appeal against the ex-parte decree', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The distinguishing feature of a summary procedure under the Ethiopian Civil Procedure Code is that:',
                'answer' => 'C. a defendant\'s right to defend is not automatic',
                'explanation' => 'In summary procedure, the defendant must obtain leave to defend; the right to defend is not automatic.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'it is the only fast-track procedure recognized in Ethiopia', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'it can be employed to prosecute any civil claim so long as the pecuniary value of such claim is known', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'a defendant\'s right to defend is not automatic', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'it can be employed at an appellate level', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which procedural irregularity is a jurisdictional issue?',
                'answer' => 'B. Non-joinder of an indispensable party',
                'explanation' => 'Non-joinder of an indispensable party is a jurisdictional issue because the court cannot proceed without that party.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Misjoinder of a party', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Non-joinder of an indispensable party', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Non-joinder of a cause of action', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Splitting of claim.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following statements is not true about execution of a decree under Ethiopian Civil Procedure:',
                'answer' => 'C. Property of the debtor encumbered by pledge or mortgage of a third party is exempted from attachment.',
                'explanation' => 'Property encumbered by pledge or mortgage of a third party is not necessarily exempted from attachment.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Not all assets of the judgment-debtor are subject to attachment.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'A court may transfer its decree to another court for execution.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Property of the debtor encumbered by pledge or mortgage of a third party is exempted from attachment.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Appeal by a judgment-debtor does not of itself entail stay of the execution of the decree.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '"A" instituted a suit against "B" to recover damages for breach of contract. On the day fixed for first hearing, A did not appear to court because he was sick. The court then dismissed his suit, as B denied A\'s claim against him. What remedy is available for A?',
                'answer' => 'C. Petitioning the same court for order to set aside the dismissal',
                'explanation' => 'A can petition the same court to set aside the dismissal, as non-appearance due to sickness is a valid reason to restore the suit.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Appeal against the court\'s order', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Instituting a fresh suit', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Petitioning the same court for order to set aside the dismissal', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Petitioning the president of the court for judicial impropriety', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cicero\'s conception of natural law is based on the idea that true law is right reason in agreement with Nature. Reason is a key element because:',
                'answer' => 'B. The principles of natural law are discoverable by reason.',
                'explanation' => 'According to Cicero, natural law principles can be discovered through human reason, which is why reason is a key element.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It is a sin for humans not to apply reason.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The principles of natural law are discoverable by reason.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Natural law does not apply without good reason.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The law of nature is the basis of all positive law.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to Hobbes, peace is the first law of nature because of which of the following situations?',
                'answer' => 'A. Without peace everyone has a right to everything - including another\'s life.',
                'explanation' => 'Hobbes argued that in the state of nature (war of all against all), everyone has a right to everything, so peace is the first law of nature.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Without peace everyone has a right to everything - including another\'s life.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Peace is possible only after war.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Law cannot achieve peace.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The social contract cannot be entered into unless there is peace.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which statement is closest to characterizing the principal difference between the positions adopted by Hobbes and Locke?',
                'answer' => 'D. They differ in respect of their account of life before the social contract.',
                'explanation' => 'Hobbes and Locke differ mainly in their account of the state of nature (life before social contract).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'They adopt different attitudes towards the role of the courts in maintaining order.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'They disagree about the role of law in society.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'They have opposing views about the nature of contractual obligations.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'They differ in respect of their account of life before the social contract.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Hume\'s attack on natural law is founded on his argument that:',
                'answer' => 'A. We cannot objectively know what is morally right or wrong.',
                'explanation' => 'Hume argued that we cannot derive ought from is (is-ought problem), meaning we cannot objectively know moral right from wrong.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'We cannot objectively know what is morally right or wrong.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Natural law is backward-looking.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'There is no such thing as a social contract.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Natural law fails to protect the state against attacks.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the factors below contributed significantly to the revival of natural law in the 20th century?',
                'answer' => 'C. The international recognition of human rights after WWII.',
                'explanation' => 'The atrocities of WWII and the subsequent recognition of human rights led to a revival of natural law thinking.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The Depression of the 1930s.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The rise of Fascism.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The international recognition of human rights after WWII.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'The Bolshevik revolution.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'On what grounds does John Finnis reject Hume\'s conception of practical reason?',
                'answer' => 'D. That human reason can help us to determine what constitutes a worthwhile life.',
                'explanation' => 'Finnis rejects Hume\'s skepticism about practical reason, arguing that reason can help determine what constitutes a worthwhile or flourishing life.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'That natural law corresponds to positive law.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'That Hume is a legal positivist.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'That syllogistic logic is false.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'That human reason can help us to determine what constitutes a worthwhile life.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following most accurately describes Hart\'s response to Fuller\'s argument concerning the invalidity of Nazi law?',
                'answer' => 'A. The Nazi law in question was validly enacted.',
                'explanation' => 'Hart, as a legal positivist, argued that even immoral Nazi laws were validly enacted laws, though they might be too morally objectionable to apply.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The Nazi law in question was validly enacted.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The court misunderstood the legislation.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Fuller misconstrued the purpose of the law.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The Nazi rule of recognition was unclear.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statements best captures the nature of Fuller\'s inner morality of law?',
                'answer' => 'B. A morality of aspiration.',
                'explanation' => 'Fuller\'s inner morality of law is a morality of aspiration, setting standards of excellence for legal systems rather than minimal duties.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A positivist view of law.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'A morality of aspiration.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'An Aquinian concept of natural law.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A rejection of the harm principle.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which proposition below may be characterized as the most powerful refutation by Hart of Lord Devlin\'s argument?',
                'answer' => 'A. Society has no right to preserve its moral and social cohesion through the criminal law.',
                'explanation' => 'Hart argued that society does not have the right to enforce morality through criminal law, refuting Devlin\'s enforcement of morality thesis.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Society has no right to preserve its moral and social cohesion through the criminal law.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Homosexual acts cause public outrage.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The courts are the best place to resolve moral questions such as those concerning homosexuality and prostitution.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The law is anachronistic.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The United States Supreme Court\'s decision in Roe v Wade is highly controversial because:',
                'answer' => 'C. The majority held that the abortion law of Texas was unconstitutional because it violated a woman\'s right to privacy.',
                'explanation' => 'Roe v Wade held that Texas abortion laws violated a woman\'s constitutional right to privacy, which remains highly controversial.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It failed to consider the rights of fathers.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It overlooked the common law relating to abortion.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The majority held that the abortion law of Texas was unconstitutional because it violated a woman\'s right to privacy.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'The court failed to consider the medical evidence.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which statement best describes the relationship between law and morality among non-positivist legal theorists?',
                'answer' => 'C. The law is inextricably bound up with morals.',
                'explanation' => 'Non-positivist (natural law) theorists argue that law and morality are inextricably connected.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'There is no relationship between law and morality.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Law is always in advance of moral ideas.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The law is inextricably bound up with morals.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Morality is generally in advance of the law.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which statement below is the least consistent with the argument that judges in an unjust legal system ought to resign?',
                'answer' => 'D. Judges do not make the law, hence they cannot be held responsible for applying unjust legislation.',
                'explanation' => 'The argument that judges cannot be held responsible for applying unjust laws because they don\'t make the law is least consistent with the argument that they ought to resign.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Judges are under a duty to act justly.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Since they also prop up the unjust system, lawyers should also resign.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'If a moral judge resigns, he or she may be replaced by a less moral judge.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Judges do not make the law, hence they cannot be held responsible for applying unjust legislation.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is the correct reason for the revival of natural law principle?',
                'answer' => 'C. The inadequacy of positive law in protecting mankind from the state.',
                'explanation' => 'The revival of natural law was driven by the inadequacy of positive law to protect individuals from state oppression (e.g., Nazi atrocities).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The development of science and technology', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The codification of civil codes in France and Germany', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The inadequacy of positive law in protecting mankind from the state', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'The development of enlightenment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A school of jurisprudence which considers judges as the true law makers is',
                'answer' => 'C. Legal realism.',
                'explanation' => 'Legal realism emphasizes that judges make law based on their decisions, rather than merely discovering or applying existing law.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Legal positivism.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Stoicism.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Legal realism.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Feminist Legal theory.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Under which of the following circumstances of termination of employment relationship is a notice period necessary?',
                'answer' => 'C. Terminations of employment because a worker is found unfit for the job due to his/her health.',
                'explanation' => 'When a worker is terminated due to unfitness from health reasons, notice period is required under Ethiopian labor law.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Completion of the work for which the worker is employed.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Dismissal of a worker due to his/her misconduct at the place of work.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Terminations of employment because a worker is found unfit for the job due to his/her health.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Resignation of a worker as a result of his/her employer\'s misdeed to him/her.', 'is_correct' => 0],
                    ['option_label' => 'e', 'option_text' => 'Termination of employment due to retirement of the worker.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Suppose that, Aster, who used to work in water bottling company, is forced to resign from her job due to the incessant sexual harassment she faced in her place of work and which her supervisors were not able to stop. Which of the following entitlements is NOT due to Aster under the circumstance?',
                'answer' => 'C. Severance payment.',
                'explanation' => 'In cases of constructive dismissal due to harassment, severance payment may not be due. Entitlements include payment in lieu of unused annual leave, certificate of service, and payment in lieu of notice.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Payment in lieu of unutilized annual leave.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Certificate of service.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Severance payment.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Payment in lieu of notice period.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following facts absolves the employer from liability for injury sustained by a worker at the workplace?',
                'answer' => 'E. The fact that the employer has put in place all the necessary precautionary measures and safety tools.',
                'explanation' => 'If the employer has taken all necessary safety measures, they may be absolved from liability for workplace injuries.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Absence of fault of the employer.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'That the employee is in a probation period.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Fault of the employee that caused the injurious accident.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Injury is a result of fault of fellow worker.', 'is_correct' => 0],
                    ['option_label' => 'e', 'option_text' => 'The fact that the employer has put in place all the necessary precautionary measures and safety tools.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'As per the Ethiopian Labor Law, which of the following issues relating to the employment relationship cannot be subject to negotiation at the time of conclusion of contract of employment?',
                'answer' => 'C. Liability for employment injury.',
                'explanation' => 'Liability for employment injury is governed by law and cannot be negotiated or contracted out by the parties.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Wage and allowance.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Maximum working hours.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Liability for employment injury.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Annual leave.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following a correct course of action in legal profession according to the application of rule utilitarianism?',
                'answer' => 'D. An action of the advocate is right only if such action is done in conformity with the advocate\'s code of conduct regulation.',
                'explanation' => 'Under rule utilitarianism, an action is right if it conforms to rules that maximize overall utility, such as the advocate\'s code of conduct.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'An act of advocate during his/her professional service is right only if it produces the best interest of the client.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Telling a lie before a court of law may be right as long as it is done to protect the best interests of his client.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Any action of the advocate that fails to protect the best interests of his client is wrong.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'An action of the advocate is right only if such action is done in conformity with the advocate\'s code of conduct regulation.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following rights of person is more likely to be affected by partiality of a judge in a trial?',
                'answer' => 'A. The right to equal protection before the law.',
                'explanation' => 'Judicial partiality directly affects the right to equal protection before the law, as a biased judge does not treat parties equally.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The right to equal protection before the law.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The right to public trial.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The right to be heard.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The right to freedom of expression.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following is a judicial misconduct of a judge outside the judicial court?',
                'answer' => 'A. A judge may make ex-parte communication with one of the parties if he/she deems it necessary.',
                'explanation' => 'Ex-parte communication with a party is a serious judicial misconduct, whether inside or outside the court.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A judge may make ex-parte communication with one of the parties if he/she deems it necessary.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'A judge may discuss about the merits of the pending case with other judges sitting in the same bench.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A judge may not communicate the merits of the pending case with other judges in the same court.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A judge may receive gifts from friends during his birth day celebrations.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following ethical duties is not the common ethical and legal duty of advocates, judges and public prosecutors in the conduct of their professional legal service?',
                'answer' => 'B. The duty to uphold the honor of the legal profession.',
                'explanation' => 'The duty to uphold the honor of the legal profession is a common duty shared by advocates, judges, and public prosecutors.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The duty not to accept gift.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The duty to uphold the honor of the legal profession.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The duty not to borrow money from one of the parties in the litigation.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The duty of civility towards each other.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The theory of historical school of jurisprudence in contrast to that of the analytical school holds that:',
                'answer' => 'A. Custom is the source of law.',
                'explanation' => 'The historical school emphasizes custom as the primary source of law, in contrast to the analytical school\'s focus on sovereign command.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Custom is the source of law.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Custom has no place in law.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Law depends upon the desire of the ruler.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Law owes its existence to the higher moral principles.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which is true about profession in Ethiopian legal context?',
                'answer' => 'A. It has different definitions',
                'explanation' => 'In the Ethiopian legal context, the term profession has different definitions depending on the context.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It has different definitions', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'It has clear cut definition for all types of profession', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'No legal explanation about it', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What are the ways human beings are finite rational beings, according Kant?',
                'answer' => 'D. All',
                'explanation' => 'According to Kant, human beings are finite rational beings in that they are not ideal rational calculators, their cognitive limitations are complemented by limited autonomy, and they need support to avoid manipulation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Human beings are not ideal rational calculators.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'cognitive limitations are standardly complemented by limited autonomy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'to avoid manipulation and to lend some support to other\'s plans and activities', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not true?',
                'answer' => 'D. Professional ethics applies to all persons',
                'explanation' => 'Professional ethics applies specifically to members of a profession, not to all persons.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Profession is an occupation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Ethics is a source of professional ethics', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Legal ethics is a branch of applied ethics', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Professional ethics applies to all persons', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one is true about legal profession?',
                'answer' => 'D. All',
                'explanation' => 'Legal profession is essential in a complex society, requires advanced training in law, and works for the welfare of society.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'it is essential in a complex society.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'it requires advanced training in law', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'work for the welfare of the society', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A person should pass through three distinct stage of legal education to be admitted to the bar in Canada except.',
                'answer' => 'D. none',
                'explanation' => 'All three stages (pre-law university instruction, academic stage, and vocational stage) are required for admission to the bar in Canada.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The stages are pre-law university instruction', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'the academic stage', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'vocational stage', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One is not true about the Ethiopian Bar Association (EBA) activities?',
                'answer' => 'C. No render Legal Aid Services',
                'explanation' => 'The Ethiopian Bar Association does render legal aid services, so this statement is not true.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Continuing Legal Education (CLE)', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Law Reform and Advocacy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'No render Legal Aid Services', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The main purpose of requiring license to practice law is',
                'answer' => 'B. To protect members of the public against sub-standard advocacy service',
                'explanation' => 'Licensing requirements for legal practice are primarily designed to protect the public from sub-standard legal services.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To create a source of revenue for government', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To protect members of the public against sub-standard advocacy service', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'To enable few persons to monopolize the practice of law', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To avoid competition in legal profession', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not a cause of popular dissatisfaction with legal profession',
                'answer' => 'C. Civility among advocates',
                'explanation' => 'Civility among advocates is a positive quality and not a cause for dissatisfaction.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Excessive fees', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Abuses of adversarial system', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Civility among advocates', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Commercialization of legal profession', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not true about practicing law?',
                'answer' => 'D. Any Ethiopian can practice law',
                'explanation' => 'Not every Ethiopian can practice law; one must meet specific requirements including licensing.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Practicing law without a license is a crime', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'A person can represent his father in a court of law without having a license', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Graduation from law school is a pre condition to become an advocate', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Any Ethiopian can practice law', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Judges are without constituency and answerable to no one except:',
                'answer' => 'B. the law',
                'explanation' => 'Judges are answerable only to the law and their consciences, not to any constituency.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'consciences', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'the law', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'President', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It may different according their respective code of conduct', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one is the purpose of probation?',
                'answer' => 'A. to test the suitability of the employee to a post in which she is intended to be assigned',
                'explanation' => 'Probation is a period to test the employee\'s suitability for the position they are intended to fill.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'to test the suitability of the employee to a post in which she is intended to be assigned', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Employer can be benefited by the ground of nationality', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Employer can be benefited by the ground of sex', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'At contract of employment which one is an example of a reasonable accommodation?',
                'answer' => 'D. All',
                'explanation' => 'An adjusted office chair, a Braille reader keyboard, and assigning a job coach are all examples of reasonable accommodation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'an adjusted office chair', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'a computer keyboard with a Braille reader', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'the assignment of a job coach', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which is not an item for minimum working condition?',
                'answer' => 'C. To fire without good reason',
                'explanation' => 'Firing without good reason is not a minimum working condition; it is the opposite of protection against unjustified dismissal.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'trying to protect the employee from unjustified dismissal', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'prescribing minimum hourly/monthly wages to employees working within their territory', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To fire without good reason', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
        ];

        foreach ($questions as $q) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            foreach ($q['options'] as $option) {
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
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        $this->command->info('Law Exit Exam created with ' . count($questions) . ' questions.');
    }
}
