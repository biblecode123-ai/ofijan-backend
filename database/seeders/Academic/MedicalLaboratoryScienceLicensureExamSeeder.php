<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicalLaboratoryScienceLicensureExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10102;
        $courseId = 1003;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id') ?? 2;
        $labDeptId = DB::table('departments')->where('topic_name', 'Medical Laboratory')->whereNull('deleted_at')->value('id');

        if (!$labDeptId) {
            $this->command->error('Medical Laboratory department not found!');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            'id' => $courseId,
            'code' => 'MLS-502',
            'name' => 'Medical Laboratory Science Licensure Exam Preparation (2021)',
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('course_department')->insertOrIgnore([
            'course_id' => $courseId,
            'department_id' => $labDeptId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('Created/verified course: Medical Laboratory Science Licensure Exam Preparation (MLS-502).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Medical Laboratory Science Licensure Examination (Nehase 2013/August 2021)',
            'description' => 'Ethiopian Health Professionals Licensure Examination - Medical Laboratory Science, Nehase 2013/August 2021, Booklet 11, Subject Code 021. 100-item MCQ (50 fully recovered from scanned source).',
            'category_id' => $categoryId,
            'department_id' => $labDeptId,
            'course_id' => $courseId,
            'total_time' => 150,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('question_options')->whereIn('question_id', $questionIds)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();
        DB::table('exam_questions')->where('exam_id', $examId)->delete();

        $questions = [
            [
                'question_text' => 'Why does the technologist NOT add an accelerator during the direct bilirubin test?',
                'answer' => 'A. The direct bilirubin reacts with bilirubin reagent rapidly',
                'explanation' => 'Direct (conjugated) bilirubin is water-soluble and reacts directly and rapidly with the diazo reagent without needing an accelerator; an accelerator is only needed for the total bilirubin reaction.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The direct bilirubin reacts with bilirubin reagent rapidly', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The bilirubin reagent directly interacts with direct bilirubin', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The direct bilirubin test kit contains an accelerator solution', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The yellow color icterus sample does not affect direct bilirubin test', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A laboratory technologist collected a blood specimen from a 35-year-old female patient at a peripheral laboratory. The specimen was collected for glucose measurement and there is no instrument used for measuring glucose at that laboratory. Therefore, the specimen should be preserved and transported to the central laboratory. What is the best preservative of the specimen for this case?',
                'answer' => 'D. Fluoride',
                'explanation' => 'Sodium fluoride inhibits glycolysis, preventing a decrease in glucose concentration during transport to the central laboratory.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'EDTA', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Citrate', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Oxalate', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fluoride', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A laboratory technologist stored a blood specimen intended for glucose measurement for several hours at room temperature prior to analysis. What will happen to the glucose concentration of the specimen?',
                'answer' => 'A. Decrease glucose level due to glycolysis at room temperature',
                'explanation' => 'Without a glycolysis inhibitor, red blood cells continue to consume glucose at room temperature, and glycolysis causes the measured glucose level to fall.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Decrease glucose level due to glycolysis at room temperature', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increase glucose level due to gluconeogenesis at room temperature', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Decrease glucose level due to glycogen synthesis at room temperature', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increase glucose level due to glycogenolysis at room temperature', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A laboratory technologist performed a creatinine measurement using a spectrophotometric method. The reaction was stable and an absorbance of 0.2 was recorded from 0.1 mg/dl of standard creatinine solution. Another unknown sample was measured and an absorbance of 0.3 was recorded. What was the concentration of creatinine in the unknown sample?',
                'answer' => 'C. 0.15 mg/dL',
                'explanation' => 'By the absorbance ratio (Beer-Lambert law): concentration = 0.1 x (0.3 / 0.2) = 0.15 mg/dl.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '0.1 mg/dL', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '0.06 mg/dL', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '0.15 mg/dL', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '0.21 mg/dL', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A laboratory technologist working in a clinical chemistry laboratory collected a blood specimen from a 78-year-old female patient for glucose measurement using the glucose oxidase test method. The technologist used an accelerator in the procedure to shorten the reaction time. What was the role of the accelerator?',
                'answer' => 'D. Accelerate the reaction by converting alpha-D glucose to beta-D glucose',
                'explanation' => 'Glucose oxidase is specific for beta-D-glucose; the accelerator (mutarotase) converts the alpha anomer to beta-D-glucose to speed up the reaction.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Accelerate the reaction by converting alpha-L glucose to beta-L glucose', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Accelerate the reaction by converting beta-L glucose to alpha-L glucose', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Accelerate the reaction by converting beta-D glucose to alpha-D glucose', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Accelerate the reaction by converting alpha-D glucose to beta-D glucose', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 25-year-old man with confirmed hyperlipidemia brought a request paper to the central laboratory to check his blood LDL cholesterol (LDL-C) level. The technologist collected a blood specimen and measured LDL-C level directly using Biosystem reagents. What method was used by the technologist?',
                'answer' => 'D. By masking other cholesterols using polyclonal antibody',
                'explanation' => 'Direct homogeneous LDL-C methods, such as the Biosystem reagent, measure LDL-C without precipitation by masking non-LDL cholesterol fractions with polyclonal antibodies.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'By an empirical Friedewald method', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'By ultracentrifugation to mask other cholesterols', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'By precipitation of other cholesterol using polyanion', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'By masking other cholesterols using polyclonal antibody', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 72-year-old male patient brought a request paper for lipid profile tests to the laboratory. The results of the lipid profile tests showed high total cholesterol, low HDL cholesterol and high LDL cholesterol. What is the most likely underlying disease of the patient?',
                'answer' => 'C. Cardiovascular disease',
                'explanation' => 'Dyslipidemia with high total and LDL cholesterol and low HDL cholesterol is a major risk factor for cardiovascular disease.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Renal disease', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Pulmonary disease', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cardiovascular disease', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Gastro intestinal disease', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A physician physically diagnosed a 45-year-old male patient with azotemia and sent a blood sample for laboratory assessment. The technologist analyzed the specimen for renal function tests and recorded 90 mg/dl urea and 1.20 mg/dl creatinine. Calculate the blood urea nitrogen to creatinine ratio.',
                'answer' => 'B. 35.04',
                'explanation' => 'BUN = urea / 2.14 = 90 / 2.14 = 42.06 mg/dl; BUN:creatinine = 42.06 / 1.20 = 35.04.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '13.50', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '35.04', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '70.46', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '75.00', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 41-year-old male patient with a history of tachycardia, hypertension and diabetes mellitus was admitted to a hospital. The technologist analyzed the specimens and reported the following results: high AST, high LDH, high CK-MB isoenzyme, high urea, high creatinine in serum and few WBC and RBC in urine. What is the most likely condition that could cause the above alterations?',
                'answer' => 'C. Pre-renal acute kidney injury',
                'explanation' => 'Elevated urea and creatinine with only a few cells in urine plus cardiac enzyme elevation indicate reduced renal perfusion, a pre-renal cause of acute kidney injury.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Renal acute kidney injury', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Intrinsic acute kidney injury', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pre-renal acute kidney injury', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Post-renal acute kidney injury', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 30-year-old female patient came to the laboratory for thyroid function tests. The serum sample was analyzed using the chemiluminescence principle. Her laboratory finding showed high free T4 and T3, and low TSH. The thyroid stimulating immunoglobulins (TSIs) and TSH receptor antibodies were also positive. What disease causes the above alterations?',
                'answer' => 'A. Graves disease',
                'explanation' => 'Graves disease is an autoimmune disorder in which thyroid-stimulating immunoglobulins cause hyperthyroidism, with high free T3 and T4 and low TSH.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Graves disease', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Postpartum thyroiditis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hashimoto thyroiditis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Iodine deficiency disease', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 26-year-old woman with a history of breast mass, breast pain and skin discoloration was referred to a regional laboratory for a CA 15-3 tumor marker test. Her laboratory result showed a low level of CA 15-3 in serum. What condition is associated with the above result?',
                'answer' => 'B. Benign breast tumor',
                'explanation' => 'A low CA 15-3 level is expected in benign breast conditions; markedly elevated levels are associated with malignant breast tumors.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Malignant tumor', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Benign breast tumor', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Free from breast cancer', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Last stage breast cancer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Total protein determination is performed by the Kjeldahl method. The amount of which element is measured by this method?',
                'answer' => 'C. Nitrogen',
                'explanation' => 'The Kjeldahl method measures the nitrogen content of a sample, from which protein concentration is calculated.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Carbon', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Hydrogen', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Nitrogen', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Sulfur', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A technologist performed an Alanine transaminase (ALT) measurement based on a coupled reaction in which Pyruvate + NADH + H is converted to Lactate + NAD+ by Lactate dehydrogenase (LD), and the change in absorbance due to oxidation of NADH to NAD was read at 340 nm. What does the technologist understand from the above reaction?',
                'answer' => 'A. LD is incorporated in the reagent test kit',
                'explanation' => 'The indicator reaction uses LD and NADH supplied in the reagent kit; ALT only generates pyruvate from alanine and alpha-ketoglutarate.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'LD is incorporated in the reagent test kit', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'ALT is incorporated in the reagent test kit', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pyruvate is incorporated in the reagent test kit', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'NADH is incorporated in the reagent test kit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A laboratory technologist received a CSF sample of a 33-year-old female patient for a potassium electrolyte test and measured the CSF potassium level. What is the estimated value of CSF potassium level compared to plasma potassium level?',
                'answer' => 'A. CSF and plasma potassium values are the same',
                'explanation' => 'Potassium distributes in near equilibrium across the blood-brain barrier, so CSF potassium approximates plasma potassium levels.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'CSF and plasma potassium values are the same', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'CSF potassium is 70% of plasma potassium', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'CSF potassium is 20% of plasma potassium', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'CSF potassium is 50% of plasma potassium', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A technologist requested a creatinine clearance test on a patient and instructed the patient to collect a 24-hour urine specimen. What was the best blood specimen collection time for creatinine determination?',
                'answer' => 'B. Just after 24 hours urine collection',
                'explanation' => 'Serum creatinine for creatinine clearance should be collected at the completion of the 24-hour urine collection so that both reflect the same clearance period.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Before 24 hours urine collection', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Just after 24 hours urine collection', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'In 4 hours of 24 hour urine collection', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'In 2 hours of 24 hour urine collection', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A technologist working at a district laboratory received a semen specimen of a 45-year-old male patient. The specimen was still clotted and the sperm cell motility was abnormally decreased. Which procedure was missed by the technologist?',
                'answer' => 'D. Liquefaction',
                'explanation' => 'Semen normally liquefies within 15-30 minutes after collection; failure to liquefy results in a clotted sample and reduced sperm motility.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Mixing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Centrifugation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Smearing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Liquefaction', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'During serum protein electrophoresis, the separated substances start to diffuse after the run. What should the technologist do to prevent this diffusion?',
                'answer' => 'A. Fixation',
                'explanation' => 'Fixation precipitates and immobilizes the separated protein fractions, preventing diffusion before staining.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fixation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Change buffer', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Change electric current', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Change support medium', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Tuberculosis lymphadenitis is suspected in an eight-year-old female patient and a fine needle aspirate (FNA) sample is sent for acid-fast staining (AFS). What will the microscopy result look like?',
                'answer' => 'A. Red rod bacteria with blue background',
                'explanation' => 'Acid-fast bacilli stain red with carbol fuchsin and appear as red rods against a blue background from the methylene blue counterstain.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Red rod bacteria with blue background', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Blue rod bacteria with red background', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Red cocci bacteria with blue background', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Blue cocci bacteria with red background', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the Gram staining procedure, which reagent is used as the primary stain?',
                'answer' => 'C. Crystal violet',
                'explanation' => 'Crystal violet is the primary stain in the Gram stain; Lugol iodine (mordant), acetone-alcohol (decolorizer) and safranin (counterstain) follow it.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Acetone-alcohol', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Lugol iodine', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Crystal violet', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Safranin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which sterilization method works by steam under pressure?',
                'answer' => 'A. Autoclaving',
                'explanation' => 'Autoclaving uses saturated steam under pressure at 121 C for 15 minutes or more to kill all microorganisms and spores.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Autoclaving', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Boiling', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Filtration', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Steaming', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A wound abscess specimen was inoculated onto mannitol salt agar, MacConkey agar and blood agar. On Gram staining from mannitol salt agar, gram positive cocci in clusters of grapes were observed. What is the next appropriate test to be performed to confirm that they are Staphylococci?',
                'answer' => 'B. Coagulase',
                'explanation' => 'Gram positive cocci in clusters on mannitol salt agar are presumptively staphylococci; the coagulase test confirms Staphylococcus aureus.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Catalase', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Coagulase', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'DNase', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hyaluronidase', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A technologist planned to perform an antimicrobial susceptibility test using the Kirby-Bauer disk diffusion technique. In which medium should the test be performed?',
                'answer' => 'D. Mueller Hinton agar',
                'explanation' => 'Mueller-Hinton agar is the standardized medium recommended for the Kirby-Bauer disk diffusion susceptibility test.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Blood agar', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Nutrient agar', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Chocolate agar', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Mueller Hinton agar', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A biological sample was taken from a wound and cultured. Growth was detected on agar media as a film over the surface of the agar rather than as discrete colonies, and the organism was unable to ferment carbohydrates. What is the most possible bacterium with such features?',
                'answer' => 'D. C. tetani',
                'explanation' => 'Clostridium tetani grows as a thin spreading film over the agar surface (swarming growth) and is non-fermentative.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'C. botulinum', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'C. perfringens', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C. septicum', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'C. tetani', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'People exposed to contaminated animal products developed a disease and the laboratory isolated gram positive, spore forming, nonhemolytic colonies. What is the most likely disease the people have developed?',
                'answer' => 'B. Inhalational anthrax',
                'explanation' => 'Bacillus anthracis, the cause of inhalational anthrax, is a gram positive, spore forming, nonhemolytic bacillus.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pneumonic plague', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Inhalational anthrax', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Pyogenic pneumonia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Primary Tuberculosis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 35-year-old man with a history of unprotected sexual contact came to a hospital with a tender papule with an erythematous base on the genitalia, perianal area with painful lesions and inguinal lymphadenopathy seven days after the last sexual exposure. Haemophilus ducreyi was identified by culture from a specimen collected from the lesion. What is the most likely disease the patient has developed?',
                'answer' => 'A. Chancroid',
                'explanation' => 'Haemophilus ducreyi is the etiologic agent of chancroid, characterized by tender genital ulcers and inguinal lymphadenopathy.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Chancroid', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Genital herpes', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Gonorrhea', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Syphilis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with skin lesions on the extremities came to a hospital. On laboratory investigation, Ziehl-Neelsen staining from the lesion showed red bacilli. What is the most likely disease caused by the pathogen?',
                'answer' => 'A. Lepromatous leprosy',
                'explanation' => 'Lepromatous leprosy is a multibacillary form of leprosy in which large numbers of acid-fast bacilli are seen on Ziehl-Neelsen staining.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lepromatous leprosy', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Extrapulmonary TB', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Tuberculoid leprosy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pulmonary TB', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient suspected of having syphilis came to the laboratory for dark field microscopic examination. What is the appropriate site of sample collection for the case?',
                'answer' => 'A. At the periphery of the lesion',
                'explanation' => 'Treponema pallidum is most abundant in the serous exudate at the periphery of the lesion, so specimens should be collected there for dark field microscopy.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'At the periphery of the lesion', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'At the center of the lesion', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Discharge from urethra', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Inside the urethra', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with a history of travel to a Leptospira prevalent area came to the hospital with complaints of fever, chills, headache, severe myalgia and malaise. The physician requested a laboratory test that identifies the serogroup of the pathogen. What is the appropriate test used for this purpose?',
                'answer' => 'C. Microscopic agglutination test',
                'explanation' => 'The microscopic agglutination test (MAT) is the reference test used to identify the serogroup of Leptospira species.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Complement fixation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Sensitized erythrocyte lysis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Microscopic agglutination test', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Enzyme linked immunosorbent assays', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A blood unit that had been stored in the blood bank was issued for transfusion. After storage, which blood parameter is most likely to be reduced?',
                'answer' => 'D. Platelet counts',
                'explanation' => 'Platelets lose viability rapidly during blood storage, so platelet counts decrease most markedly in stored blood.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lymphocyte counts', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'White cell counts', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Red cell counts', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Platelet counts', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'After a technologist placed a small drop of blood on a clean slide, the technologist prepared a smear with the corner of another slide covering a 2 cm diameter area. What is the advantage of spreading the blood onto a small area?',
                'answer' => 'D. To evaluate the morphology of cells in a blood film',
                'explanation' => 'Spreading blood over a small area produces a thin smear in which cell morphology can be optimally evaluated.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To increase the sensitivity of the blood film', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To increase the specificity of the blood film', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To increase the blood volume of the blood film', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To evaluate the morphology of cells in a blood film', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A technologist performed a hemoglobin concentration measurement using the cyanmethemoglobin method, which uses potassium cyanide. What is the role of potassium ferricyanide in this method?',
                'answer' => 'A. To oxidize hemoglobin to methemoglobin',
                'explanation' => 'Sodium/potassium ferricyanide oxidizes all hemoglobin derivatives to methemoglobin, which then reacts with cyanide to form stable cyanmethemoglobin.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To oxidize hemoglobin to methemoglobin', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'To decrease turbidity from protein concentration', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To reduce the converting time of cyanmethemoglobin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To convert the methemoglobin to cyanmethemoglobin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A complete blood count result showed a hemoglobin of 16 g/dl and a hematocrit of 48%. What is the approximate value of MCHC?',
                'answer' => 'C. 33.3 g/dl',
                'explanation' => 'MCHC = hemoglobin / hematocrit x 100 = 16 / 48 x 100 = 33.3 g/dl.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '30 g/dl', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '32.5 g/dl', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '33.3 g/dl', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '36.5 g/dl', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a plasma hemoglobin hemolysis test, the absorbance readings were: Tr = 0.6, T12 = 0.0 and Ts = 0.3. What is the percentage that correctly indicates haemolysis in tube 5 (Ts)?',
                'answer' => 'C. 50%',
                'explanation' => 'Percent hemolysis = (Tr - Ts) / (Tr - T12) x 100 = (0.6 - 0.3) / (0.6 - 0.0) x 100 = 50%.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '18%', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '30%', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '50%', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '100%', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A CBC test result showed a total WBC count of 60 x 10^9/L and a neutrophil count of 24 x 10^9/L. The technologist performed a neutrophil alkaline phosphatase (NAP) test and found a high score. What is the most likely cause for the increased WBC count?',
                'answer' => 'D. Leukemoid reaction',
                'explanation' => 'A very high WBC count with elevated NAP score indicates a reactive leukemoid reaction, whereas CML shows a low NAP score.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Leukemia', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Lymphoma', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Viral Leukocytosis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Leukemoid reaction', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Auer rods were observed in the cytoplasm of immature WBCs on a stained blood film. Which condition is most likely?',
                'answer' => 'B. AML',
                'explanation' => 'Auer rods are azurophilic granules seen in myeloblasts and are characteristic of acute myeloid leukemia (AML).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'ALL', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'AML', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'CLL', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'CML', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 34-year-old patient with an autosomal recessive bleeding disorder came to the laboratory for a platelet count and coagulation profile tests. The results revealed decreased platelet count but increased PT, APTT and TT. What is the most likely cause of the prolonged coagulation tests?',
                'answer' => 'A. Afibrinogenemia',
                'explanation' => 'Fibrinogen deficiency prolongs PT, APTT and TT simultaneously because fibrinogen is the final substrate of all three pathways.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Afibrinogenemia', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Dysfibrinogenemia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hypofibrinogenemia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hyperfibrinogenemia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 35-year-old female patient came to the laboratory with a request for PT and APTT. The blood was collected with the correct anticoagulant and the test was performed according to standard procedure. The result indicated a prolonged PT and a normal APTT. What is the possible cause of these results?',
                'answer' => 'B. Factor VII deficiency',
                'explanation' => 'Factor VII is part of the extrinsic pathway only, so its deficiency prolongs PT while APTT remains normal.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lupus antibodies', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Factor VII deficiency', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Pre-kallikrein deficiency', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Von Willebrand disease', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A technologist collected blood into an EDTA anticoagulated evacuated tube for hematological testing. How does EDTA prevent blood coagulation?',
                'answer' => 'B. By chelating calcium ion',
                'explanation' => 'EDTA acts as an anticoagulant by chelating (binding) calcium ions, which are essential for the coagulation cascade.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'By inhibiting tissue factor', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'By chelating calcium ion', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'By inactivating thrombin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'By inhibiting Factor X', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A technologist performed a Giemsa stain on a blood film. What will happen during the staining process?',
                'answer' => 'C. Acidic dyes binds with the cytoplasm of the cell',
                'explanation' => 'In Giemsa (Romanowsky) staining, the acidic dye component binds to the basic components such as the cytoplasm of cells.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Eosin will bind with the nucleus of the cell', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Acidic dyes binds with the nucleus of the cell', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Acidic dyes binds with the cytoplasm of the cell', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Methylene blue binds with the cytoplasm of the cell', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A technologist took blood from a donor, immediately after donation, for performing blood grouping of the donor\'s blood. What is the most appropriate technique used by the technologist?',
                'answer' => 'B. Forward typing',
                'explanation' => 'Forward (cell) typing detects the ABO antigens on the donor red blood cells and is used for donor blood grouping.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reverse typing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Forward typing', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Indirect typing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Serum typing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A blood donation campaign was prepared by blood bank staff at a University. During screening of students for selecting potential blood donors, two out of 40 students were deferred. What could be the most appropriate reason for their deferral?',
                'answer' => 'D. Hemoglobin level less than 12 g/dl',
                'explanation' => 'A hemoglobin level below 12 g/dl is a standard reason for deferring a potential blood donor.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'History of blood transfusion 2 years ago', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'No evidence of chronic disease', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Having a weight of more than 50 Kg', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hemoglobin level less than 12 g/dl', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 28-year-old pregnant mother came to the laboratory with a request for Rh blood grouping. The laboratory technician reported the result as Rh positive. What is the most likely antigen found on the mothers RBC?',
                'answer' => 'B. RhD',
                'explanation' => 'Rh positivity is defined by the presence of the RhD antigen on red blood cells.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'RhC', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'RhD', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'RhE', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Rhe', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A crossmatch test result showed that the patient serum is incompatible with the donor RBC. What is the appropriate interpretation of the reported result?',
                'answer' => 'A. The patient cannot be transfused with the donor blood',
                'explanation' => 'An incompatible crossmatch means antibodies in the patient serum react with the donor cells, so the patient cannot be transfused with that donor blood.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The patient cannot be transfused with the donor blood', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The patient can safely receive the donor blood', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The donor can be transfused to the patient after a repeat test', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The incompatibility exists only with the patient own red cells', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A tissue sample was received in the histology laboratory and submitted for tissue processing. What is the first step of tissue processing?',
                'answer' => 'A. Fixation',
                'explanation' => 'Fixation is the first step of tissue processing; it preserves cell morphology and prevents autolysis and putrefaction.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fixation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Clearing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Embedding', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Dehydration', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A histology technologist received a specimen and planned to use a special stain that better demonstrates glycogen. What is the most appropriate stain the technologist should use?',
                'answer' => 'A. Periodic acid Schiff stain',
                'explanation' => 'The Periodic acid-Schiff (PAS) stain is the method of choice for demonstrating glycogen in tissue sections.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Periodic acid Schiff stain', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Mucicarmine stain', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Neutral fast red', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Silver stain', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A technologist drew a blood sample from a patient for the Widal test, separated the serum and performed the test. The technologist observed large black clumps in the sample circles, indicating a positive reaction. What should the laboratory technologist do to ensure the validity of the result?',
                'answer' => 'A. Run a positive and negative control serum in parallel',
                'explanation' => 'Running positive and negative control sera in parallel validates the Widal agglutination test results.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Run a positive and negative control serum in parallel', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Show the result to the physician for confirmation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Show the result to her colleague for confirmation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'No further step is required for confirmation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the Weil-Felix agglutination test, the patient serum agglutinated the OX strains of Proteus. What does this result indicate?',
                'answer' => 'A. The presence of anti-rickettsia antibodies in the sample',
                'explanation' => 'The Weil-Felix test detects anti-rickettsia antibodies that cross-react with Proteus OX antigens.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The presence of anti-rickettsia antibodies in the sample', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The absence of anti-proteus antibodies in the sample', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The presence of rickettsia antigens in the sample', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The presence of proteus antigens in the sample', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A technologist was using an immunochromatographic approach to check for pregnancy. The technologist added two drops of urine sample to the sample area of the kit and observed two red lines on both the C and T regions of the test kit. What was pre-coated to the test band region with regard to the principle of this test?',
                'answer' => 'A. anti-hCG Ab',
                'explanation' => 'In pregnancy test strips, the test (T) band region is pre-coated with anti-hCG antibody to capture the hCG conjugated complex.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'anti-hCG Ab', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'hCG antigen', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'colloidal gold', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'anti-hCG-hCG', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 30-year-old man visited a hospital with radiating back pain and duodenal ulcer. The physician intended to screen for possible reasons of H. pylori infection, and consulted a senior laboratory technologist to affirm the test type. Which diagnostic test is recommended to screen the patient?',
                'answer' => 'A. H. pylori stool antigen test',
                'explanation' => 'The H. pylori stool antigen test is a noninvasive test recommended for screening and diagnosing H. pylori infection.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'H. pylori stool antigen test', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'H. pylori antibody test', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'H. pylori DNA test', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Urease test', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A technologist performed a rapid pregnancy test using a cassette and observed red lines on both the C and T regions. What was the interpretation of this result?',
                'answer' => 'A. Reactive for pregnancy',
                'explanation' => 'Red lines on both the control (C) and test (T) regions indicate a reactive (positive) result for pregnancy.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reactive for pregnancy', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Non reactive for pregnancy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Reactive for prostate cancer', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Reactive for hepatocellular carcinoma', 'is_correct' => 0],
                ]
            ],
        ];

        $order = 0;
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
            $order++;
        }
        $this->command->info('Medical Laboratory Science Licensure Exam (2021) created with ' . count($questions) . ' questions.');
    }
}
