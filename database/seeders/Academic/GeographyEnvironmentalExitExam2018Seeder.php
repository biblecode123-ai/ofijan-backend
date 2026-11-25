<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeographyEnvironmentalExitExam2018Seeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('name', 'like', '%Geography%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Environmental%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Natural%')->value('id')
            ?? 1;

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id')
            ?? DB::table('exam_categories')->where('name', 'like', '%Exit%')->value('id');

        $courseCode = 'GEOG-EXIT-2018';
        $course = DB::table('courses')->where('code', $courseCode)->first();
        if (!$course) {
            $courseId = DB::table('courses')->insertGetId([
                'code' => $courseCode,
                'name' => 'Geography & Environmental Exit Exam 2018',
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

        $examTitle = 'Geography & Environmental Exit Exam 2018';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
        } else {
            $examId = max(10078, (int) DB::table('exams')->max('id') + 1);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => $examTitle,
            'description' => 'Geography & Environmental Science exit exam 2018 — complete questions with explanations covering GIS, remote sensing, population geography, physical geography, economic geography, food security, natural resource management, development geography, cartography, and land use planning.',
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
                'To ensure every household in a village has an equal chance of being selected for a survey, you would use:',
                'C',
                'In simple random sampling, every individual or sampling unit in the target population has an equal and known non-zero probability of selection, eliminating selection bias. The other options are non-probability sampling methods.',
                'remember',
                ['Purposive sampling', 'Snowball sampling', 'Simple random sampling', 'Convenience sampling']
            ),
            $make(
                'The TIN model is primarily used to represent which type of data?',
                'B',
                'A TIN (Triangulated Irregular Network) is a vector-based digital geographic dataset used to represent continuous surface topography and terrain elevation using irregularly distributed contiguous, non-overlapping triangles.',
                'remember',
                ['Land parcel', 'Surface', 'Population density polygons', 'Road networks']
            ),
            $make(
                'What is the contour interval on a topographic map if the elevation point X at one contour line is 1550 meters and at the next contour line is 3500 meters?',
                'E',
                'The contour interval is the vertical difference in elevation between two consecutive contour lines: Contour Interval = 3500 m - 1550 m = 1950 m. Because 1950 m is not listed among options A–D, "None" is the correct choice.',
                'apply',
                ['1510 meters', '1550 meters', '1500 meters', '1520 meters', 'None']
            ),
            $make(
                'GIS Software:',
                'D',
                'GIS software comprises computer programs and application suites designed to capture, store, manipulate, analyze, manage, and present all varieties of geographically referenced data. Option A describes data, B describes people/procedures, and C describes hardware.',
                'remember',
                [
                    'are the attribute tables, satellite imagery, and GPS coordinates used',
                    'define the problem, operate the system, and interpret the results',
                    'include the scanners, key board and CPU',
                    'is used to store, analyze, and display geographic information',
                ]
            ),
            $make(
                'Which one of the following is INCORRECT about livelihood and food security?',
                'B',
                'Aggregate food availability at national or global levels does not guarantee food access, utilization, or entitlement for individual households due to income inequalities, market barriers, and distribution failures.',
                'understand',
                [
                    'Livelihoods and food security are intricately linked, with each influencing the other.',
                    'The availability of food at larger scale guarantees food security at household or individual level.',
                    'Livelihoods include the strategies people use to manage risks, build resilience, and adapt to changes in their environment',
                    'Livelihood and food security are interconnected concepts that are central to human well-being and development',
                ]
            ),
            $make(
                'One of the following is NOT TRUE about Meta data?',
                'D',
                'Metadata provides documentation that explains data origin, accuracy, coordinate system, and projection; it is structured documentation, not "inadequate information."',
                'understand',
                [
                    'Year of data acquisition and data source are typical metadata about geo-data',
                    'Meta data are data about data',
                    'Information about certain book is a good example of metadata',
                    'Meta data are inadequate information about the geo-dataset',
                ]
            ),
            $make(
                'A coordinate system is essential in GIS because it:',
                'B',
                'Coordinate systems establish a mathematical referencing framework (using geographic or projected planar coordinates) to integrate and position multiple spatial layers relative to the Earth\'s surface.',
                'understand',
                [
                    'Stores descriptive information about map features',
                    'Provides a common reference framework to accurately locate spatial data',
                    'Determines the color scheme for a map',
                    'Increases the resolution of satellite images',
                ]
            ),
            $make(
                'Calculating the Household Food Insecurity Access Scale relies on data collected through:',
                'B',
                'The Household Food Insecurity Access Scale (HFIAS) is an experiential metric based on a standardized questionnaire capturing self-reported anxiety, accessibility problems, and reduced food intake over the prior 30 days.',
                'remember',
                ['Port shipment logs', 'standardized questionnaire about experiences of anxiety and shortage', 'Rainfall measurements', 'Soil samples']
            ),
            $make(
                'Population geography is best defined as:',
                'A',
                'Population geography analyzes geographic variations in demographic phenomena, focusing on spatial patterns of human distribution, composition, fertility, mortality, and migration.',
                'remember',
                ['The spatial aspect of demography, distribution, density and movement', 'The economics of global trade', 'Historical political boundaries', 'Genetic makeup of different human groups']
            ),
            $make(
                'Which one of the following terrain attributes is NOT directly determined from elevation data?',
                'D',
                'Slope, aspect, and surface curvature are primary terrain derivatives calculated directly from Digital Elevation Models (DEMs). Soil water content is a soil hydrological parameter requiring field sampling, sensor telemetry, or hydrological modeling.',
                'understand',
                ['Curvature', 'Aspect', 'Slope', 'Soil water content']
            ),
            $make(
                'Coriolis force is created mainly due to?',
                'D',
                'The Coriolis effect is an apparent inertial deflection of moving fluids (air and ocean currents) produced by the Earth\'s rotation on its axis.',
                'remember',
                ['Revolution of the earth\'s surface', 'Gravitation of the Earth', 'Heating and cooling of the earth\'s surface', 'The rotation of the earth\'s surface']
            ),
            $make(
                'The "smart growth" principle focuses on:',
                'C',
                'Smart growth is an urban planning strategy promoting compact, walkable, transit-oriented development to curb urban sprawl and conserve open land and environmental resources.',
                'remember',
                ['Expanding rural agricultural practices', 'Building larger industrial hubs', 'Sustainable and efficient land use', 'Reducing public transportation options']
            ),
            $make(
                'How does urban planning address environmental degradation?',
                'D',
                'Sustainable urban planning counteracts ecological impacts by incorporating green spaces, protected ecological corridors, energy-efficient building standards, permeable surfaces, and sustainable transit.',
                'understand',
                [
                    'Halting all rural-to-urban migration.',
                    'Limiting urban development projects',
                    'Prioritizing industrial growth over conservation',
                    'Promoting green infrastructure and sustainability practices',
                ]
            ),
            $make(
                'Which of the following is TRUE about the sensing of emitted energy?',
                'C',
                'Remote sensing relies on electronic and computational interpretation of processed imagery to extract spatial information about target objects and surfaces.',
                'understand',
                [
                    'Once the energy makes its way to the target through the atmosphere, it interacts with the target depending on the properties of the target but not the radiation.',
                    'The energy travels from its source to the target; it doesn\'t contact and interact with the atmosphere it passes through.',
                    'The processed image is interpreted digitally or electronically, to extract information about the target which was illuminated.',
                    'After the energy has been scattered by, or emitted from the target, we don\'t require a sensor to collect and record the electromagnetic radiation.',
                ]
            ),
            $make(
                'Which of the following is a primary social indicator of country\'s level of development?',
                'C',
                'Adult literacy rate is a core human and social development metric (included in the Human Development Index), whereas GDP, stock indices, and trade balances are strictly macroeconomic metrics.',
                'understand',
                ['Stock market Index', 'Gross Domestic Product', 'Adult Literacy Rate', 'Balance of Trade']
            ),
            $make(
                'Of the following branches of geography, one concerned with the distribution, composition, migrations and growth of inhabitants, which are related to spatial variations in the nature of places?',
                'B',
                'Population geography investigates how spatial differences across regions affect and reflect human numbers, growth rates, age-sex structures, and migratory patterns.',
                'remember',
                ['Historical Geography', 'Population Geography', 'Political Geography', 'Cultural Geography']
            ),
            $make(
                'Developing counties:',
                'C',
                'Developing nations are typically in Stage 2 or early Stage 3 of demographic transition, featuring high birth rates alongside declining death rates, resulting in rapid natural population increase.',
                'understand',
                [
                    'use a disproportionate amount of the world\'s resources',
                    'have relatively few people experiencing poverty',
                    'have high levels of population growth',
                    'have stable birth and death rates',
                ]
            ),
            $make(
                'A planning department creates a series of maps over layering data on population density, floodplains, existing transportation lines, and protected wetlands to determine a land for a new residential expansion. This is a direct application of:',
                'D',
                'Multi-criteria GIS suitability analysis overlays categorical and continuous spatial criteria to determine optimal sites for specific land-use zoning or urban expansion.',
                'apply',
                ['Shift-share analysis', 'Input-output analysis', 'Cost-benefit analysis', 'Suitability Analysis']
            ),
            $make(
                'One of the following is CORRECT about a projected coordinate system?',
                'A',
                'A projected coordinate system projects spherical coordinates onto a 2D planar surface defined by constant Cartesian grid coordinates (X, Y or Easting, Northing).',
                'remember',
                [
                    'Location is identified by X, Y coordinates on a grid',
                    'It has irregular lengths & angles across the two dimensions',
                    'It is represented on spherical, 3-dimensional curve',
                    'It is not based on a geographic coordinate system',
                ]
            ),
            $make(
                'The over-extraction of groundwater for irrigation leading to falling water tables is an example of:',
                'A',
                'Pumping groundwater faster than the aquifer\'s natural recharge rate causes cone depression and dropping water tables, exhausting the available reserve.',
                'understand',
                ['Resource depletion', 'Natural resource renewal', 'Resource conservation', 'Sustainable management']
            ),
            $make(
                'A primary source of social change is:',
                'B',
                'Changes in population size, age profiles, migration, and urbanization alter social arrangements, labor structures, and community relationships.',
                'understand',
                ['Unchanging political system', 'Demographic shifts', 'Static cultural traditions', 'Complete geographic isolation']
            ),
            $make(
                'Mathematical and geometric process whereby the information on the surface of a sphere is able to be transferred onto a flat piece of paper is?',
                'B',
                'Map projection is the systematic mathematical transformation of angular coordinates from the curved earth reference ellipsoid onto a flat two-dimensional map surface.',
                'remember',
                ['Coordinate system', 'Map Projection', 'Geodesy', 'Geographic Information system']
            ),
            $make(
                'Which of the following is NOT among the principles of natural resource management?',
                'C',
                'Modern natural resource management principles emphasize participatory, community-based, and adaptive governance over centralized, top-down approaches.',
                'understand',
                [
                    'Continuous monitoring, learning, and adjusting strategies as new information becomes available',
                    'Maintaining the long-term availability of resources, ensuring that their use does not compromise their capacity to regenerates',
                    'Adopting a top-down approach so that it takes into account the ecological, social, and economic factors in an area',
                    'Responding to changing conditions, such as shifts in climate or market dynamics.',
                ]
            ),
            $make(
                'Which of the following best demonstrates a continued relevance of von Thünen\'s agricultural land use model in the modern world?',
                'A',
                'Von Thünen\'s core principle states that goods with higher perishability and transport friction (e.g., fresh milk, market gardening) are placed closer to consumption nodes to minimize transport costs.',
                'analyze',
                [
                    'The model core principle of perishability & transportation cost, where dairy farms & vegetable production are located close to urban centers',
                    'It is more relevant for explaining modern industrial location than it ever was for explaining historical agricultural patterns.',
                    'The model perfectly predicts the concentric ring pattern of agricultural activities around every major city in the world today',
                    'Its focus on the cost of land rent is the primary factor determining the global location of semiconductor fabrication plants.',
                ]
            ),
            $make(
                'Which one of the following is the reason for seasonal variation of air pressure?',
                'C',
                'Seasonal shifts in the solar zenith drive differential heating, which reorganizes atmospheric mass through global convergence, divergence, and migration of the ITCZ and pressure belts.',
                'understand',
                [
                    'Differential heating produces similar density in the atmosphere',
                    'Differences in water vapor content in the atmosphere',
                    'Distribution of mass by atmospheric circulation',
                    'Force of the gravity is minimum at the poles and maximum at the equator',
                ]
            ),
            $make(
                'A pull factor of the population dynamics of certain country:',
                'D',
                'Industrialization generates employment, better wages, and improved economic infrastructure, serving as an economic pull factor that attracts migrants to cities.',
                'understand',
                ['War', 'Social reform', 'Public Sanitation', 'Industrialization']
            ),
            $make(
                'To correct for atmospheric scattering in a satellite image, a remote sensing specialist would apply:',
                'C',
                'Atmospheric correction algorithms remove the distorting effects of Rayleigh and Mie scattering as well as aerosol absorption to retrieve true surface reflectance values.',
                'apply',
                ['A coordinate transformation', 'A cartographic projection', 'An atmospheric correction', 'A vector digitization']
            ),
            $make(
                'The construction of a large dam demonstrates the human impact of:',
                'A',
                'Dam reservoirs impound seasonal runoff, trap bedload and suspended sediments, disrupt downstream river morphology, and fragment aquatic ecosystems.',
                'understand',
                [
                    'Fundamentally altering the hydrological cycle and sediment flow',
                    'Eliminating all water resource management challenges',
                    'Preserving a river\'s natural ecosystem unchanged',
                    'Naturally increasing fish populations upstream',
                ]
            ),
            $make(
                'One of the following is NOT the Sources of water pollutants.',
                'A',
                'Proper sanitary disposal safely manages and treats pathogens and nutrients, preventing them from contaminating ground and surface water.',
                'understand',
                [
                    'Proper disposal of human and animal wastes',
                    'Emissions from the burning of fossil fuels',
                    'Effluent from factories, refineries, and sewage treatment plants',
                    'Underground storage tank leakage, leading to soil contamination',
                ]
            ),
            $make(
                'What does the sociological subsystem of culture focus on?',
                'D',
                'According to cultural subsystem frameworks (Leslie White / Julian Huxley), the sociological subsystem encompasses interpersonal patterns, sociofacts, family units, and social institutions.',
                'remember',
                [
                    'The relationship between beliefs and values',
                    'The environmental impacts of culture',
                    'The technological advancements of a society',
                    'The interaction of individuals within social institution',
                ]
            ),
            $make(
                'If you are hiking linear elevated feature with the surface sloping downward in both sides, what is the terrain feature?',
                'A',
                'A ridge is an elevated linear landform along a crest where terrain slopes downward in opposite lateral directions away from the line.',
                'apply',
                ['Ridge', 'Spur', 'Saddle', 'Draw']
            ),
            $make(
                'Which of the following country follows anti-natalist population policy?',
                'B',
                'Ethiopia\'s National Population Policy includes anti-natalist measures designed to lower total fertility rates, increase contraceptive prevalence, and match population growth with economic development.',
                'remember',
                ['Netherland', 'Ethiopia', 'Israel', 'Kuwait']
            ),
            $make(
                'Which one of the following is NOT the cause for the air movements?',
                'A',
                'The slight elliptical orbit variation (aphelion and perihelion) does not directly cause atmospheric circulation. Wind circulation is driven by horizontal pressure gradients produced by differential thermal heating, topography, and air mass convergence.',
                'understand',
                [
                    'Variation of the distance between the sun and the Earth',
                    'Heating and cooling of air masses',
                    'Convergence of contrasting and similar air masses',
                    'Topographic variation',
                ]
            ),
            $make(
                'To determine the straight-line distance between two points on a topographic map, you would use:',
                'D',
                'The graphical scale bar converts measured paper distances directly into real-world linear horizontal ground distances.',
                'apply',
                ['The contour lines', 'The map\'s legend', 'The map\'s title', 'The map\'s scale bar']
            ),
            $make(
                'Which of the following statement describes the global distribution of primary and tertiary economic activities?',
                'd',
                'In the global economic system, high-order tertiary and quaternary activities (finance, specialized services, and R&D) are concentrated in core post-industrial regions, while developing peripheral economies rely more heavily on primary resource extraction.',
                'understand',
                [
                    'Agriculture and mining are concentrated most developed regions',
                    'Primary economic activities are nonexistent in the modern global economy',
                    'The distribution is largely uniform globally',
                    'Tertiary and quaternary services are concentrated in core economic regions of Europe and North America',
                ]
            ),
            $make(
                'The quantitative analysis of topographic surfaces is:',
                'a',
                'Terrain analysis involves the quantitative measurement and digital morphometric modeling of topographic relief, elevation gradients, and surface characteristics.',
                'remember',
                ['Terrain Analysis', 'Land use planning', 'Landscape Analysis', 'Landform Analysis']
            ),
            $make(
                'Which of the following statements in NOT the concern of development geography?',
                'd',
                'Development geography investigates spatial economic and social inequalities; it rejects the claim that global wealth is distributed equally.',
                'understand',
                [
                    'People\'s standard of living and its quality of life',
                    'The social, economic, historical, political and environmental factors causing inequality among people',
                    'The potential development options at local, regional and global levels',
                    'An argument that wealth is equally distributed on this planet among people',
                ]
            ),
            $make(
                'Which one of the following regional temperature contrasts leads to difference in air pressure?',
                'a',
                'The contrast in incoming solar insolation between low latitudes (equatorial surplus) and high latitudes (polar deficit) drives global latitudinal pressure belts and planetary circulation cells.',
                'understand',
                [
                    'Difference in heating and cooling between high and low latitude',
                    'Difference in heating between vegetation and lakes',
                    'Difference in heating between land and water bodies',
                    'Difference in heating between snow-cover and bare land surface',
                ]
            ),
            $make(
                'The techniques which measures the level of food insecurity during the past 30 days as self-reported by the household is:',
                'b',
                'The Household Food Insecurity Access Scale (HFIAS) is a standardized survey module based on a 30-day recall period covering household food access behaviors and anxiety.',
                'remember',
                ['Household Food Balance Model', 'Household Food Insecurity Access Scale', 'GDP per capital', 'Household Food Consumption Score']
            ),
            $make(
                'The average number of children that would be born to a woman by the time she ended childbearing is:',
                'd',
                'Total Fertility Rate (TFR) measures the average number of children a woman would bear if she survived through her reproductive years while experiencing current age-specific fertility rates.',
                'remember',
                ['General Fertility Rate', 'The Crude Birth Rate', 'Age Specific Birth Rate', 'Total Fertility Rate']
            ),
            $make(
                'Which component of GIS includes the servers, computers, GPS units, and drones used to run the system and collect data?',
                'b',
                'The hardware component of a GIS consists of the physical machines, processing units, data collection tools, mobile terminals, and spatial sensing equipment.',
                'remember',
                ['Data', 'Hardware', 'Software', 'Procedures']
            ),
            $make(
                'Identify the exogenic process which is responsible for changing the surface of the earth?',
                'a',
                'Exogenic processes operate on the surface powered by solar energy, weathering, water, and gravity (such as mass wasting, erosion, and deposition). Earthquakes, folding, and faulting are endogenic tectonic processes.',
                'remember',
                ['Mass wasting', 'Earth quake', 'Faulting', 'Folding']
            ),
            $make(
                'In which component of hydrologic cycle creates a greenhouse effect by observing heat loss from the surface?',
                'b',
                'Water vapor in the atmosphere absorbs outgoing longwave terrestrial infrared radiation, producing natural greenhouse warming.',
                'remember',
                ['Lithosphere', 'Atmosphere', 'Biospheres', 'Hydrosphere']
            ),
            $make(
                'A model which describes how data is represented graphically in an information system or in a database management system is:',
                'c',
                'A spatial data model (such as vector or raster) defines the conceptual and graphical structures used to store geographic entities, geometries, and topological coordinates in a database.',
                'remember',
                ['Temporal Data model', 'Thematic data model', 'Spatial data Model', 'Attribute data model']
            ),
            $make(
                'Which of the following is NOT a mechanism for reducing vulnerability?',
                'c',
                'Discouraging or intimidating marginalized groups increases their socioeconomic vulnerability, whereas livelihood diversification, social protection, and resource access build resilience.',
                'understand',
                ['Diversifying livelihoods', 'Strengthening social safety nets', 'Daunting vulnerable populations', 'Improving access to resources']
            ),
            $make(
                'One of the following is not key features of natural resources?',
                'd',
                'Natural resources are unevenly distributed across the globe as a result of varying geological formations, climatic conditions, and physical settings.',
                'understand',
                ['Vulnerability to degradation', 'Variability in distribution', 'Ecological significance', 'Even distribution']
            ),
            $make(
                'Which of the following is the physical water pollutant?',
                'd',
                'Suspended sediment is a physical pollutant that clouds water and alters turbidity. Bacteria are biological pathogens, while pesticides and fertilizers are chemical pollutants.',
                'remember',
                ['Bacteria', 'Pesticides', 'Fertilizers', 'Sediment']
            ),
            $make(
                'The concept of agglomeration economies is fundamental to spatial theories of regional growth because it explains why:',
                'd',
                'Agglomeration economies describe cost advantages and productivity gains firms obtain by locating near related businesses in urban and industrial clusters.',
                'understand',
                [
                    'rural areas always have a comparative advantage in service-sector innovation due to lower costs and less regulation.',
                    'industries and firms are geographically dispersed to minimize competition for resources and avoid congestion.',
                    'planned economies are more efficient than market economies at distributing productive forces evenly across a national territory.',
                    'economic activities tend to cluster spatially in cities and industrial districts to benefit from shared labor pools, suppliers, knowledge spillovers, and infrastructure.',
                ]
            ),
            $make(
                'If Country X has a GDP growth rate of 5% and a population growth rate of 2%, its approximate GDP per capita growth rate is:',
                'b',
                'Real per capita growth is calculated by subtracting population growth from total economic growth: GDP per Capita Growth Rate ≈ 5% - 2% = 3%',
                'apply',
                ['7%', '3%', '2.9%', '10%']
            ),
            $make(
                'One of the following is not environmental causes of livelihoods and food insecurity?',
                'b',
                'Military conflict is a political and anthropogenic driver of food insecurity, whereas water depletion, soil exhaustion, and land degradation are biophysical and environmental causes.',
                'understand',
                ['Depletion of water tables', 'Military conflicts', 'Decline in soil fertility', 'Deforestation, over-cultivation']
            ),
            $make(
                'Coriolis force is created mainly due to?',
                'd',
                'The Coriolis force arises from the Earth rotating on its axis, deflecting moving air and water currents to the right in the Northern Hemisphere and to the left in the Southern Hemisphere.',
                'remember',
                ['Revolution of the earth\'s surface', 'Gravitation of the Earth', 'Heating and cooling of the earth\'s surface', 'The rotation of the earth\'s surface']
            ),
            $make(
                'Watershed Management practices have the following impacts, EXCEPT',
                'b',
                'Effective watershed conservation works to increase soil water infiltration, which replenishes groundwater aquifers, reduces overland runoff velocity, and controls erosion.',
                'understand',
                [
                    'Reducing runoff and potential flood damage',
                    'Reducing infiltration of water into soils',
                    'Limiting the damage of drought and flood',
                    'Slowdown soil erosion in the watersheds',
                ]
            ),
            $make(
                'One of the following is an example of material culture?',
                'a',
                'Material culture comprises physical artifacts that societies manufacture and use (such as attire, tools, and dwellings). Beliefs, languages, and norms are non-material (ideological and sociological) culture.',
                'understand',
                ['Traditional clothing', 'Religious beliefs', 'Spoken language', 'Social norms']
            ),
            $make(
                'Which of the following is NOT TRUE about hachure?',
                'c',
                'On steep slopes, hachure lines are drawn short, thick, and closely spaced. On gentle slopes, they are drawn thin, long, and spaced farther apart.',
                'understand',
                [
                    'The shorter and the thicker the lines of Hachure indicates the steeper slope',
                    'Hachures are short disconnected and parallel lines, which represent slopes.',
                    'When slops are gentler, hachure put close together and vice versa',
                    'The longer and thinner hachure line represent gentle surface.',
                ]
            ),
            $make(
                'Which of the following is NOT TRUE about globalization and the third world economy?',
                'd',
                'Developing economies primarily export primary commodities, raw minerals, and low-value-added agricultural goods, while importing advanced technology and manufactured products from industrialized nations.',
                'understand',
                [
                    'The economy of developing countries is relatively weak and less competitive.',
                    'As the developing of global economy, trade globalization is inevitable',
                    'The industries in developing countries are influenced by multi-national enterprises',
                    'Developing countries export more high-tech products.',
                ]
            ),
            $make(
                'Using a Neoclassical Theory approach to solve urban unemployment, a government would prioritize:',
                'b',
                'Neoclassical economics emphasizes free markets, deregulation, and flexible labor markets, prioritizing the removal of regulatory barriers to encourage business growth and private hiring.',
                'apply',
                ['Nationalizing major industries', 'Removing excessive regulations on small business startups', 'Providing universal guaranteed income', 'Implementing strict import quotas']
            ),
            $make(
                'The science and art of making maps is called:',
                'a',
                'Cartography is the discipline dealing with the conception, production, dissemination, and design of maps.',
                'remember',
                ['Cartography', 'Topography', 'Geodesy', 'Geography']
            ),
            $make(
                'All are the assumptions of Von Thunen locational theory, EXCEPT:',
                'd',
                'Von Thünen assumed an "Isolated State" featuring an isotropic plain: completely uniform physical geography with flat terrain, identical soil fertility, and a uniform climate across the entire area.',
                'understand',
                [
                    'There was one urban center in which all agricultural products were purchased',
                    'The area being investigated was an isolated state with the outside world.',
                    'There was only one form of transport, horse drawn vehicles.',
                    'The area occupied by an isolated state had diverse physical conditions',
                ]
            ),
            $make(
                'How the latitudinal locations of certain places determine the amount of solar energy received?',
                'b',
                'Latitude dictates the angle of incidence of incoming solar rays. Vertical rays at low latitudes concentrate insolation across smaller surface areas, while oblique rays at high latitudes spread solar energy over larger areas and traverse thicker atmospheric paths.',
                'understand',
                [
                    'When the sun strikes the earth vertically, moderate amount of solar energy is received.',
                    'Latitudinal location determines the angle at which the sun\'s rays strike the earth\'s surface.',
                    'Slanting (oblique) rays result in large amount of solar radiation per unit area.',
                    'When the sun strikes the earth\'s surface vertically; small amount of solar energy is received.',
                ]
            ),
            $make(
                'Studying and listening to hip-hop music from New York City is a primary example of:',
                'c',
                'Cultural diffusion is the geographic dispersal and adoption of cultural practices, traits, or musical genres from their hearth of origin to other populations.',
                'understand',
                ['Cultural Landscape', 'Cultural Region', 'Cultural Diffusion', 'Cultural Ecology']
            ),
            $make(
                'Demand-driven growth models focus on:',
                'd',
                'Demand-driven models (such as export-base theories) argue that economic expansion is propelled by external demand for regional exports, which attracts investment, fosters innovation, and scales local production.',
                'understand',
                ['Limiting external investments', 'Increasing urban sprawl', 'Reducing regional competitiveness', 'Attracting trade and innovation']
            ),
            $make(
                'One of the following is true about scientific research?',
                'c',
                'A valid scientific study accurately tests its stated hypotheses using valid methodologies to measure what it claims to measure.',
                'understand',
                [
                    'Doesn\'t allow results to be verified by replicating the study',
                    'Doesn\'t concerned with rules of logical reasoning and the logical process',
                    'A research which measures results what it claims to measure.',
                    'Discourages complete frankness, flaws in procedural design',
                ]
            ),
            $make(
                'Which type of remote sensing image is specifically used for creating digital elevation models and topographic maps?',
                'b',
                'Synthetic Aperture Radar (SAR) interferometry uses phase differences between coherent microwave radar pulses to calculate terrain height and generate DEMs regardless of cloud cover.',
                'remember',
                ['Multispectral image with 4 bands', 'Radar (SAR) image', 'Optical RGB image', 'Thermal infrared image']
            ),
            $make(
                'Which one of the following are renewable natural resources?',
                'c',
                'Forests are living, biological systems that regenerate naturally over time when managed sustainably. Coal, oil, and petroleum are finite fossil fuels.',
                'remember',
                ['Oil', 'Coal', 'Forest', 'Petroleum']
            ),
            $make(
                'One of the following is primary train attributes is concerned with maximum rate of change of elevation from each DEM cell:',
                'a',
                'Slope represents the first derivative of an elevation surface, defining the maximum rate of change in altitude across adjacent grid cells.',
                'remember',
                ['Slope', 'Aspect', 'Curvature', 'Elevation']
            ),
            $make(
                'Which of statements below best describes geological process?',
                'd',
                'Surface terrain reflects the interaction of continuous endogenic tectonic forces (such as uplift and volcanism) alongside exogenic forces (like weathering and erosion) acting upon geological formations.',
                'understand',
                [
                    'Earth\'s crust is a dynamic entity, hence, it moves vertically and horizontally.',
                    'Due to external force overtime, large mountains turn into small hills & finally turn into the plain',
                    'Erosional process includes migration of tectonic plates, faulting, folding & volcanic eruptions',
                    'Terrain is formed by concurrent processes operating on the underlying geological structures.',
                ]
            ),
            $make(
                'A country with high fertility and rapidly declining mortality will most likely experience:',
                'c',
                'A demographic profile featuring sustained high birth rates and falling death rates creates a wide natural increase gap, typical of Stage 2 of the Demographic Transition Model.',
                'apply',
                ['An aging population', 'Immediate population decline', 'Rapid population growth', 'Stable population size']
            ),
            $make(
                'The study of earth\'s physical land-surface feature is',
                'd',
                'Geomorphology focuses specifically on the origins, spatial development, and physical forms of subaerial and subaqueous landforms shaping the Earth\'s surface.',
                'remember',
                ['Geography', 'Geophysics', 'Geology', 'Geomorphology']
            ),
            $make(
                'Which of the following is an example of cultural development in early human history?',
                'c',
                'The Neolithic Revolution marked the transition from hunting and foraging to sedentary agricultural societies through the domestication of crops and animals.',
                'remember',
                ['Discovery of fossil fuels', 'Construction of highways and railways', 'Domestication of plants and animals', 'Extinction of large mammals']
            ),
            $make(
                'A type of economic actives in which people working are considered as "Red Collars"?',
                'd',
                'In economic geography labor classifications, primary workers involved in outdoor natural resource extraction (farming, forestry, fishing, mining) are termed red-collar workers, whereas secondary manufacturing workers are termed blue-collar workers.',
                'remember',
                ['Tertiary economic activities', 'Secondary economic activities', 'Quaternary economic activities', 'Primary economic activities']
            ),
            $make(
                'Remote sensing image acquisition is based on detecting and recording of:',
                'c',
                'Remote sensors capture emitted or solar-reflected electromagnetic energy across various spectral bands (visible, infrared, microwave) without direct physical contact with targets.',
                'remember',
                ['sounds from the Earth\'s surface', 'gravitational forces', 'electromagnetic radiation reflected or emitted from objects', 'direct chemical samples']
            ),
            $make(
                'Which one of the following is NOT TRUE about Geomorphology?',
                'd',
                'Geomorphology includes submarine and coastal geomorphology (ocean floor topography, trenches, continental shelves), as well as planetary geomorphology studying features on other planets.',
                'understand',
                [
                    'It is the scientific study of landforms, landscapes and the process that shape them.',
                    'It is the scientific study of the origin and evolution of features of the Earth',
                    'It is the study of topographic and bathymetric features of the Earth',
                    'It\'s scope is exclusively limited to terrestrial environment',
                ]
            ),
            $make(
                'Which of the following is correct about Human Development Index (HDI)?',
                'a',
                'The United Nations Development Programme (UNDP) calculates the HDI across three basic dimensions of human development: life expectancy (health), educational attainment (mean/expected schooling), and GNI per capita (standard of living), scaled between 0 and 1.',
                'remember',
                [
                    'It measures the education, income and health status of a country',
                    'There is high HDI values for developing countries',
                    'It always falls between 1 and 2 values',
                    'It exclusively measures the economic growth of a country',
                ]
            ),
            $make(
                'One of the following is TRUE about longitudinal research design?',
                'd',
                'A longitudinal study collects observations from the same subjects repeatedly over extended time intervals to analyze changes, trajectories, and temporal relationships.',
                'remember',
                [
                    'It provides a snapshot of the variables you are studying',
                    'It is used to analyze relationships between variables at a specific moment',
                    'Data collected at one point in time',
                    'Data collected repeatedly over time',
                ]
            ),
            $make(
                'Which one of the following is TRUE about the drainage pattern?',
                'a',
                'Centripetal drainage occurs when surface streams flow inward and converge into a central basin, sink, or depression (e.g., Lake Victoria or the Afar Depression). Option d also provides the general definition of a drainage pattern.',
                'understand',
                [
                    'Centripetal drainage pattern is the converging of streams into a central depression.',
                    'Trellis drainage pattern is similar to vein patterns in the leaves of trees.',
                    'It is less likely to be influenced by rock structure resistance and folded strata.',
                    'It is the arrangement of channels in the certain area.',
                ]
            ),
            $make(
                'A major cause of chronic food insecurity in Ethiopia is:',
                'c',
                'The overwhelming majority of rural smallholders in Ethiopia depend on rainfed farming, leaving food availability and crop yields vulnerable to periodic droughts and changing rainfall patterns.',
                'understand',
                ['Lack of arable land nationwide', 'Over production of staple crops', 'High reliance on rain fed agriculture vulnerable to drought', 'Complete absence of international aid']
            ),
            $make(
                'Which source provides continuous, high-frequency data on population events like births and deaths?',
                'd',
                'Civil registration systems maintain a continuous legal registry that records demographic events (births, deaths, marriages, and divorces) as they occur. Censuses take place at decennial intervals.',
                'remember',
                ['Social media feeds', 'A single national census', 'Satellite imagery', 'Vital registration']
            ),
            $make(
                'Which of the following theory of landform development implies the current landforms are the same processes occurred in the past?',
                'b',
                'Formulated by James Hutton, the principle of uniformitarianism summarizes that "the present is the key to the past," positing that the geological processes shaping landscapes today operated with similar mechanics over geological time.',
                'remember',
                ['Catastrophism', 'Uniformitarianism', 'Destructives', 'Constructivism']
            ),
            $make(
                'The closed end of the contour line points away from high ground represents?',
                'a',
                'When contour "V" or "U" lines point downhill away from higher elevations, they represent a ridge or spur. When pointing uphill toward higher ground, they represent a valley, stream, or draw.',
                'apply',
                ['Ridge', 'Draw', 'Cliff', 'Depression']
            ),
            $make(
                'Which system is specifically designed for precise, local measurements on a flat surface, like a construction site plan?',
                'd',
                'A local planar Cartesian system (X, Y coordinates on a flat plane) allows linear metric measurements to be taken directly without accounting for Earth\'s curvature over small engineering sites.',
                'remember',
                ['Global navigation system', 'Celestial coordinate system', 'Geographic coordinate system', 'Cartesian coordinate system']
            ),
            $make(
                'From the following sampling types, one pertain every Kth person in the production line?',
                'b',
                'Systematic random sampling selects items or participants at regular intervals through a population list using a fixed sampling interval (k = N/n) following a random starting point.',
                'remember',
                ['Simple Random Sampling', 'Systematic Random Sampling', 'Cluster sampling', 'Snow ball sampling']
            ),
            $make(
                'One of the following is TRUE about shape of remotely sense image?',
                'c',
                'In visual image interpretation, clean geometric outlines and straight boundaries (rectangles, sharp angles) indicate anthropogenic features (e.g., buildings, parcels, airfields), whereas irregular boundaries indicate natural landforms.',
                'understand',
                [
                    'Regular shapes objects are signs of natural features',
                    'Irregular shapes with no distinct pattern are signs of man-made objects',
                    'Regular shapes objects are signs of man-made objects',
                    'Squares, rectangles and circles are signs of natural features',
                ]
            ),
            $make(
                'One is NOT a reason for cartographers to develop map projection?',
                'a',
                'Map projections are specifically developed to represent the three-dimensional ellipsoidal Earth onto flat, two-dimensional surfaces, not to create 3D globes.',
                'understand',
                [
                    'Basically needed to produce three dimensional map',
                    'The Earth has to be projected to see all of it at once',
                    'It\'s much easier to measure distance on a plane',
                    'It is impossible to create a raster on a curved surface',
                ]
            ),
            $make(
                'The present landform of Ethiopia is formed dominantly in which geomorphic processes?',
                'd',
                'Ethiopia\'s macro-geomorphology (the Rift Valley, plateau uplifts, volcanic trap series, and fault scarps) formed primarily through Cenozoic epirogenic epeirogeny, rifting, faulting, and volcanism.',
                'remember',
                ['Orogeny', 'Folding and faulting alone', 'Denudation', 'All tectonic activities']
            ),
            $make(
                'The coordinates 8.9° N, 38.9° E is an example of a location given in:',
                'd',
                'Latitudinal and longitudinal values measured in degrees, minutes, and seconds identify angular positions on the spherical datum, defining a Geographic Coordinate System (GCS).',
                'remember',
                ['Projected coordinates', 'UTM coordinates', 'Cartesian coordinates', 'Geographic coordinates']
            ),
            $make(
                'One of the following is TRUE about Inter-regional planning?',
                'b',
                'Inter-regional planning addresses spatial resource balance, inter-state corridors, economic complementarities, and multi-regional policy coordination. Planning inside a single territory is intra-regional planning.',
                'understand',
                [
                    'It focuses on planning with in a specific region or area or a smaller geographic unit.',
                    'It focuses on strategic planning, coordination, and cooperation between multiple regions.',
                    'It aims to improve the quality of life and promote sustainable development with in that region.',
                    'It involves addressing local issues, challenges, and opportunities with in that particular region.',
                ]
            ),
            $make(
                'A household is considered to have food security when:',
                'a',
                'The standard FAO definition states that food security exists when all people at all times have physical, social, and economic access to sufficient, safe, and nutritious food to maintain a healthy life.',
                'remember',
                [
                    'All members have reliable access to sufficient, safe, & nutritious food',
                    'It consumes imported food',
                    'It spends over 50% of its income on food',
                    'It produces all its own food',
                ]
            ),
            $make(
                'One of the following predicts a relationship between two or more variables?',
                'a',
                'A hypothesis is a testable proposition or empirical prediction specifying the expected relationship between independent and dependent variables.',
                'remember',
                ['Hypothesis', 'Conclusion', 'Background', 'Statement of problem']
            ),
            $make(
                'A key part of a critical literature review is identifying:',
                'c',
                'Literature reviews assess the existing body of scholarly literature to highlight research gaps, methodological limitations, and inconsistencies that justify new research.',
                'understand',
                [
                    'The journals impact factor',
                    'The author personal biography',
                    'Gaps, weakness & contradictions in previous studies',
                    'The most extensive research equipment used',
                ]
            ),
            $make(
                'The hydrologic balance of a watershed quantifies:',
                'd',
                'The water balance continuity equation balances moisture flux across a basin: Inflow - Outflow = ΔStorage (P - (Q + ET) = ΔS)',
                'remember',
                ['the ground water alone', 'the surface flow alone', 'the loss of water in stream bed', 'the inflow, outflow and change in storage of water']
            ),
            $make(
                'What do you feel about our atmospheric function to Earth?',
                'a',
                'The atmosphere acts as a vital fluid interface exchanging gases, moisture, and latent heat between the ocean/hydrosphere, crust/lithosphere, and biosphere.',
                'understand',
                [
                    'Act as medium for hydrosphere and lithospheres',
                    'It provides suspended particles',
                    'It provides water to surface of the earth',
                    'It creates global temperature imbalance',
                ]
            ),
            $make(
                'A key explanation for persistent income disparity between two regions within the same country is:',
                'c',
                'Cumulative causation and core-periphery dynamics pull skilled human capital, technology, and public infrastructure investments toward industrial centers, leaving peripheral regions reliant on low-value primary goods.',
                'analyze',
                [
                    'Random climatic variations that have no long-term economic impact in the modern service-based economy.',
                    'Identical levels of investment in human capital, physical infrastructure, and access to technology.',
                    'The phenomenon of a core-periphery structure, where one region accumulates capital, skilled labor, and innovation sectors, while another provides raw materials and less specialized labor.',
                    'A perfectly equitable distribution of government subsidies and progressive taxation that negates any historical advantages.',
                ]
            ),
            $make(
                'The first crucial step of land use planning involves?',
                'a',
                'According to FAO land-use planning guidelines, step one is defining goals, identifying stakeholders, setting priorities, and drafting terms of reference before organizing field tasks or analyses.',
                'remember',
                ['Establishing goals and Terms of Reference', 'Organizing the Works', 'Analyzing the Problem', 'Evaluating Land Suitability']
            ),
            $make(
                'The type of landform which can be formed from curving, buckling and bending original rock layer is:',
                'b',
                'Under compressional stress within ductile crustal conditions, horizontal planar strata buckle and bend into geological folds (anticlines and synclines). Fractures, joints, and faults involve structural breaking and displacement.',
                'remember',
                ['Joint', 'Fold', 'Fracture', 'Fault']
            ),
            $make(
                'Raster datasets are NOT suitable to apply for:',
                'b',
                'Raster grid structures represent linear vectors (roads, utility cables, streams) with jagged "stair-stepped" pixels, losing coordinate precision and topological connectivity compared to vector line data.',
                'understand',
                [
                    'advanced spatial and statistical analysis',
                    'representing linear features',
                    'image classification of varied land use',
                    'representing continuously changing values such as elevation',
                ]
            ),
            $make(
                'The main aspects of application of remote sensing in hydrology is:',
                'b',
                'Directly mapping inundated surface waters and using microwave radiometry to estimate surface soil moisture are direct hydrological applications of remote sensing.',
                'remember',
                [
                    'Land use Land cover monitoring and detection',
                    'Flood delineation and Soil moisture content analysis',
                    'Agricultural drought assessment and monitoring',
                    'Mapping and monitoring crop condition',
                ]
            ),
            $make(
                'Which of the following is classified as a non-renewable natural resource?',
                'a',
                'Coal is a finite fossil fuel formed over millions of years; once extracted and combusted, it cannot regenerate on a human timescale.',
                'remember',
                ['Coal deposits', 'Wind energy', 'Timber from a managed forest', 'Fresh water in a lake']
            ),
            $make(
                'If the study on deforestation uses satellite images from only one dry season, a valid critique would be:',
                'a',
                'Using a single dry-season image captures seasonal leaf loss or dry conditions rather than actual land clearing, compromising the study\'s temporal validity. Accurate change detection requires multi-temporal and multi-season imagery.',
                'analyze',
                ['Temporal validity', 'An abstract', 'Colorful graphs', 'A good hypothesis']
            ),
            $make(
                'One of the following is true about the type of maps?',
                'd',
                'Small-scale maps (e.g., 1:1,000,000) cover large geographic areas, requiring significant cartographic generalization and showing less local detail than large-scale maps (e.g., 1:10,000).',
                'understand',
                [
                    'Smaller scale maps show detail information',
                    'Thematic maps show general information about an area',
                    'Topographic maps show specific information about an area',
                    'Smaller scale maps show less & generalized information',
                ]
            ),
            $make(
                'The world\'s oldest major religions, such as Hinduism and Judaism, are primarily characterized by their:',
                'b',
                'Hinduism and Judaism are classic ethnic religions tied closely to distinct cultural identities and geographic origins, unlike universalizing religions (such as Christianity and Islam) that seek worldwide conversion.',
                'understand',
                [
                    'Global evenly distributed population of adherents',
                    'Strong association with a specific ethnic group and place of origin',
                    'Recent emergency in the last 500 years',
                    'Reliance on a single centralized global religious authority',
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

        $this->command->info('Geography & Environmental Exit Exam 2018 seeded successfully with ' . count($questions) . ' questions.');
    }
}
