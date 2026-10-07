<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PharmacyExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $examId = 10031;
        $deptId = DB::table('departments')->where('name', 'Pharmacy')->value('id');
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
            'total_time' => 180,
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
                'question_text' => 'A drug promoter comes to an institute and advertises a product on his hand. At the end of his promotion, he provided a free gift sample to the institute as a promotion aid that does not clearly indicate by whom it was sponsored. What core promotion principle the promoter failed to follow?',
                'answer' => 'Transparency of promotion',
                'explanation' => 'The promoter failed to clearly indicate who sponsored the gift sample, which violates the principle of transparency in pharmaceutical promotion. Transparency requires that all promotional materials and gifts clearly identify the sponsor so recipients can make informed decisions about the promotional nature of the interaction.',
                'bloom_level' => 'understanding',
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
                'explanation' => 'In resource-constrained settings, performance-based incentive plans are most effective because they directly link rewards to measurable outcomes, motivating staff to improve service quality without requiring permanent salary increases. Motivational speakers provide only temporary motivation, salary adjustments are not feasible with limited resources, and political pressure is coercive rather than motivational.',
                'bloom_level' => 'applying',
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
                'explanation' => 'The most significant risk of inappropriate and repeated antibiotic use is the development of antimicrobial resistance. When antibiotics are used unnecessarily or improperly, bacteria evolve mechanisms to survive the drug, making future infections harder to treat. Nausea, vomiting, fever, and rashes are adverse effects, not the primary risk of abuse. Antibiotics do not cause dependency.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Nausea and vomiting', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Fever and rashes', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Drug resistance', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Drug dependency', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist in production industry actively works at the preparation, quality control and packaging areas. Provision of the right information to products is very important for identifying each batch of the product that the industry produces. What is the best stage of production that maintains the above issue?',
                'answer' => 'Labeling',
                'explanation' => 'Labeling is the stage where batch identification information (batch number, manufacturing date, expiry date) is applied to products. This is critical for traceability, quality control, and recall procedures. Preparation and storing do not involve batch identification, and dispensing is a distribution function, not production.',
                'bloom_level' => 'remembering',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Preparing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Storing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Dispensing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Labeling', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist, who is working in a pharmaceutical industry that manufactures highly sensitizing materials like cytotoxic substances, is expected to assure that the manufacturing takes place in dedicated and self-contained facilities. What is the importance of dedicating production area for such drugs?',
                'answer' => 'Prevent cross contamination',
                'explanation' => 'Dedicated and self-contained facilities for highly sensitizing materials like cytotoxic substances are required to prevent cross-contamination with other products. Cytotoxic drugs are hazardous and can contaminate other drug products, posing serious health risks to patients and personnel. This is a core GMP requirement.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lowers the number of personnel needed for production', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Allows economic use space', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Prevent cross contamination', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'The products may be lost by dusting', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to the Ethiopian national drug policy, ensuring the availability of essential medicines at an affordable price is a priority. This is in line with WHO recommendation on the objectives of a national drug policy. What WHO objective is in line with Ethiopia\'s national drug policy in this scenario?',
                'answer' => 'Access',
                'explanation' => 'The WHO objectives of a national drug policy include access, quality, and rational use. Availability of essential medicines at affordable prices directly relates to the **access** objective, which ensures that essential medicines are available, affordable, and geographically accessible to all who need them.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Access', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Rational use', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Product safety', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Quality', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In an orientation of newly hired pharmacists, the head of a hospital pharmacy asked one of the pharmacists to define non-maleficence. What would be the most appropriate response from pharmacists?',
                'answer' => 'Do no harm',
                'explanation' => 'Non-maleficence is a fundamental ethical principle in healthcare that means "do no harm" (primum non nocere). It obligates healthcare professionals to avoid causing harm to patients. "Treat individuals equally" refers to justice, "do no good" is the opposite of beneficence, and "do not hate" is not a recognized ethical principle.',
                'bloom_level' => 'remembering',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Treat individuals equally', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Do no good', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Do no harm', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Do not hate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A medicine dossier assessor is reviewing product dossier application for a drug. The assessor started from module one and confirmed that documents like certificate of pharmaceutical product, summary of product characteristics, good manufacturing practice certificate and certificate of suitability are attached within the application. The assessor wanted to give attention whether this product is produced consistently and controlled with the quality standard appropriate to the intended use. Which submitted document should be targeted by the assessor in the above case scenario?',
                'answer' => 'Good manufacturing practice certificate',
                'explanation' => 'The GMP certificate is the document that verifies a manufacturer consistently produces products according to quality standards appropriate to their intended use. It confirms that the manufacturing facility complies with Good Manufacturing Practice requirements. The Summary of Product Characteristics describes the product\'s properties, the Certificate of Pharmaceutical Product confirms registration status in the exporting country, and the Certificate of Suitability confirms the quality of a specific substance.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Summary of product characteristics', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Certificate of pharmaceutical product', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Certificate of suitability', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Good manufacturing practice certificate', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A local pharmaceutical distributor company is involved in the distribution of different products like antihypertensive, anti-diabetic, antibiotics and oral contraceptives. What is the most likely product in the above list to be promoted by electronic media?',
                'answer' => 'Antihypertensive',
                'explanation' => 'Antihypertensives are chronic disease medications that are legally promoted to healthcare professionals and sometimes to the public through electronic media in many countries. Antibiotics and oral contraceptives are typically restricted from direct-to-consumer advertising due to resistance concerns and sensitivity, respectively. Anti-diabetics may also be promoted but antihypertensives are more commonly advertised.',
                'bloom_level' => 'understanding',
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
                'explanation' => 'When serious quality defects are verified, the immediate priority is to protect public health by recalling the product from the market. Advising timely consumption would endanger consumers, reprocessing would not address the immediate safety concern, and inspecting the plant, while important, is a secondary step that does not protect the public from the already-distributed defective product.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Advise timely consumption of the product', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Recall of the product from the market', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Promote the reprocessing of the product', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Plan to inspect the manufacturing plant', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical industry has been preparing coated tablet from moisture sensitive dabigatran etexilate. What unique packaging system should be used for this drug?',
                'answer' => 'Co-package with desiccant',
                'explanation' => 'Dabigatran etexilate is moisture-sensitive, so it requires protection from moisture. Co-packaging with a desiccant (moisture-absorbing material) within the container is the most effective way to protect moisture-sensitive drugs. Refrigeration and cool temperature address temperature sensitivity, not moisture. A normal container would not provide adequate moisture protection.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Store in refrigerator', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Co-package with desiccant', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Pack in normal container', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Store in cool temperature', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical supply importing company wants to promote Albendazole 400mg tablet on a media. What is the most likely information that should be included in the advertisement?',
                'answer' => 'The products right source of availability should be mentioned.',
                'explanation' => 'Pharmaceutical advertisements must include accurate information about where the product can be legitimately obtained (e.g., pharmacies, licensed drug outlets). Claiming availability in supermarkets is inappropriate for medicines, stating no professional advice is needed is misleading, and claiming safety as a reason for shop availability is not a valid promotional statement.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'What is the most likely information that should be included in the advertisement?

a. The product is available in shops because it is safe drug to use.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The product is available in nearby supermarkets.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Because it is OTC no need for professional advice.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The products right source of availability should be mentioned.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist, who works in a hospital pharmacy compounding room, has prepared photosensitive drug in solution forms. The pharmacist is now searching for primary container. What is the best container for this preparation?',
                'answer' => 'Amber glass',
                'explanation' => 'Amber glass is the container of choice for photosensitive drugs because it filters out UV radiation and protects the drug from light-induced degradation. Colorless glass and flint glass transmit light, and white bottles (opaque plastic) may not provide adequate light protection for highly photosensitive compounds.',
                'bloom_level' => 'remembering',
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
                'explanation' => 'For ART patients, individual counseling is most appropriate because it allows for personalized discussion of adherence barriers, confidentiality, and tailored strategies. ART adherence involves sensitive personal information and specific clinical details that are best addressed one-on-one. Group discussion may breach confidentiality, mass media is too general, and home visits are resource-intensive and may not be necessary.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Individual counseling', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Mass media education', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Home to home visits', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Group discussion', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A healthcare provider wants to administer quinine by mixing in 500 ml normal saline solution to an unconscious patient with malaria. What is the most appropriate route of administration?',
                'answer' => 'Intravenous',
                'explanation' => 'For an unconscious patient with severe malaria, intravenous administration is the most appropriate route because it ensures immediate and complete delivery of the drug to the bloodstream. Quinine mixed in normal saline is given as an IV infusion. Intramuscular, intradermal, and subcutaneous routes are not suitable for large-volume infusions and would not provide the rapid therapeutic effect needed in severe malaria.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'What is the most appropriate route of administration?

