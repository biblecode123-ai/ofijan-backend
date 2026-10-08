<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PharmacyExitExam2017Seeder extends Seeder
{
    public function run(): void
    {
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Pharmacy Exit Exam (2017)'],
            [
                'category_id' => 3, 
                'total_time' => 180,
                'is_active' => true,
                'created_by' => 1,
            ]
        );

        $questions = [
            ['text' => 'Which ointment base is suitable to formulate drug which is liable to hydrolysis?', 'options' => ['Water-soluble bases', 'Hydrocarbon bases', 'Absorption base', 'Water-Removable Bases'], 'answer' => 1],
            ['text' => 'Which of the following activities could improve the stability of suspension?', 'options' => ['Decreasing the particle size of dispersed phase', 'Increasing the interfacial tension', 'Decreasing the surface area', 'Flocculation'], 'answer' => 3],
            ['text' => 'A suspension preparation is manufactured from poorly water soluble drug. What can be a reason for the drug content to be below pharmacopeial limit if filled without continuous mixing?', 'options' => ['Small sample sizes', 'Failure to shake', 'Filling with continuous mixing', 'Filling without continuous mixing'], 'answer' => 3],
            ['text' => 'Which of the following compounds tend to accumulate at interface and reduce surface or interfacial tension?', 'options' => ['Surfactants', 'Antifoaming agents', 'Wetting agents', 'Detergents'], 'answer' => 0],
            ['text' => 'Which of the following is a diluent used in pharmaceutical industry?', 'options' => ['Magnesium stearate', 'Honey', 'Glucose', 'Glycyrrhiza'], 'answer' => 2],
            ['text' => 'Identify the role of indicator in a reaction', 'options' => ['To identify the end point of the titration', 'To increase the rate of a reaction', 'Assist reactants to react quickly', 'To provide a surface for the reaction'], 'answer' => 0],
            ['text' => 'A period of time where a drug stored under reasonable conditions is:', 'options' => ['Manufacturing date', 'Half-life', 'Shelf-life', 'Expiration date'], 'answer' => 2],
            ['text' => 'Choose the rate-limiting step for bioavailability of most conventional solid drug products:', 'options' => ['The osmosis rate across the membrane', 'The diffusion rate across the membrane', 'The release of the drug from the delivery system', 'Dissolution rate of the product'], 'answer' => 3],
            ['text' => 'Which form of drug requires metabolic transformation to change into pharmacologically active?', 'options' => ['Teratogen drug', 'Prodrug', 'Sustain released drug', 'Orphan drug'], 'answer' => 1],
            ['text' => 'Identify the correct statement regarding the advantage of extended-release dosage forms', 'options' => ['They deliver medication in a slow manner', 'Patients may take the medication frequently', 'Increase chance of drug side effects', 'Increase daily medication cost'], 'answer' => 0],
            ['text' => 'Choose the advantage of primary literature?', 'options' => ['Expensive to access', 'Limited in scope', 'Time consuming', 'More detailed'], 'answer' => 3],
            ['text' => 'Which of the following is an example of tertiary source of information?', 'options' => ['Pharmacotherapy textbook', 'European journal of medicine', 'Google scholar', 'PubMed'], 'answer' => 0],
            ['text' => 'Which one of the following term best explains the amount of moisture present in a material at ambient and it is dependent on the humidity, temperature, and nature of material.', 'options' => ['Equilibrium Moisture Content', 'Percent Loss on Drying', 'Total Moisture Content', 'Bound Water'], 'answer' => 0],
            ['text' => 'Which the following is the disadvantage of ultrasonic extraction?', 'options' => ['Low cost', 'Formation of free radical', 'High speed', 'Less time'], 'answer' => 1],
            ['text' => 'Separation of particles of one size in one area and another size in another area is called:', 'options' => ['Diffusive Mixing', 'Convective Mixing', 'Shear Mixing', 'Segregation'], 'answer' => 3],
            ['text' => 'Which one is an undesirable separation of the different components of the blend?', 'options' => ['Segregation', 'Levigation', 'Fluidization', 'Trituration'], 'answer' => 0],
            ['text' => 'Which of the following are characteristics of O/W emulsions/creams formulations?', 'options' => ['Greasy in nature', 'Oil is an internal phase and water is the dispersion medium', 'Water as dispersed phase', 'Creams are used for systemic effect'], 'answer' => 1],
            ['text' => 'Which of the following defines a list of drugs that have been approved for use in hospitals by the pharmacy and therapeutics committee?', 'options' => ['Standard treatment guideline', 'Formulary list', 'Medicine consumption reporting', 'Formulary manual'], 'answer' => 1],
            ['text' => 'Which of the following characterize the outbound logistics?', 'options' => ['Focus on deployment of resources', 'Interaction between the supplier and the firm', 'Relate to material management and procurement', 'Interaction between the firm and customers'], 'answer' => 3],
            ['text' => 'Differentiate the separation process used to separate immiscible liquids', 'options' => ['Distillation', 'Centrifugation', 'Precipitation', 'Expression'], 'answer' => 0],
            ['text' => 'You are intended to sterilize sealed containers that need a very high penetration power, which one is a very effective sterilization technique that combines heat and moisture?', 'options' => ['Ethylene oxide sterilization', 'Autoclave', 'Lyophilization', 'Dry heat'], 'answer' => 1],
            ['text' => 'Which one of the following is considered as an analytical member under the establishment of pharmacy law and act?', 'options' => ['Drug Consultative Committee', 'Licensing Authorities', 'Drug Control Laboratories', 'Drug Inspectors'], 'answer' => 2],
            ['text' => 'Which one of the following is an appropriate recommendation for women of childbearing potential/pregnant with epilepsy?', 'options' => ['Initiate folic acid 1-4 mg daily', 'Use combination therapy', 'Replace other antiepileptic medications with low dose of valproate', 'Use the maximum possible doses'], 'answer' => 0],
            ['text' => 'A 45-year-old female farmer is taken to the emergency room. She was found confused and salivating abundantly. Which drug is more appropriate to manage her condition?', 'options' => ['Methanechol', 'Edrophonium', 'Neostigmine', 'Atropine'], 'answer' => 3],
            ['text' => 'A 45-year-old overweight man came to ambulatory care unit for a diabetes management. He has been treated with metformin with poor blood glucose control. What is the most likely long-acting insulin?', 'options' => ['Insulin lispro', 'Insulin aspart', 'Insulin glargine', 'NPH insulin'], 'answer' => 2],
            ['text' => 'Which antihypertensive drug has direct vasodilator mechanism of action?', 'options' => ['Labetalol', 'Fenoldopam', 'Hydralazine', 'Methyldopa'], 'answer' => 2],
            ['text' => 'A 56-year-old black man with uncontrolled hypertension. Which of the following drug will have limited efficacy in the treatment of this patient?', 'options' => ['Methyldopa', 'Pindolol', 'Hydralazine', 'Labetalol'], 'answer' => 1],
            ['text' => 'A 42-year-old male patient with heart failure and chronic kidney disease... What is the next most appropriate recommendation in responding to this request?', 'options' => ['Start Spironolactone', 'Consider co-morbidities and lab findings', 'Family history investigation', 'Availability check'], 'answer' => 1],
            ['text' => 'GG is a 20-year-old man diagnosed with schizophrenia... When will be the time to assess the clinical response?', 'options' => ['4-6 months', '2-3 weeks', '4-6 weeks', '6 months'], 'answer' => 2],
            ['text' => 'Select antidepressants which has more sexual dysfunction side effect than the others', 'options' => ['Citalopram', 'Paroxetine', 'Bupropion', 'Mirtazapine'], 'answer' => 1],
            ['text' => 'Identify the first line medication for treatment of low back pains?', 'options' => ['Anticonvulsant', 'Antidepressant', 'Acetaminophen', 'Morphine'], 'answer' => 2],
            ['text' => 'A 6-year-old boy is confirmed to have HIV. Which of the following combination ART will be started for him?', 'options' => ['ABC + 3TC + DTG', 'ABC + 3TC + LPV/r', 'ABC + 3TC + EFV', 'TDF + 3TC + DTG'], 'answer' => 0],
            ['text' => 'Which of the following is not a result of activation of the intra-cardiac renin-angiotensin aldosterone system?', 'options' => ['Fibrosis', 'Progressive hyperplasia', 'Cardiac remodeling', 'Progressive hypertrophy'], 'answer' => 1],
            ['text' => 'Mrs. GG is presented to ophthalmologic clinic for her complaint of open-angle glaucoma. Which drug is contraindicated?', 'options' => ['Tropicamide', 'Physostigmine', 'Atropine', 'Pilocarpine'], 'answer' => 2],
            ['text' => 'Why are Low molecular weight heparins preferred over unfractionated heparin?', 'options' => ['Faster to manage for outpatients', 'Better inhibitor of thrombin', 'Does not cause HIT', 'Carries no risk of bleeding'], 'answer' => 0],
            ['text' => 'Which of the following is a reasonable duration of antimicrobial therapy for patients admitted to the hospital with the diagnosis of type-II diabetes mellitus and osteomyelitis?', 'options' => ['1 week', '5 months', '2 weeks', '6 weeks'], 'answer' => 3],
            ['text' => 'Which dosage form is considered enteral?', 'options' => ['Intravenous injection', 'Suppository', 'Intramuscular injection', 'Oral tablet'], 'answer' => 3],
            ['text' => 'Which one of the following ordering approach is most commonly used to organize pharmaceuticals in hospital pharmacy?', 'options' => ['Consumption rate', 'Pharmaceutical orders', 'Pharmacological', 'Aliphatical'], 'answer' => 2],
            ['text' => 'Which one of the following is true about medication allergies?', 'options' => ['Cephalosporins should be avoided', 'If the offending agent is considered medically necessary, induction of drug tolerance is an option', 'Cross-reactive allergy is high', 'Anaphylaxis is a chronic reaction'], 'answer' => 1],
            ['text' => 'Which of the following is a role of Pharmacovigilance?', 'options' => ['Monitoring Drug safety', 'Monitoring Drug price', 'Monitoring pharmacy students', 'Monitoring unethical practices'], 'answer' => 0],
            ['text' => 'From the following non-pharmacologic treatment options for hypertensive patients, differentiate highly effective approach to reduce systolic pressure?', 'options' => ['Dietary sodium restriction', 'Dietary approaches (DASH)', 'Moderation of alcohol consumption', 'Weight reduction'], 'answer' => 3],
            ['text' => 'Which drug is a direct acting cholinomimetic?', 'options' => ['Bethanechol', 'Echothiophate', 'Edrophonium', 'Physostigmine'], 'answer' => 0],
            ['text' => 'Choose the best combination of opioid withdrawal symptoms and its respective treatment regimen', 'options' => ['Diarrhea: clonidine', 'Insomnia: trazodone', 'Abdominal cramps: acetaminophen', 'Muscle aches: dicyclomine'], 'answer' => 1],
            ['text' => 'A child with suspected infection was admitted... she developed symptom of febrile seizure. What will your recommendation for this child?', 'options' => ['Waiting for antibiotic response', 'Phenytoin', 'Phenobarbital', 'Suppository acetaminophen'], 'answer' => 3],
            ['text' => 'Which of the following is a required strategy to improve communication?', 'options' => ['Explain things in complex language', 'Do not use "teach back"', 'Focus on key messages and repeat', 'Do not use patient-friendly educational materials'], 'answer' => 2],
            ['text' => 'A pharmacist acts with honesty and integrity. This is interpreted as:', 'options' => ['Fair balancing', 'Primary obligation to individual patients', 'Duty to tell the truth and to act with conviction of conscience', 'Considering needs stated by the patient'], 'answer' => 2],
            ['text' => 'Which of the following describe the principle that health professionals should act in the best interest of the patient?', 'options' => ['Honesty', 'Autonomy', 'Beneficence', 'Informed Consent'], 'answer' => 2],
            ['text' => 'Which of the following is a technique pharmacists can use to humanize themselves to their patients?', 'options' => ['Delegating tasks', 'Providing business cards', 'Reading text of a medication bottle', 'Using the patient\'s preferred name'], 'answer' => 3],
            ['text' => 'An 8-year-old child with acute otitis media. What is the preferred empirical antibiotic?', 'options' => ['Benzathine penicillin', 'Erythromycin', 'Ampicillin', 'Amoxicillin'], 'answer' => 3],
            ['text' => 'Mrs. GG came to the hospital... physician prescribed her child otic drops. Counseling for child above 3 years?', 'options' => ['Position child laying down', 'Pull upward and back', 'Pull downward and back', 'Pull upward and back (for <3)'], 'answer' => 1],
            ['text' => 'Identify the correct statement about the pathophysiology of schizophrenia?', 'options' => ['Hyperdopaminergic in mesolimbic', 'Hypodopaminergic in mesocortical', 'Hyperdopaminergic in mesocortical', 'Hypodopaminergic in mesolimbic'], 'answer' => 0],
            ['text' => 'A neonate admitted with neonatal sepsis. Best laboratory parameter used to assess the safety of gentamicin?', 'options' => ['Prothrombin time', 'Platelet count', 'Serum creatinine', 'Blood glucose level'], 'answer' => 2],
            ['text' => 'In acute phase management of ischemic stroke, initiation of one of the following antiplatelet agent within 48 hours results in a decrease in the rate of stroke recurrence risk?', 'options' => ['Prasugrel', 'Aspirin', 'Clopidogrel', 'Warfarin'], 'answer' => 1],
            ['text' => 'Within how many minutes is primary PCI recommended for STEMI patients with contraindications for fibrinolysis?', 'options' => ['30 minutes', '60 minutes', '120 minutes', '180 minutes'], 'answer' => 2],
            ['text' => 'Which one of the following is correct about Integrated Pharmaceutical Logistic System inventory control system?', 'options' => ['No min/max system', 'Facilities report not based on stock', 'Forced order system', 'Emergency order point and review period are triggering points'], 'answer' => 3],
            ['text' => 'Which of the following objective finding for diabetic mellitus is crucial to know the blood glucose level over past 3 months?', 'options' => ['Fasting blood glucose', 'Postprandial blood glucose', 'HbA1c', 'Random blood glucose'], 'answer' => 2],
            ['text' => 'In critical appraisal of clinical literatures, which one of the following question is key to answer the generalization of the results?', 'options' => ['Are the patients in the study representative?', 'Sample size adequate?', 'Results answer research question?', 'What is the research question?'], 'answer' => 0],
            ['text' => 'Four diclofenac tablets were assayed... What is the mean?', 'options' => ['398 mg', '400 mg', '402 mg', '401 mg'], 'answer' => 1],
            ['text' => 'A pharmaceutical analyst wants to measure the agreement between a test value and accepted true value. Which validation parameter?', 'options' => ['Precision', 'Accuracy', 'Linearity', 'Specificity'], 'answer' => 1],
            ['text' => 'Select a disadvantage of coiled or helical shaped packed chromatographic column?', 'options' => ['Cannot be repacked', 'Not compact', 'Not easy to heat', 'Cannot be packed uniformly'], 'answer' => 3],
            ['text' => 'Which technique would be most useful to identify and quantify a known impurity?', 'options' => ['NMR', 'MS', 'HPLC', 'IR'], 'answer' => 2],
            ['text' => 'Advantage of using a diode array detector in UV-Visible spectrophotometry?', 'options' => ['High sensitivity', 'Wide dynamic range', 'Ability to scan multiple wavelengths', 'High resolution'], 'answer' => 2],
            ['text' => 'Karl Fischer method is used in the determination of', 'options' => ['Ash content', 'Bitterness content', 'Moisture content', 'Chemical content'], 'answer' => 2],
            ['text' => 'An instrument used to measure the absorbance of a sample at any wavelength', 'options' => ['Sphygmomanometer', 'Spectrophotometer', 'Slit lamp', 'Centrifuge'], 'answer' => 1],
            ['text' => 'In which of the following applications is HPLC commonly used?', 'options' => ['Separation of proteins', 'Analysis of elemental composition', 'Analysis of volatile compounds', 'Quantification of drug substances'], 'answer' => 3],
            ['text' => 'A purchasing officer purchases... without a renewed license. What indicator is affected?', 'options' => ['Right quantity', 'Right quality', 'Right source', 'Right time'], 'answer' => 2],
            ['text' => 'A client visited to collect folic acid for three months. Most likely condition?', 'options' => ['Genetic defects', 'Malaria', 'Pregnancy', 'Weight loss'], 'answer' => 2],
            ['text' => 'Pharmacist searching for amber ointment jars. What type of drug?', 'options' => ['Hydrophilic', 'Hydrosensitive', 'Hydrophobic', 'Photosensitive'], 'answer' => 3],
            ['text' => 'Sterilization method which kills microbes by dehydration of microbial cell.', 'options' => ['Ionizing radiation', 'Filtration', 'Dry heat sterilization', 'Gas sterilization'], 'answer' => 2],
            ['text' => 'Best way to classify stock for store keeper and dispenser?', 'options' => ['Dosage form', 'Commodity code', 'Alphabetic order', 'Therapeutic category'], 'answer' => 3],
            ['text' => 'What class of drug is most likely given fast track registration in Ethiopia?', 'options' => ['Anti-Diabetic', 'Anti-Parkinson', 'Anti-Tuberculosis', 'Anti-Hypertensive'], 'answer' => 2],
            ['text' => 'Qualification required for promoting CBC machine?', 'options' => ['Pharmacy', 'Biology', 'Biomedical engineering', 'Chemistry'], 'answer' => 2],
            ['text' => 'A pharmacist refused to use packaging material. Why?', 'options' => ['Container releases substance', 'Not reactive', 'Cleaning SOPs', 'Sterilized'], 'answer' => 0],
            ['text' => 'Best data collection for in-depth perception of traditional medicines?', 'options' => ['Interview guide', 'Observation', 'Document analysis', 'Questionnaire'], 'answer' => 0],
            ['text' => 'Best way to report an ADR?', 'options' => ['Designated reporting form', 'Letter', 'Telling professionals', 'Email'], 'answer' => 0],
            ['text' => 'How to arrange products in FEFO system?', 'options' => ['Near expiry on top', 'Shorter expiry to front', 'Newly arriving to front', 'Received first to front'], 'answer' => 1],
            ['text' => '300 bottles of Paracetamol reported... What is the logistics data?', 'options' => ['Stock on hand', 'Consumption', 'Dispensed to user', 'Stock rotation'], 'answer' => 0],
            ['text' => 'Storage condition for beclomethasone dipropionate concentrate?', 'options' => ['Cool', 'Hot', 'Cold', 'Room'], 'answer' => 0],
            ['text' => 'Most common task of pharmacists in community pharmacies?', 'options' => ['Compounding', 'Drug administration', 'Dispensing', 'Drug regulation'], 'answer' => 2],
            ['text' => 'Acquiring pharmaceuticals through compounding, purchasing and donations.', 'options' => ['Purchasing', 'Procurement', 'Distribution', 'Quantification'], 'answer' => 1],
            ['text' => 'Sterilization method applying 121°C for 15 minutes?', 'options' => ['Filtration', 'Dry heat', 'Steam', 'Radiation'], 'answer' => 2],
            ['text' => 'Problem expected if gowning/degowning are done in the same room?', 'options' => ['Cross contamination', 'Product mix-up', 'Increased moisture', 'Inadequate ventilation'], 'answer' => 0],
            ['text' => 'Primary role of alkaloids and glycosides?', 'options' => ['Reproduction', 'Protection', 'Survival', 'Growth'], 'answer' => 1],
            ['text' => 'Traditional medicine system "like cures like"?', 'options' => ['Aromatherapy', 'Ayurveda', 'Naturopathy', 'Homeopathy'], 'answer' => 3],
            ['text' => 'Excipient for flexibility of capsule shell?', 'options' => ['Glidant', 'Binder', 'Plasticizer and water', 'Disintegrant'], 'answer' => 2],
            ['text' => 'When was DACA re-structured as EFMHACA?', 'options' => ['1964', '1999', '1995', '2010'], 'answer' => 3],
            ['text' => 'Not a risk factor of stroke?', 'options' => ['Hypertension', 'Low birth weight', 'Diabetes Mellitus', 'Optimize head of bed'], 'answer' => 3],
            ['text' => 'Outcome of drug metabolism except?', 'options' => ['Inactive to active', 'Active to active', 'Active to toxic', 'Polar to non-polar'], 'answer' => 3],
            ['text' => 'Except for one, all strategies lower medicine costs.', 'options' => ['Taxes reduction', 'Competition', 'Generic substitution', 'None of the above'], 'answer' => 3],
            ['text' => 'Thrombocytopenia in response to anticoagulant?', 'options' => ['Dabigatran', 'Warfarin', 'Prasugrel', 'Unfractionated Heparin'], 'answer' => 3],
            ['text' => 'Surfactants with HLB 7-9 suitable for?', 'options' => ['Non-diffusible', 'Poorly wettable', 'Diffusible', 'Polymorphic'], 'answer' => 1],
            ['text' => 'Purpose of medication reconciliation?', 'options' => ['Ensure correct med/dosage', 'Manage inventory', 'Provide pharm advice', 'Provide med advice'], 'answer' => 0],
            ['text' => 'Advantage of combining beta blockers with nitrates?', 'options' => ['Bradycardia blocked', 'Tachycardia blocked', 'Nitrates effect', 'Beta-blockers'], 'answer' => 1],
            ['text' => 'Herbal remedies available in all forms EXCEPT?', 'options' => ['Tinctures', 'Standardized', 'Freeze-dried', 'Injectable'], 'answer' => 3],
            ['text' => 'Shift led to decreased intensity of absorption?', 'options' => ['Bathochromic', 'Hyperchromic', 'Hyposchromic', 'Hypochromic'], 'answer' => 2],
            ['text' => 'Antiretroviral for HIV/HBV co-infection?', 'options' => ['Zidovudine', 'Abacavir', 'Tenofovir', 'Nevirapine'], 'answer' => 2],
            ['text' => 'Why do medicine policy objectives differ by country?', 'options' => ['Healthcare structure', 'Pharmacist/physician number', 'Regulatory capacity', 'All of the above'], 'answer' => 3],
            ['text' => 'Not recommended in meningitis workup?', 'options' => ['Lumbar puncture', 'Delay antibiotics', 'CBC', 'Steroids'], 'answer' => 1],
            ['text' => 'Not true about CAP in patients with no hospitalization?', 'options' => ['Streptococcus pneumoniae', 'Macrolides', 'Ceftazidime', '72 hour change'], 'answer' => 2],
            ['text' => 'Time-dependent antibiotics eradication function of?', 'options' => ['Slow rate', 'Frequent administration', 'Post antibiotic effect', 'Large dose'], 'answer' => 1],
            ['text' => 'False about ultimate question in systematic approach?', 'options' => ['Actual question', 'It is optional', 'Helpful categorize', 'Common agreement'], 'answer' => 1],
            ['text' => 'False about acute coronary syndrome?', 'options' => ['Angina exertion hallmark', 'Atherosclerosis major cause', 'STEMI more severe', 'Aspirin+Clopidogrel prevent'], 'answer' => 0],
            ['text' => 'Specific to neonatal meningitis?', 'options' => ['S. pneumoniae', 'H. influenza', 'Group B streptococci', 'E.coli'], 'answer' => 2],
            ['text' => 'Phenobarbital + warfarin?', 'options' => ['Decrease warfarin', 'Increase bleeding', 'Decrease phenobarbital', 'Increase phenobarbital'], 'answer' => 0],
            ['text' => 'Regimen for pregnant female with active TB?', 'options' => ['Isoniazid, rifampin, pyrazinamide', 'Isoniazid, rifampin, ethambutol', 'Isoniazid, streptomycin, pyrazinamide', 'Isoniazid, streptomycin, pyrazinamide'], 'answer' => 1],
            ['text' => 'Best treatment for C. difficile?', 'options' => ['Metronidazole', 'Ceftriaxone', 'Doxycycline', 'Vancomycin'], 'answer' => 3],
            ['text' => 'Appropriate treatment approach for HIV/TB?', 'options' => ['Immunologic failure', 'Clinical failure', 'Virologic failure', 'Nonadherence'], 'answer' => 0],
            ['text' => 'Statement about Bronchiectasis?', 'options' => ['Airway widening', 'Cough with mucus/pus', 'Same with Bronchitis', 'Azithromycin'], 'answer' => 1],
            ['text' => 'Purpose of open-ended questions?', 'options' => ['Encourage more info', 'Quickly gather info', 'Avoid misunderstanding', 'Assert authority'], 'answer' => 0],
            ['text' => 'Role of pharmacist in medication management?', 'options' => ['Ensure correct med/dosage', 'Medical examinations', 'ECG', 'Diagnosing'], 'answer' => 0],
            ['text' => 'Recommendation for COPD patient lung function?', 'options' => ['SABA', 'Inhaled Corticosteroid', 'Systemic corticosteroid', 'Head of bed'], 'answer' => 1],
            ['text' => 'Major concern with prednisone long-term?', 'options' => ['Hypertension', 'Stroke', 'Renal insufficiency', 'Osteoporosis'], 'answer' => 3],
            ['text' => 'Not true about ergotamine?', 'options' => ['Treat migraine', 'Not pain reliever', 'Highly toxic', 'Oral bioavailability better than IV'], 'answer' => 3],
            ['text' => 'Diuretic regimen for cirrhosis ascites?', 'options' => ['Furosemide', 'Furosemide+Spironolactone', 'Spironolactone+Furosemide', 'Hydrochlorothiazide'], 'answer' => 2],
            ['text' => 'Asthmatic patient daily shortness of breath. Recommendation?', 'options' => ['SABA prn', 'Low dose ICS', 'Low dose ICS+LABA', 'Medium dose ICS+LABA'], 'answer' => 1],
            ['text' => 'Corticosteroid with high antiinflammatory and minimal BP effects?', 'options' => ['Cortisone', 'Hydrocortisone', 'Dexamethasone', 'Prednisone'], 'answer' => 2],
            ['text' => 'Reason for essential medicine concept?', 'options' => ['Uneven distribution', 'High prices', 'Safety concerns', 'All of the above'], 'answer' => 3],
            ['text' => 'Hypertension patient proteinuria. Therapy?', 'options' => ['Hydrochlorothiazide', 'Spironolactone', 'Atenolol', 'Lisinopril'], 'answer' => 3]
        ];

        // Ensure we have a topic_id
        $topicId = DB::table('topics')->min('id');
        if (!$topicId) {
            $this->command->error('No topics found - questions.topic_id is a required foreign key.');
            return;
        }

        DB::beginTransaction();
        try {
            // Idempotent: clear previous seed of this exam before re-inserting
            $oldQuestionIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('questions')->whereIn('id', $oldQuestionIds)->delete();

            $order = 1;
            $labels = ['a', 'b', 'c', 'd'];
            foreach ($questions as $q) {
                $qId = DB::table('questions')->insertGetId([
                    'topic_id' => $topicId,
                    'question_text' => $q['text'],
                    'question_type' => 'multiple_choice',
                    'points' => 1,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $i => $optText) {
                    DB::table('question_options')->insert([
                        'question_id' => $qId,
                        'option_label' => $labels[$i] ?? null,
                        'option_text' => $optText,
                        'is_correct' => ($i === $q['answer']) ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('exam_questions')->insert([
                    'exam_id' => $exam->id,
                    'question_id' => $qId,
                    'order_number' => $order++,
                ]);
            }

            DB::commit();
            $this->command->info('Seeded ' . count($questions) . ' questions for exam #' . $exam->id . '.');
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
