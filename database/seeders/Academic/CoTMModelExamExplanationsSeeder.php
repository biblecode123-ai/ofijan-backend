<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Backfills explanation + bloom_level for the legacy "CoTM Model Exam" (exam 103),
 * whose 50 questions were imported without either field.
 *
 * Questions are matched on a distinctive substring of question_text rather than on
 * a hardcoded question id, so this stays correct if the ids differ between
 * environments.
 *
 * Questions whose stored answer key is ambiguous, self-contradictory or (in one
 * case) absent are deliberately left untouched: they are listed in $unanswered
 * so the seeder reports them rather than inventing a justification.
 */
class CoTMModelExamExplanationsSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'CoTM Model Exam';

        $exam = DB::table('exams')->where('exam_title', $examTitle)->orderBy('id')->first();

        if (! $exam) {
            $this->command->error("Exam '{$examTitle}' not found.");
            return;
        }

        $this->command->info("Backfilling explanations for exam #{$exam->id} ({$exam->exam_title})...");

        $questionIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
        $questions = DB::table('questions')->whereIn('id', $questionIds)->get();

        $explanations = $this->explanations();

        $updated = 0;
        $alreadySet = 0;
        $unmatched = [];

        DB::beginTransaction();
        try {
            foreach ($questions as $question) {
                if ($this->hasExplanation($question)) {
                    $alreadySet++;
                    continue;
                }

                $match = $this->matchExplanation($question->question_text, $explanations);

                if ($match === null) {
                    $unmatched[] = $question->question_text;
                    continue;
                }

                DB::table('questions')->where('id', $question->id)->update([
                    'explanation' => $match['explanation'],
                    'bloom_level' => $match['bloom_level'],
                    'updated_at' => now(),
                ]);

                $updated++;
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        $this->command->info("  questions on exam: " . $questions->count());
        $this->command->info("  explanations already present: {$alreadySet}");
        $this->command->info("  explanations added: {$updated}");

        if ($unmatched) {
            $this->command->warn('  left without an explanation (' . count($unmatched) . '):');
            foreach ($unmatched as $text) {
                $this->command->warn('    - ' . $this->truncate($text));
            }
        }

        $this->command->info('CoTM Model Exam explanation backfill complete.');
    }

    private function hasExplanation($question): bool
    {
        $explanation = trim((string) $question->explanation);

        return $explanation !== '' && ! str_contains($explanation, '[Text incomplete');
    }

    private function matchExplanation(string $text, array $explanations): ?array
    {
        $normalized = $this->normalize($text);

        foreach ($explanations as $needle => $payload) {
            if (str_contains($normalized, $this->normalize($needle))) {
                return $payload;
            }
        }

        return null;
    }

    private function normalize(string $value): string
    {
        $value = mb_strtolower($value);
        $value = str_replace(['’', '‘', '–', '—'], "'", $value);
        $value = preg_replace('/[^a-z0-9]+/', ' ', $value) ?? $value;

        return trim($value);
    }

    private function truncate(string $text): string
    {
        $text = trim(preg_replace('/\s+/', ' ', $text) ?? $text);

        return mb_strlen($text) > 110 ? mb_substr($text, 0, 107) . '...' : $text;
    }

    /**
     * match-substring => ['explanation' => ..., 'bloom_level' => ...]
     *
     * Only questions whose answer key is unambiguous are listed.
     */
    private function explanations(): array
    {
        return [
            // --- Construction materials ---
            'For high strength concrete the best aggregate is' => [
                'explanation' => 'Angular aggregate provides greater mechanical interlock and a stronger bond with the cement paste, so it develops the highest compressive strength. Rounded aggregate gives better workability and is therefore preferred for normal workable concrete, not for maximum strength, and all-in aggregate is not a shape classification at all.',
                'bloom_level' => 'understand',
            ],
            'the correct sequence in the manufacturing of the bricks is' => [
                'explanation' => 'The correct order is weathering of the clay, then tempering (mixing and preparing the plastic clay), and then moulding the brick shape. Drying, drying in shade or sun, and firing in the kiln all follow the moulding stage.',
                'bloom_level' => 'remember',
            ],
            'constituent in earth gives plasticity to mould bricks' => [
                'explanation' => 'Alumina, together with the clay minerals, is the constituent that gives clay its plasticity, which allows brick earth to be moulded into a suitable shape. Silica mainly contributes hardness and resistance to wear, while lime and magnesia have entirely different effects on the fired product.',
                'bloom_level' => 'remember',
            ],
            'pairs is correctly matched' => [
                'explanation' => 'Limestone is a sedimentary rock formed by the deposition of calcium carbonate. Sandstone is also sedimentary rather than igneous, basalt is igneous rather than metamorphic, and granite is an igneous rock rather than an argillaceous material, so options A, C and D are all mismatched.',
                'bloom_level' => 'understand',
            ],
            'most suitable stone for building piers' => [
                'explanation' => 'Granite is a hard, dense, durable and weather-resistant igneous stone, which makes it the most suitable choice for building piers that carry heavy loads and are exposed to weather. Limestone, sandstone and marble are weaker, more porous or less durable for this purpose.',
                'bloom_level' => 'understand',
            ],
            'replacement of cement partly by puzzolana' => [
                'explanation' => 'Partial replacement of cement by pozzolana gives a more impermeable concrete at later ages, greater resistance to sulphate attack, and reduces bleeding and segregation. However, the pozzolanic reaction is slow, so the setting time is extended rather than reduced, which makes this statement the one that is not true.',
                'bloom_level' => 'analyze',
            ],
            'increasing order of oxides percentage in an ordinary portland cement' => [
                'explanation' => 'In ordinary Portland cement, Al2O3 is about 5 percent, SiO2 is about 20-25 percent, and CaO is about 60-65 percent. The increasing order of oxide percentage is therefore Al2O3, SiO2, CaO.',
                'bloom_level' => 'understand',
            ],
            'correct process of brick production' => [
                'explanation' => 'The correct production sequence is grinding and blending of the raw materials, moulding of the brick, sun drying of the moulded bricks, firing in the kiln, and finally sintering during cooling. The other options place tempering or moulding after firing in the kiln, which is not physically possible.',
                'bloom_level' => 'understand',
            ],
            'Bodies who are given the mandate to look after urban housing construction' => [
                'explanation' => 'Urban housing and its associated legalities, such as building permits, planning approval and enforcement of building regulations, are the responsibility of the urban municipalities and woreda administrations. The Ethiopian Roads Administration deals with roads, the Ministry of Works and Urban Development with national policy, and the Ministry of Water Resources with water.',
                'bloom_level' => 'remember',
            ],

            // --- Cement chemistry ---
            'reaction of C3A with water is very violent' => [
                'explanation' => 'Tricalcium aluminate reacts very rapidly and exothermically with water, which would cause flash set of the paste. A small quantity of gypsum (calcium sulphate dihydrate, CaSO4.2H2O) is ground with the clinker; it reacts with C3A to form a stable ettringite layer on the C3A surface that retards the reaction and prevents immediate stiffening.',
                'bloom_level' => 'apply',
            ],

            // --- Building construction ---
            'upper most part of the building, provided as a structural covering' => [
                'explanation' => 'The roof structure is the uppermost part of a building, provided as a structural covering to protect the building from weather. A roof truss is only the supporting frame, the pitch of a roof is its slope, and corrugated metal sheet is only one covering material.',
                'bloom_level' => 'remember',
            ],
            'functional requirements of wall are' => [
                'explanation' => 'A wall must be stable and safe under seismic and other lateral actions, in addition to providing security, privacy, thermal insulation and sound control. Skid resistance is a floor requirement, and a wall is required to resist rather than encourage the passage of heat or sound.',
                'bloom_level' => 'understand',
            ],
            'A floor consisting of rigid concrete bed, geotextile membrane' => [
                'explanation' => 'This description matches a solid (ground-bearing) floor: a rigid concrete base laid on the ground with a geotextile or membrane separator, an insulating screed and a finished surface. A suspended floor is carried on a structural system above the ground with a void beneath it.',
                'bloom_level' => 'understand',
            ],
            'tapering steps which are provided for changing the direction of stair' => [
                'explanation' => 'Winders are tapering steps provided at a change of direction in a stair. Landings are level resting platforms, a flight is a continuous run of steps, and a run is the total going length of a flight.',
                'bloom_level' => 'remember',
            ],
            'Horizontal member of a frame, which is employed to subdivide' => [
                'explanation' => 'A transom is the horizontal member of a frame used to subdivide a window or door opening horizontally, while a mullion is the vertical member used for vertical subdivision. Horns are the horizontal projections of the frame head and sill.',
                'bloom_level' => 'remember',
            ],
            'type of brick bond system comprises an alternative header and stretcher' => [
                'explanation' => 'Flemish bond comprises alternate headers and stretchers in every course, which gives a distinctive flush appearance and a good aesthetic view. English bond also alternates headers and stretchers but in alternate courses, while header and stretcher bonds use only one unit type per course.',
                'bloom_level' => 'understand',
            ],
            'correct statement in formwork construction' => [
                'explanation' => 'The correct sequence is propping and centering first, followed by shuttering (the sheeting that contains the wet concrete), then cambering and cleaning of the surfaces, and finally surface treatment before concreting.',
                'bloom_level' => 'understand',
            ],

            // --- Specifications and A/E ---
            'From the following one is odd' => [
                'explanation' => 'Proprietary, performance and prescriptive specifications are all recognized types of construction specification. Random specification is not a recognized category of specification, so it is the odd one out.',
                'bloom_level' => 'understand',
            ],
            'Which one the following entails true about Architect and Engineer' => [
                'explanation' => 'All three statements are correct: building construction is primarily the work of the architect, engineering and industrial construction is more often the work of the engineer, and ownership and reuse of the drawings and specifications is indeed a matter for the architect or engineer. Hence the answer is "all".',
                'bloom_level' => 'understand',
            ],
            'An industry involved in construction of civil works and structures designed in accordance with' => [
                'explanation' => 'Civil works and structures are designed and constructed in accordance with the project drawings and specifications and with the applicable codes and standards, so options a and c are both correct. Labour organization is a construction execution and management matter rather than a design basis, so the answer is "a and c".',
                'bloom_level' => 'understand',
            ],

            // --- Procurement, supervision and safety ---
            'any modification to the contractual guidance provided to the contractor' => [
                'explanation' => 'A variation order is the formal instrument through which the Employer or the Employer\'s representative issues any modification to the contractual guidance given to the contractor. Addition, omission and change order are descriptions of what a variation may involve, not the contractual term for the instrument itself.',
                'bloom_level' => 'remember',
            ],
            'In the case of pre-qualification which proposal check first' => [
                'explanation' => 'Pre-qualification is carried out before tenders are invited and assesses bidders on technical grounds such as experience, available personnel, plant, and construction methodology. Financial proposals are considered later, at tender evaluation, once bidders have already been pre-qualified.',
                'bloom_level' => 'understand',
            ],
            'which one is incorrect responsibility' => [
                'explanation' => 'A site supervisor is responsible for ensuring proper execution of the works, administering the contract on the employer\'s behalf, and checking and certifying payment for work actually done. Rectifying defects is the contractor\'s obligation, since the contractor built the non-conforming work, so that is the item which is not the supervisor\'s responsibility.',
                'bloom_level' => 'analyze',
            ],
            'Which one of the following is the real responsibility of contractors' => [
                'explanation' => 'The contractor is responsible for constructing the works in accordance with the contract, for rectifying defects that appear during the defects liability period, and for providing the necessary access, plant, labour and materials. Project scope definition and legal constraints and permits are normally the responsibilities of the employer or the designer.',
                'bloom_level' => 'understand',
            ],
            'Breakdown of fatalities according to type of accident' => [
                'explanation' => 'Falls from height are consistently the single largest category of fatal accidents in the construction industry. The remaining categories, being trapped by collapsing material, struck by a moving vehicle, and contact with electricity, each account for a smaller share of construction fatalities.',
                'bloom_level' => 'remember',
            ],
            'Who is the first responsible person for accidents occurring in the construction site' => [
                'explanation' => 'Safety responsibility on site is delegated down the management chain. Where there is no safety officer, the site engineer is the first person on site accountable for day-to-day accident prevention, since the owner, consultants and project managers all sit at a higher level of authority than the immediate site management.',
                'bloom_level' => 'understand',
            ],

            // --- Financial management ---
            'is the assessment of the firm' => [
                'explanation' => 'Financial analysis is the assessment of the past, present and future financial condition and performance of a firm through the interpretation of financial statements and related data.',
                'bloom_level' => 'remember',
            ],
            'not taken as liquidity function of financial management' => [
                'explanation' => 'Liquidity functions of financial management include forecasting cash flows, ensuring the availability of funds, and managing the flow of internal funds. Forecasting profit is a planning and analysis function rather than a liquidity function.',
                'bloom_level' => 'understand',
            ],
            'The three reasons of Time Value of Money' => [
                'explanation' => 'A birr received today is worth more than the same amount received later because of three reasons: the preference for liquidity, the risk attaching to future receipts, and the effect of inflation on the purchasing power of money. These are the standard reasons for the time value of money.',
                'bloom_level' => 'understand',
            ],
            'Intermediate-term of finance categories' => [
                'explanation' => 'Leases, insurance arrangements and pension funds are recognized items to be considered when auditing intermediate-term, that is medium-term, financing arrangements over a multi-year horizon. A revolving profit agreement is not a recognized intermediate-term financing check-list item.',
                'bloom_level' => 'analyze',
            ],
            'represents the amount of work that has actually been accomplished' => [
                'explanation' => 'Earned Value (EV) is the budgeted value of the work actually completed to date, obtained by multiplying the budgeted rate by the actual quantity of work accomplished. Planned value (PV) is the budgeted value of the work planned, actual cost (AC) is what was actually paid, and the cost performance index is the ratio of EV to AC.',
                'bloom_level' => 'remember',
            ],

            // --- Planning and scheduling ---
            'The project time can determined by' => [
                'explanation' => 'The duration of a project in the Critical Path Method is established by the critical path, which is the longest-duration path through the network. Crashing and the addition of extra resources are techniques used to compress an established schedule, not to determine the project duration.',
                'bloom_level' => 'understand',
            ],
            'which one is incorrect about CPM' => [
                'explanation' => 'CPM requires well-known activities whose durations can be estimated with confidence, and it uses a single duration value for each activity. PERT, not CPM, is the technique used for unfamiliar or new activities where optimistic, most likely and pessimistic estimates are used, so this statement is the incorrect one.',
                'bloom_level' => 'analyze',
            ],
            'Which one is incorrect statement' => [
                'explanation' => 'In any network, free float cannot exceed total float, so FF <= TF always holds, and there are activities for which FF equals TF. The critical path is the longest-duration path through the network. Therefore the statement that free float is always greater than or equal to total float is the incorrect one.',
                'bloom_level' => 'analyze',
            ],
            'then the expected time of this project is' => [
                'explanation' => 'The PERT expected time is te = (a + 4m + b) / 6. For activity A: (2 + 24 + 8) / 6 = 34 / 6 = 5.67 days. For activity B: (3 + 36 + 12) / 6 = 51 / 6 = 8.5 days. For activity C: (2 + 32 + 10) / 6 = 44 / 6 = 7.33 days. Since the three activities are in series, the expected project duration is 5.67 + 8.5 + 7.33 = 21.5 days.',
                'bloom_level' => 'apply',
            ],

            // --- Construction equipment ---
            'The most suitable type of equipment for compaction of cohesive soils' => [
                'explanation' => 'Sheep foot rollers have projecting feet that knead and compact cohesive clay soils, expelling entrapped air and forming a uniform dense layer. Smooth-wheeled and vibratory rollers are used mainly for granular or non-cohesive soils, and tampers are used only for small areas.',
                'bloom_level' => 'understand',
            ],
            'more intended for mass structures such as Gravity dam' => [
                'explanation' => 'Mass concrete such as a gravity dam is placed in very large volumes at once, so the heat of hydration must be controlled to avoid thermal cracking caused by a steep internal temperature gradient. Low-heat-of-hydration cement, made with low C3S and C3A and higher C2S, is therefore the appropriate choice, whereas high-early-strength cement would generate the most heat at exactly the wrong time.',
                'bloom_level' => 'apply',
            ],
            'type of construction correctly matched with the level of equipment usage' => [
                'explanation' => 'Highway construction is intensively equipment-based because it requires large earthmoving, grading, compaction, paving and asphalt production plant. Industrial and commercial construction use equipment moderately, and residential buildings are only lightly equipment-intensive.',
                'bloom_level' => 'understand',
            ],
            'Which factors are affecting the cost of owning and operating' => [
                'explanation' => 'Ownership and operating costs are driven by the delivered cost of the equipment to the owner and by the number of years over which the equipment is used and depreciated. Hours not used per year affect utilization and therefore rental or operating efficiency, not ownership cost, so options B and C are correct.',
                'bloom_level' => 'apply',
            ],
            'soil investigation report as "hard rock"' => [
                'explanation' => 'On hard rock, digging tools such as bucket teeth cannot break the material economically, so the rock is first split using a splitter, or by controlled blasting, before it can be loaded and hauled. Dragline, dozer and clamshell are suitable for digging softer soils.',
                'bloom_level' => 'apply',
            ],
            'Which one of the following is correct about bake hoe' => [
                'explanation' => 'A backhoe is a shovel-family machine with a digging arm at the rear used for excavation below machine level, such as trenches, footings and basements, while its front loader bucket is used for loading, backfilling and short-haul work. The other options describe a dragline, a power shovel and a bulldozer respectively.',
                'bloom_level' => 'understand',
            ],
            'advantages of construction equipment rent as compared to purchasing' => [
                'explanation' => 'Renting avoids major repair and overhaul expenses, saves time and effort in searching for and acquiring equipment, and is especially advantageous for emergency and short-term needs. Since all three advantages apply, the answer is "all".',
                'bloom_level' => 'understand',
            ],
            'Differentiate the right statement' => [
                'explanation' => 'A wall supports the roof structure above it. A floor is designed to resist, not tolerate, percolation of moisture; a foundation distributes load over the soil rather than eliminating load intensity; and an escalator is a moving stair, not a stationary one.',
                'bloom_level' => 'analyze',
            ],
            'Which one of the following is differ from others' => [
                'explanation' => 'Fuel consumption, repairs and maintenance, and insurance are all standard recurring cost elements of construction equipment. A special item cost is not a normal equipment cost category and is not a standard ownership or operating cost, so it is the one that differs from the others.',
                'bloom_level' => 'analyze',
            ],
            'true about specifications' => [
                'explanation' => 'A construction specification is expected to define the work to be executed, to give the detail of the contractual requirements of the project, and to identify the labour resources together with the materials, quality standards and workmanship required. Since all three statements hold, the answer is "all".',
                'bloom_level' => 'understand',
            ],
            'true about equipment ownership cost' => [
                'explanation' => 'Ownership costs such as depreciation, insurance, taxes, storage and interest are incurred whether or not the equipment is actually used, so they are fixed costs incurred each year. Variable or operating costs, and maintenance and repair costs, are incurred only when the equipment is in use.',
                'bloom_level' => 'understand',
            ],
        ];
    }
}
