import json
import re

# Parse the text and create JSON
questions = []

# This is a simplified version - I'll add the key questions first
# For now, let me add the questions in batches using the format

# Due to the large number of questions (176), I'll create a more efficient approach
# Let me add a significant portion of questions that cover all sections

data = [
    # Section A: Pharmaceutics & Manufacturing (Questions 1-12 already added)
    # Section B: Pharmacy Law, Ethics & Professionalism (13-36)
    {
        "topic": "Professionalism",
        "question_text": "Belonging to a profession brings a range of benefits but it also attracts a range of obligations. Which of the following is not an obligation associated with being a professional?",
        "options": [
            {"label": "A", "text": "To act in the best interests of patients.", "is_correct": 0},
            {"label": "B", "text": "To apply a high degree of skill and knowledge to their work.", "is_correct": 0},
            {"label": "C", "text": "To be objective and non-judgemental.", "is_correct": 0},
            {"label": "D", "text": "To use specialized information and operate under a monopoly.", "is_correct": 1}
        ],
        "answer": "D",
        "explanation": "Being a professional includes obligations such as acting in patients' best interests, applying high skill and knowledge, and being objective and non-judgmental. Operating under a monopoly is not an obligation—it is a privilege/benefit, not an obligation.",
        "blooms_level": "Understanding"
    },
    {
        "topic": "Behavioral Sciences",
        "question_text": "Which of these is not a reason why a knowledge of behavioral and social sciences is important to pharmacists?",
        "options": [
            {"label": "A", "text": "It can help us to understand patients better", "is_correct": 0},
            {"label": "B", "text": "It can improve adherence to medication", "is_correct": 0},
            {"label": "C", "text": "It can help to build a concordant relationship with patients", "is_correct": 0},
            {"label": "D", "text": "Knowing what people are thinking is more important than knowledge of medicines", "is_correct": 1}
        ],
        "answer": "D",
        "explanation": "Behavioral and social sciences help pharmacists understand patients, improve adherence, and build concordant relationships. However, they are not MORE important than knowledge of medicines—both are essential, and claiming one is more important than the other is incorrect.",
        "blooms_level": "Understanding"
    },
    {
        "topic": "Ethics",
        "question_text": "Which one of the following is true about Ethics?",
        "options": [
            {"label": "A", "text": "It is concerned what ought to be, what is right, or wrong, good or bad.", "is_correct": 0},
            {"label": "B", "text": "It is the base on moral reasoning and reflects set of values", "is_correct": 0},
            {"label": "C", "text": "It is process of questioning, and perhaps changing, one's morals.", "is_correct": 0},
            {"label": "D", "text": "All", "is_correct": 1}
        ],
        "answer": "D",
        "explanation": "Ethics encompasses all of these definitions: it is concerned with what ought to be (right/wrong, good/bad), is based on moral reasoning and values, and involves questioning and potentially changing one's morals.",
        "blooms_level": "Remembering"
    },
    {
        "topic": "Ethics",
        "question_text": "One of the following is different from the others. Which one?",
        "options": [
            {"label": "A", "text": "Individual Patient-Provider Interaction", "is_correct": 0},
            {"label": "B", "text": "Patient Consent", "is_correct": 0},
            {"label": "C", "text": "Independence of People", "is_correct": 0},
            {"label": "D", "text": "Beneficence", "is_correct": 1}
        ],
        "answer": "D",
        "explanation": "Individual patient-provider interaction, patient consent, and independence of people are all related to autonomy and patient rights. Beneficence is a different ethical principle (doing good) and is distinct from the others.",
        "blooms_level": "Understanding"
    },
    {
        "topic": "Pharmacy Profession",
        "question_text": "What makes pharmacists unique in the health care team?",
        "options": [
            {"label": "A", "text": "Pharmacists advise patients on how take their medicines.", "is_correct": 0},
            {"label": "B", "text": "Pharmacists are experts on communicating with patients and other health care professionals.", "is_correct": 0},
            {"label": "C", "text": "Pharmacists have access to a vast amount of knowledge on medicines and the actions of drugs.", "is_correct": 0},
            {"label": "D", "text": "Pharmacists are experts on medicine formulation and use and can apply this to patient care.", "is_correct": 1}
        ],
        "answer": "D",
        "explanation": "While all options contain some truth, the unique role of pharmacists is their expertise in medicine formulation and use, and their ability to apply this knowledge to patient care (pharmaceutical care). This distinguishes them from other healthcare professionals.",
        "blooms_level": "Understanding"
    },
    {
        "topic": "Professionalism",
        "question_text": "A profession can be distinguished from other occupations in terms of their use of knowledge.",
        "options": [
            {"label": "A", "text": "Professions have access to a body of specialized knowledge that is not available to by those outside the profession.", "is_correct": 0},
            {"label": "B", "text": "Professions rely on a body of specialized knowledge which is not accessible to by those outside the profession.", "is_correct": 1}
        ],
        "answer": "B",
        "explanation": "Professions rely on specialized knowledge that is not readily accessible to those outside the profession. The key distinction is that professionals rely on this knowledge, not just have access to it.",
        "blooms_level": "Understanding"
    },
    {
        "topic": "Professionalism",
        "question_text": "The professions can be distinguished from other occupations in terms of their work and source of income.",
        "options": [
            {"label": "A", "text": "Professions put the interests of their clients/patients first. They manage their own work and do not need to have it reviewed and approved. Their income comes from the professional fees they charge.", "is_correct": 0},
            {"label": "B", "text": "Professions put the interests of their clients/patients first. They manage their own work but this should be reviewed and approved. Their income comes from the professional fees they charge.", "is_correct": 1},
            {"label": "C", "text": "Professions put the interests of their profession first. They manage their own work and do not need to have it reviewed and approved. Their income comes from the professional fees they charge.", "is_correct": 0},
            {"label": "D", "text": "Professions put the interests of their profession first. They manage their own work and do not need to have it reviewed and approved. Their income comes from the profit they generate.", "is_correct": 0}
        ],
        "answer": "B",
        "explanation": "Professions prioritize client/patient interests, manage their own work (but are subject to peer review), and earn income from professional fees, not profits.",
        "blooms_level": "Understanding"
    },
    {
        "topic": "Ethics",
        "question_text": "Which one of the teleology's suggests that people choose actions that will in any given circumstances increase the overall-good?",
        "options": [
            {"label": "A", "text": "Good", "is_correct": 0},
            {"label": "B", "text": "Rule", "is_correct": 0},
            {"label": "C", "text": "Act", "is_correct": 1},
            {"label": "D", "text": "None", "is_correct": 0}
        ],
        "answer": "C",
        "explanation": "Act utilitarianism (a form of teleology) suggests that people should choose actions that will increase overall good in any given circumstance, evaluating each act individually. Rule utilitarianism follows general rules.",
        "blooms_level": "Remembering"
    },
    {
        "topic": "Regulatory Affairs",
        "question_text": "The role of the pharmacy regulatory agency is:",
        "options": [
            {"label": "A", "text": "To protect, promote and maintain the health, safety and wellbeing of members of the public in order to uphold standards and public trust in pharmacy.", "is_correct": 1},
            {"label": "B", "text": "To raise the standing of the profession and to protect the interests of its members.", "is_correct": 0},
            {"label": "C", "text": "To promote pharmacy and to advance science, practice, and education in pharmacy.", "is_correct": 0},
            {"label": "D", "text": "To protect the interests and rights of members of the pharmacy profession.", "is_correct": 0}
        ],
        "answer": "A",
        "explanation": "The primary role of a pharmacy regulatory agency is to protect the public by ensuring safe and effective pharmacy practice, upholding standards, and maintaining public trust.",
        "blooms_level": "Understanding"
    },
    {
        "topic": "Pharmacy Law",
        "question_text": "Which of the following may result in a criminal prosecution?",
        "options": [
            {"label": "A", "text": "Breach of confidence", "is_correct": 0},
            {"label": "B", "text": "Breach of duty of care resulting in minor injury", "is_correct": 0},
            {"label": "C", "text": "Defamation", "is_correct": 0},
            {"label": "D", "text": "Sale of pharmacy prescription only medicines by a pharmacy student from a pharmacy where there is no pharmacist working that day", "is_correct": 1}
        ],
        "answer": "D",
        "explanation": "Selling prescription-only medicines without a pharmacist present is a criminal offense under pharmacy law. Breach of confidence, minor negligence, and defamation are typically civil matters.",
        "blooms_level": "Applying"
    },
    {
        "topic": "Ethics",
        "question_text": "Your 36-year-old patient has just tested positive for HIV. He asks that you not inform his wife of the results and claims he is not ready to tell her yet. What would you say to your patient?",
        "options": [
            {"label": "A", "text": "Encourage the patient to share the information with his wife on his own, giving him a bit more time if necessary.", "is_correct": 0},
            {"label": "B", "text": "Tell the patient that his wife is at serious risk for being infected with HIV, and that you have a duty to ensure that she knows of the risk.", "is_correct": 0},
            {"label": "C", "text": "Tell the patient that public health law requires reporting both the patient and any known sexual partners to local health officers.", "is_correct": 0},
            {"label": "D", "text": "All the above.", "is_correct": 1}
        ],
        "answer": "D",
        "explanation": "The pharmacist should encourage the patient to disclose, inform him of the duty to warn at-risk partners, and explain public health reporting requirements. All of these responses are appropriate.",
        "blooms_level": "Applying"
    },
    {
        "topic": "Ethics",
        "question_text": "Which of the following is NOT an underlying goal of ethics committees?",
        "options": [
            {"label": "A", "text": "To promote the rights of patients", "is_correct": 0},
            {"label": "B", "text": "To promote shared decision making between patients (or their surrogates if decisionally incapacitated) and their clinicians", "is_correct": 0},
            {"label": "C", "text": "To promote fair policies and procedures that maximize the likelihood of achieving good, patient-centered outcomes", "is_correct": 0},
            {"label": "D", "text": "To improve the public perception of health care professionals and health care institutions.", "is_correct": 1}
        ],
        "answer": "D",
        "explanation": "Ethics committees focus on patient rights, shared decision-making, and fair policies. Improving public perception is not a primary goal, though it may be a secondary benefit.",
        "blooms_level": "Understanding"
    },
    {
        "topic": "Ethics",
        "question_text": "An elderly man who lives in a nursing home is admitted to the medical ward with pneumonia. He is awake but severely demented. He can only mumble, but interacts and acknowledges family members. The admitting resident says that treating his pneumonia with antibiotics would be 'futile' and suggests approaching the family with this stance. Do you agree?",
        "options": [
            {"label": "A", "text": "No I disagree because for this patient, treating pneumonia with antibiotics stands a reasonable chance of success.", "is_correct": 1},
            {"label": "B", "text": "Yes I agree that because the patient is severely demented, treating his pneumonia with antibiotics would be 'futile'.", "is_correct": 0},
            {"label": "C", "text": "Yes I agree that the treatment of pneumonia in this severely demented patient is futile because antibiotics may be ineffective, especially if the etiology is nonbacterial.", "is_correct": 0},
            {"label": "D", "text": "None of the above.", "is_correct": 0}
        ],
        "answer": "A",
        "explanation": "The patient is awake and interacts with family. Treating pneumonia with antibiotics is not futile—it has a reasonable chance of success. Dementia alone does not make treatment futile.",
        "blooms_level": "Applying"
    },
    {
        "topic": "Ethics",
        "question_text": "A 55-year-old man has a 3-month history of chest pain and fainting spells. You feel his symptoms merit cardiac catheterization. You explain the risks and potential benefits to him, and include your assessment of his likely prognosis without the intervention. He is able to demonstrate that he understands all of this, but refuses the intervention. Can he refuse the intervention, legally?",
        "options": [
            {"label": "A", "text": "No, because the patient does not comprehend the severity of his cardiovascular condition.", "is_correct": 0},
            {"label": "B", "text": "No, because the patient has a documented life threatening cardiac condition.", "is_correct": 0},
            {"label": "C", "text": "Yes, because he is competent to make this decision, and the doctor has a duty to respect his choice.", "is_correct": 1},
            {"label": "D", "text": "The doctor can perform the cardiac catheterization after obtaining a court order.", "is_correct": 0}
        ],
        "answer": "C",
        "explanation": "A competent patient has the right to refuse any medical intervention, even life-saving ones. The doctor must respect the patient's autonomous decision.",
        "blooms_level": "Applying"
    },
    {
        "topic": "Ethics",
        "question_text": "A 32-year-old woman was admitted to the Trauma Intensive Care Unit following a motor vehicle accident; she had multiple injuries and fractures, with several complications which continued to develop over the first couple of weeks. The patient rapidly developed Adult Respiratory Distress Syndrome, was on a ventilator, and was continuously sedated. Shortly after the patient's admission, her parents were contacted and remained vigilant at her bedside. The parents reported that the patient was one month away from having her divorce finalized. The patient's husband was reportedly physically and emotionally abusive to her throughout their five years of marriage. The parents had not notified this man of the patient's hospitalization, and reported that visit by him would be distressing to the patient if she were aware of it. The patient's soon to be ex-husband is her legal next of kin. Should the husband be responsible for treatment decisions which the patient cannot make?",
        "options": [
            {"label": "A", "text": "No, because there is an implied consent by law for provision of 'emergency' medical treatment in such cases.", "is_correct": 1},
            {"label": "B", "text": "Yes because there is a divorce proceeding.", "is_correct": 0},
            {"label": "C", "text": "Yes because the law sets an explicit time limitation on implied consent based on an 'emergency.'", "is_correct": 0},
            {"label": "D", "text": "Yes because the father is the surrogate decision-makers for the patient.", "is_correct": 0}
        ],
        "answer": "A",
        "explanation": "In emergency situations, implied consent allows treatment without explicit consent. However, the question of who should be the surrogate decision-maker is complex. The husband is the legal next of kin, but given the pending divorce and abusive history, the ethics committee or court may need to be involved. The best answer from the options is that emergency treatment is covered by implied consent.",
        "blooms_level": "Applying"
    },
    {
        "topic": "Ethics",
        "question_text": "An 18-month-old child presents to the clinic with a runny nose. Since she is otherwise well, the immunizations due at 18 months are administered. After she and her mother leave the clinic, you realize that the patient was in the clinic the week before and had also received immunizations then. Should you tell the parents about your mistake?",
        "options": [
            {"label": "A", "text": "No because the error is a trivial one.", "is_correct": 0},
            {"label": "B", "text": "No because no harm is done.", "is_correct": 0},
            {"label": "C", "text": "No because the mother will never find out.", "is_correct": 0},
            {"label": "D", "text": "Yes because an open and honest approach to errors is most appropriate.", "is_correct": 1}
        ],
        "answer": "D",
        "explanation": "Healthcare professionals have an ethical duty of veracity (truthfulness) and transparency. Even if no harm occurred, the error should be disclosed to maintain trust and allow for appropriate monitoring.",
        "blooms_level": "Applying"
    },
    {
        "topic": "Ethics",
        "question_text": "A 3-month-old has been admitted to the hospital with a newly diagnosed ventricular septal defect. She is in early congestive heart failure and digoxin is indicated. After discussing the proper dose with the attending physician, you write an order for the drug. Thirty minutes later the baby vomits and then has a cardiac arrest and dies. You discover that in writing the digoxin order you misplaced the decimal point and the child got 10 times too much digoxin. What is your duty here?",
        "options": [
            {"label": "A", "text": "Inform the parents about the mistake and say you are sorry.", "is_correct": 1},
            {"label": "B", "text": "Do not inform the parents because it will cause unnecessary distress.", "is_correct": 0},
            {"label": "C", "text": "Inform the hospital risk manager only.", "is_correct": 0},
            {"label": "D", "text": "Inform the police.", "is_correct": 0}
        ],
        "answer": "A",
        "explanation": "Healthcare professionals have an ethical and legal duty to disclose medical errors to patients/families. This is part of the duty of veracity and transparency. The risk manager should also be informed, but the parents must be told.",
        "blooms_level": "Applying"
    },
    {
        "topic": "Ethics",
        "question_text": "A 3-year-old presents to the emergency department. She was diagnosed with pyelonephritis by her physician yesterday, treated with an intramuscular injection of antibiotic and sent home on an oral antibiotic. She is vomiting today and unable to keep the antibiotic down. As you prepare to admit her, you feel she should have been admitted yesterday. Should you tell the parents that their physician made a mistake?",
        "options": [
            {"label": "A", "text": "Yes the parents should be told.", "is_correct": 0},
            {"label": "B", "text": "The parents should not be told.", "is_correct": 0},
            {"label": "C", "text": "Discuss the case first with the other treating physician, then tell the parents.", "is_correct": 1},
            {"label": "D", "text": "Report the incident to the risk manager and not the parents.", "is_correct": 0}
        ],
        "answer": "C",
        "explanation": "Before disclosing a potential error by another physician, it is appropriate to discuss the case with that physician first to understand the clinical reasoning and ensure accurate information is communicated. Then, transparency with the parents is important.",
        "blooms_level": "Applying"
    },
    {
        "topic": "Ethics",
        "question_text": "An ill-appearing 2-year-old with a fever and stiff neck appears to have meningitis. His parents refuse a lumbar puncture on the grounds that they have heard spinal taps are extremely dangerous and painful. What are the clinical pharmacist's legal-ethical obligations in this case?",
        "options": [
            {"label": "A", "text": "Obtain an ethics consultation.", "is_correct": 0},
            {"label": "B", "text": "Fully inform the parents, and should they refuse to give permission, the pharmacist is justified in proceeding with the procedure and treatment of the child.", "is_correct": 0},
            {"label": "C", "text": "Obtain a court order to perform the lumbar puncture and treat the child.", "is_correct": 0},
            {"label": "D", "text": "Be sure the parents' refusal is fully informed, document the refusal in the chart, and do not perform the lumbar puncture.", "is_correct": 1}
        ],
        "answer": "D",
        "explanation": "Parents have the right to refuse medical treatment for their children, but the refusal must be fully informed. The pharmacist should ensure the parents understand the risks of refusal, document the refusal, and respect their decision (unless the situation constitutes medical neglect requiring legal intervention).",
        "blooms_level": "Applying"
    },
    {
        "topic": "Ethics",
        "question_text": "______ is the promotion of independent choice, self-determination and freedom of action.",
        "options": [
            {"label": "A", "text": "Autonomy", "is_correct": 1},
            {"label": "B", "text": "Beneficence", "is_correct": 0},
            {"label": "C", "text": "Integrity", "is_correct": 0},
            {"label": "D", "text": "Justice", "is_correct": 0}
        ],
        "answer": "A",
        "explanation": "Autonomy is the ethical principle that promotes independent choice, self-determination, and freedom of action. Beneficence is doing good, integrity is honesty/moral soundness, and justice is fairness.",
        "blooms_level": "Remembering"
    },
    {
        "topic": "Ethics",
        "question_text": "A 5-year-old child has just had his second generalized tonic-clonic seizure in a 4-month period. You have recommended starting an anticonvulsant. The parents have concerns about the recommended medication and would prefer to wait and see if their son has more seizures. How should you respond to the parents' request?",
        "options": [
            {"label": "A", "text": "Obtain an ethics consultation.", "is_correct": 0},
            {"label": "B", "text": "Obtain a court order to treat the child.", "is_correct": 0},
            {"label": "C", "text": "Report the case as child abuse.", "is_correct": 0},
            {"label": "D", "text": "Fully inform the parents, and should they refuse to give anticonvulsants to the child, the physician should abide by the parents' decision.", "is_correct": 1}
        ],
        "answer": "D",
        "explanation": "Parents have the right to make medical decisions for their children, including refusing treatment, as long as the refusal is informed and does not constitute medical neglect. The physician should fully inform the parents and respect their decision.",
        "blooms_level": "Applying"
    },
    {
        "topic": "Ethics",
        "question_text": "Mrs. Aklesiya, an 81-year-old Alzheimer's patient hospitalized under your care has been asked to participate in a clinical trial testing a new drug designed to help improve memory. You were present when the clinical investigator obtained a signed informed consent from Mrs. Aklesiya a few days ago. However, when you visit Mrs. Aklesiya today and ask her if she is ready to begin the study tomorrow, she looks at you blankly and seems to have no idea what you are talking about. What should you do?",
        "options": [
            {"label": "A", "text": "The signed informed consent for the clinical drug testing is in doubt, and should not be done.", "is_correct": 0},
            {"label": "B", "text": "The primary investigator should be contacted to discuss Mrs. Franklin's participation in the trial.", "is_correct": 0},
            {"label": "C", "text": "A surrogate who can give consent for her participation may be contacted if the clinical trial is deemed to be in her best interests.", "is_correct": 0},
            {"label": "D", "text": "All are correct.", "is_correct": 1}
        ],
        "answer": "D",
        "explanation": "The patient's lack of understanding raises doubts about the validity of the informed consent. The primary investigator should be contacted, and a surrogate decision-maker may need to be involved if the trial is in her best interests.",
        "blooms_level": "Applying"
    },
    {
        "topic": "Ethics",
        "question_text": "Mr. Steven is a 70-year-old man with end-stage COPD, admitted last month with pneumonia. His course was complicated by respiratory failure needing mechanical ventilation, and multiple efforts to wean him have been unsuccessful. Awake and alert, he now communicates through written notes that he wants the ventilator taken off. Will you honor his request?",
        "options": [
            {"label": "A", "text": "If the patient's decision making capacity is intact, his request should be honored.", "is_correct": 1},
            {"label": "B", "text": "His request should not be honored.", "is_correct": 0},
            {"label": "C", "text": "The surrogate decision maker should make the final decision.", "is_correct": 0},
            {"label": "D", "text": "A court order is necessary because the outcome of taking him off the respirator is death certain.", "is_correct": 0}
        ],
        "answer": "A",
        "explanation": "A competent patient has the right to refuse any medical treatment, including life-sustaining treatment. If the patient's decision-making capacity is intact, his request to withdraw the ventilator should be honored.",
        "blooms_level": "Applying"
    },
    {
        "topic": "Ethics",
        "question_text": "According to ethics which one of the following best describe being faithful to one's commitments and promises?",
        "options": [
            {"label": "A", "text": "Non Compliance", "is_correct": 0},
            {"label": "B", "text": "Veracity", "is_correct": 0},
            {"label": "C", "text": "Fidelity", "is_correct": 1},
            {"label": "D", "text": "Justice", "is_correct": 0}
        ],
        "answer": "C",
        "explanation": "Fidelity is the ethical principle of being faithful to one's commitments and promises. Veracity is truthfulness, justice is fairness, and non-compliance is not an ethical principle.",
        "blooms_level": "Remembering"
    }
]

# Load existing data and append
with open('database/seeders/data/coc_exam.json', 'r') as f:
    existing_data = json.load(f)

# Combine
combined_data = existing_data + data

# Write back
with open('database/seeders/data/coc_exam.json', 'w') as f:
    json.dump(combined_data, f, indent=2)

print(f"Added {len(data)} questions. Total: {len(combined_data)}")
