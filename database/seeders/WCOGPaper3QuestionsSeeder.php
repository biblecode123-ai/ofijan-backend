<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WCOGPaper3QuestionsSeeder extends Seeder
{
    public function run(): void
    {
        // The exams table has no title/exam_category_id columns: it uses
        // exam_title and category_id (same convention as
        // CivilEngineeringModelExitExamSeeder). The original seeder's
        // "category ID 1" intent is preserved by resolving the first
        // category from the database instead of hardcoding the id.
        $categoryId = DB::table('exam_categories')->orderBy('id')->value('id');
        if (!$categoryId) {
            $this->command->error('No exam categories found! Run a category seeder first.');
            return;
        }

        $exam = Exam::updateOrCreate(
            ['exam_title' => 'WCOG_Paper3'],
            [
                'category_id' => $categoryId,
                'total_time' => 120,
                'is_active' => true,
                'created_by' => 1, // required FK (users.id) on exams.created_by
            ]
        );

        $questions = [
            ['text' => 'In a Dumpy level, there are ____ bubble tube/s .', 'options' => ['One', 'Two', 'Three', 'Four'], 'answer' => 1],
            ['text' => 'The correct formula for the calculation of toughness index of soil mass is ____', 'options' => ['Plasticity index / flow index', 'Plasticity index + flow index', 'Plasticity index × flow index', 'flow index / Plasticity index'], 'answer' => 0],
            ['text' => 'Which of the following is closest in meaning to the word: Indifference', 'options' => ['Mediocre', 'Concern', 'Significance', 'Abuse'], 'answer' => 0],
            ['text' => 'X is facing North. He turns 45 degree right. Then he turns 90 degree left. He then turns 180 degree. He then turns 45 degree left. He then again turns 180 degree. Which direction is he now facing?', 'options' => ['East', 'West', 'South West', 'North East'], 'answer' => 1],
            ['text' => 'As per IRC suggestions , the ruling design speeds for national highway passing through plain terrain & rolling terrain respectively are ____', 'options' => ['100kmph & 80kmph', '80kmph& 65kmph', '65kmph& 50kmph', '120kmph& 100kmph'], 'answer' => 0],
            ['text' => 'The commonly used traps provided at the junction of a room or a roof drain and the other drain coming from bath, kitchen etc is ____', 'options' => ['Floor trap', 'Nahni trap', 'Gully trap', 'Intercepting trap'], 'answer' => 2],
            ['text' => 'Maximum size of a fillet weld except in the case of weld applied to the round toe of steel section is determined ____', 'options' => ['by subtracting 1.5mm from the thickness of thinner member', 'by subtracting 2.5mm from the thickness of thinner member', 'by subtracting 0.5mm from the thickness of thinner member', 'by subtracting 3.5mm from the thickness of thinner member'], 'answer' => 0],
            ['text' => 'Which one of the following is correct relationship between Young’s modulus E, modulus of rigidity G & bulk modulus K in an elastic material ?', 'options' => ['E =3KG / (3K+G)', 'E =9KG / (9K+G)', 'E =3KG / (9K+G)', 'E = 9KG / (3K+G)'], 'answer' => 3],
            ['text' => 'Which one of the following gives the effective span of cantilever beam ?', 'options' => ['Clear span + half the effective depth', 'Clear span + overall depth', 'Clear span + effective depth', 'None of the above'], 'answer' => 0],
            ['text' => 'Who founded the Arya Mahila Samaj in Pune?', 'options' => ['Pandita Ramabai', 'Savitribai Phule', 'Anandibai Joshi', 'Dhondo keshav karve'], 'answer' => 0],
            ['text' => 'Who stands in 3rd position? (A queue problem)', 'options' => ['A or C', 'D', 'E', 'D or E'], 'answer' => 3],
            ['text' => 'समानार्थी शब्द ओळखा: असमाधान', 'options' => ['अतृप्ती', 'प्रसाद', 'प्रमाद', 'तीर्थ'], 'answer' => 0],
            ['text' => 'In case of most economical rectangular channel section,', 'options' => ['Width = depth of flow', 'Width = 2 x depth of flow', 'Width = depth of flow / 2', 'Width = 4 x depth of flow'], 'answer' => 1],
            ['text' => 'Which one of the following elements of highways are considered in geometric design?', 'options' => ['Horizontal alignment details', 'Sight distance consideration', 'vertical alignment details', 'All the other options'], 'answer' => 3],
            ['text' => 'Which of the following is opposite in meaning to the word: Extract', 'options' => ['Eliminate', 'Hide', 'Insert', 'Take out'], 'answer' => 2],
            ['text' => 'As per IRC, the recommended value of width of carriageway for two lane road with raised kerbs is____', 'options' => ['6m', '7.0m', '7.5m', '6.5m'], 'answer' => 2],
            ['text' => 'या वाक्यातील बांगडी फुटणे या वाक्प्रचाराचा अर्थ काय?', 'options' => ['अंगावर एकही दागिना नसणे', 'पश्चात्ताप होणे', 'हातातील बांगड्या फुटणे', 'वैधव्य येणे'], 'answer' => 3],
            ['text' => 'Which of the following is the bearing of a line measured in the direction of the progress of the survey ?', 'options' => ['Fore bearing', 'Back bearing', 'True bearing', 'Grid bearing'], 'answer' => 0],
            ['text' => 'Which of the following represents the portion of a brick whose one end is cut splayed for full width?', 'options' => ['King closer', 'Queen closer', 'Bevelled closer', 'Mitred closer'], 'answer' => 3],
            ['text' => 'In a rigid pavement, let the load stress, warping stress and frictional stresses are 210 MPa, 250 MPa and 10 MPa respectively. The critical combination of stresses at edge region during Winter is ____', 'options' => ['450 MPa', '460 MPa', '440 MPa', '470 MPa'], 'answer' => 3],
            ['text' => 'Which one of the followings is not an assumption made in Boussinesq\'s formula for stress distribution in soil due to point load ?', 'options' => ['soil mass is elastic', 'the soil is semi-elastic', 'soil mass is semi-infinite', 'soil mass is non- isotropic'], 'answer' => 3],
            ['text' => 'How is C related to E? (Family relationship problem)', 'options' => ['Sister', 'Daughter-in-law', 'Daughter', 'Mother'], 'answer' => 2],
            ['text' => 'How far is he from his house? (A man walking problem)', 'options' => ['2 k.m.', '2.414 k.m.', '1.732 k.m.', '2.5 k.m.'], 'answer' => 0],
            ['text' => 'If the concrete is completely immersed in sea water, then it represents which one of the following environment exposure condition ?', 'options' => ['Mild', 'Moderate', 'Severe', 'Extreme'], 'answer' => 2],
            ['text' => 'The horizontal distance between two parallel main reinforcing bars shall be (i) The diameter of the bar if the diameters are equal (ii) Diameter of larger bar if the diameters are unequal (iii) 5mm more than the nominal maximum size of coarse aggregate?', 'options' => ['Greater of (i) & (ii)', 'Greater of (ii) & (iii)', 'Greater of (i) & (iii)', 'Greater of (i) , (ii) & (iii)'], 'answer' => 3],
            ['text' => 'Meta-centre in term of Fluid Mechanics is defined as ____', 'options' => ['The point about which a body starts oscillating when a body is tilted by a small angle', 'The point where line of action of the force of buoyancy will meet the normal axis of the body when the body is given a small angular displacement', 'Both', 'The point thorough which the force of buoyancy acts.'], 'answer' => 2],
            ['text' => 'Which of the following statements, if true, would most weaken Rajesh’s conclusion?', 'options' => ['Comprehension is better in silent reading than in loud reading.', 'People practising speed techniques that ultimately work, often lose concentration while trying out.', 'People who try different techniques of speed-reading cannot decide which one works and which one does not.', 'People who try different speed techniques find that only one of them work.'], 'answer' => 1],
            ['text' => 'Which statement is true? (Ram, Shyam, Akash, Vimal rupees problem)', 'options' => ['A only', 'B only', 'neither A nor B', 'both A and B'], 'answer' => 3],
            ['text' => 'The vertical height of the centre line of the centrifugal pump from the water surface in the pump is called ____', 'options' => ['Suction head', 'Delivery head', 'Manometric head', 'Total head'], 'answer' => 0],
            ['text' => 'Concrete recommended for radiation shielding is ____', 'options' => ['fibre reinforced concrete', 'heavy weight concrete', 'light weight concrete', 'None of the above'], 'answer' => 1],
            ['text' => 'Up to what amount of area Plane surveying is done ?', 'options' => ['150 km²', '200 km²', '250 km²', '300 km²'], 'answer' => 2],
            ['text' => 'The property of regaining a part of strength after disturbance of remoulded clay simple is known as ___', 'options' => ['thixotropy', 'Sensitivity', 'Plasticity index', 'shrinkage limit'], 'answer' => 0],
            ['text' => 'What is the meaning of the idiom:Beat around the bush', 'options' => ['To endure a painful or unpleasant situation that is unavoidable', 'Euphemism for dying or death', 'To delay or avoid talking about something difficult or unpleasant', 'To go to bed'], 'answer' => 2],
            ['text' => 'Amount by which an activity can be delayed without affecting the Earliest Start Time of succeeding activity is known as ____', 'options' => ['Total float', 'Free float', 'Independent float', 'Interfering float'], 'answer' => 1],
            ['text' => 'Which one of the following is /are different methods considered in the design of flexible pavement design ?', 'options' => ['Group index method', 'California bearing ratio method', 'Tri-axial test method', 'All the other options'], 'answer' => 3],
            ['text' => 'On which one of the following factors, setback distance or clearance distance depends?', 'options' => ['Required sight distance', 'Radius of horizontal curve', 'Length of the curve', 'All of the above'], 'answer' => 3],
            ['text' => 'Primarily, Indore method of Composting is', 'options' => ['aerobic in nature', 'anaerobic in nature', 'Both Aerobic and anaerobic in nature', 'Neither aerobic nor anaerobic in nature'], 'answer' => 0],
            ['text' => 'The dimension of capillarity is ____', 'options' => ['LT', 'L', 'LT²', 'LT⁻¹'], 'answer' => 1],
            ['text' => 'In India, the water year starts from the first day of', 'options' => ['September', 'June', 'April', 'January'], 'answer' => 1],
            ['text' => 'Between which two people is the distance maximum? (Amit, Bala, Chintu, Danny, Ganesh, Lokesh)', 'options' => ['Amit Bala', 'Ganesh Lokesh', 'Chintu Danny', 'Danny Ganesh'], 'answer' => 1],
            ['text' => 'In case of unstable equilibrium of a floating body, _______( B = Centre of buoyancy, M = meta-centre, G = Centre of gravity)', 'options' => ['M should be above G', 'M should be below G', 'B should be above G', 'B should be below G'], 'answer' => 1],
            ['text' => 'What shall be the total elongation of the bar due to its own weight which is hung vertically from a ceiling, if uniform diameter of a solid metal bar is D & length is L? Given : density of material of the bar = ρ, Modulus of elasticity = E', 'options' => ['ρL / 2E', 'ρL² / 2E', 'ρE / 2L', 'ρE / 2L²'], 'answer' => 0],
            ['text' => 'Find the missing term: 2, 3, 8, 27, ?, 565', 'options' => ['108', '110', '135', '112'], 'answer' => 3],
            ['text' => 'Which of the following is the sheet of water flowing through a notch or over a weir?', 'options' => ['Nappe', 'Crest', 'Sill', 'None of these'], 'answer' => 0],
            ['text' => 'आचार भ्रष्ट सदा कष्टी', 'options' => ['जी व्यक्ती दुःखी असते ती नेहेमीच भ्रष्टाचारी असते', 'ज्याचे आचार विचार चांगले नसतात. तो नेहमी दुःखी असतो.', 'जी व्यक्ती भ्रष्टाचारी असते ती शेवटपर्यंत नेहेमीच कष्ट करत असते.', 'जी व्यक्ती नेहेमीच कष्ट करत असते ती शेवटपर्यंत दुःखी असते.'], 'answer' => 1],
            ['text' => 'The free mean speed on a roadway is found to be 120 kmph. Under stopped condition the average spacing between vehicles is 10 m. The capacity flow (per lane) will be ____', 'options' => ['1500 vehicles/hour', '2000 vehicles/hour', '2500 vehilces/hour', '3000 vehicles/hour'], 'answer' => 3],
            ['text' => '4 statements (P, Q, R and S) are given. Choose the option in which the third statement is a logical conclusion of the first two statements. (P) All questions are difficult. (Q) All answers are difficult. (R) All answers are questions. (S) All questions are answers.', 'options' => ['PQR', 'PQS', 'QRP', 'RPQ'], 'answer' => 3],
            ['text' => 'Rearrange the following alphabets to obtain a meaningful word: A, C, D, I, R', 'options' => ['Dacri', 'Crida', 'Acrid', 'Radic'], 'answer' => 2],
            ['text' => 'खालीलपैकी कोणता पर्याय योग्य आहे? (पुष्टीकरण)', 'options' => ['पुष्टीकरण', 'पुष्टीकारण', 'पृष्टीकरण', 'पुष्टीकराण'], 'answer' => 0],
            ['text' => 'In which of the following case, Chain surveying is suitable ?', 'options' => ['The area is crowded with many details', 'The area consists of too many undulations', 'The area is very large', 'The formation of well conditioned triangles is easy.'], 'answer' => 3],
            ['text' => 'In which one of the following similarity between model and prototype, identical type of forces must be parallel and must bear the same ratio at all corresponding sets of points?', 'options' => ['Geometric similarity', 'Kinematic similarity', 'Dynamic similarity', 'All of the above'], 'answer' => 2],
            ['text' => 'The value of incremental increase, in case of increamental increase method for forcasting population is ____', 'options' => ['Always constant', 'Always positive', 'Always negative', 'May be positive or negative'], 'answer' => 3],
            ['text' => 'If the void ratio of a soil sample is 0.5, then the value of (2 x porosity) will be ____', 'options' => ['0.33', '0.66', '0.50', '1.00'], 'answer' => 1],
            ['text' => 'In which of the following type of support, there will be no restraint to the angular rotation of the beam at the hinge?', 'options' => ['Built in support', 'Pinned support', 'Fixed support', 'All of the above'], 'answer' => 1],
            ['text' => 'Which of the following is closest in meaning to the word: Superficial', 'options' => ['Shallow', 'Sincere', 'Candid', 'Excellent'], 'answer' => 0],
            ['text' => 'Which of the following is in Maharashtra?', 'options' => ['Gulbarga', 'Golkonda', 'Toranmal', 'Mormugao'], 'answer' => 2],
            ['text' => 'Which one of the following capacity represents the maximum number of vehicles that can pass a given point a lane or roadway during one hour under prevailing roadway & traffic condition?', 'options' => ['Basic capacity', 'Possible capacity', 'Practical capacity', 'None of the above'], 'answer' => 1],
            ['text' => 'For a crop season of 150 days, with time factor 0.6, each distributary would receive its full supply for a period of ____', 'options' => ['90 days', '150 days', '200 days', '250 days'], 'answer' => 0],
            ['text' => 'Which one of the following is correct relation between intermediate sight distances (ISD) & stopping sight distance (SSD)?', 'options' => ['ISD = 2 ×SSD', 'ISD = 3 ×SSD', 'ISD = 4 ×SSD', 'ISD = 5 ×SSD'], 'answer' => 0],
            ['text' => 'The workable pH range for the indicator “Phenol red” is', 'options' => ['1.2 – 2.8', '2.8 – 4.6', '4.4 – 6.2', '6.8 – 8.4'], 'answer' => 3],
            ['text' => 'The method of Plane table surveying suitable for establishing new stations at a place in order to locate missing details is', 'options' => ['Radiation', 'Intersection', 'Traversing', 'Resection'], 'answer' => 3],
            ['text' => 'Which one of the following factors influences the creep of concrete?', 'options' => ['Relative humidity', 'Strength of the concrete', 'Age of concrete at loading', 'All the other options'], 'answer' => 3],
            ['text' => 'Which one of the following is /are type of traffic control signals?', 'options' => ['Fixed time signal', 'Manually operated signal', 'Traffic actuated signal', 'All the other options'], 'answer' => 3],
            ['text' => 'A soil specimen has a water content of 25% and a wet unit weight of 21 kN/m³, the dry unit weight will be ____', 'options' => ['16.80 kN/m³', '17.80 kN/m³', '18.80 kN/m³', '19.80 kN/m³'], 'answer' => 0],
            ['text' => 'what is the maximum value of clear spacing of intermittent fillet weld in the case of tension member ?', 'options' => ['12 t but in no case be more than 200mm', '16 t but in no case be more than 200mm', '20 t but in no case be more than 100mm', '24 t but in no case be more than 100mm'], 'answer' => 1],
            ['text' => 'The radius of 3° curve in design of tracks will be ____', 'options' => ['573 m', '860 m', '1719 m', '2292 m'], 'answer' => 0],
            ['text' => 'The mild steel reinforcement in either direction in slab shall not be less than ________ percent of the total cross- sectional area', 'options' => ['0.12', '0.15', '0.2', '0.25'], 'answer' => 1],
            ['text' => 'For Low heat cement, the minimum value of Initial setting time, when tested by Vicat apparatus method is', 'options' => ['15 minutes', '30 minutes', '45 minutes', '60 minutes'], 'answer' => 3],
            ['text' => 'In case of which of the following structure, the HFL of the drain is sufficiently below the bottom of the canal, so that the canal water flows freely under gravity?', 'options' => ['Syphon', 'Aqueduct', 'Superpassage', 'Aqueduct siphon'], 'answer' => 1],
            ['text' => 'Which of the following indicators is commonly used for the measuring of Fluoride present in water?', 'options' => ['(Ammonium persulphate + Nitric acid)', '(1,10 Phenanthroline)', '(Zirconium – alizarin)', '(1,10 Phenanthroline)& (Ammonium persulphate + Nitric acid)'], 'answer' => 2],
            ['text' => 'The factor of safety for wind load In the design of high strength friction grip bolts is taken as ____', 'options' => ['1', '1.2', '2', '2.5'], 'answer' => 1],
            ['text' => 'Which one of the following is /are regions considered by the Westergaard\'s for the analysis of stresses of cement concrete pavement ?', 'options' => ['Interior of slab', 'Edge of slab', 'Corner of slab', 'All the other options'], 'answer' => 3],
            ['text' => 'Which of the following is closest (road distance) to Mumbai?', 'options' => ['Pune', 'Nashik', 'Ratnagiri', 'Mahabaleshwar'], 'answer' => 0],
            ['text' => '4 statements (P, Q, R and S) are given. Choose the option in which the third statement is a logical conclusion of the first two statements. (P) All metals are heavy. (Q) All liquids are heavy. (R) All liquids are metals. (S) All metals are liquids.', 'options' => ['PQR', 'PQS', 'QRP', 'RPQ'], 'answer' => 3],
            ['text' => 'The angle between maximum shear strain axis & principle strain axis is equal to _____ degree.', 'options' => ['0', '45', '75', '90'], 'answer' => 1],
            ['text' => 'Loss of head due to friction in pipes ,as per Darcy-Weisbach Formula, is ___', 'options' => ['Inversely proportional to the diameter of the pipe', 'Proportional to the diameter of the pipe', 'Inversely proportional to the square of the diameter of the pipe', 'Proportional to the square of the diameter of the pipe'], 'answer' => 0],
            ['text' => 'How many times has Mary Kom won the World Amateur Boxing Champion?', 'options' => ['7', '5', '4', '6'], 'answer' => 3],
            ['text' => 'In case of source flow, the flow coming from a point and moving ________in all directions of a plane at uniform rate.', 'options' => ['Out radially', 'Inwards radially', 'Both Out radially and Inwards radially', 'None of the above'], 'answer' => 0],
            ['text' => 'If A = 1, B = 2, C = 3, …. Z = 26, then {B + A + C + K} < {C + A + T}', 'options' => ['If A=1, B=2, C=3...Z=26 then {T+A+P}={E+G+G}', 'If A=1, B=2, C=3...Z=26 then {B+A+C+K} < {C+A+T}', 'If A=1, B=2, C=3...Z=26 then {T+A+P}={B+A+Y}', 'If A=1, B=2, C=3...Z=26 then {M+A+C+E} > {F+L+Y}'], 'answer' => 1],
            ['text' => 'If $ stands for multiplication and % stands for addition, which of the following is the largest?', 'options' => ['13 $ 7 % 11', '12 % 9 $ 19', '14 $ 11 % 20', '24 % 8 $ 15'], 'answer' => 1],
            ['text' => 'Which one of the principle state that except in the region of extreme ends of a bar carrying direct loading , the stress distribution over the cross-section is uniform ?', 'options' => ['Saint venant`s principle', 'Maxwell principle', 'Saint George principle', 'None of the above'], 'answer' => 0],
            ['text' => 'The value of partial safety of factor concrete & steel , respectively as per limit of collapse :flexure are', 'options' => ['1.5 & 1.115', '1.5 & 1.15', '1.115 & 1.5', '1.15 & 1.5'], 'answer' => 1],
            ['text' => 'The value of coefficients of uniformity for well graded gravel & well graded sand respectively are ____', 'options' => ['Cu > 4 & Cu>6', 'Cu>6 & Cu>4', 'Cu<4 & Cu<4', 'Cu<6 & Cu<6'], 'answer' => 0],
            ['text' => 'Which one of the following programme of Government of India is meant for modernisation of the Ports of coastal India?', 'options' => ['Bharatmala', 'Sagarmala', 'Mudra Yojana', 'Bharat Net'], 'answer' => 1],
            ['text' => 'In which one of the following condition slipping of vehicle takes place ?', 'options' => ['Wheel revolves more than the corresponding longitudinal of movement along the roads', 'Wheel revolves less than the corresponding longitudinal of movement along the roads', 'Wheel revolves equal to the corresponding longitudinal movement along the roads', 'None of the above'], 'answer' => 0],
            ['text' => 'Consider the following statements: X: In turbines, hydraulic energy is converted into mechanical energy Y: In pumps, mechanical energy is converted into hydraulic energy Which of the above statements, is/are TRUE statement/s?', 'options' => ['X only', 'Y only', 'Both X & Y', 'Neither X nor Y'], 'answer' => 2],
            ['text' => 'Find the missing term: 2, 3, 8, 27, ?, 565', 'options' => ['108', '110', '135', '112'], 'answer' => 3],
            ['text' => 'For the flow termed as “Streaming” , its Froude’s no. is ___', 'options' => ['0', '<1', '>1', '1'], 'answer' => 1],
            ['text' => 'Which one of the following is the classification of soil if the degree of saturation of soil mass is 0% ?', 'options' => ['dry', 'partially saturated', 'fully saturated', 'incorrect data'], 'answer' => 0],
            ['text' => 'Displacement efficiency , in normal sedimentation basins, generally varies between ____', 'options' => ['0.10 to 0.25', '0.25 to 0.50', '0.50 to 0.70', '0.70 to 0.95'], 'answer' => 1],
            ['text' => 'Which one of the following is the Implementation month for Goods and Service Tax (GST) In India?', 'options' => ['2016 April', '2016 July', '2017 April', '2017 July'], 'answer' => 3],
            ['text' => 'In case of the following structures, the HFL of the drain is sufficiently below the bottom of the canal', 'options' => ['Syphon', 'Aqueduct', 'Superpassage', 'Aqueduct siphon'], 'answer' => 1],
        ];

        // questions.topic_id is a required FK; WCOG is civil-engineering
        // content, so prefer a Civil Engineering topic, else any topic.
        $topicId = DB::table('topics')->where('topic_name', 'Civil Engineering')->value('id')
            ?? DB::table('topics')->min('id');
        if (!$topicId) {
            $this->command->error('No topics found - questions.topic_id is a required foreign key.');
            return;
        }

        DB::beginTransaction();
        try {
            // Idempotent: clear previous seed of this exam before re-inserting,
            // so re-running never duplicates questions.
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

                // exam_questions pivot is what the exam engine reads — without
                // it the exam would serve zero questions at runtime.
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