a. Intramuscular', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Intravenous', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Intradermal', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Subcutaneous', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The selection of packaging material for any pharmaceutical product is as important as proper pharmaceutical dosage form. The manufacturer should consider different factors to guarantee safe and adequate delivery of the drug product. What is the most important factor to consider while selecting packaging materials?',
                'answer' => 'Compatibility and safety concerns',
                'explanation' => 'The most important factor in selecting packaging materials is compatibility between the packaging material and the drug product, along with safety concerns. Incompatibility can lead to drug degradation, leaching of packaging components into the drug, or adsorption of the drug onto the packaging, all of which compromise safety and efficacy. Other factors are secondary.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Test methods applied for quality control', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Literacy and economic status of the consumers', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Compatibility and safety concerns', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Pharmaco-dynamic properties of the drug', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical analyst who is working in the quality control unit of a pharmaceutical industry was testing the quality of a batch of a drug for its safety and efficacy. After acquiring a representative sample, he weighed 0.5gm of the drug and dissolved it with 30 ml of 0.1M NaOH. The excess NaOH was determined by 0.1M HCl and consumed 3ml to reach the end point. Assuming 1:1 reaction, molecular weight of the drug is 180gm/mol and acceptance criteria set by USP is [95, 102]. What is the most likely percentage of the drug in the formulation and decision on its quality?',
                'answer' => '97.2 percent; accepted',
                'explanation' => '- Total NaOH = 30 ml × 0.1 M = 3.0 mmol
- Excess NaOH = 3 ml × 0.1 M = 0.3 mmol
- NaOH reacted with drug = 3.0 − 0.3 = 2.7 mmol
- Since reaction is 1:1, drug moles = 2.7 mmol = 0.0027 mol
- Drug mass = 0.0027 mol × 180 g/mol = 0.486 g
- Percentage = (0.486 / 0.5) × 100 = 97.2%
- Acceptance criteria: 95–102% → 97.2% is within range → **Accepted**',
                'bloom_level' => 'applying (calculation)',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '91.2 percent; rejected', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '94.2 percent; rejected', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '97.2 percent; accepted', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '100.2 percent; accepted', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In an institutional annual meeting, the CEO of a hospital tells to the professionals about the importance of collaborative environment. The CEO states that collaboration between health professionals should be an area of mutual interest. What is the most important mutual interest for the hospital staff?',
                'answer' => 'Satisfactory patient care',
                'explanation' => 'The ultimate mutual interest of all health professionals is satisfactory patient care. While provision of medicines, diagnostic tests, and efficient budget use are important, they are means to the end of achieving good patient outcomes. Collaboration among health professionals is fundamentally aimed at improving patient care.',
                'bloom_level' => 'understanding',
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
                'explanation' => 'Regulatory experts handling license renewal applications must verify that the manufacturer continues to comply with GMP requirements. Checking the validity of the GMP certificate is a core regulatory activity. Contacting management for advice, filling in applications on behalf of the company, and accepting bribes are all inappropriate and unethical regulatory practices.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Contact the company management to give their advise', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Fill-in the application and grant renewal', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Accept a bribe to grant the license', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Check validity of good manufacturing practices certificate', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist conducted antibiotic drug use evaluation and found that most patients were on Ceftriaxone though they can also be treated with other antibiotics like ciprofloxacin. The pharmacist wants to encourage the use of ciprofloxacin that will be expiring in two months unless utilized. What is the most appropriate way to disseminate the information?',
                'answer' => 'Develop drug bulletin and publish it in appropriate journal',
                'explanation' => 'A drug bulletin is the most appropriate and professional method for disseminating drug use evaluation findings. It provides documented, evidence-based information that can be referenced and shared widely. While emails and morning sessions can be useful, a formal drug bulletin is the standard method for communicating DUE results and formulary recommendations. Calling prescribers individually is time-consuming and not standardized.',
                'bloom_level' => 'applying',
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
                'explanation' => 'The absence of a waste handling procedure indicates a potential environmental and public health risk. The appropriate regulatory response is to require an environmental impact assessment and a risk mitigation strategy before licensing. Halting the project entirely (option d) is extreme, while starting production without proper waste management (option b) would be irresponsible.',
                'bloom_level' => 'applying',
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
                'explanation' => 'When a physician refuses a pharmacist\'s recommendation, the most appropriate first step is to ask for the reason for refusal. This opens professional dialogue, allows the pharmacist to understand the physician\'s clinical reasoning, and provides an opportunity to share evidence or clarify concerns. Convincing the patient first undermines the physician\'s authority, agreeing on an average duration without clinical justification is inappropriate, and reporting without first attempting resolution is premature.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Convince the patient first', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Ask for the reason of refusal', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Agree on average duration', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Report to the concerned body', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical scientist designed a new form of peptide drug which should be administered through a route that bypasses the first pharmacokinetic phase. What would be the most appropriate route of administration for the drug?',
                'answer' => 'Intravenous',
                'explanation' => 'The first pharmacokinetic phase is absorption. Intravenous administration bypasses absorption entirely because the drug is delivered directly into the bloodstream, resulting in 100% bioavailability. Rectal, buccal, and subcutaneous routes all involve absorption to varying degrees. For a peptide drug, IV also avoids enzymatic degradation in the GI tract.',
                'bloom_level' => 'applying',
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
                'explanation' => 'A pharmacy inspector has the right to access all areas of the premises relevant to the inspection, including storage rooms, dispensing areas, and records. Auditing cash is outside the scope of pharmaceutical inspection, evaluating affordability is not a standard inspection function, and confiscating personal property of employees is not within the inspector\'s authority.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Auditing the cash(money) that is collected by the pharmacy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Evaluating affordability of medicines in the pharmacy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Confiscating personal properties of the employees', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Accessing different rooms in the premises', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist visually inspects soft gelatin capsule shell seal thickness and moisture level before and after drying. The results are used as a guide to alter manufacturing process parameters. What is the stage of drug product testing in this case?',
                'answer' => 'In-process',
                'explanation' => 'In-process testing occurs during manufacturing, and the results are used to adjust process parameters in real-time. Visual inspection of capsule shell seal thickness and moisture level during the drying stage is an in-process control. Near pre-release and finished product testing occur after manufacturing is complete, and post-release testing occurs after the product has been distributed.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Near pre-release', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Post release', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Finished product', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'In-process', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In the process of compounding pharmaceuticals, pharmacists are expected to wear goggles, head covers and fully covered shoes. What is the most likely reason for suggesting goggles?',
                'answer' => 'To protect from danger of spillage',
                'explanation' => 'Goggles are primarily worn to protect the eyes from chemical splashes, spills, and airborne particles during compounding. While preventing contamination by tears (option a) could be a secondary consideration, the primary purpose is personal safety from hazardous materials. Appearing professional and preventing product contamination are not the main reasons for wearing goggles.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To prevent contamination by tears', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To appear more professional', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To protect from danger of spillage', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'To prevent product contamination', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient was prescribed morphine 30mg per oral as needed for the treatment of lower back pain. The patient uses the medication several times for longer period. What is the most likely risk of the patient in the above case?',
                'answer' => 'Addiction to the medication',
                'explanation' => 'Morphine is an opioid analgesic with significant potential for dependence and addiction, especially with prolonged use. The patient\'s frequent use over a long period places them at risk of opioid addiction. Gastric irritation is more common with NSAIDs, resistance to tramadol is not a recognized phenomenon, and morphine would typically relieve rather than aggravate back pain.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Gastric irritation from the drug', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Resistance to Tramadol treatment', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Aggravation of the lower back pain', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Addiction to the medication', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'It is an obligation to treat all clients in an equal and fair way. Appropriate decision should be made based on client need and fair distribution of resources. It would be inappropriate to make such decision based on how much he or she likes each client. This is one of the ethical principles that a pharmacy professionals should abide by. What ethical principle is best described in this case?',
                'answer' => 'Justice',
                'explanation' => 'Justice in healthcare ethics refers to fair and equitable treatment of all patients, regardless of personal feelings, socioeconomic status, or other non-clinical factors. It requires fair distribution of resources based on need. Fidelity refers to loyalty and keeping promises, veracity refers to truthfulness, and non-maleficence refers to doing no harm.',
                'bloom_level' => 'understanding',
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
                'explanation' => 'When insulin is administered orally, it undergoes extensive first-pass metabolism in the liver, where it is degraded before reaching systemic circulation, resulting in no therapeutic effect. This is why insulin must be given parenterally (subcutaneously or intravenously). Inhalation and vaginal routes would not result in complete first-pass hepatic metabolism.',
                'bloom_level' => 'applying',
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
                'explanation' => 'Open tender procurement by generic name increases competition among suppliers, leading to lower prices and improved affordability. Purchasing by generic name allows multiple manufacturers to bid, reducing costs compared to branded products. While local manufacturing and health insurance can help, open tender by generic name is the most direct and immediate action to improve affordability.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Giving special focus for locally manufactured medicines', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Using open tender procurement by generic name', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Encouraging the patients to be included in a health insurance scheme', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Using open tender for suppliers with branded products', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Since GMP touches on all areas of manufacturing, engineering, quality control, materials handling, warehousing and distribution; it would be essential to provide personnel trainings. New employees may face difficulty in a relatively technical environment. What personnel training are particularly most important for new employees?',
                'answer' => 'Manufacturing personnel',
                'explanation' => 'Manufacturing personnel are directly involved in the production process and have the greatest impact on product quality. They require the most comprehensive training on GMP principles, standard operating procedures, and quality standards. While all personnel need training, manufacturing personnel are the most critical because they directly execute the processes that determine product safety and efficacy.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Engineering personnel', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Manufacturing personnel', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Warehousing personnel', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Material handling personnel', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the Integrated Pharmaceuticals Logistics System (IPLS) of Ethiopia, the maximum and minimum months of stock of pharmaceuticals for public health facilities are four and two months of stocks respectively. A hospital drug supply manager reported the average monthly consumption of Amoxicillin 500mg capsules, is 500 strips. Currently, 3000 strips of the medication are available in the store. What is the most appropriate stock status Amoxicillin 500 mg indicating?',
                'answer' => 'Over stocked',
                'explanation' => '- Average monthly consumption = 500 strips
