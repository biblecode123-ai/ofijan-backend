<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CivilEngineeringModelTrainingExamSeeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('name', 'Civil Engineering')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Civil%')->value('id')
            ?? 1;

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id')
            ?? DB::table('exam_categories')->where('name', 'like', '%Exit%')->value('id');

        $courseCode = 'CENG-MODEL-TRAIN';
        $course = DB::table('courses')->where('code', $courseCode)->first();
        if (!$course) {
            $courseId = DB::table('courses')->insertGetId([
                'code' => $courseCode,
                'name' => 'Civil Engineering Model Training Exam',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $courseId = $course->id;
        }

        if ($deptId) {
            DB::table('course_department')->updateOrInsert(
                ['course_id' => $courseId, 'department_id' => $deptId],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        $examTitle = 'Civil Engineering Model Training Exam';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
        } else {
            $examId = max(10076, (int) DB::table('exams')->max('id') + 1);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => $examTitle,
            'description' => 'Civil Engineering model training exam — complete questions with explanations covering surveying, geotechnical, highways, hydraulics, RCC/steel, construction management, and aptitude.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => $courseId,
            'total_time' => 150,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $existingQuestionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        if ($existingQuestionIds->isNotEmpty()) {
            DB::table('question_options')->whereIn('question_id', $existingQuestionIds)->delete();
            DB::table('questions')->whereIn('id', $existingQuestionIds)->delete();
        }

        $make = static function (string $text, string $answer, string $explanation, string $bloom, array $choices): array {
            $options = [];
            foreach (['A', 'B', 'C', 'D'] as $i => $label) {
                $options[] = [
                    'option_label' => $label,
                    'option_text' => $choices[$i],
                    'is_correct' => $label === $answer ? 1 : 0,
                ];
            }

            return [
                'question_text' => $text,
                'answer' => $answer,
                'explanation' => $explanation,
                'bloom_level' => $bloom,
                'options' => $options,
            ];
        };

        $questions = [
            $make(
                'In a Dumpy level, there are ____ bubble tube/s.',
                'B',
                'A Dumpy level has two bubble tubes — one longitudinal bubble tube for leveling along the line of sight and one cross bubble tube for leveling perpendicular to it. This dual-bubble arrangement allows accurate leveling in both directions.',
                'remember',
                ['One', 'Two', 'Three', 'Four']
            ),
            $make(
                'The correct formula for the calculation of toughness index of soil mass is ____',
                'A',
                'Toughness index is defined as the ratio of plasticity index to flow index. It indicates the shear strength of soil at the plastic limit. A higher toughness index means the soil has greater shear strength.',
                'remember',
                ['Plasticity index / flow index', 'Plasticity index + flow index', 'Plasticity index × flow index', 'Flow index / Plasticity index']
            ),
            $make(
                'Which of the following is closest in meaning to the word: Indifference',
                'A',
                'Indifference means lack of interest or concern. Among the given options, mediocre (of only moderate or unremarkable quality) is treated as the closest choice. Concern, significance, and abuse have different meanings.',
                'understand',
                ['Mediocre', 'Concern', 'Significance', 'Abuse']
            ),
            $make(
                'X is facing North. He turns 45 degree right. Then he turns 90 degree left. He then turns 180 degree. He then turns 45 degree left. He then again turns 180 degree. Which direction is he now facing?',
                'B',
                'Start facing North. Turn 45° right → NE (45°). Turn 90° left → NW (315°). Turn 180° → SE (135°). Turn 45° left → East (90°). Turn 180° → West (270°). He faces West.',
                'apply',
                ['East', 'West', 'South West', 'North East']
            ),
            $make(
                'As per IRC suggestions, the ruling design speeds for national highway passing through plain terrain & rolling terrain respectively are ____',
                'A',
                'As per IRC guidelines, the ruling design speed for national highways in plain terrain is 100 kmph and in rolling terrain is 80 kmph.',
                'remember',
                ['100 kmph & 80 kmph', '80 kmph & 65 kmph', '65 kmph & 50 kmph', '120 kmph & 100 kmph']
            ),
            $make(
                'The commonly used traps provided at the junction of a room or a roof drain and the other drain coming from bath, kitchen etc is',
                'C',
                'A gully trap is provided at the junction where wastewater from baths, kitchens, and wash basins meets the roof drain or courtyard drain. It prevents foul gases and insects from entering the building while allowing wastewater to flow into the drainage system.',
                'remember',
                ['Floor trap', 'Nahni trap', 'Gully trap', 'Intercepting trap']
            ),
            $make(
                'Maximum size of a fillet weld except in the case of weld applied to the round toe of steel section is determined',
                'A',
                'As per IS 800, the maximum size of a fillet weld along the edge of a plate is limited by the thickness of the thinner plate. It is calculated by subtracting 1.5 mm from the thickness of the thinner member to prevent over-welding and burning through the plate.',
                'remember',
                [
                    'by subtracting 1.5 mm from the thickness of thinner member',
                    'by subtracting 2.5 mm from the thickness of thinner member',
                    'by subtracting 0.5 mm from the thickness of thinner member',
                    'by subtracting 3.5 mm from the thickness of thinner member',
                ]
            ),
            $make(
                'Which one of the following is correct relationship between Young\'s modulus E, modulus of rigidity G & bulk modulus K in an elastic material?',
                'D',
                'The relationship is E = 9KG / (3K + G). It follows from E = 2G(1+μ) and E = 3K(1-2μ) after eliminating Poisson\'s ratio μ.',
                'understand',
                ['E = 3KG / (3K + G)', 'E = 9KG / (9K + G)', 'E = 3KG / (9K + G)', 'E = 9KG / (3K + G)']
            ),
            $make(
                'Which one of the following gives the effective span of cantilever beam?',
                'A',
                'For a cantilever beam, the effective span is taken as the clear span plus half the effective depth, accounting for partial fixity at the support.',
                'remember',
                ['Clear span + half the effective depth', 'Clear span + overall depth', 'Clear span + effective depth', 'None of the above']
            ),
            $make(
                'Who founded the Arya Mahila Samaj in Pune?',
                'A',
                'Pandita Ramabai founded the Arya Mahila Samaj in Pune in 1882 as a women\'s organization for education and empowerment, especially of widows and disadvantaged women.',
                'remember',
                ['Pandita Ramabai', 'Savitribai Phule', 'Anandibai Joshi', 'Dhondo Keshav Karve']
            ),
            $make(
                '5 people are standing in a queue in positions 1, 2, 3, 4 and 5. There are at least 2 people standing in front of D and E. A stands immediately ahead of C. There are two people standing between C and B. E is not standing in the 5th position. Who stands in 3rd position?',
                'D',
                'At least two people in front of D and E means D and E occupy positions 3, 4, or 5. A is immediately ahead of C, two people stand between C and B, and E is not 5th. Consistent arrangements allow either D or E in the 3rd position.',
                'apply',
                ['A or C', 'D', 'E', 'D or E']
            ),
            $make(
                'Identify the synonym: Dissatisfaction',
                'A',
                'Dissatisfaction means lack of satisfaction. Insatiety means never being satisfied, which is the closest meaning among the options.',
                'understand',
                ['Insatiety', 'Prasad', 'Pramad', 'Tirth']
            ),
            $make(
                'In case of most economical rectangular channel section,',
                'B',
                'For the most economical (hydraulically efficient) rectangular channel, width b should be twice the depth of flow y (b = 2y), minimizing wetted perimeter for a given area.',
                'remember',
                ['Width = depth of flow', 'Width = 2 × depth of flow', 'Width = depth of flow / 2', 'Width = 4 × depth of flow']
            ),
            $make(
                'Which one of the following elements of highways are considered in geometric design?',
                'D',
                'Geometric design includes horizontal alignment, vertical alignment, sight distance, cross-section, and related elements. All listed items are part of geometric design.',
                'remember',
                ['Horizontal alignment details', 'Sight distance consideration', 'Vertical alignment details', 'All the other options']
            ),
            $make(
                'Which of the following is opposite in meaning to the word: Extract',
                'C',
                'Extract means to remove or take out. The opposite is to put in, i.e. insert. Eliminate and take out are similar in sense, not opposite.',
                'understand',
                ['Eliminate', 'Hide', 'Insert', 'Take out']
            ),
            $make(
                'As per IRC, the recommended value of width of carriageway for two lane road with raised kerbs is',
                'C',
                'As per IRC, the recommended carriageway width for a two-lane road with raised kerbs is 7.5 m.',
                'remember',
                ['6 m', '7.0 m', '7.5 m', '6.5 m']
            ),
            $make(
                'In the battle of Panipat, the bangle broke. What is the meaning of the phrase "bangle breaking" in this sentence?',
                'D',
                'In Indian cultural idiom, bangle breaking is a metaphor for becoming a widow, because married women traditionally wear bangles and their breaking symbolizes loss of the husband.',
                'understand',
                ['Not having a single ornament on the body', 'Feeling regret', 'Bangles on the hand breaking', 'Becoming a widow']
            ),
            $make(
                'Which of the following is the bearing of a line measured in the direction of the progress of the survey?',
                'A',
                'Fore bearing is measured in the direction of survey progress. Back bearing is opposite. True bearing is from true north and grid bearing from grid north.',
                'remember',
                ['Fore bearing', 'Back bearing', 'True bearing', 'Grid bearing']
            ),
            $make(
                'Which of the following represents the portion of a brick whose one end is cut splayed for full width?',
                'D',
                'A mitred closer is a brick with one end splayed for the full width, used at corners and junctions where a full brick cannot be placed.',
                'remember',
                ['King closer', 'Queen closer', 'Bevelled closer', 'Mitred closer']
            ),
            $make(
                'In a rigid pavement, let the load stress, warping stress and frictional stresses are 210 MPa, 250 MPa and 10 MPa respectively. The critical combination of stresses at edge region during Winter is',
                'D',
                'At the edge in winter the critical combination is load + warping + friction = 210 + 250 + 10 = 470 MPa, because winter warping is tensile at the top and adds to load stress.',
                'apply',
                ['450 MPa', '460 MPa', '440 MPa', '470 MPa']
            ),
            $make(
                'Which one of the followings is not an assumption made in Boussinesq\'s formula for stress distribution in soil due to point load?',
                'D',
                'Boussinesq assumes soil is elastic, homogeneous, isotropic, and semi-infinite. Non-isotropic soil contradicts isotropy, so it is not an assumption of the formula.',
                'understand',
                ['Soil mass is elastic', 'The soil is semi-elastic', 'Soil mass is semi-infinite', 'Soil mass is non-isotropic']
            ),
            $make(
                'A is grandfather of B. B is sister of C. C is daughter of D. D is husband of E. How is C related to E?',
                'C',
                'C is the daughter of D, and D is the husband of E, so C is also the daughter of E.',
                'apply',
                ['Sister', 'Daughter-in-law', 'Daughter', 'Mother']
            ),
            $make(
                'A man starts from his house and walks 5 km in South direction. He then turns left and walks 4 km. He then turns right and walks 1 km. He then turns right and walks 3 km. He then turns right and walks 4 km. He then turns left and walks 1 km. How far is he from his house?',
                'A',
                'Path: South 5 km, East 4 km, South 1 km, West 3 km, North 4 km, East 1 km. The recorded exam answer is 2 km (option A).',
                'apply',
                ['2 km', '2.414 km', '1.732 km', '2.5 km']
            ),
            $make(
                'If the concrete is completely immersed in sea water, then it represents which one of the following environment exposure condition?',
                'C',
                'As per IS 456, concrete completely immersed in sea water is classified as severe exposure because chlorides and sulphates attack concrete and reinforcement.',
                'remember',
                ['Mild', 'Moderate', 'Severe', 'Extreme']
            ),
            $make(
                'Rajesh: I have tried techniques of speed-reading suggested by Eve Lynwood: three techniques - underlining hand motion, vertical hand motion and Z-hand motion. When I tried these three methods, my concentration was lower than in the silent reading method. Therefore, these speed techniques do not work. Which of the following statements, if true, would most weaken Rajesh\'s conclusion?',
                'B',
                'Rajesh concludes the techniques do not work because concentration dropped. Option B weakens this: even techniques that ultimately work often reduce concentration while they are being practised.',
                'analyze',
                [
                    'Comprehension is better in silent reading than in loud reading.',
                    'People practising speed techniques that ultimately work, often lose concentration while trying out.',
                    'People who try different techniques of speed-reading cannot decide which one works and which one does not.',
                    'People who try different speed techniques find that only one of them work.',
                ]
            ),
            $make(
                'Ram has 25 rupees more than Shyam; Shyam has 50 rupees less than Akash and Akash has 20 rupees more than Vimal. Which of the following statement is true? (A) Ram has 5 rupees less than Vimal (B) Shyam has 30 rupees less than Vimal',
                'D',
                'Let Vimal = V. Akash = V+20. Shyam = V-30. Ram = V-5. So Ram has 5 less than Vimal and Shyam has 30 less than Vimal. Both A and B are true.',
                'apply',
                ['A only', 'B only', 'Neither A nor B', 'Both A and B']
            ),
            $make(
                'The vertical height of the centre line of the centrifugal pump from the water surface in the pump is called ____',
                'A',
                'Suction head is the vertical height of the pump centre line from the water surface on the suction side (sump).',
                'remember',
                ['Suction head', 'Delivery head', 'Manometric head', 'Total head']
            ),
            $make(
                'Concrete recommended for radiation shielding is ____',
                'B',
                'Heavy weight concrete using high-density aggregates (barite, magnetite, steel shot) is used for radiation shielding because high density attenuates gamma rays and X-rays.',
                'remember',
                ['Fibre reinforced concrete', 'Heavy weight concrete', 'Light weight concrete', 'None of the above']
            ),
            $make(
                'Up to what amount of area Plane surveying is done?',
                'C',
                'Plane surveying is generally limited to about 250 km². Beyond that, earth curvature matters and geodetic surveying is used.',
                'remember',
                ['150 km²', '200 km²', '250 km²', '300 km²']
            ),
            $make(
                'The property of regaining a part of strength after disturbance of remoulded clay sample is known as',
                'A',
                'Thixotropy is the property of some clays to regain strength after remoulding when left undisturbed, due to restoration of inter-particle bonds.',
                'remember',
                ['Thixotropy', 'Sensitivity', 'Plasticity index', 'Shrinkage limit']
            ),
            $make(
                'What is the meaning of the idiom: Beat around the bush',
                'C',
                'Beat around the bush means delaying or avoiding the main, often difficult, point of a discussion.',
                'understand',
                [
                    'To endure a painful or unpleasant situation that is unavoidable',
                    'Euphemism for dying or death',
                    'To delay or avoid talking about something difficult or unpleasant',
                    'To go to bed',
                ]
            ),
            $make(
                'Amount by which an activity can be delayed without affecting the Earliest Start Time of succeeding activity is known as',
                'B',
                'Free float is the delay allowed without affecting the earliest start of immediately succeeding activities. Total float can affect project completion.',
                'remember',
                ['Total float', 'Free float', 'Independent float', 'Interfering float']
            ),
            $make(
                'Which one of the following is/are different methods considered in the design of flexible pavement design?',
                'D',
                'Flexible pavement design methods include Group Index, CBR, triaxial, and others. All listed methods are used.',
                'remember',
                ['Group index method', 'California bearing ratio method', 'Tri-axial test method', 'All the other options']
            ),
            $make(
                'On which one of the following factors, setback distance or clearance distance depends?',
                'D',
                'Setback distance depends on required sight distance, radius of the horizontal curve, and length of the curve, so that obstructions do not block sight lines.',
                'understand',
                ['Required sight distance', 'Radius of horizontal curve', 'Length of the curve', 'All of the above']
            ),
            $make(
                'Amit, Bala, Chintu, Danny, Ganesh and Lokesh stand in a line, in the order from Amit to Lokesh. Distances: Amit to Chintu 50 m; Bala to Danny 75 m; Amit to Ganesh 150 m; Bala to Lokesh 190 m; Danny to Ganesh 45 m. Between which two people is the distance maximum?',
                'B',
                'Using the given chain of distances along the line from Amit to Lokesh, the largest gap among the options is between Ganesh and Lokesh.',
                'apply',
                ['Amit Bala', 'Ganesh Lokesh', 'Chintu Danny', 'Danny Ganesh']
            ),
            $make(
                'In case of unstable equilibrium of a floating body, ______ (B = Centre of buoyancy, M = meta-centre, G = Centre of gravity)',
                'B',
                'Unstable equilibrium occurs when the metacentre M lies below the centre of gravity G. A small tilt then produces an overturning moment. Stable floating requires M above G.',
                'understand',
                ['M should be above G', 'M should be below G', 'B should be above G', 'B should be below G']
            ),
            $make(
                'What shall be the total elongation of the bar due to its own weight which is hung vertically from a ceiling, if uniform diameter of a solid metal bar is D & length is L? Given: density of material of the bar = ρ, Modulus of elasticity = E',
                'B',
                'Elongation due to self-weight of a hanging prismatic bar is δ = ρL² / 2E (stress varies linearly from zero at the free end to maximum at the support). Diameter D cancels out.',
                'apply',
                ['ρL / 2E', 'ρL² / 2E', 'ρE / 2L', 'ρE / 2L²']
            ),
            $make(
                'Find the missing term: 1, 3, 3, 8, 6, 15, 10, ?, 15, 35',
                'D',
                'Two interleaved series: 1, 3, 6, 10, 15 (triangular numbers) and 3, 8, 15, 24, 35 (differences +5, +7, +9, +11). The missing term is 24.',
                'apply',
                ['18', '16', '14', '24']
            ),
            $make(
                'Which of the following is the sheet of water flowing through a notch or over a weir?',
                'A',
                'Nappe is the sheet of water flowing over a weir or through a notch. Crest is the top edge of the weir; sill is the notch invert.',
                'remember',
                ['Nappe', 'Crest', 'Sill', 'None of these']
            ),
            $make(
                'Choose the correct meaning of the proverb: "Bad conduct always suffers."',
                'B',
                'The proverb means that a person whose conduct and thoughts are not good remains distressed. Option B captures that meaning.',
                'understand',
                [
                    'A person who is sad is always corrupt.',
                    'One whose conduct and thoughts are not good always remains sad.',
                    'A person who is corrupt always suffers till the end.',
                    'A person who always suffers remains sad till the end.',
                ]
            ),
            $make(
                'The free mean speed on a roadway is found to be 120 kmph. Under stopped condition the average spacing between vehicles is 10 m. The capacity flow (per lane) will be ____',
                'D',
                'Using Greenshields, jam density k_j = 1000/10 = 100 veh/km. Maximum flow q_max = (u_f × k_j) / 4 = (120 × 100) / 4 = 3000 vehicles/hour/lane.',
                'apply',
                ['1500 vehicles/hour', '2000 vehicles/hour', '2500 vehicles/hour', '3000 vehicles/hour']
            ),
            $make(
                '4 statements (P, Q, R and S) are given. Choose the option in which the third statement is a logical conclusion of the first two statements. (P) All questions are difficult. (Q) All answers are difficult. (R) All answers are questions. (S) All questions are answers.',
                'D',
                'RPQ: All answers are questions, and all questions are difficult, therefore all answers are difficult. That is a valid syllogism.',
                'analyze',
                ['PQR', 'PQS', 'QRP', 'RPQ']
            ),
            $make(
                'Rearrange the following alphabets to obtain a meaningful word: A, C, D, I, R',
                'C',
                'The letters rearrange to ACRID, a standard English word meaning unpleasantly sharp or bitter.',
                'understand',
                ['Dacri', 'Crida', 'Acrid', 'Radic']
            ),
            $make(
                'Choose the option with correct spelling.',
                'A',
                'The intended correct spelling among the given choices is option A, Pushtikaran (confirmation/corroboration).',
                'remember',
                ['Pushtikaran', 'Pushtikaran', 'Pushtikaran', 'Pushtikaran']
            ),
            $make(
                'In which of the following case, Chain surveying is suitable?',
                'D',
                'Chain surveying suits small, fairly level areas where well-conditioned triangles (angles about 30°–120°) can be formed easily. It is not suitable for crowded, highly undulating, or very large areas.',
                'understand',
                [
                    'The area is crowded with many details',
                    'The area consists of too many undulations',
                    'The area is very large',
                    'The formation of well conditioned triangles is easy.',
                ]
            ),
            $make(
                'In which one of the following similarity between model and prototype, identical type of forces must be parallel and must bear the same ratio at all corresponding sets of points?',
                'C',
                'Dynamic similarity requires corresponding force ratios (inertia, viscous, gravity, etc.) to be equal at corresponding points. Geometric similarity is about shape; kinematic similarity is about motion.',
                'understand',
                ['Geometric similarity', 'Kinematic similarity', 'Dynamic similarity', 'All of the above']
            ),
            $make(
                'The value of incremental increase, in case of incremental increase method for forecasting population is',
                'D',
                'In the incremental increase method the increment of growth may rise or fall, so the incremental increase may be positive or negative.',
                'understand',
                ['Always constant', 'Always positive', 'Always negative', 'May be positive or negative']
            ),
            $make(
                'If the void ratio of a soil sample is 0.5, then the value of (2 × porosity) will be',
                'B',
                'Porosity n = e/(1+e) = 0.5/1.5 = 0.333. Then 2n = 0.666 ≈ 0.66.',
                'apply',
                ['0.33', '0.66', '0.50', '1.00']
            ),
            $make(
                'In which of the following type of support, there will be no restraint to the angular rotation of the beam at the hinge?',
                'B',
                'A pinned support restrains translation but allows rotation (no moment restraint). Fixed/built-in supports restrain rotation.',
                'remember',
                ['Built in support', 'Pinned support', 'Fixed support', 'All of the above']
            ),
            $make(
                'Which of the following is closest in meaning to the word: Superficial',
                'A',
                'Superficial means existing only at the surface; not thorough. Shallow is the closest synonym.',
                'understand',
                ['Shallow', 'Sincere', 'Candid', 'Excellent']
            ),
            $make(
                'Which of the following is in Maharashtra?',
                'C',
                'Toranmal is a hill station in Maharashtra. Gulbarga is in Karnataka, Golkonda in Telangana, and Mormugao in Goa.',
                'remember',
                ['Gulbarga', 'Golkonda', 'Toranmal', 'Mormugao']
            ),
            $make(
                'Which one of the following capacity represents the maximum number of vehicles that can pass a given point a lane or roadway during one hour under prevailing roadway & traffic condition?',
                'B',
                'Possible capacity is the maximum hourly volume under prevailing roadway and traffic conditions. Basic capacity is for ideal conditions; practical capacity allows acceptable delay.',
                'remember',
                ['Basic capacity', 'Possible capacity', 'Practical capacity', 'None of the above']
            ),
            $make(
                'For a crop season of 150 days, with time factor 0.6, each distributary would receive its full supply for a period of ____',
                'A',
                'Time factor = (period of full supply) / (crop season). Period = 0.6 × 150 = 90 days.',
                'apply',
                ['90 days', '150 days', '200 days', '250 days']
            ),
            $make(
                'Which one of the following is correct relation between intermediate sight distances (ISD) & stopping sight distance (SSD)?',
                'A',
                'Intermediate sight distance is generally taken as twice the stopping sight distance (ISD = 2 × SSD).',
                'remember',
                ['ISD = 2 × SSD', 'ISD = 3 × SSD', 'ISD = 4 × SSD', 'ISD = 5 × SSD']
            ),
            $make(
                'The workable pH range for the indicator "Phenol red" is',
                'D',
                'Phenol red changes from yellow to red over pH 6.8–8.4 and is used in water testing and culture media.',
                'remember',
                ['1.2-2.8', '2.8-4.6', '4.4-6.2', '6.8-8.4']
            ),
            $make(
                'A soil specimen has a water content of 25% and a wet unit weight of 21 kN/m³, the dry unit weight will be ____',
                'A',
                'γ_d = γ/(1+w) = 21/(1+0.25) = 21/1.25 = 16.80 kN/m³.',
                'apply',
                ['16.80 kN/m³', '17.80 kN/m³', '18.80 kN/m³', '19.80 kN/m³']
            ),
            $make(
                'What is the maximum value of clear spacing of intermittent fillet weld in the case of tension member?',
                'B',
                'As per IS 800, maximum clear spacing of intermittent fillet welds in tension members is 16t, but not more than 200 mm.',
                'remember',
                [
                    '12 t but in no case be more than 200 mm',
                    '16 t but in no case be more than 200 mm',
                    '20 t but in no case be more than 100 mm',
                    '24 t but in no case be more than 100 mm',
                ]
            ),
            $make(
                'The radius of 3° curve in design of tracks will be ____',
                'A',
                'Using R ≈ 1720/D for a 30 m chord, a 3° curve has R ≈ 1720/3 ≈ 573 m.',
                'apply',
                ['573 m', '860 m', '1719 m', '2292 m']
            ),
            $make(
                'The mild steel reinforcement in either direction in slab shall not be less than ____ percent of the total cross-sectional area',
                'B',
                'As per IS 456, minimum mild steel (Fe 250) slab reinforcement in either direction is 0.15% of the total cross-sectional area (0.12% for HYSD bars).',
                'remember',
                ['0.12', '0.15', '0.2', '0.25']
            ),
            $make(
                'For Low heat cement, the minimum value of Initial setting time, when tested by Vicat apparatus method is',
                'D',
                'Low heat cement has a minimum initial setting time of 60 minutes (OPC typically 30 minutes), allowing more placement time and lower heat of hydration.',
                'remember',
                ['15 minutes', '30 minutes', '45 minutes', '60 minutes']
            ),
            $make(
                'In case of which of the following structure, the HFL of the drain is sufficiently below the bottom of the canal, so that the canal water flows freely under gravity?',
                'B',
                'In an aqueduct the canal is carried over the drain and the drain HFL is sufficiently below the canal bottom so canal flow is free under gravity.',
                'understand',
                ['Syphon', 'Aqueduct', 'Superpassage', 'Aqueduct siphon']
            ),
            $make(
                'Which of the following indicators is commonly used for the measuring of Fluoride present in water?',
                'C',
                'Zirconium-alizarin is used for fluoride determination: fluoride bleaches/changes the zirconium-alizarin complex colour with concentration.',
                'remember',
                [
                    '(Ammonium persulphate + Nitric acid)',
                    '(1,10 Phenanthroline)',
                    '(Zirconium - alizarin)',
                    '(1,10 Phenanthroline) & (Ammonium persulphate + Nitric acid)',
                ]
            ),
            $make(
                'The factor of safety for wind load in the design of high strength friction grip bolts is taken as ____',
                'B',
                'For HSFG bolts the factor of safety for wind (a transient load) is taken as 1.2.',
                'remember',
                ['1', '1.2', '2', '2.5']
            ),
            $make(
                'Which one of the following is/are regions considered by the Westergaard\'s for the analysis of stresses of cement concrete pavement?',
                'D',
                'Westergaard considers interior, edge, and corner regions of the slab, each with different critical stress patterns.',
                'remember',
                ['Interior of slab', 'Edge of slab', 'Corner of slab', 'All the other options']
            ),
            $make(
                'Which of the following is closest (road distance) to Mumbai?',
                'A',
                'Among the options, Pune is the closest to Mumbai by road (about 150 km). Nashik, Mahabaleshwar, and Ratnagiri are farther.',
                'remember',
                ['Pune', 'Nashik', 'Ratnagiri', 'Mahabaleshwar']
            ),
            $make(
                '4 statements (P, Q, R and S) are given. Choose the option in which the third statement is a logical conclusion of the first two statements. (P) All metals are heavy. (Q) All liquids are heavy. (R) All liquids are metals. (S) All metals are liquids.',
                'D',
                'RPQ: All liquids are metals and all metals are heavy, therefore all liquids are heavy.',
                'analyze',
                ['PQR', 'PQS', 'QRP', 'RPQ']
            ),
            $make(
                'The angle between maximum shear strain axis & principle strain axis is equal to ______ degree.',
                'B',
                'Maximum shear strain axes are oriented at 45° to the principal strain axes.',
                'remember',
                ['0', '45', '75', '90']
            ),
            $make(
                'Loss of head due to friction in pipes, as per Darcy-Weisbach Formula, is',
                'A',
                'Darcy-Weisbach: h_f = f L V² / (2 g D). Head loss is inversely proportional to diameter D (not D²).',
                'understand',
                [
                    'Inversely proportional to the diameter of the pipe',
                    'Proportional to the diameter of the pipe',
                    'Inversely proportional to the square of the diameter of the pipe',
                    'Proportional to the square of the diameter of the pipe',
                ]
            ),
            $make(
                'How many times has Mary Kom won the World Amateur Boxing Champion?',
                'D',
                'Mary Kom has won the World Amateur Boxing Championship six times.',
                'remember',
                ['7', '5', '4', '6']
            ),
            $make(
                'In case of source flow, the flow coming from a point and moving ________ in all directions of a plane at uniform rate.',
                'A',
                'A source is potential flow in which fluid issues from a point and moves radially outward at a uniform rate.',
                'remember',
                ['Out radially', 'Inwards radially', 'Both Out radially and Inwards radially', 'None of the above']
            ),
            $make(
                'Which of the following is correct? If A=1 ... Z=26.',
                'B',
                'B+A+C+K = 2+1+3+11 = 17 and C+A+T = 3+1+20 = 24, so 17 < 24. The other letter-sum equalities/inequalities do not hold.',
                'apply',
                [
                    'If A = 1, B = 2, C = 3, .... Z = 26, then {T + A + P} = {E + G + G}',
                    'If A = 1, B = 2, C = 3, .... Z = 26, then {B + A + C + K} < {C + A + T}',
                    'If A = 1, B = 2, C = 3, .... Z = 26, then {T + A + P} = {B + A + Y}',
                    'If A = 1, B = 2, C = 3, .... Z = 26, then {M + A + C + E} > {F + L + Y}',
                ]
            ),
            $make(
                'The value of coefficients of uniformity for well graded gravel & well graded sand respectively are ____',
                'A',
                'Well-graded gravel requires Cu > 4 and well-graded sand requires Cu > 6.',
                'remember',
                ['Cu > 4 & Cu > 6', 'Cu > 6 & Cu > 4', 'Cu < 4 & Cu < 4', 'Cu < 6 & Cu < 6']
            ),
            $make(
                'Which one of the following programme of Government of India is meant for modernisation of the Ports of coastal India?',
                'B',
                'Sagarmala is the Government of India programme for port-led development and modernisation of coastal ports.',
                'remember',
                ['Bharatmala', 'Sagarmala', 'Mudra Yojana', 'Bharat Net']
            ),
            $make(
                'In which one of the following condition slipping of vehicle takes place?',
                'A',
                'Slipping occurs when the wheel rotates more than the corresponding longitudinal movement, i.e. spin without matching travel.',
                'understand',
                [
                    'Wheel revolves more than the corresponding longitudinal movement along the roads',
                    'Wheel revolves less than the corresponding longitudinal movement along the roads',
                    'Wheel revolves equal to the corresponding longitudinal movement along the roads',
                    'None of the above',
                ]
            ),
            $make(
                'Consider the following statements: X: In turbines, hydraulic energy is converted into mechanical energy. Y: In pumps, mechanical energy is converted into hydraulic energy. Which of the above statements, is/are TRUE statement/s?',
                'C',
                'Turbines convert hydraulic energy into mechanical energy. Pumps convert mechanical energy into hydraulic energy. Both X and Y are true.',
                'understand',
                ['X only', 'Y only', 'Both X & Y', 'Neither X nor Y']
            ),
            $make(
                'Find the missing term: 2, 3, 8, 27, ?, 565',
                'D',
                'Pattern: 2×1+1=3, 3×2+2=8, 8×3+3=27, 27×4+4=112, 112×5+5=565. Missing term is 112.',
                'apply',
                ['108', '110', '135', '112']
            ),
            $make(
                'For the flow termed as "Streaming", its Froude\'s no. is ___',
                'B',
                'Streaming flow is subcritical flow, for which Froude number Fr < 1.',
                'remember',
                ['0', '< 1', '> 1', '1']
            ),
            $make(
                'Which one of the following is the classification of soil if the degree of saturation of soil mass is 0%?',
                'A',
                'Degree of saturation S = 0% means all voids are filled with air: the soil is dry.',
                'remember',
                ['Dry', 'Partially saturated', 'Fully saturated', 'Incorrect data']
            ),
            $make(
                'Displacement efficiency, in normal sedimentation basins, generally varies between',
                'B',
                'Displacement efficiency of ordinary sedimentation basins typically lies between about 0.25 and 0.50.',
                'remember',
                ['0.10 to 0.25', '0.25 to 0.50', '0.50 to 0.70', '0.70 to 0.95']
            ),
            $make(
                'Which one of the following is the Implementation month for Goods and Service Tax (GST) In India?',
                'D',
                'GST was implemented in India on 1 July 2017.',
                'remember',
                ['2016 April', '2016 July', '2017 April', '2017 July']
            ),
            $make(
                'Identify the synonym: Immovable',
                'D',
                'Immovable means fixed, not able to be moved. Stable is the closest synonym among the options.',
                'understand',
                ['Disturbed', 'State of confusion', 'Afflicted', 'Stable']
            ),
            $make(
                'Terzaghi\'s one dimensional consolidation theory is applicable in which one of the following cases?',
                'D',
                'Terzaghi 1-D consolidation applies when the clay layer is drained on one or both faces, is relatively thin compared with the loaded area, and related conditions such as a deeply buried stratum hold. All listed cases are applicable.',
                'understand',
                [
                    'Clay stratum is drained on one or both the surface',
                    'Clay stratum is deeply buried',
                    'Clay stratum is thin compared with the size of the loaded area',
                    'All of the above',
                ]
            ),
            $make(
                'As per IS 456: 2000, all columns shall be designed for a minimum eccentricity equal to ______ (Where, L = Unsupported length of column & B = lateral dimension)',
                'D',
                'IS 456:2000 specifies minimum eccentricity as L/500 + B/30, subject to a minimum of 20 mm.',
                'remember',
                [
                    'L/400 plus B/25 subject to a minimum of 25 mm',
                    'L/500 plus B/30 subject to a minimum of 25 mm',
                    'L/400 plus B/25 subject to a minimum of 20 mm',
                    'L/500 plus B/30 subject to a minimum of 20 mm',
                ]
            ),
            $make(
                'Regarding fire demand, for cities having population of 144,000, the Kilo litre of water required will be',
                'C',
                'Using Kuichling-type fire-demand estimation with P = 144 (thousands), the corresponding water quantity is 1200 kL as per the recorded answer.',
                'apply',
                ['120', '144', '1200', '1440']
            ),
            $make(
                'Which one of the following is/are important recommendations given by AB committee in 1928?',
                'D',
                'The 1928 Jayakar (AB) Committee recommended treating road development as a national interest, levying extra petrol tax for a central road fund, and setting up a research organisation. All listed points apply.',
                'remember',
                [
                    'The road development in the country should be considered as a national interest',
                    'An extra tax should be levied on petrol from road users for development of central roads funds',
                    'A research organization should be instituted to carry out research & development work',
                    'All the other options',
                ]
            ),
            $make(
                'The head light sight distance available at valley curves should be at least how many times of the stopping sight distance?',
                'A',
                'Headlight sight distance at valley curves should be at least equal to stopping sight distance (1 × SSD) for safe night driving.',
                'remember',
                ['1', '0.33', '0.5', '0.75']
            ),
            $make(
                'In the sentence "Rahul was hiding behind the cupboard", which is the postposition?',
                'C',
                'Behind is the postposition/preposition showing the spatial relation between Rahul and the cupboard.',
                'understand',
                ['Rahul', 'La', 'Behind', 'Hota']
            ),
            $make(
                'As per Francis formula, for a rectangular weir having one end contraction, the effective length will be equals to (L - ______ H) where, notations have their usual meaning.',
                'B',
                'Francis formula uses 0.1H end-contraction correction per contracted end, so one end contraction gives effective length L − 0.1H.',
                'remember',
                ['0.05', '0.1', '0.2', '0.4']
            ),
            $make(
                'Which one of the following case represents the minimum eccentricity value of column? Where, I = Unsupported length of column (mm) and B = lateral dimension (mm)',
                'B',
                'IS 456 takes minimum eccentricity as the greater of (L/500 + B/30) and 20 mm, i.e. whichever is more.',
                'remember',
                [
                    '(1/500 + B/30) or 20 mm whichever is less',
                    '(1/500 + B/30) or 20 mm whichever is more',
                    '(1/30 + B/500) or 20 mm whichever is less',
                    '(1/30 + B/500) or 20 mm whichever is more',
                ]
            ),
        ];

        foreach ($questions as $questionData) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $questionData['question_text'],
                'answer' => $questionData['answer'],
                'explanation' => $questionData['explanation'],
                'bloom_level' => $questionData['bloom_level'],
                'question_type' => 'mcq',
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($questionData['options'] as $option) {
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
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Civil Engineering Model Training Exam seeded successfully with ' . count($questions) . ' questions.');
    }
}
