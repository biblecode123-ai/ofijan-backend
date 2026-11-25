<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConstructionTechnologyExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10007;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Construction Technology and Management Exit Exam',
            'category_id' => $categoryId,
            'department_id' => 11,
            'total_time' => 120,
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
                'question_text' => 'A horizontal member of stair is known as:',
                'answer' => 'Tread',
                'explanation' => 'Tread is the horizontal part of a stair on which a person steps; the vertical part is the riser.',
                'options' => [
                    ['label' => 'a', 'text' => 'Rise', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Tread', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Step', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Riser', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A current ratio of less than one means:',
                'answer' => 'Current Assets < Current Liabilities',
                'explanation' => 'A current ratio below 1 means current assets are less than current liabilities, indicating that short-term obligations exceed short-term assets.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fixed Assets > Current Assets', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Current Assets < Current Liabilities', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Share Capital > Current Assets', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Current Liabilities < Current Assets', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A steep raised element of a roadway that provides drainage control, roadway edge delineation, right-of-way reduction and delineation of pedestrian walkways is called:',
                'answer' => 'Curbs',
                'explanation' => 'Curbs are raised roadway-edge elements used for drainage control, edge delineation and separation of pedestrian areas.',
                'options' => [
                    ['label' => 'a', 'text' => 'Curbs', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Guardrails', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Pavement Crowns', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Shoulders', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A trench 1 m wide and 3 m deep is excavated and the walls are secured with appropriately driven steel sheets. Workers walking on the heap of earth removed from the trench slip and fall into the trench, causing one of them to have a fractured hand. What is the principal cause of this accident?',
                'answer' => 'A combination of unsafe act and unsafe condition',
                'explanation' => 'The workers were walking on an unsafe spoil heap and the unsafe condition led to the fall. The source answer identifies a combination of unsafe act and unsafe condition.',
                'options' => [
                    ['label' => 'a', 'text' => 'The cause is beyond the control of the site', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Unsafe condition', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Unsafe act', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A combination of unsafe act and unsafe condition', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A worker is carrying reinforcing bars of diameter 20 mm, measuring between 3 m and 4 m, on his bicycle. The bars were projecting about 1.5 m–2 m on both sides longitudinally. While taking a turn at a roundabout, they hit two pedestrians causing scratches to both of them. What is the principal cause of this accident?',
                'answer' => 'Unsafe act',
                'explanation' => 'Carrying long reinforcing bars projecting from a bicycle created an unsafe act that directly exposed pedestrians to the hazard.',
                'options' => [
                    ['label' => 'a', 'text' => 'Unsafe condition', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The cause is beyond the control of the site', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A combination of unsafe act and unsafe condition', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Unsafe act', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Among the documents forming a contract document, the priority of BOQs, specifications and drawings while making interpretations in case of ambiguities among them shall generally be:',
                'answer' => 'The specifications, the drawings and the priced BOQ',
                'explanation' => 'The source gives the general priority as specifications, drawings, then the priced BOQ. Actual contractual precedence can depend on the particular contract conditions.',
                'options' => [
                    ['label' => 'a', 'text' => 'The specification, the priced BOQ and the drawings', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The priced BOQ, the specifications and the drawings', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The drawings, the specification and the priced BOQ', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The specifications, the drawings and the priced BOQ', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Among the following, which one is not an objective for the construction of the dam?',
                'answer' => 'To make sure rains occur periodically',
                'explanation' => 'A dam can provide irrigation, hydropower and water supply, but it cannot make rainfall occur periodically.',
                'options' => [
                    ['label' => 'a', 'text' => 'Providing irrigational facilities', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Generation of hydropower energy', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Providing water supply for domestic and industrial purposes', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To make sure rains occur periodically', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Among the following, who is not interested in financial statement of a company?',
                'answer' => 'Previous employees',
                'explanation' => 'Previous employees are not normally a primary user group of a company\'s financial statements, unlike management, regulators, lenders and other stakeholders.',
                'options' => [
                    ['label' => 'a', 'text' => 'Competitors', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Previous employees', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Regulatory authorities', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Financial institutions', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following, which one is not the advantage of preventive maintenance over corrective maintenance?',
                'answer' => 'High downtime',
                'explanation' => 'Preventive maintenance is intended to reduce unplanned failures and downtime. Therefore high downtime is not an advantage of preventive maintenance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Health and safety of the user can be improved', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'High downtime', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Maintenance can be planned ahead', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Maintenance costs can be reduced by avoiding the cost of consequential damage', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following, which one is not the benefit of Building Information Modeling (BIM)?',
                'answer' => 'It cannot be used for creating as-built documentation for existing buildings',
                'explanation' => 'BIM can support as-built documentation. Therefore the statement that BIM cannot be used for as-built documentation is not a benefit and is the incorrect statement.',
                'options' => [
                    ['label' => 'a', 'text' => 'It cannot be used for creating as-built documentation for existing buildings', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'It helps to eliminate inefficiencies of the construction process', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It helps to integrate schedule and cost data with the analysis and design process', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The data-rich model can be used throughout the life cycle of a building', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'As one of the following factors increases, the project cash flow is affected positively:',
                'answer' => 'Amount of profit margin',
                'explanation' => 'A higher profit margin increases the amount available from each completed unit of work and can improve project cash flow, whereas retention and delayed certification tend to delay receipts.',
                'options' => [
                    ['label' => 'a', 'text' => 'Amount of profit margin', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Retention amount', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Payment certification period', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Under-measurement', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'As per Ethiopian Road Administration, a terrain with hilly or foothill country where the slopes generally have moderate rises and falls with occasional steep slopes is called:',
                'answer' => 'Rolling',
                'explanation' => 'Rolling terrain generally has moderate rises and falls with occasional steeper slopes; the source identifies rolling terrain for the described hilly/foothill condition.',
                'options' => [
                    ['label' => 'a', 'text' => 'Rolling', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Escarpment', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Flat', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Mountainous', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Carelessness is the cause of an accident that can be attributed to:',
                'answer' => 'Individual employee',
                'explanation' => 'Carelessness is an unsafe behavior attributable primarily to the individual employee.',
                'options' => [
                    ['label' => 'a', 'text' => 'Planning', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Supervision', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Individual employee', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Execution of work', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'For a 21.6 cm thick and 100 sq. m concrete floor slab, if the mix proportion is 1:2:3, how many quintals of cement will be required? Assume 1 bag of cement is 0.036 m³.',
                'answer' => 'Source inconsistency',
                'explanation' => 'The source/OCR is inconsistent. Using 21.6 m³ wet concrete and a 1:2:3 mix with a typical dry-volume factor of about 1.54 gives roughly 77 quintals of cement, which is not among the listed choices. The question should be checked against the original source.',
                'options' => [
                    ['label' => 'a', 'text' => '50', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '100', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '16.67', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '36', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'From the following compaction equipment, which one is generally not suitable for use on cohesionless soils?',
                'answer' => 'Sheep foot Rollers',
                'explanation' => 'Sheep-foot rollers are designed mainly for cohesive soils. Granular/cohesionless soils are generally compacted more effectively with smooth-wheel, pneumatic or vibratory rollers.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sheep foot Rollers', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Smooth wheel rollers', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Pneumatic Rubber-Tired Rollers', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Smooth-drum vibratory compactors', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Given the network diagram below, what is the critical path?',
                'answer' => 'Cannot determine',
                'explanation' => 'The network diagram is not available in the extracted source, so the critical path cannot be verified reliably from the choices alone.',
                'options' => [
                    ['label' => 'a', 'text' => 'Start-A-B-C-End', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Start-E-F-G-End', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Start-A-D-G-End', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Start-E-D-C-End', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Given the portion of the network diagram in the right, what is the EF of activity F?',
                'answer' => 'Cannot determine',
                'explanation' => 'The network diagram/preceding activity data are missing from the extracted source, so the earliest finish of activity F cannot be calculated reliably.',
                'options' => [
                    ['label' => 'a', 'text' => '45', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '32', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '61', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '53', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Hydraulic jump depends upon:',
                'answer' => 'Initial fluid speed',
                'explanation' => 'A hydraulic jump is governed by the incoming flow conditions, especially velocity/depth and the corresponding Froude number. Among the choices, initial fluid speed is the intended answer.',
                'options' => [
                    ['label' => 'a', 'text' => 'Volumetric changes', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Initial fluid speed', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Temperature', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Pressure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If the moments induced by slenderness effects weaken a column appreciably, it is referred to as:',
                'answer' => 'Long column',
                'explanation' => 'A slender or long column is significantly affected by slenderness and second-order moments, so it is referred to as a long column.',
                'options' => [
                    ['label' => 'a', 'text' => 'Axially loaded column', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Braced column', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Short column', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Long column', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In a staircase, the continuous set of steps between floors and/or landing is known as:',
                'answer' => 'Flight',
                'explanation' => 'A flight is a continuous series of steps between floors or landings.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tread', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Going', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Flight', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Landing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In bulk excavation, the items on the BoQ differ based on their depth with a multiple of 1.5 m, such as up to 1.5 m, up to 3.0 m and up to 4.5 m. Which one of the following is necessarily true for such categorization?',
                'answer' => 'The productivity varies',
                'explanation' => 'Excavation productivity varies with depth because deeper excavation changes cycle time, access, handling and working conditions.',
                'options' => [
                    ['label' => 'a', 'text' => 'The productivity remains constant', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The productivity decreases', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The productivity increases', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The productivity varies', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In plain areas, the irrigation canals are usually aligned along:',
                'answer' => 'Contour lines',
                'explanation' => 'Contour lines join points of equal elevation. Irrigation canals can be aligned along contours to maintain a relatively uniform gradient where appropriate.',
                'options' => [
                    ['label' => 'a', 'text' => 'Longitudinal profile', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Cross sections', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Contour lines', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Bench marks', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In reinforced rectangular beams, if concrete reaches its maximum design strength before steel reaches its maximum design strength (fyd), this type of failure is called:',
                'answer' => 'Compression failure',
                'explanation' => 'In a compression-controlled reinforced concrete beam, the concrete reaches its limiting compression strain/strength before the tension steel reaches its limiting strength, producing compression failure.',
                'options' => [
                    ['label' => 'a', 'text' => 'Balanced failure', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Shear failure', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Compression failure', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Tension failure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In using wood for construction, knots are considered as:',
                'answer' => 'Defects',
                'explanation' => 'Knots are defects because they interrupt the normal continuity and direction of wood fibres and can reduce strength and quality.',
                'options' => [
                    ['label' => 'a', 'text' => 'Growth rings', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Grain', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Knots', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Defects', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'When all courses of a pavement are either unbound or bound with a bituminous binder, it is called:',
                'answer' => 'Flexible pavement',
                'explanation' => 'Flexible pavement consists of bituminous/asphalt layers over base and subbase layers and can deform somewhat under traffic, unlike rigid concrete pavement.',
                'options' => [
                    ['label' => 'a', 'text' => 'Rigid pavement', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Composite pavement', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Semi-rigid pavement', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Flexible pavement', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'When details of the survey are covered roughly but not accurately in route survey, it is called:',
                'answer' => 'Reconnaissance survey',
                'explanation' => 'Reconnaissance is the initial route survey used to identify feasible alignments and important terrain, drainage and other site features.',
                'options' => [
                    ['label' => 'a', 'text' => 'Reconnaissance survey', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Preliminary survey', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Final location survey', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Detailed survey', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In which of the following areas should precautions be mostly taken for drainage?',
                'answer' => 'Water logged areas',
                'explanation' => 'Waterlogged areas require effective drainage because accumulated water can weaken pavement layers and subgrade.',
                'options' => [
                    ['label' => 'a', 'text' => 'Water logged areas', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Rocky areas', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Dry areas', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Sandy areas', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In your construction project, if you have a maximum of 4 crews for a specific activity and the foreman\'s utilization factor is 0.5 for that specific work, how many foremen are required for that specific activity?',
                'answer' => '2',
                'explanation' => 'Four crews × 0.5 foreman utilization per crew = 2 full-time-equivalent foremen.',
                'options' => [
                    ['label' => 'a', 'text' => '1', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '2', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '3', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '4', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Net working capital means:',
                'answer' => 'Current assets—current liabilities',
                'explanation' => 'Net working capital equals current assets minus current liabilities.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fixed assets—fixed liabilities', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Current assets—non-tangible assets', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Current assets—current liabilities', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Current assets—fixed liabilities', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following does not affect construction project price determination.',
                'answer' => 'Tender evaluation',
                'explanation' => 'Tender evaluation determines which bid is acceptable after bids are received; it is not itself a primary determinant of the construction price.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tender evaluation', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Material selection', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Labor productivity', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Site investigation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following imparts mechanical energy into materials in order to improve their load-carrying ability?',
                'answer' => 'Roller',
                'explanation' => 'A roller is used to compact soil and other pavement/construction layers.',
                'options' => [
                    ['label' => 'a', 'text' => 'Bulldozer', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Roller', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Scraper', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Loader', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following is not the purpose of specification:',
                'answer' => 'It indicates the work schedule',
                'explanation' => 'Specifications primarily define materials, workmanship and quality requirements; they do not normally indicate the detailed project work schedule.',
                'options' => [
                    ['label' => 'a', 'text' => 'It indicates the work schedule', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'It specifies the materials and workmanship', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It gives the contractor\'s profit', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It gives the project cash flow', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following is the maximum distance through which excavated material may be transported without the added cost above the unit bid price in a highway project:',
                'answer' => 'Free Haul',
                'explanation' => 'Free haul is the movement of excavated material within the specified free-haul distance without an additional overhaul charge.',
                'options' => [
                    ['label' => 'a', 'text' => 'Overhaul', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Free Haul', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Lead', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Borrow', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The amount of compaction applied by equipment over a ground cannot be controlled by one of the following:',
                'answer' => 'By the weight of the operator',
                'explanation' => 'Compaction should be controlled using measurable parameters such as density, moisture content and field tests, not by the operator\'s weight.',
                'options' => [
                    ['label' => 'a', 'text' => 'By the weight of the operator', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'By field density tests', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'By moisture content only', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'By the number of passes only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Defects like potholes, corrugation and rutting can be rectified by:',
                'answer' => 'Grading',
                'explanation' => 'Grading restores the surface of an unpaved road by correcting potholes, corrugation, rutting and other surface irregularities.',
                'options' => [
                    ['label' => 'a', 'text' => 'Grading', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Patching', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Reconstruction', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Sealing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Fine aggregates are having a size less than:',
                'answer' => '4.75 mm',
                'explanation' => '4.75 mm is the commonly used boundary sieve for distinguishing fine aggregate from coarse aggregate in standard aggregate classification.',
                'options' => [
                    ['label' => 'a', 'text' => '2.36 mm', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '4.75 mm', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '9.5 mm', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '19 mm', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of resistance is caused by a vehicle moving on a slope?',
                'answer' => 'Grade resistance',
                'explanation' => 'Grade resistance is the component of resistance caused by a vehicle moving up or down a slope, independent of surface friction.',
                'options' => [
                    ['label' => 'a', 'text' => 'Rolling resistance', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Grade resistance', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Wind resistance', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Curve resistance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The minimum depth of boreholes for shallow foundation for buildings is:',
                'answer' => 'Source-dependent',
                'explanation' => 'The source provides choices of 3 m, 5 m, 7 m and 10 m, but the correct minimum borehole depth depends on the applicable code and site/foundation conditions. The answer cannot be confirmed from the supplied question alone.',
                'options' => [
                    ['label' => 'a', 'text' => '3 m', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '5 m', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '7 m', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '10 m', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The property of cement by which it does not expand is called:',
                'answer' => 'Soundness',
                'explanation' => 'Soundness testing checks whether cement remains stable and does not undergo harmful excessive expansion after setting.',
                'options' => [
                    ['label' => 'a', 'text' => 'Soundness', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Setting time', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Fineness', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Consistency', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is used as the raised center portion of a pavement to assist drainage?',
                'answer' => 'Pavement Crowns',
                'explanation' => 'A pavement crown is the raised transverse center portion of a road surface that helps direct water toward the sides.',
                'options' => [
                    ['label' => 'a', 'text' => 'Pavement Crowns', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Curbs', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Shoulders', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Median', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The safety valve of a dam is its:',
                'answer' => 'Spillway',
                'explanation' => 'A spillway safely releases excess reservoir water and protects a dam from overtopping.',
                'options' => [
                    ['label' => 'a', 'text' => 'Outlet works', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Spillway', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Intake', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Sluice gate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The water sanitation project manager has determined the risks associated with handling certain chemicals are too high and has outsourced their handling and installation to an experienced contractor. This is an example of which of the following?',
                'answer' => 'Risk transference',
                'explanation' => 'Risk transference shifts responsibility for a risk to another party, such as a specialist contractor performing hazardous chemical work.',
                'options' => [
                    ['label' => 'a', 'text' => 'Risk avoidance', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Risk reduction', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Risk transference', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Risk acceptance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Shear reinforcement in reinforced concrete is provided to resist:',
                'answer' => 'Diagonal tension',
                'explanation' => 'Diagonal tension (shear) reinforcement is provided to resist diagonal cracking and shear forces in reinforced concrete members.',
                'options' => [
                    ['label' => 'a', 'text' => 'Bond reinforcement', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Diagonal tension', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Temperature stress', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Shrinkage stress', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'There was leakage from the undercarriage. To identify the location of leakage, the operator opened the engine cover and started to look for the leakage point in the radiator while the machine was running. The operator inserted his right hand and was struck by the moving fan blade. What is the principal cause of this accident?',
                'answer' => 'Unsafe act',
                'explanation' => 'Putting a hand near a moving fan is an unsafe act because it is hazardous behavior that could directly cause injury.',
                'options' => [
                    ['label' => 'a', 'text' => 'Unsafe condition', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Unsafe act', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Mechanical failure', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Natural cause', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the actual bucket load in bank cubic meters for a loader bucket whose heaped capacity is 3.5 m³ if the type of material being handled has 25% swell factor?',
                'answer' => '2.8 m³',
                'explanation' => 'Bank volume = heaped volume / (1 + swell factor) = 3.5 / 1.25 = 2.8 m³.',
                'options' => [
                    ['label' => 'a', 'text' => '2.8 m³', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '1.25 m³', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '3.5 m³', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '4.0 m³', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which statement correctly distinguishes Activity-on-Arrow (AOA) and Precedence Diagramming Method (PDM)?',
                'answer' => 'ADM uses arrows, PDM uses nodes',
                'explanation' => 'In Activity-on-Arrow (AOA), activities are represented by arrows; in Activity-on-Node/Precedence Diagramming Method (PDM), activities are represented by nodes.',
                'options' => [
                    ['label' => 'a', 'text' => 'AOA uses nodes and PDM uses arrows', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'ADM uses arrows, PDM uses nodes', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Both use nodes', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Both use arrows', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the first test to be done for determining any property of cement?',
                'answer' => 'Fineness',
                'explanation' => 'Fineness is a routine cement property tested to assess particle size and its influence on hydration and performance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Soundness', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Fineness', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Setting time', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Consistency', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When may a soil sample be regarded as well graded?',
                'answer' => 'If it has good representation of particles of all size',
                'explanation' => 'A well-graded soil contains a good representation of particle sizes, allowing particles to pack efficiently with fewer voids.',
                'options' => [
                    ['label' => 'a', 'text' => 'If it has excess amount of certain size particles', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'If it has good representation of particles of all size', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'If it has optimum amount of certain size particles', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'If it has most number of particles of same size', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following classification of door is based on types of material used?',
                'answer' => 'Battened and ledged doors',
                'explanation' => 'Battened and ledged doors are classified by the materials/construction arrangement used to make the door.',
                'options' => [
                    ['label' => 'a', 'text' => 'Battened and ledged doors', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Swing doors', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Sliding doors', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Revolving doors', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following classification of door is based on working operation?',
                'answer' => 'Swing doors',
                'explanation' => 'Swing doors are classified according to how they operate or move.',
                'options' => [
                    ['label' => 'a', 'text' => 'Swing doors', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Battened and ledged doors', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Panelled doors', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Flush doors', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is correct about project scheduling software?',
                'answer' => 'Project management software can support planning, scheduling and control',
                'explanation' => 'Project management software can perform forward and backward passes, support planning and scheduling, and help analyze project information; the statement about it not being useful for planning is incorrect.',
                'options' => [
                    ['label' => 'a', 'text' => 'Software may not be much useful during planning phase of projects', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Project management software may give wrong results because of the speed of forward and backward pass calculations', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Project management software can support planning, scheduling and control', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Project management software cannot represent project activities', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not correct about the advantage of concrete structure?',
                'answer' => 'Concrete has high tensile strength which makes it to withstand cracks easily.',
                'explanation' => 'Concrete has relatively low tensile strength. Its good compressive strength and fire resistance are well-known advantages, so the statement claiming high tensile strength is false.',
                'options' => [
                    ['label' => 'a', 'text' => 'Concrete system allows the designer to combine the architectural and structural functions.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Concrete has a good fire resistance capacity and it needs less fire proofing.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'If the concrete structure is built in high quality, then it requires less maintenance.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Concrete has high tensile strength which makes it to withstand cracks easily.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is not necessarily the criterion to be considered in choosing construction materials at design stage?',
                'answer' => 'Availability of skilled manpower',
                'explanation' => 'Availability of skilled manpower is a project resource consideration, but it is not necessarily a criterion for selecting the physical construction material itself.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cost of the material', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Energy used for production of the material', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Availability of the material', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Availability of skilled manpower', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is not the result of improper alignment of road?',
                'answer' => 'Increase in population',
                'explanation' => 'Improper road alignment can increase construction and maintenance costs and reduce safety/operational performance, but it does not cause an increase in population.',
                'options' => [
                    ['label' => 'a', 'text' => 'Increase in maintenance cost', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Decrease in safety', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Increase in construction cost', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Increase in population', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is not the use of concrete cover to reinforcement in R.C.C.?',
                'answer' => 'To provide fire protection',
                'explanation' => 'Concrete cover mainly protects reinforcement from corrosion and fire and provides durability and bond-related protection; it is not primarily provided simply \'to bond reinforcement to concrete.\'',
                'options' => [
                    ['label' => 'a', 'text' => 'To provide fire protection', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'To provide durability and corrosion protection', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To improve appearance', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To bond reinforcement to concrete', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is the advantage of bar chart over network diagrams?',
                'answer' => 'Bar charts are an excellent tool for visual representation of the plan of the project',
                'explanation' => 'Bar charts provide a clear visual representation of planned activities against time and are easy to understand.',
                'options' => [
                    ['label' => 'a', 'text' => 'There is way of knowing logical interdependency of activities using bar chart', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Bar charts are an excellent tool for visual representation of the plan of the project', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Bar charts show the critical path directly', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Bar charts calculate float automatically', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is the process of removing and controlling excess surface and subsoil water within the roadway?',
                'answer' => 'Highway drainage',
                'explanation' => 'Highway drainage is the process/system used to remove and control excess surface and subsurface water from the roadway.',
                'options' => [
                    ['label' => 'a', 'text' => 'Highway Engineering', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Highway drainage', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Highway finance', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Highway maintenance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following material cannot be excavated by a dragline?',
                'answer' => 'Stiff material',
                'explanation' => 'Draglines are suited to loose/soft materials and deep excavation. Very stiff material is generally unsuitable without prior loosening or blasting.',
                'options' => [
                    ['label' => 'a', 'text' => 'Soft rock', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Black cotton soil', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Sand', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Stiff material', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following statements is correct about retaining walls?',
                'answer' => 'Tension develops at the base when the resultant strikes outside the middle-third',
                'explanation' => 'When the resultant soil pressure force falls outside the middle third of the base, tensile stress can develop at the base of a retaining wall.',
                'options' => [
                    ['label' => 'a', 'text' => 'Gravity walls are more economical than cantilever walls', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Cantilever walls are always cheaper than gravity walls', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Tension develops at the base when the resultant strikes outside the middle-third', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Rankine\'s theory can always be used for the determination of lateral pressure on cantilever walls', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statements is incorrect about construction scheduling?',
                'answer' => 'In AOA, arrows represent activities',
                'explanation' => 'In AOA scheduling, the length of an arrow is a graphical representation and does not itself represent activity duration; duration is a numerical attribute.',
                'options' => [
                    ['label' => 'a', 'text' => 'Gantt chart can\'t identify critical activities', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'PERT is an acronym for Project Evaluation and Review Technique.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'In AOA, arrow length has relation to time duration', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'In AOA, arrows represent activities', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following tests is not used for evaluation of the swelling potential of expansive soils by single-index method?',
                'answer' => 'Standard proctor test',
                'explanation' => 'The Standard Proctor test is primarily a compaction test. Free swell, Atterberg limits and colloid content are used in evaluating expansive-soil behavior; thus Standard Proctor is the intended answer.',
                'options' => [
                    ['label' => 'a', 'text' => 'Free swell tests', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Standard proctor test', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Atterberg limits test', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Colloid content tests', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one is the correct order at the initial stage of claim administration?',
                'answer' => 'Claim notification, claim preparation, claim submittal',
                'explanation' => 'The usual initial sequence is to notify the claim, prepare the supporting claim, and then submit it in accordance with the contract procedure.',
                'options' => [
                    ['label' => 'a', 'text' => 'Claim notification, claim submittal, claim preparation', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Claim submittal, claim preparation, claim notification', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Claim preparation, claim notification, claim submittal', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Claim notification, claim preparation, claim submittal', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one is the function of lining of irrigation channels?',
                'answer' => 'Reduces water losses',
                'explanation' => 'Lining an irrigation channel reduces seepage losses, allowing more water to remain available for conveyance and potentially increasing the command area.',
                'options' => [
                    ['label' => 'a', 'text' => 'Reduces water losses', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Reduces construction cost', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Increases command area', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Increases water logging', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one is very critical about gravity dams?',
                'answer' => 'Strength of the rock foundation',
                'explanation' => 'For a gravity dam, the strength and stability of the rock foundation are critical because the dam\'s large mass and water load must be safely transmitted to the foundation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Strength of the masonry used', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Strength of the rock foundation', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Strength of the concrete used', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The type of water stored in the reservoir', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following belongs to maintaining safety?',
                'answer' => 'Hygienic work conditions',
                'explanation' => 'Hygienic work conditions are directly related to worker health, safety and welfare.',
                'options' => [
                    ['label' => 'a', 'text' => 'Traffic management', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Hygienic work conditions', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Emergency planning', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Protective equipment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following documents is prepared and submitted by the contractor?',
                'answer' => 'Quality control plan',
                'explanation' => 'The quality control plan is generally prepared and implemented by the contractor to define how construction quality will be controlled and verified.',
                'options' => [
                    ['label' => 'a', 'text' => 'Quality assurance plan', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Specification', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Bid document', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Quality control plan', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following does not affect concrete workability?',
                'answer' => 'Strength of aggregates',
                'explanation' => 'Aggregate shape, grading and other aggregate characteristics can affect workability. Aggregate strength is not normally a primary direct determinant of fresh-concrete workability.',
                'options' => [
                    ['label' => 'a', 'text' => 'Shape of aggregate', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Size of aggregate', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Grading of Aggregates', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Strength of aggregates', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following estimation methods is not used at the initial stage of the project life cycle?',
                'answer' => 'Detailed',
                'explanation' => 'Detailed estimates require substantial design and quantity information and are therefore normally prepared later than rough-order-of-magnitude or budget-level estimates.',
                'options' => [
                    ['label' => 'a', 'text' => 'Detailed', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Budget', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Order of magnitude', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Definitive', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is a recommended procedure of work from a quality perspective?',
                'answer' => 'Wall and ceiling plastering, Screed work, Door and window fixing, Painting',
                'explanation' => 'A recommended sequence is wall/ceiling plastering, screed work, door/window fixing and then painting, reducing the risk of damaging completed finishes.',
                'options' => [
                    ['label' => 'a', 'text' => 'Door and window fixing, Wall and ceiling plastering, Screed work, Painting', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Screed work, Wall and ceiling plastering, Door and window fixing, Painting', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Wall and ceiling plastering, Screed work, Door and window fixing, Painting', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Painting, Screed work, Wall and ceiling plastering, Door and window fixing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is correct about planning and scheduling technique?',
                'answer' => 'PERT is probabilistic approach',
                'explanation' => 'PERT uses probabilistic time estimates (optimistic, most likely and pessimistic), while CPM is normally deterministic.',
                'options' => [
                    ['label' => 'a', 'text' => 'CPM deals with probabilistic network', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'CPM has triple time estimate', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'PERT is probabilistic approach', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'PERT is deterministic approach', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is different from the other?',
                'answer' => 'Competitive tendering',
                'explanation' => 'Competitive tendering is a broad procurement approach, whereas post-qualification, pre-qualification and two-stage tendering are qualification/staging procedures.',
                'options' => [
                    ['label' => 'a', 'text' => 'Post-Qualification', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Competitive tendering', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Two Staged', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Pre-Qualification', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is different in measurement units?',
                'answer' => 'Glazing',
                'explanation' => 'Glazing is commonly measured by area, while the other listed building works may be measured using different units depending on the BOQ measurement rules.',
                'options' => [
                    ['label' => 'a', 'text' => 'Glazing', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Plastering', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'HCB work', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Concrete work', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is different?',
                'answer' => 'Temporary work stoppage due material shortage',
                'explanation' => 'A temporary work stoppage caused by material shortage is a resource/supply disruption, whereas the other listed items are different types of time allowances or interruptions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Time off for union activities', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Temporary work stoppage due material shortage', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Time off for illness', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Time for instruction', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is incorrect about building floor?',
                'answer' => 'Suspended floors rely on the natural ground for support',
                'explanation' => 'Suspended floors are supported by structural members or a ground-floor construction system rather than relying directly on natural ground. Hence the statement is incorrect.',
                'options' => [
                    ['label' => 'a', 'text' => 'Suspended floors rely on the natural ground for support', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'It has to provide the correct type of surface to receive the chosen floor finish', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Provide resistance to unacceptable heat loss through the floor', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Provide adequate structural support', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is incorrect about cement?',
                'answer' => 'Shelf life of cement is one year',
                'explanation' => 'A universal one-year shelf life is not a correct general rule for cement; shelf life depends on storage conditions and applicable standards. Proper dry storage is important.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cement should be stacked on a dry board platform', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Four months old cement should be classified as aged', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cement should be protected from moisture', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Shelf life of cement is one year', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is incorrect about good construction working drawing?',
                'answer' => 'The written descriptions should be as detail as possible',
                'explanation' => 'Good working drawings should be clear and sufficiently detailed, but written descriptions should not be made unnecessarily verbose or congested.',
                'options' => [
                    ['label' => 'a', 'text' => 'The written descriptions should be as detail as possible', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Should be well dimensioned', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Should be drawn to scale', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Shouldn\'t be unnecessarily congested', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is the most commonly used criterion to evaluate public projects?',
                'answer' => 'Benefit to cost ratio',
                'explanation' => 'Benefit-cost ratio is a commonly used criterion in evaluating public projects by comparing expected benefits with costs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Benefit to cost ratio', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Payback period', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Annual cost and worth comparisons', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Internal rate of return method', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not an advantage of precast concrete?',
                'answer' => 'Accommodation for last minute change',
                'explanation' => 'Precast construction can be efficient, high quality and reduce formwork, but it is less flexible for last-minute changes once elements are fabricated.',
                'options' => [
                    ['label' => 'a', 'text' => 'It is time efficient', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ensures high quality', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Less formwork usage', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Accommodation for last minute change', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not commonly used as a requirement for choosing building stones?',
                'answer' => 'Heritage value',
                'explanation' => 'Durability, hardness and strength are common technical considerations for building stone. Heritage value is not a general material-selection requirement.',
                'options' => [
                    ['label' => 'a', 'text' => 'Durability', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Hardness', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Strength', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Heritage value', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not an expected attribute of performance indicators?',
                'answer' => 'Dependent',
                'explanation' => 'A performance indicator should be measurable, reasonable and objectively verifiable. Being \'dependent\' is not a standard desirable attribute.',
                'options' => [
                    ['label' => 'a', 'text' => 'Measurable', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Dependent', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Reasonable', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Objectively verifiable', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not necessarily true about a pre-bid meeting?',
                'answer' => 'All potential bidders should meet separately with client',
                'explanation' => 'A pre-bid meeting should provide a common opportunity for questions and clarification. Separate private meetings with individual bidders could undermine equal access to information.',
                'options' => [
                    ['label' => 'a', 'text' => 'Potential bidders can ask questions in an open forum', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Minutes of the pre-bid meeting should be forwarded to the potential bidders', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Potential bidders should receive the same clarifications', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'All potential bidders should meet separately with client', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not a major factor affecting the design and performance of pavements?',
                'answer' => 'Population',
                'explanation' => 'Pavement design and performance are strongly affected by traffic loading, materials and environment. Population is not itself a primary direct pavement design factor.',
                'options' => [
                    ['label' => 'a', 'text' => 'Traffic loading', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Materials', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Population', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Environment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not the purpose of a contract?',
                'answer' => 'To bind conditions between or among the parties agree to procure works',
                'explanation' => 'A contract establishes the rights, obligations, terms, conditions and remedies agreed by the parties. The source wording is somewhat incomplete, so this answer should be checked against the original.',
                'options' => [
                    ['label' => 'a', 'text' => 'To bind conditions between or among the parties agree to procure works', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'To clearly show the Rights and Obligations of performances from the contracting parties', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To clearly show the Terms and Conditions of contracts the parties agree with', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To clearly show remedial measures in cases for performances', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not the role of a construction site supervisor?',
                'answer' => 'Varying the role of contracting parties in contract terms',
                'explanation' => 'A construction site supervisor is responsible for site coordination, workmanship, safety, progress and supervision; the source option identified as not being a supervisory role should be checked against the original wording.',
                'options' => [
                    ['label' => 'a', 'text' => 'Preparing work schedules', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Supervising workmanship and site activities', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Varying the role of contracting parties in contract terms', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Monitoring safety and progress', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is the common procedure in electrical installation work in building construction?',
                'answer' => 'Wiring, Conducting, Fitting installation, Testing',
                'explanation' => 'A common sequence in building electrical installation is wiring/conducting, fitting installation, and testing.',
                'options' => [
                    ['label' => 'a', 'text' => 'Wiring, Conducting, Fitting installation, Testing', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Fitting installation, Conducting, Wiring, Testing', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Conducting, Wiring, Fitting installation, Testing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Conducting, Fitting installation, Wiring, Testing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is the correct order of steps in brick production?',
                'answer' => 'Clay preparation, Molding, Drying, Burning',
                'explanation' => 'Brick production generally proceeds through clay preparation, molding, drying and then burning/firing.',
                'options' => [
                    ['label' => 'a', 'text' => 'Clay preparation, Molding, Burning, Drying', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Drying, Clay preparation, Molding, Burning', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Clay preparation, Molding, Drying, Burning', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Clay preparation, Drying, Molding, Burning', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is the main difference between dry and wet process of cement production?',
                'answer' => 'Preparation of slurry in wet process',
                'explanation' => 'The wet process of cement manufacture involves preparing a slurry with water before feeding the material to the kiln; this distinguishes it from the dry process.',
                'options' => [
                    ['label' => 'a', 'text' => 'Magnitude of temperature used in the burning process', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Preparation of slurry in wet process', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Difference in the water content within the clinker', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Difference in the packaging methods used', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following parameters is not necessarily part of a site record?',
                'answer' => 'Name of available professional',
                'explanation' => 'Weather, daily progress and manpower availability are typical site-record information. The name of an available professional is not necessarily a standard daily site-record parameter.',
                'options' => [
                    ['label' => 'a', 'text' => 'Weather condition', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Daily progress of the work', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Daily manpower availability', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Name of available professional', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following parameters is not necessarily to be checked in concrete work?',
                'answer' => 'Availability of crane',
                'explanation' => 'Formwork joint tightness and aggregate quality are relevant checks for concrete work, but crane availability is mainly an equipment/logistics issue rather than a concrete-work quality parameter.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tightness of the formwork joints', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Quality of the concrete mixing', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Availability of crane', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Quality of the aggregate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following properties of soil is not obtained from disturbed samples?',
                'answer' => 'Compressibility',
                'explanation' => 'Disturbed samples lose the natural soil structure and stress history needed for compressibility testing. Grain size, plasticity and specific gravity can still be determined from disturbed material.',
                'options' => [
                    ['label' => 'a', 'text' => 'Grain size', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Plasticity', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Compressibility', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Specific gravity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following properties of concrete is different from the other?',
                'answer' => 'Segregation',
                'explanation' => 'Creep, shrinkage and durability are properties/behaviors of concrete; segregation is a defect of fresh concrete caused by separation of its constituents.',
                'options' => [
                    ['label' => 'a', 'text' => 'Creep', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Durability', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Shrinkage', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Segregation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following provides the least accurate estimate?',
                'answer' => 'Rough order of magnitude',
                'explanation' => 'A rough-order-of-magnitude estimate is prepared early and has the lowest accuracy among the listed estimate types.',
                'options' => [
                    ['label' => 'a', 'text' => 'Definitive estimate', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Rough order of magnitude', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Budget estimate', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Work Breakdown Structure estimate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following should be the first step in marking points for excavation?',
                'answer' => 'Fix wooden pegs and profile board around the site to be excavated',
                'explanation' => 'The first setout step is to establish reference points/control lines from which excavation lines and profiles can be marked accurately.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fix wooden pegs and profile board around the site to be excavated', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Mark the inside and outside line of excavation', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Establish reference points', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Start excavation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following statements is incorrect with regard to shallow foundations?',
                'answer' => 'The strap footings are useful when the two columns are closely spaced',
                'explanation' => 'Strap footings are commonly used when an exterior column is close to a property line and needs to be connected to an interior footing; the statement about closely spaced columns is therefore the incorrect one.',
                'options' => [
                    ['label' => 'a', 'text' => 'The strap footings are useful when the two columns are closely spaced', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The critical section for bending moment in case of spread footing of a monolithic column is at the face of the column', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A trapezoidal footing is required when the column near the property line is heavier than the interior columns', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A spread footing is provided for an isolated column', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which technique is not commonly used to align the timing of activities with available resources?',
                'answer' => 'Critical Path Method',
                'explanation' => 'Critical Path Method is a scheduling technique, not a resource-alignment technique. Resource optimization, leveling and smoothing are specifically concerned with fitting work to resource availability.',
                'options' => [
                    ['label' => 'a', 'text' => 'Resource optimization', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Critical Path Method', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Resource Smoothing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Resource leveling', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'You are the project manager for XYZ construction project. You are about to create the cost estimates for the project. Which input to this process will help you the most?',
                'answer' => 'Work Breakdown Structure',
                'explanation' => 'The Work Breakdown Structure breaks the project scope into manageable components and is a key input for developing cost estimates.',
                'options' => [
                    ['label' => 'a', 'text' => 'Requirements document', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Project scope', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Work Breakdown Structure', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Parametric modeling', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'You are the project manager of the POR Project. This project requires a chemical engineer for seven months of the project although there are no available chemical engineers within your department. This is an example of which of the following?',
                'answer' => 'Resource constraints',
                'explanation' => 'A specialized chemical engineer being unavailable within the department is a resource constraint.',
                'options' => [
                    ['label' => 'a', 'text' => 'Staffing requirements', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Organizational interfaces', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Resource constraints', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Project risk', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'You are the project manager of the RST Project. This project is very similar to the ACT Project which you have completed earlier. What method can you use to expedite the process of organization planning?',
                'answer' => 'Use the roles and responsibilities definitions of the ACT Project on the RST Project',
                'explanation' => 'For a project very similar to a completed project, reusing the earlier project\'s roles and responsibilities definitions can expedite organizational planning while adapting them to the new project.',
                'options' => [
                    ['label' => 'a', 'text' => 'Use the project team structure of the ACT Project on the RST Project', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Use the project team of the ACT Project on the RST Project', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Use the roles and responsibilities definitions of the ACT Project on the RST Project', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Use the project plan of the ACT Project on the RST Project', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'You are working on a construction project with a Schedule Performance Index (SPI) of 0.72 and a Cost Performance Index (CPI) of 1.1. Which of the following best describes your project performance?',
                'answer' => 'Your project is behind schedule and under budget.',
                'explanation' => 'SPI = 0.72 (<1) indicates the project is behind schedule. CPI = 1.1 (>1) indicates cost performance is favorable/under budget. Therefore the project is behind schedule and under budget.',
                'options' => [
                    ['label' => 'a', 'text' => 'Your project is ahead of schedule and under budget.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Your project is behind schedule and over budget.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Your project is ahead of schedule and over budget.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Your project is behind schedule and under budget.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'You have taken over as a project manager on a highway construction project, and execution is already under way. Your client tells you that moving forward all asphalt should be laid down with a 12 cm thickness. The scope statement and the WBS call for 10 cm thick asphalt. What is the best course of action?',
                'answer' => 'Refuse to alter the plans until the change is formally communicated',
                'explanation' => 'The client-requested change from 10 cm to 12 cm should go through formal change control before plans are altered. The project team should not implement an unapproved scope change immediately.',
                'options' => [
                    ['label' => 'a', 'text' => 'Look for a cheaper supplier so the cost impact is minimized', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Tell the client that the work is already under way, so you cannot accommodate his request', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Tell your team to accommodate the request immediately', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Refuse to alter the plans until the change is formally communicated', 'is_correct' => 1],
                ]
            ],
        ];

        foreach ($questions as $index => $q) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'points' => 1,
                'approved' => true,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $opt) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_text' => $opt['text'],
                    'is_correct' => $opt['is_correct'],
                ]);
            }

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'order_number' => $index + 1,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Construction Technology and Management Exit Exam seeded successfully!');
    }
}