- Current stock = 3000 strips
- Months of stock = 3000 / 500 = 6 months
- Maximum stock level = 4 months
- Since 6 months > 4 months, the stock is **over stocked**',
                'bloom_level' => 'applying (calculation)',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Under stocked', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Over stocked', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Optimally stocked', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Deadly stocked', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist working as a store keeper of a hospital pharmacy found expired products that were labeled "never flush to sewer". The pharmacist saw that the products were in liquid dosage forms. What is the most likely category of the products?',
                'answer' => 'Diluted antineoplastics',
                'explanation' => 'The label "never flush to sewer" indicates hazardous pharmaceutical waste. Antineoplastics (cancer chemotherapy drugs) are cytotoxic hazardous substances that must not be flushed into sewage systems due to their toxicity and environmental hazard. Diluted anti-pain preparations, multi-vitamins, and normal saline are not typically classified as hazardous waste requiring this warning.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Diluted anti-pain preparations', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Undiluted multi-vitamins', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Undiluted normal saline', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Diluted antineoplastics', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A community pharmacist usually gives free measurements of blood pressure, weight, and blood sugar level and waist circumferences for willing customers and keeps records. The pharmacist found that the blood pressure of one of his customers is 165/100 mmHg upon repeated measurements on several occasions. What is the next most appropriate step the pharmacist should take for this customer?',
                'answer' => 'Counsel the customer to see a physician and get appropriate treatment',
                'explanation' => 'A blood pressure of 165/100 mmHg on repeated measurements indicates Stage 2 hypertension, which requires medical diagnosis and treatment. The pharmacist\'s role is to refer the patient to a physician for proper evaluation and management. While lifestyle counseling is important, it is not sufficient for Stage 2 hypertension. Pharmacists should not diagnose or prescribe without appropriate authority.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Counsel the customer to reduce salt and do physical activities', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Counsel the customer to reduce sugar consumption and quit smoking', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Counsel the customer to see a physician and get appropriate treatment', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Assess the customer for other co-morbidities and give appropriate drugs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A professional, who works in a pharmaceutical company, is found engaged in activities contrary with the objective of the certificates of competency of the pharmacist. What is the most appropriate measure to be taken in this case?',
                'answer' => 'Revoke certificate of competency',
                'explanation' => 'Engaging in activities contrary to the objective of the certificate of competency is a serious professional violation. The most appropriate regulatory action is to revoke the certificate of competency, which removes the professional\'s legal authority to practice. Warning letters and oral warnings are insufficient for serious violations. Canceling practice registration may be a separate or additional action.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Revoke certificate of competency', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Cancel professional practice registration', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Write a warning letter to the company', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Give oral warning to the medical representative', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical scientist prepared a new drug substance in aqueous solution form. The product is directly administered to the blood stream and results in rapid and predictable clinical effect. What are the most likely routes of administration used?',
                'answer' => 'Intravenous and intra-arterial injections',
                'explanation' => 'Intravenous and intra-arterial injections deliver drugs directly into the bloodstream, resulting in immediate and predictable clinical effects with 100% bioavailability. Intramuscular and subcutaneous injections involve absorption from tissue depots, intradermal injections are for local effects, and intra-articular and intraspinal injections are for specific local applications.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Intra-articular and intracardiac injections', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Intramuscular and subcutaneous injections', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Intraspinal and intradermal injections', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Intravenous and intra-arterial injections', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist prepared eye drops for treatment of eye infection. What should be the pH of this preparation?',
                'answer' => '7.4',
                'explanation' => 'Ophthalmic preparations should be buffered to a pH close to that of tears (approximately 7.4) to minimize irritation and discomfort. While the eye can tolerate a range of pH (typically 6.5–8.5), the ideal pH is 7.4. Extreme pH values (3.2, 10.2, 12.0) would cause significant eye irritation and damage.',
                'bloom_level' => 'remembering',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '3.2', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '7.4', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '10.2', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '12.0', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to WHO Essential medicines are indispensable and necessary for health needs of the population. Ethiopia has prepared a list of essential medicines to be used as a guide for professionals working in the health sector. The Ministry of Health reported that communicable disease is still a major concern. Which group of medicines should be included in the national Essential Medicine List?',
                'answer' => 'Anti-Infective',
                'explanation' => 'Since communicable diseases are still a major concern in Ethiopia, anti-infective medicines (antibiotics, antivirals, antiparasitics, antifungals) should be prioritized in the national Essential Medicine List. Anti-lipidemics, anti-asthma, and anti-hypertensives are for non-communicable diseases, which, while important, are not the priority given the stated concern about communicable diseases.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Anti-Infective', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Anti-Lipedemia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Anti-Asthma', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Anti-Hypertensive', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist who is working in the community pharmacy dispensed Albuterol suspension packed in the pressured device. What is the most likely packaging device?',
                'answer' => 'Nebulizer',
                'explanation' => 'Albuterol is a bronchodilator used for asthma and COPD. It is commonly delivered via a nebulizer (which uses compressed air to convert liquid medication into a mist) or a metered-dose inhaler. The "pressured device" described is a nebulizer. Intrauterine devices are for contraception, ophthalmic preparations are eye drops, and transdermal patches deliver drugs through the skin.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Intrauterine', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Nebulizer', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Ophthalmic', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Transdermal', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A woman frequently comes to a community pharmacy asking for post pill. On further assessment, the pharmacist understands that she has multiple sexual partners and is worried about sexually transmitted disease. What should be the most appropriate advice to address the woman\'s concerns?',
                'answer' => 'To use condom during sexual activity',
                'explanation' => 'The woman\'s primary concern is sexually transmitted disease (STD) prevention, not just pregnancy prevention. Condoms are the only contraceptive method that also provides protection against STDs, including HIV. Changing to combined oral contraceptives, stopping post pill, or using implants would address pregnancy prevention but not STD protection.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To change post pill with combined oral contraceptive', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To stop using post pill from now on', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To use condom during sexual activity', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'To change post pill with implant for long term', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A medical representative (MR) of a certain pharmaceutical company has prepared printed materials such as brochures, newsletters, posters, stickers, algorithm, anatomical charts, calendar and dosage cards; and distributed to health professionals to induce the prescribing, supply or administration of drugs. What task is most likely performed by the MR?',
                'answer' => 'Promotion and advertisement of drugs',
                'explanation' => 'The MR is engaged in pharmaceutical promotion and advertising by distributing printed materials designed to induce prescribing, supply, or administration of drugs. This is the core function of a medical representative. While some materials may have educational value, the intent is promotional. Off-label promotion is illegal, health professionals training is not the MR\'s primary role, and regulation of advertising is a regulatory authority function.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Persuasion for off-label promotion', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Health professionals training', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Regulation of advertisement of drugs', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Promotion and advertisement of drugs', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmacist working in a hospital medical store received products that were labeled; keep at room temperature. The pharmacist wanted to identify the appropriate temperature condition based on the label. What is the most appropriate temperature condition for these products?',
                'answer' => '15-25 degree centigrade',
                'explanation' => 'Room temperature for pharmaceutical products is generally defined as 15–25°C (59–77°F). This is the standard storage condition for most medications. Refrigeration (2–8°C) is for products requiring cold storage, cool storage is 8–15°C, and warm storage is above 30°C.',
                'bloom_level' => 'remembering',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '8-15 degree centigrade', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '25-30 degree centigrade', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '15-25 degree centigrade', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '4-8 degree centigrade', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A general practitioner requested drug information service pharmacist at 9:00 AM as \'Which crystalloid is important to use for a patient with burn case?\' The pharmacist formulated his responses very well and forwarded it at 11:00 AM through email as requested. After three days, the pharmacist called and asked the physician whether his information was relevant. The physician told him that his recommendation did not bring a response rather his patient is in metabolic acidosis. At this time, the pharmacist told him to change it to RL after thorough systematic search. What is the most likely reason for the pharmacist to call the physician?',
                'answer' => 'He is performing follow-up on the outcome of the information provided',
                'explanation' => 'The pharmacist called the physician three days after providing the information to follow up on the patient\'s outcome and assess whether the recommendation was effective. This is a standard part of the drug information service process—evaluating the impact of the information provided. The pharmacist discovered the patient was in metabolic acidosis and adjusted the recommendation accordingly.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'He has to be sure whether the information provided is delivered to the requestor', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'He is interested to obtain background information', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'He is interested to present the conflicting data to the requestor', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'He is performing follow-up on the outcome of the information provided', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pharmaceutical manufacturing company submitted an application for relicensing of its manufacturing plant. The regulatory authority organized a team of experts and sent them to evaluate the manufacturing process of the company. The experts presented a report indicating serious flaws in health status monitoring activities for staff working in parental dosage form production line. What is the most appropriate next step in managing the situation?',
                'answer' => 'The authority will order the company to adhere to the cGMP principles.',
                'explanation' => 'Serious flaws in health status monitoring for staff working in parenteral dosage form production represent a violation of current Good Manufacturing Practice (cGMP) requirements. The regulatory authority should order the company to comply with cGMP principles, particularly those related to personnel health monitoring. Appreciating the company would be inappropriate, process validation addresses different issues, and security strengthening is unrelated.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The authority will order the company to adhere to the cGMP principles.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The authority will appreciate the company\'s commitment for quality.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The authority will order the company to do process validation.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The authority will advise the company to strengthen its security.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist managing the drug supply in a referral hospital plans to forecast the amount of medicines needed for the coming year based on past consumption records. What is the most appropriate source of information to be used in the above case?',
                'answer' => 'Stock record',
                'explanation' => 'Stock records provide historical data on the quantity of medicines received, issued, and consumed over time. This information is essential for consumption-based forecasting. While kardex, bin cards, and ledgers also contain stock information, the stock record is the most comprehensive and appropriate source for forecasting annual needs based on past consumption.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Stock record', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Kardex', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Bin card', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ledger', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 58-year-old female patient came to a hospital pharmacy with a prescription. Upon checking the prescription, the pharmacist noticed that the quantity for one of the medicines is incorrectly high. Talking to the patient, the pharmacist suspected that the patient might be manipulating the quantity prescribed from her non-verbal cues. What is the most likely reason for the pharmacist\'s suspicion?',
                'answer' => 'Patient\'s lack of eye-contact',
                'explanation' => 'Lack of eye contact is a non-verbal cue often associated with deception or discomfort. When a patient avoids eye contact while discussing a suspicious prescription, it may indicate they are being untruthful. Open posture suggests openness, projected voice suggests confidence, and polygraph testing is not done in pharmacy settings.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Patient tested on polygraph', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Patient\'s open posture', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Patient\'s lack of eye-contact', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Patient\'s projected voice', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist, who is working in a health center, was asked by his manager to use an appropriate stock recording system for products in the medical store. The pharmacist is expected to choose the system that enables easy visual inspection of the products. What is the most appropriate stock recording system that fulfills the requirement?',
                'answer' => 'Bin cards',
                'explanation' => 'Bin cards are attached directly to the bin or shelf where the product is stored, allowing for easy visual inspection of stock levels and product information at the point of storage. Stock cards are often kept in a separate file, ledgers are for financial accounting, and kardex systems are for patient medication records.',
                'bloom_level' => 'remembering',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Stock cards', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Ledger', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Kardex', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Bin cards', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'An infant was referred from private clinic to a health center with the diagnosis of severe anemia. On physical examination, the nurse found that infant\'s MUAC was less than 11.5cm, WFL less than -3Z score, bilateral pitting edema and RBS less than 40mg/dl. What is the most appropriate management for this infant?',
                'answer' => 'Give 1st dose of antibiotic and refer',
                'explanation' => 'This infant has severe acute malnutrition with complications (bilateral pitting edema, MUAC < 11.5 cm, WFL < -3Z score) and hypoglycemia (RBS < 40 mg/dl). According to IMNCI guidelines, the infant requires inpatient management. The first step is to give the first dose of antibiotic and refer to a higher-level facility for comprehensive management. OTP is for uncomplicated severe acute malnutrition.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'On physical examination, the nurse found that infant\'s MUAC was less than 11.5cm, WFL less than -3Z score, bilateral pitting edema and RBS less than 40mg/dl. What is the most appropriate management for this infant?

