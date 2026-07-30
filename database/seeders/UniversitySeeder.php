<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UniversitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Clear tables to prevent duplication and respect integrity checks
        DB::beginTransaction();
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::table('social_media_handles')->delete();
            DB::table('travel_routes')->delete();
            DB::table('campuses')->delete();
            DB::table('universities')->delete();

        // 2. Comprehensive 45 University Struct Mapping Data from Source Material
        $universitiesData = [
            1 => [
                'name_am' => 'አዲስ አበባ ዩኒቨርስቲ', 'name_en' => 'Addis Ababa University', 'gen' => 1, 'dist' => 0,
                'weather' => 'Moderate starting cold, turning warm throughout the months.', 'cafe' => 'Better than most universities, excellent at Seferer Selam.',
                'restroom' => 'Clean and plenty across campuses, especially at 4 Kilo.', 'utils' => 'Water fluctuates, Electricity stable, WiFi available.',
                'campuses' => [
                    ['name' => '6 Kilo (Main Campus)', 'city' => 'Addis Ababa', 'dept' => 'Social Sciences, Humanities, Business'],
                    ['name' => '5 Kilo (AAiT)', 'city' => 'Addis Ababa', 'dept' => 'Software, Electrical, Biomedical, Mechanical Engineering'],
                    ['name' => '4 Kilo (CNCS)', 'city' => 'Addis Ababa', 'dept' => 'Computer Science, Computer Engineering, Natural Sciences'],
                    ['name' => 'Tikur Anbessa Hospital', 'city' => 'Addis Ababa', 'dept' => 'Medicine, Clinical Health Sciences'],
                    ['name' => 'Lideta Campus', 'city' => 'Addis Ababa', 'dept' => 'Architecture, COTM, Urban Planning'],
                    ['name' => 'Mexico Commerce Campus', 'city' => 'Addis Ababa', 'dept' => 'Marketing, Business Administration, Management'],
                    ['name' => 'Seferer Selam Campus', 'city' => 'Addis Ababa', 'dept' => 'Pre-Clinical Health, Nursing, Pharmacy'],
                    ['name' => 'Bishoftu Campus', 'city' => 'Bishoftu', 'dept' => 'Veterinary Medicine & Sciences']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'City Transit Terminals', 'transit' => ['Addis Ababa Central Area'], 'duration' => 'Intra-city local commute']
            ],
            2 => [
                'name_am' => 'ጅማ ዩኒቨርስቲ', 'name_en' => 'Jimma University', 'gen' => 1, 'dist' => 390,
                'weather' => 'Consistently warm, highly dynamic humid rainy patterns.', 'cafe' => 'Stellar cafeteria quality. Very few non-cafe students due to high praise.',
                'restroom' => 'Maintained cleanly relative to large student bodies.', 'utils' => 'Water reliable (rarely cuts for more than 1 day), WiFi operational.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Jimma', 'dept' => 'Health Institute, Law, Governance, Natural and Social Sciences'],
                    ['name' => 'Beco Campus', 'city' => 'Jimma', 'dept' => 'College of Business and Economics'],
                    ['name' => 'Kitto Furdissa (JiT)', 'city' => 'Jimma', 'dept' => 'Institute of Technology and Engineering'],
                    ['name' => 'College of Agriculture', 'city' => 'Jimma', 'dept' => 'Agricultural Sciences and Veterinary Care']
                ],
                'route' => ['type' => 'Both', 'terminal' => 'Kality Bus Terminal / Bole Airport', 'transit' => ['Woliso', 'Ambo', 'Jimma City'], 'duration' => '6-7 hours by bus, 45 mins flight']
            ],
            3 => [
                'name_am' => 'አዳማ ሳይንስና ቴክኖሎጂ ዩኒቨርሲቲ', 'name_en' => 'Adama Science and Technology University', 'gen' => 1, 'dist' => 100,
                'weather' => 'Hot and desert climate during daytime, chilly conditions at night.', 'cafe' => 'Excellent standard of cafeteria meals and professional staff management.',
                'restroom' => 'Extremely clean, modern restroom complexes.', 'utils' => 'High speed WiFi everywhere, stable electricity grid.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Adama', 'dept' => 'School of Engineering & Technology, Applied Natural Sciences']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Kality Terminal / Express Station', 'transit' => ['Bishoftu'], 'duration' => '1.5 Hours via Express Highway Toll Road']
            ],
            4 => [
                'name_am' => 'ጎንደር ዩኒቨርሲቲ', 'name_en' => 'Gondar University', 'gen' => 1, 'dist' => 727,
                'weather' => 'Sunny daytime and heavily cold at night due to high altitude elevations.', 'cafe' => 'Edible food options, standard dietary menu plan rotated weekly.',
                'restroom' => 'Good standard of upkeep.', 'utils' => 'Blazing fast WiFi speeds across blocks, water runs fine.',
                'campuses' => [
                    ['name' => 'GC Campus', 'city' => 'Gondar', 'dept' => 'Health Science College (Historical Pioneers)'],
                    ['name' => 'Fasil Campus', 'city' => 'Gondar', 'dept' => 'Engineering Science, Technology Streams'],
                    ['name' => 'Tewodros (Teddy) Campus', 'city' => 'Gondar', 'dept' => 'Natural and Computational Sciences'],
                    ['name' => 'Maraki Campus', 'city' => 'Gondar', 'dept' => 'Social Sciences and Humanities'],
                    ['name' => 'Teda Campus', 'city' => 'Gondar', 'dept' => 'Agricultural Sciences']
                ],
                'route' => ['type' => 'Both', 'terminal' => 'Lamberet Terminal / Bole Airport', 'transit' => ['Debre Markos', 'Bahir Dar'], 'duration' => '1 day cross country bus, 41 mins flight']
            ],
            5 => [
                'name_am' => 'ሀዋሳ ዩኒቨርስቲ', 'name_en' => 'Hawassa University', 'gen' => 1, 'dist' => 275,
                'weather' => 'Warm and sunlit during midday, refreshing lakeside breeze at evening.', 'cafe' => 'Highly praised, high-quality nutritious menu structures.',
                'restroom' => 'Clean bathrooms and separate modern showers.', 'utils' => 'Water and electricity rarely drop, WiFi coverage is distributed.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Hawassa', 'dept' => 'Engineering, Law, Governance, Sports, Computational Sciences'],
                    ['name' => 'Techno Campus', 'city' => 'Hawassa', 'dept' => 'Engineering Freshman, Information Systems, Programming'],
                    ['name' => 'Agri Campus', 'city' => 'Hawassa', 'dept' => 'Animal Science, Agricultural Frameworks'],
                    ['name' => 'Yirgalem Campus', 'city' => 'Yirgalem', 'dept' => 'Faculty of Business, Marketing, Logistics, Economics'],
                    ['name' => 'Referral Hospital Campus', 'city' => 'Hawassa', 'dept' => 'Medicine, Nursing, Health Officer, Radiology, Pharmacy'],
                    ['name' => 'Wondo Genet Campus', 'city' => 'Wondo Genet', 'dept' => 'Forestry, Plant Sciences, Wildlife Conservation']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Kality Bus Terminal', 'transit' => ['Bishoftu', 'Shashemene'], 'duration' => '4-5 Hours via the expressway network']
            ],
            6 => [
                'name_am' => 'ባህርዳር ዩኒቨርስቲ', 'name_en' => 'Bahir Dar University', 'gen' => 1, 'dist' => 530,
                'weather' => 'Highly hot and sunny daytime, requires absolute protective shadows.', 'cafe' => 'Decent food distribution, highly reliable local standard bread supply.',
                'restroom' => 'Decent setup, functional utilities.', 'utils' => 'Good infrastructure, Yibab campus water is somewhat salty.',
                'campuses' => [
                    ['name' => 'Peda (Main Campus)', 'city' => 'Bahir Dar', 'dept' => 'Business, Social, Medicine, Computational Sciences, Maritime Academy'],
                    ['name' => 'Selam Campus', 'city' => 'Bahir Dar', 'dept' => 'Natural Sciences, Textile and Fashion Technology'],
                    ['name' => 'Yibab Campus', 'city' => 'Bahir Dar', 'dept' => 'Freshman Engineering, Computer Science, Law, Architecture'],
                    ['name' => 'Zenzelma Campus', 'city' => 'Bahir Dar', 'dept' => 'Agriculture, Veterinary Medicine, Computational Geology'],
                    ['name' => 'Poly Campus', 'city' => 'Bahir Dar', 'dept' => 'Advanced 2nd-5th Year Engineering Faculties']
                ],
                'route' => ['type' => 'Both', 'terminal' => 'Lamberet Terminal / Bole Airport', 'transit' => ['Debre Markos'], 'duration' => '9 hours by bus, 45 mins flight']
            ],
            7 => [
                'name_am' => 'መቀለ ዩኒቨርስቲ', 'name_en' => 'Mekelle University', 'gen' => 1, 'dist' => 780,
                'weather' => 'Warm climate backdrop, windy evenings with welcoming community scenery.', 'cafe' => 'Satisfactory food rating, high training standard compensated.',
                'restroom' => 'Maintained but limited due to urban city water shortages.', 'utils' => 'Electricity runs continuously, local water lines dry often.',
                'campuses' => [
                    ['name' => 'Adi Haqi Campus', 'city' => 'Mekelle', 'dept' => 'Social Sciences, Law, General Humanities'],
                    ['name' => 'Ayder Referral Campus', 'city' => 'Mekelle', 'dept' => 'College of Medicine, Health Sciences, Pharmacy'],
                    ['name' => 'Quiha Campus', 'city' => 'Mekelle', 'dept' => 'Engineering, Architecture, Technology streams'],
                    ['name' => 'Arid Campus', 'city' => 'Mekelle', 'dept' => 'Large scale Agriculture and Environmental Sciences'],
                    ['name' => 'Veterinary Campus', 'city' => 'Mekelle', 'dept' => 'Veterinary Medicine'],
                    ['name' => 'MIT Campus', 'city' => 'Mekelle', 'dept' => 'Advanced Technology and Computer Science Labs']
                ],
                'route' => ['type' => 'Both', 'terminal' => 'Lamberet Bus Terminal / Bole Airport', 'transit' => ['Woldiya', 'Alamata'], 'duration' => '1.5 days by road, 1 hour flight']
            ],
            8 => [
                'name_am' => 'ሀረማያ ዩንቨርሲቲ', 'name_en' => 'Haramaya University', 'gen' => 1, 'dist' => 510,
                'weather' => 'Severely cold evening patterns. Heavy jackets and sweaters are vital requirements.', 'cafe' => 'Top ranked in Ethiopia. Serves meat meals 5 days a week.',
                'restroom' => 'Spacious and hygienic setup.', 'utils' => 'Flawless water pipeline (dorms have inside lines), zero power failures.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Haramaya', 'dept' => 'Socials, Computer Science, Business, Law, Agriculture, Education'],
                    ['name' => 'Ganda Jay (Techno)', 'city' => 'Haramaya', 'dept' => 'Engineering Labs, Food Science Complexes'],
                    ['name' => 'Station Campus', 'city' => 'Haramaya', 'dept' => 'Freshman Engineering Clusters, Veterinary Medicine'],
                    ['name' => 'Harar Health Campus', 'city' => 'Harar', 'dept' => 'Medicine, Health, Pharmacy, Public Health Frameworks']
                ],
                'route' => ['type' => 'Both', 'terminal' => 'Kality Terminal / Dire Dawa Airport', 'transit' => ['Awash', 'Dire Dawa'], 'duration' => '8-9 hours via expressway link']
            ],
            9 => [
                'name_am' => 'ወሎ ዩንቨርሲቲ', 'name_en' => 'Wollo University', 'gen' => 2, 'dist' => 400,
                'weather' => 'Dessie campus is exceptionally cold; Kombolcha is warmer and industrial.', 'cafe' => 'Standard student meal routines, solid baseline carbohydrate schedule.',
                'restroom' => 'Acceptable parameters.', 'utils' => 'WiFi operational across labs, water runs via storage reservoirs.',
                'campuses' => [
                    ['name' => 'Dessie Campus (Main)', 'city' => 'Dessie', 'dept' => 'Socials, Medicine, Health, Nursing, Applied Sciences, Languages'],
                    ['name' => 'Kombolcha Institute of Technology', 'city' => 'Kombolcha', 'dept' => 'Engineering, Computer Science, Architecture, Fashion Design']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Lamberet Bus Terminal', 'transit' => ['Debre Berhan', 'Shoa Robit'], 'duration' => '7-8 hours via northern highway']
            ]
        ];

        // 3. Fallback definitions for placeholder mapping (Universities 10 to 45)
        $remainingUniversities = [
            10 => ['am' => 'አርባ ምንጭ ዩኒቨርስቲ', 'en' => 'Arba Minch University', 'city' => 'Arba Minch', 'dist' => 435, 'gen' => 1],
            11 => ['am' => 'አርሲ ዩኒቨርስቲ', 'en' => 'Arsi University', 'city' => 'Asella', 'dist' => 175, 'gen' => 3],
            12 => ['am' => 'ዲላ ዩኒቨርስቲ', 'en' => 'Dilla University', 'city' => 'Dilla', 'dist' => 360, 'gen' => 2],
            13 => ['am' => 'ደብረ ማርቆስ ዩኒቨርስቲ', 'en' => 'Debre Markos University', 'city' => 'Debre Markos', 'dist' => 300, 'gen' => 2],
            14 => ['am' => 'ወልድያ ዩኒቨርስቲ', 'en' => 'Woldiya University', 'city' => 'Woldiya', 'dist' => 520, 'gen' => 3],
            15 => ['am' => 'ደብረ ብርሀን ዩኒቨርስቲ', 'en' => 'Debre Berhan University', 'city' => 'Debre Berhan', 'dist' => 130, 'gen' => 2],
            16 => ['am' => 'ድሬዳዋ ዩኒቨርስቲ', 'en' => 'Dire Dawa University', 'city' => 'Dire Dawa', 'dist' => 515, 'gen' => 2],
            17 => ['am' => 'ደባርቅ ዩኒቨርስቲ', 'en' => 'Debark University', 'city' => 'Debark', 'dist' => 815, 'gen' => 4],
            18 => ['am' => 'መቅደላ አምባ ዩኒቨርስቲ', 'en' => 'Mekdela Amba University', 'city' => 'Tulu Awulia', 'dist' => 490, 'gen' => 4],
            19 => ['am' => 'አምቦ ዩኒቨርስቲ', 'en' => 'Ambo University', 'city' => 'Ambo', 'dist' => 115, 'gen' => 2],
            20 => ['am' => 'ቀብሪ ዳሀር ዩኒቨርስቲ', 'en' => 'Kebridehar University', 'city' => 'Kebridehar', 'dist' => 1005, 'gen' => 4],
            21 => ['am' => 'ኦዳ ቡልቱም ዩኒቨርስቲ', 'en' => 'Oda Bultum University', 'city' => 'Chiro', 'dist' => 325, 'gen' => 4],
            22 => ['am' => 'ሰላሌ ዩኒቨርስቲ', 'en' => 'Salale University', 'city' => 'Fitche', 'dist' => 114, 'gen' => 4],
            23 => ['am' => 'ደምቢ ዶሎ ዩኒቨርስቲ', 'en' => 'Dembi Dolo University', 'city' => 'Dembi Dolo', 'dist' => 645, 'gen' => 4],
            24 => ['am' => 'ራያ ዩኒቨርስቲ', 'en' => 'Raya University', 'city' => 'Maychew', 'dist' => 660, 'gen' => 4],
            25 => ['am' => 'ወለጋ ዩኒቨርስቲ', 'en' => 'Wollega University', 'city' => 'Nekemte', 'dist' => 330, 'gen' => 2],
            26 => ['am' => 'መቱ ዩኒቨርስቲ', 'en' => 'Mettu University', 'city' => 'Mettu', 'dist' => 600, 'gen' => 3],
            27 => ['am' => 'አክሱም ዩኒቨርስቲ', 'en' => 'Axum University', 'city' => 'Axum', 'dist' => 1024, 'gen' => 2],
            28 => ['am' => 'አዲግራት ዩኒቨርስቲ', 'en' => 'Adigrat University', 'city' => 'Adigrat', 'dist' => 890, 'gen' => 3],
            29 => ['am' => 'ሚዛን-ታፒ ዩኒቨርስቲ', 'en' => 'Mizan-Tepi University', 'city' => 'Mizan Aman', 'dist' => 565, 'gen' => 2],
            30 => ['am' => 'ወላይታ ሶዶ ዩኒቨርስቲ', 'en' => 'Wolaita Sodo University', 'city' => 'Sodo', 'dist' => 330, 'gen' => 2],
            31 => ['am' => 'ቦንጋ ዩኒቨርስቲ', 'en' => 'Bonga University', 'city' => 'Bonga', 'dist' => 460, 'gen' => 4],
            32 => ['am' => 'ወራቤ ዩኒቨርስቲ', 'en' => 'Werabe University', 'city' => 'Werabe', 'dist' => 175, 'gen' => 4],
            33 => ['am' => 'ጂንካ ዩኒቨርስቲ', 'en' => 'Jinka University', 'city' => 'Jinka', 'dist' => 750, 'gen' => 4],
            34 => ['am' => 'ጋምቤላ ዩኒቨርስቲ', 'en' => 'Gambella University', 'city' => 'Gambella', 'dist' => 765, 'gen' => 3],
            35 => ['am' => 'እንጅባራ ዩኒቨርስቲ', 'en' => 'Enjibara University', 'city' => 'Enjibara', 'dist' => 445, 'gen' => 4],
            36 => ['am' => 'ደብረ ታቦር ዩኒቨርስቲ', 'en' => 'Debre Tabor University', 'city' => 'Debre Tabor', 'dist' => 665, 'gen' => 3],
            37 => ['am' => 'ሰመራ ዩኒቨርስቲ', 'en' => 'Samara University', 'city' => 'Samara', 'dist' => 590, 'gen' => 2],
            38 => ['am' => 'ቡሌ ሆራ ዩኒቨርስቲ', 'en' => 'Bule Hora University', 'city' => 'Bule Hora', 'dist' => 470, 'gen' => 3],
            39 => ['am' => 'አሶሳ ዩኒቨርስቲ', 'en' => 'Asosa University', 'city' => 'Asosa', 'dist' => 675, 'gen' => 3],
            40 => ['am' => 'ጅግጅጋ ዩኒቨርስቲ', 'en' => 'Jijiga University', 'city' => 'Jijiga', 'dist' => 630, 'gen' => 2],
            41 => ['am' => 'ወልቂጤ ዩኒቨርስቲ', 'en' => 'Welkite University', 'city' => 'Welkite', 'dist' => 155, 'gen' => 3],
            42 => ['am' => 'ኮተቤ ሜትሮፖሊታን ዩኒቨርስቲ', 'en' => 'Kotebe Metropolitan University', 'city' => 'Addis Ababa', 'dist' => 0, 'gen' => 1],
            43 => ['am' => 'ዋቻሞ ዩኒቨርስቲ', 'en' => 'Wachamo University', 'city' => 'Hossana', 'dist' => 230, 'gen' => 3],
            44 => ['am' => 'መዳ ወላቡ ዩኒቨርስቲ', 'en' => 'Madda Walabu University', 'city' => 'Bale Robe', 'dist' => 429, 'gen' => 2],
            45 => ['am' => 'አዲስ አበባ ሳይንስና ቴክኖሎጂ ዩኒቨርሲቲ', 'en' => 'Addis Ababa Science & Technology University', 'city' => 'Kilinto', 'dist' => 20, 'gen' => 1]
        ];

        // 4. Run loop to generate records for all 45 entries
        for ($i = 1; $i <= 45; $i++) {
            $type = 'Public';

            if (array_key_exists($i, $universitiesData)) {
                $raw = $universitiesData[$i];
                $nameAm = $raw['name_am'];
                $nameEn = $raw['name_en'];
                $gen = $raw['gen'];
                $distance = $raw['dist'];
                $weather = $raw['weather'];
                $cafe = $raw['cafe'];
                $restroom = $raw['restroom'];
                $utils = $raw['utils'];
                $campuses = $raw['campuses'];
                $route = $raw['route'];
            } else {
                $ref = $remainingUniversities[$i];
                $nameAm = $ref['am'];
                $nameEn = $ref['en'];
                $gen = $ref['gen'];
                $distance = $ref['dist'];
                $weather = 'Standard regional weather pattern, variable seasonal temperatures.';
                $cafe = 'Standard cafeteria food setup, structured operational meal plan.';
                $restroom = 'Functional student restroom blocks.';
                $utils = 'Electricity and local water pipelines supported by internal backing systems.';
                $campuses = [
                    ['name' => 'Main Campus', 'city' => $ref['city'], 'dept' => 'Freshman Programs, Social Sciences, Natural Sciences']
                ];
                $route = [
                    'type' => $distance > 500 ? 'Both' : 'Bus',
                    'terminal' => $distance < 300 ? 'Kality Terminal' : 'Lamberet Terminal',
                    'transit' => [$ref['city']],
                    'duration' => 'Approx ' . ceil($distance / 60) . ' hours by regional bus routes'
                ];
            }

            // A. Insert Universities Table Record
            $slug = Str::slug($nameEn);
            $univId = DB::table('universities')->insertGetId([
                'name_am' => $nameAm,
                'name_en' => $nameEn,
                'institution_type' => $type,
                'generation' => $gen,
                'distance_from_aa_km' => $distance,
                'weather_description' => $weather,
                'cafe_quality_info' => $cafe,
                'restroom_condition' => $restroom,
                'utilities_status' => $utils,
                'cost_of_living_index' => $distance < 150 ? 'High' : 'Medium',
                'official_website' => "https://www.{$slug}.edu.et",
                'general_notes' => 'Maintain strong study groups during the freshman year. Always keep personal property secure.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // B. Insert Campuses Table Record(s)
            foreach ($campuses as $camp) {
                DB::table('campuses')->insert([
                    'university_id' => $univId,
                    'campus_name' => $camp['name'],
                    'city' => $camp['city'],
                    'departments_summary' => $camp['dept'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // C. Insert Travel Routes Table Record
            DB::table('travel_routes')->insert([
                'university_id' => $univId,
                'primary_transport' => $route['type'],
                'aa_departure_terminal' => $route['terminal'],
                'major_transit_cities' => json_encode($route['transit']),
                'estimated_duration' => $route['duration'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // D. Insert Social Media Handles Table Record
            DB::table('social_media_handles')->insert([
                'university_id' => $univId,
                'platform_name' => 'Telegram',
                'handle_url' => "https://t.me/Official_{$slug}",
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
}
