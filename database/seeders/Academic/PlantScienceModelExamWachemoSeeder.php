<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlantScienceModelExamWachemoSeeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('name', 'like', '%Plant Science%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Agriculture%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Natural Science%')->value('id')
            ?? 1;

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id')
            ?? DB::table('exam_categories')->where('name', 'like', '%Exit%')->value('id');

        $courseCode = 'PLANT-SCI-WACHEMO';
        $course = DB::table('courses')->where('code', $courseCode)->first();
        if (!$course) {
            $courseId = DB::table('courses')->insertGetId([
                'code' => $courseCode,
                'name' => 'Plant Science Model Exam Wachemo',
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

        $examTitle = 'Plant Science Model Exam Wachemo';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
        } else {
            $examId = max(10083, (int) DB::table('exams')->max('id') + 1);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => $examTitle,
            'description' => 'Plant Science Model Exam Wachemo — complete questions with explanations covering plant hormones, cells, agronomy, seed science, breeding, irrigation, weed science, tillage, horticulture, research methodology, plant pathology, entomology, and biotechnology.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => $courseId,
            'total_time' => 180,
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
            $labels = ['A', 'B', 'C', 'D', 'E', 'F'];
            foreach ($choices as $i => $choice) {
                $options[] = [
                    'option_label' => $labels[$i] ?? chr(65 + $i),
                    'option_text' => $choice,
                    'is_correct' => ($labels[$i] ?? chr(65 + $i)) === $answer ? 1 : 0,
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
                'Plant Hormone is a naturally-occurring compound which regulates change in physiology, growth or development of the plant. Among the following which one is responsible to control dwarfness of the plant?',
                'C',
                'Gibberellins promote stem elongation. A deficiency in gibberellin results in dwarf plants, and applying GA can restore normal height.',
                'remember',
                ['IAA', 'MH', 'GA', 'IBA']
            ),
            $make(
                'Plant cell type which are alive at maturity and have only a primary wall: provide mechanical support during growth?',
                'C',
                'Collenchyma cells are living at maturity, possess only primary walls (often unevenly thickened), and provide flexible mechanical support to growing stems and leaves.',
                'remember',
                ['Sclerenchyma cells', 'Parenchyma cells', 'Collenchyma cells', 'All']
            ),
            $make(
                'A solution is a homogeneous mixture of two or more components in which the particle size is smaller than 1 nm. In which type of solutions the cell shrinks when it is placed in this solution?',
                'A',
                'In a hypertonic solution, the solute concentration outside the cell is higher than inside, causing water to move out of the cell via osmosis, leading to cell shrinkage.',
                'understand',
                ['Hypertonic solutions', 'Hypotonic solution', 'Isotonic solutions', 'Saturated solutions']
            ),
            $make(
                'The minerals absorbed by the roots are mineral ions dissolved in the soil and water. They support plants to complete their life cycle and are to produce seeds. Which of the following is present in the green pigment of the leaf?',
                'A',
                'Magnesium is the central atom in the chlorophyll molecule, which is the green pigment essential for photosynthesis.',
                'remember',
                ['Mg', 'P', 'Fe', 'Ca']
            ),
            $make(
                'The rate at which water moves through the plants due to transpiration plays an important role in maintaining plant water balance. Which of the following is the instrument for measuring the rate of transpiration in plants?',
                'C',
                'A potometer measures the rate of water uptake by a plant shoot, which is used as a proxy for the rate of transpiration.',
                'remember',
                ['Porometer', 'Hygrometer', 'Potometer', 'Psychrometer']
            ),
            $make(
                'Food preservation can be defined as the process of treating and handling food in such a way as to stop or greatly slow down spoilage and prevent foodborne illness while maintaining nutritional value, texture and flavor. Why is low temperature maintained for preservation?',
                'C',
                'Low temperatures slow down the metabolic activity and enzymatic reactions of microorganisms, thereby inhibiting their growth and minimizing spoilage.',
                'understand',
                ['For easy digestion', 'For easy cooking', 'Bacterial attacks will be minimized', 'All of these']
            ),
            $make(
                'What is an example of positive geotropism in plants?',
                'C',
                'Positive geotropism (gravitropism) is the growth of a plant part towards gravity. Roots exhibit positive geotropism by growing downward.',
                'remember',
                ['Lateral growth of root', 'Upward growth of stem', 'Downward growth of root', 'Closing of flower.']
            ),
            $make(
                'As you will be a plant Agronomist in commercial crop farms and the area is characterized by erratic rainfall you need to plan to get high production within drought situation, what is your plan to achieve the above goal?',
                'D',
                'A comprehensive drought management strategy combines selecting drought-tolerant and early-maturing cultivars with supplemental irrigation to maximize production under erratic rainfall.',
                'apply',
                ['Selecting early maturing plant cultivars.', 'Maintaining water balance by irrigation supplements', 'Selecting drought tolerant plant cultivars.', 'All of the above.']
            ),
            $make(
                'Simultaneous fusion of the generative nuclei one with egg cell and other with the endospermic nuclei is termed?',
                'B',
                'Double fertilization is a characteristic feature of angiosperms where one male gamete fuses with the egg cell (forming the zygote) and the other fuses with the polar nuclei (forming the endosperm).',
                'remember',
                ['Sterility', 'Double fertilization', 'Cloning', 'Single fertilization']
            ),
            $make(
                'The Rudimentary root of the seed or seedling that forms the primary root of the young plant is called as?',
                'B',
                'The radicle is the embryonic root that emerges first during germination and develops into the primary root.',
                'remember',
                ['Rachis', 'Radicle', 'Plumule.', 'Rachis']
            ),
            $make(
                'Seed is botanically called as?',
                'A',
                'Botanically, a seed is a mature, fertilized ovule containing an embryo and stored food.',
                'remember',
                ['Ripened ovule.', 'Ripened ovule and ovary', 'Ripened ovary', 'Ripened endosperm']
            ),
            $make(
                'The process of Seed drying is very important to maintain its?',
                'A',
                'Proper drying reduces seed moisture content to a safe level, preserving viability (ability to germinate) and vigour (strength of germination).',
                'understand',
                ['Viability and vigour', 'Protein content', 'Oil content', 'Chemical composition']
            ),
            $make(
                'A sound seed certification programme requires?',
                'C',
                'A legal framework (seed law) is fundamental to enforce quality standards, regulate the seed industry, and ensure the integrity of the certification process.',
                'understand',
                ['Direct participation of breeder', 'Use of sophisticated equipment', 'Seed law', 'Support of farmer']
            ),
            $make(
                'Free from inert matter and defective seeds are termed as?',
                'C',
                'Physical purity refers to the percentage of pure seed by weight, free from inert matter (stones, chaff) and defective/other crop seeds.',
                'remember',
                ['Natural purity', 'Genetic purity', 'Physical purity', 'None of these']
            ),
            $make(
                'Possible reasons for seed dormancy is/are?',
                'C',
                'Seed dormancy can be caused by an underdeveloped (immature) embryo that needs time to fully mature before germination. Cracking of hulls would break dormancy, not cause it.',
                'understand',
                ['Presence of pathogens', 'Cracking of hulls', 'Immature embryo', 'All of the above.']
            ),
            $make(
                'As you will be a Seed science expert in commercial fruit farms and you need to prepare seedlings form dormant seeds to your production site, what you will do?',
                'D',
                'Various methods are used to break seed dormancy. Scarification (mechanical/chemical) breaks hard seed coats, stratification (cold/moist treatment) satisfies physiological dormancy, and light treatment can trigger germination in light-sensitive seeds. The appropriate method depends on the species.',
                'apply',
                ['Scarification.', 'Stratifications', 'Light treatment.', 'All.']
            ),
            $make(
                'Primitive cultivars cultivated by farmers over generation and generation is known as?',
                'C',
                'Landraces are traditional varieties developed by farmers over generations through selection, adapted to local environments.',
                'remember',
                ['Modern cultivar', 'Obselete cultivar', 'Land races', 'Mutants']
            ),
            $make(
                'Single, Self-pollinated, homozygous plant is called as?',
                'B',
                'A pure line is a population derived from a single homozygous, self-pollinated individual, consisting of genetically identical individuals.',
                'remember',
                ['Multiline', 'Pure line.', 'Isogenic line', 'Inbred']
            ),
            $make(
                'Within an agricultural context drought is a prolonged period of deficit precipitation which results in negative impact on crop growth or yield. Among the following which one is the type of chemical which is accumulated when plants are under drought conditions?',
                'A',
                'Proline is a compatible solute that accumulates in plants under drought stress to help maintain cell turgor and protect cellular structures.',
                'remember',
                ['Proline,', 'Auxin', 'Gibberellin', 'Cytokinin']
            ),
            $make(
                'Genetic Variation in clones may arise due to?',
                'C',
                'Clones are genetically identical, so variation must arise from somatic mutations (mutations in non-reproductive cells) rather than sexual recombination.',
                'understand',
                ['Segregation and recombination', 'Mechanical mixture', 'Somatic mutation', 'All of the above']
            ),
            $make(
                'Breeding for disease resistance requires',
                'D',
                'A successful breeding program requires a source of resistance genes, planned hybridization to transfer those genes, and rigorous disease testing to confirm resistance.',
                'understand',
                ['a good source of resistance.', 'Planned hybridisation', 'Diseases test', 'All of these']
            ),
            $make(
                'During hybridization how we can remove stamens from the flower bud?',
                'C',
                'Emasculation is the removal of stamens (anthers) from a flower bud before they shed pollen, to prevent self-pollination during controlled hybridization.',
                'remember',
                ['By crossing', 'By Selfing', 'By emasculation', 'By caping']
            ),
            $make(
                'Which of the following is not used for crop improvement?',
                'A',
                'Inbreeding reduces genetic variation and can lead to inbreeding depression, so it is not typically a primary method for crop improvement, although it is used in developing pure lines. Introduction, hybridization, and mutation breeding are standard methods.',
                'understand',
                ['Inbreeding,', 'Introduction', 'Hybridization', 'Mutations.']
            ),
            $make(
                'If water table is comparatively high, the irrigation canal becomes useless, due to?',
                'B',
                'A high water table, combined with canal irrigation, can lead to waterlogging, where the soil becomes saturated and air is displaced, harming crop roots.',
                'understand',
                ['Large amount of seepage', 'Water logging of the cultivated areas', 'Uncertain water demand', 'All the above']
            ),
            $make(
                'The main cause of silting up a channel is?',
                'D',
                'A non-regime section, inadequate slope, and defective head regulators can all reduce the flow velocity of water in a canal, causing sediment to settle and silt up the channel.',
                'understand',
                ['Non-regime section', 'Inadequate slope', 'Defective head regulator,', 'All the above']
            ),
            $make(
                'Pick up the correct statement from the following?',
                'C',
                'Capillary water is the form of soil moisture that is available to plants. Gravity water drains away, and hygroscopic water is held too tightly by adhesion to be used by plants.',
                'remember',
                [
                    'Gravity water is harmful to crops',
                    'Hygroscopic water remains attached to soil molecules by chemical bond',
                    'Capillary moisture held in the soil pores against gravity by surface tension, is utilized by plants',
                    'All the above',
                ]
            ),
            $make(
                'Pick up the incorrect statement from the following?',
                'D',
                'All the statements A, B, and C are correct descriptions of free flooding, check method, and furrow irrigation, respectively.',
                'understand',
                [
                    'In free flooding irrigation, water is admitted at one corner of a field and is allowed to spread over the entire area',
                    'In check method of irrigation, the field is divided into smaller compartments and water is admitted to each in turn',
                    'In furrow irrigation water is admitted between the rows of plants in the field',
                    'None of these.',
                ]
            ),
            $make(
                'A fall in a canal bed is generally provided, if',
                'A',
                'A fall structure is constructed to dissipate excess energy and lower the water level when the natural ground slope is steeper than the designed bed slope of the canal.',
                'understand',
                [
                    'Ground slope exceeds the designed bed slope.',
                    'Designed bed slope exceeds the ground slope.',
                    'Ground slope is practically the same as the designed bed slope.',
                    'None of these',
                ]
            ),
            $make(
                'Effective precipitation for a crop may be defined as?',
                'D',
                'Effective precipitation is the portion of rainfall that is stored in the soil profile within the crop\'s root zone and is available for plant uptake.',
                'remember',
                [
                    'Total precipitation minus the loss due to evaporation.',
                    'Total precipitation minus the loss due to infiltration.',
                    'Total precipitation during the crop period.',
                    'Available water stored in soil within root zone of the crop.',
                ]
            ),
            $make(
                'Which one of the following statements is correct?',
                'D',
                'All statements accurately describe the complementary nature of canal and drainage systems, how canals distribute water, and how drains collect excess water.',
                'understand',
                [
                    'The canal system and the drainage system are complementary.',
                    'The canal system runs on ridges, gets divided into smaller channels and spreads its water on the land.',
                    'The drainage system runs along the lowest line, collects drainage water from the slopes and joins the main stream.',
                    'All the above.',
                ]
            ),
            $make(
                'Which one of the following is the chemical which is used for killing unwanted weeds?',
                'A',
                'Herbicides are chemicals specifically designed to kill or inhibit the growth of unwanted plants (weeds).',
                'remember',
                ['Herbicides', 'Genocides', 'Fungicides', 'Parricides']
            ),
            $make(
                'Of the following, which one is false about weeds?',
                'C',
                'This statement is false. Parasitic weeds (like Striga or dodder) are dependent on a host plant for nutrition and cannot grow independently in the soil.',
                'understand',
                [
                    'Weeds are pests and guest plants',
                    'Plants growing where undesirable',
                    'Parasitic weeds are independent on the soils to grow',
                    'All weeds have no beneficial effect for other',
                ]
            ),
            $make(
                'Biology of weeds which deals about?',
                'C',
                'Weed biology studies the ecology of weeds, including how they interact with their environment, other plants, and management practices.',
                'remember',
                ['The lifestyle of the weeds.', 'The lifecycle of the weeds', 'The interaction between weeds and their environment', 'The classification of weeds based on their origin']
            ),
            $make(
                'Which of the following is the method of classifying weeds morphologically?',
                'C',
                'Morphological classification of weeds includes grouping them as monocotyledons (grasses, sedges) or dicotyledons based on the number of seed leaves.',
                'remember',
                ['Based on their lifecycle', 'Based on their reproduction methods', 'Based on umber of cotyledons or embryonic leaves', 'Based on their photosynthetic efficiency']
            ),
            $make(
                'Of the following, which one is not encourage the establishment and survival of weeds?',
                'C',
                'Good agronomic practices (e.g., proper crop rotation, competitive crop varieties, timely weeding) help suppress weeds, whereas poor practices encourage them.',
                'understand',
                ['Climatic factors', 'Edaphic factors', 'Good agronomic practices.', 'Poor agronomic practices']
            ),
            $make(
                'Inhibition of a plant\'s growth due to the release of bio-chemicals in the environment is?',
                'A',
                'Allelopathy is the chemical-mediated inhibition of one plant\'s growth by another through the release of allelochemicals.',
                'remember',
                ['Allelopathy', 'Competition', 'Bio herbicides', 'Herbicides mode of action']
            ),
            $make(
                'The minimum period of time during which the crop must be free of weeds in order to prevent loss in yield is?',
                'A',
                'The critical period is the window during crop development when weed competition causes the greatest yield loss, so the crop must be kept weed-free during this time.',
                'remember',
                ['Critical period of weed-crop competition', 'Ratio of weed-crop competition', 'Critical period of crops placement', 'Economical threshold levels.']
            ),
            $make(
                'Which one is not true about modern tillage?',
                'B',
                'Modern tillage concepts focus on reducing soil disturbance (minimum/zero tillage) and conserving soil and water (conservation tillage), not increasing the number of tillage operations.',
                'understand',
                ['Minimum tillage', 'Many tillage', 'Zero tillage', 'Conservation tillage.']
            ),
            $make(
                'Crops grown and plowed under while still green in order to improve soil fertility is?',
                'A',
                'Green manure crops are grown specifically to be incorporated into the soil while still green to add organic matter and nutrients.',
                'remember',
                ['Green manure', 'Catch crops.', 'Relay crops', 'Hay crops.']
            ),
            $make(
                'Ability of seeds to germinate under optimal conditions is?',
                'C',
                'Viability is the capacity of a seed to germinate and produce a normal seedling under favorable conditions.',
                'remember',
                ['Vigor', 'Seed Quality', 'Viability', 'Varietal Purity.']
            ),
            $make(
                'All of the following crops are two seasonal, except one?',
                'A',
                'Cotton is typically grown as a single-season (annual) crop in most regions, while ginger and turmeric are long-duration crops that can be left in the ground for multiple seasons in some tropical systems.',
                'remember',
                ['Cotton', 'Ginger', 'Wheat', 'Tumeric.']
            ),
            $make(
                'Of the following statements, which one is not true about pulse crops?',
                'D',
                'Pulse crops (legumes) generally exhibit epigeal germination (cotyledons emerge above ground), not hypogeal.',
                'remember',
                ['They do have dicotyledonous', 'Their seeds are rich in protein.', 'They can fix atmospheric nitrogen', 'They are hypogeal during germination']
            ),
            $make(
                'An irreversible increase in size, volume or mass of a cell or organ or whole organisms?',
                'C',
                'Growth is defined as an irreversible increase in size, volume, or mass of an organism or its parts.',
                'remember',
                ['Reproduction', 'Development.', 'Growth', 'Production']
            ),
            $make(
                'Of the following, which one is not major cereal crop of Ethiopia?',
                'D',
                'Soybean is an oilseed/pulse crop. The major cereals in Ethiopia are teff, wheat, barley, maize, and sorghum.',
                'remember',
                ['Wheat', 'Barley', 'Maize', 'Soybean']
            ),
            $make(
                'Which experimental design involves main plots and sub-plots in its layout?',
                'A',
                'A split-plot design is used when factors have different levels of precision; one factor (main plot) is applied to larger areas, and another (sub-plot) to smaller areas within them.',
                'remember',
                ['Split plot design', 'Lattice experimental design', 'Incomplete balanced design.', 'Factorial experimental design']
            ),
            $make(
                'One of the following is not source of variation of RCBD?',
                'B',
                'In a Randomized Complete Block Design (RCBD), variation is partitioned into Block, Treatment, and Experimental Error. "Column" is a feature of Latin Square designs, not RCBD.',
                'remember',
                ['Block', 'Column', 'Treatment', 'Experimental Error']
            ),
            $make(
                'Which of the following experimental design is most widely used in field?',
                'D',
                'RCBD is the most common field design because it is flexible and controls for one source of variability (blocks) effectively.',
                'remember',
                ['Latin square design', 'Incomplete block design', 'Completely randomized design', 'Randomized complete block design.']
            ),
            $make(
                'Of the following which one is true?',
                'D',
                'All statements are correct regarding post-harvest physiology of vegetables.',
                'understand',
                [
                    'High temperature increase the rate of water loss in vegetable crops',
                    'Vegetable products must be stored at high RH (>90%) except: root and tuber crops (RH= 50-60%)',
                    'The temperature at which maximum storage is attained varies from product to product',
                    'all',
                ]
            ),
            $make(
                'A science dealing with cultivation, harvesting, post-harvest handling, processing and marketing of vegetable crops?',
                'A',
                'Olericulture is the science and art of vegetable production. Pomology deals with fruits, and floriculture with flowers.',
                'remember',
                ['Olericulture', 'Pomology', 'Floriculture', 'A and B']
            ),
            $make(
                'Which vegetables are growing under the ground?',
                'B',
                'These are root and tuber vegetables that develop underground.',
                'remember',
                ['cabbage, lettuce, spinach', 'Potatoes, carrots, beets', 'Green beans, peas, and Okra', 'all']
            ),
            $make(
                'Of the following which one is the importance of vegetables storage?',
                'D',
                'Storage serves all these purposes: extending availability, supporting processing, and maintaining quality.',
                'understand',
                [
                    'To ensure regular supply of seasonal produce all year round',
                    'Provision for large scale processing',
                    'Preservation of nutritional quality and weapon for national stability',
                    'all',
                ]
            ),
            $make(
                'As you will be a plant science production expert in commercial vegetable farms and you need to prepare seedlings for your production site, what is your consideration for vegetable nursery site selection?',
                'D',
                'While all factors matter, the most direct biological requirement is suitable soil and a reliable water supply for the nursery.',
                'apply',
                ['Land gradient', 'Proximity to planting site', 'Proximity to services', 'Nursery soil and water supply']
            ),
            $make(
                'Which of the following is correctly matched?',
                'D',
                'Sweet potato (Convolvulaceae), Tomato (Solanaceae, formerly Lycopersicon esculentum), Onion (Amaryllidaceae/Alliaceae, Allium cepa), and Cabbage (Brassicaceae, Brassica oleracea) are all scientifically classified correctly.',
                'remember',
                [
                    'Sweet potato Convolvulaceae',
                    'Tomato Lycopersicon esculentum',
                    'Onion Allium cepa',
                    'Cabbage Brassica oleracea',
                ]
            ),
            $make(
                'Which of the following is the opportunities for vegetables production in Ethiopia?',
                'D',
                'Ethiopia has diverse agro-ecologies, water resources, and proximity to export markets.',
                'understand',
                [
                    'The presence of favorable agro-ecological conditions for successful growing of various fruit crops.',
                    'Proximity of the country to fertile markets of Europe and Middle East Asia',
                    'Potential water resources',
                    'all.',
                ]
            ),
            $make(
                'Which method of classification is very helpful for botanist and breeder who are interested to study morphology, cross ability and taxonomic character?',
                'A',
                'Botanical (taxonomic) classification groups plants by evolutionary relationships and morphological characteristics, which is essential for breeders studying crossability.',
                'remember',
                ['Botanical classification', 'Classification based on climatic requirement', 'Classification based on flowering habit', 'Classification based on nature and structure of ovary wall']
            ),
            $make(
                'Banana is commercially propagated by?',
                'A',
                'Sword suckers are the preferred commercial propagules for bananas because they are vigorous and produce high-quality plants.',
                'remember',
                ['Sword sucker', 'Water sucker', 'Rhizome', 'Peepers']
            ),
            $make(
                'Among the following which one is a post-harvest practice accomplished by flooding spraying or immersing the produce by water?',
                'A',
                'Hydrocooling is a post-harvest cooling method where produce is cooled by contact with cold water (flooding, spraying, or immersion).',
                'remember',
                ['hydro cooling', 'Sorting', 'grading', 'all.']
            ),
            $make(
                'Which is not applicable to vegetatively propagated fruits?',
                'D',
                'Vegetative propagation produces clones (true-to-type), so it does not create new genetic types; it conserves the existing genotype.',
                'understand',
                ['To get true to type plants', 'To protect an elite quality', 'To conserve a plant', 'To get a new type of plant']
            ),
            $make(
                'Of the following which one is pre-condition required for establishment of orchards?',
                'A',
                'Site selection is the foundational pre-condition; all other steps depend on choosing a suitable site first.',
                'remember',
                ['Site selection', 'Land preparation', 'Laying out the planting field', 'Digging holes for planting']
            ),
            $make(
                'Which of the following is correctly matched?',
                'D',
                'All these groupings are generally correct, although some classifications can vary by region.',
                'remember',
                [
                    'Tropical fruits Banana, Pineapple, Guava, Cashew, Papaya',
                    'Temperate fruits Plum, Apple, Grape',
                    'Sub-tropical fruits Avocado, Citrus, Passion fruit and peach',
                    'all.',
                ]
            ),
            $make(
                'As you will be a plant science production manager in large scale fruit farm and you need to expand the area of production site, what is your consideration for that purpose?',
                'D',
                'Climate (including temperature) and water availability are the primary determinants of which fruit crops can be grown successfully at a new site.',
                'apply',
                ['Temperature', 'Soil', 'Topography', 'Climate and water availability']
            ),
            $make(
                'Which one is an approach for searching new facts through organized scientific investigation?',
                'B',
                'Research is the systematic process of investigation to discover or verify new facts.',
                'remember',
                ['Hypothesis', 'Research', 'Plant Science', 'Plant pathology']
            ),
            $make(
                'Which one the following is a purpose of a research?',
                'C',
                'Research can have multiple purposes including solving problems, testing hypotheses, and achieving goals.',
                'understand',
                ['to provide solution for complex problems.', 'To test a hypothesis.', 'all', 'To attain the Goal']
            ),
            $make(
                'Which one of the following terms well define qualitative data?',
                'B',
                'Qualitative data is non-numerical and describes qualities or characteristics that are not easily measured.',
                'remember',
                ['numerical/ measurable data', 'none measurable data', 'anthropological and sociological research data', 'All except A']
            ),
            $make(
                'Choose the correct steps for scientific research?',
                'C',
                'The correct sequence is: identify the problem, review existing information, collect data, analyze data, and draw conclusions.',
                'remember',
                [
                    'problem identification- analysis- data collection- reviewing information',
                    'drawing conclusion - analysis - data collection - problem identification',
                    'problem identification-reviewing information - data collection-analysis-drawing conclusion',
                    'A and C',
                ]
            ),
            $make(
                'The written document for the requesting both authorization and funds to undertake a specific project in a laboratory, library or field is called?',
                'C',
                'A research proposal is a written document that outlines a planned project and requests approval and funding.',
                'remember',
                ['agreement format', 'memorandum of Agreement', 'proposal', 'official letter']
            ),
            $make(
                'One of the following is not an outline of research proposal?',
                'D',
                'Results and discussion are part of a research report or thesis, not a proposal (which is written before the research is conducted).',
                'remember',
                ['title', 'introduction', 'literature review.', 'result and discussion']
            ),
            $make(
                'Which of the following is an assumption or guesses about the relationship between two research variable?',
                'B',
                'A hypothesis is a testable statement or prediction about the relationship between variables.',
                'remember',
                ['literature review', 'hypothesis', 'work plan', 'objectives']
            ),
            $make(
                'Which one of the following is an abiotic factor for the development of a plant disease?',
                'D',
                'Abiotic factors are non-living; weather damage is an abiotic cause of disease-like symptoms. The others are biotic (living) agents.',
                'remember',
                ['parasitic microorganism', 'nematodes', 'disease and pests', 'damage from weather.']
            ),
            $make(
                'Which of the following is a symptom of diseased plant?',
                'C',
                'Necrosis (death of plant tissue) is a clear symptom of disease. The other options describe broader categories or conditions.',
                'remember',
                ['under development', 'over development', 'necrosis/death', 'Wilting']
            ),
            $make(
                'One of the following is the scanting pattern of disease assessment in the field?',
                'D',
                'Transect, zig-zag, and diamond are all valid patterns for sampling and assessing disease in a field.',
                'remember',
                ['transect', 'zig Zag', 'diamond', 'all']
            ),
            $make(
                'Among the following which one is an organism that man regards as a harmful to his personal properties or environment?',
                'C',
                'A pest is any organism that is harmful or unwanted from a human perspective.',
                'remember',
                ['animal', 'universe', 'pest', 'human beings']
            ),
            $make(
                'Of the following one is defined as the physical harm or distraction to a valued commodity caused by the presence of activity of a pest?',
                'D',
                'Damage is the physical harm or loss in value caused by a pest.',
                'remember',
                ['Threshold', 'Injury', 'Tolerance', 'Damage']
            ),
            $make(
                'Which of the following are the major pillars of disease triangle?',
                'B',
                'The disease triangle requires a susceptible host, a virulent pathogen, and a conducive environment for disease to develop.',
                'remember',
                [
                    'Resistant Host- a virulent pathogen none conducing environment',
                    'Susceptible Host - virulent pathogen conducive environment',
                    'Disease-bacteria- fungi',
                    'Biotic factor- Abiotic factors- Environment',
                ]
            ),
            $make(
                'The use of living organism that are predators to control pest is called?',
                'B',
                'Biological control uses natural enemies (predators, parasitoids, pathogens) to manage pest populations.',
                'remember',
                ['cultural pest control', 'Biological pest control', 'mechanical pest control', 'Chemical pest control']
            ),
            $make(
                'Which one is not an example of a relative method to assess economic threshold levels for an insect pest is?',
                'D',
                'All these are relative sampling methods used to estimate pest density for making management decisions.',
                'remember',
                ['Number of insects per leaf', 'Number of insects per plant', 'Number of insects per twig', 'All of the above']
            ),
            $make(
                'The honey bee waggle dance conveys information about the location of nectar sources to other worker bees in the hive. Which of the following senses do worker bees use to interpret the dance?',
                'D',
                'Worker bees follow the dancing bee in the dark hive and interpret the dance through tactile (touch) cues and vibrations.',
                'remember',
                ['Sight.', 'Smell.', 'Taste.', 'Touch.']
            ),
            $make(
                'An example of a biological control against insects is?',
                'D',
                'Sex pheromones (hormones) can be used in biological control strategies (e.g., mating disruption) to manage insect pests.',
                'remember',
                ['Herbicides', 'Wildlife refuges', 'Pesticides', 'Sex hormones']
            ),
            $make(
                'Which insect orders contain species that are important pests of domestic animals?',
                'C',
                'Diptera (flies, mosquitoes) and Phthiraptera (lice) contain many important ectoparasites of domestic animals.',
                'remember',
                ['Siphonaptera and Coleoptera', 'Orthoptera and Hemiptera', 'Diptera and Phthiraptera', 'All of these']
            ),
            $make(
                'Which control strategy is likely to have the greatest impact on non-target organisms?',
                'A',
                'Chemical pesticides are broad-spectrum and can harm non-target organisms, including beneficial insects, wildlife, and humans.',
                'understand',
                ['Chemical control', 'Cultural control', 'Biological control', 'Physical/mechanical control']
            ),
            $make(
                'Which orders are most important in the transmission of human disease?',
                'C',
                'Diptera (mosquitoes, flies) and Phthiraptera (lice) are major vectors of human diseases.',
                'remember',
                ['Phasmatodea and Odonata', 'Hymenoptera and Siphonaptera', 'Diptera and Phthiraptera', 'Hemiptera and Thysanoptera']
            ),
            $make(
                'Chitin is most abundant in which part of the exoskeleton?',
                'C',
                'The procuticle is the thickest layer of the insect exoskeleton and is composed primarily of chitin and proteins.',
                'remember',
                ['Epicuticle', 'Cuticulin layer', 'Procuticle', 'Epidermis']
            ),
            $make(
                'Plant biotechnology involves?',
                'D',
                'Plant biotechnology encompasses a wide range of applications including producing valuable compounds, rapid propagation, and virus elimination.',
                'remember',
                ['Production of valuable products in plants', 'rapid clonal multiplication of desired genotypes', 'Production of virus free plants', 'All of the above']
            ),
            $make(
                'The most common solidifying agent used in micro propagation is?',
                'A',
                'Agar is a polysaccharide extracted from seaweed and is the standard gelling agent for plant tissue culture media.',
                'remember',
                ['agar', 'dextran', 'mannan', 'all of these']
            ),
            $make(
                'The culturing of cells in liquid agitated medium is called?',
                'D',
                'Suspension culture involves growing cells in a liquid medium that is continuously agitated.',
                'remember',
                ['liquid culture', 'micro propagation', 'Agar culture', 'Suspension culture']
            ),
            $make(
                'Which of the following is best suited method for production of virus free plants?',
                'B',
                'The meristematic dome is often free of viruses, so culturing the meristem can produce virus-free plants.',
                'remember',
                ['embryo culture', 'Meristem culture', 'ovule culture', 'anther culture']
            ),
            $make(
                'Gene silencing is generally termed as?',
                'A',
                'Gene silencing refers to the epigenetic or genetic mechanisms that "switch off" or suppress the expression of a gene.',
                'remember',
                ['switching off.', 'switching on.', 'absence.', 'presence.']
            ),
            $make(
                'The production of adventitious roots and shoots from cells of tissue culture is termed?',
                'A',
                'Organogenesis is the process by which adventitious roots and shoots are induced to form from cultured cells or tissues.',
                'remember',
                ['organogenesis', 'micro propagation', 'callus culture', 'Suspension culture']
            ),
            $make(
                'Protoplast fusion and somatic hybridization in plant are based on which the following?',
                'D',
                'Somatic hybridization requires isolation of protoplasts (cells without walls), fusion of their nuclei, and regeneration of a new cell wall to form a hybrid cell.',
                'understand',
                ['Protoplast isolation.', 'Cell wall regeneration.', 'Fusion of nuclei.', 'All the above.']
            ),
            $make(
                'Which one is not true about the specific objectives of the Soil Fertility and Plant Nutrition?',
                'D',
                'All listed statements are valid objectives for studying soil fertility and plant nutrition.',
                'understand',
                [
                    'To describe how plants take up or absorb nutrients',
                    'Identify and describe plant nutrients deficiency symptoms',
                    'Describe how soil organic matter, C.E.C, PH, affect nutrient availability',
                    'Evaluate nutrient and soil amendment',
                ]
            ),
            $make(
                'Which one of the following is not Macronutrients?',
                'D',
                'Manganese (Mn) and Zinc (Zn) are micronutrients required in small amounts. The others are macronutrients.',
                'remember',
                ['N & K', 'Ca & Mg', 'P & S', 'Mn & Zn']
            ),
            $make(
                'Among the following one is the capacity to produce a certain yield of crops or other plants with optimum management?',
                'B',
                'Soil productivity is the capacity of a soil to produce a specific yield under a defined management system.',
                'remember',
                ['Soil fertility', 'soil productivity', 'soil system', 'soil colloids']
            ),
            $make(
                'Which one is not true about theory of Liebig (1803-1873)?',
                'A',
                'Liebig is famous for the Law of the Minimum, but he was not the first to propose theories about soil fertility and plant nutrition.',
                'understand',
                [
                    'for the first time he gave a theory about soil fertility and plant nutrition.',
                    'Carbon for plants from CO2 of atmosphere.',
                    'Hydrogen and oxygen for plant comes from water.',
                    'Phosphorus is necessary for seed formation.',
                ]
            ),
            $make(
                'Which one is the most concentrated form of phosphate, which is required by plants?',
                'A',
                'P2O5 (phosphorus pentoxide) is the standard expression for the phosphorus content of fertilizers and represents the most concentrated form of phosphate.',
                'remember',
                ['P2O5', '((NH4)2HPO4)', '(Ca(H2PO4)2)', 'P2O3']
            ),
            $make(
                'The term Actinomycetes refers?',
                'D',
                'Actinomycetes are a group of Gram-positive bacteria that form filamentous structures resembling fungal hyphae.',
                'remember',
                [
                    'conversion of organic Phosphorus compounds to inorganic.',
                    'conversion of inorganic Phosphorus to organic Phosphorus',
                    'break down of P into soil over a long period of time',
                    'group of bacteria with a superficial resemblance to fungi',
                ]
            ),
            $make(
                'Which of the following is the dissolved forms of plant-available P in the soil solution?',
                'A',
                'Plants take up phosphorus primarily as orthophosphate ions (H2PO4⁻ and HPO4²⁻) dissolved in the soil solution.',
                'remember',
                ['Orthophosphates', 'Phosphorus', 'Solution', 'Weathering']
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

        $this->command->info('Plant Science Model Exam Wachemo seeded successfully with ' . count($questions) . ' questions.');
    }
}