a. Give oral amoxicillin for seven days', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Give 1st dose of antibiotic and refer', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Give folic acid supplement for anemia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Admit the infant on OTP program', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An 18-month-old child with the complaints of ear pain and draining of pus from the ear for the last eight days was brought to under-five OPD. What is the appropriate management for this child according to IMNCI?',
                'answer' => 'Treat with amoxicillin for 5 days',
                'explanation' => 'According to IMNCI, a child with ear discharge (otorrhea) for more than 5 days but without mastoiditis or other complications should be treated with oral amoxicillin for 5 days and dry wicking of the ear. Referral is not indicated unless there are complications. Quinolone ear drops are not first-line in IMNCI guidelines.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Give first dose of ampicillin and refer', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Treat with amoxicillin for 5 days', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Give first dose chloramphenicol and refer', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Treat with quinolone ear drop for 2 weeks', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 30-year-old pregnant woman has come to an ANC clinic with complaints of headache, abdominal pain, vomiting and difficulty of breathing during sleeping for two weeks duration. Her blood pressure is 100/70mmHg, Pulse rate is 80/min and fetal heartbeat is 140/min. On physical examination, she has markedly enlarged abdomen and gestational age of 34 weeks. The nurse has suspected that the woman is at greater risk for amniotic fluid disorder. Which is the most pertinent characteristic that indicates the disorder?',
                'answer' => 'Enlarged abdomen',
                'explanation' => 'Polyhydramnios (excess amniotic fluid) is characterized by a markedly enlarged abdomen for the gestational age. The enlarged abdomen is the most pertinent characteristic because it directly reflects the increased volume of amniotic fluid. Difficulty of breathing can occur due to pressure on the diaphragm, but it is secondary. Vomiting and abdominal pain are non-specific.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Vomiting', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Difficulty of breathing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Abdominal pain', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Enlarged abdomen', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A researcher wants to conduct trends of malaria case for the last five years in low land district. The researcher collected confirmed malaria cases from health facilities around the district. The results were 145 cases in 2014; 276 cases in 2015; 356 case in 2016; 217 cases in 2017 and 467 cases in 2018. Finally, the researcher wanted to present these findings with graph. What is the most appropriate method of data presentation to be used by a researcher?',
                'answer' => 'Line graph',
                'explanation' => 'A line graph is the most appropriate for presenting trends over time (time series data). The data shows malaria cases over five consecutive years, and a line graph effectively displays the trend, fluctuations, and patterns over time. Histograms are for frequency distributions, scatter plots show relationships between two variables, and frequency polygons are for frequency distributions.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Histogram', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Scatter plot', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Line graph', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Frequency polygon', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 16-year-old boy with brief psychotic disorder came to a clinic with contractions of muscles that result in abnormal movement, tongue protrusion and difficulty of breathing. Symptoms developed after taking two doses of prescribed haloperidol 5 mg orally. What is the best initial treatment for this boy?',
                'answer' => 'Give 10 mg diazepam intravenously',
                'explanation' => 'The patient is experiencing acute dystonia, an extrapyramidal side effect of haloperidol. The treatment of choice for acute dystonia is an anticholinergic agent (e.g., benztropine, trihexyphenidyl) or diphenhydramine. However, among the given options, diazepam IV can be used for muscle relaxation in acute dystonia. Actually, the best treatment would be benztropine or diphenhydramine, but since those aren\'t options, diazepam provides symptomatic relief. Discontinuing the drug is necessary but not the immediate treatment for the acute episode.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reduce dose of antipsychotic', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Give 10 mg diazepam intravenously', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Discontinue the drug and refer', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Switch to another antipsychotic', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A group of patients with substance use disorder were admitted to substance rehabilitation center. Most of them deny their problem. The nurse is preparing a teaching plan for them to help their recovery. What is the most appropriate information to be included in the nursing plan?',
                'answer' => 'Focus on change in the patient\'s motivation probably has the best impact',
                'explanation' => 'In substance use disorder treatment, addressing the patient\'s motivation for change is crucial, especially when patients deny their problem. Motivational interviewing and enhancing motivation have the best impact on recovery. Communicating that substance use is not related to weakness may be true but is not the primary focus. Suggesting substance use for stress relief is harmful, and claiming recovery without formal treatment is misleading.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Focus on change in the patient\'s motivation probably has the best impact', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Communicate that substance use is a problem not related to individual weakness', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Communicate one can use substance for their stress relieving effect', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Persons with substance-related problems can recover without formal treatment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse was giving care for pregnant women at ANC clinic. The MUAC measurement result for a 26 week normotensive mother is 21 cm, for a 30 weeks HIV positive mother 21 cm, for a 38 week RH negative mother 21cm and for 16 week primigravida mother 21cm. Which mother mostly requires nutritional counseling?',
                'answer' => 'HIV positive mother',
                'explanation' => 'All mothers have a MUAC of 21 cm, which is below the normal cutoff of 23 cm, indicating malnutrition. However, the HIV-positive mother requires the most urgent nutritional counseling because HIV infection increases metabolic demands and nutritional requirements, and malnutrition further compromises immune function. The combination of HIV and malnutrition poses the greatest risk to both mother and fetus.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'HIV positive mother', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'RH negative mother', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Normotensive mother', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Primigravida mother', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse in the PMTCT unit has prepared a nursing care plan to provide a holistic care to HIV exposed infants. A mother planned to stop breast-feeding today following the advice from the nurse. On the follow up visit schedule, the nurse planned to do a rapid antibody test. When is the best time to do the antibody test in this case scenario?',
                'answer' => 'At 6 weeks',
                'explanation' => 'For HIV-exposed infants, the recommended timing for the first rapid antibody test is at 6 weeks of age. This is because maternal antibodies may still be present before 6 weeks, and the test at 6 weeks provides a more accurate result. If the mother stops breastfeeding, the test should be done at least 6 weeks after cessation of breastfeeding. However, the initial test is typically scheduled at 6 weeks.',
                'bloom_level' => 'remembering',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'At 12 weeks', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'At birth', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'At 6 weeks', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'At 10 weeks', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 25-year-old woman came to a hospital with a complaint of distressing dream of an attempted rape for the last six months. She had difficulty in falling and staying asleep, unable to have love feeling, irritable and outburst to tear. The nurse is considering a diagnosis of post-traumatic stress disorder. What criterion is necessarily lacking to support the diagnosis?',
                'answer' => 'Direct exposure to traumatic event or witnessing as it occurred to others',
                'explanation' => 'For a diagnosis of PTSD, the first criterion (Criterion A) is exposure to actual or threatened death, serious injury, or sexual violence. The patient\'s distressing dream of attempted rape may be a symptom (re-experiencing), but the question asks what criterion is lacking. The patient\'s history does not explicitly state direct exposure to the traumatic event—the dream alone does not confirm actual exposure. Criterion A must be met for PTSD diagnosis.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Efforts to avoid activities, places, or people that remind the trauma', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Direct exposure to traumatic event or witnessing as it occurred to others', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Recurrent experiences of feeling detached from self', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Recurrent experiences of unreality of surroundings', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pregnant woman who came to a health center was diagnosed with malaria. Inquiring from the patient just if oral medication would be suitable for her, the nurse who made the diagnosis gave the patient a prescription. What is the most likely patient right that the nurse breached?',
                'answer' => 'The right to get information',
                'explanation' => 'The nurse prescribed medication without providing the patient with adequate information about her condition, treatment options, risks, and benefits. The patient asked if oral medication would be suitable, indicating she lacked information. The right to information requires that patients be fully informed about their diagnosis, treatment options, and potential outcomes before making decisions. The nurse breached this right by prescribing without proper disclosure.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Inquiring from the patient just if oral medication would be suitable for her, the nurse who made the diagnosis gave the patient a prescription. What is the most likely patient right that the nurse breached?

