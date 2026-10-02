<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PublicHealthOfficerExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10023;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $phDeptId = DB::table('departments')->where('topic_name', 'Public Health officer')->value('id');

        if (!$phDeptId) {
            $this->command->error('Public Health officer department not found!');
            return;
        }

        // Create course for Public Health Officer Exit Exam
        DB::table('courses')->insertOrIgnore([
            ['id' => 35, 'code' => 'PH-501', 'name' => 'Public Health Officer Exit Exam Preparation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 35, 'department_id' => $phDeptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Public Health Officer Exit Exam Preparation (PH-501).');

        // Create/Update exam
        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'B.Sc. Public Health Officer National Exit Examination',
            'description' => 'Comprehensive Model Assessment (100 Items) covering Epidemiology & Disease Control, Reproductive/Maternal/Neonatal/Child Health, Health Service Management/Policy/Leadership, Environmental & Occupational Health, and Health Promotion/Behavioral Sciences/Biostatistics.',
            'category_id' => $categoryId,
            'department_id' => $phDeptId,
            'course_id' => 35,
            'total_time' => 180,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Clean up existing questions for this exam
        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        // =====================================================
        // Section 1: Epidemiology & Disease Control (28 Items)
        // =====================================================

        // --- Course 1: General Epidemiology (Questions 1-11) ---
        $questions = [
            // Q1
            [
                'question_text' => 'In a rural district with a population of 100,000, 500 existing cases of Tuberculosis were registered at the beginning of 2025. During the year, 100 new cases were diagnosed. What is the incidence rate of Tuberculosis per 1,000 population for the year 2025?',
                'answer' => 'A) 1.0 per 1,000',
                'explanation' => 'Incidence measures only new cases developing in a population at risk over a specified period. Incidence Rate = New Cases / Population at Risk × 1,000 = 100 / 100,000 × 1,000 = 1.0 per 1,000. Prevalent cases (500) are excluded from the numerator when calculating incidence.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) 1.0 per 1,000', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'B) 5.0 per 1,000', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) 6.0 per 1,000', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) 0.1 per 1,000', 'is_correct' => 0],
                ]
            ],
            // Q2
            [
                'question_text' => 'An epidemiologist investigates an outbreak of food poisoning following a community feast. To identify the specific contaminated food item, which study design is most appropriate?',
                'answer' => 'C) Retrospective Cohort Study',
                'explanation' => 'In an acute outbreak where a well-defined cohort (attendees of the feast) is easily identified and exposures occurred in the past, a retrospective cohort study is the fastest and most accurate design to compute attack rates and relative risks for each food item consumed.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Prospective Cohort Study', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Unmatched Case-Control Study', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Retrospective Cohort Study', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'D) Cross-Sectional Study', 'is_correct' => 0],
                ]
            ],
            // Q3
            [
                'question_text' => 'During a case-control study evaluating the association between oral contraceptive use and deep vein thrombosis, researchers selected hospital-based controls who were admitted for orthopathology. These controls had a higher prevalence of physical inactivity compared to the general population. What type of bias does this introduce?',
                'answer' => 'B) Berkson\'s bias',
                'explanation' => 'Berkson\'s bias (admission rate bias) occurs in hospital-based case-control studies when combination of exposure and disease alters the admission rates, leading to non-representative selection of cases or controls.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Information bias', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Berkson\'s bias', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Recall bias', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Attrition bias', 'is_correct' => 0],
                ]
            ],
            // Q4
            [
                'question_text' => 'A screening test for Cervical Cancer is applied to a high-risk population with a disease prevalence of 15%. If the same screening test is subsequently used in a low-risk population with a prevalence of 2%, how will the Positive Predictive Value (PPV) and Sensitivity of the test change?',
                'answer' => 'B) PPV decreases; Sensitivity remains unchanged',
                'explanation' => 'Sensitivity and Specificity are intrinsic characteristics of a diagnostic test and do not change with disease prevalence. However, Positive Predictive Value (PPV) is directly proportional to prevalence; as prevalence decreases, PPV decreases significantly because false positives outnumber true positives.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) PPV increases; Sensitivity decreases', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) PPV decreases; Sensitivity remains unchanged', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) PPV remains unchanged; Sensitivity increases', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Both PPV and Sensitivity decrease', 'is_correct' => 0],
                ]
            ],
            // Q5
            [
                'question_text' => 'Researchers follow 1,000 smokers and 2,000 non-smokers for 10 years. At the end of the study, 100 smokers and 40 non-smokers develop Chronic Obstructive Pulmonary Disease (COPD). What is the Relative Risk (RR) of developing COPD among smokers?',
                'answer' => 'B) 5.0',
                'explanation' => 'Risk in exposed (smokers) = 100/1,000 = 0.10. Risk in unexposed (non-smokers) = 40/2,000 = 0.02. Relative Risk (RR) = 0.10/0.02 = 5.0.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) 2.5', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) 5.0', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) 0.2', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) 4.0', 'is_correct' => 0],
                ]
            ],
            // Q6
            [
                'question_text' => 'Which measure of disease association quantifies the proportion of disease in an exposed population that would be eliminated if the exposure were completely removed?',
                'answer' => 'B) Attributable Risk Percent (AR%)',
                'explanation' => 'Attributable Risk Percent (AR%) estimates the proportion of disease among the exposed group that is directly attributable to the exposure and could be prevented if the exposure were eliminated.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Population Attributable Risk (PAR)', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Attributable Risk Percent (AR%)', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Relative Risk (RR)', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Odds Ratio (OR)', 'is_correct' => 0],
                ]
            ],
            // Q7
            [
                'question_text' => 'A public health officer observes a sudden, unexpected rise in the number of cholera cases in a district, significantly exceeding the historical baseline expected for that time of year. How should this event be categorized?',
                'answer' => 'C) Epidemic',
                'explanation' => 'An epidemic is defined as the occurrence of cases of an illness in a community or region clearly in excess of normal expectancy.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Endemic', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Pandemic', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Epidemic', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'D) Hyperendemic', 'is_correct' => 0],
                ]
            ],
            // Q8
            [
                'question_text' => 'Which epidemiological study design provides the highest level of evidence for establishing a causal relationship between an exposure and an outcome?',
                'answer' => 'B) Randomized Controlled Trial (RCT)',
                'explanation' => 'Double-blind Randomized Controlled Trials (RCTs) minimize confounding and selection bias through random allocation, making them the gold standard for causal inference.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Case-control study', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Randomized Controlled Trial (RCT)', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Ecological study', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Prospective cohort study', 'is_correct' => 0],
                ]
            ],
            // Q9
            [
                'question_text' => 'In public health surveillance, what is the key distinction between Active Surveillance and Passive Surveillance?',
                'answer' => 'B) Active surveillance involves public health officers proactively contacting health facilities to collect data.',
                'explanation' => 'Active surveillance involves direct, proactive outreach by health agencies to collect health data (e.g., visiting clinics during outbreaks), whereas passive surveillance relies on health facilities routinely reporting disease occurrences.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Active surveillance relies on routine reports submitted by health centers.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Active surveillance involves public health officers proactively contacting health facilities to collect data.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Passive surveillance is used exclusively for rare diseases during emergencies.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Passive surveillance guarantees higher data completeness and timeliness than active surveillance.', 'is_correct' => 0],
                ]
            ],
            // Q10
            [
                'question_text' => 'When evaluating a diagnostic test, what does Specificity represent?',
                'answer' => 'B) Proportion of individuals without the disease who test negative.',
                'explanation' => 'Specificity measures the test\'s ability to correctly identify individuals who do not have the condition (True Negative Rate).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Proportion of individuals with the disease who test positive.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Proportion of individuals without the disease who test negative.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Proportion of positive test results that are true positives.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Proportion of negative test results that are true negatives.', 'is_correct' => 0],
                ]
            ],
            // Q11
            [
                'question_text' => 'An epidemiological investigation revealed an Odds Ratio (OR) of 0.45 for regular physical activity against coronary heart disease (95% CI: 0.30 - 0.68). How should this result be interpreted?',
                'answer' => 'B) Physical activity is associated with a 55% reduction in the odds of coronary heart disease.',
                'explanation' => 'An OR < 1.0 indicates a protective factor. An OR of 0.45 implies that the odds of disease among those who engage in physical activity are 45% of the odds among those who do not, representing a 55% risk reduction (1 - 0.45 = 0.55). Since the 95% confidence interval does not cross 1.0, the finding is statistically significant.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Physical activity increases the risk of coronary heart disease by 45%.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Physical activity is associated with a 55% reduction in the odds of coronary heart disease.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) There is no statistically significant association between physical activity and heart disease.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Physical activity causes coronary heart disease in 45% of patients.', 'is_correct' => 0],
                ]
            ],

            // --- Course 2: Communicable Disease Control (Questions 12-22) ---
            // Q12
            [
                'question_text' => 'A 35-year-old patient presents to a health center with a 3-week history of productive cough, low-grade evening fever, night sweats, and weight loss. Sputum smear microscopy confirms acid-fast bacilli (AFB positive). According to national TB guidelines, what is the initial standard baseline regimen for drug-susceptible Pulmonary Tuberculosis?',
                'answer' => 'A) 2 months of RHZE followed by 4 months of RH',
                'explanation' => 'Standard first-line treatment for drug-susceptible pulmonary TB consists of an intensive phase of 2 months with Rifampicin (R), Isoniazid (H), Pyrazinamide (Z), and Ethambutol (E), followed by a continuation phase of 4 months with Rifampicin and Isoniazid (2RHZE / 4RH).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) 2 months of RHZE followed by 4 months of RH', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'B) 2 months of RH followed by 4 months of ZE', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) 6 months of RHZE continuous phase', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) 2 months of RHE followed by 4 months of H', 'is_correct' => 0],
                ]
            ],
            // Q13
            [
                'question_text' => 'Which mode of transmission is primary for the spread of Hepatitis A virus in community settings?',
                'answer' => 'C) Fecal-oral route through contaminated food/water',
                'explanation' => 'Hepatitis A virus (HAV) is primarily transmitted via the fecal-oral route, either through direct person-to-person contact or ingestion of contaminated water/food.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Parenteral blood exposure', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Unprotected sexual intercourse', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Fecal-oral route through contaminated food/water', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'D) Respiratory droplet inhalation', 'is_correct' => 0],
                ]
            ],
            // Q14
            [
                'question_text' => 'A public health team responds to a suspected cholera outbreak in a flood-affected district. What is the most critical immediate clinical intervention for severe cholera cases to reduce mortality?',
                'answer' => 'B) Rapid rehydration using Oral Rehydration Salts (ORS) and IV fluids (Ringer\'s Lactate)',
                'explanation' => 'Dehydration caused by severe watery diarrhea is the primary cause of death in cholera. Rapid volume replacement with IV Ringer\'s Lactate and ORS is the single most urgent life-saving intervention.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Intravenous administration of broad-spectrum antibiotics', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Rapid rehydration using Oral Rehydration Salts (ORS) and IV fluids (Ringer\'s Lactate)', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Mass administration of cholera vaccines', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Quarantine of affected households', 'is_correct' => 0],
                ]
            ],
            // Q15
            [
                'question_text' => 'What vector control strategy is considered most effective for community-wide control of Anopheles mosquitoes in endemic malaria regions?',
                'answer' => 'B) Long-Lasting Insecticidal Nets (LLINs) and Indoor Residual Spraying (IRS)',
                'explanation' => 'Combined coverage with Long-Lasting Insecticidal Nets (LLINs) and targeted Indoor Residual Spraying (IRS) forms the core vector control strategy recommended by WHO/Ministry of Health for malaria endemic areas.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Thermal fogging with organophosphates outdoors', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Long-Lasting Insecticidal Nets (LLINs) and Indoor Residual Spraying (IRS)', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Application of larvicides in large flowing rivers', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Personal application of insect repellents', 'is_correct' => 0],
                ]
            ],
            // Q16
            [
                'question_text' => 'In the strategy for Rabies post-exposure prophylaxis (PEP) after a Category III exposure (single or multiple transdermal bites or scratches by a rabid animal), what components must be administered immediately?',
                'answer' => 'B) Thorough wound washing, Rabies Vaccine, and Rabies Immunoglobulin (RIG)',
                'explanation' => 'Category III rabies exposure requires immediate wound washing with soap and water for at least 15 minutes, local infiltration of Rabies Immunoglobulin (RIG) into/around the wound, and initiation of the full Rabies vaccine series.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Tetanus toxoid and oral antibiotics only', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Thorough wound washing, Rabies Vaccine, and Rabies Immunoglobulin (RIG)', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Rabies Vaccine alone for 14 days', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Observation of the animal for 30 days before initiating therapy', 'is_correct' => 0],
                ]
            ],
            // Q17
            [
                'question_text' => 'Which clinical manifestation is a hallmark sign of measles during the prodromal phase?',
                'answer' => 'A) Koplik spots on buccal mucosa',
                'explanation' => 'Koplik spots (small, white/blue spots on an erythematous background on the buccal mucosa opposite the lower molars) are pathognomonic for measles during the prodromal phase, preceding the maculopapular rash.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Koplik spots on buccal mucosa', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'B) Strawberry tongue', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Centripetal vesicular rash', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Generalized lymphadenopathy', 'is_correct' => 0],
                ]
            ],
            // Q18
            [
                'question_text' => 'What is the primary reservoir for Salmonella Typhi, the causative organism of typhoid fever?',
                'answer' => 'B) Humans (patients and chronic carriers)',
                'explanation' => 'Unlike non-typhoidal Salmonella species which have animal reservoirs, Salmonella Typhi is an obligate human pathogen; humans are the sole natural host and reservoir.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Domestic poultry', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Humans (patients and chronic carriers)', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Cattle and dairy products', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Rodents and wild vectors', 'is_correct' => 0],
                ]
            ],
            // Q19
            [
                'question_text' => 'What strategy is recommended to prevent Mother-to-Child Transmission (PMTCT) of HIV during pregnancy and breastfeeding?',
                'answer' => 'B) Provide lifelong ART to all pregnant and breastfeeding women living with HIV regardless of CD4 count.',
                'explanation' => 'Under the Option B+ guidelines adopted globally, all HIV-positive pregnant and breastfeeding women should immediately initiate lifelong triple antiretroviral therapy (ART), irrespective of clinical stage or CD4 count.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Initiate Antiretroviral Therapy (ART) only when CD4 count drops below 350 cells/µL.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Provide lifelong ART to all pregnant and breastfeeding women living with HIV regardless of CD4 count.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Administer single-dose Nevirapine to the newborn after delivery.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Discourage breastfeeding completely regardless of clean water availability.', 'is_correct' => 0],
                ]
            ],
            // Q20
            [
                'question_text' => 'A child presents with sudden onset of flaccid paralysis in one leg with reduced muscle tone and absent reflexes, without sensory loss. What condition should be immediately suspected and reported under Integrated Disease Surveillance and Response (IDSR)?',
                'answer' => 'A) Acute Poliomyelitis (Acute Flaccid Paralysis)',
                'explanation' => 'Any case of Acute Flaccid Paralysis (AFP) in a child under 15 years of age must be urgently reported as suspected Poliomyelitis for public health surveillance and stool sample collection.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Acute Poliomyelitis (Acute Flaccid Paralysis)', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'B) Bacterial Meningitis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Guillain-Barré Syndrome', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Tetanus', 'is_correct' => 0],
                ]
            ],
            // Q21
            [
                'question_text' => 'What is the principal target organ of Schistosoma mansoni infection in human hosts?',
                'answer' => 'B) Mesenteric veins of the large intestine and liver',
                'explanation' => 'Schistosoma mansoni adults reside in the mesenteric venules of the bowel and rectum, causing intestinal schistosomiasis and hepatic portal hypertension/fibrosis due to egg deposition. (S. haematobium affects the urinary tract).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Urinary bladder and ureters', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Mesenteric veins of the large intestine and liver', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Pulmonary alveoli', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Lymphatic drainage channels', 'is_correct' => 0],
                ]
            ],
            // Q22
            [
                'question_text' => 'Which primary intervention stops the transmission cycle of Trachoma under the WHO-recommended "SAFE" strategy?',
                'answer' => 'B) Surgery, Antibiotics (Azithromycin), Facial cleanliness, and Environmental improvement',
                'explanation' => 'The WHO SAFE strategy for trachoma elimination stands for: Surgery for trichiasis, Antibiotics to treat active infection (Azithromycin), Facial cleanliness, and Environmental improvements (water/sanitation).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Surgical correction of trichiasis and Anthelmintic distribution', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Surgery, Antibiotics (Azithromycin), Facial cleanliness, and Environmental improvement', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Mass vaccination and Vector control', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Water fluoridation and Dietary supplementation', 'is_correct' => 0],
                ]
            ],

            // --- Course 3: Non-Communicable Disease Epidemiology (Questions 23-28) ---
            // Q23
            [
                'question_text' => 'Which modifiable risk factor is responsible for the largest proportion of global cardiovascular disease morbidity according to NCD surveillance metrics?',
                'answer' => 'B) Hypertension (Elevated Blood Pressure)',
                'explanation' => 'Raised blood pressure (hypertension) is single-handedly the leading modifiable risk factor for global mortality and cardiovascular morbidity (stroke, ischemic heart disease).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Alcohol consumption', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Hypertension (Elevated Blood Pressure)', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Sedentary lifestyle', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) High sodium intake', 'is_correct' => 0],
                ]
            ],
            // Q24
            [
                'question_text' => 'In the WHO STEPwise approach to NCD risk factor surveillance (STEPS), what measurement is collected during "Step 2"?',
                'answer' => 'B) Physical measurements (blood pressure, height, weight, waist circumference)',
                'explanation' => 'The WHO STEPS framework consists of: Step 1: Questionnaire (behavioral risk factors); Step 2: Physical measurements (BP, BMI, waist circumference); Step 3: Biochemical measurements (blood glucose, lipids).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Questionnaire on behavioral risk factors (tobacco, diet, alcohol)', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Physical measurements (blood pressure, height, weight, waist circumference)', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Biochemical measurements (fasting blood glucose, blood lipids)', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Advanced radiological imaging', 'is_correct' => 0],
                ]
            ],
            // Q25
            [
                'question_text' => 'A 52-year-old male with a 25 pack-year smoking history undergoes screening for Type 2 Diabetes Mellitus. His Fasting Plasma Glucose (FPG) test result is 118 mg/dL. How should this finding be classified?',
                'answer' => 'B) Impaired Fasting Glucose (Prediabetes)',
                'explanation' => 'Diagnostic thresholds for Fasting Plasma Glucose (FPG): Normal: < 100 mg/dL; Impaired Fasting Glucose (Prediabetes): 100 - 125 mg/dL; Diabetes Mellitus: ≥ 126 mg/dL (confirmed on repeat testing).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Normal fasting glucose', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Impaired Fasting Glucose (Prediabetes)', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Provisional diagnosis of Diabetes Mellitus', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Impaired Glucose Tolerance', 'is_correct' => 0],
                ]
            ],
            // Q26
            [
                'question_text' => 'What type of prevention is illustrated by routine screening and early treatment of precancerous cervical lesions using Visual Inspection with Acetic Acid (VIA)?',
                'answer' => 'C) Secondary prevention',
                'explanation' => 'Secondary prevention focuses on early detection and prompt intervention to stop disease progression before clinical manifestations become severe. Screening methods like VIA fall under secondary prevention.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Primordial prevention', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Primary prevention', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Secondary prevention', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'D) Tertiary prevention', 'is_correct' => 0],
                ]
            ],
            // Q27
            [
                'question_text' => 'What pathogenetic process drives the microvascular complications associated with long-standing, poorly controlled Diabetes Mellitus?',
                'answer' => 'B) Chronic hyperglycemia leading to advanced glycation end-products and capillary basement membrane thickening',
                'explanation' => 'Chronic hyperglycemia leads to structural changes in small blood vessels (microvasculopathy) through advanced glycation end-products (AGEs) and basement membrane thickening, resulting in retinopathy, nephropathy, and neuropathy.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Atherosclerosis of large coronary vessels', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Chronic hyperglycemia leading to advanced glycation end-products and capillary basement membrane thickening', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Acute systemic thromboembolism', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Autoimmune destruction of vascular smooth muscle cells', 'is_correct' => 0],
                ]
            ],
            // Q28
            [
                'question_text' => 'Which public health policy represents "Primordial Prevention" for chronic Non-Communicable Diseases?',
                'answer' => 'C) National legislation banning tobacco advertising and enforcing tax increases on sugar-sweetened beverages',
                'explanation' => 'Primordial prevention aims to prevent the emergence and establishment of social, economic, and environmental lifestyle patterns/risk factors in a population before they manifest. Banning tobacco ads and taxing sugary drinks target social determinants.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Routine HbA1c testing for diabetic patients', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Bariatric surgery for severely obese individuals', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) National legislation banning tobacco advertising and enforcing tax increases on sugar-sweetened beverages', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'D) Administration of statins to patients with elevated cholesterol levels', 'is_correct' => 0],
                ]
            ],

            // =====================================================
            // Section 2: Reproductive, Maternal, Neonatal & Child Health (24 Items)
            // =====================================================

            // --- Course 4: Maternal & Reproductive Health (Questions 29-37) ---
            // Q29
            [
                'question_text' => 'A pregnant woman at 32 weeks of gestation presents with severe headache, visual disturbances, and epigastric pain. Her blood pressure is 165/110 mmHg, and urine dipstick reveals 3+ proteinuria. What is the definitive initial drug of choice for preventing seizures in this patient?',
                'answer' => 'C) Magnesium Sulfate',
                'explanation' => 'Magnesium Sulfate (MgSO4) is the drug of choice for both prevention (severe preeclampsia) and management (eclampsia) of epileptic-like seizures in pregnancy.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Diazepam', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Hydralazine', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Magnesium Sulfate', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'D) Phenytoin', 'is_correct' => 0],
                ]
            ],
            // Q30
            [
                'question_text' => 'What is the leading direct cause of maternal mortality worldwide and in developing healthcare settings?',
                'answer' => 'B) Obstetric hemorrhage (primarily Postpartum Hemorrhage)',
                'explanation' => 'Postpartum Hemorrhage (PPH)—loss of ≥ 500 mL of blood following vaginal delivery or ≥ 1000 mL following Cesarean section—remains the leading direct cause of maternal mortality globally.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Puerperal sepsis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Obstetric hemorrhage (primarily Postpartum Hemorrhage)', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Hypertensive disorders of pregnancy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Obstructed labor', 'is_correct' => 0],
                ]
            ],
            // Q31
            [
                'question_text' => 'According to the WHO antenatal care (ANC) model, how many minimum contacts are recommended for a pregnant woman experiencing an uncomplicated pregnancy?',
                'answer' => 'C) 8 contacts',
                'explanation' => 'The 2016 WHO ANC guidelines recommend a minimum of 8 antenatal care contacts to reduce perinatal mortality and improve maternal health outcomes (updating the older 4-visit FOCUSED ANC model).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) 4 contacts', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) 6 contacts', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) 8 contacts', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'D) 10 contacts', 'is_correct' => 0],
                ]
            ],
            // Q32
            [
                'question_text' => 'A 28-year-old mother, 2 hours post-vaginal delivery, experiences continuous bright red vaginal bleeding. On physical examination, the uterine fundus is soft, boggy, and located above the umbilicus. What is the most likely cause of Postpartum Hemorrhage in this patient?',
                'answer' => 'B) Uterine atony',
                'explanation' => 'Uterine atony (failure of the uterine muscle to contract effectively after delivery) accounts for approximately 70–80% of all PPH cases. The classic clinical sign is a soft, boggy, poorly contracted uterus.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Laceration of the cervix', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Uterine atony', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Retained placental fragments', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Disseminated Intravascular Coagulation (DIC)', 'is_correct' => 0],
                ]
            ],
            // Q33
            [
                'question_text' => 'Which modern contraceptive method provides double protection against both unintended pregnancy and Sexually Transmitted Infections (STIs), including HIV?',
                'answer' => 'C) Male and Female Condoms',
                'explanation' => 'Condoms (barrier methods) are the only contraceptive devices that simultaneously prevent unintended pregnancy and provide barrier protection against STIs/HIV.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Combined Oral Contraceptive pills (COCs)', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Subdermal Implants (e.g., Implanon)', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Male and Female Condoms', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'D) Intrauterine Devices (IUDs)', 'is_correct' => 0],
                ]
            ],
            // Q34
            [
                'question_text' => 'During a routine labor monitoring using a Partograph, the active phase line crosses to the right of the "Action Line". What is the immediate required clinical action?',
                'answer' => 'B) Immediately transfer/refer the patient to an emergency obstetric care facility for high-level intervention/Cesarean section.',
                'explanation' => 'Crossing the Action Line on a partograph indicates prolonged/obstructed labor requiring immediate clinical intervention, referral, or evaluation for emergency Cesarean section.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Continue routine monitoring every 4 hours.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Immediately transfer/refer the patient to an emergency obstetric care facility for high-level intervention/Cesarean section.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Reassure the mother and encourage ambulation.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Administer sedatives and reassess after 6 hours.', 'is_correct' => 0],
                ]
            ],
            // Q35
            [
                'question_text' => 'What daily dose of folic acid is recommended for all women of childbearing age prior to conception and through early pregnancy to prevent Neural Tube Defects (NTDs)?',
                'answer' => 'A) 0.4 mg (400 mcg)',
                'explanation' => 'Standard primary prevention for Neural Tube Defects (such as spina bifida and anencephaly) in low-risk pregnant women is 0.4 mg (400 µg) of folic acid daily starting before conception through 12 weeks of gestation. (A 5 mg dose is reserved for high-risk mothers with previous NTD history).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) 0.4 mg (400 mcg)', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'B) 5.0 mg', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) 10 mg', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) 100 mcg', 'is_correct' => 0],
                ]
            ],
            // Q36
            [
                'question_text' => 'A woman presents at 10 weeks gestation with lower abdominal cramping, moderate vaginal bleeding, and an open cervical os on pelvic examination. Tissue fragments are felt within the cervical canal. How is this abortion classified?',
                'answer' => 'B) Inevitable / Incomplete abortion',
                'explanation' => 'Vaginal bleeding with lower abdominal pain accompanied by an open cervical os with tissue present indicates an Inevitable or Incomplete abortion. (In a threatened abortion, the os remains closed).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Threatened abortion', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Inevitable / Incomplete abortion', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Complete abortion', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Missed abortion', 'is_correct' => 0],
                ]
            ],
            // Q37
            [
                'question_text' => 'Which hormonal component in Combined Oral Contraceptive (COC) pills primarily acts to suppress ovulation by inhibiting Luteinizing Hormone (LH) secretion?',
                'answer' => 'B) Progestin component',
                'explanation' => 'Progestin suppresses LH secretion, thereby preventing the mid-cycle LH surge required for ovulation. Progestin also thickens cervical mucus and thins the endometrium.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Estrogen component', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Progestin component', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Follicle-Stimulating Hormone', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Human Chorionic Gonadotropin', 'is_correct' => 0],
                ]
            ],

            // --- Course 5: Child Health & IMNCI (Questions 38-46) ---
            // Q38
            [
                'question_text' => 'Under Integrated Management of Newborn and Childhood Illness (IMNCI) guidelines, a 14-month-old child presents with cough and fast breathing. The child has no general danger signs, no chest indrawing, and a respiratory rate of 52 breaths per minute. How should this child be classified?',
                'answer' => 'B) Pneumonia',
                'explanation' => 'Fast breathing thresholds under IMNCI: 2–11 months: ≥ 50 breaths/min; 12–50 months: ≥ 40 breaths/min. A 14-month-old child with 52 breaths/min (fast breathing) without chest indrawing or danger signs is classified as Pneumonia and treated with oral antibiotics (e.g., Amoxicillin).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Severe Pneumonia or Very Severe Disease', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Pneumonia', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) No Pneumonia: Cough or Cold', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Acute Bronchiolitis', 'is_correct' => 0],
                ]
            ],
            // Q39
            [
                'question_text' => 'A 3-year-old child presents with lethargy, sunken eyes, and inability to drink. When a skin pinch is performed on the abdomen, it goes back very slowly (> 2 seconds). Under IMNCI guidelines, what is the classification and initial management?',
                'answer' => 'B) Severe Dehydration — Treat with Plan C (Immediate IV Fluids / Ringer\'s Lactate)',
                'explanation' => 'Presence of two or more of: lethargy/unconsciousness, sunken eyes, inability to drink/drinking poorly, and skin pinch going back very slowly (> 2 seconds) classifies the child as Severe Dehydration, requiring Plan C (urgent IV fluids).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Some Dehydration — Treat with Plan B (ORS at facility)', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Severe Dehydration — Treat with Plan C (Immediate IV Fluids / Ringer\'s Lactate)', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) No Dehydration — Treat with Plan A (Home care fluids)', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Moderate Malnutrition — Refer to outpatient therapeutic program', 'is_correct' => 0],
                ]
            ],
            // Q40
            [
                'question_text' => 'According to the Expanded Program on Immunization (EPI) schedule, which vaccines should be routinely administered to a newborn child at birth?',
                'answer' => 'A) BCG and OPV-0',
                'explanation' => 'Standard birth vaccines include Bacillus Calmette-Guérin (BCG) for TB protection and Oral Polio Vaccine zero dose (OPV-0), alongside Hepatitis B birth dose where integrated.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) BCG and OPV-0', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'B) Pentavalent-1 and PCV-1', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Measles-1 and Rota-1', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) OPV-1 and IPV', 'is_correct' => 0],
                ]
            ],
            // Q41
            [
                'question_text' => 'What general danger sign under IMNCI requires immediate urgent referral to a hospital facility?',
                'answer' => 'B) Inability to drink or breastfeed',
                'explanation' => 'The four core IMNCI General Danger Signs are: Inability to drink or breastfeed, Vomiting everything, Convulsions during current illness, Lethargy or unconsciousness.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Temperature of 38.0 °C', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Inability to drink or breastfeed', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Nasal discharge', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Loose stool twice daily', 'is_correct' => 0],
                ]
            ],
            // Q42
            [
                'question_text' => 'What is the recommended duration of Exclusive Breastfeeding (EBF) for an infant before introducing complementary foods?',
                'answer' => 'B) 6 months',
                'explanation' => 'WHO and UNICEF recommend exclusive breastfeeding for the first 6 months of life, followed by nutritionally adequate and safe complementary foods alongside continued breastfeeding up to 2 years or beyond.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) 4 months', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) 6 months', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) 12 months', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) 9 months', 'is_correct' => 0],
                ]
            ],
            // Q43
            [
                'question_text' => 'A 2-year-old child presents with high fever, neck stiffness, and petechial skin rashes. Lumbar puncture reveals cloudy cerebrospinal fluid (CSF) with elevated neutrophilic leukocytes and low glucose. What is the most likely diagnosis?',
                'answer' => 'B) Acute Bacterial Meningitis',
                'explanation' => 'Purulent/cloudy CSF, marked neutrophilic pleocytosis, elevated protein, and low glucose level are characteristic diagnostic markers of acute bacterial meningitis.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Viral Encephalitis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Acute Bacterial Meningitis', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Tuberculous Meningitis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Cerebral Malaria', 'is_correct' => 0],
                ]
            ],
            // Q44
            [
                'question_text' => 'What element is routinely administered alongside Oral Rehydration Salts (ORS) in the management of acute watery diarrhea in children under 5 years to reduce disease duration and recurrence?',
                'answer' => 'A) Zinc supplementation',
                'explanation' => 'Oral Zinc supplementation (10–20 mg/day for 10–14 days) shortens the duration and severity of diarrheal episodes and lowers the incidence of recurrence over the subsequent 2–3 months.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Zinc supplementation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'B) Iron syrup', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Vitamin C', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Calcium carbonate', 'is_correct' => 0],
                ]
            ],
            // Q45
            [
                'question_text' => 'Which clinical sign differentiates Severe Pneumonia from Pneumonia in a 2-year-old child under IMNCI classification?',
                'answer' => 'B) Stridor in a calm child or chest indrawing',
                'explanation' => 'Chest indrawing or stridor in a calm child indicates severe respiratory compromise, elevating the classification from Pneumonia to Severe Pneumonia or Very Severe Disease, requiring urgent hospital referral and IV antibiotics.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Fast breathing (> 40 breaths/min)', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Stridor in a calm child or chest indrawing', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Axillary fever (> 38.5 °C)', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Mucopurulent nasal discharge', 'is_correct' => 0],
                ]
            ],
            // Q46
            [
                'question_text' => 'What immunization dose is administered at 9 months of age under standard national immunization schedules?',
                'answer' => 'B) First dose of Measles-containing Vaccine (MCV1)',
                'explanation' => 'In standard regional EPI schedules, MCV1 (Measles-1) is administered at 9 months of age. (MCV2 is subsequently given at 15–18 months).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Pentavalent-3, PCV-3, Rota-2', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) First dose of Measles-containing Vaccine (MCV1)', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) BCG re-vaccination', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Human Papillomavirus Vaccine (HPV)', 'is_correct' => 0],
                ]
            ],

            // --- Course 6: Public Health Nutrition (Questions 47-52) ---
            // Q47
            [
                'question_text' => 'A 2-year-old child is brought to a nutrition clinic. Physical examination reveals bilateral pitting pedal edema, moon face, sparse reddish hair, and skin lesions. The child\'s Weight-for-Height Z-score (WHZ) is -2 SD. What is the diagnosis?',
                'answer' => 'B) Kwashiorkor',
                'explanation' => 'Bilateral pitting edema is the hallmark clinical sign of Kwashiorkor (protein-predominant severe acute malnutrition), often accompanied by hair changes, moon face, and dermatosis, even if WHZ is not below -3 SD.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Marasmus', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Kwashiorkor', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Marasmic-Kwashiorkor', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Nutritional Rickets', 'is_correct' => 0],
                ]
            ],
            // Q48
            [
                'question_text' => 'What anthropometric metric is used at community level to screen children aged 6 to 59 months for Severe Acute Malnutrition (SAM)?',
                'answer' => 'B) Mid-Upper Arm Circumference (MUAC)',
                'explanation' => 'MUAC is a reliable, color-coded community screening tool for SAM: Red (< 11.5 cm): Severe Acute Malnutrition (SAM); Yellow (11.5 - 12.5 cm): Moderate Acute Malnutrition (MAM); Green (> 12.5 cm): Normal.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Weight-for-Age Z-score (WAZ)', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Mid-Upper Arm Circumference (MUAC)', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Body Mass Index for age', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Height-for-Age Z-score (HAZ)', 'is_correct' => 0],
                ]
            ],
            // Q49
            [
                'question_text' => 'Chronic malnutrition manifesting as low Height-for-Age (<-2 SD) compared to the WHO reference population is classified as:',
                'answer' => 'B) Stunting',
                'explanation' => 'Stunting: Low Height-for-Age (<-2 SD) → Chronic Malnutrition; Wasting: Low Weight-for-Height (<-2 SD) → Acute Malnutrition; Underweight: Low Weight-for-Age (<-2 SD) → Composite measure.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Wasting', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Stunting', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Underweight', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Micronutrient deficiency', 'is_correct' => 0],
                ]
            ],
            // Q50
            [
                'question_text' => 'What vitamin deficiency is the leading cause of preventable childhood blindness and increases vulnerability to severe measles infections?',
                'answer' => 'B) Vitamin A deficiency',
                'explanation' => 'Vitamin A deficiency causes xerophthalmia, night blindness, and corneal ulceration, while compromising epithelial integrity and immune function, increasing measles mortality.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Vitamin D deficiency', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Vitamin A deficiency', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Thiamine (Vitamin B1) deficiency', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Vitamin C deficiency', 'is_correct' => 0],
                ]
            ],
            // Q51
            [
                'question_text' => 'What high-dose Vitamin A capsule supplementation is routinely provided every 6 months to children aged 12 to 59 months in public health campaigns?',
                'answer' => 'C) 200,000 IU',
                'explanation' => 'Standard preventive supplementation: Infants 6–11 months: 100,000 IU (single dose); Children 12–59 months: 200,000 IU every 6 months.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) 50,000 IU', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) 100,000 IU', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) 200,000 IU', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'D) 400,000 IU', 'is_correct' => 0],
                ]
            ],
            // Q52
            [
                'question_text' => 'Severe iodine deficiency during pregnancy and early embryonic development leads to what irreversible neurological condition in offspring?',
                'answer' => 'A) Cretinism',
                'explanation' => 'Iodine deficiency during pregnancy impairs fetal thyroid hormone synthesis, leading to congenital hypothyroidism, irreversible mental retardation, and stunting (Cretinism).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Cretinism', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'B) Pellagra', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Scurvy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Beriberi', 'is_correct' => 0],
                ]
            ],

            // =====================================================
            // Section 3: Health Service Management, Policy & Leadership (17 Items)
            // =====================================================

            // --- Course 7: Health Service Management & Leadership (Questions 53-63) ---
            // Q53
            [
                'question_text' => 'According to Henry Fayol\'s classical management theory, what function involves measuring actual organizational performance against pre-established standards and correcting deviations?',
                'answer' => 'C) Controlling',
                'explanation' => 'Controlling is the management function of monitoring performance, comparing actual results with targets/standards, and taking corrective actions when deviations occur.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Planning', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Organizing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Controlling', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'D) Directing', 'is_correct' => 0],
                ]
            ],
            // Q54
            [
                'question_text' => 'In healthcare logistics, what inventory management technique categorizes pharmaceutical items based on their critical therapeutic importance into Vital (V), Essential (E), and Non-essential (N)?',
                'answer' => 'B) VEN Analysis',
                'explanation' => 'VEN Analysis classifies health commodities by clinical criticality: V (Vital): Life-saving drugs; E (Essential): Effective for common diseases; N (Non-essential): Used for self-limiting conditions.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) ABC Analysis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) VEN Analysis', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) First-In, First-Out (FIFO)', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Economic Order Quantity (EOQ)', 'is_correct' => 0],
                ]
            ],
            // Q55
            [
                'question_text' => 'A hospital CEO adopts a leadership style where team members are allowed complete freedom to make decisions and execute tasks with minimal supervisory oversight. What leadership style is demonstrated?',
                'answer' => 'C) Laissez-faire leadership',
                'explanation' => 'Laissez-faire leadership is a hands-off approach where the leader delegates decision-making authority entirely to subordinates without providing regular guidance or structure.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Autocratic leadership', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Democratic leadership', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Laissez-faire leadership', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'D) Transformational leadership', 'is_correct' => 0],
                ]
            ],
            // Q56
            [
                'question_text' => 'What matrix tool is used during health facility strategic planning to evaluate internal strengths and weaknesses alongside external opportunities and threats?',
                'answer' => 'B) SWOT Analysis',
                'explanation' => 'SWOT Analysis evaluates internal factors (Strengths, Weaknesses) and external factors (Opportunities, Threats) to inform strategic decision-making.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) PESTLE Analysis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) SWOT Analysis', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Fishbone Diagram', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Gantt Chart', 'is_correct' => 0],
                ]
            ],
            // Q57
            [
                'question_text' => 'What principle of primary healthcare (PHC) emphasizes that health services must be geographically, financially, and culturally accessible to all individuals without discrimination?',
                'answer' => 'B) Equitable Distribution / Universal Access',
                'explanation' => 'Equity in healthcare ensures that essential health services are distributed fairly, reaching vulnerable and rural populations without financial or geographical barriers.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Intersectoral Collaboration', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Equitable Distribution / Universal Access', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Appropriate Technology', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Decentralization', 'is_correct' => 0],
                ]
            ],
            // Q58
            [
                'question_text' => 'A Health Center Director notices a high rate of medical errors in the outpatient department. To identify the root causes, the team constructs a cause-and-effect diagram categorizing potential causes into People, Processes, Equipment, and Environment. What is this tool called?',
                'answer' => 'B) Fishbone (Ishikawa) Diagram',
                'explanation' => 'The Fishbone (Ishikawa) diagram is a Quality Improvement tool used to systematically map out potential underlying causes of a specific problem or outcome.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Pareto Chart', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Fishbone (Ishikawa) Diagram', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Control Chart', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Flowchart', 'is_correct' => 0],
                ]
            ],
            // Q59
            [
                'question_text' => 'In health facility supply chain management, what rule specifies that pharmaceuticals with the earliest expiration dates should be issued first, regardless of when they arrived in stock?',
                'answer' => 'B) First-Expired, First-Out (FEFO)',
                'explanation' => 'FEFO (First-Expired, First-Out) ensures that items closer to their expiration dates are distributed before items with longer shelf lives, minimizing stock expiration losses.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) First-In, First-Out (FIFO)', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) First-Expired, First-Out (FEFO)', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Last-In, First-Out (LIFO)', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Just-In-Time (JIT)', 'is_correct' => 0],
                ]
            ],
            // Q60
            [
                'question_text' => 'In human resource management, what document details the specific duties, responsibilities, reporting lines, and working conditions associated with a specific job position?',
                'answer' => 'B) Job Description',
                'explanation' => 'A Job Description outlines the roles, key responsibilities, and operational scope of a position, whereas a Job Specification details the qualifications and skills required of the candidate.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Job Specification', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Job Description', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Performance Appraisal Framework', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Organizational Chart', 'is_correct' => 0],
                ]
            ],
            // Q61
            [
                'question_text' => 'What planning tool uses horizontal bars to visually depict project schedules, task dependencies, and deadlines over time?',
                'answer' => 'A) Gantt Chart',
                'explanation' => 'A Gantt chart is a project planning visual tool that illustrates project activities scheduled against a timeline.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Gantt Chart', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'B) Scatter Plot', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Histogram', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Logic Model', 'is_correct' => 0],
                ]
            ],
            // Q62
            [
                'question_text' => 'In healthcare quality improvement, what does the "Structure" component of Donabedian\'s Quality Assessment Framework evaluate?',
                'answer' => 'B) Facilities, equipment, staffing levels, and organizational policies',
                'explanation' => 'Donabedian\'s Model evaluates quality across three domains: Structure: Physical and organizational resources (facilities, staff, equipment); Process: Clinical actions and care delivery; Outcome: Patient health results and satisfaction.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Diagnostic procedures performed by clinicians', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Facilities, equipment, staffing levels, and organizational policies', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Patient health outcomes and satisfaction rates', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Infection cure rates', 'is_correct' => 0],
                ]
            ],
            // Q63
            [
                'question_text' => 'What is the primary purpose of conducting a Health Needs Assessment (HNA) in a district prior to launching a health intervention?',
                'answer' => 'B) To systematically identify baseline health status, service gaps, and priorities of the target population',
                'explanation' => 'A Health Needs Assessment identifies priority health problems, available resources, and gaps in healthcare delivery within a community to allocate resources effectively.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) To audit clinical financial expenditures', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) To systematically identify baseline health status, service gaps, and priorities of the target population', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) To discipline underperforming staff members', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) To construct new clinic infrastructure', 'is_correct' => 0],
                ]
            ],

            // --- Course 8: Health Economics & Policy (Questions 64-69) ---
            // Q64
            [
                'question_text' => 'Which economic evaluation method measures health outcomes in Quality-Adjusted Life Years (QALYs) or Disability-Adjusted Life Years (DALYs) to compare different health interventions?',
                'answer' => 'C) Cost-Utility Analysis (CUA)',
                'explanation' => 'Cost-Utility Analysis (CUA) measures health outcomes using preference-based metrics such as QALYs or DALYs, allowing comparison across disparate health interventions (e.g., orthopedic surgery vs. cancer chemotherapy).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Cost-Benefit Analysis (CBA)', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Cost-Effectiveness Analysis (CEA)', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Cost-Utility Analysis (CUA)', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'D) Cost-Minimization Analysis (CMA)', 'is_correct' => 0],
                ]
            ],
            // Q65
            [
                'question_text' => 'What term describes a scenario where an individual with health insurance engages in riskier behavior because the financial cost of illness is covered by the insurer?',
                'answer' => 'B) Moral Hazard',
                'explanation' => 'Moral hazard occurs when insurance coverage reduces an individual\'s incentive to avoid health risks or leads to overutilization of healthcare services because they do not pay the full direct cost.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Adverse Selection', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Moral Hazard', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Risk Pooling', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Out-of-pocket expenditure', 'is_correct' => 0],
                ]
            ],
            // Q66
            [
                'question_text' => 'What health financing mechanism pools financial risk across a population to protect households from catastrophic health expenditures?',
                'answer' => 'B) Community-Based Health Insurance (CBHI) / Social Health Insurance',
                'explanation' => 'Pre-payment and risk-pooling mechanisms like CBHI spread the financial risk of illness across a broad population, protecting individuals from impoverishing out-of-pocket medical costs.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Fee-for-service payment', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Community-Based Health Insurance (CBHI) / Social Health Insurance', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Out-of-Pocket Payment (OOP)', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) User fees', 'is_correct' => 0],
                ]
            ],
            // Q67
            [
                'question_text' => 'In economic terms, what is "Opportunity Cost"?',
                'answer' => 'B) The value of the next best alternative forgone when a decision is made',
                'explanation' => 'Opportunity cost represents the benefits lost or forgone from the next best alternative option when resources are allocated to a chosen activity.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Total monetary expenditure required to build a health center', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) The value of the next best alternative forgone when a decision is made', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) The marginal cost of treating one additional patient', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) The direct operational overhead cost of a program', 'is_correct' => 0],
                ]
            ],
            // Q68
            [
                'question_text' => 'High reliance on direct Out-of-Pocket (OOP) payments at the point of care leads to which major healthcare system flaw?',
                'answer' => 'B) Financial barrier to care and catastrophic health expenditure driving families into poverty',
                'explanation' => 'Direct out-of-pocket payments create major financial barriers to care access, forcing poor households into medical debt and catastrophic health poverty.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Efficient resource allocation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Financial barrier to care and catastrophic health expenditure driving families into poverty', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Over-regulation of pharmaceutical supplies', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Elimination of moral hazard', 'is_correct' => 0],
                ]
            ],
            // Q69
            [
                'question_text' => 'According to Walt and Gilson\'s Health Policy Triangle framework, what four interrelated dimensions must be analyzed when evaluating health policy?',
                'answer' => 'B) Context, Process, Content, and Actors',
                'explanation' => 'The Health Policy Triangle framework analyzes four core dimensions: Context (systemic factors driving policy), Process (how policy is initiated, formulated, and implemented), Content (substance of the policy), Actors (individuals and organizations involved).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Cost, Quality, Access, and Satisfaction', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Context, Process, Content, and Actors', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Structure, Process, Outcome, and Impact', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Input, Activity, Output, and Outcome', 'is_correct' => 0],
                ]
            ],

            // =====================================================
            // Section 4: Environmental & Occupational Health (17 Items)
            // =====================================================

            // --- Course 9: Environmental Health & Hygiene (Questions 70-80) ---
            // Q70
            [
                'question_text' => 'What water treatment process primarily removes suspended colloidal particles and turbidity by adding chemical coagulants like Aluminum Sulfate (Alum)?',
                'answer' => 'B) Coagulation and Flocculation',
                'explanation' => 'Chemical coagulants neutralize negative charges on suspended particles, allowing them to clump together into larger "flocs" (flocculation) that readily settle out during sedimentation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Sedimentation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Coagulation and Flocculation', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Filtration', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Chlorination', 'is_correct' => 0],
                ]
            ],
            // Q71
            [
                'question_text' => 'In emergency settings, what minimum concentration of Free Residual Chlorine (FRC) should be maintained in drinking water at the point of delivery to ensure adequate microbiological protection?',
                'answer' => 'B) 0.2 to 0.5 mg/L',
                'explanation' => 'WHO guidelines recommend maintaining a Free Residual Chlorine level of 0.2 - 0.5 mg/L at points of delivery in emergency settings to prevent microbial recontamination.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) 0.1 mg/L', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) 0.2 to 0.5 mg/L', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) 2.0 mg/L', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) 5.0 mg/L', 'is_correct' => 0],
                ]
            ],
            // Q72
            [
                'question_text' => 'What disease vector breeds primarily in clean, artificial water collections (e.g., discarded tires, water storage drums) near human habitations?',
                'answer' => 'B) Aedes mosquito',
                'explanation' => 'Aedes mosquitoes (vectors for Dengue, Chikungunya, Zika, and Yellow Fever) breed preferentially in artificial containers containing clean standing water around domestic settings.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Anopheles mosquito', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Aedes mosquito', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Culex mosquito', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Simulium blackfly', 'is_correct' => 0],
                ]
            ],
            // Q73
            [
                'question_text' => 'What solid waste disposal method involves controlled high-temperature combustion of hazardous medical waste (e.g., anatomical waste, contaminated sharps) to produce ash and gases?',
                'answer' => 'C) Incineration',
                'explanation' => 'Incineration uses high temperatures (> 850 - 1100 °C) to destroy pathogens and transform hazardous healthcare waste into biologically inert ash.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Sanitary Landfill', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Composting', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Incineration', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'D) Open dumping', 'is_correct' => 0],
                ]
            ],
            // Q74
            [
                'question_text' => 'Which indicator organism is routinely tested in water quality surveillance to confirm fecal contamination?',
                'answer' => 'A) Escherichia coli (E. coli)',
                'explanation' => 'Escherichia coli is the standard biological indicator of fecal contamination because it resides exclusively in the intestines of warm-blooded animals and its presence signals potential enteric pathogens.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Escherichia coli (E. coli)', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'B) Streptococcus pneumoniae', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Giardia lamblia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Salmonella enterica', 'is_correct' => 0],
                ]
            ],
            // Q75
            [
                'question_text' => 'What environmental health hazard is associated with long-term consumption of drinking water containing elevated fluoride levels (> 1.5 mg/L)?',
                'answer' => 'B) Dental and Skeletal Fluorosis',
                'explanation' => 'Chronic exposure to fluoride concentrations above WHO limits (> 1.5 mg/L) leads to dental fluorosis (mottled enamel) and crippling skeletal fluorosis.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Goiter', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Dental and Skeletal Fluorosis', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Methemoglobinemia ("Blue Baby Syndrome")', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Arsenicosis', 'is_correct' => 0],
                ]
            ],
            // Q76
            [
                'question_text' => 'What latrine design incorporates a vertical vent pipe fitted with a fly-proof mesh screen at the top to eliminate odors and control fly breeding?',
                'answer' => 'B) Ventilated Improved Pit (VIP) Latrine',
                'explanation' => 'The VIP latrine uses a vertical vent pipe with a fly screen to draw air through the pit, removing smells and trapping emerging flies against the mesh screen.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Simple Pit Latrine', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Ventilated Improved Pit (VIP) Latrine', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Pour-flush Latrine', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Eco-Sanitation Latrine', 'is_correct' => 0],
                ]
            ],
            // Q77
            [
                'question_text' => 'What condition in infants results from drinking water contaminated with high nitrate levels (NO3⁻)?',
                'answer' => 'B) Methemoglobinemia ("Blue Baby Syndrome")',
                'explanation' => 'High nitrate levels in water are converted to nitrites in the infant gut, oxidizing hemoglobin to methemoglobin, which cannot bind oxygen effectively, resulting in infant cyanosis (Blue Baby Syndrome).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Fluorosis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Methemoglobinemia ("Blue Baby Syndrome")', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Lead poisoning', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Microcytic anemia', 'is_correct' => 0],
                ]
            ],
            // Q78
            [
                'question_text' => 'Under the hierarchy of medical waste segregation, what color-coded container is internationally designated for collecting contaminated non-sharp healthcare waste (e.g., blood-soaked gauze, dressing tissues)?',
                'answer' => 'A) Yellow bag/container',
                'explanation' => 'Standard healthcare waste segregation colors: Yellow: Infectious non-sharp waste; Yellow Puncture-proof Box: Sharps (needles, scalpels); Black: General domestic/non-hazardous waste.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Yellow bag/container', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'B) Black bag/container', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Yellow puncture-proof box', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Blue bag/container', 'is_correct' => 0],
                ]
            ],
            // Q79
            [
                'question_text' => 'What biological phenomenon occurs when non-biodegradable synthetic pesticides (e.g., Organochlorines like DDT) accumulate in progressively higher concentrations up the food chain?',
                'answer' => 'B) Biomagnification / Bioaccumulation',
                'explanation' => 'Biomagnification is the increasing concentration of persistent, fat-soluble toxic chemicals in tissues of organisms at higher trophic levels in a food chain.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Eutrophication', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Biomagnification / Bioaccumulation', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Salinization', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Oxidation', 'is_correct' => 0],
                ]
            ],
            // Q80
            [
                'question_text' => 'What process occurs when excess agricultural nitrogen and phosphorus run off into surface water bodies, causing algae blooms and oxygen depletion?',
                'answer' => 'B) Eutrophication',
                'explanation' => 'Eutrophication is nutrient enrichment (nitrogen/phosphorus) of aquatic ecosystems, causing excessive algal growth ("blooms") that depletes dissolved oxygen when algae die and decompose.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Biomagnification', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Eutrophication', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Acidification', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Thermal inversion', 'is_correct' => 0],
                ]
            ],

            // --- Course 10: Occupational Health & Safety (Questions 81-86) ---
            // Q81
            [
                'question_text' => 'According to the Hierarchy of Hazard Controls in occupational safety, what is the most effective intervention to protect workers from a toxic workplace hazard?',
                'answer' => 'D) Elimination of the hazard',
                'explanation' => 'Hierarchy of Controls (from most to least effective): Elimination (physically remove hazard), Substitution (replace hazard), Engineering controls (isolate people from hazard), Administrative controls (change work practices), PPE (protect worker with equipment).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Administrative controls (shift rotation)', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Provision of Personal Protective Equipment (PPE)', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Engineering controls (ventilation systems)', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Elimination of the hazard', 'is_correct' => 1],
                ]
            ],
            // Q82
            [
                'question_text' => 'A worker in a textile factory presenting with progressive dyspnea and chronic dry cough is found to have occupational lung disease caused by long-term inhalation of cotton dust. What is this specific pneumoconiosis called?',
                'answer' => 'B) Byssinosis',
                'explanation' => 'Byssinosis: Inhalation of cotton, flax, or hemp dust; Silicosis: Inhalation of silica dust (mining/quarrying); Asbestosis: Inhalation of asbestos fibers; Anthracosis: Inhalation of coal dust.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Silicosis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Byssinosis', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Asbestosis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Anthracosis', 'is_correct' => 0],
                ]
            ],
            // Q83
            [
                'question_text' => 'What category of occupational hazard includes ergonomic risk factors such as repetitive movements, poor posture, and improper manual heavy lifting?',
                'answer' => 'B) Ergonomic / Mechanical hazards',
                'explanation' => 'Ergonomic hazards arise from improper workplace physical design, awkward postures, repetitive motions, and heavy manual lifting, causing musculoskeletal disorders.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Chemical hazards', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Ergonomic / Mechanical hazards', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Biological hazards', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Psychosocial hazards', 'is_correct' => 0],
                ]
            ],
            // Q84
            [
                'question_text' => 'A healthcare provider suffers an accidental needle-stick injury while drawing blood from an HIV-positive patient. What is the recommended timeframe to initiate Post-Exposure Prophylaxis (PEP) for optimal efficacy?',
                'answer' => 'A) Within 2 hours, and no later than 72 hours post-exposure',
                'explanation' => 'Antiretroviral PEP should be started as soon as possible—ideally within 2 hours and no later than 72 hours following potential HIV exposure—and continued for 28 days.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Within 2 hours, and no later than 72 hours post-exposure', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'B) Between 72 hours and 7 days', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) After baseline HIV testing results return in 2 weeks', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) PEP is not indicated for percutaneous injuries', 'is_correct' => 0],
                ]
            ],
            // Q85
            [
                'question_text' => 'What sound intensity threshold (dB) over an 8-hour workday exposure is established as the maximum occupational noise limit to prevent Noise-Induced Hearing Loss (NIHL)?',
                'answer' => 'B) 85 dB',
                'explanation' => 'Occupational health standards specify an 8-hour Time-Weighted Average (TWA) noise exposure limit of 85 dBA. Continuous exposure above 85 dBA without hearing protection risks irreversible NIHL.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) 65 dB', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) 85 dB', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) 110 dB', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) 140 dB', 'is_correct' => 0],
                ]
            ],
            // Q86
            [
                'question_text' => 'A nurse working night shifts experiences chronic fatigue, insomnia, decreased job performance, and clinical burnout. Under what occupational hazard category is this classified?',
                'answer' => 'B) Psychosocial hazard',
                'explanation' => 'Psychosocial hazards relate to work organization, excessive workload, shift work, lack of support, and workplace stress, manifesting as burnout, fatigue, and mental health disorders.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Physical hazard', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Psychosocial hazard', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Chemical hazard', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Ergonomic hazard', 'is_correct' => 0],
                ]
            ],

            // =====================================================
            // Section 5: Health Promotion, Behavioral Sciences & Biostatistics (14 Items)
            // =====================================================

            // --- Course 11: Health Promotion & Behavioral Sciences (Questions 87-93) ---
            // Q87
            [
                'question_text' => 'According to the Health Belief Model (HBM), an individual\'s decision to adopt a preventive health behavior is strongly driven by their perception of personal vulnerability to a condition. What construct does this represent?',
                'answer' => 'B) Perceived Susceptibility',
                'explanation' => 'Perceived Susceptibility refers to an individual\'s subjective assessment of their personal risk of developing a health condition.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Perceived Benefits', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Perceived Susceptibility', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Perceived Severity', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Perceived Barriers', 'is_correct' => 0],
                ]
            ],
            // Q88
            [
                'question_text' => 'In the Transtheoretical Model (Stages of Change), an individual who recognizes their high-salt diet is unhealthy and intends to start a low-sodium diet within the next 30 days is in which stage?',
                'answer' => 'C) Preparation',
                'explanation' => 'Stages of Change: Precontemplation: No intention to act within 6 months; Contemplation: Intends to act within 6 months; Preparation: Intends to act within the next 30 days and taking small steps; Action: Changed behavior for < 6 months; Maintenance: Changed behavior for > 6 months.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Precontemplation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Contemplation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Preparation', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'D) Action', 'is_correct' => 0],
                ]
            ],
            // Q89
            [
                'question_text' => 'What strategic component of the Ottawa Charter for Health Promotion focuses on strengthening community ownership and empowering citizens to set priorities and implement actions?',
                'answer' => 'C) Strengthening Community Action',
                'explanation' => 'The five priority action areas of the Ottawa Charter are: Build Healthy Public Policy; Create Supportive Environments; Strengthen Community Action (empower communities); Develop Personal Skills; Reorient Health Services.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Building Healthy Public Policy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Creating Supportive Environments', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Strengthening Community Action', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'D) Reorienting Health Services', 'is_correct' => 0],
                ]
            ],
            // Q90
            [
                'question_text' => 'A public health educator uses localized stories, interactive drama, and peer group discussions to promote contraceptive adoption in a conservative rural community. What behavioral strategy is being employed?',
                'answer' => 'B) Social and Behavior Change Communication (SBCC)',
                'explanation' => 'SBCC uses tailored, interactive communication channels and social systems to address personal, interpersonal, and societal norms driving health behaviors.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Information, Education, and Communication (IEC)', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Social and Behavior Change Communication (SBCC)', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Social marketing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Health coercion', 'is_correct' => 0],
                ]
            ],
            // Q91
            [
                'question_text' => 'In Bandura\'s Social Cognitive Theory, what term defines an individual\'s belief in their capability to execute behaviors necessary to produce specific performance attainments?',
                'answer' => 'B) Self-Efficacy',
                'explanation' => 'Self-efficacy is an individual\'s belief in their capability to perform specific behaviors required to achieve desired health outcomes.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Locus of Control', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Self-Efficacy', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Outcome Expectancy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Reciprocal Determinism', 'is_correct' => 0],
                ]
            ],
            // Q92
            [
                'question_text' => 'What strategy is being used when a public health department collaborates with the ministry of education to mandate physical education in schools and restrict sugary snack sales on school grounds?',
                'answer' => 'B) Building Healthy Public Policy / Intersectoral Action',
                'explanation' => 'Formulating policies across non-health sectors (education, agriculture) to promote population health reflects Intersectoral Action and Healthy Public Policy.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Reorienting health services', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Building Healthy Public Policy / Intersectoral Action', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Individual clinical management', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Tertiary prevention', 'is_correct' => 0],
                ]
            ],
            // Q93
            [
                'question_text' => 'What is the primary limitation of traditional Information, Education, and Communication (IEC) approaches when attempting to change long-term health habits?',
                'answer' => 'B) Providing knowledge alone often fails to translate into behavior change without addressing underlying social, economic, and environmental context.',
                'explanation' => 'Traditional IEC focuses heavily on passive knowledge dissemination, assuming information automatically leads to action, often ignoring structural, social, and emotional barriers.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) IEC is too expensive to implement.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Providing knowledge alone often fails to translate into behavior change without addressing underlying social, economic, and environmental context.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) IEC cannot be used in rural areas.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) IEC relies on digital channels.', 'is_correct' => 0],
                ]
            ],

            // --- Course 12: Biostatistics & Public Health Research (Questions 94-100) ---
            // Q94
            [
                'question_text' => 'A research sample has a heavily skewed distribution of medical expenditure data with extreme outliers. What is the most appropriate measure of central tendency to report?',
                'answer' => 'B) Median',
                'explanation' => 'The Median is robust to extreme outliers and skewed data, making it the preferred measure of central tendency for non-symmetrically distributed numerical variables.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Arithmetic Mean', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Median', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Mode', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Geometric Mean', 'is_correct' => 0],
                ]
            ],
            // Q95
            [
                'question_text' => 'In hypothesis testing, what occurs when a researcher rejects a true null hypothesis (H₀)?',
                'answer' => 'A) Type I Error (α)',
                'explanation' => 'Type I Error (α): Rejecting a true null hypothesis (False Positive). Type II Error (β): Failing to reject a false null hypothesis (False Negative).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Type I Error (α)', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'B) Type II Error (β)', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) High Statistical Power (1 - β)', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Correct Decision', 'is_correct' => 0],
                ]
            ],
            // Q96
            [
                'question_text' => 'A biostatistician wants to compare the mean blood pressure levels among three independent patient groups (Group A: Low dose drug, Group B: High dose drug, Group C: Placebo). Which statistical test is most appropriate?',
                'answer' => 'C) One-Way Analysis of Variance (ANOVA)',
                'explanation' => 'One-Way ANOVA compares the means of three or more independent continuous groups. (An independent t-test compares only two groups).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Student\'s paired t-test', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Independent samples t-test', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) One-Way Analysis of Variance (ANOVA)', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'D) Chi-Square test', 'is_correct' => 0],
                ]
            ],
            // Q97
            [
                'question_text' => 'What probability sampling technique involves dividing a population into mutually exclusive subgroups based on an attribute (e.g., urban vs. rural residence) and then taking a random sample from each subgroup?',
                'answer' => 'B) Stratified Random Sampling',
                'explanation' => 'Stratified Random Sampling divides the target population into distinct strata (subgroups) and draws random samples proportional to stratum sizes to ensure representation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Simple Random Sampling', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Stratified Random Sampling', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Systematic Sampling', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Cluster Sampling', 'is_correct' => 0],
                ]
            ],
            // Q98
            [
                'question_text' => 'What statistical test evaluates the association between two categorical variables (e.g., smoking status [Yes/No] and Lung Cancer status [Yes/No])?',
                'answer' => 'B) Chi-Square (χ²) Test of Independence',
                'explanation' => 'The Chi-Square (χ²) test of independence evaluates whether a statistically significant association exists between two categorical variables.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Pearson Correlation Coefficient', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) Chi-Square (χ²) Test of Independence', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) Paired t-test', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) Simple Linear Regression', 'is_correct' => 0],
                ]
            ],
            // Q99
            [
                'question_text' => 'A trial reports that a new drug reduces mortality with a p-value of 0.02. What does this p-value represent?',
                'answer' => 'B) The probability of observing a result as extreme as or more extreme than the observed data, assuming the null hypothesis is true, is 2%.',
                'explanation' => 'A p-value is the probability of obtaining test results at least as extreme as the results observed, assuming that the null hypothesis (H₀) is true.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) The probability that the drug is effective is 2%.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B) The probability of observing a result as extreme as or more extreme than the observed data, assuming the null hypothesis is true, is 2%.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C) The treatment is effective in 98% of patients.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) The Type II error rate is 2%.', 'is_correct' => 0],
                ]
            ],
            // Q100
            [
                'question_text' => 'A research study measures the linear correlation between salt intake (g/day) and systolic blood pressure (mmHg), obtaining a Pearson correlation coefficient of r = +0.85. How should this correlation be interpreted?',
                'answer' => 'A) Strong positive linear relationship between salt intake and systolic blood pressure',
                'explanation' => 'Pearson\'s correlation coefficient (r) ranges from -1.0 to +1.0. An r = +0.85 indicates a strong positive linear relationship (as salt intake increases, systolic blood pressure increases).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A) Strong positive linear relationship between salt intake and systolic blood pressure', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'B) Weak positive linear relationship', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C) Strong negative linear relationship', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D) No linear relationship', 'is_correct' => 0],
                ]
            ],
        ];

        // Insert all questions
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

            if (!$questionId) {
                $this->command->error("Failed to insert question: " . $q['question_text']);
                continue;
            }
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
        $this->command->info('B.Sc. Public Health Officer National Exit Examination created with ' . count($questions) . ' questions.');
    }
}

