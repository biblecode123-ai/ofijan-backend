<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicalLabScienceExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10029;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $deptId = DB::table('departments')->where('topic_name', 'Medical Laboratory')->value('id');

        if (!$deptId) {
            $this->command->error('Medical Laboratory department not found!');
            return;
        }
        if (!$categoryId) {
            $this->command->error('exit-exam category not found!');
            return;
        }

        // Create course
        DB::table('courses')->insertOrIgnore([
            ['id' => 233, 'code' => 'MLS-501', 'name' => 'Medical Lab Science Exit Exam Preparation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 233, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Medical Lab Science Exit Exam Preparation (MLS-501).');

        // Create exam
        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Medical Laboratory Science National Exit Examination',
            'description' => 'Comprehensive 100-item single-best-answer MCQ exit examination covering Basic Medical Laboratory Science, Hematology, Microbiology & Parasitology, Clinical Chemistry, and Laboratory Management & Quality Assurance.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => 233,
            'total_time' => 180,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Cleanup existing
        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('question_options')->whereIn('question_id', $questionIds)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
            // THEME 1 — BASIC MEDICAL LABORATORY SCIENCE (Q1–Q24)
            [
                'question_text' => 'Which personal protective equipment is most appropriate when handling potentially infectious clinical specimens?',
                'answer' => 'C. Gloves and laboratory coat, with eye/face protection when splash is possible',
                'explanation' => 'Clinical specimens may contain infectious organisms. Gloves and a laboratory coat provide basic protection, while eye or face protection is required when splashes or aerosols may occur.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Laboratory coat only', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Gloves only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Gloves and laboratory coat, with eye/face protection when splash is possible', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Surgical cap only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The principle of standard precautions requires laboratory personnel to:',
                'answer' => 'B. Consider all blood and certain body fluids potentially infectious',
                'explanation' => 'Standard precautions assume that blood and specified body fluids may contain infectious agents regardless of the patient\'s diagnosis.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Treat only specimens from known infectious patients as hazardous', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Consider all blood and certain body fluids potentially infectious', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Sterilize every specimen before testing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Avoid using gloves when specimens appear clean', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A blood specimen arrives in the laboratory with no patient identification label. What should the laboratory professional do?',
                'answer' => 'C. Reject the specimen according to laboratory policy',
                'explanation' => 'An unidentified specimen creates a serious patient-safety risk. It should not be relabeled based on assumptions.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Test it immediately', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Ask another student to identify it', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Reject the specimen according to laboratory policy', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Label it using the request form', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A serum specimen is visibly hemolyzed. Which laboratory result is most likely to be falsely increased?',
                'answer' => 'B. Potassium',
                'explanation' => 'Red blood cells contain a high concentration of intracellular potassium. Hemolysis releases potassium into serum or plasma and may produce a falsely elevated result.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Sodium', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Potassium', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Chloride', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Calcium', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which statement best describes accuracy?',
                'answer' => 'B. Closeness of a measurement to the true value',
                'explanation' => 'Accuracy refers to closeness to the true or accepted value. Precision refers to reproducibility of repeated measurements.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Closeness of repeated measurements to one another', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Closeness of a measurement to the true value', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Number of measurements performed per hour', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ability to reproduce a specimen label', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A laboratory repeatedly obtains results of 98, 99, 98, 99, and 98 mg/dL for a control whose target value is 105 mg/dL. These results demonstrate:',
                'answer' => 'B. Low accuracy and high precision',
                'explanation' => 'The results are tightly grouped, demonstrating good precision, but they are consistently far from the target, indicating poor accuracy.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'High accuracy and low precision', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Low accuracy and high precision', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'High accuracy and high precision', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Low accuracy and low precision', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Why is immersion oil used with the 100× objective?',
                'answer' => 'B. To reduce light refraction and improve resolution',
                'explanation' => 'Immersion oil has a refractive index similar to glass, reducing refraction of light and improving resolution with the oil-immersion objective.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To increase the wavelength of light', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To reduce light refraction and improve resolution', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'To stain microorganisms', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To sterilize the objective lens', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A microscopist wants to increase magnification while maintaining the best possible resolution. Which objective is appropriate?',
                'answer' => 'D. 100× oil immersion',
                'explanation' => 'The 100× oil-immersion objective provides the highest routine magnification and high resolving power for microorganisms and fine cellular structures.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '4×', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '10×', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '40×', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '100× oil immersion', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The primary purpose of centrifugation of anticoagulated blood is to:',
                'answer' => 'B. Separate cellular components from plasma',
                'explanation' => 'Centrifugation separates blood components according to density. Anticoagulated blood produces plasma above the cellular layer.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Destroy blood cells', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Separate cellular components from plasma', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Convert plasma into serum', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Sterilize the specimen', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which anticoagulant is routinely preferred for a complete blood count?',
                'answer' => 'C. EDTA',
                'explanation' => 'EDTA preserves cellular morphology and prevents clotting by chelating calcium, making it the standard anticoagulant for hematology testing.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Sodium citrate', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Heparin', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'EDTA', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Sodium fluoride', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient is scheduled for a prothrombin time test. Which specimen is required?',
                'answer' => 'B. Sodium citrate-anticoagulated blood',
                'explanation' => 'Coagulation studies require sodium citrate because it reversibly binds calcium while preserving coagulation factors for testing.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'EDTA-anticoagulated whole blood', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Sodium citrate-anticoagulated blood', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Fluoride plasma', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Plain serum', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Agglutination occurs when:',
                'answer' => 'B. Particulate antigens form visible aggregates through antibody binding',
                'explanation' => 'Agglutination is the visible clumping of particulate antigens caused by specific antibody-mediated cross-linking.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Soluble antibodies destroy red cells without binding antigen', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Particulate antigens form visible aggregates through antibody binding', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Enzymes digest antibodies', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Complement is absent', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A precipitation reaction involves:',
                'answer' => 'A. Soluble antigen and antibody forming an insoluble complex',
                'explanation' => 'Precipitation occurs when soluble antigen reacts with its specific antibody and forms an insoluble lattice.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Soluble antigen and antibody forming an insoluble complex', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Bacterial growth on agar', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Red blood cell production', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'DNA amplification', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Type I hypersensitivity is primarily mediated by:',
                'answer' => 'A. IgE',
                'explanation' => 'Type I hypersensitivity involves allergen-specific IgE bound to mast cells and basophils, leading to mediator release.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'IgE', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'IgG', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'IgM', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'IgA', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A highly sensitive diagnostic test is particularly useful when the main objective is to:',
                'answer' => 'A. Rule out disease when the result is negative',
                'explanation' => 'A highly sensitive test has few false negatives. Therefore, a negative result can be useful for ruling out disease when the test is appropriately applied.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rule out disease when the result is negative', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Confirm disease when the result is positive', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increase false-negative results', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Eliminate all false-positive results', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The primary purpose of PCR is to:',
                'answer' => 'B. Amplify specific nucleic acid sequences',
                'explanation' => 'Polymerase chain reaction amplifies a selected DNA sequence exponentially through repeated cycles.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Separate proteins', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Amplify specific nucleic acid sequences', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Count red blood cells', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Measure serum electrolytes', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which enzyme is responsible for DNA synthesis during PCR?',
                'answer' => 'C. Thermostable DNA polymerase',
                'explanation' => 'PCR commonly uses a thermostable DNA polymerase such as Taq polymerase to synthesize DNA during repeated heating cycles.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'RNA polymerase', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Reverse transcriptase', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Thermostable DNA polymerase', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Ligase only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A serum sample is diluted by mixing 1 mL of serum with 9 mL of diluent. What is the dilution?',
                'answer' => 'C. 1:10',
                'explanation' => 'The total volume is 10 mL and the original sample is 1 mL. Therefore, the dilution is 1/10 or 1:10.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '1:2', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '1:5', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '1:10', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '1:20', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A laboratory result is reported as 2 g/L. What is the equivalent concentration in mg/dL?',
                'answer' => 'C. 200 mg/dL',
                'explanation' => '2 g/L = 2000 mg/L. Since 1 L = 10 dL, 2000 mg/L = 200 mg/dL.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '0.2 mg/dL', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '20 mg/dL', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '200 mg/dL', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '2,000 mg/dL', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to the Beer-Lambert relationship, absorbance is generally proportional to:',
                'answer' => 'A. Concentration',
                'explanation' => 'Under appropriate conditions, absorbance increases proportionally with analyte concentration.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Concentration', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Temperature only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Specimen volume only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Centrifugal force', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Why is a wavelength near the analyte\'s maximum absorbance commonly selected?',
                'answer' => 'A. It improves analytical sensitivity',
                'explanation' => 'Measuring near the absorption maximum generally provides greater analytical response and sensitivity.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It improves analytical sensitivity', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'It prevents all interference', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It eliminates the need for calibration', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It sterilizes the cuvette', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which is an example of a preanalytical error?',
                'answer' => 'C. Incorrect patient preparation before specimen collection',
                'explanation' => 'Preanalytical errors occur before the analytical testing process, including patient preparation, identification, collection, transport, and processing.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Incorrect calculation after testing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Failure to calibrate an analyzer', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Incorrect patient preparation before specimen collection', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Incorrect interpretation of a final report', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A laboratory professional discusses a patient\'s HIV result with a friend outside the laboratory. This violates:',
                'answer' => 'B. Confidentiality',
                'explanation' => 'Patient laboratory information must remain confidential and may only be disclosed to authorized persons according to applicable policy and law.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Precision', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Confidentiality', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Calibration', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Sensitivity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A laboratory information system primarily helps laboratories to:',
                'answer' => 'B. Manage patient, specimen, test, and result information',
                'explanation' => 'An LIS supports specimen tracking, test ordering, result entry, validation, reporting, and laboratory information management.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Replace all laboratory personnel', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Manage patient, specimen, test, and result information', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Produce microorganisms', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Eliminate quality control', 'is_correct' => 0],
                ]
            ],

            // THEME 2 — HEMATOLOGY (Q25–Q43)
            [
                'question_text' => 'In healthy adults, most hematopoiesis occurs in:',
                'answer' => 'B. Red bone marrow',
                'explanation' => 'Red bone marrow is the principal site of blood-cell production in healthy adults.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Yellow marrow only', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Red bone marrow', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Spleen only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Liver only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The major physiological stimulus for erythropoietin production is:',
                'answer' => 'B. Tissue hypoxia',
                'explanation' => 'Reduced oxygen delivery stimulates erythropoietin production, primarily by the kidneys, promoting red-cell production.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hyperglycemia', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Tissue hypoxia', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Hypercalcemia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increased platelet count', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The normal mature red blood cell is best described as:',
                'answer' => 'B. Biconcave and anucleate',
                'explanation' => 'Mature human erythrocytes are biconcave, flexible, and lack a nucleus.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Spherical and nucleated', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Biconcave and anucleate', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Cuboidal and nucleated', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Irregular and multinucleated', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has low hemoglobin, low MCV, low MCH, low ferritin, and increased total iron-binding capacity. Which diagnosis is most likely?',
                'answer' => 'A. Iron deficiency anemia',
                'explanation' => 'Iron deficiency typically causes microcytic, hypochromic anemia with depleted iron stores and increased TIBC.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Iron deficiency anemia', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Aplastic anemia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hemolytic anemia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Polycythemia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Macrocytosis with hypersegmented neutrophils is most characteristic of:',
                'answer' => 'B. Megaloblastic anemia',
                'explanation' => 'Vitamin B12 or folate deficiency causes impaired DNA synthesis, resulting in megaloblastic hematopoiesis and characteristic macro-ovalocytes and hypersegmented neutrophils.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Iron deficiency', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Megaloblastic anemia', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Thalassemia trait', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Acute blood loss', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which combination is most consistent with hemolytic anemia?',
                'answer' => 'B. Increased reticulocytes and decreased haptoglobin',
                'explanation' => 'Hemolysis stimulates reticulocytosis and releases intracellular LDH. Haptoglobin decreases because it binds free hemoglobin.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Increased bilirubin and decreased reticulocytes', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Increased reticulocytes and decreased haptoglobin', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Decreased LDH and increased haptoglobin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Decreased bilirubin and decreased reticulocytes', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which leukocyte is normally the most abundant in peripheral blood?',
                'answer' => 'C. Neutrophil',
                'explanation' => 'Neutrophils normally constitute the largest proportion of circulating leukocytes.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Eosinophil', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Basophil', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Neutrophil', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Monocyte', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Neutrophilia is commonly associated with:',
                'answer' => 'A. Acute bacterial infection',
                'explanation' => 'Acute bacterial infections commonly stimulate increased neutrophil production and release.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Acute bacterial infection', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Iron deficiency only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Viral infection only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Parasitic infection only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with a helminthic infection has marked eosinophilia. Which leukocyte is increased?',
                'answer' => 'B. Eosinophil',
                'explanation' => 'Eosinophilia is commonly associated with tissue-invasive parasitic infections and allergic disorders.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Neutrophil', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Eosinophil', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Basophil', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Monocyte', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A bone marrow examination shows numerous immature blast cells with suppression of normal hematopoiesis. This finding is most suggestive of:',
                'answer' => 'A. Acute leukemia',
                'explanation' => 'Acute leukemias are characterized by proliferation and accumulation of immature hematopoietic precursor cells.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Acute leukemia', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Iron deficiency', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Thalassemia minor', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Polycythemia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Auer rods are classically associated with:',
                'answer' => 'A. Acute myeloid leukemia',
                'explanation' => 'Auer rods are cytoplasmic inclusions composed of fused primary granules and are characteristic of myeloid blasts.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Acute myeloid leukemia', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Chronic lymphocytic leukemia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Multiple myeloma', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Iron deficiency anemia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Smudge cells are classically associated with:',
                'answer' => 'A. CLL',
                'explanation' => 'Fragile lymphocytes in chronic lymphocytic leukemia may rupture during peripheral blood smear preparation, producing smudge cells.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'CLL', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'AML', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Multiple myeloma', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Sickle-cell disease', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has a platelet count of 35 × 10⁹/L and mucocutaneous bleeding. Which condition is present?',
                'answer' => 'A. Thrombocytopenia',
                'explanation' => 'A platelet count below the normal reference range is thrombocytopenia and may increase bleeding risk.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Thrombocytopenia', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Leukocytosis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Polycythemia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Neutropenia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Primary hemostasis mainly involves:',
                'answer' => 'A. Platelet plug formation',
                'explanation' => 'Primary hemostasis involves platelet adhesion, activation, and aggregation to form the initial platelet plug.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Platelet plug formation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Fibrin degradation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Red-cell production', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Antibody production', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Prothrombin time is primarily used to assess:',
                'answer' => 'A. Extrinsic and common coagulation pathways',
                'explanation' => 'PT evaluates the extrinsic and common pathways and is commonly used for monitoring vitamin K antagonist therapy.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Extrinsic and common coagulation pathways', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Intrinsic pathway only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Platelet morphology only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fibrinolysis only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Activated partial thromboplastin time primarily evaluates:',
                'answer' => 'B. Intrinsic and common pathways',
                'explanation' => 'aPTT assesses factors of the intrinsic and common coagulation pathways and is commonly used to monitor unfractionated heparin therapy.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Extrinsic pathway', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Intrinsic and common pathways', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Platelet count', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'RBC morphology', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The major abnormal hemoglobin in sickle-cell disease is:',
                'answer' => 'C. HbS',
                'explanation' => 'HbS results from a β-globin mutation that substitutes valine for glutamic acid and can polymerize during deoxygenation.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'HbA', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'HbA₂', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'HbS', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'HbF only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has severe microcytosis disproportionate to the degree of anemia and a relatively high RBC count. Which condition should be considered?',
                'answer' => 'A. Thalassemia trait',
                'explanation' => 'Thalassemia trait commonly produces marked microcytosis with a relatively preserved or increased RBC count.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Thalassemia trait', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Acute blood loss', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Aplastic anemia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hemophilia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient\'s red cells agglutinate with anti-A but not anti-B reagent. The patient\'s ABO group is:',
                'answer' => 'A. A',
                'explanation' => 'Agglutination with anti-A indicates the presence of A antigen on the patient\'s red cells.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'B', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'AB', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'O', 'is_correct' => 0],
                ]
            ],

            // THEME 3 — MICROBIOLOGY & PARASITOLOGY (Q44–Q77)
            [
                'question_text' => 'Which bacterial shape is described as a spherical cell?',
                'answer' => 'B. Coccus',
                'explanation' => 'Cocci are spherical bacteria, whereas bacilli are rod-shaped.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bacillus', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Coccus', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Vibrio', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Spirochete', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Gram-positive bacteria appear purple after Gram staining primarily because they:',
                'answer' => 'B. Have a thick peptidoglycan layer that retains the crystal violet-iodine complex',
                'explanation' => 'The thick peptidoglycan layer of Gram-positive bacteria retains the crystal violet-iodine complex during decolorization.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lack a cell wall', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Have a thick peptidoglycan layer that retains the crystal violet-iodine complex', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Contain large amounts of mycolic acid', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cannot bind crystal violet', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Gram-negative bacteria appear pink or red after Gram staining because they:',
                'answer' => 'B. Lose the primary stain during decolorization and take up the counterstain',
                'explanation' => 'Gram-negative bacteria have a thinner peptidoglycan layer and an outer membrane, allowing them to lose crystal violet during decolorization.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Retain crystal violet permanently', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Lose the primary stain during decolorization and take up the counterstain', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Lack DNA', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Have no cytoplasmic membrane', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The primary purpose of selective culture media is to:',
                'answer' => 'B. Suppress some organisms while allowing desired organisms to grow',
                'explanation' => 'Selective media contain inhibitory substances that suppress particular organisms while permitting the growth of organisms of interest.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Support every organism equally', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Suppress some organisms while allowing desired organisms to grow', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Prevent bacterial growth', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Determine antibiotic susceptibility directly', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A differential medium allows bacteria to be distinguished based on:',
                'answer' => 'B. Biochemical or metabolic characteristics',
                'explanation' => 'Differential media contain indicators that reveal metabolic differences among microorganisms.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cellular DNA quantity only', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Biochemical or metabolic characteristics', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Patient age', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Specimen volume', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A Gram-positive coccus arranged in clusters is catalase positive and coagulase positive. Which organism is most likely?',
                'answer' => 'A. Staphylococcus aureus',
                'explanation' => 'S. aureus is a Gram-positive coccus in clusters that is catalase positive and coagulase positive.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Staphylococcus aureus', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Streptococcus pyogenes', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Enterococcus faecalis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Neisseria gonorrhoeae', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A beta-hemolytic, catalase-negative Gram-positive coccus in chains is suspected to be Streptococcus pyogenes. Which test is particularly useful?',
                'answer' => 'B. Bacitracin susceptibility or PYR-based identification depending on laboratory algorithm',
                'explanation' => 'S. pyogenes can be differentiated from other beta-hemolytic streptococci using appropriate identification tests such as PYR and, in traditional algorithms, bacitracin susceptibility.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Coagulase', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Bacitracin susceptibility or PYR-based identification depending on laboratory algorithm', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Oxidase', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Urease only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which biochemical characteristic is typical of Escherichia coli?',
                'answer' => 'A. Lactose fermentation',
                'explanation' => 'E. coli is a lactose-fermenting Gram-negative bacillus and commonly produces characteristic colonies on differential enteric media.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lactose fermentation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Oxidase positivity', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Urease positivity as the defining feature', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Strict anaerobic growth', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A stool isolate is a non-lactose-fermenting Gram-negative rod that produces hydrogen sulfide. Which organism is strongly considered?',
                'answer' => 'A. Salmonella species',
                'explanation' => 'Salmonella commonly produces H₂S and does not ferment lactose, helping distinguish it from many enteric organisms.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Salmonella species', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Escherichia coli', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Klebsiella pneumoniae', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Shigella species only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient presents with profuse watery diarrhea described as "rice-water" stool. Which organism is most likely?',
                'answer' => 'A. Vibrio cholerae',
                'explanation' => 'V. cholerae causes severe secretory diarrhea that may produce characteristic rice-water stools.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Vibrio cholerae', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Staphylococcus aureus', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Streptococcus pneumoniae', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Corynebacterium diphtheriae', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The acid-fast property of Mycobacterium tuberculosis is mainly due to:',
                'answer' => 'B. Mycolic acids',
                'explanation' => 'The lipid-rich cell wall containing mycolic acids gives Mycobacterium its strong acid-fast staining characteristics.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lipopolysaccharide', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Mycolic acids', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Capsule polysaccharide only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Flagella', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which specimen is generally preferred for laboratory diagnosis of pulmonary tuberculosis?',
                'answer' => 'B. Properly collected sputum',
                'explanation' => 'Respiratory specimens, particularly appropriately collected sputum, are central to laboratory diagnosis of pulmonary TB.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Saliva', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Properly collected sputum', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Urine only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Serum only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An obligate anaerobe is an organism that:',
                'answer' => 'B. Cannot grow in the presence of oxygen',
                'explanation' => 'Obligate anaerobes lack adequate mechanisms to tolerate oxygen and therefore cannot grow under normal atmospheric oxygen conditions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Requires oxygen for growth', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cannot grow in the presence of oxygen', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Grows only in carbon dioxide', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Requires sunlight', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In disk diffusion testing, a large zone of inhibition generally indicates that the organism is:',
                'answer' => 'A. More susceptible to the antimicrobial',
                'explanation' => 'Zone diameters are interpreted using standardized breakpoints. A larger zone may indicate susceptibility, although interpretation must follow the relevant standard.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'More susceptible to the antimicrobial', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Always resistant', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Contaminated', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Unable to grow', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Methicillin-resistant Staphylococcus aureus is important primarily because it:',
                'answer' => 'B. Has resistance to beta-lactam antibiotics associated with altered penicillin-binding protein',
                'explanation' => 'MRSA commonly carries mec-mediated resistance involving altered PBP2a, reducing susceptibility to many beta-lactam agents.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Is resistant to all antimicrobial agents', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Has resistance to beta-lactam antibiotics associated with altered penicillin-binding protein', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Cannot infect humans', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Is always susceptible to penicillin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which organism is a yeast?',
                'answer' => 'A. Candida albicans',
                'explanation' => 'Candida albicans is a yeast. Aspergillus and Rhizopus are filamentous molds.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Candida albicans', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Aspergillus fumigatus', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Rhizopus species', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Microsporum species', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which test has traditionally been useful for presumptive identification of Candida albicans?',
                'answer' => 'A. Germ tube test',
                'explanation' => 'C. albicans and C. dubliniensis can produce germ tubes under appropriate conditions, making the germ tube test a useful presumptive test.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Germ tube test', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Coagulase test', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Oxidase test', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Catalase test alone', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Dermatophytes primarily infect:',
                'answer' => 'A. Keratinized tissues such as skin, hair, and nails',
                'explanation' => 'Dermatophytes utilize keratin and primarily infect skin, hair, and nails.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Keratinized tissues such as skin, hair, and nails', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Red blood cells', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Liver tissue only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Bone marrow', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An important characteristic of enveloped viruses is that their envelope is derived largely from:',
                'answer' => 'A. Host-cell membrane',
                'explanation' => 'Viral envelopes are generally acquired from host-cell membranes during viral budding.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Host-cell membrane', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Bacterial cell wall', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Fungal chitin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ribosomal RNA', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which marker indicates current hepatitis B surface antigenemia?',
                'answer' => 'B. HBsAg',
                'explanation' => 'HBsAg indicates the presence of hepatitis B surface antigen and is a marker of current HBV infection.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Anti-HBs', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'HBsAg', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Anti-HAV IgG', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Anti-HCV', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Modern HIV laboratory diagnosis commonly begins with:',
                'answer' => 'A. Screening using an appropriate HIV antigen/antibody assay or algorithm',
                'explanation' => 'HIV diagnosis uses validated serological algorithms, commonly involving antigen/antibody testing followed by supplemental testing according to the diagnostic algorithm.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Screening using an appropriate HIV antigen/antibody assay or algorithm', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Blood culture for bacteria', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Gram stain', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stool microscopy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which intestinal protozoan can cause amoebic dysentery?',
                'answer' => 'A. Entamoeba histolytica',
                'explanation' => 'Entamoeba histolytica can invade the intestinal mucosa and cause amoebic dysentery.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Entamoeba histolytica', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Giardia duodenalis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Plasmodium falciparum', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Trichomonas vaginalis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has foul-smelling, greasy diarrhea and abdominal bloating after drinking untreated water. Which parasite is most likely?',
                'answer' => 'A. Giardia duodenalis',
                'explanation' => 'Giardia commonly causes malabsorptive diarrhea, bloating, and greasy stools and is transmitted through contaminated water or food.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Giardia duodenalis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Entamoeba histolytica', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Plasmodium malariae', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Taenia saginata', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which Plasmodium species is most strongly associated with severe and potentially fatal malaria?',
                'answer' => 'A. P. falciparum',
                'explanation' => 'P. falciparum can cause high parasitemia and severe complications including cerebral malaria and severe anemia.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'P. falciparum', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'P. malariae', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'P. ovale', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'P. vivax only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which blood film is generally more sensitive for detecting low malaria parasitemia?',
                'answer' => 'A. Thick film',
                'explanation' => 'Thick films concentrate blood elements and are generally more sensitive for detecting parasites, while thin films are useful for species identification and parasitemia assessment.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Thick film', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Thin film', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Gram stain', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Acid-fast smear', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The infective stage of Ascaris lumbricoides acquired by humans is:',
                'answer' => 'A. Embryonated egg',
                'explanation' => 'Humans acquire Ascaris infection by ingesting embryonated eggs containing infective larvae.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Embryonated egg', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Adult worm through mosquito bite', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cyst in muscle', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cercaria through skin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Hookworm infection can cause anemia primarily because adult worms:',
                'answer' => 'A. Consume blood from the intestinal mucosa',
                'explanation' => 'Hookworms attach to the intestinal mucosa and consume blood, potentially causing chronic blood loss and iron-deficiency anemia.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Consume blood from the intestinal mucosa', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Destroy red cells in the bloodstream directly', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Prevent vitamin B12 absorption exclusively', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Invade bone marrow', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Human schistosomiasis is acquired primarily when:',
                'answer' => 'A. Cercariae penetrate the skin during freshwater exposure',
                'explanation' => 'Schistosome cercariae are released from freshwater snails and penetrate human skin during contact with contaminated freshwater.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cercariae penetrate the skin during freshwater exposure', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Eggs are inhaled', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Adult worms are eaten in meat', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Mosquitoes inject adult worms', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Eating inadequately cooked beef is associated with infection by:',
                'answer' => 'A. Taenia saginata',
                'explanation' => 'T. saginata is the beef tapeworm and is acquired through consumption of inadequately cooked infected beef.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Taenia saginata', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Taenia solium only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Enterobius vermicularis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ascaris lumbricoides', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The preferred diagnostic method for Enterobius vermicularis infection is:',
                'answer' => 'A. Early-morning perianal adhesive tape test',
                'explanation' => 'Female pinworms deposit eggs around the perianal region, making the morning tape test the preferred diagnostic method.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Early-morning perianal adhesive tape test', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Blood culture', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Urine culture', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Sputum microscopy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with immunosuppression develops severe gastrointestinal and pulmonary symptoms. Strongyloides hyperinfection is suspected. Which finding supports the diagnosis?',
                'answer' => 'A. Larvae detected in appropriate clinical specimens',
                'explanation' => 'Strongyloides hyperinfection involves increased larval dissemination and larvae may be detected in stool or other respiratory/clinical specimens depending on the disease presentation.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Larvae detected in appropriate clinical specimens', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Only red-cell rouleaux', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A positive Gram stain', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A positive Widal test alone', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Autoclaving sterilizes materials primarily through:',
                'answer' => 'B. Moist heat under pressure',
                'explanation' => 'Autoclaves use saturated steam under pressure to achieve temperatures sufficient for destruction of microorganisms, including spores, when properly operated.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dry heat only', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Moist heat under pressure', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Ultraviolet radiation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Chemical fixation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Why are biological indicators used to monitor sterilization processes?',
                'answer' => 'B. They contain resistant microorganisms or spores that challenge the sterilization process',
                'explanation' => 'Biological indicators provide a direct challenge to sterilization effectiveness using highly resistant organisms or spores appropriate to the process.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'They directly measure room temperature', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'They contain resistant microorganisms or spores that challenge the sterilization process', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'They measure patient hemoglobin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'They identify blood groups', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A laboratory worker removes gloves after handling a potentially infectious specimen. What should be done next?',
                'answer' => 'B. Perform appropriate hand hygiene',
                'explanation' => 'Gloves do not replace hand hygiene. Hands should be cleaned after glove removal and after potential contamination.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Immediately handle another specimen', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Perform appropriate hand hygiene', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Put on a second pair of gloves without hand hygiene', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Touch the face shield', 'is_correct' => 0],
                ]
            ],

            // THEME 4 — CLINICAL CHEMISTRY (Q78–Q96)
            [
                'question_text' => 'Which hormone primarily lowers blood glucose concentration?',
                'answer' => 'B. Insulin',
                'explanation' => 'Insulin promotes cellular glucose uptake and storage, thereby lowering blood glucose concentration.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Glucagon', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Insulin', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Cortisol', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Epinephrine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which test reflects average blood glucose exposure over approximately the previous 2–3 months?',
                'answer' => 'B. HbA1c',
                'explanation' => 'HbA1c reflects glycation of hemoglobin over the approximate lifespan of circulating red blood cells and therefore provides a longer-term measure of glycemic control.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Random glucose', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'HbA1c', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Serum sodium', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Serum amylase', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Serum creatinine is commonly used as a marker of:',
                'answer' => 'B. Kidney filtration function',
                'explanation' => 'Creatinine is produced from muscle creatine metabolism and is commonly used in assessment and estimation of kidney filtration.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Liver synthetic function only', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Kidney filtration function', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Pancreatic endocrine function', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Thyroid hormone production', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An increased blood urea concentration can occur in:',
                'answer' => 'A. Reduced renal excretion',
                'explanation' => 'Reduced renal excretion can cause accumulation of urea in blood. Urea can also be affected by hydration, protein intake, and other physiological conditions.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reduced renal excretion', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Severe liver failure only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Complete absence of protein metabolism', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hyperventilation only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The major extracellular cation is:',
                'answer' => 'B. Sodium',
                'explanation' => 'Sodium is the principal cation in extracellular fluid and plays a major role in fluid balance and nerve function.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Potassium', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Sodium', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Magnesium', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Calcium', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A hemolyzed blood specimen produces an unexpectedly high potassium result. The most likely explanation is:',
                'answer' => 'A. Release of intracellular potassium from red cells',
                'explanation' => 'Intracellular potassium concentration is much higher than extracellular concentration. Hemolysis releases potassium and can produce pseudohyperkalemia.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Release of intracellular potassium from red cells', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Loss of potassium into the atmosphere', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increased sodium contamination', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increased glucose metabolism', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'ALT is particularly useful as a marker of:',
                'answer' => 'A. Hepatocellular injury',
                'explanation' => 'ALT is abundant in hepatocytes and is commonly used to detect hepatocellular injury.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hepatocellular injury', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Glomerular filtration', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Bone marrow production', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Platelet aggregation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has jaundice with predominantly unconjugated bilirubin. Which condition can cause this pattern?',
                'answer' => 'A. Increased hemolysis',
                'explanation' => 'Increased destruction of red cells increases bilirubin production, producing an unconjugated hyperbilirubinemia when hepatic conjugation capacity is exceeded.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Increased hemolysis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Complete biliary obstruction', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Isolated cholestasis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Urinary tract infection', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A marked elevation of alkaline phosphatase with elevated GGT is most suggestive of:',
                'answer' => 'A. Cholestatic or hepatobiliary disease',
                'explanation' => 'ALP can originate from liver and bone. Increased GGT supports a hepatobiliary source when ALP is elevated.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cholestatic or hepatobiliary disease', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Isolated hemolytic anemia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Primary muscle disease', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Iron deficiency alone', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which biomarker is highly useful in the laboratory evaluation of myocardial injury?',
                'answer' => 'A. Cardiac troponin',
                'explanation' => 'Cardiac troponins are highly sensitive and specific biomarkers for myocardial injury when interpreted in the appropriate clinical context.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cardiac troponin', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Serum sodium', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Albumin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Urea', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with severe epigastric pain radiating to the back is suspected of acute pancreatitis. Which laboratory marker is particularly useful?',
                'answer' => 'A. Lipase',
                'explanation' => 'Lipase is a useful laboratory marker of acute pancreatitis and generally remains elevated longer than amylase.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lipase', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Albumin', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Sodium only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hemoglobin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Albumin is synthesized primarily by the:',
                'answer' => 'A. Liver',
                'explanation' => 'Hepatocytes synthesize albumin, the major plasma protein responsible for maintaining oncotic pressure and transporting various substances.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Liver', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Kidney', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pancreas', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Spleen', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which lipoprotein is commonly considered strongly associated with atherogenic cardiovascular risk?',
                'answer' => 'A. LDL',
                'explanation' => 'Elevated LDL cholesterol is causally associated with atherosclerotic cardiovascular disease risk.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'LDL', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'HDL', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Albumin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hemoglobin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'HDL is primarily involved in:',
                'answer' => 'A. Reverse cholesterol transport',
                'explanation' => 'HDL participates in reverse cholesterol transport, moving cholesterol from peripheral tissues toward the liver.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reverse cholesterol transport', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Oxygen transport', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Urea production', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Bilirubin conjugation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has pH 7.25 and markedly increased PaCO₂. Which primary disorder is most likely?',
                'answer' => 'A. Respiratory acidosis',
                'explanation' => 'A low pH combined with increased PaCO₂ indicates a primary respiratory acidosis when interpreted in the appropriate clinical context.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Respiratory acidosis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Respiratory alkalosis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Metabolic alkalosis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Metabolic acidosis caused solely by low bicarbonate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which pattern is most consistent with primary metabolic acidosis?',
                'answer' => 'A. Low pH and low bicarbonate',
                'explanation' => 'Primary metabolic acidosis is characterized by reduced bicarbonate and a tendency toward decreased blood pH, with respiratory compensation occurring when appropriate.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Low pH and low bicarbonate', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'High pH and high PaCO₂', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'High pH and high bicarbonate only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Normal pH and absent bicarbonate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has high TSH and low free T4. Which diagnosis is most consistent?',
                'answer' => 'A. Primary hypothyroidism',
                'explanation' => 'In primary hypothyroidism, inadequate thyroid hormone production leads to compensatory elevation of TSH.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Primary hypothyroidism', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Primary hyperthyroidism', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Secondary hyperthyroidism', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Euthyroidism', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has suppressed TSH and elevated free T4. Which pattern is most consistent?',
                'answer' => 'A. Primary hyperthyroidism',
                'explanation' => 'Excess thyroid hormone suppresses pituitary TSH secretion through negative feedback.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Primary hyperthyroidism', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Primary hypothyroidism', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Secondary hypothyroidism', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Normal thyroid function', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Why is therapeutic drug monitoring particularly useful for certain medications?',
                'answer' => 'A. Their therapeutic and toxic concentrations may be relatively close',
                'explanation' => 'Therapeutic drug monitoring is useful for selected drugs with narrow therapeutic windows where maintaining an appropriate concentration is important for efficacy and safety.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Their therapeutic and toxic concentrations may be relatively close', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'All medications require it', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It eliminates pharmacological variability', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It replaces clinical assessment', 'is_correct' => 0],
                ]
            ],

            // THEME 5 — LABORATORY MANAGEMENT & QA (Q97–Q100)
            [
                'question_text' => 'The primary purpose of internal quality control is to:',
                'answer' => 'A. Monitor analytical performance and detect unacceptable variation',
                'explanation' => 'Internal quality control monitors analytical performance and helps identify systematic and random errors before patient results are released.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Monitor analytical performance and detect unacceptable variation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Replace external assessment', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Eliminate all laboratory errors', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increase patient waiting time', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'External quality assessment primarily evaluates:',
                'answer' => 'A. Laboratory performance compared with external standards or peer laboratories',
                'explanation' => 'External quality assessment or proficiency testing provides an independent comparison of laboratory performance using appropriate external samples or assessment mechanisms.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Laboratory performance compared with external standards or peer laboratories', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Employee attendance only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Patient satisfaction only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Inventory levels only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A reagent has a manufacturer-specified storage temperature of 2–8°C. What is the most appropriate action?',
                'answer' => 'B. Store it according to the specified 2–8°C conditions and monitor the refrigerator',
                'explanation' => 'Reagents must be stored according to manufacturer requirements. Temperature monitoring helps preserve reagent stability and test reliability.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Store it at room temperature', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Store it according to the specified 2–8°C conditions and monitor the refrigerator', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Freeze it regardless of manufacturer instructions', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Keep it next to a heat source', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A laboratory discovers repeated unacceptable internal quality-control results caused by an incorrectly calibrated analyzer. What is the best quality-management response?',
                'answer' => 'C. Investigate the root cause, correct the calibration problem, verify performance, document the action, and prevent recurrence',
                'explanation' => 'Effective corrective action requires identifying the root cause, correcting the problem, verifying that the system is functioning properly, documenting the intervention, and implementing measures to prevent recurrence.',
                'bloom_level' => 'create',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ignore the results', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Release patient results anyway', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Investigate the root cause, correct the calibration problem, verify performance, document the action, and prevent recurrence', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Delete the QC records', 'is_correct' => 0],
                ]
            ],
        ];

        // Seed questions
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
                'order_number' => $order,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Insert options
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

            // Link to exam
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

        $this->command->info("Seeded {$order} questions with options for Medical Lab Science Exit Exam.");
    }
}