a. The right to get respect from the nurse', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The right to choose treatment', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The right to control one\'s own life', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The right to get information', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 54-year-old man was believed to be in good health when admitted for an elective surgery. Few hours after surgery, the nurse noted a sharp increase in his pulse rate and brief intense grand mal convulsion. His wife reported that he has 10 year history of excessive alcohol drinking. What is the priority nursing action for this patient?',
                'answer' => 'Consult the physician immediately',
                'explanation' => 'The patient is experiencing alcohol withdrawal syndrome (manifested by tachycardia and grand mal convulsion) following surgery. This is a medical emergency. The priority nursing action is to consult the physician immediately for appropriate management (e.g., benzodiazepines, thiamine). Recording findings and handover are important but secondary to immediate physician consultation.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Handover the patient properly to a nurse in next turn', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Follow the patient closely', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Record findings in recording book', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Consult the physician immediately', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 26-year-old woman came to a clinic and complained about persistent feeling of sadness, hopelessness, sleep disturbance and loss of interest. The mental status examination revealed that she had difficulty to sustain attention. What are the core symptoms in the diagnosis of the above patient?',
                'answer' => 'Depressed mood and/or loss of interest',
                'explanation' => 'The core symptoms of major depressive disorder are depressed mood and/or loss of interest or pleasure (anhedonia). At least one of these two symptoms must be present for the diagnosis. Hopelessness, sleep disturbance, and distractibility are additional symptoms but not the core criteria.',
                'bloom_level' => 'remembering',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hopelessness and/or distractibility', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Loss of interest and/or hopelessness', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Distractibility and/or sleep disturbance', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Depressed mood and/or loss of interest', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 20-year-old woman was brought to a clinic by her husband who reported that she has been showing persistently extreme happiness, grandiosity, distractibility and talkativeness for the last five weeks. She has also hearing of voices in the absence of external stimuli for the last one week. What is the most likely diagnosis of this woman?',
                'answer' => 'Bipolar I disorder manic episode with psychotic feature',
                'explanation' => 'The patient has manic symptoms (extreme happiness, grandiosity, distractibility, talkativeness) lasting more than one week, along with auditory hallucinations (hearing voices in the absence of external stimuli). The presence of psychotic features (hallucinations) during a manic episode qualifies the diagnosis as "manic episode with psychotic features." Brief psychotic disorder would not include the full manic syndrome.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bipolar I disorder manic episode', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Bipolar I disorder manic episode with psychotic feature', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Brief psychotic disorder', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Bipolar I disorder depressive episode', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The morning shift nurse had left a ward earlier by giving and recording the 8 O\'clock medication. The afternoon nurse checked the patient\'s card and found the medication was administered earlier than the schedule. The nurse became angry and wants to share the issue to the head nurse. What is the most appropriate reason to accuse the morning shift nurse?',
                'answer' => 'Negligence',
                'explanation' => 'Negligence is the failure to provide the standard of care that a reasonably competent nurse would provide in similar circumstances. Administering medication at the wrong time is a form of negligence. Commission of care refers to doing something wrong, omission of care refers to failing to do something, and breach of duty is a legal term that is part of negligence but not the most specific description here.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Commission of care', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Negligence', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Omission of care', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Breach of duty', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Gender office of the city administration organizes a workshop on improving gender equality. Based on the invitation, the CEO of the general hospital made a speech at the event representing the hospital. What is the most likely managerial role played by the CEO?',
                'answer' => 'Figurehead',
                'explanation' => 'In the figurehead role, a manager represents the organization in ceremonial and symbolic capacities, such as making speeches at events. The CEO attending a workshop and making a speech on behalf of the hospital is performing a figurehead role. Monitor involves seeking information, influencer involves motivating employees, and liaison involves networking with external contacts.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Figurehead', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Monitor', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Influencer', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Liaison', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pregnant woman at GA of 14-week was admitted to a hospital for severe and persistent nausea and vomiting. Physical examination shows that she had dry lip and mucous membrane, is acutely sick looking and warm to touch. Laboratory results show ketone +4 and urine output of 300ml in 24hours. What is the most appropriate plan of action for this mother?',
                'answer' => 'Administering fluid for the mother',
                'explanation' => 'The patient has hyperemesis gravidarum with severe dehydration (dry lips and mucous membranes, ketone +4, urine output 300ml/24h). The immediate priority is fluid resuscitation with IV fluids (e.g., Ringer\'s lactate or normal saline) to correct dehydration and electrolyte imbalance. TPN is not first-line, oral food is not tolerated, and anti-emetics are adjunctive after fluid resuscitation.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Providing total parenteral nutrition', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Administering fluid for the mother', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Advise the mother to take oral food', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Administer anti-emetics immediately', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse is preparing a care plan for a 45-year-old newly admitted patient who was relatively healthy one day ago. On assessment, the patient looks confused, disoriented, and irritable and could not recognize where he is. He frequently pulls out the infusion set. What is the priority nursing intervention for this patient?',
                'answer' => 'Assist his orientation',
                'explanation' => 'The patient is experiencing acute confusion (delirium). The priority nursing intervention is to assist orientation by providing frequent reorientation to person, place, and time, using calendars, clocks, and familiar objects. Restraints should be avoided as they can worsen confusion and agitation. Assisting memory and controlling behavior are secondary.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Assist his memory', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Assist his orientation', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Restrain the patient', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Control his behavior', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse working in ART clinic, heard about HIV positive patient who is in love with his neighbor during counseling on his status. The nurse counseled him to stop the relationship. The patient offended and shouted; "I want to infect her and many more so shut-up your mouth". What is the appropriate action to be taken by the nurse?',
                'answer' => 'Further communication and counseling with the patient',
                'explanation' => 'The patient\'s statement is a cry for help and indicates he needs further counseling and support. The nurse should continue therapeutic communication, explore his feelings, and provide education about HIV transmission and the importance of prevention. Breaching confidentiality by telling others (a, b) is unethical. Accusing him (c) would damage the therapeutic relationship.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tell his HIV status to the emergency nurse', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Tell his status to management team', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Accuse him for endangering the health of the public', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Further communication and counseling with the patient', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 12-year-old child was brought to pediatrics OPD of a health center with a complaint of sustained fever and fatigue. On physical examination, the nurse noted rose spots in his skin and relative bradycardia. What is the most likely cause of the child\'s illness?',
                'answer' => 'Typhoid fever',
                'explanation' => 'The classic triad of typhoid fever is sustained fever, rose spots (blanching erythematous macules on the trunk), and relative bradycardia. Bacillary dysentery presents with bloody diarrhea, amoebiasis with bloody diarrhea and liver abscess, and giardiasis with foul-smelling diarrhea and malabsorption.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'What is the most likely cause of the child\'s illness?

