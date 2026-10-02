<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LawExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10036;
        $courseId = 240;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id') ?? 2;
        $userId = DB::table('users')->value('id') ?? 1;

        // Create Law department under School of Law (college_id: 8)
        $departmentId = DB::table('departments')->where('topic_name', 'Law')->value('id');
        if (!$departmentId) {
            $departmentId = DB::table('departments')->insertGetId([
                'name' => 'Law',
                'college_id' => 8,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Create course
        DB::table('courses')->insertOrIgnore([
            'id' => $courseId,
            'name' => 'LL.B Exit Exam Preparation',
            'code' => 'LAW-501',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Upsert exam
        DB::table('exams')->updateOrInsert(
            ['id' => $examId],
            [
                'exam_title' => 'Ethiopian LL.B National Exit Examination',
                'description' => '100 advanced case-based and statute/application MCQs covering Private Law, Public Law, Procedure & Skills, and Miscellaneous areas of Ethiopian law.',
                'total_time' => 180,
                'department_id' => $departmentId,
                'course_id' => $courseId,
                'category_id' => $categoryId,
                'is_active' => true,
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Clean up previous questions for idempotency
        $oldQuestionIds = DB::table('exam_questions')
            ->where('exam_id', $examId)
            ->pluck('question_id');
        if ($oldQuestionIds->isNotEmpty()) {
            DB::table('question_options')->whereIn('question_id', $oldQuestionIds)->delete();
            DB::table('questions')->whereIn('id', $oldQuestionIds)->delete();
            DB::table('exam_questions')->where('exam_id', $examId)->delete();
        }

        $order = 0;

        $questions = [
            // ═══════════════════════════════════════════════════════
            // THEME I — PRIVATE LAW
            // A. LAW OF SUCCESSION (Q1–Q4)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'Abebe died leaving a house, a bank account, several movable assets and an outstanding personal debt. Before his death, he had entered into a valid contract requiring him to deliver certain goods to a purchaser. His son argues that all contractual obligations automatically disappear upon death because the person who entered the contract is no longer alive. Which is the best legal analysis?',
                'answer' => 'C. Rights and obligations that are transmissible may form part of the succession, while strictly personal rights or obligations may terminate',
                'explanation' => 'Death does not automatically extinguish every legal relationship of the deceased. The central question is whether the particular right or obligation is transmissible.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'All obligations automatically terminate upon death because contractual obligations are strictly personal', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Only property belonging to the deceased passes to heirs; contractual obligations can never pass', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Rights and obligations that are transmissible may form part of the succession, while strictly personal rights or obligations may terminate', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'All obligations pass to heirs without regard to their legal nature', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Hassan died intestate. Before his death, he had transferred a substantial amount of property to one of his children. After his death, another heir argues that the previous transfer must automatically be ignored because property given during the deceased\'s lifetime can never affect succession. What should the lawyer examine first?',
                'answer' => 'B. The applicable rules governing lifetime dispositions, succession, and protection of legally recognized heirship interests',
                'explanation' => 'The legal effect of an inter vivos disposition cannot be determined simply by calling it an inheritance. The lawyer must examine the validity and nature of the transfer.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether all lifetime transfers are automatically invalid after death', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The applicable rules governing lifetime dispositions, succession, and protection of legally recognized heirship interests', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Whether the recipient was the oldest child', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the deceased verbally promised to leave the property to another heir', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Desta executed a testamentary document while seriously ill. After his death, one beneficiary challenges the document, arguing that the deceased lacked the necessary capacity at the relevant time. Another beneficiary responds that the document must be valid because it bears the deceased\'s signature. Which issue is most decisive?',
                'answer' => 'B. Whether the deceased possessed the required testamentary capacity and complied with applicable formal requirements',
                'explanation' => 'Signature alone does not resolve testamentary validity. Capacity and compliance with legally prescribed formalities must be examined.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether the document contains more than two beneficiaries', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Whether the deceased possessed the required testamentary capacity and complied with applicable formal requirements', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Whether the beneficiaries approved the document before death', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the deceased owned immovable property', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Mulugeta intentionally caused the death of his father in order to accelerate inheritance. After the father\'s death, Mulugeta claims that he is still entitled to inherit because he is a biological child. Which principle is most directly relevant?',
                'answer' => 'B. The law may exclude a person from succession where legally recognized grounds of unworthiness exist',
                'explanation' => 'Succession rights are not necessarily absolute. Legally recognized grounds of unworthiness can affect a person\'s ability to succeed.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Biological relationship always creates an unconditional right to inherit', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The law may exclude a person from succession where legally recognized grounds of unworthiness exist', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'A criminal act can never affect civil succession rights', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Succession depends exclusively on the deceased\'s religious affiliation', 'is_correct' => 0],
                ],
            ],

            // B. FAMILY LAW (Q5–Q8)
            [
                'question_text' => 'Kebede and Hana were married under a legally recognized form of marriage. During the marriage, Kebede purchased a substantial asset using income generated during the marriage. After separation, Kebede argues that the asset belongs exclusively to him because the registration document bears only his name. What should the court primarily investigate?',
                'answer' => 'B. The applicable matrimonial property regime and the circumstances under which the property was acquired',
                'explanation' => 'Registration in one spouse\'s name does not necessarily answer every matrimonial-property question. The applicable property regime and source and circumstances of acquisition must be considered.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Only the name appearing on the registration document', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The applicable matrimonial property regime and the circumstances under which the property was acquired', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Which spouse has more relatives', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Which spouse first requested divorce', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A couple separates after having a six-year-old child. Both parents request custody. The father argues that custody should automatically go to him because he earns more money. The mother argues that custody should automatically go to her because she is the mother. Which approach is legally preferable?',
                'answer' => 'C. The court should apply the governing child-related legal standards, including the child\'s interests and relevant circumstances',
                'explanation' => 'Custody is not determined simply by gender or income. The court must apply the applicable legal standards and evaluate the child\'s interests.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Custody must automatically go to the higher-income parent', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Custody must automatically go to the mother', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The court should apply the governing child-related legal standards, including the child\'s interests and relevant circumstances', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Custody should automatically be divided according to each parent\'s income', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A husband and wife sign an agreement concerning their property rights. Several years later, one spouse argues that the agreement should be enforced even though part of it conflicts with a mandatory legal rule. What is the strongest legal response?',
                'answer' => 'C. The agreement must be examined against mandatory family-law requirements; contractual autonomy is subject to legal limits',
                'explanation' => 'Private agreements cannot override mandatory legal rules. Contractual autonomy in family law is subject to legal limits.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Private agreement always overrides mandatory law', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Marriage agreements are never legally enforceable', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The agreement must be examined against mandatory family-law requirements; contractual autonomy is subject to legal limits', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The agreement automatically becomes constitutional law', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A man claims that he is the biological father of a child. The mother disputes the claim. The man presents photographs of himself with the child, while the mother presents evidence concerning the circumstances of the child\'s birth. What should the court primarily do?',
                'answer' => 'C. Apply the legally recognized methods of establishing paternity and assess admissible evidence',
                'explanation' => 'Paternity must be established through legally recognized methods and admissible evidence.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Decide paternity solely from photographs', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Decide paternity solely from the mother\'s statement', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Apply the legally recognized methods of establishing paternity and assess admissible evidence', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Presume that the person making the claim is the father', 'is_correct' => 0],
                ],
            ],

            // C. LAW OF CONTRACTS (Q9–Q16)
            [
                'question_text' => 'Alemu offers to sell 500 quintals of wheat to Biruk at a specified price and states that the offer will remain open for ten days. On day three, Alemu sells the wheat to another buyer. On day five, Biruk attempts to accept the original offer. Which issue should be examined first?',
                'answer' => 'B. Whether a legally effective offer existed and whether it remained capable of acceptance',
                'explanation' => 'The formation question is whether there was a legally effective offer and whether it remained open and capable of acceptance.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether Biruk has already acquired ownership of the wheat', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Whether a legally effective offer existed and whether it remained capable of acceptance', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Whether Biruk is Alemu\'s relative', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the wheat was stored in a warehouse', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A construction company signs a contract to construct a building for ETB 12 million. The contract contains a clause requiring completion within 12 months. After eight months, the contractor stops work because construction costs have increased. The contractor argues that increased costs automatically discharge its obligation. Which is the best response?',
                'answer' => 'B. The parties\' original allocation of risk and the applicable legal rules concerning performance and contractual relief must be examined',
                'explanation' => 'Increased costs do not automatically discharge contractual obligations. Risk allocation and applicable legal rules must be examined.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Any increase in cost automatically terminates contractual obligations', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The parties\' original allocation of risk and the applicable legal rules concerning performance and contractual relief must be examined', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Price increases are irrelevant under all circumstances', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The contractor automatically becomes the owner of the building', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A buyer purchases machinery after the seller falsely represents that the machinery has never been used. The buyer later discovers that it was heavily used before the sale. Which issue is most directly raised?',
                'answer' => 'A. Whether the buyer\'s consent was affected by legally relevant misrepresentation or defect in consent',
                'explanation' => 'False statements concerning a material fact may affect the validity of consent and create contractual consequences.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether the buyer\'s consent was affected by legally relevant misrepresentation or defect in consent', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether the buyer automatically acquired criminal liability', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the seller inherited the machinery', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the machinery is immovable property', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A contract requires a supplier to deliver medical equipment by June 1. The supplier delivers on June 20. The purchaser had informed the supplier that the equipment was needed for a scheduled medical program beginning June 5. Which factor is particularly important when assessing the consequences of late performance?',
                'answer' => 'A. Whether time was legally relevant to the contractual obligation and what consequences the delay caused',
                'explanation' => 'Whether time is of the essence and what consequences the delay caused are critical factors.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether time was legally relevant to the contractual obligation and what consequences the delay caused', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether the supplier has a large family', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the purchaser owns other equipment', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the contract was typed rather than handwritten', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A party signs a contract because the other party threatens unlawful harm unless the agreement is signed immediately. Which legal issue should receive priority?',
                'answer' => 'A. Whether the agreement was freely and validly consented to',
                'explanation' => 'Duress or coercion may vitiate consent and render a contract voidable.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether the agreement was freely and validly consented to', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether the contract was printed in blue ink', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the parties live in the same town', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the agreement contains more than five clauses', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Company X contracts with Company Y to supply 10,000 units. The contract contains an exclusion clause drafted by X. A dispute arises over whether the clause excludes liability for X\'s own serious contractual misconduct. Which approach is most appropriate?',
                'answer' => 'C. Interpret the clause within the contract and applicable mandatory legal limits',
                'explanation' => 'Exclusion clauses must be interpreted in context and are subject to mandatory legal limits.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Interpret the clause without considering the rest of the contract', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Automatically enforce every exclusion clause', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Interpret the clause within the contract and applicable mandatory legal limits', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Automatically invalidate every exclusion clause', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A buyer refuses to pay because the seller delivered goods that materially differ from the contractual specifications. The seller argues that payment is due because the goods have some economic value. Which legal issue should dominate?',
                'answer' => 'A. Whether the seller has substantially performed the contractual obligation required by the agreement and applicable law',
                'explanation' => 'Substantial performance and conformity with contractual specifications are key issues.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether the seller has substantially performed the contractual obligation required by the agreement and applicable law', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether the goods are attractive', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the seller needs money', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the buyer has previously purchased similar goods', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A lawyer is drafting a long-term supply contract for an Ethiopian manufacturing company. Which drafting approach best reduces future litigation?',
                'answer' => 'B. Define performance standards, delivery, payment, breach, remedies, force majeure, termination and dispute resolution with appropriate precision',
                'explanation' => 'Clear and comprehensive drafting reduces ambiguity and future disputes.',
                'bloom' => 'create',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Use broad expressions and leave performance standards undefined', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Define performance standards, delivery, payment, breach, remedies, force majeure, termination and dispute resolution with appropriate precision', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Avoid identifying the parties\' obligations', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Allow one party to change any term orally without documentation', 'is_correct' => 0],
                ],
            ],

            // D. EXTRA-CONTRACTUAL OBLIGATIONS (Q17–Q20)
            [
                'question_text' => 'A driver traveling at excessive speed strikes a pedestrian at a marked crossing. The pedestrian suffers a fractured leg. The driver argues that the pedestrian should recover nothing because there was no contract between them. Which is the strongest response?',
                'answer' => 'B. Extra-contractual liability may arise independently of contractual relations where the legal requirements are satisfied',
                'explanation' => 'Extra-contractual (tort) liability arises from wrongful conduct independent of contractual relations.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Civil liability requires a contract in every case', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Extra-contractual liability may arise independently of contractual relations where the legal requirements are satisfied', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Only criminal courts can recognize physical injury', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A pedestrian automatically assumes all risks of road traffic', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A factory releases chemical waste into a river. Farmers downstream claim that their crops were damaged. The factory denies responsibility, arguing that several other factories operate upstream. Which issue becomes particularly important?',
                'answer' => 'A. Causation between the defendant\'s conduct and the alleged damage',
                'explanation' => 'Causation is a critical element of extra-contractual liability.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Causation between the defendant\'s conduct and the alleged damage', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The marital status of the farmers', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The nationality of the factory manager', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the farmers have written employment contracts', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A physician negligently fails to take a medically necessary precaution, and a patient suffers harm. The physician argues that the patient would have had some risk of harm even with proper treatment. What must a court carefully examine?',
                'answer' => 'B. The applicable standard of care, breach, causation and legally compensable damage',
                'explanation' => 'Medical negligence requires examination of duty, breach, causation, and damage.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Only whether the physician is employed', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The applicable standard of care, breach, causation and legally compensable damage', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Only the patient\'s financial status', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the patient signed a marriage certificate', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Abebe intentionally destroys a competitor\'s property after a business dispute. He argues that the competitor had previously behaved unfairly toward him. Which conclusion is strongest?',
                'answer' => 'B. Intentional unlawful interference may create liability; personal dissatisfaction does not itself justify the conduct',
                'explanation' => 'Previous unfairness does not justify intentional destruction of property.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Previous unfairness automatically creates a right to destroy property', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Intentional unlawful interference may create liability; personal dissatisfaction does not itself justify the conduct', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Commercial competitors have no legal protection', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Property damage is purely a criminal issue and can never generate civil consequences', 'is_correct' => 0],
                ],
            ],

            // E. PROPERTY LAW (Q21–Q26)
            [
                'question_text' => 'Tesfaye has occupied a parcel of land for several years and constructed a house on it. Another person produces documentation claiming a superior legal right to the property. Tesfaye argues that long possession alone conclusively proves ownership. What should the lawyer advise?',
                'answer' => 'C. The legal significance of possession must be distinguished from title or ownership, and the applicable property rules must be examined',
                'explanation' => 'Possession and ownership are legally distinct concepts.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Possession and ownership are legally identical in every circumstance', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Possession is legally irrelevant', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The legal significance of possession must be distinguished from title or ownership, and the applicable property rules must be examined', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The person with the larger house automatically owns the land', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A farmer sells an asset to another person. The parties agree on the price, but the transaction concerns property for which the law requires particular formalities. The buyer argues that agreement on price and object is sufficient in every case. What is the better approach?',
                'answer' => 'B. Formal and substantive legal requirements must be examined according to the nature of the property and transaction',
                'explanation' => 'Property transactions may require specific formalities depending on the nature of the property.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Every property transaction becomes valid solely through oral agreement', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Formal and substantive legal requirements must be examined according to the nature of the property and transaction', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Property law never imposes formal requirements', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Payment always cures every defect', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A tenant occupies a building under a valid lease. During the lease, the landlord attempts to remove the tenant without following the applicable legal procedure, arguing that ownership gives the landlord an unrestricted right to immediate possession. Which principle is most relevant?',
                'answer' => 'B. The landlord\'s ownership must be considered together with the tenant\'s legally protected possessory and contractual rights',
                'explanation' => 'Ownership rights must be balanced against the tenant\'s legally protected possessory and contractual rights.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ownership automatically permits any method of recovery', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The landlord\'s ownership must be considered together with the tenant\'s legally protected possessory and contractual rights', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'A tenant has stronger rights than an owner in every circumstance', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A lease transfers ownership automatically', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Two neighboring landowners disagree over a boundary. Each produces a document supporting a different boundary line. Which evidence is likely to be most important?',
                'answer' => 'B. Legally relevant title, registration, survey and other admissible property evidence',
                'explanation' => 'Boundary disputes require examination of legally relevant property evidence.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The personal reputation of the owners', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Legally relevant title, registration, survey and other admissible property evidence', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Which owner has more employees', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Which owner purchased a vehicle first', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A person discovers that another person is attempting to sell property that the first person claims to own. Before advising the client to sue, the lawyer should first:',
                'answer' => 'A. Verify the client\'s legal interest and identify the appropriate property remedy',
                'explanation' => 'The lawyer must first establish the client\'s legal standing and identify the appropriate remedy.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Verify the client\'s legal interest and identify the appropriate property remedy', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Immediately threaten the alleged seller', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Publish the dispute on social media', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Destroy the seller\'s documents', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A property owner grants another person a limited right to use part of the property for a specified purpose. The user later claims that the arrangement gave him unrestricted ownership. What is the best legal analysis?',
                'answer' => 'B. The scope and legal nature of the right granted must be determined from the transaction and applicable property law',
                'explanation' => 'The scope of a use right must be determined from the transaction and applicable law.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Every use right is equivalent to ownership', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The scope and legal nature of the right granted must be determined from the transaction and applicable property law', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Use always creates ownership', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ownership automatically disappears when another person uses property', 'is_correct' => 0],
                ],
            ],

            // F. MERCANTILE & BUSINESS ORGANIZATIONS (Q27–Q34)
            [
                'question_text' => 'Three individuals establish a business. One contributes money, another contributes equipment, and the third contributes specialized expertise. Later, they disagree over who bears business losses. What should the lawyer determine first?',
                'answer' => 'B. The legal form of the organization and the governing rules concerning contributions, management, liability and losses',
                'explanation' => 'The legal form determines the rules governing contributions, liability, and loss allocation.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Which contributor is oldest', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The legal form of the organization and the governing rules concerning contributions, management, liability and losses', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Who contributed the most emotionally', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Who lives closest to the business', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A company director signs a major loan agreement without obtaining approval required under the company\'s governing documents. The lender argues that the director\'s title automatically gives unlimited authority. What is the most important legal issue?',
                'answer' => 'A. The director\'s actual or apparent authority and the legal consequences of exceeding internal powers',
                'explanation' => 'Director authority and its limits are critical in corporate law.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The director\'s actual or apparent authority and the legal consequences of exceeding internal powers', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The director\'s marital status', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the company has a website', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the director owns shares in another company', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A shareholder uses confidential company information to purchase property personally, knowing that the company was considering purchasing the same property. Which legal concern is strongest?',
                'answer' => 'A. Potential conflict of interest and breach of fiduciary or organizational duties',
                'explanation' => 'Using confidential company information for personal gain raises conflict of interest and fiduciary duty concerns.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Potential conflict of interest and breach of fiduciary or organizational duties', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Succession', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Family law', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Criminal jurisdiction automatically', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A trader repeatedly purchases goods from abroad and resells them commercially in Ethiopia. A dispute arises concerning whether the transaction should be viewed merely as an isolated private sale. Which factor is most relevant?',
                'answer' => 'A. The commercial character and organized nature of the trader\'s activity',
                'explanation' => 'Commercial character and organized activity are relevant to determining the nature of the transaction.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The commercial character and organized nature of the trader\'s activity', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The trader\'s age alone', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The trader\'s marital status', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The trader\'s place of birth', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A company\'s management intentionally fails to maintain legally required records because proper records might reveal financial irregularities. What is the strongest legal concern?',
                'answer' => 'A. Failure of corporate compliance and possible consequences arising from concealment or improper recordkeeping',
                'explanation' => 'Failure to maintain required records raises compliance and concealment concerns.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Failure of corporate compliance and possible consequences arising from concealment or improper recordkeeping', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The company automatically dissolves in every case', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'All shareholders become criminally liable automatically', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The records have no legal significance', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Company A purchases goods from Company B. Company B\'s sales representative signs the agreement. Later B argues that the representative lacked internal authority. Which question should be resolved before determining whether B is bound?',
                'answer' => 'A. Whether the representative had relevant authority and what effect the transaction has under applicable agency/business rules',
                'explanation' => 'Agency authority and its legal effects must be determined.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether the representative had relevant authority and what effect the transaction has under applicable agency/business rules', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether the representative was married', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the representative owned property', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the representative was older than the buyer', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A minority shareholder claims that directors approved a transaction benefiting a company controlled by one of the directors. The directors argue that the transaction was commercially profitable. What should the court primarily examine?',
                'answer' => 'B. Whether the transaction complied with applicable governance, conflict-of-interest and fiduciary requirements',
                'explanation' => 'Governance, conflict-of-interest, and fiduciary requirements must be examined.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Profitability alone', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Whether the transaction complied with applicable governance, conflict-of-interest and fiduciary requirements', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Whether the minority shareholder owns a house', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the directors were relatives', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An Ethiopian lawyer is advising an entrepreneur choosing between two forms of business organization. The client wants limited exposure to personal liability but also wants a particular governance structure. Which advice is most legally sound?',
                'answer' => 'B. Compare the available forms regarding liability, management, capital, legal personality, compliance and exit consequences',
                'explanation' => 'Comprehensive comparison of legal forms is essential for sound advice.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Recommend the form with the shortest registration process without further analysis', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Compare the available forms regarding liability, management, capital, legal personality, compliance and exit consequences', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Recommend whichever structure is most popular', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Tell the client that all business organizations create identical legal consequences', 'is_correct' => 0],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // THEME II — PUBLIC LAW
            // A. CONSTITUTIONAL LAW (Q35–Q38)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'A regional government issues a regulation that directly conflicts with a constitutional right. A government official argues that the regulation must be obeyed because it was issued by a legitimate governmental authority. Which principle provides the strongest response?',
                'answer' => 'B. All subordinate laws and governmental actions must conform to the Constitution',
                'explanation' => 'The Constitution is the supreme legal framework, and governmental authority is exercised within constitutional limits.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Governmental authority is unlimited once an official acts in an administrative capacity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'All subordinate laws and governmental actions must conform to the Constitution', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Administrative regulations automatically override constitutional rights', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Constitutional rights apply only to private persons', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The federal government and a regional state disagree over whether a particular governmental function belongs to the federal or regional level. Which legal approach is most appropriate?',
                'answer' => 'C. The constitutional allocation of legislative, executive and judicial powers must be examined',
                'explanation' => 'Federalism requires examination of constitutional power allocation.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The federal government always has authority over every matter', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The regional state always has authority over every matter occurring within its territory', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The constitutional allocation of legislative, executive and judicial powers must be examined', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The dispute should be resolved by whichever government acts first', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A public authority restricts a citizen\'s constitutional right by citing administrative convenience but cannot identify a clear legal basis for the restriction. Which question should the court prioritize?',
                'answer' => 'B. Whether the restriction has a constitutionally and legally valid basis and satisfies applicable limitations',
                'explanation' => 'Rights restrictions must have a lawful and constitutionally valid basis.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether the official personally believes the restriction is useful', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Whether the restriction has a constitutionally and legally valid basis and satisfies applicable limitations', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Whether most citizens support the official', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the citizen owns property', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Parliament passes legislation affecting a constitutionally protected right. A litigant challenges the legislation. Which statement best reflects the Ethiopian constitutional framework?',
                'answer' => 'B. Constitutional rights and the constitutional order impose legal limits on governmental power',
                'explanation' => 'The constitutional order imposes legal limits on all governmental power, including legislative power.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Parliament\'s legislative authority is unlimited', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Constitutional rights and the constitutional order impose legal limits on governmental power', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Courts may ignore the Constitution whenever legislation is clear', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Individual rights exist only when Parliament expressly creates them', 'is_correct' => 0],
                ],
            ],

            // B. CRIMINAL LAW (Q39–Q46)
            [
                'question_text' => 'Bekele strikes a person during a dispute. He claims that he acted in self-defense. Evidence shows that the other person had already stopped attacking and was walking away when Bekele struck him. Which issue is most important?',
                'answer' => 'A. Whether the response remained within the legal requirements of self-defense',
                'explanation' => 'Self-defense requires proportionality and necessity.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether the response remained within the legal requirements of self-defense', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether Bekele had previously argued with the person', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether Bekele was physically stronger', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether Bekele disliked the victim', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A person takes another person\'s property intending permanently to deprive the owner of it. He later argues that he should not be criminally liable because he returned the property after learning that police were investigating. What should the court examine?',
                'answer' => 'B. The elements of the offense, including the relevant conduct and mental element at the time of taking',
                'explanation' => 'Criminal liability depends on the elements at the time of the offense.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Only whether the property was eventually returned', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The elements of the offense, including the relevant conduct and mental element at the time of taking', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Whether the accused apologized', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the victim forgave him', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Abebe intentionally gives a loaded firearm to his friend, knowing that the friend plans to use it to kill another person. The friend commits the killing. Which issue should be analyzed?',
                'answer' => 'B. Whether Abebe\'s conduct satisfies the applicable rules of participation or complicity',
                'explanation' => 'Aiding and abetting requires analysis of the applicable complicity rules.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Only whether Abebe physically pulled the trigger', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Whether Abebe\'s conduct satisfies the applicable rules of participation or complicity', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Whether Abebe was related to the victim', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether Abebe owned the firearm legally', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A defendant is charged with an offense requiring intentional conduct. Evidence establishes that the prohibited result occurred, but the prosecution cannot establish the defendant\'s required mental state. Which conclusion is strongest?',
                'answer' => 'B. Criminal liability must be assessed against all required elements, including the legally required mental element',
                'explanation' => 'Both actus reus and mens rea must be established for criminal liability.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The result alone necessarily establishes criminal responsibility', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Criminal liability must be assessed against all required elements, including the legally required mental element', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The victim\'s injury automatically proves intent', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Intent is irrelevant whenever harm occurs', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A person begins executing a criminal plan but voluntarily abandons the plan before completing the offense. The legal consequences depend on the specific offense and circumstances. What should the court primarily determine?',
                'answer' => 'A. Whether the facts satisfy the applicable rules governing attempt, abandonment and completed offenses',
                'explanation' => 'Attempt and abandonment rules vary by jurisdiction and offense.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether the facts satisfy the applicable rules governing attempt, abandonment and completed offenses', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether the accused has a university degree', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the victim forgave the accused', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the accused has previously married', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A person unlawfully enters another person\'s premises at night intending to commit a serious offense. Before carrying out the intended offense, police arrest him. Which legal distinction is particularly important?',
                'answer' => 'A. Whether the conduct constitutes preparation, attempt, or another completed offense under the applicable criminal law',
                'explanation' => 'The distinction between preparation and attempt is critical in criminal law.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether the conduct constitutes preparation, attempt, or another completed offense under the applicable criminal law', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether the accused owns another house', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the police officer personally disliked him', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the accused had a civil contract with the victim', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A defendant claims that he committed an unlawful act because he was subjected to circumstances that legally qualify as coercion. The prosecution disputes this. What is the proper judicial approach?',
                'answer' => 'C. Determine whether the factual and legal requirements of the defense are satisfied',
                'explanation' => 'The court must examine whether coercion defense requirements are met.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Accept the defense automatically', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Reject the defense automatically', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Determine whether the factual and legal requirements of the defense are satisfied', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Decide the issue according to public opinion', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A prosecutor proves that the accused committed the physical act charged but fails to establish a legally required circumstance forming part of the offense. What should the defense emphasize?',
                'answer' => 'B. The prosecution\'s failure to establish all elements required for criminal liability',
                'explanation' => 'The prosecution must prove all elements of the offense.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The accused\'s wealth', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The prosecution\'s failure to establish all elements required for criminal liability', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The accused\'s employment', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The victim\'s political affiliation', 'is_correct' => 0],
                ],
            ],

            // C. TAX LAW (Q47–Q53)
            [
                'question_text' => 'A business maintains two sets of financial records. One set accurately records sales; the second deliberately omits substantial cash transactions. The second set is submitted to the tax authority. Which legal characterization is most likely?',
                'answer' => 'B. Potential tax evasion or unlawful concealment of taxable income',
                'explanation' => 'Deliberate omission of taxable transactions constitutes potential tax evasion.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ordinary accounting discretion', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Potential tax evasion or unlawful concealment of taxable income', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Lawful tax planning automatically', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A purely contractual dispute', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A taxpayer receives a tax assessment that the taxpayer believes incorrectly applies the law. The taxpayer refuses to pay and destroys the assessment documents. Which approach is legally preferable?',
                'answer' => 'B. The taxpayer should use the legally available objection, review or appeal mechanisms',
                'explanation' => 'Taxpayers must use legally available remedies.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Destroying documents is an appropriate tax remedy', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The taxpayer should use the legally available objection, review or appeal mechanisms', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Tax assessments can never be challenged', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The taxpayer should conceal assets', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Company A restructures a transaction to obtain a tax advantage. The transaction has genuine commercial substance and complies with the applicable tax rules. The tax authority nevertheless alleges evasion solely because the transaction reduced tax. Which issue should receive careful analysis?',
                'answer' => 'A. Whether lawful tax planning must automatically be treated as evasion',
                'explanation' => 'Lawful tax planning must be distinguished from evasion.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether lawful tax planning must automatically be treated as evasion', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether every reduction in tax is criminal', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether businesses are prohibited from planning transactions', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the company should pay double tax automatically', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A taxpayer receives income from several business activities but reports only the activity conducted at the taxpayer\'s registered office. Which principle is most relevant?',
                'answer' => 'A. Tax obligations may depend on taxable income and applicable statutory requirements rather than merely the location of one business activity',
                'explanation' => 'Tax obligations depend on all taxable income, not just income from the registered office.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Tax obligations may depend on taxable income and applicable statutory requirements rather than merely the location of one business activity', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Only income earned at the registered office is taxable', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Taxpayers may choose which income to declare', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Registration location determines all tax liability', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A tax authority imposes a penalty on a taxpayer without identifying the statutory basis for the penalty. What should the taxpayer\'s lawyer challenge first?',
                'answer' => 'A. The legality and statutory basis of the penalty',
                'explanation' => 'Penalties must have a statutory basis.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The legality and statutory basis of the penalty', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The taxpayer\'s nationality', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The taxpayer\'s marital status', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The taxpayer\'s educational background', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A company argues that a tax obligation is invalid because it was imposed by an administrative official rather than by Parliament. Which principle should the lawyer examine?',
                'answer' => 'A. The statutory authority delegated to the tax administration and the legal basis for the assessment',
                'explanation' => 'Delegated authority and legal basis for tax assessments must be examined.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The statutory authority delegated to the tax administration and the legal basis for the assessment', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether the official owns shares', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the company has foreign employees', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the assessment is commercially convenient', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'During an audit, a company discovers that one of its accountants intentionally omitted taxable transactions without management authorization. What should management do first from a compliance perspective?',
                'answer' => 'B. Preserve records, investigate the discrepancy and take appropriate lawful corrective and reporting steps',
                'explanation' => 'Compliance requires preservation, investigation, and corrective action.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Destroy the accountant\'s records', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Preserve records, investigate the discrepancy and take appropriate lawful corrective and reporting steps', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Continue submitting false records', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Transfer company assets to employees', 'is_correct' => 0],
                ],
            ],

            // D. PUBLIC INTERNATIONAL LAW (Q54–Q60)
            [
                'question_text' => 'Ethiopia enters into an international agreement with another state. A domestic official later claims that the government may ignore the agreement whenever compliance becomes politically inconvenient. Which principle is most relevant?',
                'answer' => 'A. Good-faith performance of international obligations',
                'explanation' => 'Pacta sunt servanda requires good-faith performance of international obligations.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Good-faith performance of international obligations', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Private contract law', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Domestic succession law', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Corporate personality', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Two states have a dispute over the interpretation of a treaty. State A insists that only the literal wording matters; State B argues that context and the treaty\'s object and purpose must also be considered. Which approach is more consistent with modern treaty interpretation?',
                'answer' => 'B. Treaty interpretation may require examination of text, context and relevant interpretive principles',
                'explanation' => 'Modern treaty interpretation considers text, context, and purpose (Vienna Convention).',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Only political speeches may be considered', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Treaty interpretation may require examination of text, context and relevant interpretive principles', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Treaties are interpreted solely according to domestic criminal law', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The stronger state automatically determines meaning', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A state alleges that another state violated an international obligation. Instead of using peaceful dispute-resolution mechanisms, it immediately threatens unlawful force. Which principle is most directly implicated?',
                'answer' => 'A. The obligation to pursue peaceful means and comply with applicable international rules concerning force',
                'explanation' => 'International law requires peaceful dispute resolution and prohibits the threat or use of force.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The obligation to pursue peaceful means and comply with applicable international rules concerning force', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Freedom of contract', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Domestic inheritance law', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Corporate governance', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A treaty provision is ambiguous. Ethiopia\'s legal adviser examines the ordinary meaning of the text, its context and the purpose of the treaty. This approach illustrates:',
                'answer' => 'A. International legal interpretation',
                'explanation' => 'This mirrors the Vienna Convention approach to treaty interpretation.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'International legal interpretation', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Criminal prosecution', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Civil execution', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Succession administration', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A state claims that a rule is legally binding internationally even though no treaty contains the rule. The state points to consistent state practice accompanied by a belief that the practice is legally required. Which source of international law is most relevant?',
                'answer' => 'A. Customary international law',
                'explanation' => 'Customary international law requires state practice and opinio juris.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Customary international law', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Private contract', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Domestic administrative regulation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Family law', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'State A argues that State B\'s conduct violates an international obligation. State B responds that the obligation is not binding upon it. What should a lawyer determine first?',
                'answer' => 'A. Whether a valid legal obligation binds State B and what its scope is',
                'explanation' => 'The existence and scope of the obligation must be established first.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether a valid legal obligation binds State B and what its scope is', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Which state has the larger population', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Which state has the stronger military', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Which state made the allegation first', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A lawyer advising Ethiopia on an international dispute identifies a treaty obligation, a customary rule and conflicting state practice. What is the most appropriate next step?',
                'answer' => 'B. Establish the applicable hierarchy, source, scope and interaction of the relevant international rules',
                'explanation' => 'The hierarchy and interaction of international law sources must be established.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Choose whichever rule benefits Ethiopia', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Establish the applicable hierarchy, source, scope and interaction of the relevant international rules', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Ignore customary law', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Assume political statements are automatically legally binding', 'is_correct' => 0],
                ],
            ],

            // E. HUMAN RIGHTS LAW (Q61–Q68)
            [
                'question_text' => 'A police officer arrests a journalist because the journalist publicly criticized the government\'s policies. No evidence indicates that the journalist committed a crime. Which right is most directly implicated?',
                'answer' => 'A. Freedom of expression and protection against arbitrary deprivation of liberty',
                'explanation' => 'Arrest for criticism implicates freedom of expression and arbitrary detention.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Freedom of expression and protection against arbitrary deprivation of liberty', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Property inheritance', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Freedom of contract', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Corporate governance', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A public authority argues that a constitutional right may be restricted simply because exercising the right makes administration inconvenient. Which response is strongest?',
                'answer' => 'B. Rights restrictions must have a lawful and constitutionally permissible basis and satisfy applicable requirements',
                'explanation' => 'Rights restrictions require lawful basis and proportionality.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Administrative inconvenience automatically justifies rights restrictions', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Rights restrictions must have a lawful and constitutionally permissible basis and satisfy applicable requirements', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Government officials may restrict any right they consider inconvenient', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Fundamental rights cannot exist against government', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A detainee is kept in custody for an extended period without meaningful judicial oversight. The authority argues that detention is lawful because the detainee has not yet been convicted. Which principle is most relevant?',
                'answer' => 'B. Lawful detention requires compliance with applicable procedural and judicial safeguards',
                'explanation' => 'Pretrial detention must comply with procedural safeguards.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Pretrial detention is automatically unlimited', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Lawful detention requires compliance with applicable procedural and judicial safeguards', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Conviction is irrelevant to detention', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Administrative detention requires no legal basis', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Two individuals are treated differently by a public institution. The institution argues that equality means every person must always receive identical treatment. Which response is legally stronger?',
                'answer' => 'B. Equality analysis may permit relevant distinctions while prohibiting unjustified discrimination',
                'explanation' => 'Equality permits relevant distinctions but prohibits unjustified discrimination.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Equality always requires identical treatment regardless of circumstances', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Equality analysis may permit relevant distinctions while prohibiting unjustified discrimination', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Equality applies only to wealthy citizens', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Equality applies only during elections', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A person whose property is taken by a public authority is given no opportunity to challenge the decision. Which combination of principles should the lawyer investigate?',
                'answer' => 'A. Due process, legality, property protection and access to justice',
                'explanation' => 'Property taking without opportunity to challenge implicates multiple fundamental rights.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Due process, legality, property protection and access to justice', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Succession and marriage', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Corporate governance only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Commercial sales law only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A government official orders a peaceful assembly dispersed solely because the official dislikes the political message of the participants. Which legal question is most important?',
                'answer' => 'A. Whether the restriction is lawful and justified under applicable constitutional and human-rights standards',
                'explanation' => 'Freedom of assembly restrictions must be lawful and justified.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether the restriction is lawful and justified under applicable constitutional and human-rights standards', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether the participants own land', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the participants have employment contracts', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the official personally supports the message', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A detainee alleges torture by state officials. The officials respond that the detainee is suspected of a serious crime. Which statement is strongest?',
                'answer' => 'B. Criminal suspicion does not automatically remove fundamental protections against unlawful treatment',
                'explanation' => 'Human rights protections apply regardless of criminal suspicion.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Serious criminal allegations eliminate all human-rights protections', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Criminal suspicion does not automatically remove fundamental protections against unlawful treatment', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Torture is permissible where investigators believe it is useful', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Only convicted persons have human rights', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A lawyer represents a vulnerable client whose rights have allegedly been violated by a public institution. The institution offers the lawyer a private payment if the complaint is withdrawn. What should the lawyer prioritize?',
                'answer' => 'B. The client\'s lawful interests, professional independence and ethical obligations',
                'explanation' => 'Professional independence and client interests must be prioritized.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Personal financial interest', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The client\'s lawful interests, professional independence and ethical obligations', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The institution\'s reputation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Avoiding all litigation regardless of the client\'s interests', 'is_correct' => 0],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // THEME III — LAWS OF PROCEDURE AND SKILLS
            // A. CIVIL PROCEDURE (Q69–Q76)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'A plaintiff files a civil claim concerning an immovable property in a court that has no jurisdiction over the subject matter. The defendant nevertheless participates in several hearings before raising the objection. What must the court determine?',
                'answer' => 'A. Whether subject-matter jurisdiction exists and whether the applicable procedural rules permit the objection to be raised at that stage',
                'explanation' => 'Jurisdiction and waiver/timing of objections must be examined.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether subject-matter jurisdiction exists and whether the applicable procedural rules permit the objection to be raised at that stage', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether the plaintiff is wealthier', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the defendant attended every hearing', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the judge personally knows the parties', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A plaintiff serves the defendant with a copy of the summons but deliberately fails to provide documents necessary to understand the claim where procedural law requires their service. The defendant argues that meaningful notice was not provided. What should the court examine?',
                'answer' => 'A. Whether service satisfied the applicable procedural requirements and protected the defendant\'s right to be heard',
                'explanation' => 'Service must satisfy procedural requirements and protect the right to be heard.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether service satisfied the applicable procedural requirements and protected the defendant\'s right to be heard', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether the plaintiff has a good reputation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the defendant owns property', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the plaintiff\'s lawyer has practiced for ten years', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A defendant files an answer denying liability but raises no objection concerning jurisdiction. During trial, the defendant discovers a serious jurisdictional defect. What should the lawyer do?',
                'answer' => 'B. Determine the nature of the jurisdictional objection and the applicable procedural rules concerning when and how it may be raised',
                'explanation' => 'Procedural rules govern when and how jurisdictional objections may be raised.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Automatically abandon the case', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Determine the nature of the jurisdictional objection and the applicable procedural rules concerning when and how it may be raised', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Conceal the defect', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ask the judge to ignore jurisdiction', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A plaintiff seeks an injunction to prevent a defendant from transferring disputed property before judgment. The plaintiff argues that monetary compensation after trial would be inadequate. What should the court consider?',
                'answer' => 'A. The legal requirements for interim relief, including the nature of the threatened harm and applicable procedural standards',
                'explanation' => 'Interim relief requires examination of legal requirements and threatened harm.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The legal requirements for interim relief, including the nature of the threatened harm and applicable procedural standards', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether the defendant owns a vehicle', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the plaintiff is older', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the property is aesthetically attractive', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'During a civil trial, the defendant introduces an entirely new factual claim that was not included in the pleadings and gives the plaintiff no opportunity to respond. Which procedural principle is most directly implicated?',
                'answer' => 'A. Fair hearing and the requirement that parties have an adequate opportunity to respond to the case against them',
                'explanation' => 'Fair hearing requires adequate opportunity to respond.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Fair hearing and the requirement that parties have an adequate opportunity to respond to the case against them', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Succession', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Taxation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Corporate personality', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A trial court issues a judgment but fails to address a material issue raised by both parties. The losing party challenges the judgment. Which argument is strongest?',
                'answer' => 'A. A court must address the material issues necessary to resolve the dispute according to applicable procedural and substantive law',
                'explanation' => 'Courts must address material issues raised by parties.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A court must address the material issues necessary to resolve the dispute according to applicable procedural and substantive law', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Courts are never required to give reasons', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A judgment is valid if one party dislikes it', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Only the plaintiff\'s arguments need to be considered', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A lawyer is preparing a civil judgment for a judge. The evidence establishes some facts but not others. Which drafting approach is most appropriate?',
                'answer' => 'B. Distinguish established facts, disputed facts, applicable law, reasoning and final disposition',
                'explanation' => 'Judgments must distinguish facts, law, reasoning, and disposition.',
                'bloom' => 'create',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'State every allegation as though proved', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Distinguish established facts, disputed facts, applicable law, reasoning and final disposition', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Ignore the losing party\'s evidence', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Include only the final order', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A judgment is based on a legal rule that neither party had an opportunity to address, and the court gives no opportunity for submissions. Which principle should the lawyer investigate?',
                'answer' => 'A. Procedural fairness and the parties\' opportunity to be heard on material legal issues',
                'explanation' => 'Procedural fairness requires parties to address legal issues applied to their case.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Procedural fairness and the parties\' opportunity to be heard on material legal issues', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Freedom of contract', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Succession', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Tax administration', 'is_correct' => 0],
                ],
            ],

            // B. CRIMINAL PROCEDURE (Q77–Q81)
            [
                'question_text' => 'Police arrest a suspect at his home without a warrant. The prosecution argues that a warrant is unnecessary in every criminal investigation. Which statement is most accurate?',
                'answer' => 'B. The legality of the arrest depends on the applicable legal grounds and circumstances permitting warrantless arrest',
                'explanation' => 'Warrantless arrest is permitted only under specific legal grounds.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Police may always arrest without legal restrictions', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The legality of the arrest depends on the applicable legal grounds and circumstances permitting warrantless arrest', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'A warrant is always required without exception', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Arrest is purely administrative', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Police detain a suspect and repeatedly postpone bringing the suspect before the competent judicial authority. The prosecutor argues that the seriousness of the allegation justifies indefinite detention. Which issue is central?',
                'answer' => 'A. The legal requirements governing remand, judicial oversight and duration of detention',
                'explanation' => 'Detention must comply with legal time limits and judicial oversight requirements.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The legal requirements governing remand, judicial oversight and duration of detention', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The suspect\'s wealth', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The suspect\'s marital status', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The popularity of the allegation', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Investigators enter a suspect\'s premises and seize documents without complying with applicable search requirements. The prosecution seeks to rely on the documents. What should the defense primarily challenge?',
                'answer' => 'A. The legality of the search and the legal consequences for the seized evidence',
                'explanation' => 'Illegal search may affect the admissibility of evidence.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The legality of the search and the legal consequences for the seized evidence', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The suspect\'s employment', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The suspect\'s nationality', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The investigator\'s educational qualification', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A suspect is granted bail subject to conditions. The prosecution later argues that bail should automatically be cancelled because the suspect has been charged with a serious offense. Which analysis is strongest?',
                'answer' => 'B. The court should apply the applicable legal standards governing detention, bail and relevant risks',
                'explanation' => 'Bail decisions must be based on applicable legal standards.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Serious charges automatically eliminate every possibility of bail', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The court should apply the applicable legal standards governing detention, bail and relevant risks', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Bail decisions are entirely discretionary without legal standards', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The prosecutor alone determines bail', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A federal criminal investigation concerns conduct occurring primarily within a regional state. Both federal and regional authorities claim jurisdiction. What should be determined?',
                'answer' => 'B. The constitutional and statutory allocation of criminal jurisdiction between federal and state institutions',
                'explanation' => 'Criminal jurisdiction allocation between federal and regional levels must be determined.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Which authority investigates first', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The constitutional and statutory allocation of criminal jurisdiction between federal and state institutions', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Which authority has more police officers', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Which prosecutor has greater seniority', 'is_correct' => 0],
                ],
            ],

            // C. LAW OF EVIDENCE (Q82–Q85)
            [
                'question_text' => 'In a civil case, the plaintiff offers a document that appears unrelated to any disputed fact. The plaintiff argues that the document should be admitted because it is authentic. Which is the strongest response?',
                'answer' => 'B. The court must consider relevance and other applicable admissibility requirements',
                'explanation' => 'Authenticity alone does not make evidence admissible; relevance is also required.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Authenticity alone necessarily makes evidence admissible', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The court must consider relevance and other applicable admissibility requirements', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Authentic documents are automatically conclusive', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Any document produced by a party must be admitted', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A witness gives evidence about something the witness did not personally observe but merely heard from another person. The opposing party objects. Which issue should the court consider?',
                'answer' => 'A. The nature and admissibility of hearsay or other indirect evidence under the applicable evidentiary rules',
                'explanation' => 'Hearsay evidence is subject to specific admissibility rules.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The nature and admissibility of hearsay or other indirect evidence under the applicable evidentiary rules', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The witness\'s income', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The witness\'s marital status', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The witness\'s political affiliation', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A party possesses a document that strongly supports its opponent\'s case and deliberately destroys it before trial. Which legal concern is most significant?',
                'answer' => 'A. Destruction or suppression of potentially relevant evidence and its procedural consequences',
                'explanation' => 'Destruction of evidence has serious procedural consequences.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Destruction or suppression of potentially relevant evidence and its procedural consequences', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Succession', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Marriage', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Tax planning', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A lawyer knows that a witness\'s statement is false but nevertheless asks the witness to repeat it in court. Which principle is most directly implicated?',
                'answer' => 'A. Professional integrity and the lawyer\'s duty concerning truthful presentation of evidence',
                'explanation' => 'Lawyers must not present known false evidence.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Professional integrity and the lawyer\'s duty concerning truthful presentation of evidence', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Freedom of contract', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Property law', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Succession', 'is_correct' => 0],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // THEME IV — MISCELLANEOUS LAWS
            // A. EMPLOYMENT LAW (Q86–Q91)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'An employer dismisses an employee immediately after the employee makes a lawful complaint about unpaid wages. The employer claims the employee was dismissed because the employer "lost confidence" in him. What should the lawyer investigate first?',
                'answer' => 'A. Whether the termination complied with applicable substantive and procedural employment-law requirements and whether the stated reason is genuine',
                'explanation' => 'Termination must comply with employment law requirements and the stated reason must be genuine.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether the termination complied with applicable substantive and procedural employment-law requirements and whether the stated reason is genuine', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether the employee owns property', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the employee is married', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the employee\'s coworkers like him', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An employer suspends an employee indefinitely without identifying a lawful ground or following the applicable disciplinary procedure. Which issue is most important?',
                'answer' => 'A. Whether the suspension has a lawful basis and complies with applicable procedural requirements',
                'explanation' => 'Suspension must have lawful basis and comply with procedural requirements.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether the suspension has a lawful basis and complies with applicable procedural requirements', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether the employee has children', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the employee has a bank account', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the employee lives near the workplace', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An employer and employee sign a contract providing wages below a mandatory statutory minimum employment condition. The employer argues that the employee freely agreed to the lower wage. Which principle is most relevant?',
                'answer' => 'B. Contractual agreement cannot necessarily waive mandatory employment protections',
                'explanation' => 'Mandatory employment protections cannot be waived by agreement.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Freedom of contract always overrides employment legislation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Contractual agreement cannot necessarily waive mandatory employment protections', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Employees have no contractual autonomy', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Employment contracts are never enforceable', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A trade union negotiates with an employer concerning wages, working hours and workplace conditions. The parties eventually sign a collective agreement. Which statement best describes the legal significance of the agreement?',
                'answer' => 'B. Its legal effect must be determined under the applicable labor law and rules governing collective agreements',
                'explanation' => 'Collective agreements have specific legal effects under labor law.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is merely a political statement', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Its legal effect must be determined under the applicable labor law and rules governing collective agreements', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'It automatically replaces all statutes', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It binds only customers of the employer', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Employees engage in a collective work stoppage. The employer argues that every strike is automatically unlawful. What should the lawyer examine?',
                'answer' => 'A. Whether the industrial action satisfies the substantive and procedural conditions imposed by applicable labor law',
                'explanation' => 'Strikes must satisfy substantive and procedural conditions under labor law.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Whether the industrial action satisfies the substantive and procedural conditions imposed by applicable labor law', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether the employees are related', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the employees own property', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the employer agrees with the employees\' political views', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An employment dispute arises concerning termination. The employee immediately files the matter before an institution that has no jurisdiction over the dispute. What should counsel determine?',
                'answer' => 'A. The legally competent forum and any mandatory preliminary dispute-resolution procedure',
                'explanation' => 'The correct forum and preliminary procedures must be identified.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The legally competent forum and any mandatory preliminary dispute-resolution procedure', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether the employee is popular', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the employer is wealthy', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the employee has previously sued someone', 'is_correct' => 0],
                ],
            ],

            // B. LEGAL ETHICS (Q92–Q96)
            [
                'question_text' => 'A lawyer represents Company A in litigation. Company A\'s confidential documents reveal that the lawyer previously advised Company B on substantially related matters. What should the lawyer immediately examine?',
                'answer' => 'A. Conflict-of-interest and confidentiality obligations',
                'explanation' => 'Conflict of interest and confidentiality are critical ethical obligations.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Conflict-of-interest and confidentiality obligations', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether Company A is larger', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether Company B has more employees', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the lawyer prefers Company A', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A client tells her lawyer that she intends to destroy a document that may be important evidence in pending litigation. What should the lawyer do?',
                'answer' => 'B. Advise against unlawful destruction and comply with professional duties concerning evidence and the administration of justice',
                'explanation' => 'Lawyers must not assist in destruction of evidence.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Assist the client because confidentiality requires obedience to every client request', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Advise against unlawful destruction and comply with professional duties concerning evidence and the administration of justice', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Destroy the document personally', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Sell the information to the opposing party', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A lawyer receives money from an opposing party in exchange for deliberately failing to appear at a hearing. Which professional duty is most clearly violated?',
                'answer' => 'A. Independence, integrity and loyalty to the administration of justice and client',
                'explanation' => 'Accepting payment to abandon a client violates fundamental professional duties.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Independence, integrity and loyalty to the administration of justice and client', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Freedom of contract', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Property law', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Succession', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A lawyer realizes that the client expects the lawyer to pursue a legal argument that has no reasonable legal basis. Which response is professionally strongest?',
                'answer' => 'B. Explain the legal position and refuse to mislead the court or pursue improper conduct',
                'explanation' => 'Lawyers must not mislead the court or pursue frivolous arguments.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Present any argument requested by the client regardless of legality', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Explain the legal position and refuse to mislead the court or pursue improper conduct', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Invent supporting authorities', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Misrepresent evidence', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A lawyer accidentally receives confidential documents belonging to the opposing party. The lawyer realizes the documents were not intended for him. What should the lawyer primarily consider?',
                'answer' => 'A. Applicable professional rules concerning confidentiality, inadvertent receipt and handling of improperly received information',
                'explanation' => 'Professional rules govern handling of inadvertently received confidential documents.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Applicable professional rules concerning confidentiality, inadvertent receipt and handling of improperly received information', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Whether the documents are financially valuable', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the opposing lawyer is wealthy', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Whether the information can increase the lawyer\'s fee', 'is_correct' => 0],
                ],
            ],

            // C. JURISPRUDENCE (Q97–Q100)
            [
                'question_text' => 'A judge states: "A rule is legally valid because it was enacted by the legally authorized institution through the legally prescribed procedure, even though I personally believe the rule is morally wrong." Which jurisprudential approach does this statement most closely resemble?',
                'answer' => 'B. Legal positivism',
                'explanation' => 'Legal positivism emphasizes legal validity based on recognized institutional sources rather than moral correctness.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Natural-law theory', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Legal positivism', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Historical school exclusively', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Legal realism exclusively', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A judge refuses to enforce a statute solely because the judge considers the statute profoundly unjust, despite the statute having been validly enacted and no constitutional defect being established. Which jurisprudential debate does this situation most directly illustrate?',
                'answer' => 'A. The relationship between law and morality',
                'explanation' => 'This illustrates the classic debate about the relationship between law and morality.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The relationship between law and morality', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The distinction between movable and immovable property', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The law of succession', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The law of evidence', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Two courts interpret the same ambiguous statutory provision differently. A legal scholar argues that judges should examine not only the wording but also social consequences, institutional practice and how the rule operates in real life. Which jurisprudential perspective is most closely reflected?',
                'answer' => 'B. Legal realism',
                'explanation' => 'Legal realism emphasizes examining social consequences and real-world operation of legal rules.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A purely formal conception of law', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Legal realism', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Strict natural-law formalism', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Purely mathematical interpretation', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A judge faces a difficult case involving a conflict between two plausible interpretations of a statute. The judge examines: (1) the statutory text; (2) the constitutional framework; (3) established legal principles; (4) relevant precedent; and (5) the consequences of each interpretation. The judge then selects the interpretation most consistent with the legal system as a whole. Which skill is most clearly demonstrated?',
                'answer' => 'B. Integrated legal reasoning and interpretation',
                'explanation' => 'Complex adjudication requires integrated legal reasoning across multiple sources.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Mechanical memorization', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Integrated legal reasoning and interpretation', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Administrative recordkeeping', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Contract negotiation', 'is_correct' => 0],
                ],
            ],
        ];

        foreach ($questions as $q) {
            $order++;
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'] ?? $q['question'],
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice',
                'bloom_level' => strtolower($q['bloom']),
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('question_options')->insert(array_map(fn($opt) => [
                'question_id' => $questionId,
                'option_label' => $opt['option_label'],
                'option_text' => $opt['option_text'],
                'is_correct' => $opt['is_correct'],
                'created_at' => now(),
                'updated_at' => now(),
            ], $q['options']));

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'order_number' => $order,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command?->info("✅ LL.B Exit Exam seeded: {$order} questions, exam ID {$examId}");
    }
}

