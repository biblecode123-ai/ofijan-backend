<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PharmacyExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $examId = 10031;
        $deptId = DB::table('departments')->where('topic_name', 'Pharmacy')->value('id');
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        if (!$deptId) {
            $this->command->error('Pharmacy department not found.');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => 235, 'code' => 'PHRM-502', 'name' => 'Pharmacy Exit Exam 2015', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 235, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Pharmacy Exit Exam 2015 (PHRM-502).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Pharmacy Exit Exam 2015',
            'description' => '2015 Ethiopian Pharmacy Exit Examination covering Pharmaceutical Care, Pharmaceutical Sciences & Technology, Supply Management, Pharmacy Law & Ethics, and Dispensing & Drug Information Services.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => 235,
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
                'question_text' => 'According to the Ethiopian national drug policy, ensuring the availability of essential medicines at an affordable price is a priority. This is in line with WHO recommendation on the objectives of a national drug policy. What WHO objective is in line with Ethiopia\'s national drug policy in this scenario?',
                'answer' => 'Access',
                'explanation' => 'Access to essential medicines means making them available at affordable prices to all who need them. Ethiopia\'s national drug policy prioritizing availability at affordable prices directly aligns with the WHO objective of access. Rational use refers to appropriate prescribing and use. Product safety and quality are separate objectives.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Access', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Rational use', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Product safety', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Quality', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A healthcare provider wants to administer quinine by mixing in 500 ml normal saline solution to an unconscious patient with malaria. What is the most appropriate route of administration?',
                'answer' => 'Intravenous',
                'explanation' => 'An unconscious patient cannot take oral medications. Quinine mixed in normal saline is administered via intravenous infusion for rapid systemic delivery. Intramuscular is painful and less predictable. Intradermal and subcutaneous are for small volumes and not suitable for quinine infusion.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Intramuscular', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Intravenous', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Intradermal', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Subcutaneous', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the process of compounding pharmaceuticals, pharmacists are expected to wear goggles, head covers and fully covered shoes. What is the most likely reason for suggesting goggles?',
                'answer' => 'To protect from danger of spillage',
                'explanation' => 'Goggles protect the eyes from accidental splashes of chemicals, solvents, or drug solutions during compounding. While preventing contamination is a general reason for PPE, goggles specifically protect the pharmacist\'s eyes from harmful spills.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To prevent contamination by tears', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To appear more professional', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To protect from danger of spillage', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'To prevent product contamination', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist is reviewing a prescription for a patient with hypertension. The prescription includes a beta-blocker and a calcium channel blocker. The pharmacist notices that the patient has a history of asthma. Which of the following is the most appropriate action for the pharmacist to take?',
                'answer' => 'Contact the prescriber to discuss the potential risk of beta-blockers in asthma and suggest an alternative',
                'explanation' => 'Beta-blockers are generally contraindicated in asthma because they can cause bronchoconstriction. The pharmacist should contact the prescriber to discuss the risk and suggest an alternative. Substituting without consulting is outside the pharmacist\'s scope. Refusing to dispense without communication is inappropriate. Dispensing without concern ignores a significant safety issue.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dispense the medication as prescribed and counsel the patient on asthma management', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Contact the prescriber to discuss the potential risk of beta-blockers in asthma and suggest an alternative', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Substitute the beta-blocker with an ACE inhibitor without consulting the prescriber', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Refuse to dispense the medication and send the patient to another pharmacy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Bottled gas or kerosene powers refrigerators; alcohol; and power Bunsen burners are among the pharmaceuticals that need special storage conditions. What is the most likely reason that necessitates the special storage conditions?',
                'answer' => 'Because they are Flammable',
                'explanation' => 'Bottled gas, kerosene, alcohol, and Bunsen burners are all flammable materials. They require special storage conditions to prevent fire hazards. Cytotoxic refers to chemotherapy drugs. Bulky is not a safety reason. Controlled substances require special storage due to abuse potential, not flammability.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Because they are Cytotoxic', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Because they are Flammable', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Because they are Bulky', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Because they are Controlled Substances', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical manufacturing company submitted an application for relicensing of its manufacturing plant. The regulatory authority organized a team of experts and sent them to evaluate the manufacturing process of the company. The experts presented a report indicating serious flaws in health status monitoring activities for staff working in parenteral dosage form production line. What is the most appropriate next step in managing the situation?',
                'answer' => 'The authority will order the company to adhere to the cGMP principles.',
                'explanation' => 'Serious flaws in health monitoring of staff working in parenteral production indicate a violation of cGMP (current Good Manufacturing Practice). The authority should order the company to comply with cGMP principles. Process validation addresses production processes, not staff health monitoring. Security is unrelated.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The authority will order the company to adhere to the cGMP principles.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The authority will appreciate the company\'s commitment for quality.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The authority will order the company to do process validation.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The authority will advise the company to strengthen its security.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with urinary tract infection came to a pharmacy with prescription of Nitrofurantoin 100mg PO BID. The pharmacist who is working in counseling area has provided education for the patient on the side effect of the current medication. What is the most appropriate source of information used by the pharmacist?',
                'answer' => 'Micromedex',
                'explanation' => 'Micromedex is a comprehensive drug information database that provides detailed information on side effects, dosing, interactions, and counseling points. It is a tertiary source specifically designed for quick drug information retrieval. Pharmacotherapy books are textbooks. Embase is a biomedical literature database. Journal articles are primary sources.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pharmacotherapy books', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Embase database', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Micromedex', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Journal articles', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist working in a referral hospital warehouse received diazepam and morphine injection. What is the most appropriate storage condition for these products?',
                'answer' => 'In a separate locked cabinet at room temperature',
                'explanation' => 'Diazepam and morphine are controlled substances that require secure storage to prevent diversion and abuse. A separate locked cabinet at room temperature provides both security and appropriate storage conditions. Refrigeration is not required. A regular clean area lacks security. The pharmacy head\'s office is not a standard secure storage location.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'In a refrigerator between +8 degree centigrade and +15 degree centigrade', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'In a clean and dry area at room temperature', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'In a separate room near the pharmacy head\'s office', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'In a separate locked cabinet at room temperature', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In an orientation of newly hired pharmacists, the head of a hospital pharmacy asked one of the pharmacists to define non-maleficence. What would be the most appropriate response from pharmacists?',
                'answer' => 'Do no harm',
                'explanation' => 'Non-maleficence is the ethical principle that means "do no harm." It obligates healthcare professionals to avoid causing harm to patients. Treating individuals equally relates to justice. "Do no good" is not a principle. "Do not hate" is not a recognized ethical principle.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Treat individuals equally', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Do no good', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Do no harm', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Do not hate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A local pharmaceutical distributor company is involved in the distribution of different products like antihypertensive, anti-diabetic, antibiotics and oral contraceptives. What is the most likely product in the above list to be promoted by electronic media?',
                'answer' => 'Antihypertensive',
                'explanation' => 'In Ethiopia, promotion of prescription-only medicines to the general public via electronic media is restricted. Antibiotics and oral contraceptives are prescription-only. Anti-diabetics are also prescription-only. Antihypertensives are chronic disease medications that are sometimes promoted to healthcare professionals.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Antibiotics', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Oral contraceptives', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Antihypertensive', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Anti-diabetic', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Ethiopian Food and Drug Administration received a series of quality defect reports on a particular food product from customers. The authority conducted quality test on the product sample and verified the existence of serious quality defects. What is the most appropriate next step in the management of this case?',
                'answer' => 'Recall of the product from the market',
                'explanation' => 'When serious quality defects are verified in a product already on the market, the most appropriate immediate action is to recall the product to protect public health. Advising timely consumption is dangerous. Reprocessing is not appropriate for defective products. Inspecting the plant may follow later but is not the immediate next step.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Advise timely consumption of the product', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Recall of the product from the market', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Promote the reprocessing of the product', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Plan to inspect the manufacturing plant', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A drug promoter comes to an institute and advertises a product on his hand. At the end of his promotion, he has not yet provided a free gift sample to the institute as a promotion aid that does not clearly indicate by whom it was sponsored. What core promotion principle did the promoter fail to follow?',
                'answer' => 'Transparency of promotion',
                'explanation' => 'The promoter failed to clearly indicate by whom the promotional aid was sponsored, which violates the principle of transparency. Promotional materials must clearly disclose the sponsoring company. Appropriate use relates to proper use of medicines. Base of interaction is not a standard principle. Local regulation refers to legal requirements.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Transparency of promotion', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Appropriate use', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Base of interaction', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Local regulation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The head of a pharmacy unit in a general hospital with resource constraints wants to institute effective staff motivation strategies that will improve service quality and workers satisfaction. What kind of motivation strategy is most successful in this situation?',
                'answer' => 'Performance-based incentive plans',
                'explanation' => 'In a resource-constrained setting, performance-based incentive plans are most effective because they directly link rewards to performance and can be implemented without across-the-board salary increases. Motivational speakers provide temporary motivation. Salary adjustment for all is costly. Political pressures are coercive and not motivational.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Inviting motivational speakers', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Performance-based incentive plans', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Salary adjustment for all staff', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Political pressures on staff', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A community pharmacist has a frequent client who is a 60-year-old man. Previously, the client was diagnosed with pneumonia and took a three-day course of the oral antibiotic Azithromycin 500mg. After getting cured from the disease, the client always comes to the pharmacy and asks for Azithromycin when he develops cough or fever. The pharmacist is concerned that the client is abusing the medicine. What would be the most likely risk of abusing antibiotics?',
                'answer' => 'Drug resistance',
                'explanation' => 'Inappropriate and repeated use of antibiotics leads to drug resistance, where bacteria become resistant to the antibiotic, making future infections harder to treat. Nausea and vomiting are side effects, not the primary risk of abuse. Fever and rashes are allergic reactions. Drug dependency is not typical for antibiotics.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Nausea and vomiting', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Fever and rashes', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Drug resistance', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Drug dependency', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist in a production industry actively works at the preparation, quality control and packaging areas. Provision of the right information to products is very important for identifying each batch of the product that the industry produces. What is the best stage of production that maintains the above issue?',
                'answer' => 'Labeling',
                'explanation' => 'Labeling is the stage where each batch of product is identified with information including batch number, manufacturing date, expiry date, and other details. This allows traceability and identification of each batch. Preparing is the compounding stage. Storing is keeping products. Dispensing is giving out products.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Preparing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Storing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Dispensing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Labeling', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist, who is working in a pharmaceutical industry that manufactures highly sensitizing materials like cytotoxic substances, is expected to assure that the manufacturing takes place in dedicated and self-contained manner facilities. What is the importance of dedicating production area for such drugs?',
                'answer' => 'Prevent cross contamination',
                'explanation' => 'Dedicated and self-contained facilities for highly sensitizing materials like cytotoxic substances prevent cross contamination with other products. This protects both other products and personnel. Reducing personnel is not the primary reason. Economic use of space is not relevant to safety. Product loss by dusting is not the main concern.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lowers the number of personnel needed for production', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Allows economic use of space', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Prevent cross contamination', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'The products may be lost by dusting', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A bed ridden male patient who is suffering from a very severe cancer pain requested a medication that assisted death. The physician confirmed that the patient has no probability of survival and prescribed a potent drug that can assist the patient\'s life to end. What should the pharmacist do?',
                'answer' => 'Refuse to dispense the medication',
                'explanation' => 'Euthanasia and assisted suicide are illegal and unethical in Ethiopia and most countries. The pharmacist should refuse to dispense a medication intended to end a patient\'s life, regardless of patient or physician consent. This violates the ethical principle of non-maleficence and the law.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Refuse to dispense the medication', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Request the physician\'s written consent', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Dispense with patient\'s written consent', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Dispense with the patient\'s verbal consent', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A hospital has collected Hepatitis B vaccines in order to provide vaccination for frontline health professionals. What is the most appropriate storage condition for the medication?',
                'answer' => '0-8 degree centigrade',
                'explanation' => 'Hepatitis B vaccine is a vaccine that must be stored in the cold chain at 2-8°C (0-8°C range). Vaccines are sensitive biological products that lose potency if stored at room temperature. 8-15°C, 15-25°C, and 20-25°C are not cold chain temperatures.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '8-15 degree centigrade', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '15-25 degree centigrade', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '20-25 degree centigrade', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '0-8 degree centigrade', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The selection of packaging material for any pharmaceutical product is as important as proper pharmaceutical dosage form. The manufacturer should consider different factors to guarantee safe and adequate delivery of the drug product. What is the most important factor to consider while selecting packaging materials?',
                'answer' => 'Compatibility and safety concerns',
                'explanation' => 'The most important factor in selecting packaging materials is compatibility with the drug product (no interaction) and safety (protecting the product and the patient). Test methods are quality control procedures. Consumer literacy is important for labeling but not packaging selection. Pharmacodynamic properties relate to drug action, not packaging.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Test methods applied for quality control', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Literacy and economic status of the consumers', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Compatibility and safety concerns', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Pharmaco-dynamic properties of the drug', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical analyst who is working in the quality control unit of a pharmaceutical industry was testing the quality of a batch of a drug for its safety and efficacy. After acquiring a representative sample, he weighed 0.5 gm of the drug and dissolved it with 30 ml of 0.1M NaOH. The excess NaOH was determined by 0.1M HCl and consumed 3ml to reach the end point. Assuming 1:1 reaction, molecular weight of the drug is 180gm/mol, and the acceptance criteria set by USP is [95, 102]. What is the most likely percentage of the drug in the formulation and decision on its quality?',
                'answer' => '97.2 percent; accepted',
                'explanation' => 'Moles of NaOH initially = 0.1M × 0.030L = 0.003 mol. Moles of HCl used = 0.1M × 0.003L = 0.0003 mol. Moles of NaOH reacted with drug = 0.003 - 0.0003 = 0.0027 mol. Since reaction is 1:1, moles of drug = 0.0027 mol. Mass of drug = 0.0027 × 180 = 0.486 gm. Percentage = (0.486/0.5) × 100 = 97.2%. Since 97.2% is within [95, 102], it is accepted.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '91.2 percent; rejected', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '94.2 percent; rejected', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '97.2 percent; accepted', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '100.2 percent; accepted', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical industry has been preparing coated tablet from moisture sensitive dabigatran etexilate. What unique packaging system should be used for this drug?',
                'answer' => 'Co-package with desiccant',
                'explanation' => 'Dabigatran etexilate is moisture sensitive, so it requires protection from humidity. Co-packaging with a desiccant absorbs moisture and maintains product stability. Refrigeration is for temperature-sensitive products. Normal container does not protect from moisture. Cool temperature is not sufficient for moisture protection.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Store in refrigerator', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Co-package with desiccant', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Pack in normal container', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Store in cool temperature', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical supply importing company wants to promote Albendazole 400mg tablet on a media. What is the most likely information that should be included in the advertisement?',
                'answer' => 'The product\'s right source of availability should be mentioned.',
                'explanation' => 'Advertisements for medicines must include accurate information about where the product can be legitimately obtained. Albendazole is an anthelmintic that should be available from pharmacies, not supermarkets. Claiming it is safe for anyone, available in supermarkets, or that no professional advice is needed are misleading and inappropriate.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The product is available in shops because it is safe drug to use.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The product is available in nearby supermarkets.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Because it is OTC no need for professional advice.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The product\'s right source of availability should be mentioned.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist, who works in a hospital pharmacy compounding room, has prepared photosensitive drug in solution forms. The pharmacist is now searching for primary container. What is the best container for this preparation?',
                'answer' => 'Amber glass',
                'explanation' => 'Amber glass protects photosensitive drugs from light degradation by filtering out UV radiation. Colorless glass and flint glass allow light to pass through. White bottle may be opaque but amber glass is the standard for photosensitive medications.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Colorless glass', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Amber glass', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'White bottle', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Flint glass', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist wanted to provide health education regarding the necessity of medication adherence for ART patients. What is the most appropriate health education method for this case?',
                'answer' => 'Individual counseling',
                'explanation' => 'ART (Antiretroviral Therapy) adherence is a sensitive and personal issue. Individual counseling allows the pharmacist to address specific patient concerns, confidentiality, and personalized adherence strategies. Mass media is impersonal. Home visits are not practical for all patients. Group discussion may not address individual barriers.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Individual counseling', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Mass media education', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Home to home visits', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Group discussion', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A researcher conducted a study on four different treatment options of a rare form of cancer and reported the following information. Option A was more expensive and less effective than the rest while Option B was less expensive and more effective than the rest and Option C was more expensive than D and more effective than options A and D while Option D was less expensive than A and C and more effective than A. The authors concluded that a dominant option was identified in the study. Which option is most likely to be dominant?',
                'answer' => 'Option "B"',
                'explanation' => 'A dominant option is one that is both less expensive and more effective than the alternatives. Option B is described as less expensive and more effective than the rest, making it the dominant option. Option A is more expensive and less effective. Option C is more expensive than D. Option D is less expensive than A and C but more effective only than A.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Option "B"', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Option "C"', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Option "A"', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Option "D"', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical scientist designed a new form of peptide drug which should be administered through a route that bypasses the first pharmacokinetic phase. What would be the most appropriate route of administration for the drug?',
                'answer' => 'Intravenous',
                'explanation' => 'The first pharmacokinetic phase is absorption. Intravenous administration bypasses absorption entirely because the drug is delivered directly into the bloodstream. Rectal, buccal, and subcutaneous all require absorption to some degree.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rectal', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Intravenous', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Buccal', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Subcutaneous', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist who is working at a zonal health department was assigned to inspect the pharmacies in the town. At the beginning of the inspection, the pharmacist explains the rights of the inspector to the owner of the pharmacy. What should be the most reasonable right of the inspector?',
                'answer' => 'Accessing different rooms in the premises',
                'explanation' => 'A pharmacy inspector has the right to access different rooms in the premises to conduct a thorough inspection of storage, dispensing, and records. Auditing cash is not within the inspector\'s scope. Evaluating affordability is not a regulatory function. Confiscating personal property is illegal.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Auditing the cash (money) that is collected by the pharmacy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Evaluating affordability of medicines in the pharmacy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Confiscating personal properties of the employees', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Accessing different rooms in the premises', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist visually inspects soft gelatin capsule shell seal thickness and moisture level before and after drying. The results are used as a guide to alter manufacturing process parameters. What is the stage of drug product testing in this case?',
                'answer' => 'In-process',
                'explanation' => 'In-process testing occurs during manufacturing, before the product is finished. Visual inspection of capsule shell seal thickness and moisture level during production is an in-process control used to adjust manufacturing parameters. Near pre-release is before final release. Post release is after the product is on the market. Finished product is testing of the final product.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Near pre-release', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Post release', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Finished product', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'In-process', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A patient was prescribed morphine 30mg per oral as needed for the treatment of lower back pain. The patient uses the medication several times for longer period. What is the most likely risk of the patient in the above case?',
                'answer' => 'Addiction to the medication',
                'explanation' => 'Morphine is an opioid with high abuse potential. Prolonged use, even for legitimate pain, can lead to addiction (psychological and physical dependence). Gastric irritation is more common with NSAIDs. Resistance to Tramadol is not a typical consequence. Aggravation of pain is not the primary risk.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Gastric irritation from the drug', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Resistance to Tramadol treatment', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Aggravation of the lower back pain', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Addiction to the medication', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In an institutional annual meeting, the CEO of a hospital tells to the professionals about the importance of collaborative environment. The CEO states that collaboration between health professionals should be an area of mutual interest. What is the most important mutual interest for the hospital staff?',
                'answer' => 'Satisfactory patient care',
                'explanation' => 'The ultimate goal of collaboration among health professionals is satisfactory patient care. While medicines, diagnostic tests, and budget are important, they are means to achieve quality patient care. Patient care is the shared goal that unites all health professionals.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Provision of all medicines', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Provision of all diagnostic tests', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Efficient use of budget', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Satisfactory patient care', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A certain pharmaceutical manufacturer filled an application for renewal of the license to the regulatory authority. A team of regulatory experts, who are working under licensing and inspection directorate, were assigned to handle the case. What activities will the experts do?',
                'answer' => 'Check validity of good manufacturing practices certificate',
                'explanation' => 'Regulatory experts reviewing a license renewal application must verify that the company meets all requirements, including a valid Good Manufacturing Practices (GMP) certificate. Contacting management for advice is not their role. Filling in the application is the company\'s responsibility. Accepting bribes is illegal and unethical.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Contact the company management to give their advice', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Fill-in the application and grant renewal', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Accept a bribe to grant the license', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Check validity of good manufacturing practices certificate', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist conducted antibiotic drug use evaluation and found that most patients were on Ceftriaxone though they can also be treated with other antibiotics like ciprofloxacin. The pharmacist wants to encourage the use of ciprofloxacin that will be expiring in two months unless utilized. What is the most appropriate way to disseminate the information?',
                'answer' => 'Develop drug bulletin and publish it in appropriate journal',
                'explanation' => 'A drug bulletin is a formal, evidence-based communication that reaches all prescribers and provides documented information for future reference. Phone calls and emails are less formal and may not reach all. Verbal information is not documented and may be forgotten.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Develop drug bulletin and publish it in appropriate journal', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Receive phone number of the prescribers and call them', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Collect email of the prescribers and sent them by email', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Attend morning session and give them verbal information', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A certain company wants to plant a new food processing industry in Ethiopian and submitted an application to get license. A team of experts were sent to evaluate the company\'s readiness to commence the production. Upon their examination the experts requested for waste handling procedure of the company but the company fails to provide the document. What will be the recommendation of the authority?',
                'answer' => 'Conduct impact assessment of the environment and prepare risk mitigation strategy.',
                'explanation' => 'The absence of a waste handling procedure indicates a gap in environmental compliance. The authority should require the company to conduct an environmental impact assessment and prepare a risk mitigation strategy before proceeding. Promoting the company ignores the deficiency. Starting production is premature. Halting construction permanently is excessive.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Promote the company management for the contribution of job creation.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Start the production since the food industry doesn\'t pose significant risk.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Conduct impact assessment of the environment and prepare risk mitigation strategy.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Halt the construction of the plant and switch to other sector.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist, while he was reviewing patients\' chart in wards, identified an empiric antibiotic prescribed for shorter duration. As a result, the pharmacist recommended an adjustment. However, the physician who ordered the medication refused to do so. What should the pharmacist approach be in this particular condition?',
                'answer' => 'Ask for the reason of refusal',
                'explanation' => 'The pharmacist should first ask for the reason of refusal to understand the physician\'s rationale. This opens communication and may resolve the disagreement. Convincing the patient first bypasses the physician. Agreeing on average duration compromises care. Reporting should be a last resort after communication fails.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Convince the patient first', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Ask for the reason of refusal', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Agree on average duration', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Report to the concerned body', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'It is an obligation to treat all clients in an equal and fair way. Appropriate decision should be made based on client need and fair distribution of resources. It would be inappropriate to make such decision based on how much he or she likes each client. This is one of the ethical principles that a pharmacy professional should abide by. What ethical principle is best described in this case?',
                'answer' => 'Justice',
                'explanation' => 'Justice is the ethical principle that requires fair and equal treatment of all patients, with decisions based on need rather than personal preference. Fidelity is faithfulness to commitments. Veracity is truthfulness. Non-maleficence is doing no harm.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Justice', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Fidelity', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Veracity', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Non-maleficence', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical researcher designed new dosage form for insulin. Following its administration, the drug was metabolized in the liver with no therapeutic effect. What was the route of administration used?',
                'answer' => 'Oral',
                'explanation' => 'Oral administration delivers drugs to the liver via the hepatic portal vein before reaching systemic circulation (first-pass metabolism). Insulin, being a protein, is destroyed in the GI tract and metabolized by the liver, resulting in no therapeutic effect. Parenteral, inhalation, and vaginal bypass first-pass metabolism.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Parenteral', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Inhalation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Oral', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Vaginal', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist working in a hospital pharmaceuticals purchasing department was asked for advice on ways to improve the affordability of medicines in the hospital. The pharmacist immediately noticed that most of the products were purchased from very few wholesalers which were supplying branded products. The hospital is allowed to purchase medicines independently. What would be the most appropriate action for the above scenario?',
                'answer' => 'Using open tender procurement by generic name',
                'explanation' => 'Open tender procurement by generic name increases competition, allows multiple suppliers to bid, and typically results in lower prices for equivalent quality medicines. Focusing on locally manufactured medicines may limit competition. Health insurance addresses patient payment, not hospital procurement cost. Open tender for branded products maintains high costs.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Giving special focus for locally manufactured medicines', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Using open tender procurement by generic name', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Establish health insurance for patients', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Using open tender procurement for branded products', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A general practitioner requested a drug information service pharmacist at 9:00 AM as "Which crystalloid is important to use for a patient with burn case?" The pharmacist formulated his responses very well and forwarded it at 11:00 AM through email as requested. After three days, the pharmacist called and asked the physician whether his information was relevant. The physician told him that his recommendation did not bring a response rather his patient is in metabolic acidosis. At this time, the pharmacist told him to change it to RL after thorough systematic search. What is the most likely reason for the pharmacist to call the physician?',
                'answer' => 'He is performing follow-up on the outcome of the information provided',
                'explanation' => 'The pharmacist called the physician three days after providing the information to ask if it was relevant and to check the patient\'s outcome. This is follow-up, an essential step in the drug information service process to ensure the information was useful and the patient improved.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'He has to be sure whether the information provided is delivered to the requestor', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'He is interested to obtain background information', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'He is interested to present the conflicting data to the requestor', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'He is performing follow-up on the outcome of the information provided', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Ethiopian Food and Drug Administration Authority accepted a certain company application for renewal of license. The officer working under the inspection and licensing directorate was tasked to evaluate the applicant\'s document. Upon examining the document, the officer noticed that the company\'s trade license has passed its due date. What will be the most appropriate feedback of the officer?',
                'answer' => 'Advise the client to renew its trade license',
                'explanation' => 'The company\'s trade license has expired. The officer should advise the client to renew the trade license first before the pharmaceutical license renewal can proceed. Submitting another application, paying for renewal, or withdrawing do not address the expired trade license.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Advise the client to submit another application', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Advise the client pay for the renewal service', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Advise the client to withdraw the application', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Advise the client to renew its trade license', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist managing the drug supply in a referral hospital plans to forecast the amount of medicines needed for the coming year based on past consumption records. What is the most appropriate source of information to be used in the above case?',
                'answer' => 'Consumption data',
                'explanation' => 'Past consumption data provides the most accurate basis for forecasting future medicine needs. It reflects actual usage patterns. Budget allocation is financial planning. Stock cards record current inventory. Purchase orders show what was ordered, not necessarily consumed.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Budget allocation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Stock cards', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Consumption data', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Purchase orders', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical company wants to purchase 10,000 cartons of a product. There are a number of suppliers in the market. What procurement method is most appropriate?',
                'answer' => 'Open tender',
                'explanation' => 'When there are a number of suppliers and the purchase is large (10,000 cartons), open tender is the most appropriate method. It allows all qualified suppliers to bid, ensuring competition and reasonable prices. Restricted tender limits suppliers. Competitive negotiation is for complex purchases. Direct procurement is for emergency or sole-source situations.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Restricted tender', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Competitive negotiation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Open tender', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Direct procurement', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A researcher wants to study health professionals\' job satisfaction among a public hospital. The hospital has 500 employees and the researcher needs to conduct a short survey. She decides that 100 sample employees are sufficient for the study. Which sampling technique is the best and appropriate for this study?',
                'answer' => 'Simple random sampling',
                'explanation' => 'With a known population of 500 and a sample of 100, simple random sampling gives every employee an equal chance of selection and is easy to implement for a short survey. Stratified sampling is for heterogeneous groups. Systematic sampling is used for large populations. Cluster sampling is for geographically dispersed populations.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Stratified random sampling', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Systematic sampling', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Simple random sampling', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Cluster sampling', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist working in a hospital wanted to reconcile pharmaceuticals using an inventory control techniques. The pharmacist wanted to arrange the pharmaceuticals based on the level of criticality or importance. What is the most appropriate technique to be used by the pharmacist?',
                'answer' => 'VEN Analysis',
                'explanation' => 'VEN (Vital, Essential, Desirable) Analysis classifies pharmaceuticals based on criticality or importance to patient care. Vital drugs are lifesaving, Essential drugs are important, Desirable drugs are least critical. ABC classifies by cost. FSN classifies by movement. STO is not a standard technique.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'VEN Analysis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'STO Analysis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'ABC Analysis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'FSN Analysis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A health care provider requested the availability of a particular drug product in the hospital from drug information center. The pharmacist has checked the availability of required drug in the pharmacy store. What is the most relevant information required to provide immediate response in this case?',
                'answer' => 'Telephone number',
                'explanation' => 'For an immediate response about drug availability, the most relevant information is the telephone number so the pharmacist can call the requestor directly with the answer. Email and fax are slower. Location is not necessary for a quick response.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'E-mail address', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Location of the requestor', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Telephone number', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Fax number', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacy case team in certain hospital has made a campaign to increase awareness of the community to return leftover pharmaceuticals from their homes. This way, the pharmacy managed to collect a number of medications. What is the most appropriate next step?',
                'answer' => 'To destroy the medications based on their requirement',
                'explanation' => 'Leftover medications collected from the community cannot be re-dispensed because their quality, storage history, and expiry are unknown. The most appropriate next step is to destroy them according to requirements (incineration, landfill, etc.). Allocating, distributing, or restocking would be unsafe and illegal.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To destroy the medications based on their requirement', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'To allocate the medications in the hospital\'s dispensary', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To distribute the medications to the nearby health center', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To take the medications back to the hospital\'s store', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A regulatory officer who is working in national drug regulatory authority came across a medicine dossier application for ciprofloxacin tablet. A shelf life of three years and different stability study data were proposed for the drug by the applicants. The regulatory officer wanted to ascertain the proposed shelf life of the drug. What is the most appropriate stability study data to be reviewed in the above case?',
                'answer' => 'Long term stability testing data',
                'explanation' => 'Long-term stability testing data (real-time studies at recommended storage conditions) is used to establish the shelf life of a drug. Accelerated and stress studies are for predicting stability and identifying degradation products. Photo stability is for light-sensitive drugs.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Photo stability testing data', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Accelerated stability testing data', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Long term stability testing data', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Stress stability testing data', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical industry manufactures a drug product, which is sensitive to UV light. This drug product is also hygroscopic. The industry selected a suitable packaging material for this product. What property of the selected packaging material is most important for this product?',
                'answer' => 'Protection',
                'explanation' => 'The drug is UV-sensitive and hygroscopic (absorbs moisture). The packaging material must provide protection from light and moisture. Safety, compatibility, and performance are important but protection is the most critical property for this specific product.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Safety', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Compatibility', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Protection', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Performance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A healthcare provider wants to administer quinine by mixing with 500ml normal saline solution to unconscious malaria patient. What is the most appropriate route of administration?',
                'answer' => 'Intravenous',
                'explanation' => 'An unconscious patient cannot receive oral medication. Quinine mixed with normal saline is administered via intravenous infusion for rapid delivery. Intradermal, intramuscular, and subcutaneous are not appropriate for large-volume quinine administration.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Intradermal', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Intravenous', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Intramuscular', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Subcutaneous', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A researcher, who is working at a human resource department of a university, is interested to know attitude and perception of the university\'s former students on use of contraceptives methods. The researcher has planned to collect data through correspondence. What data collection tool is most appropriate for this study?',
                'answer' => 'Questionnaire',
                'explanation' => 'Correspondence (mail, email) is best suited for a questionnaire, which can be sent to former students wherever they are. Interviews require face-to-face contact. Document analysis uses existing records. Observations require direct observation.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Interviews', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Document analysis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Questionnaire', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Observations', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist who is working as a manager of a health center medical store, allocated stocks usando alphabetical order by generic name. The pharmacist identified that the weakness of the system is that it needs reorganization of the store in some situations. What is the most likely situation that requires reorganization of the store?',
                'answer' => 'Whenever essential medicines list is changed',
                'explanation' => 'Alphabetical ordering by generic name requires reorganization when new medicines are added or the essential medicines list is changed, because new items must be inserted in alphabetical order. Expiry, stock-out, and issuing do not change the alphabetical order.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Whenever pharmaceuticals are expired', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Whenever stock-out pharmaceutical arrives', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Whenever pharmaceuticals are issued', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Whenever essential medicines list is changed', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'To facilitate rational selection of key medicines at a general hospital, the drug and therapeutic committee has developed a document containing the hospital specific medicine\'s list. What is the likely category of the document?',
                'answer' => 'Essential medicine list',
                'explanation' => 'A hospital-specific medicines list developed by the DTC is a hospital formulary or essential medicine list for that hospital. The national drug formulary is national. Standard treatment guideline provides treatment protocols. Formulary manual is a broader term.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'National drug formulary', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Essential medicine list', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Standard treatment guideline', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The formulary manual', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Pharmaceutical companies arrange dedicated storage facilities for the products that they manufacture. Different drug products require different conditions of storage based on types of dosage forms or nature of the active drug. What is the significance of dedicating storage condition to products?',
                'answer' => 'Maintaining the stability of products',
                'explanation' => 'The primary significance of dedicated storage conditions is to maintain the stability of drug products. Different products require different temperature, humidity, and light conditions to remain stable and effective. Preventing mix-ups is important but secondary. Smooth movement and identification are operational benefits.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Preventing products mix-ups and contamination', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Facilitating smooth movement in the store', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Maintaining the stability of products', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Easing identification of one product from the other', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A medical store head has recorded the currently purchased pharmaceuticals on a transaction record. While receiving, the store head categorized the items as medical supplies, medical equipments and medicines. What is the most likely transaction record used by the pharmacist?',
                'answer' => 'Model 22/1',
                'explanation' => 'In the Ethiopian pharmaceutical supply system, Model 22/1 is the bin card or stock record used to record purchases and categorize items. Model 6/1 is a requisition form. Model 20/1 and Model 19/1 are other specific forms.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Model 22/1', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Model 6/1', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Model 20/1', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Model 19/1', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist, who is working in a hospital pharmacy store, received a pharmaceutical product from a local supplier. While checking the manufacturer\'s recommended storage condition, no specific instruction was written on the label. What is the most likely appropriate storage condition for this product?',
                'answer' => 'In a dry, well-ventilated premises at To of +15 to 25°C',
                'explanation' => 'When no specific storage instruction is provided, the default is room temperature, which is 15-25°C in a dry, well-ventilated area. +8 to 15°C is cool. +2 to 8°C is refrigerated. +25 to 40°C is too warm.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'In a dry, well-ventilated premises at To of +8 to 15°C', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'In a dry, well-ventilated premises at To of +2 to 8°C', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'In a dry, well-ventilated premises at To of +25 to 40°C', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'In a dry, well-ventilated premises at To of +15 to 25°C', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist was requested to evaluate an article that compares the effectiveness of Pantoprazole with ranitidine for peptic ulcer diseases. In the method section of the article investigators mentioned the use of randomization technique during study participant recruitment. What would be the justification for randomization of the study participants in this article?',
                'answer' => 'To minimize selection bias',
                'explanation' => 'Randomization ensures that each participant has an equal chance of being assigned to either treatment group, which minimizes selection bias and balances known and unknown confounders. Type I and Type II errors are related to statistical significance and power. Measurement bias is minimized by blinding.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To minimize type II error', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To minimize measurement bias', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To minimize selection bias', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'To minimize type I error', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist has purchased Oxytocin, Diazepam, Amoxicillin, and Anti-D from Ethiopian pharmaceutical supply agency. What is the most appropriate shipment condition?',
                'answer' => 'Cold box for Oxytocin and Anti-D',
                'explanation' => 'Oxytocin and Anti-D are both cold chain products that require shipment in a cold box (2-8°C). Diazepam and Amoxicillin are stable at room temperature and do not require cold chain.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cold box for Oxytocin and Anti-D', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Cold box for Diazepam and Anti-D', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cold box for Amoxicillin and Diazepam', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cold box for Diazepam and Oxytocin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist in a pharmaceutical industry is expected to follow the implementation of good packaging and labeling culture of the industry. What is the most important information the label should contain?',
                'answer' => 'The batch number of the product',
                'explanation' => 'The batch number is the most important information on a label because it allows traceability of the product to its manufacturing batch. If a quality issue arises, the batch number enables identification and recall of affected products. Manufacturing procedure and QC tests are not on labels. Country of manufacture is required but less critical than batch number.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The batch number of the product', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The manufacturing procedure implemented', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Country where the product is manufactured', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The quality control tests conducted', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical researcher is designing a packaging material for ophthalmic formulation, fluocinolone acetonide intravitreal implant for treating chronic diabetic macular oedema. What appropriate requirement should the packaging material fulfill?',
                'answer' => 'Must ensure sterility during entire shelf life',
                'explanation' => 'An intravitreal implant is placed directly into the eye, which is a sterile site. The packaging must ensure sterility throughout the product\'s shelf life to prevent serious eye infections. Contributing to stability is required, not optional. Difficulty of administration is undesirable. Compatibility must be with both drug and excipient.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'May not contribute for product stability', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Offers difficulty of administration to the patient', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Compatible with drug, but may not with excipient', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Must ensure sterility during entire shelf life', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A male pharmacist working in mini-laboratory has prepared cocoa base, glycerin suppositories and glycerinated gelatin suppositories. After packing the product with appropriate material, he put the recommended storage temperature on the label. What is the most important property that determines the storage temperature in this case?',
                'answer' => 'Melting point',
                'explanation' => 'Suppositories are solid at room temperature but melt at body temperature to release the drug. The melting point of the suppository base (cocoa butter, glycerin, gelatin) determines the appropriate storage temperature to prevent melting during storage. Water solubility, hygroscopicity, and viscosity are not the primary determinants.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Water solubility', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Melting point', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Hydroscopicity', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Viscosity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical fund and supply agency wanted to procure pharmaceutical products from potential suppliers. The agency invited all local and international suppliers to participate in the tender. What kind of procurement method is applied by the agency?',
                'answer' => 'Open tender',
                'explanation' => 'Open tender invites all local and international suppliers to participate, ensuring maximum competition and transparency. Competitive negotiation is for complex purchases. Restricted tender invites only pre-qualified suppliers. Direct tender is for sole-source or emergency purchases.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Competitive negotiation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Open tender', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Restricted tender', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Direct tender', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical company wanted to study the effect of a new anti-hypertensive drug on patients\' blood pressure level. Which data collection method is most suitable for this study?',
                'answer' => 'Biological measures',
                'explanation' => 'Blood pressure level is a biological measure that must be measured directly using a sphygmomanometer. Document review uses existing records. Observation is for behavioral studies. Interview collects subjective information.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Document review', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Observation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Biological measures', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Interview', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A hospital pharmacy department reported that the time between new stocks are ordered and received to be used is 15 days. What is the most likely key performance indicator that the department reporting?',
                'answer' => 'Lead time',
                'explanation' => 'Lead time is the total time from when an order is placed to when the goods are received and available for use. Delivery time is only the transit time. Transportation time is part of lead time. Procurement time is the time to process the purchase.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Delivery time', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Lead time', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Transportation time', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Procurement time', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A medicine dossier assessor is reviewing product dossier application for a drug. The assessor started from module one and confirmed that documents like certificate of pharmaceutical product, summary of product characteristics, good manufacturing practice certificate and certificate of suitability are attached within the application. The assessor wanted to give attention whether this product is produced consistently and controlled with the quality standard appropriate to the intended use. Which submitted document should be targeted by the assessor in the above case scenario?',
                'answer' => 'Good manufacturing practice certificate',
                'explanation' => 'The Good Manufacturing Practice (GMP) certificate provides evidence that the product is produced consistently and controlled according to quality standards appropriate to its intended use. Summary of product characteristics describes the product. Certificate of pharmaceutical product is for export. Certificate of suitability is for pharmacopoeial substances.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Summary of product characteristics', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Certificate of pharmaceutical product', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Certificate of suitability', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Good manufacturing practice certificate', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist is reviewing a prescription for a patient with hypertension. The prescription includes a beta-blocker and a calcium channel blocker. The pharmacist notices that the patient has a history of asthma. Which of the following is the most appropriate action for the pharmacist to take?',
                'answer' => 'Contact the prescriber to discuss the potential risk of beta-blockers in asthma and suggest an alternative',
                'explanation' => 'Beta-blockers are generally contraindicated in asthma because they can cause bronchoconstriction. The pharmacist should contact the prescriber to discuss the risk and suggest an alternative. Substituting without consulting is outside the pharmacist\'s scope. Refusing to dispense without communication is inappropriate. Dispensing without concern ignores a significant safety issue.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dispense the medication as prescribed and counsel the patient on asthma management', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Contact the prescriber to discuss the potential risk of beta-blockers in asthma and suggest an alternative', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Substitute the beta-blocker with an ACE inhibitor without consulting the prescriber', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Refuse to dispense the medication and send the patient to another pharmacy', 'is_correct' => 0],
                ]
            ],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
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

        $this->command->info("Seeded {$order} questions with options for Pharmacy Exit Exam 2015.");
    }
}

