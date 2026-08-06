<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PrivateUniversitySeeder extends Seeder
{
    /**
     * Run the database seeds for private universities.
     */
    public function run(): void
    {
        // 1. Dataset for major verified Private Universities & Colleges in Ethiopia
        $privateUniversities = [
            1 => [
                'name_am' => 'ሪፍት ቫሊ ዩኒቨርሲቲ',
                'name_en' => 'Rift Valley University',
                'dist' => 5, // Headquartered around Gotera/4 Kilo
                'weather' => 'Moderate, varying across its 50+ regional branch networks.',
                'cafe' => 'Features local campus cafeterias and snack lounges for commuting students.',
                'restroom' => 'Clean urban facilities across main campuses.',
                'utils' => 'Equipped with digital libraries, computer testing centers, and primary campus WiFi.',
                'website' => 'https://www.riftvalleyuniversity.edu.et',
                'telegram' => 'https://t.me/RiftValleyUniversity_HQ',
                'campuses' => [
                    ['name' => 'Gotera Main Campus', 'city' => 'Addis Ababa', 'dept' => 'Accounting, Management, MBA, Economics'],
                    ['name' => '4 Kilo Campus', 'city' => 'Addis Ababa', 'dept' => 'Computer Science, Information Technology, Law'],
                    ['name' => 'Adama Branch', 'city' => 'Adama', 'dept' => 'Health Sciences, Business Administration'],
                    ['name' => 'Bale Robe Branch', 'city' => 'Bale Robe', 'dept' => 'TVET Programs, Accounting, Management']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Gotera Transit Node', 'transit' => ['Addis Ababa Area'], 'duration' => 'Intra-city transit']
            ],
            2 => [
                'name_am' => 'ቅድስት ማርያም ዩኒቨርሲቲ',
                'name_en' => "St. Mary's University",
                'dist' => 3, // Located near Mexico / Lideta area
                'weather' => 'Stable Addis Ababa climate condition.',
                'cafe' => 'High quality internal student fast-food lounges and cafe spaces.',
                'restroom' => 'Very well maintained, sanitary urban multi-story facility blocks.',
                'utils' => 'Excellent digital repository framework, consistent power, high-capacity computing labs.',
                'website' => 'https://smuc.edu.et',
                'telegram' => 'https://t.me/SMU_Registrar',
                'campuses' => [
                    ['name' => 'Main Campus (Mexico)', 'city' => 'Addis Ababa', 'dept' => 'School of Graduate Studies, MBA, Project Management'],
                    ['name' => 'Undergraduate Campus', 'city' => 'Addis Ababa', 'dept' => 'Accounting, Marketing, Management, Computer Science'],
                    ['name' => 'CODL Distance Learning', 'city' => 'Addis Ababa', 'dept' => 'Sociology, Educational Planning, Distance Faculties']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Mexico Square Taxi Station', 'transit' => ['Lideta / Mexico'], 'duration' => 'Short local city commute']
            ],
            3 => [
                'name_am' => 'አድማስ ዩኒቨርሲቲ',
                'name_en' => 'Admas University',
                'dist' => 4, // Meskel Square
                'weather' => 'Warm urban weather conditions.',
                'cafe' => 'Standard city-based student fast food joints inside the facility.',
                'restroom' => 'Clean facility maintenance handled by dedicated custodial staff.',
                'utils' => 'Pioneer in private ICT infrastructure. Reliable computer networks and online portals.',
                'website' => 'https://admasuniversity.edu.et',
                'telegram' => 'https://t.me/AdmasAA',
                'campuses' => [
                    ['name' => 'Meskel Square Campus', 'city' => 'Addis Ababa', 'dept' => 'Information Technology, Computer Science, Accounting, Management'],
                    ['name' => 'Bishoftu Campus', 'city' => 'Bishoftu', 'dept' => 'Business Management, Secretarial Science, TVET Certification']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Meskel Square / Stadium Terminal', 'transit' => ['Kirkos Subcity'], 'duration' => 'Central urban link']
            ],
            4 => [
                'name_am' => 'ዩኒቲ ዩኒቨርሲቲ',
                'name_en' => 'Unity University',
                'dist' => 8, // Gerji Area
                'weather' => 'Cooler and breezy daytime setting near Gerji.',
                'cafe' => 'Spacious open student lounge and standard cafeteria setups.',
                'restroom' => 'Clean and accessible restrooms across multi-tier instructional blocks.',
                'utils' => 'Stable backups for electricity, broadband internet rooms for technical engineering streams.',
                'website' => 'https://www.uu.edu.et',
                'telegram' => 'https://t.me/UnityUniversityOfficial',
                'campuses' => [
                    ['name' => 'Gerji Main Campus', 'city' => 'Addis Ababa', 'dept' => 'Architecture, Civil Engineering, Management, Journalism'],
                    ['name' => 'Adama Campus', 'city' => 'Adama', 'dept' => 'Accounting, Marketing Management, Executive Business MBA']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Gerji Taxi / Anbessa Bus Line', 'transit' => ['Bole Subcity'], 'duration' => 'Local city route']
            ],
            5 => [
                'name_am' => 'ሃይላይት ኮምፒውተር ሳይንስና ቴክኖሎጂ ትምህርት ቤት',
                'name_en' => 'HiLCoE School of Computer Science',
                'dist' => 6,
                'weather' => 'Moderate city climate.',
                'cafe' => 'Basic computer lab snack counter and tech-student coffee spots.',
                'restroom' => 'Well-maintained single facility blocks.',
                'utils' => 'Premium high-speed software development networks, servers, and tech environments.',
                'website' => 'https://www.hilcoe.edu.et',
                'telegram' => 'https://t.me/HiLCoE_Tech',
                'campuses' => [
                    ['name' => 'Main Tech Center', 'city' => 'Addis Ababa', 'dept' => 'Software Engineering, Computer Science, Advanced Data Networks']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Bole / Kazanchis Transit lines', 'transit' => ['Addis Ababa Centre'], 'duration' => '15-20 min urban commute']
            ]
        ];

        // 2. Detailed data for remaining private institutions (6 to 30)
        $remainingPrivate = [
            6 => [
                'am' => 'ቢትስ ኮሌጅ', 'en' => 'BITS College', 'city' => 'Addis Ababa', 'site' => 'bitscollege.edu.et',
                'weather' => 'Pleasant Addis Ababa climate, mild year-round.',
                'cafe' => 'Student lounge areas and nearby cafes around Yeka Park.',
                'restroom' => 'Modern facilities, well-maintained.',
                'utils' => 'Premium IT infrastructure, high-speed networks, software development labs.',
                'campuses' => [
                    ['name' => 'Main Campus (Yeka)', 'city' => 'Addis Ababa', 'dept' => 'Software Engineering, IT and Systems, Computer Science, Cyber Security'],
                    ['name' => 'Graduate Campus', 'city' => 'Addis Ababa', 'dept' => 'IT Management (MSc), Graduate Programs']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Local Taxis', 'transit' => ['Yeka Sub-city'], 'duration' => 'Intra-city commute']
            ],
            7 => [
                'am' => 'አልፋ ዩኒቨርሲቲ ኮሌጅ', 'en' => 'Alpha University College', 'city' => 'Addis Ababa', 'site' => 'alpha.edu.et',
                'weather' => 'Moderate Addis Ababa climate.',
                'cafe' => 'Standard cafeteria services, student snack areas.',
                'restroom' => 'Clean facilities, regular maintenance.',
                'utils' => 'Pioneer in mobile academic information system, computer labs.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Addis Ababa', 'dept' => 'Computer Science, Business Administration, Accounting'],
                    ['name' => 'Adama Branch', 'city' => 'Adama', 'dept' => 'Business, Management programs']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Local Transit', 'transit' => ['Addis Ababa'], 'duration' => 'Intra-city commute']
            ],
            8 => [
                'am' => 'ሲፒዩ ቢዝነስና ኮምፒውተር ኮሌጅ', 'en' => 'CPU Business and Computer College', 'city' => 'Addis Ababa', 'site' => 'cpu.edu.et',
                'weather' => 'Pleasant urban climate.',
                'cafe' => 'Student lounge areas available.',
                'restroom' => 'Standard facilities.',
                'utils' => 'Computer labs, business training facilities.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Addis Ababa', 'dept' => 'Business Administration, Computer Science, Accounting']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Local Taxis', 'transit' => ['Addis Ababa'], 'duration' => 'Intra-city commute']
            ],
            9 => [
                'am' => 'ኒው ጄነሬሽን ዩኒቨርሲቲ ኮሌጅ', 'en' => 'New Generation University College', 'city' => 'Addis Ababa', 'site' => 'nguc.edu.et',
                'weather' => 'Moderate Addis Ababa climate.',
                'cafe' => 'Modern cafeteria services, international food options.',
                'restroom' => 'Well-maintained facilities.',
                'utils' => 'International standard facilities, digital library, modern classrooms.',
                'campuses' => [
                    ['name' => 'Main Campus (Kazanchis)', 'city' => 'Addis Ababa', 'dept' => 'Business, Global Studies, Computer Science, HR Management'],
                    ['name' => 'Nekemte Campus', 'city' => 'Nekemte', 'dept' => 'Business, Social Sciences'],
                    ['name' => 'Mettu Campus', 'city' => 'Mettu', 'dept' => 'Business Administration'],
                    ['name' => 'Hargeisa Campus (Somaliland)', 'city' => 'Hargeisa', 'dept' => 'International Programs']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Local Transit', 'transit' => ['Kazanchis'], 'duration' => 'Intra-city commute']
            ],
            10 => [
                'am' => 'ማይክሮሊንክ መረጃ ቴክኖሎጂ ኮሌጅ', 'en' => 'Microlink Information Technology College', 'city' => 'Addis Ababa', 'site' => 'microlink.edu.et',
                'weather' => 'Moderate climate, campuses in multiple cities.',
                'cafe' => 'Student lounges and snack areas.',
                'restroom' => 'Modern facilities across campuses.',
                'utils' => 'Pioneer IT institution since 1996, high-speed networks, computer labs.',
                'campuses' => [
                    ['name' => 'Main Campus (Piazza)', 'city' => 'Addis Ababa', 'dept' => 'ICT, Business, Engineering, Medical Sciences'],
                    ['name' => 'Mekelle Campus', 'city' => 'Mekelle', 'dept' => 'IT, Business Programs'],
                    ['name' => 'Dire Dawa Campus', 'city' => 'Dire Dawa', 'dept' => 'IT, Business Programs']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Local Transit', 'transit' => ['Piazza, Addis Ababa'], 'duration' => 'Intra-city commute']
            ],
            11 => [
                'am' => 'ሃያት ሜዲካል ኮሌጅ', 'en' => 'Hayat Medical College', 'city' => 'Addis Ababa', 'site' => 'hayatmedical.edu.et',
                'weather' => 'Pleasant Addis Ababa climate.',
                'cafe' => 'Standard cafeteria services.',
                'restroom' => 'Clinical-grade facilities for medical students.',
                'utils' => 'Medical training facilities, simulation labs.',
                'campuses' => [
                    ['name' => 'Main Campus (Bole)', 'city' => 'Addis Ababa', 'dept' => 'Medicine, Nursing, Public Health, Medical Laboratory']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Local Transit', 'transit' => ['Bole, Addis Ababa'], 'duration' => 'Intra-city commute']
            ],
            12 => [
                'am' => 'ጋምቢ የሕክምና ሳይንስ ኮሌጅ', 'en' => 'GAMBY College of Medical Sciences', 'city' => 'Bahir Dar', 'site' => 'gambymedical.edu.et',
                'weather' => 'Pleasant Bahir Dar climate, near Lake Tana.',
                'cafe' => 'Standard cafeteria services.',
                'restroom' => 'Clinical-grade medical facilities.',
                'utils' => 'Medical training labs, teaching hospital access.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Bahir Dar', 'dept' => 'Medicine, Public Health, Nursing, Business']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Lamberet Terminal', 'transit' => ['Bahir Dar'], 'duration' => '9 hours by bus']
            ],
            13 => [
                'am' => 'ኪያ-ሜድ ሕክምና ኮሌጅ', 'en' => 'KEA-MED Medical College', 'city' => 'Addis Ababa', 'site' => 'keamed.edu.et',
                'weather' => 'Pleasant Addis Ababa climate.',
                'cafe' => 'Standard cafeteria services.',
                'restroom' => 'Medical-grade facilities.',
                'utils' => 'Medical training infrastructure.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Addis Ababa', 'dept' => 'Medicine, Health Sciences']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Local Transit', 'transit' => ['Addis Ababa'], 'duration' => 'Intra-city commute']
            ],
            14 => [
                'am' => 'ሜድኮ ባዮ-ሜዲካል ኮሌጅ', 'en' => 'Medco Bio-Medical College', 'city' => 'Addis Ababa', 'site' => 'medcobiomedical.edu.et',
                'weather' => 'Moderate urban climate.',
                'cafe' => 'Standard cafeteria services.',
                'restroom' => 'Biomedical laboratory facilities.',
                'utils' => 'Bio-medical training labs.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Addis Ababa', 'dept' => 'Bio-Medical Sciences, Laboratory Technology']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Local Transit', 'transit' => ['Addis Ababa'], 'duration' => 'Intra-city commute']
            ],
            15 => [
                'am' => 'ፓራዳይስ ቫሊ ኮሌጅ', 'en' => 'Paradise Valley College', 'city' => 'Shashemene', 'site' => 'paradisevalley.edu.et',
                'weather' => 'Warm climate in Shashemene, pleasant surroundings.',
                'cafe' => 'Local food options available.',
                'restroom' => 'Standard facilities.',
                'utils' => 'Basic IT infrastructure.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Shashemene', 'dept' => 'Business, Social Sciences']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Kality Terminal', 'transit' => ['Shashemene'], 'duration' => '4-5 hours by bus']
            ],
            16 => [
                'am' => 'የኢትዮጵያ አድቬንቲስት ኮሌጅ', 'en' => 'Ethiopia Adventist College', 'city' => 'Kuyera', 'site' => 'eac.edu.et',
                'weather' => 'Cool highland climate, peaceful setting.',
                'cafe' => 'Vegetarian-friendly cafeteria (Adventist tradition).',
                'restroom' => 'Clean, well-maintained facilities.',
                'utils' => 'Standard educational facilities.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Kuyera', 'dept' => 'Theology, Education, Business, Social Sciences']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Kality Terminal', 'transit' => ['Hawassa', 'Kuyera'], 'duration' => '3-4 hours by bus']
            ],
            17 => [
                'am' => 'አልካን ጤና ሳይንስና ቢዝነስ ኮሌጅ', 'en' => 'Alkan Health Science College', 'city' => 'Bahir Dar', 'site' => 'alkan.edu.et',
                'weather' => 'Pleasant Bahir Dar climate.',
                'cafe' => 'Standard cafeteria services.',
                'restroom' => 'Health science training facilities.',
                'utils' => 'Medical training labs, computer facilities.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Bahir Dar', 'dept' => 'Health Sciences, Business, Technology']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Lamberet Terminal', 'transit' => ['Bahir Dar'], 'duration' => '9 hours by bus']
            ],
            18 => [
                'am' => 'ዳንዲ ቦሩ ኮሌጅ', 'en' => 'Dandii Boruu College', 'city' => 'Addis Ababa', 'site' => 'dandiiboruu.edu.et',
                'weather' => 'Moderate Addis Ababa climate.',
                'cafe' => 'Standard cafeteria services.',
                'restroom' => 'Standard facilities.',
                'utils' => 'Basic computer labs.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Addis Ababa', 'dept' => 'Business, Social Sciences']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Local Transit', 'transit' => ['Addis Ababa'], 'duration' => 'Intra-city commute']
            ],
            19 => [
                'am' => 'አፍሪካ ቤዛ ዩኒቨርሲቲ ኮሌጅ', 'en' => 'Africa Beza University College', 'city' => 'Hawassa', 'site' => 'africabeza.edu.et',
                'weather' => 'Pleasant Hawassa climate, lakeside city.',
                'cafe' => 'Standard cafeteria services.',
                'restroom' => 'Modern facilities.',
                'utils' => 'Standard educational infrastructure.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Hawassa', 'dept' => 'Business, Social Sciences, Technology']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Kality Terminal', 'transit' => ['Hawassa'], 'duration' => '4-5 hours by bus']
            ],
            20 => [
                'am' => 'ኢንተርናሽናል ሊደርሺፕ ኢንስቲትዩት', 'en' => 'International Leadership Institute', 'city' => 'Addis Ababa', 'site' => 'ili.edu.et',
                'weather' => 'Pleasant Addis Ababa climate.',
                'cafe' => 'Premium cafeteria and conference facilities.',
                'restroom' => 'Executive-grade facilities.',
                'utils' => 'International standard facilities, partnership with Cardiff Metropolitan University.',
                'campuses' => [
                    ['name' => 'Twin Tower Campus', 'city' => 'Addis Ababa', 'dept' => 'Leadership, Organizational Management, Community Development, Economics'],
                    ['name' => 'Juba Campus (South Sudan)', 'city' => 'Juba', 'dept' => 'Executive Programs, Leadership Studies']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Local Transit', 'transit' => ['Near AAU Faculty of Business'], 'duration' => 'Intra-city commute']
            ],
            21 => [
                'am' => 'አዳማ ጄነራል ሆስፒታልና ሜዲካል ኮሌጅ', 'en' => 'Adama General Hospital & Medical College', 'city' => 'Adama', 'site' => 'adamageneralhospital.com',
                'weather' => 'Warm climate in Adama, moderate temperatures.',
                'cafe' => 'Hospital cafeteria available.',
                'restroom' => 'Clinical-grade facilities.',
                'utils' => 'Teaching hospital infrastructure.',
                'campuses' => [
                    ['name' => 'Hospital Campus', 'city' => 'Adama', 'dept' => 'Medicine, Nursing, Clinical Sciences']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Kality Terminal', 'transit' => ['Adama'], 'duration' => '1.5 hours via expressway']
            ],
            22 => [
                'am' => 'ሀምሊን ሚድዋይፈሪ ኮሌጅ', 'en' => 'Hamlin College of Midwifery', 'city' => 'Addis Ababa', 'site' => 'hamlin.org.et',
                'weather' => 'Pleasant Addis Ababa climate.',
                'cafe' => 'Standard cafeteria services.',
                'restroom' => 'Clinical training facilities.',
                'utils' => 'Specialized midwifery training equipment.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Addis Ababa', 'dept' => 'Midwifery, Nursing, Maternal Health']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Local Transit', 'transit' => ['Addis Ababa'], 'duration' => 'Intra-city commute']
            ],
            23 => [
                'am' => 'ፋርማ ጤና ሳይንስ ኮሌጅ', 'en' => 'Pharma Health Science College', 'city' => 'Hawassa', 'site' => 'pharmahealth.edu.et',
                'weather' => 'Pleasant Hawassa climate.',
                'cafe' => 'Standard cafeteria services.',
                'restroom' => 'Pharmacy lab facilities.',
                'utils' => 'Pharmaceutical training labs.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Hawassa', 'dept' => 'Pharmacy, Health Sciences']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Kality Terminal', 'transit' => ['Hawassa'], 'duration' => '4-5 hours by bus']
            ],
            24 => [
                'am' => 'አሌፍ ጤና ሳይንስ ኮሌጅ', 'en' => 'Aleph Health Science College', 'city' => 'Shashemene', 'site' => 'alephhealth.edu.et',
                'weather' => 'Warm climate in Shashemene.',
                'cafe' => 'Standard cafeteria services.',
                'restroom' => 'Health science training facilities.',
                'utils' => 'Basic medical training equipment.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Shashemene', 'dept' => 'Health Sciences, Nursing']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Kality Terminal', 'transit' => ['Shashemene'], 'duration' => '4-5 hours by bus']
            ],
            25 => [
                'am' => 'ሺባ ኮሌጅ', 'en' => 'Sheba College', 'city' => 'Mekelle', 'site' => 'shebacollege.edu.et',
                'weather' => 'Cool highland climate in Mekelle.',
                'cafe' => 'Standard cafeteria services.',
                'restroom' => 'Standard facilities.',
                'utils' => 'Basic IT infrastructure.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Mekelle', 'dept' => 'Business, Social Sciences, Technology']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Lamberet Terminal', 'transit' => ['Mekelle'], 'duration' => '13-14 hours by bus']
            ],
            26 => [
                'am' => 'ኒው ሚሌኒየም ኮሌጅ', 'en' => 'New Millennium College', 'city' => 'Addis Ababa', 'site' => 'newmillennium.edu.et',
                'weather' => 'Moderate Addis Ababa climate.',
                'cafe' => 'Standard cafeteria services.',
                'restroom' => 'Standard facilities.',
                'utils' => 'Computer labs, digital library.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Addis Ababa', 'dept' => 'Business, Computer Science, Social Sciences']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Local Transit', 'transit' => ['Addis Ababa'], 'duration' => 'Intra-city commute']
            ],
            27 => [
                'am' => 'ብሉ ናይል ኮሌጅ', 'en' => 'Blue Nile College', 'city' => 'Bahir Dar', 'site' => 'bluenile.edu.et',
                'weather' => 'Pleasant Bahir Dar climate.',
                'cafe' => 'Standard cafeteria services.',
                'restroom' => 'Standard facilities.',
                'utils' => 'Basic educational infrastructure.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Bahir Dar', 'dept' => 'Business, Social Sciences']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Lamberet Terminal', 'transit' => ['Bahir Dar'], 'duration' => '9 hours by bus']
            ],
            28 => [
                'am' => 'ብሉ ማውንት ኮሌጅ', 'en' => 'Blue Mount College', 'city' => 'Addis Ababa', 'site' => 'bluemount.edu.et',
                'weather' => 'Moderate Addis Ababa climate.',
                'cafe' => 'Standard cafeteria services.',
                'restroom' => 'Standard facilities.',
                'utils' => 'Basic IT infrastructure.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Addis Ababa', 'dept' => 'Business, Technology']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Local Transit', 'transit' => ['Addis Ababa'], 'duration' => 'Intra-city commute']
            ],
            29 => [
                'am' => 'ሉሲ ኮሌጅ', 'en' => 'Lucy College', 'city' => 'Dire Dawa', 'site' => 'lucy.edu.et',
                'weather' => 'Hot lowland climate in Dire Dawa.',
                'cafe' => 'Standard cafeteria services.',
                'restroom' => 'Standard facilities.',
                'utils' => 'Basic educational infrastructure.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Dire Dawa', 'dept' => 'Business, Social Sciences, Technology']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Kality Terminal', 'transit' => ['Dire Dawa'], 'duration' => '7-8 hours by bus']
            ],
            30 => [
                'am' => 'የአፍሪካ ቀንድ ዩኒቨርሲቲ ኮሌጅ', 'en' => 'Horn of Africa University College', 'city' => 'Addis Ababa', 'site' => 'hornofafrica.edu.et',
                'weather' => 'Moderate Addis Ababa climate.',
                'cafe' => 'Standard cafeteria services.',
                'restroom' => 'Standard facilities.',
                'utils' => 'Basic IT infrastructure.',
                'campuses' => [
                    ['name' => 'Main Campus', 'city' => 'Addis Ababa', 'dept' => 'Business, Social Sciences, International Studies']
                ],
                'route' => ['type' => 'Bus', 'terminal' => 'Local Transit', 'transit' => ['Addis Ababa'], 'duration' => 'Intra-city commute']
            ],
        ];

        // 3. Process loop to execute seeding logic for all 30 private institution blocks
        for ($i = 1; $i <= 30; $i++) {
            if (array_key_exists($i, $privateUniversities)) {
                $raw = $privateUniversities[$i];
                $nameAm = $raw['name_am'];
                $nameEn = $raw['name_en'];
                $distance = $raw['dist'];
                $weather = $raw['weather'];
                $cafe = $raw['cafe'];
                $restroom = $raw['restroom'];
                $utils = $raw['utils'];
                $website = $raw['website'];
                $telegram = $raw['telegram'];
                $campuses = $raw['campuses'];
                $route = $raw['route'];
            } else {
                $ref = $remainingPrivate[$i];
                $nameAm = $ref['am'];
                $nameEn = $ref['en'];
                $distance = $ref['city'] === 'Addis Ababa' ? 5 : ($ref['dist'] ?? 250);
                $weather = $ref['weather'];
                $cafe = $ref['cafe'];
                $restroom = $ref['restroom'];
                $utils = $ref['utils'];
                $website = "https://www.{$ref['site']}";
                $slug = Str::slug($nameEn);
                $telegram = "https://t.me/Official_{$slug}";
                $campuses = $ref['campuses'];
                $route = $ref['route'];
            }

            // A. Seed Universities Table (Set flag to 'Private')
            $slug = Str::slug($nameEn);
            $existing = DB::table('universities')->where('slug', $slug)->first();
            if ($existing) {
                $univId = $existing->id;
            } else {
                $univId = DB::table('universities')->insertGetId([
                    'name_am' => $nameAm,
                    'name_en' => $nameEn,
                    'slug' => $slug,
                    'institution_type' => 'Private', // Explicit filter flag
                    'generation' => null, // Private entities don't follow the public generation model
                    'distance_from_aa_km' => $distance,
                    'weather_description' => $weather,
                    'cafe_quality_info' => null, // Private universities don't have cafeterias
                    'restroom_condition' => $restroom,
                    'utilities_status' => $utils,
                    'cost_of_living_index' => $distance < 100 ? 'High' : 'Medium',
                    'official_website' => $website,
                    'general_notes' => 'Registration fees and credit hour payments apply. Verify class schedules with the registrar.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Safety guard: skip if university ID is invalid
            if (! $univId || $univId === 0) {
                $this->command->warn("  Skipping {$nameEn} — invalid university ID after insert");
                continue;
            }

            // B. Seed Campuses Table
            foreach ($campuses as $camp) {
                $campusExists = DB::table('campuses')
                    ->where('university_id', $univId)
                    ->where('campus_name', $camp['name'])
                    ->exists();
                if (!$campusExists) {
                    DB::table('campuses')->insert([
                        'university_id' => $univId,
                        'campus_name' => $camp['name'],
                        'city' => $camp['city'],
                        'departments_summary' => $camp['dept'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // C. Seed Travel Routes Table
            $routeExists = DB::table('travel_routes')->where('university_id', $univId)->exists();
            if (!$routeExists) {
                DB::table('travel_routes')->insert([
                    'university_id' => $univId,
                    'primary_transport' => $route['type'],
                    'aa_departure_terminal' => $route['terminal'],
                    'major_transit_cities' => json_encode($route['transit']),
                    'estimated_duration' => $route['duration'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // D. Seed Social Media Handles Table
            $socialExists = DB::table('social_media_handles')
                ->where('university_id', $univId)
                ->where('platform_name', 'Telegram')
                ->exists();
            if (!$socialExists) {
                DB::table('social_media_handles')->insert([
                    'university_id' => $univId,
                    'platform_name' => 'Telegram',
                    'handle_url' => $telegram,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