a. Bacillary Dysentery', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Typhoid fever', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Amoebiasis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Giardiasis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A newly graduated female nurse planned to start professional services and applied to a private hospital. The human resource of the hospital asked her to bring the evidence that indicates legal permit that the government agency grants her to practice as a BSC nurse. What is the most likely requirement the nurse must fulfill?',
                'answer' => 'License evidence',
                'explanation' => 'A license is the legal document granted by a government regulatory body that permits an individual to practice a profession. The nurse must provide her license to practice as a BSC nurse. Certification is a voluntary credential, accreditation applies to institutions, and registration is the process of enrolling with a regulatory body.',
                'bloom_level' => 'remembering',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Certification evidence', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Accreditation evidence', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'License evidence', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Registration evidence', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 68-year-old woman was brought to a hospital due to progressive deterioration of memory and language ability in the last two years. Her son reports that she couldn\'t stay at home, wandering on the street and often miss to return to home. During examination, she is alert, has memory problem and talks alone appearing as if discussing with someone. What is the most likely outcome of treating this patient?',
                'answer' => 'Behavioral control with delaying of cognitive deterioration',
                'explanation' => 'The patient has Alzheimer\'s disease (progressive dementia). Treatment with cholinesterase inhibitors (e.g., donepezil, rivastigmine) and NMDA receptor antagonists (memantine) can temporarily slow cognitive decline and help control behavioral symptoms, but cannot reverse the degeneration. Full return to pre-morbid functioning is not possible. The goal is symptomatic management and delaying deterioration.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Peaceful death within a short period of time', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Eventual full return to pre morbid level of functioning', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Behavioral control with delaying of cognitive deterioration', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Eventual partial return of pre morbid level of functioning', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse researcher studied a hypothesis which read as "Frequent consumption of fruits and vegetables is protective for the occurrence of stomach cancer". He recruited 198 subjects recently diagnosed with stomach cancer and 396 subjects free of stomach cancer. All subjects were asked about their fruit and vegetable consumption during the past one year. What is the most likely study design that the researcher used?',
                'answer' => 'Case-control',
                'explanation' => 'In a case-control study, subjects are selected based on the outcome (cases with the disease and controls without the disease), and past exposure is compared. Here, 198 stomach cancer cases and 396 controls were recruited and asked about past fruit/vegetable consumption. This is a classic case-control design. Cohort studies follow subjects forward in time, cross-sectional studies assess exposure and outcome simultaneously, and ecological studies use population-level data.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cross-sectional', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Ecological', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cohort', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Case-control', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 31-year-old daily laborer chews khat everyday despite repeated conflict with his wife due to economic problem of his substance use habit. In the last two years, his working hours were only in the morning and he spends the whole afternoon using khat to feel free from stressing symptoms. What is the most likely diagnosis of this person?',
                'answer' => 'Stimulant use disorder',
                'explanation' => 'The patient demonstrates a maladaptive pattern of khat (a stimulant) use, including continued use despite social/interpersonal problems (conflict with wife), and using to relieve stress. This meets criteria for stimulant use disorder. Stimulant intoxication refers to acute effects, withdrawal refers to cessation symptoms, and unspecified disorder is a residual category.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Stimulant use disorder', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Stimulant intoxication', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Unspecified stimulant related disorder', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stimulant withdrawal', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A measles outbreak occurred in the woreda following mass population displacement because of conflict. Then, the head of woreda health office reported the outbreak situation for the Medias and other people outside the organization. What is the most likely managerial role the head played at the time?',
                'answer' => 'Spokesperson',
                'explanation' => 'The spokesperson role involves transmitting information to people outside the organization. By reporting the outbreak situation to the media and external stakeholders, the head of the woreda health office is acting as a spokesperson. Disseminator involves sharing information internally, liaison involves networking, and monitor involves collecting information.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Spokesperson', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Disseminator', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Liaison', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Monitor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A breast feeding mother came to postnatal clinic with the complaints of left side breast swelling and unable to feed her baby. On physical examination, the nurse identified that she has irregular mass and breast tenderness on her both breasts. What is the most likely nursing diagnosis for this client?',
                'answer' => 'Risk for infection',
                'explanation' => 'The patient has mastitis (breast inflammation/infection), characterized by breast swelling, irregular mass, tenderness, and difficulty feeding. The most likely nursing diagnosis is risk for infection (or actual infection). Mastitis is often caused by bacterial infection (Staphylococcus aureus) and can progress to abscess if untreated.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Risk for imbalanced body temperature', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Risk for injury', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Risk for infection', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Risk for impaired skin integrity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nine-year-old child was brought to a pediatric OPD with complaints of nausea and tenderness. The nurse has suspected that the child may have appendicitis. What additional sign is needed to reach in this diagnosis?',
                'answer' => 'Positive roving sign',
                'explanation' => 'Rovsing\'s sign is a classic sign of appendicitis, where palpation of the left lower quadrant causes pain in the right lower quadrant. Barlow\'s sign is for developmental dysplasia of the hip, Kernig\'s and Brudzinski\'s signs are for meningitis.',
                'bloom_level' => 'remembering',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Positive roving sign', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Positive barlow sign', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Positive kernig sign', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Positive brudszinski sign', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A postpartum woman from a rural area was admitted to gynecologic ward with a diagnosis of vesico-vaginal fistula. A nursing diagnosis was made as "Disturbed body image related to foul smelling odor as manifested by woman\'s verbalization". What is the priority nursing intervention for the woman?',
                'answer' => 'Teach the woman about positive self-talk',
                'explanation' => 'The nursing diagnosis is "Disturbed body image." The priority intervention is to address the psychological impact by teaching positive self-talk and providing emotional support to improve self-esteem and body image. While economic empowerment, balanced diet, and self-care information are important, they do not directly address the disturbed body image.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A nursing diagnosis was made as "Disturbed body image related to foul smelling odor as manifested by woman\'s verbalization". What is the priority nursing intervention for the woman?

