<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PharmacyExitExam2016Seeder extends Seeder
{
    public function run(): void
    {
        $examId = 10032;
        $deptId = DB::table('departments')->where('topic_name', 'Pharmacy')->value('id');
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        if (!$deptId) {
            $this->command->error('Pharmacy department not found.');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => 236, 'code' => 'PHRM-503', 'name' => 'Pharmacy Exit Exam 2016', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 236, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Pharmacy Exit Exam 2016 (PHRM-503).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Pharmacy Exit Exam 2016',
            'description' => '2016 Ethiopian Pharmacy Exit Examination covering Pharmaceutical Care, Pharmaceutical Sciences & Technology, Supply Management, Pharmacy Law & Ethics, and Dispensing & Drug Information Services.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => 236,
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
                'question_text' => 'A pharmaceutical compounder is asked to compound ichthammol paste for a patient to reduce eczema caused by pruritus. The media in which the drug should distribute is required to be selected. What is the appropriate media in this case?',
                'answer' => 'b. Ointment base',
                'explanation' => 'Ichthammol is used in topical formulations for its anti-inflammatory and antiseptic properties, particularly for eczema and pruritus. An ointment base provides an occlusive, emollient medium that enhances drug penetration and provides a protective barrier on the skin. Ichthammol paste formulations typically use ointment bases such as petrolatum or wool fat to ensure proper distribution and therapeutic effect.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Oil-water mixture', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Ointment base', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Water alone', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Oily liquid', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'It is the basis for the obligation to treat all clients in an equal and fair way. Appropriate decision is based on client\'s need and fair distribution of resources. It would be inappropriate to make such decision based on how much health professionals like each client. This is one of the ethical principles that pharmacy professionals should abide by. What is the most likely ethical principle that the above description refers to?',
                'answer' => 'd. Justice',
                'explanation' => 'Justice is the ethical principle that requires treating all patients fairly and equitably, without discrimination based on personal characteristics or how much a provider likes them. It emphasizes fair distribution of resources based on patient needs rather than personal preferences, which aligns directly with the scenario described.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Veracity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Fidelity', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Non-maleficence', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Justice', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist is identifying drugs that need to be placed in a lockable cabinet. Which class of drugs is most likely identified by the pharmacist?',
                'answer' => 'a. Narcotic drugs',
                'explanation' => 'Narcotic (controlled) drugs are subject to strict regulatory requirements and must be stored in securely locked cabinets to prevent diversion, theft, or misuse. Cardiovascular and gastrointestinal drugs do not typically require such specialized secure storage.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Narcotic drugs', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Cardiovascular drugs', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Gastro-intestinal drugs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the ten years National strategic planning, an organization is developing its strategic plan for its sectors. The organization is reviewing its past experience and identifying barriers in the organizational structure. What is the most appropriate description of this stage?',
                'answer' => 'a. Analyzing the situation',
                'explanation' => 'Situation analysis is the initial stage of strategic planning where an organization reviews its past experiences, assesses its current state, and identifies internal and external barriers. This diagnostic phase involves examining the organizational structure and environment before setting objectives or identifying specific roles.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Analyzing the situation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Identifying the roles of the community', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Setting the objectives of the program', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Identifying financial constraints', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist collected data on the utilization of medication as ordinal data in a community. The data obtained were ordered from low to high. What graphical presentation is appropriate?',
                'answer' => 'b. Bar graph',
                'explanation' => 'Bar graphs (or column charts) are the most appropriate visualization for ordinal categorical data with a limited number of ordered categories (e.g., low, medium, high). Ogive curves are used for cumulative frequency distributions, box plots display quartiles and outliers for continuous data, and stem-and-leaf displays are for smaller datasets showing distribution shape.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ogive curve', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Bar graph', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Box and Whisker plot', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stem and leaf display', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical analyst in quality control developed a new High Performance Liquid Chromatography (HPLC) method for testing a drug. Before using the newly developed method, the analyst wants to measure the relationship between the measured value and accepted true value. Which parameter is most appropriate in this case?',
                'answer' => 'b. Accuracy',
                'explanation' => 'Accuracy refers to the degree of closeness between a measured value and the true or accepted reference value. Precision refers to the closeness of repeated measurements to each other, sensitivity relates to the ability to detect low concentrations, and specificity is the ability to measure the analyte without interference from other components.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Sensitivity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Accuracy', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Precision', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Specificity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A researcher wanted to undertake a systematic review of articles published on the prevalence of diabetes mellitus. The researcher found about 100 articles published relating to the disease. Because of the inadequacy of time to read all of the contents of the articles, the researcher decided to read the key results quickly and accurately. What is the most appropriate component of the article for the researcher to read?',
                'answer' => 'c. Abstract',
                'explanation' => 'The abstract provides a concise summary of the entire article, including the research question, methods, key findings, and conclusions. It is specifically designed for quick screening to determine relevance and key results without reading the full text. While results sections contain detailed findings, the abstract offers the most efficient overview.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Conclusion', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Results', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Abstract', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Statement of the problem', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client in a community pharmacy presented with a prescription for Benzyl Benzoate Lotion. He is living with two brothers and three sisters. What should be the most appropriate counseling to prevent transmission to siblings?',
                'answer' => 'c. Avoid sharing of clothes and other materials touching the skin',
                'explanation' => 'Scabies is transmitted through prolonged skin-to-skin contact and sharing of clothing, bedding, and towels. While treating close contacts is important, the immediate counseling priority for preventing transmission is advising against sharing personal items that touch the skin. Benzyl benzoate should not be shared indiscriminately, and all household contacts should be evaluated for treatment.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Share the benzyl benzoate lotion among family members', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Advise not to wash the affected body part before applying the lotion', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Avoid sharing of clothes and other materials touching the skin', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Empirically treat all family members of the patient for scabies', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The head of a hospital pharmacy planned to implement the Ethiopian Hospital Reform Implementation Guideline (EHRIG) in the first quarter of 2014 to achieve more than 90 percent progress of pharmacy services by fiscal year. The head closely checks the pharmacist\'s activity using checklists every week. What most appropriately describes this?',
                'answer' => 'c. Monitoring',
                'explanation' => 'Monitoring involves the continuous, ongoing collection and review of data to track progress toward objectives during program implementation. The head\'s weekly checklist review is a monitoring activity—it tracks ongoing activities against targets. Evaluation occurs at specific points to assess outcomes, while feedback involves providing information back to staff for improvement.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Intervening', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Feed backing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Monitoring', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Evaluating', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A newly hired pharmacist was given an orientation on the hospital\'s medical store system. The hospital uses the "First Expired/First Out" (FEFO) principle except in cases of products with long or no expiry dates, in which case the "First In/First Out" (FIFO) system can be used. The new pharmacist was asked to identify which products are to be in the category with long or no expiry dates. What are the most likely products to be in this category?',
                'answer' => 'b. Supplies such as gauzes and cotton',
                'explanation' => 'Medical supplies such as gauze, cotton, and bandages typically have very long or no expiry dates compared to pharmaceutical products. Vaccines have strict expiry dates and cold chain requirements, tablets and dry medicines have defined expiry dates, and ointments also have expiry dates. Therefore, gauze and cotton fall into the FIFO category.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Vaccines used in immunization', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Supplies such as gauzes and cotton', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Tablets and other dry medicines', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ointments with non-aqueous ingredients', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist working in a pharmacy compounded Miconazole Nitrate cream (2%) for fungal skin infection treatment. The prescription ordered the patient to apply twice a day for ten days. What is the most appropriate container that the pharmacist should use in this case?',
                'answer' => 'd. Wide-mouthed jar',
                'explanation' => 'Wide-mouthed jars are the standard container for dispensing creams and semisolid preparations for topical use. They allow easy access for the patient to withdraw the product with clean fingers or a spatula. Glass tubes are for liquid preparations, prefilled syringes are for injectables, and hermetic canisters are for products requiring complete air exclusion.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Glass tube', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Prefilled syringe', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hermetic canister', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Wide-mouthed jar', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In the process of compounding pharmaceuticals, pharmacists are expected to wear goggles, head covers and fully covered shoes. What is the most likely reason for suggesting head cover?',
                'answer' => 'a. Prevent product contamination',
                'explanation' => 'Head covers in pharmaceutical compounding serve to prevent hair, dandruff, and other particles from falling into the product, thereby maintaining product purity and preventing contamination. This is a standard Good Manufacturing Practice (GMP) requirement in cleanroom environments.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Prevent product contamination', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Protect from danger of spillage', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To appear more professional', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Protect from hair damage', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist working in a hospital emergency pharmacy got a telephone order for Mebendazole but misunderstood the order. What type of pharmacovigilance problem did the pharmacist encounter?',
                'answer' => 'c. Medication error',
                'explanation' => 'A medication error is any preventable event that may cause or lead to inappropriate medication use or patient harm, including errors in prescribing, transcribing, dispensing, or administration. A transcription/communication error falls under medication errors. Adverse drug reactions and events refer to actual harm from a drug, not process errors.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Adverse drug reaction', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Poor quality product', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Medication error', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Adverse drug event', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 72-year-old man came to a health center pharmacy with a prescription of hydrochlorothiazide 25 mg tablets. The pharmacist was receiving the prescription through a window with security bars and protective glass. The patient was not happy with the communication he had with the pharmacist. What is the most likely factor affecting their communication in this case?',
                'answer' => 'b. Presence of physical barrier',
                'explanation' => 'The security bars and protective glass create a physical barrier that impedes effective communication between the pharmacist and patient. Physical barriers can muffle speech, prevent clear eye contact, and create a sense of distance. While privacy and non-verbal communication are relevant, the physical barrier is the direct environmental factor described.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lack of patient privacy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Presence of physical barrier', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Non-verbal communication', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Level of respect for the patient', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist working in a pharmaceutical industry manufactured diazepam 5 mg per 1 ml emulsion injection. After testing the formulation, bacterial growth within the formulation was identified, causing degradation of the emulsifying agent. What type of instability most likely happened?',
                'answer' => 'a. Microbial',
                'explanation' => 'Microbial instability refers to degradation or spoilage of a pharmaceutical formulation caused by microbial growth. The scenario explicitly identifies bacterial growth causing degradation of the emulsifying agent. Physical instability would involve phase separation or creaming without microbial involvement, chemical instability involves molecular degradation, and thermal instability results from temperature effects.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Microbial', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Physical', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Chemical', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Thermal', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A physician wanted to prescribe Diazepam 5 mg for a five-year-old child. The child cannot take oral medication. The attending physician requested the pharmacist about possible other routes of administration for this drug. What is the most relevant tertiary source of information to answer the above query?',
                'answer' => 'a. Pediatric and Neonatal Dosage Handbook',
                'explanation' => 'A tertiary source provides summarized, evaluated information. The Pediatric and Neonatal Dosage Handbook is a specialized tertiary reference specifically addressing pediatric dosing and routes of administration for medications in children. It would directly answer questions about alternative routes for diazepam in a pediatric patient. Poisoning handbooks focus on toxicology, therapeutics textbooks are broader, and nonprescription drug handbooks cover OTC products.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pediatric and Neonatal Dosage Handbook', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Poisoning and Toxicology Handbook', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Textbook of Therapeutics', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Handbook of Nonprescription Drugs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist is asked to assess the stock status of Aspirin 81 mg in a clinic. There are 100 units of Aspirin tablets in the store and 25 units of the medication are dispensed every month. For how long is the available Aspirin most likely to last?',
                'answer' => 'c. Four months',
                'explanation' => 'Months of Stock (MOS) is calculated by dividing the current stock on hand by the average monthly consumption: 100 units ÷ 25 units/month = 4 months. This means the current stock will last approximately 4 months at the current rate of consumption.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Two months', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'One month', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Four months', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Three months', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A team of regulatory officers were sent to conduct an inspection on the working condition of a drug wholesaler operating in the city. During inspection, the officers noticed that the wholesaler is distributing drugs without an invoice. What appropriate measure will be taken by the officers?',
                'answer' => 'c. They will close the company till further action is taken',
                'explanation' => 'Distributing drugs without invoices is a serious regulatory violation that compromises drug traceability and accountability. Regulatory authorities have the power to suspend or close operations of wholesalers found in violation until proper investigation and corrective actions are completed.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'They will award a certificate for its effort in helping the community', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'They will accept its application for renewal of license', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'They will close the company till further action is taken', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'They will encourage its stride to avail essential drugs to the community', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A sterile pharmaceutical manufacturing firm requires primary packages for low volume parenterals which provide protection to the sterile materials throughout the shelf life. What would be the most appropriate container for the formulations?',
                'answer' => 'd. Glass vials',
                'explanation' => 'Glass vials are the standard primary container for low-volume parenterals (injectables) because glass is inert, impermeable, provides excellent protection against moisture and oxygen, and can withstand sterilization processes. Prefilled syringes are suitable for specific applications but glass vials remain the most versatile and widely used. Low density polyethylene and plastic bags are not suitable for sterile parenteral products.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Prefilled syringes', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Low density polyethylene container', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Plastic bags', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Glass vials', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical company wants to register Digoxin 0.25 mg tablet in the Ethiopian market. What is the most critical quality parameter that the Abbreviated New Drug Application (ANDA) dossier form should check for this drug?',
                'answer' => 'c. Content uniformity',
                'explanation' => 'Digoxin has a narrow therapeutic index, meaning small differences in drug content can lead to therapeutic failure or toxicity. Content uniformity is critical for narrow therapeutic index drugs to ensure each tablet contains the labeled amount within tight specifications. Hardness, sterility (tablets are non-sterile), and appearance are less critical quality parameters for this drug.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hardness', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Sterility', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Content uniformity', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Appearance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist working in a pharmaceutical industry was assigned to supervise the production activity of the industry. The pharmacist observed one more number of filling operators in the production room and ordered the worker to leave the production room. What is the most important implication of reducing the number of workers from the room?',
                'answer' => 'c. To reduce risk of product contamination',
                'explanation' => 'In pharmaceutical manufacturing, the number of personnel in a production area is strictly controlled to minimize the risk of microbial and particulate contamination. Each additional person increases the bioburden and particle generation in the cleanroom environment. Reducing unnecessary personnel is a critical contamination control measure.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To lessen the effort', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To balance with the number of workers in other areas', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To reduce risk of product contamination', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'To allow break to one of the workers', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Clinicians from an emergency department of a hospital are requesting information on the management of poisoning from Paracetamol, Malathion, Phenobarbital and Diazepam frequently. Paracetamol and Malathion poisonings account for more than 97 percent of the cases and 90 percent of the patients died due to poisoning of either Malathion or Phenobarbital. Which drug needs immediate information drug alert for this hospital?',
                'answer' => 'd. Malathion',
                'explanation' => 'Malathion appears in both high-frequency (97% of cases) and high-mortality (90% of deaths) categories. While Paracetamol also has high frequency, Malathion is uniquely associated with high mortality. Phenobarbital is associated with mortality but not as frequent. Therefore, Malathion represents the most urgent dual threat requiring immediate drug information alert.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Phenobarbital', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Diazepam', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Paracetamol', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Malathion', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist in a pharmaceutical industry supervises overall manufacturing activities such as filling and labeling. What department is most responsible for labeling activities?',
                'answer' => 'c. Production',
                'explanation' => 'Labeling is an integral part of the production process in pharmaceutical manufacturing. The production department is responsible for applying labels to finished products as part of the manufacturing operation. Microbiology handles testing, administration handles management functions, and maintenance handles equipment.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Microbiology', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Administration', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Production', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Maintenance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist working at a zonal health department was asked to perform economic analysis to help make the choice between introducing a new medication for the treatment of cancer and buying ambulances for maternal and child health services. The pharmacist identified both costs and benefits in monetary terms. Which economic evaluation technique is most appropriate in this case?',
                'answer' => 'd. Cost benefit analysis',
                'explanation' => 'Cost-benefit analysis (CBA) compares interventions by expressing both costs and outcomes (benefits) in monetary terms. This allows comparison of fundamentally different programs (cancer medication vs. ambulances) on a common economic scale. Cost-effectiveness analysis uses natural health units, cost-utility uses quality-adjusted life years, and cost-minimization assumes equivalent outcomes.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cost minimization analysis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cost utility analysis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cost effectiveness analysis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cost benefit analysis', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 46-year-old patient who was being treated for uncontrolled hypertension finally died with a hemorrhagic stroke after admission in hospital for a long period of time. The physician claimed the death is natural death. In contrast, the pharmacist reported that the death is because of medication error. What is the first measure that can be taken to reveal the truth behind this case?',
                'answer' => 'a. Reviewing the patient\'s medical records',
                'explanation' => 'The patient\'s medical records are the primary source of objective documentation of the clinical course, medications administered, vital signs, and interventions. Reviewing these records is the essential first step in any medication error investigation to establish facts before seeking other information or opinions.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reviewing the patient\'s medical records', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Collecting information from the attendants', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Reviewing relevant clinical trial findings', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Consulting a senior clinical pharmacist', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist was asked to advise on the most appropriate transport timing for a drug at different health facilities. What is the most appropriate timing for safe transportation?',
                'answer' => 'a. Start driving early in the day',
                'explanation' => 'Early morning transportation allows for travel during cooler parts of the day, reducing heat exposure for temperature-sensitive pharmaceuticals. It also provides more daylight hours for safe driving and allows arrival at the destination with time to properly store products.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Start driving early in the day', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Start driving in the afternoon', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Start driving at midnight', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Start driving in the evening', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 26-year-old pregnant woman came to a community pharmacy requesting advice on ways of inducing abortion. She narrated that she got pregnant after having sexual intercourse with a family member two months back. What is the most likely legal claim for the woman\'s case?',
                'answer' => 'a. Abortion is allowed if the woman has been raped',
                'explanation' => 'In Ethiopia, abortion is legal in cases of rape, incest, or when the pregnancy results from sexual intercourse with a family member (incest). The scenario describes sexual intercourse with a family member, which constitutes incest and qualifies for legal abortion under Ethiopian law.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Abortion is allowed if the woman has been raped', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Abortion can be performed by health professionals', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Abortion is allowed if the woman has a mental problem', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Abortion is not allowed since it is illegal in the country', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A referral hospital has a policy of unpacking and checking stock items when receiving items from suppliers. The hospital management asked the medical store manager to recommend the ideal number of people who should perform unpacking and checking of stock. What is the most appropriate number of people to conduct the unpacking and checking?',
                'answer' => 'c. Two',
                'explanation' => 'Having two people perform unpacking and checking provides a system of checks and balances, reducing the risk of errors or discrepancies going undetected. One person alone has no verification, while three or four people would be inefficient and impractical for this task.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'One', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Four', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Two', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Three', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist working in the warehouse of a pharmaceutical industry was checking the labeling information on the products. This information is important to determine the identity of the product. What information is most likely assessed by the pharmacist?',
                'answer' => 'd. Name of product',
                'explanation' => 'The product name is the primary identifier that distinguishes one pharmaceutical product from another. While batch number, re-test period, and manufacturing date are important quality parameters, they do not identify what the product actually is. The product name provides the essential identity information.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Product batch number', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Re-test period of active agent', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Manufacturing date of inputs', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Name of product', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A physician requested a pharmacist assigned to a medical ward about the evidence supporting addition of Spironolactone to the regimen containing standard dose of Metoprolol, aspirin and enalapril for heart failure. Verification of patient background information showed a raised serum creatinine level of 1.9 mg/dl. What is the most appropriate category of ultimate question for this query?',
                'answer' => 'b. Safety',
                'explanation' => 'The raised serum creatinine level (1.9 mg/dl) indicates renal impairment. Spironolactone is a potassium-sparing diuretic that can cause hyperkalemia, especially in patients with renal impairment. The pharmacist must evaluate the safety of adding spironolactone given this patient\'s impaired renal function, making safety the ultimate question category.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Compatibility', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Safety', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Administration', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Availability', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A quality assurance officer working in a drug manufacturing company strives to produce drug products that are consistent in quality and controlled to the quality standards appropriate to their intended use and as required by the marketing authorization or product specification. What is the most likely principle that the officer is following?',
                'answer' => 'a. Good manufacturing practice',
                'explanation' => 'Good Manufacturing Practice (GMP) is the system that ensures pharmaceutical products are consistently produced and controlled according to quality standards appropriate for their intended use. GMP covers all aspects of production from materials and premises to equipment and training. Good Laboratory Practice applies to non-clinical testing, and Good Clinical Practice applies to clinical trials.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Good manufacturing practice', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Good laboratory practice', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Good dispensing practice', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Good clinical practice', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The Ethiopian Food and Drug Administration Authority sent a team of experts to evaluate the operational status of a particular drug distributor for the purpose of relicensing. The team wants to evaluate the cold chain system for pharmaceuticals. What is the most likely item that the team will examine?',
                'answer' => 'a. Monitoring system of the cold chain',
                'explanation' => 'The cold chain monitoring system is the most critical component to evaluate because it ensures that temperature-sensitive pharmaceuticals are maintained within required temperature ranges throughout storage and distribution. This includes temperature monitoring devices, data loggers, alarms, and record-keeping systems that document continuous compliance.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Monitoring system of the cold chain', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The cleanliness of the designated area', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The area designated for the products', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The human expertise assigned to handle the drug distribution', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist compounded a formulation which requires constant intimate contact with the primary pack. The formulation requires sterility and the pack should take nothing out of the product or add nothing into it. What is the most likely dosage form formulated in the above case?',
                'answer' => 'b. Ophthalmic liquid',
                'explanation' => 'Ophthalmic liquids are required to be sterile and must be packaged in containers that maintain sterility while being in intimate contact with the formulation. The container must be inert—not leaching substances into the product or absorbing components from it. Nasal liquids, oral liquids, and otic liquids are not required to be sterile.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Nasal liquid', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Ophthalmic liquid', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Oral liquid', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Otic liquid', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The methods of measuring the actual tendency of having the average position value at which data tend to concentrate are called measures of central tendency, and being affected by the number of items than the extreme value expresses one of the measures of central tendency of a dataset. What is the most likely measure of central tendency the above description refers to?',
                'answer' => 'd. Median',
                'explanation' => 'The median is the middle value when data is ordered from low to high, and it is less affected by extreme values (outliers) and the number of items than the mean. The description states it is "affected by the number of items than the extreme value," which distinguishes the median from the mean. The range is a measure of dispersion, not central tendency.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Mean', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Mode', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Range', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Median', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist working in a branch office of the food and drug administration was recently promoted to a new position with the responsibility of planning, organizing, staffing and controlling in the organization. What capacity best describes the role of the pharmacist in the current position?',
                'answer' => 'd. Manager',
                'explanation' => 'Planning, organizing, staffing, and controlling are the four classic functions of management. A manager is responsible for these functions to achieve organizational goals. A supervisor focuses on overseeing work, a coordinator arranges activities, and a leader focuses on vision and motivation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Coordinator', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Supervisor', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Leader', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Manager', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A patient who has been taking a medicine comes to a clinic and complains about the unwanted effects of the drug. A clinician suspects a medicine-related problem and carries out a thorough physical examination with appropriate laboratory tests. The results of clinical examination showed that the patient has developed drug hypersensitivity. What is the most appropriate next step to be taken?',
                'answer' => 'd. Withdraw the medicine',
                'explanation' => 'When a patient has developed drug hypersensitivity, the offending drug must be immediately withdrawn to prevent potentially life-threatening reactions. Hypersensitivity reactions can range from mild rash to anaphylaxis. Increasing or continuing the drug would worsen the reaction, and dose reduction is not appropriate for hypersensitivity.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Increase the dose', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Decrease the dose', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Continue the medicine', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Withdraw the medicine', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A hospital medical store handles pharmaceuticals according to their proper storage requirements. The store keeper wants to know the proper height and distance in case of using pallets to make sure that water and other liquids do not damage the stored items. What are the most appropriate height and distance to maintain while using pallets?',
                'answer' => 'a. 30 cm high and 10 cm away from the walls',
                'explanation' => 'Standard storage guidelines recommend that pallets be at least 30 cm above the floor to protect from water damage and allow cleaning underneath, and at least 10 cm away from walls to prevent moisture transfer from walls and allow pest control access.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '30 cm high and 10 cm away from the walls', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => '10 cm high and 10 cm from the next pallet', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '10 cm high and 30 cm away from the walls', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '30 cm high and 30 cm from the next pallet', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Availability of essential medicines is one of the major concerns in Ethiopia. Currently, the government has instituted or is in the process of instituting insurance systems for different segments of the society to help them by paying for different aspects of health care including medicines. Which insurance scheme is designed for people in the informal sector of the economy?',
                'answer' => 'c. Community-based health insurance',
                'explanation' => 'Community-based health insurance (CBHI) is specifically designed for people in the informal sector who are not covered by formal employment-based insurance schemes. Social health insurance targets formal sector employees, private insurance is commercial, and tax-based insurance covers all citizens through government revenue.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Social health insurance', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Private health insurance', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Community-based health insurance', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Tax-based health insurance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Pharmaceuticals for the treatment of malaria, TB and HIV/AIDS in Ethiopia are usually called program pharmaceuticals which have different financial management. What is the most appropriate source of finance for these pharmaceuticals?',
                'answer' => 'a. Non-government organizations',
                'explanation' => 'Program pharmaceuticals for malaria, TB, and HIV/AIDS in Ethiopia are primarily financed through donor funding from international non-government organizations, global health initiatives (such as the Global Fund), and development partners. These programs receive substantial external support because of their public health importance.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Non-government organizations', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Private companies', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Civic organizations', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Insurance programs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist working in a pharmaceutical manufacturing plant received a drug product container. Before using the container for packaging, he made a visual inspection and refused to use it. What could be the most likely reason for his rejection?',
                'answer' => 'd. The container was not properly cleaned',
                'explanation' => 'Visual inspection of a drug product container would reveal physical defects or contamination. If the container was not properly cleaned, visible residue, particles, or stains would be apparent, making it unsuitable for pharmaceutical packaging. Reactive/additive/absorptive properties are not detectable by visual inspection.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The container may not be reactive, additive or absorptive', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Methods of cleaning were presented in an SOP', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The container was preprinted and may not be suitable', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The container was not properly cleaned', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A hospital pharmacist identified an adverse drug reaction and wanted to report it to a regulatory authority. What would be the best way to report the problem?',
                'answer' => 'a. Using a designated reporting form',
                'explanation' => 'The standard method for reporting adverse drug reactions is using the designated ADE reporting form (often called the yellow form in Ethiopia). This ensures all necessary information is captured systematically and submitted to the national pharmacovigilance center. Other methods lack standardization and completeness.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Using a designated reporting form', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Writing a letter to the regulatory authority', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Telling all professionals in the hospital', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Emailing to an officer at the regulatory authority', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A store keeper frequently receives supplies in the region with a relatively short lead time. The hospital supply system uses the First Expired First Out (FEFO) system. The store keeper wants to know how to arrange products in the store with the FEFO system. What is the most appropriate way to arrange the products?',
                'answer' => 'b. Products with shorter expiry date should be moved to the front of the shelf',
                'explanation' => 'FEFO (First Expired First Out) means products with the earliest expiry dates are dispensed first. To facilitate this, products with shorter expiry dates should be placed at the front of the shelf so they are picked first. This ensures older stock is used before it expires.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Products which are near their expiry date should be at the top of the shelf', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Products with shorter expiry date should be moved to the front of the shelf', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Products with longer expiry dates should be at the front of the shelf', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Products which were received first should be at the front of the shelf', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A store manager working at a health center reported that there were 300 bottles of Paracetamol syrup on the last day of the month. This is one of the essential logistics data needed to determine the quantity of Paracetamol Syrup that needs to be ordered. What is the most likely logistics data that the store manager has reported?',
                'answer' => 'a. Stock on hand data',
                'explanation' => 'Stock on hand refers to the physical count of products currently available in the store at a given point in time. The 300 bottles represent the current inventory level, which is essential for calculating order quantities using formulas like maximum stock level minus current stock.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Stock on hand data', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Consumption data', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Dispensed to user data', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stock rotation data', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist assigned to work in a beclomethasone dipropionate oral inhalation manufacturing plant is asked to select the storage condition for the concentrate and container ready for pressure filling. What is the most appropriate storage condition the pharmacist should select?',
                'answer' => 'd. Room temperature',
                'explanation' => 'Beclomethasone dipropionate inhalation products are typically stored at room temperature (15-25°C or 20-25°C). Cold temperatures can cause precipitation or phase separation, hot temperatures can degrade the active ingredient, and cool temperature is not the standard specified storage condition for this product.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cool temperature', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Hot temperature', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cold temperature', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Room temperature', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Pharmaceutical ingredients retain their integrity and physicochemical stability when they are stored in appropriate storage conditions. A store man was tasked to assure that the conditions are maintained on a daily basis. What factor is most likely monitored to maintain appropriate storage conditions?',
                'answer' => 'c. Temperature',
                'explanation' => 'Temperature is the most critical storage condition that must be monitored daily in pharmaceutical storage areas. Most drug products have specific temperature requirements, and deviations can cause degradation, loss of potency, or physical instability. While light, rodents, and oxygen are relevant, temperature is the primary parameter requiring daily monitoring.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Light', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Rodents', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Temperature', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Oxygen', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An expert from the Ethiopian Food and Drug Authority conducted a study with an aim of identifying tasks and workforce practices and employment areas of pharmacists. The result of the study showed that majority (61 percent) of the pharmacists work in community pharmacies. What is the most common task pharmacists do in this setup?',
                'answer' => 'c. Dispensing',
                'explanation' => 'Dispensing is the most common task performed by pharmacists in community pharmacy settings. It involves interpreting prescriptions, preparing and providing medications, and counseling patients on proper use. Compounding is less common, drug administration is not typically done in community pharmacies, and drug regulation is a regulatory authority function.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Compounding', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Drug administration', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Dispensing', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Drug regulation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A hospital pharmacy department acquires pharmaceuticals through compounding or manufacturing, purchasing and donations. These activities are represented as one of the components of drug supply management cycle. What component of drug supply management cycle is the department exercising?',
                'answer' => 'b. Procurement',
                'explanation' => 'Procurement encompasses the entire process of acquiring pharmaceuticals, including purchasing, receiving, and inventory management. It includes activities such as compounding/manufacturing, purchasing from suppliers, and receiving donations—all methods of acquiring drugs described in the scenario.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Purchasing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Procurement', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Distribution', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Quantification', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist working at a busy hospital wrongly labeled the dose of a medicine and a patient over-dosed. The patient\'s family took the case to court. What is the most likely outcome for the pharmacist?',
                'answer' => 'a. Criminal liability due to negligence',
                'explanation' => 'Negligence occurs when a healthcare professional fails to exercise the standard of care that a reasonably prudent professional would exercise, resulting in patient harm. Wrongly labeling a medication dose that leads to patient overdose constitutes professional negligence, which can result in both civil and criminal liability.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Criminal liability due to negligence', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Free of any civil liability', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'No liability as it was unintentional', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Apologies to the pharmacist', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client visited a community pharmacy to collect folic acid for the next three months. What is the most likely condition of this client?',
                'answer' => 'c. Pregnancy',
                'explanation' => 'Folic acid supplementation is routinely recommended for pregnant women, particularly in the first trimester, to prevent neural tube defects in the developing fetus. A three-month supply is consistent with early pregnancy supplementation. While folic acid is also used for other conditions, pregnancy is the most common indication for this duration of therapy.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Genetic defects', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Malaria', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pregnancy', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Weight loss', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist who compounded a new drug in the form of ointments is searching for amber ointment jars. What type of drug did the pharmacist most likely compound?',
                'answer' => 'd. Photosensitive',
                'explanation' => 'Amber containers are used for photosensitive drugs because the amber color filters out ultraviolet and other light wavelengths that can degrade light-sensitive compounds. The pharmacist specifically searching for amber jars indicates the drug requires protection from light.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hydrophilic', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Hydrosensitive', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hydrophobic', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Photosensitive', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist who is working in a pharmaceutical industry manufactured Phenytoin suspension (100mg/5ml) and selected a bottle as a primary package. What should be the most appropriate physical nature of the selected bottle?',
                'answer' => 'a. Having enough headspace',
                'explanation' => 'Suspensions require adequate headspace in the container to allow for proper shaking and redispersion of the suspended particles before each dose. Without sufficient headspace, the suspension cannot be adequately mixed, leading to dose uniformity problems.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Having enough headspace', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Having equal volume with filled product', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Having equal weight with filled product', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Having no tamperproof rubber closure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist working in a pharmaceutical factory manufacturing plant prepared chlorpromazine hydrochloride for injection. After sealing the product, the pharmacist selected a sterilization method which kills microbes by dehydration of microbial cells. What is the most likely method selected by the pharmacist?',
                'answer' => 'c. Dry heat sterilization',
                'explanation' => 'Dry heat sterilization kills microorganisms through oxidation and dehydration of cellular components. It is typically performed in hot air ovens at temperatures of 160-180°C for 2 hours or 170°C for 1 hour. Ionizing radiation damages DNA, filtration physically removes microbes, and gas sterilization uses chemical agents like ethylene oxide.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ionizing radiation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Filtration', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Dry heat sterilization', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Gas sterilization', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist working in a small store at a health center was assigned to work both as a store keeper and a dispenser. The pharmacist wanted to come up with the best stock classification method to classify the stock. What is the most appropriate method to be used by the pharmacist?',
                'answer' => 'd. Therapeutic category',
                'explanation' => 'Classifying stock by therapeutic category is the most practical and clinically meaningful method for a small health center store. It allows quick identification of drugs for specific conditions, facilitates inventory management, and helps in detecting stock imbalances across therapeutic groups. Alphabetical order is useful for quick finding but lacks clinical logic.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dosage form', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Commodity code', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Alphabetical order', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Therapeutic category', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The Ethiopian Food and Drug Authority (EFDA) is authorized to regulate the quality, safety and efficacy of pharmaceutical products. To accomplish this duty, EFDA assessed finished medicines by considering the medical need of the products based on established prioritization and assessment criteria, and sometimes gives fast track registration for certain drug categories. What class of drug is most likely given fast track registration in Ethiopia?',
                'answer' => 'c. Anti-Tuberculosis drugs',
                'explanation' => 'Anti-TB drugs are considered high-priority medicines for major medical problems in Ethiopia and are explicitly categorized as high-risk products requiring priority review. The EFDA fast-tracks registration for medicines addressing major public health concerns including anti-TB, anti-malarial, and ARV drugs.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Anti-epileptic drugs', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Anti-Parkinson\'s drugs', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Anti-Tuberculosis drugs', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Anti-Hypertensive drugs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A medical equipment supplier delivered a magnetic resonance imaging (MRI) machine to a tertiary care hospital. The hospital\'s pharmacist has the responsibility to receive the machine and apply the inventory management process. What are the most appropriate details to be kept in the inventory records?',
                'answer' => 'd. Manufacturer name, model identifier, serial number',
                'explanation' => 'For medical equipment inventory, the essential identifying information includes the manufacturer name, model identifier, and serial number. These details uniquely identify the specific equipment, allow for warranty tracking, maintenance scheduling, and recall management. Personal information about operators or doctors is not part of equipment inventory records.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Order date, manufacturer and supplier company profile, list of MRI operators', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Installation date, name of the technician who installed the MRI', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Doctor\'s address, supplier company name, routes of transport, arrival date and expiry dates', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Manufacturer name, model identifier, serial number', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmaceuticals and medical devices importing company wanted to hire a professional who is responsible for promoting a complete blood count (CBC) machine that is imported and distributed by the company. What are the appropriate qualification and experience required for this position?',
                'answer' => 'c. First degree in biomedical engineering and three (3) years of experience',
                'explanation' => 'A CBC machine is medical laboratory equipment. Promoting and supporting such equipment requires technical knowledge of its operation, maintenance, and troubleshooting, which is provided by a biomedical engineering background. Three years of experience ensures practical competence. Pharmacy, biology, and chemistry degrees do not provide the engineering expertise needed for equipment promotion.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'First degree in pharmacy with zero years of experience', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'First degree in biology and three (3) years of experience', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'First degree in biomedical engineering and three (3) years of experience', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'First degree in chemistry and three (3) years of experience', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A five-year-old child was brought to a community pharmacy complaining of diarrhea since last night. The family reported that the diarrhea is watery, frequent and profuse. There is also nausea and vomiting. Otherwise there is no blood in the stool. What is the most appropriate intervention for this child?',
                'answer' => 'a. Providing oral rehydration solutions',
                'explanation' => 'The child has acute watery diarrhea without blood, which is most likely viral or mild bacterial gastroenteritis. The primary treatment is oral rehydration solutions (ORS) to replace fluid and electrolyte losses. IV fluids are reserved for severe dehydration, stool investigation is not immediately necessary, and antibiotics are not indicated for non-bloody diarrhea in most cases.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Providing oral rehydration solutions', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Initiating large volume IV fluids', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ordering laboratory stool investigation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Initiating empiric antibiotic treatment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An asthmatic patient came to the hospital pharmacy with a prescription requesting for Albuterol suspension packed within portable and easy to use inhalation aerosol devices. What type of packaging container is used in this dosage form?',
                'answer' => 'b. Metered-dose inhalers',
                'explanation' => 'Metered-dose inhalers (MDIs) are portable, easy-to-use aerosol devices that deliver a specific amount of medication per actuation. Albuterol is commonly available as an MDI for asthma management. Dry powder inhalers are breath-activated, while air-jet and ultrasonic nebulizers are stationary devices requiring a power source and are not typically portable.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dry powder inhalers', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Metered-dose inhalers', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Air-jet nebulizers', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ultrasonic nebulizers', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A sterile pharmaceutical product was labeled as it was terminally sterilized by applying a temperature of 121 degree centigrade for 15 minutes. The nature of the product was an aqueous preparation in a sealed container and stable at applied temperature. What type of sterilization method was most likely used by the manufacturer?',
                'answer' => 'c. Steam sterilization',
                'explanation' => 'Steam sterilization (autoclaving) uses moist heat at 121°C for 15 minutes at 15 psi to kill microorganisms by denaturing proteins. It is the standard method for aqueous preparations in sealed containers that are stable at high temperatures. Dry heat sterilization requires higher temperatures (160-180°C) and longer times, filtration is for heat-sensitive solutions, and radiation uses ionizing or non-ionizing radiation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Filtration sterilization', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Dry heat sterilization', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Steam sterilization', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Radiation sterilization', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 42-year-old client visited a community pharmacy and repeatedly asked for a cough medication. The pharmacist suspected that the client smokes cigarettes and wanted to counsel on cigarette smoking cessation. What is the most likely first step recommended for smoking cessation counseling?',
                'answer' => 'b. Assess the client readiness to quit smoking',
                'explanation' => 'The first step in smoking cessation counseling is to assess the client\'s readiness to quit. According to the 5A\'s model (Ask, Advise, Assess, Assist, Arrange), assessing readiness determines whether the patient is willing to make a quit attempt. Assisting and advising come after readiness is established. Asking whether the patient smokes is part of the "Ask" step, which precedes assessment.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Assist the client to quit smoking', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Assess the client readiness to quit smoking', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Ask whether the patient is smoking or not', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Advising the client to quit smoking altogether', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 42-year-old male patient known with heart failure and chronic kidney disease was admitted with worsening of shortness of breath and easy fatigability. Laboratory investigations revealed that Na+137 mmol/L (NR is 136-146), K+5.8 Meq/L (NR is 3.5−4.5), Scr 3.4 mg/dL (NR is 0.6−1.2 mg/dL), BUN 30 mg/dl (NR is 8-23) and ejection fraction of 34 percent. A physician requested information on the use of spironolactone for heart failure as this patient\'s ejection fraction is very low. What is the next most appropriate recommendation in responding to this request?',
                'answer' => 'b. Consider co-morbidities and lab findings before initiating Spironolactone',
                'explanation' => 'Spironolactone is recommended for heart failure with reduced ejection fraction, but it is contraindicated in patients with hyperkalemia (K+ 5.8 mEq/L) and renal impairment (Scr 3.4 mg/dL). The patient\'s elevated potassium and creatinine indicate that spironolactone would increase the risk of life-threatening hyperkalemia. The pharmacist must evaluate these findings before recommending the drug.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Start Spironolactone as it is recommended for heart failure with low ejection fraction', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Consider co-morbidities and lab findings before initiating Spironolactone', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Family history of Spironolactone use should be investigated for its responsiveness', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Availability of Spironolactone should be assessed before it prescribed for the patient', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A community pharmacist is manufacturing combination of Captopril (25 mg) and Hydrochlorothiazide (25 mg) using single punch tablet machine. He selected wet granulation method and water as granulating fluid. He mixed all the components, formed pellet from wet mass in separate room and ready to proceed for next step. What is the most appropriate next production area to be used in this case?',
                'answer' => 'a. Drying room',
                'explanation' => 'In wet granulation, after forming the wet mass into pellets, the next step is drying to remove the granulating fluid (water). The wet pellets are transferred to a drying room or oven to reduce moisture content before milling and compression. Milling and compression occur after drying.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Drying room', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Milling room', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Compression room', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Homogenization room', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the GMP requirements for pharmaceutical industry is that each person engaged in the manufacturing, processing, packing, or holding of a drug product shall have the education, training, and experience, or any combination thereof, to enable that person to perform the assigned functions. What types of trainings are mostly likely given a higher priority in this case?',
                'answer' => 'b. Current good manufacturing practices trainings',
                'explanation' => 'Current Good Manufacturing Practice (cGMP) training is the highest priority for personnel engaged in pharmaceutical manufacturing. cGMP training ensures that all employees understand the regulatory requirements, quality standards, and procedures necessary to consistently produce safe and effective drug products. Other trainings are important but secondary to cGMP.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Trainings on rules and regulations of the industry', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Current good manufacturing practices trainings', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Training on the policies and strategies of the industry', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Personal hygiene and sanitation trainings', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical manufacturing company established a unit which can monitor production and indicate when a process is deviating from standards. What department is the most responsible for such activities?',
                'answer' => 'b. Quality control department',
                'explanation' => 'Quality control (QC) is responsible for monitoring production processes and detecting deviations from established standards. QC conducts sampling, testing, and inspection to ensure products meet specifications. The production department performs the actual manufacturing, engineering maintains equipment, and shipping handles distribution.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Shipping and distribution department', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Quality control department', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Engineering department', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Production department', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'International Dispensary Aid (IDA) donated medication \'X\' to a hospital. The hospital store keeper has received the medication. But, the store keeper found out that the storage condition of the medication was not labeled. What is the most likely place to keep the medication?',
                'answer' => 'd. 15-25 degree centigrade',
                'explanation' => 'When storage conditions are not labeled, the default assumption should be room temperature (15-25°C), which is the standard storage condition for most pharmaceutical products. Refrigerated conditions (0-8°C) or cool conditions (8-15°C) are reserved for products specifically requiring them. Hot conditions (25-30°C) are not standard.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '0-8 degree centigrade', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '25-30 degree centigrade', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '8-15 degree centigrade', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '15-25 degree centigrade', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist in collaboration with a town\'s health department officer has rendered a health education on how to minimize the spread of COVID-19 infections among high school students and the community. What is the most likely implemented area of health policy?',
                'answer' => 'a. Promotion and Prevention',
                'explanation' => 'Health education on minimizing the spread of COVID-19 is a preventive measure (prevention) and also promotes healthy behaviors and awareness (promotion). This falls under health promotion and disease prevention, which are core public health functions. Treatment and rehabilitation are not involved in this scenario.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Promotion and Prevention', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Promotion and Treatment', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Prevention and Rehabilitation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Prevention and Treatment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical compounder, who made Betamethasone sodium phosphate 0.1 percent eye ointment under sterile environment, is searching for primary packaging material. What is the appropriate container for this product?',
                'answer' => 'c. Collapsible tube',
                'explanation' => 'Ophthalmic ointments are packaged in collapsible tubes with a narrow nozzle that allows precise application into the eye while maintaining sterility. Collapsible tubes protect the product from contamination and light, and allow controlled dispensing. Narrow-necked jars, glass tubes, and metallic cans are not suitable for ophthalmic ointments.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Narrow-necked jar', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Glass tube', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Collapsible tube', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Metallic can', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Employee, who is working in the compounding area of sterile pharmaceuticals typically wear a coverall, with head/beard covered, as well as dust masks and sterile gloves. A fresh gown should be donned upon each entry into the compounding area. Gowning and degowning are done in same rooms. What sort of problem is most likely expected in such areas?',
                'answer' => 'a. Cross contamination',
                'explanation' => 'Performing gowning and degowning in the same room creates a risk of cross contamination. When personnel remove contaminated gowns in the same area where clean gowns are donned, microorganisms and particles from used gowns can contaminate the clean gowns and the environment. Separate rooms for gowning and degowning are required in sterile compounding.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cross contamination', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Product mix-up', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increased moisture level', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Inadequate ventilation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist, who is working in the quality control unit of pharmaceutical industry, conducted tablet evaluation test. This test is used to determine the impact of tablet property on its disintegration, dissolution and friability. What type of test should be conducted?',
                'answer' => 'd. Hardness',
                'explanation' => 'Hardness (crushing strength) testing measures the mechanical strength of tablets and directly affects disintegration, dissolution, and friability. Tablets that are too hard may not disintegrate properly, while tablets that are too soft may friable and break during handling. Mass uniformity and weight variation measure weight consistency, and molecular assay measures drug content.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Mass uniformity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Weight variation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Molecular assay', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hardness', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 41-year-old HIV-infected patient was admitted to a medical ward with a diagnosis of tuberculosis. Meanwhile, the patient developed bacteremia from Vancomycin-resistant Staphylococcal aureus (VRSA). There were no active medications against VRSA in the hospital. The patient died after one week of admission. The pharmacist wants to prepare drug information based on this scenario and interested to disseminate information for the health care workers working in the hospital. What would be the prioritized topic for the pharmacist to disseminate this information?',
                'answer' => 'c. Incidence of antimicrobial resistance',
                'explanation' => 'The key issue in this scenario is the development of VRSA (Vancomycin-resistant Staphylococcus aureus), which represents antimicrobial resistance. The patient died because no active medications were available against VRSA. Disseminating information on antimicrobial resistance is the most relevant and prioritized topic to prevent similar outcomes in the future.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Incidence of HIV', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Incidence of mortality in admitted patients', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Incidence of antimicrobial resistance', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Incidence of tuberculosis infections', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 24-year-old woman came to a community pharmacy with complain of epigastric pain that radiates to jaw, neck and arm. What should be the most appropriate intervention done by the pharmacist?',
                'answer' => 'a. Refer the patient to hospital',
                'explanation' => 'Epigastric pain that radiates to the jaw, neck, and arm is a classic presentation of myocardial infarction (heart attack), especially in women who may present atypically. This is a medical emergency requiring immediate hospital referral. Treating with antacids or proton pump inhibitors would delay life-saving treatment.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Refer the patient to hospital', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Treat with antacid syrup', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Reassess for causes of pain', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Treat with proton pump inhibitor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist, working as a manager of a hospital medical store, wants to apply an appropriate storage system. The internal height of the store building is 3.5 meters and the weights of individual items handled by the hospital are small. What is the most appropriate storage system to be applied?',
                'answer' => 'b. Putting items on a shelf',
                'explanation' => 'For a store with a height of 3.5 meters and small, lightweight items, shelving is the most appropriate storage system. Shelves allow efficient use of vertical space, easy access, and proper organization. Pallet racks and forklifts are designed for heavy, palletized loads, and putting items on the floor is inappropriate for pharmaceutical storage.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Using pallet racks', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Putting items on a shelf', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Putting items on the floor', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Using forklift system', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist, who works as store manager in a primary hospital, was asked to advices on the appropriate storage condition for several vaccines received from a local supplier. What is the most likely storage condition for these products?',
                'answer' => 'b. Store them in a cold chain',
                'explanation' => 'Vaccines are biological products that require strict temperature-controlled storage (cold chain) to maintain their potency and stability. Most vaccines require storage at 2-8°C, and some require freezing. Cold chain maintenance is essential from manufacturer to administration. Locked space, fixed location, and separate room do not address temperature requirements.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Place them in a locked space', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Store them in a cold chain', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Store them in a fixed location', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Store them in a separate room', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The pharmacovigilance center in a national drug regulatory body received adverse drug report from a particular drug. The center organized a team in order to investigate the severity of the adverse drug event. The team came up with the conclusion that the reported adverse drug event is severe which means the risk of reported ADR outweighs the benefit of the drug. What is the most appropriate measure that the regulatory body should take in this case?',
                'answer' => 'a. Product recall',
                'explanation' => 'When the risk of an adverse drug reaction outweighs its benefit, the regulatory body should initiate a product recall to remove the drug from the market and prevent further patient exposure. Package insert revision is insufficient when the risk is severe, and legal proceedings or suspension cancellation are not the primary regulatory actions for protecting public health.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Product recall', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Legal proceeding', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Package insert revision', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Suspension cancelation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist is assigned as a store keeper in a hospital medical store. As part of the job, the pharmacist manages medicines such as Pethidine, codeine, diazepam and morphine and has to decide on the proper zoning of stocks. What is the most appropriate way to store the stated medicines?',
                'answer' => 'd. Store in a locked place',
                'explanation' => 'Pethidine, codeine, diazepam, and morphine are controlled substances (narcotics and psychotropics) that are subject to strict regulatory requirements. They must be stored in a securely locked cabinet or safe with restricted access to prevent diversion, theft, or misuse. A separate building, open shelves, or pallets do not provide the required security.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Keep in a separate building', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Keep on shelves in the dispensary', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Store using block-stacked pallets', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Store in a locked place', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A clinical pharmacist observed that most of hospitalized patients are receiving Cimetidine. The pharmacist reviews literatures and found that this drug is strong enzyme inhibitor and has drug interactions with most drugs than Ranitidine. The pharmacist requested the drug and therapeutic committee for addition of ranitidine and removal of Cimetidine from the hospital formulary. What is the most appropriate parameter considered for replacing this drug in formulary?',
                'answer' => 'c. Safety',
                'explanation' => 'The pharmacist\'s concern is that Cimetidine is a strong enzyme inhibitor with more drug interactions than Ranitidine. Drug interactions are a safety issue, as they can lead to adverse effects or reduced efficacy of concomitant medications. The parameter considered for replacement is safety, not efficacy (both are effective), formulation, or cost.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Efficacy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Formulation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Safety', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Cost', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A person, who came from a town 500km away to collect medicines for his severely sick child, presents a prescription to the pharmacist, but the pharmacist asked him to wait. After a while, a nurse who is working at the hospital came to fill her friend\'s prescription and the pharmacist dispenses the medicines to the nurse while the man was still waiting. What is the most likely ethical principle violated by the pharmacist?',
                'answer' => 'd. Justice',
                'explanation' => 'Justice requires fair and equitable treatment of all patients regardless of personal relationships or social status. The pharmacist prioritized the nurse\'s friend over a man who traveled 500 km for his severely sick child, violating the principle of justice. Non-maleficence is about doing no harm, autonomy is about patient self-determination, and beneficence is about doing good.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Non-maleficence', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Autonomy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Beneficence', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Justice', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A community pharmacist, who committed a practice related wrong doing, consulted a lawyer about the most likely penalty for the offense. The lawyer told the pharmacist that the case falls under administrative laws. What is the most likely penalty the pharmacist should expect?',
                'answer' => 'a. License suspension',
                'explanation' => 'Administrative law violations by healthcare professionals typically result in administrative penalties such as license suspension, revocation, or fines. Caning, imprisonment, and death sentences are criminal law penalties, not administrative penalties. Administrative law governs the actions of government agencies and professional licensing boards.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'License suspension', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Caning', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Imprisonment', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Death sentence', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An 18-year-old girl came to a community pharmacy and asked the pharmacist for a medicine that can be used for safe abortion. The girl mentioned that she has an eight week old unplanned pregnancy. What is the most appropriate action to be taken by the pharmacist?',
                'answer' => 'd. Refuse to dispense because it is against the code of ethical conduct',
                'explanation' => 'In Ethiopia, abortion is legal only under specific conditions (rape, incest, fetal abnormality, risk to mother\'s life, or mental incapacity). An 18-year-old with an unplanned pregnancy without qualifying conditions cannot legally obtain an abortion. Dispensing abortion medication outside legal grounds violates the code of ethical conduct for pharmacists. Financial status, religious beliefs, or knowing the parents are not valid professional reasons.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Refuse on the basis that the girl may not have enough money', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Refuse to dispense the medicine on the basis of religious belief', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Refuse to dispense because the pharmacist knows the girl\'s parents', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Refuse to dispense because it is against the code of ethical conduct', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist who is working in a hospital identified a continuous discrepancy between the physical inventory and the store record of Pethidine injection. Later on, the pharmacist noticed that the store man was a chronic user of IV Pethidine. What is the most appropriate measure to be taken for this condition?',
                'answer' => 'd. Report to the pharmacy head',
                'explanation' => 'Pethidine is a controlled substance, and the discrepancy between physical inventory and records indicates diversion. The store man\'s chronic IV Pethidine use confirms theft and substance abuse. The pharmacist has a professional and legal obligation to report this to the pharmacy head immediately. Keeping it confidential, giving more chances, or informing colleagues would be inappropriate and could enable continued diversion.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Keep a record and give more chance', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Keep the information confidential', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Inform to the fellow colleagues', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Report to the pharmacy head', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical researcher is a principal investigator for a study entitled "The association between frequent use of packed food and brain cancer". What is the most appropriate statement of the problem for this study?',
                'answer' => 'd. Does frequent use of packed food increase the risk of brain cancer?',
                'explanation' => 'The study title asks about the association between frequent use of packed food and brain cancer. The statement of the problem should ask whether the exposure (packed food) increases the risk of the outcome (brain cancer). Option (a) asks about prevention, (b) asks about risk of death (not incidence), and (c) asks about intervention, none of which match the study objective.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Does frequent use of packed food increase the prevention of brain cancer?', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Does frequent use of packed food increase the risk of death of brain cancer?', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Does frequent use of packed food increase the intervention of brain cancer?', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Does frequent use of packed food increase the risk of brain cancer?', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist working as a purchasing coordinator in a given health facility planned to purchase medicines. There are adequate safety stock quantity of each pharmaceutical and plenty of suppliers. The goal of the pharmacist was to get the cheapest prices for the procured medicines. What is the most appropriate procurement method to be used by the pharmacist?',
                'answer' => 'b. Open tender method',
                'explanation' => 'Open tender (competitive bidding) is the most appropriate method when there are plenty of suppliers and the goal is to obtain the lowest price. It allows all qualified suppliers to compete, ensuring transparency and cost-effectiveness. Restricted tender is for selected suppliers, direct procurement is for emergency or sole-source situations, and reverse auction is a specific type of electronic bidding.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Restricted tender method', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Open tender method', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Direct procurement method', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Reverse auction method', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist, who is the secretary of a hospital drug and therapeutics committee, was asked to suggest criteria to be considered in the development of the hospital\'s medicines list. What are the criteria that should be consider first?',
                'answer' => 'd. The prevalence of disease in the area',
                'explanation' => 'The first criterion for developing a hospital medicines list should be the prevalence of disease in the area, as this determines the most common conditions that need to be treated. The medicines list should prioritize drugs that address the major disease burdens of the population served. Affordability, treatment facilities, and health professional experience are secondary considerations.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The available treatment facilities', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The affordability of the medicine', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Experience of the health professionals', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The prevalence of disease in the area', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The store of a pharmaceutical industry is located in a city where there is a lake and forestation, but low wind movement. What is the most likely factor that could affect the stability of the product in this city?',
                'answer' => 'b. Humidity',
                'explanation' => 'A city with a lake and forestation but low wind movement would have high humidity due to evaporation from the lake and transpiration from the forest, with low wind preventing dispersion of moisture. High humidity can cause hydrolysis, microbial growth, and degradation of moisture-sensitive pharmaceuticals. Light, temperature, and oxygen are less directly related to the described environment.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Light', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Humidity', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Temperature', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Oxygen', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pulmonologist requested the drug information service pharmacist on how to reverse COPD-associated weight loss. Using systematic search, the pharmacist got one clinical trial which was conducted to see the reversal of COPD-associated weight loss using the anabolic agent, Oxandrolone. All subjects were treated using Oxandrolone and investigators found that Oxandrolone caused an average increase in body weight in patients with COPD. The pharmacist evaluated the trial and decided not to use as evidence that weight gain was solely attributed to Oxandrolone. What is the most likely reason for the pharmacist for this decision?',
                'answer' => 'a. Lack of control group',
                'explanation' => 'The study treated all subjects with Oxandrolone without a control group receiving placebo or standard care. Without a control group, it is impossible to determine whether the weight gain was due to Oxandrolone or other factors such as natural disease progression, improved nutrition, or placebo effect. A control group is essential to establish causation.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lack of control group', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Lack of blinding', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Inappropriate anabolic agent', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Inappropriate study subjects', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 21-year-old man with symptoms of coma, respiratory depression, and pinpoint pupils was brought to a hospital by his friends. His friends explained that they were using heroin in a closed hidden room. The physician approached a pharmacist for a recommendation of antidote. What is the appropriate antidote the pharmacist should recommend in this case?',
                'answer' => 'b. Naloxone',
                'explanation' => 'The patient presents with classic opioid overdose symptoms: coma, respiratory depression, and pinpoint pupils (miosis). Naloxone is a specific opioid antagonist that rapidly reverses opioid effects, including respiratory depression. Disulfiram is for alcohol dependence, flumazenil is for benzodiazepine overdose, and protamine is for heparin overdose.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Disulfiram', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Naloxone', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Flumazenil', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Protamine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist wants to find out in depth reaction of patients\' perception on traditional medicines in a face-to-face position. Which data collection tool is most appropriate for this case?',
                'answer' => 'a. Interview guide',
                'explanation' => 'An interview guide is the most appropriate tool for obtaining in-depth information about patients\' perceptions in a face-to-face setting. Interviews allow the researcher to probe, clarify, and explore responses in depth, which is essential for understanding subjective experiences and perceptions. Questionnaires are more structured and less flexible, observation guides focus on behaviors rather than perceptions, and document analysis examines existing records.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Interview guide', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Observation guide', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Document analysis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Questionnaire', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist, working in a quality control, is separating a multi component liquid mixture of unknown components into its components by vaporization. What unit operation is most likely used in this case?',
                'answer' => 'd. Distillation',
                'explanation' => 'Distillation is a separation process that uses vaporization and condensation to separate components of a liquid mixture based on differences in boiling points. It is the standard unit operation for separating multi-component liquid mixtures. Sterilization kills microorganisms, filtration separates solids from liquids, and crystallization forms solid crystals from a solution.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Sterilization', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Filtration', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Crystallization', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Distillation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A hospital\'s purchasing officer purchases 10,000 capsules of 500mg Amoxicillin and 8000 tablets of 500mg Ciprofloxacin. The officer has collected Performa invoice from three potential suppliers with a low price. However, the suppliers do not have a renewed license. What is the most likely indicator to be affected in this case?',
                'answer' => 'd. Reliable supply',
                'explanation' => 'The right quality indicator in pharmaceutical procurement ensures that medicines are safe, effective, and of acceptable quality. Suppliers without a renewed license cannot legally or reliably supply quality-assured medicines, which compromises the reliability of the supply. The right quantity, price, and time are separate procurement indicators; the license issue directly affects the reliability of the supply source and the quality of products.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Right quantity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Right price', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Reliable time', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Reliable supply', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist working in a hospital pharmacy noticed that a patient with hypertension has been prescribed both an ACE inhibitor and an angiotensin receptor blocker (ARB) simultaneously. The pharmacist reviewed the patient\'s chart and found no documented reason for this combination. What is the most appropriate action for the pharmacist to take?',
                'answer' => 'b. Contact the prescriber to clarify the duplicate therapy and recommend discontinuation of one agent',
                'explanation' => 'The combination of an ACE inhibitor and an ARB is generally contraindicated due to the increased risk of hyperkalemia, hypotension, and renal impairment without added clinical benefit. The ONTARGET trial demonstrated that combining these agents provides no additional cardiovascular benefit while increasing adverse effects. The pharmacist has a professional responsibility to intervene, contact the prescriber to clarify the rationale, and recommend discontinuing one of the agents in favor of a safer alternative (e.g., adding a diuretic or calcium channel blocker if additional blood pressure control is needed). Dispensing without intervention or substituting without prescriber approval would be inappropriate.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dispense both medications as prescribed and document the intervention', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Contact the prescriber to clarify the duplicate therapy and recommend discontinuation of one agent', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Substitute one of the medications with a diuretic without consulting the prescriber', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ignore the combination since both drugs are used for hypertension', 'is_correct' => 0],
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

        $this->command->info("Seeded {$order} questions with options for Pharmacy Exit Exam 2016.");
    }
}