a. Empower the woman with economical status', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Encourage the woman to take balance diet', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Teach the woman about positive self-talk', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Provide information on self-care activities', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A mother brought her three-year-old child to an emergency clinic. The child was comatous and apenic on arrival. Also, no sign of palpable chest for ten seconds as well as dilated pupils, and absence of respiratory movements which are the typical findings. What is the most likely initial nursing intervention for the above case?',
                'answer' => 'Mechanical ventilation and chest compression',
                'explanation' => 'The child is in cardiopulmonary arrest (comatose, apneic, no palpable chest, dilated pupils, no respiratory movements). The initial nursing intervention is to initiate CPR: chest compressions and mechanical ventilation (bag-valve-mask or intubation). Gastric lavage and NG tube feeding are not appropriate in cardiac arrest.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Chest compression and gastric lavage', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Middle chest trust and gastric lavage', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'NG tube feeding and chest compression', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Mechanical ventilation and chest compression', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A researcher has planned to assess prevalence of anemia and associated factor among ANC attendant mothers in health center \'X\'. The researcher wants to review the cards of the mothers which were kept in electronic data base. What is the most likely sampling technique to be used by the researcher?',
                'answer' => 'Simple random sampling',
                'explanation' => 'When a sampling frame is available (electronic database of cards), simple random sampling is the most appropriate technique. Each mother\'s card has an equal chance of being selected. Cluster sampling involves groups, multistage involves multiple stages, and stratified sampling involves dividing into strata.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Simple random sampling', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Cluster sampling', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Multistage sampling', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stratified sampling', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 34th week pregnant woman was admitted to a maternity ward with hyper emesis gravidarum. At the time of admission, her blood pressure was 90/50 mmHg, Pulse rate was 100/min and she was vomiting frequently. She had dry mouth and poor concentration. Her lab investigation results show that 3+ ketone in urine, 2+ proteins and her HCT is 35 percent. What is the most appropriate management for this woman?',
                'answer' => 'Start RL with 40 percent dextrose',
                'explanation' => 'The patient has hyperemesis gravidarum with severe dehydration (dry mouth, ketone 3+, tachycardia, hypotension). The immediate management is IV fluid resuscitation with Ringer\'s lactate and dextrose to correct dehydration, electrolyte imbalance, and ketosis. NG tube feeding and NPO are not first-line, and termination of pregnancy is not indicated at 34 weeks for hyperemesis.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Start NG tube feeding', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Terminate the pregnancy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Put the woman on NPO', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Start RL with 40 percent dextrose', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 42-year-old male patient was going to have amputation due to gangrene. If he is amputated, he will lose his properties which will be transferred to his brother according to cultural practices in the area. If the procedure is not done, the patient will die. The nurse in charge convinced the patient about the procedure. What principle is most likely applied in the case?',
                'answer' => 'If the procedure is not done, the patient will die. The nurse in charge convinced the patient about the procedure. What principle is most likely applied in the case?

a. Paternalism',
                'explanation' => 'Paternalism (parentalism) is when a healthcare professional makes decisions for a patient based on what they believe is in the patient\'s best interest, sometimes overriding the patient\'s autonomy. The nurse convinced the patient to undergo amputation to save his life, which is a paternalistic approach. Veracity is truthfulness, compassion is empathy, and proportionality is balancing benefits and risks.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'If the procedure is not done, the patient will die. The nurse in charge convinced the patient about the procedure. What principle is most likely applied in the case?

a. Paternalism', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Veracity', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Compassion', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Proportionality', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse who is works in scabies prevalent community wants to design a different means to prevent the disease in the community in collaboration with stakeholders. What is the most appropriate prevention strategy to be used by the nurse?',
                'answer' => 'Provision of adequate water for personal hygiene',
                'explanation' => 'Scabies is caused by the mite Sarcoptes scabiei and spreads through direct skin-to-skin contact and sharing of clothing/bedding. Prevention focuses on personal hygiene, including adequate water for washing and cleaning. Swimming, accumulated water, and contaminated drinking water are not related to scabies transmission.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Provision of adequate water for personal hygiene', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Prevention swimming and crossing in the infected water', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Discharging the accumulated water from the area', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Avoidance drinking of contaminated water', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 68-year-old woman has come to a nurse with a manifestation of chills, rigor, fever, head ache, diarrhea, hallucinations, abdominal pain, and ache. The nurse suspected that the patient is with malaria. After observing repeated cases, the nurse wanted to design disease prevention strategy that can apply in the community. What is the most likely strategy to prevent the disease in this scenario?',
                'answer' => 'Discharging the accumulated water from the area',
                'explanation' => 'Malaria is transmitted by Anopheles mosquitoes, which breed in stagnant water. The most appropriate community-level prevention strategy is to eliminate breeding sites by discharging accumulated water. Isolation and treatment are for case management, and avoiding contaminated water is for waterborne diseases, not malaria.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'After observing repeated cases, the nurse wanted to design disease prevention strategy that can apply in the community. What is the most likely strategy to prevent the disease in this scenario?

a. Isolation of an individual who develop the disease', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Treatment of an individual who develop the disease', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Avoid drinking of contaminated water', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Discharging the accumulated water from the area', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A postpartum mother visited a hospital after three hours of home delivery with a complaint of bleeding for three hours. On arrival, she has slight vaginal bleeding, pale conjunctiva, and cold clammy skin. The uterus is soft and spongy on palpation. Her blood pressure was 90/60 mmHg, pulse rate was 82/min and temperature was 37.3 degree centigrade. What is the priority nursing intervention for this mother?',
                'answer' => 'Massage the uterus',
                'explanation' => 'The patient has postpartum hemorrhage due to uterine atony (soft, spongy uterus). The immediate priority is uterine massage to stimulate contraction and control bleeding. While oxytocin, IV fluids, and uterine tamponade are important, uterine massage is the first-line intervention for uterine atony.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Give oxytocin IM', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Massage the uterus', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Start IV fluid', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Apply uterine tamponade', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A four month postpartum woman came to family planning clinic upon return of her menstrual period. The nurse discussed about contraception options, their side effects and time of initiation. The woman decided to use implanon. What is the appropriate site to administer this contraception?',
                'answer' => 'On inner side of upper arm',
                'explanation' => 'Implanon (etonogestrel implant) is a subdermal contraceptive implant inserted on the inner side of the upper arm, approximately 8-10 cm from the elbow crease. It is not administered intramuscularly (gluteal, thigh, deltoid).',
                'bloom_level' => 'remembering',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'On the Gluteal muscle', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Outer side of the thigh', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'On the deltoid muscle', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'On inner side of upper arm', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A primigravida pregnant woman was admitted to a gynecology ward with hyperemesis gravidarum. During admission, her blood pressure was 80/50mmHg and Pulse rate was 100/min. She had dry mouth and poor concentration. Laboratory investigation results show urine ketone 3+, urine proteins 2+ and her HCT is 35 percent. She has been managed with two bags of ringer lactate with two vials of 40 percent dextrose. What is the most appropriate sign that indicates her improvement?',
                'answer' => 'Ketone free urine',
                'explanation' => 'Ketone-free urine indicates resolution of ketosis and improvement in hydration and carbohydrate metabolism. In hyperemesis gravidarum, the presence of ketones indicates starvation and dehydration. Resolution of ketonuria is the most reliable indicator of successful rehydration and nutritional improvement. Increased hematocrit would indicate worsening dehydration, and proteinuria may persist.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Increase blood glucose', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Increased hematocrit level', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ketone free urine', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Protein free urine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A two-year-old baby was admitted to pediatric ward with a diagnosis of septic arthritis. The nurse planned for an intervention that would enhance wound healing. What is the priority intervention the nurse should give?',
                'answer' => 'Administer systemic antibiotic',
                'explanation' => 'Septic arthritis is a bacterial infection of the joint. The priority intervention is systemic antibiotic therapy to eradicate the infection, which is essential for wound healing. While joint aspiration/instillation of antibiotics, high protein diet, and debridement may be part of management, systemic antibiotics are the cornerstone of treatment.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Administer systemic antibiotic', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Instill antibiotics to the affected joint', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Administer high protein diet', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Debride of infected wound', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A postnatal woman with cesarean section wound developed vomiting and bleeding in the recovery unit. Her blood pressure was 90/50mmHg, temperature was 36 degree centigrade, pulse rate was 120/min, and urine output was 500ml/24 hour. Her hematocrit level was 38 percent (normal range 33-42 percent). Which parameter indicates maternal wellbeing after four hour?',
                'answer' => 'Stable Vital sign',
                'explanation' => 'The most reliable indicator of maternal wellbeing after a hemorrhagic event is stable vital signs (blood pressure, pulse, respiratory rate, temperature). Currently, the patient has tachycardia (120/min) and hypotension (90/50 mmHg), indicating instability. Improvement would be indicated by stabilization of vital signs. Urine output of 20ml/hour is still low (normal is >30ml/hour).',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Initiation of breast feeding', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Urine output of 20ml/hour', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pink congestive', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stable Vital sign', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A nurse who is working in a district wants to educate the community about how to treat water by using locally available materials. On the course, the nurse prepares all the necessary material needed for water treatment. During teaching session, every participant was able to see and practice the water treatment process. What is the most likely teaching method used by this nurse?',
                'answer' => 'Demonstration',
                'explanation' => 'Demonstration is a teaching method where the instructor shows the procedure and learners observe and practice it. Since participants were able to see and practice the water treatment process, this is a demonstration. Lecture is verbal, drama is role-playing, and brainstorming is group idea generation.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lecture', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Demonstration', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Drama', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Brainstorming', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 26-year-old female patient was admitted to a medical ward with a diagnosis of DKA. The patient selected a treatment option that is best for her after being informed about all treatment options. After five days of treatment, the patient progressed well and was discharged. However, since she has no money to pay, she is kept in the ward till the hospital manager will come and decide. What is the most likely encountered disrespect to the patient?',
                'answer' => 'Detention in facility',
                'explanation' => 'The patient is being detained in the hospital against her will because she cannot pay, which is a form of disrespect and a violation of her rights. Detention in a health facility for inability to pay is unethical and illegal in most jurisdictions. This is not abandonment or non-consented care.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'No dignified care', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Detention in facility', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Non consented care', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Abandonment of care', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A two-day-old male neonate was admitted to NICU for thermal care. On physical examination, the newborn has pink palms and soles, and yellow discoloration in the face and eyes. Based on IMNCI classification, what is the most likely diagnosis of the neonate?',
                'answer' => 'Jaundice',
                'explanation' => 'According to IMNCI, jaundice in a neonate is classified as severe if the palms and soles are yellow. Since the palms and soles are pink (not yellow) and only the face and eyes are yellow, this is classified as jaundice (not severe). This is physiological jaundice, which is common in the first week of life.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Jaundice', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Severe jaundice', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'No jaundice', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Uncomplicated jaundice', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 26-year-old man came to a hospital and reported auditory hallucination of one day duration. The onset is reported to be two hours after drinking five bottles of beer. He has no previous history of mental illness and no insight of what happened to him. What is the most likely diagnosis for this case?',
                'answer' => 'Alcohol induced psychotic disorder',
                'explanation' => 'The patient developed auditory hallucinations shortly after heavy alcohol consumption, with no previous history of mental illness. This is characteristic of alcohol-induced psychotic disorder. Alcohol withdrawal syndrome occurs after cessation of prolonged heavy drinking, schizophreniform disorder requires symptoms for 1-6 months, and brief psychotic disorder requires symptoms lasting 1 day to 1 month but is not substance-induced.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Schizophreniform disorder', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Alcohol withdrawal syndrome', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Alcohol induced psychotic disorder', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Brief psychotic disorder', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An Adolescent came to a pediatric OPD with complaints of fever, erythema, and warmth. On examination, there was focal tenderness over a tibial bone and the culture result revealed methicillin-resistant staphylococcus. What is the most appropriate drug of choice for this patient?',
                'answer' => 'Vancomycin and cefotaxime',
                'explanation' => 'The culture reveals methicillin-resistant Staphylococcus aureus (MRSA), which is resistant to oxacillin and nafcillin. Vancomycin is the drug of choice for MRSA. Cefotaxime is added for gram-negative coverage in osteomyelitis. Oxacillin and nafcillin would be ineffective against MRSA.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Oxacillin and cefotaxime', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Nafcillin and cefotaxime', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Vancomycin and cefotaxime', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Vancomycin and oxacillin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pregnant woman came to a hospital at her 36th gestation with complaint of headache, anxiety, paler palm and weakness. Laboratory investigation indicates that her hemoglobin level was 10 g/dL (Normal Hgb for late pregnancy=11.0-13.8 g/dl) and she was diagnosed with anemia. What patient\'s outcome criterion is the most important to prioritize nursing diagnosis?',
                'answer' => 'Having Hgb greater than 13 g/dL',
                'explanation' => 'The priority nursing diagnosis for anemia is "activity intolerance" or "impaired gas exchange" related to decreased hemoglobin. The most important outcome criterion is improvement in hemoglobin level to normal range (>11 g/dL for pregnancy, though the option says >13 g/dL which is above normal for pregnancy). However, among the options, Hgb >13 g/dL represents the goal of correcting anemia. Free from headache and anxiety are secondary.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'What patient\'s outcome criterion is the most important to prioritize nursing diagnosis?

a. Free from headache', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Having Hgb greater than 13 g/dL', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Free from anxiety', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Subside from pale discoloration', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse who is working as a ward head in a hospital developed annual plan with hospital staff teams. However, they failed to achieve the plan because of inability of mobilizing the human and material resources from the hospital. What is the most likely management function that causes low achievement of this ward?',
                'answer' => 'Organizing',
                'explanation' => 'Organizing is the management function that involves mobilizing and allocating resources (human, financial, material) to achieve planned objectives. The failure to mobilize human and material resources indicates a breakdown in the organizing function. Planning involves setting objectives, controlling involves monitoring, and directing involves leading and motivating.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Planning', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Controlling', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Organizing', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Directing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 30-year-old female patient was diagnosed with ovarian cancer and the oncologist decided the need for radiation therapy. The nurse in charge explained the risk of infertility secondary to radiation therapy. She refused radiation therapy and at the same time she had strong desire to have children. The procedure was done to save her life; she was cured of ovarian cancer and develop infertility. What ethical principle most likely forced the health care team\'s action?',
                'answer' => 'Beneficence',
                'explanation' => 'Beneficence is the ethical principle of doing good and acting in the patient\'s best interest. The healthcare team performed the procedure to save her life, which is a beneficent action. Although the patient refused, the team acted in what they believed was her best interest (paternalism/beneficence). Autonomy would respect her refusal, justice is fairness, and nonmaleficence is do no harm.',
                'bloom_level' => 'understanding',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Autonomy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Beneficence', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Justice', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Nonmaleficence', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 21-year-old woman came to a hospital soon after she delivered her first baby at home. The woman complains of the baby\'s inability to breastfeed. On examination, the nurse found that baby weighs 2.0kg and is unable to breast fed. What is the most likely nutritional status of the neonate?',
                'answer' => 'Low birth weight',
                'explanation' => 'Low birth weight (LBW) is defined as birth weight less than 2.5 kg. The baby weighs 2.0 kg, which is below 2.5 kg, so it is classified as low birth weight. Normal birth weight is 2.5–4.0 kg, and obese/overweight are not applicable to neonates.',
                'bloom_level' => 'remembering',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Obese baby', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Low birth weight', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Normal birth weight', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Over weight baby', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse observed medication administration error made by his friend working in medical ward. Due to this, the patient developed minor complication and treated. What is the first thing the nurse must do?',
                'answer' => 'Confront his friend',
                'explanation' => 'The first step in addressing a colleague\'s medication error is to confront the colleague directly and privately, discussing the incident and its implications. This allows for immediate correction, education, and prevention of future errors. Reporting to higher authorities should follow if the issue persists or is serious. Secretly following and supervising is deceptive, and reporting to legal bodies is premature for a minor complication.',
                'bloom_level' => 'applying',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Follow secretly and supervise', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Report to the nurse director', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Report to the legal judiciary body', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Confront his friend', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A community-based research was conducted on children by the team of nurses in one of a region. The finding indicated that the prevalence of Vitamin A deficiency on X1B classification was 1 percent among under-five children. Therefore, the team recommended interventions to address the deficiency. What is the most appropriate way of vitamin A supplementation to this community?',
                'answer' => 'Supplementation of children 6-month intervals after 6 months of infancy',
                'explanation' => 'According to WHO and Ethiopian guidelines, vitamin A supplementation for children starts at 6 months of age and is given every 6 months (two doses per year) to children 6–59 months of age. Supplementation is not given from birth to 6 months, and maternal supplementation is not the primary strategy for addressing deficiency in under-five children.',
                'bloom_level' => 'remembering',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Supplementation of women during 1st 1 months of pregnancy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Supplementation of women 6-month intervals postpartum', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Supplementation of children from birth to 6-months of infancy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Supplementation of children 6-month intervals after 6 months of infancy', 'is_correct' => 1],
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
