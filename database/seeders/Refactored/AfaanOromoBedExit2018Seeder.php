<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Exception;

class AfaanOromoBedExit2018Seeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'Afaan Oromo B.Ed Exit Exam 2018';
        $topicName = 'Afaan Oromo B.Ed 2018 General';
        
        // 1. Create Exam
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            echo "Exam '$examTitle' already exists (ID {$existingExam->id}). Skipping.\n";
            return;
        }

        DB::beginTransaction();
        try {
            // Department ID 34 is "Afan Oromo & literature" based on ExamsSeeder.php
            $adminId = DB::table('users')->first()->id ?? null;
            $examId = DB::table('exams')->insertGetId([
                'exam_title' => $examTitle,
                'category_id' => 1,
                'department_id' => 34,
                'total_time' => 120,
                'is_active' => 1,
                'created_by' => $adminId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            echo "Created exam '$examTitle' with ID $examId\n";

            // 2. Create Topic
            $topic = DB::table('topics')->where('topic_name', $topicName)->first();
            if (!$topic) {
                $topicId = DB::table('topics')->insertGetId([
                    'topic_name' => $topicName,
                    'is_active' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } else {
                $topicId = $topic->id;
            }
            echo "Using topic '$topicName' (ID $topicId)\n";

            // 3. Load and process SQL
            $sql = 'START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(3001, 11, 401, \'Himoota deeggaraa/gargaartuu keeyyata asiin olii meeqa?\', \'d\', \'Keeyyatichi hima ijoo tokkoo fi himoota deeggaraa 5 of keessaa qaba.\', \'multiple_choice\', 1),
(3002, 11, 401, \'Himni goolabaa keeyyata asiin olii kanaa kami?\', \'a\', \' "Kanaafuu diinni salphaan isaan hinmiidhu" jedhu goolaba yaada keeyyatichaa ti.\', \'multiple_choice\', 1),
(3003, 11, 401, \'Keeyyanni asiin olii kun tokkummaa (unity) qabaachuun isaa kan beekamun:\', \'a\', \'Himoonni gargaartuun hundi wa’ee yaada tokkummaa waan cimsaniifi.\', \'multiple_choice\', 1),
(3004, 11, 401, \'Himni ijoo keeyyata asiin olii kanaa kami?\', \'a\', \' "Tokkummaan humna" yaada bu’uuraa keeyyata sanaa ti.\', \'multiple_choice\', 1),
(3005, 11, 401, \'Keeyyata asiin olii keessatti tartiibni ta’umsaa ibsaman tartiiba akkamitiin dhiyaatan?\', \'d\', \'Faayidaa tokkummaa ibsuu irratti xiyyeeffata.\', \'multiple_choice\', 1),
(3006, 11, 401, \'Keeyyata asiin olii kan yoo madaaltu akaakuwwan keeyyataa keessa kan akkamiti?\', \'d\', \'Yaada tokko bal’isee waan ibsuuf "Keeyyata Ibsaa" dha.\', \'multiple_choice\', 1),
(3007, 11, 402, \'Akka barreessaa kanaatti amalli, eenyummaafi jireenya namaa yeroodhaa yerootti mul’atu maal waliin dorgomsiifame?\', \'d\', \'Fuula kitaabaa tokko tokkoon jiru waliin wal bira qabamee dhiyaate.\', \'multiple_choice\', 1),
(3008, 11, 402, \'Jichi "kanaafan" jedhu maal bakka bu’a ykn kamiifi?\', \'b\', \'Eenyummaa ibsuun dura maqaa fi bifa ibsuun baratamuu isaa agarsiisa.\', \'multiple_choice\', 1),
(3009, 11, 402, \'Barreeffama armaan olii kana keessatti, "Namnis akkasuma" yoo jedhu maal jechuudha?\', \'c\', \'Akkuma qola kitaabaa bifti namaas keessa namaatiin walfakkachuu dhiisuu isaa ibsa.\', \'multiple_choice\', 1),
(3010, 11, 402, \'Akka barreeffama kanaatti himoota armaan gadii keessaa kamtu soba?\', \'a\', \'Bifti namaa fi amalli keessaa yeroo hunda tokko jedhu sun barreeffama kanaan wal faallessa.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q1
(3001, \'a\', \'3\', 0), (3001, \'b\', \'4\', 0), (3001, \'c\', \'6\', 0), (3001, \'d\', \'5\', 1),
-- Q2
(3002, \'a\', \'Kanaafuu diinni salphaan isaan hinmiidhu.\', 1), (3002, \'b\', \'Ilmaan namaa dhiisii bineensi daggalaa gamataan waliin jiraatu.\', 0), (3002, \'c\', \'Yaadni kun baayyinaan ni dubbatama, ni barreeffamas.\', 0), (3002, \'d\', \'Tokkummaan humna\', 0),
-- Q3
(3003, \'a\', \'Himoonni gargaartuun hundi wa’ee yaada tokkummaa waan cimsaniifi.\', 1), (3003, \'b\', \'Himoonni hundi waa’e bineessoota irratti waan xiyyeeffatuuf.\', 0), (3003, \'c\', \'Himoota dhimma adda addaa ibsan waan jiraniif\', 0), (3003, \'d\', \'Himoonni gargaartuun yaada wa’ee bineessotaa ibsu waan cimsanifi.\', 0),
-- Q4
(3004, \'a\', \'Tokkummaan humna.\', 1), (3004, \'b\', \'Yaadni kun baayyinaan ni dubbatama, ni barreeffamas.\', 0), (3004, \'c\', \'Mixiin waliin walta’uun walgargaarun gamataan socho’u, gamataan hojjetu.\', 0), (3004, \'d\', \'Ilmaan namaa dhiisii bineensi daggalaa gamataan waliin jiraatu.\', 0),
-- Q5
(3005, \'a\', \'Yeroo\', 0), (3005, \'b\', \'Bakkaa/iddoo\', 0), (3005, \'c\', \'Teessumaa\', 0), (3005, \'d\', \'Faayidaa\', 1),
-- Q6
(3006, \'a\', \'Keeyyata Addeessaa\', 0), (3006, \'b\', \'Keeyyata Mormii/Falmisiisaa\', 0), (3006, \'c\', \'Keeyyata Seenessaa\', 0), (3006, \'d\', \'Keeyyata ibsaa\', 1),
-- Q7
(3007, \'a\', \'Mataduree kitaabafi mana kitaabaa\', 0), (3007, \'b\', \'Mana kitaabafi fedhii nama\', 0), (3007, \'c\', \'Qola kitaabaafi mataduree\', 0), (3007, \'d\', \'Tokko tokkoon fuula kitaabaa\', 1),
-- Q8
(3008, \'a\', \'Maqaafi bifa namaa baruun dura eenyummaa keessa nama hubachuu\', 0), (3008, \'b\', \'Eenyummaa ibsuun dura maqaafi bifa ibsuun baratamuu.\', 1), (3008, \'c\', \'Mana kitaabaa deemun dura kitaaba dubbisuun hubachuu\', 0), (3008, \'d\', \'Keessa kitaaba dubbisuun dura yaada isaa hubachuu\', 0),
-- Q9
(3009, \'a\', \'Qolli kitaabaafi eenyumaan keessi namaa yeroo hunda walfakkachuu isaanii ibsuu.\', 0), (3009, \'b\', \'Akkuma bifa namaa qolli kitaabaas fuulota kitaaba keessatin walfakaachuu dhiisuu.\', 0), (3009, \'c\', \'Akkuma qola kitaabaa bifti namaas keessa namaatiin walfakkachuufi walfakkachuu dhiisuu.\', 1), (3009, \'d\', \'Akkuma qola kitaaba fuulli kitaabaa hundi walfakkachuufi walfakkachuu dhiisuu.\', 0),
-- Q10
(3010, \'a\', \'Bifti namaa kan irra keessaafi amalli keessa isaa yeroo hunda tokko/walfakkata.\', 1), (3010, \'b\', \'Qolaafi mataduree kitaabaa ilaalun maqaa namaafi bifa namaan walfakkaata.\', 0), (3010, \'c\', \'Bifti namaa eenyummaan namaa dhugaa wajjin yeroo hunda wal hinfakkaatu.\', 0), (3010, \'d\', \'Eenyummaan keessa namaafi tokkoon tokkoon fuula kitaabaa walfakkaata.\', 0);

COMMIT;
START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS (11-20)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(3011, 11, 402, \'Barreeffama kana keessatti maalif maaltu waliin dorgomsiifame?\', \'a\', \'Barreeffamichi qola kitaabaa bifa namaa waliin dorgomsiisuun jalqaba.\', \'multiple_choice\', 1),
(3012, 11, 402, \'“Achii kitaaba isaa bannee baala isaa tokko tokkoon garagalchinee dubbisna.” Akka barreeffama kanaatti ‘baala’ jechuun:\', \'c\', \'Akkaataa hiika galumsaatti, baalli kitaabaa fuula isaa agarsiisa.\', \'multiple_choice\', 1),
(3013, 11, 402, \'Barreeffama armaan olii kana eenyutu barreesse? (Odeeffannoo barreeffamicharraa fayyadami)\', \'d\', \'Madda barreeffamaa irratti Dhaabaa Wayyeessaa jedhamee caqasamee jira.\', \'multiple_choice\', 1),
(3014, 11, 402, \'Yaadni barreessaa dubbisa armaan olii kun tooftaa barreessuu akkamitiin baballate? Tooftaa:\', \'b\', \'Yaada isaa dorgomsiisuu (Comparison) fayyadamuun bal’iseera.\', \'multiple_choice\', 1),
(3015, 11, 402, \'“Bifti isaa irra keessas ta’ee maqaan isaa eenyummaafii sansaka isaa dhugaa wajjin walfakkaachuus walfakkaachuu dhabuu nidanda’a.” Akka barreeffama kanaatti ‘sansaka’ jechuun:\', \'b\', \'Sansaka jechuun amala ykn uumama keessoo eenyummaa namaa ibsu dha.\', \'multiple_choice\', 1),
(3016, 11, 402, \'“Achii kitaaba isaa bannee baala isaa tokko tokkoon garagalchinee dubbisna.” Akka barreeffama kanaatti bamaqaan ‘isaa’ kan jedhu maal bakka bu’a:\', \'a\', \'Bamaqaan "isaa" asitti kitaaba sana abboommii isaa jalatti galchuun agarsiisa.\', \'multiple_choice\', 1),
(3017, 11, 403, \'Birsaga Afaan Oromoo ilaalchisee kamtu dogoggora?\', \'b\', \'Utubaan birsagaa yeroo hunda dubbachiistuu dha; dubbifamaan utubaa ta’uu hin danda’u.\', \'multiple_choice\', 1),
(3018, 11, 404, \'Gosa ogwalaloo ta’ee kan oduu duriifi ta’insa tokko himu kami?\', \'d\', \'Ogwalaloon seenessamaa (Narrative Poetry) ta’iiwwan akka seenaatti dhiyeessa.\', \'multiple_choice\', 1),
(3019, 11, 403, \'Kanneen armaan gadii keessaa gaalee maqaa ilaalchisee kamtu soba?\', \'b\', \'Maqaan tokko kophaa isaa gaalee maqaa ijaaruu ni danda’a (Sobiin asitti "hin ijaaru" kan jedhu dha).\', \'multiple_choice\', 1),
(3020, 11, 404, \'Amaloota ogafaanii keessaa kan raawwii (performance) agarsiisu kami?\', \'c\', \'Hurruubummaan (Performance/Act) amala raawwii ogafaanii agarsiisu dha.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (11-20)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q11
(3011, \'a\', \'Qola kitaabafi bifa namaa\', 1), (3011, \'b\', \'Qola kitaabafi mana kitaabaa\', 0), (3011, \'c\', \'Mana kitaabafi fedhii nama\', 0), (3011, \'d\', \'Mataduree kitaabafi mana kitaabaa\', 0),
-- Q12
(3012, \'a\', \'Qola kitaabaa\', 0), (3012, \'b\', \'Qaama biqiltootaa\', 0), (3012, \'c\', \'Fuula kitaabaa\', 1), (3012, \'d\', \'Amala ilma namaa\', 0),
-- Q13
(3013, \'a\', \'Gaaddisaa Birruu\', 0), (3013, \'b\', \'Kumsaa Buraayyuu\', 0), (3013, \'c\', \'Isaayas Hordofaa\', 0), (3013, \'d\', \'Dhaabaa Wayyeessaa\', 1),
-- Q14
(3014, \'a\', \'Ibsuudhan\', 0), (3014, \'b\', \'Wal dorgomsissuudhaan\', 1), (3014, \'c\', \'Addeessudhaan\', 0), (3014, \'d\', \'Fakkeenya dhiyeessuudhaan\', 0),
-- Q15
(3015, \'a\', \'Jiruufi jireenya kitaaba keessaa\', 0), (3015, \'b\', \'Amala waliigala eenymaa namaa ibsu\', 1), (3015, \'c\', \'Amala sobaa qola kitaabaan walfakaatu\', 0), (3015, \'d\', \'Yaada kitaaba keessa jiru\', 0),
-- Q16
(3016, \'a\', \'Kitaaba\', 1), (3016, \'b\', \'Nama\', 0), (3016, \'c\', \'Biqiltu\', 0), (3016, \'d\', \'Amala\', 0),
-- Q17
(3017, \'a\', \'Birsagni jabaan utubaa lama qaba.\', 0), (3017, \'b\', \'Utubaan birsagaa yeroo hundumaa dubbichiistuudha\', 1), (3017, \'c\', \'Utubaan birsagaa dubbifamaadha\', 0), (3017, \'d\', \'Cufaan birsagaa dubbifamaadha\', 0),
-- Q18
(3018, \'a\', \'Ogwalaloo liirikii\', 0), (3018, \'b\', \'Ogwalaloo bifa do’ii\', 0), (3018, \'c\', \'Ogwalaloo gootaa\', 0), (3018, \'d\', \'Ogwalaloo seenessamaa\', 1),
-- Q19
(3019, \'a\', \'Gaaleen maqaa maqaafi guuttuurraa ijaaramuu dadnaa’a\', 0), (3019, \'b\', \'Maqaan tokko kophaa isaa gaalee maqaa hinijaaru.\', 1), (3019, \'c\', \'Galeen maqaaafi gabbistoota gaalee maqaa biroorraa ijaaramuu danda”a.\', 0), (3019, \'d\', \'Gaaleen maqaa maqaarrraa ijaaramuu danda’a.\', 0),
-- Q20
(3020, \'a\', \'Yoomessa\', 0), (3020, \'b\', \'Sababa\', 0), (3020, \'c\', \'Hurruubummaa\', 1), (3020, \'d\', \'Jijjiirama\', 0);

COMMIT;
START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS (21-30)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(3021, 11, 404, \'Asoosama dheeraa asoosama gabaafi ‘Novelette’ irraa adda kan godhu:\', \'d\', \'Asoosamni dheeraan bal’inaan seenaa dhalootaa hanga du’aa dhiyeessuu danda’a.\', \'multiple_choice\', 1),
(3022, 11, 405, \'Himoota asiin gadii yoo madaaltu kamtu sirna tuqaaleefi qube guddistuu sirriin barreeffame?\', \'d\', \'Himi kun jalqaba irratti qube guddaa fayyadamee sirna tuqaalee (colon) sirriitti itti fayyadameera.\', \'multiple_choice\', 1),
(3023, 11, 406, \'Kannen armaan gadii keessaa kamtu amala qorannooti miti? Qorannoon:\', \'d\', \'Qorannoon yeroo hunda kan karoorfame (planned) ta’uu qaba; "kan hinkoorofamene" amala isaa miti.\', \'multiple_choice\', 1),
(3024, 11, 405, \'Kanneen asiin gadii keessaa hima sirna xuqaalee sirrii ta’een barreeffame filadhu.\', \'c\', \'Mallattoon waraabbii (quotation marks) yaada namni dubbate keessatti qabachuuf sirriitti galaniiru.\', \'multiple_choice\', 1),
(3025, 11, 407, \'Qormaanni daree tokko qabiyyee barattoonni baratan hunda ykn qabiyyee madaalamu qabu hunda yoo madaaluu danda’e qormaanni sun gahumsa _________ qaba jechuudha.\', \'b\', \'Qabiyyee barame hunda madaaluun "Content Validity" (Fudhatamummaa qabiyyee) jedhama.\', \'multiple_choice\', 1),
(3026, 11, 403, \'Garaagarummaa dubbii malee garaagarummaa hiikaa fiduu kan hindandeenye kami?\', \'a\', \'Kissagaan (Tone) Afaan Oromoo keessatti hiika jechaa hin jijjiiru, garuu miira ibsa.\', \'multiple_choice\', 1),
(3027, 11, 407, \'Mala afaan barachuu inni hangafaa isa kami?\', \'c\', \'Malli kallattii (Direct Method) mala afaan ittiin baratan keessaa isa bu’uuraati.\', \'multiple_choice\', 1),
(3028, 11, 407, \'Dandeetti dubbisuu barsiisuf kaayyoon bu’uura gulaantaa dubbisa duraa (pre reading) maali?\', \'b\', \'Dubbisa dura kaayyoon guddaan barattoota kakaasuu (motivation) fi beekumsa duraa (prior knowledge) sosochoosuu dha.\', \'multiple_choice\', 1),
(3029, 11, 403, \'Qilleensa gara sombaatti seenuun dhamsagni uumamu isa kami?\', \'d\', \'Sagaleen /dh/ (implosive) qilleensa gara keessaatti harkisuun uumama.\', \'multiple_choice\', 1),
(3030, 11, 404, \'Yoomessa waliigalaa diraamaa tokkoo kan ibsu isa kami?\', \'c\', \'Yoomessi waliigalaa bakkaafi yeroo bal’aa (fkn: Bara 1983, Magaalaa Jimmaatti) agarsiisa.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (21-30)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q21
(3021, \'a\', \'Qooddattoota muraasatti dhimma bahuu\', 0), (3021, \'b\', \'Bifa seenessuutiin dhiyaachuu\', 0), (3021, \'c\', \'Hojii kalaqaan walqabachuu\', 0), (3021, \'d\', \'Seenaa dhalootaa – du’aa dhiyeessuu\', 1),
-- Q22
(3022, \'a\', \'namni abdii kutu hinmooyu: namni mooyu abdii hin kutu.\', 0), (3022, \'b\', \'namni abdii kutu hinmooyu; namni mooyu Abdii hin kutu\', 0), (3022, \'c\', \'Namni abdii kutu hinmooyu. namni mooyu abdii hin kutu\', 0), (3022, \'d\', \'Namni abdii kutu hinmooyu; namni mooyu abdii hin kutu.\', 1),
-- Q23
(3023, \'a\', \'Amanamaadha (Reliable).\', 0), (3023, \'b\', \'Sirnaawaadha (systematic)\', 0), (3023, \'c\', \'Yaada dhunfaa hinqabu (Objective)\', 0), (3023, \'d\', \'Kan hinkoorofamene\', 1),
-- Q24
(3024, \'a\', \'“Barnootaa, barnootaa” ammas barnootaa jedhe Alii Birraa.\', 0), (3024, \'b\', \'“Barnootaa” barnootaa ammas barnootaa jedhe Alii Birraa\', 0), (3024, \'c\', \'“Barnootaa, barnootaa, ammas barnootaa” jedhe Alii Birraa.\', 1), (3024, \'d\', \'Barnootaa “barnootaa ammas barnootaa” jedhe Alii Birraa\', 0),
-- Q25
(3025, \'a\', \'amanumummaa (reliability)\', 0), (3025, \'b\', \'fudhatamummaa qabiyyee (content validity)\', 1), (3025, \'c\', \'kaayyoo barnootaa (instructional objective)\', 0), (3025, \'d\', \'fudhatamummaa tilmaamaa (Predictive validity)\', 0),
-- Q26
(3026, \'a\', \'Kissaga/tone\', 1), (3026, \'b\', \'Firsaga\', 0), (3026, \'c\', \'Xunda xiqqaa\', 0), (3026, \'d\', \'Faca’insa\', 0),
-- Q27
(3027, \'a\', \'Mala jijjiirraa seerlugaa\', 0), (3027, \'b\', \'Mala dhagargee\', 0), (3027, \'c\', \'Mala kallattii\', 1), (3027, \'d\', \'Mala qaama guutuun deebii kennuu\', 0),
-- Q28
(3028, \'a\', \'Yaada bal’aafi gadi fageenya qabuuf dubbisuu\', 0), (3028, \'b\', \'Barattoota keessatti fedhiifi kaka’umsa uumuu\', 1), (3028, \'c\', \'Yaada waliigalaaf akka dubbisan gochuu\', 0), (3028, \'d\', \'dubbisicha xiinxalufi madaalan jajjabeessuu\', 0),
-- Q29
(3029, \'a\', \'/t/\', 0), (3029, \'b\', \'/c/\', 0), (3029, \'c\', \'/d/\', 0), (3029, \'d\', \'/dh/\', 1),
-- Q30
(3030, \'a\', \'Sa’aa shan irratti gorroo duuba taa’ee\', 0), (3030, \'b\', \'Wiixata ganama bakka ciisichaatti\', 0), (3030, \'c\', \'Bara 1983 magaalaa Jimmaatti\', 1), (3030, \'d\', \'Ganna bacaqii, Gibee gama\', 0);

COMMIT;
START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS (31-40)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(3031, 11, 406, \'Qabiyyeen wixinee (proposal) qorannoo armaan gadii kunnin tartiiba sirriin hindhiyaanne. Tartiiba sirrii kan agarsiisu kami?\', \'d\', \'Tartiibni sirriin: Seenduubee (III), Hima Rakkoo (IV), Sakattaa Ogbarruu (V), Mallawwan Qorannoo (I), fi Karoora Yeroo/Baajetaa (II).\', \'multiple_choice\', 1),
(3032, 11, 404, \'Yaadni guddina ogbarruu ammayyaa ilaalchise dhugaan kami?\', \'a\', \'Guddinni ogbarruu ammayyaa sochii roomantizimii, teknolojiifi haala bulchiinsa hawaasaan walqabata.\', \'multiple_choice\', 1),
(3033, 11, 407, \'Dareen mala walqunnamtii (communicative) keessatti ga’een barsiisaa maali?\', \'b\', \'Mala kana keessatti barsiisaan haala mijeessituu (facilitator) fi qajeelchituu dha.\', \'multiple_choice\', 1),
(3034, 11, 407, \'Gulantaalee dubbiisuun duraa keessaatti raawwiiwan raawwatamu hinqabne kami?\', \'b\', \'Ilaalcha barreessaan mata duree sanaaf qabu hubachuun adeemsa dubbisa keessatti (while-reading) raawwatama.\', \'multiple_choice\', 1),
(3035, 11, 403, \'Hiikkawwan dhamjecha (morpheme) ilaalchise kan armaan gadii keessa kamtu soba?\', \'a\', \'Dhamjechi hundi kophaa dhaabbatee hiika hin kennu (fkn: dhamjechoota hidhaatti), kanaaf qabxii "a"tu soba.\', \'multiple_choice\', 1),
(3036, 11, 406, \'Kanneen armaan gadii keessaa qorannoo qulqulleeffataa (qualitative research) ilaalchise kamtu dhugaadha?\', \'b\', \'Qorannoon qulqulleeffataan odeeffannoo irra caalaa jechootaan ibsuu irratti xiyyeeffata.\', \'multiple_choice\', 1),
(3037, 11, 407, \'Barsiisaan seerluga barsiisuuf jalqaba seera afaanichaa addaan baasee itti fufuun fakkeenya yoo kenne mala kam?\', \'b\', \'Seera irraa gara fakkeenyaatti deemun mala Kallattii (Deductive method) jedhama.\', \'multiple_choice\', 1),
(3038, 11, 403, \'Fakkeenya malleen uumamsa jechootaa keessaa suphaadhan (blending) jechi uumame kami?\', \'b\', \'Xiindhamsaga = Xiin + Dhamsaga (jechoota lama mummuruun walitti suphuun uumame).\', \'multiple_choice\', 1),
(3039, 11, 404, \'Seeneffama asoosama tokkoo keessatti namfakkiin tokko duudhaa ykn safuu naannoo isaa yoo cabse, gosa waldiddaa kami?\', \'c\', \'Safuun hawaasaa waan ta’eef, waldiddaa namfakkii fi hawaasaa (Man vs Society) uuma.\', \'multiple_choice\', 1),
(3040, 11, 406, \'Kanneen asiin gadii keessaa amaloota qorannoo gochaa (action research) kan hintaane kami?\', \'b\', \'Qorannoo gochaa keessatti qorataan rakkoo mudateef furmaata ofuma isaatii kenna malee qaama biraatti hin dhiisu.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (31-40)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q31
(3031, \'a\', \'III, I, II, IV, V\', 0), (3031, \'b\', \'I, II, V, IV, III\', 0), (3031, \'c\', \'II, III, I, IV, V\', 0), (3031, \'d\', \'III, IV, V, I, II\', 1),
-- Q32
(3032, \'a\', \'Sochii obarruu Roomantizimiii, teknoloojiifi haala bulchiinsa hawaasaa\', 1), (3032, \'b\', \'Jijjiirama ogbarruu sababa kufaattii impaayera Roomaa\', 0), (3032, \'c\', \'Fakkeenya walaloo Hommer\', 0), (3032, \'d\', \'Walaloo William Shakespeare\', 0),
-- Q33
(3033, \'a\', \'Seera cimaa ba’e eeguhn amalaan akka baratan taasisuu\', 0), (3033, \'b\', \'Barachuuf haala mijeessuu fi qajeelchuu\', 1), (3033, \'c\', \'Dogongora sirreessuu irratti xiyyeeffachuu.\', 0), (3033, \'d\', \'Odibsa (leekichara) taasisuun odeeffannoo barattootaaf kennuu\', 0),
-- Q34
(3034, \'a\', \'Kaayyoo dubbifmuuf addaan baasuu\', 0), (3034, \'b\', \'Ilaalcha barreessaan mata duree sanaaf qabu hubachuun\', 1), (3034, \'c\', \'Hiika jechootaa ulfaata dursanii hiikkachuu\', 0), (3034, \'d\', \'Mata duree dubbisichaa waan kanaan dura beeknani walqabsiisuu\', 0),
-- Q35
(3035, \'a\', \'Qaamni dhamjechaa gadi ta’ee afaan keessatti hiika qabu jira.\', 1), (3035, \'b\', \'Qaama afaanii isa xiqqaa hiika qabuu kan odeeffannoo hiikaafi faayidaa qabaatudha.\', 0), (3035, \'c\', \'Qaamolee xixiqqoo hiika qaban birootti caccabuu kan hindandeenyedha.\', 0), (3035, \'d\', \'Dhamjechi qamaa caasaa jechaa keessa isa bu’uura ta’eedha.\', 0),
-- Q36
(3036, \'a\', \'odeeffannoo irra caalaa lakkoofsaan ibsamu bu’uura taasifata.\', 0), (3036, \'b\', \'odeeffannoo irra caalaa jechootan ibsamu bu’uura taasifata.\', 1), (3036, \'c\', \'gaaffiiwwan “hammami/hagamii?” jedhan deebisuuf carraaqata.\', 0), (3036, \'d\', \'gosa barnootaa saayinsii uummamaa wajjiin deeman keessatti filatamaadha.\', 0),
-- Q37
(3037, \'a\', \'Garee lama lamaan\', 0), (3037, \'b\', \'Kallattiin (deductive method)\', 1), (3037, \'c\', \'Miti kallattiitiin (inductive method)\', 0), (3037, \'d\', \'Fakkii agarsiisun\', 0),
-- Q38
(3038, \'a\', \'OBN\', 0), (3038, \'b\', \'Xiindhamsaga\', 1), (3038, \'c\', \'haadha manaa\', 0), (3038, \'d\', \'mana barumsa\', 0),
-- Q39
(3039, \'a\', \'Waldiddaa namfakkii fi mataaisa\', 0), (3039, \'b\', \'Waldiddaa namaa fi uumamaa\', 0), (3039, \'c\', \'Waldiddaa namfakkii fi hawaasaa\', 1), (3039, \'d\', \'Waldiddaa namfakkii fi namfakkii\', 0),
-- Q40
(3040, \'a\', \'Qorannoon gochaa geengoodha (cyclical).\', 0), (3040, \'b\', \'Qorataan rakkoof furmaata hinkennu; qaama birootiif dhiisa.\', 1), (3040, \'c\', \'Qabatamaadha (practical)\', 0), (3040, \'d\', \'Qaama hojiirra jiru qofaan geggeeffama.\', 0);

COMMIT;
START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS (41-50)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(3041, 11, 403, \'Akkuma beekkamu himni qaamolee guguddoo lama matihimaafi xumurarraa ijaarama. Iddoo matihimaa gaalee maqaan, iddoo xumuraa immoo gaalee _________ bakka bu’ama.\', \'d\', \'Himin caasaa "Gaalee Maqaa (NP) + Gaalee Xumuraa (VP)" qaba. Xumura kan bakka bu’u Gaalee Xumuraati.\', \'multiple_choice\', 1),
(3042, 11, 404, \'Amaloota asoosamaa keessaa dhageettii ykn miira asoosamichi ofkeessatti qabate kan ibsu:\', \'a\', \'Miira (feeling) fi qilleensa asoosamaa kan ibsu "Atmosphere" (Afuura/Qilleensa) dha.\', \'multiple_choice\', 1),
(3043, 11, 407, \'Ogbarruun afaan barsiisuu keessatti moodela Afaanii kan ibsu kami?\', \'c\', \'Moodelli afaanii ogbarruu akka meeshaa ykn kakaastuutti (stimulus) fayyadamee dandeettii afaanii gabbisuu irratti xiyyeeffata.\', \'multiple_choice\', 1),
(3044, 11, 403, \'Jechoota armaan gadii keessaa birsaga jabaa (heavy syllable) kan qabu kami?\', \'b\', \'Birsagga jabaan dubbachiiftuu dheeraa ykn dubbifamaa jabaa qaba. "Loon" dubbachiiftuu dheeraa (oo) waan qabuuf jabaadha.\', \'multiple_choice\', 1),
(3045, 11, 404, \'Asoosama gabaabaa waliin kan hindeemne kami?\', \'b\', \'Asoosamni gabaabaan namfakkiiwwan muraasa qofa qaba; namfakkiiwwan hedduu qabaachuun amala asoosama dheeraati.\', \'multiple_choice\', 1),
(3046, 11, 404, \'Guddina asoosama gabaabaa ammayyaatiif sababa kan ta’uu hindandeenye filadhu.\', \'d\', \'Fedhiin dubbistootaa hir’achuun guddina asoosamaa ni quucsa malee hin guddisu.\', \'multiple_choice\', 1),
(3047, 11, 406, \'Qorannoo sadarkaa walitti dhufeenya jijjiiramtoota lamaafi isaa ol jidduu jiru qorachuuf gargaaru qorannoo ___________ jedhama.\', \'a\', \'Walitti dhufeenya (relationship) qorachuun qorannoo Firoommii (Correlational Research) jedhama.\', \'multiple_choice\', 1),
(3048, 11, 403, \'Afaan Oromoo dhamsagoota dubbifamoo ergifatamaniin alatti meeqa qaba?\', \'d\', \'Afaan Oromoo dhamsagoota dubbifamoo dhalootaa (native) 23 qaba; /p, v, z/ immoo ergifatamaadha.\', \'multiple_choice\', 1),
(3049, 11, 407, \'Dandeettii dubbachuu barsiisuu keessatti rakkoolee guguddoon barsiisaa quunnamuu danda’an kan ta’an kami?\', \'a\', \'Barattoonni dubbachuuf sodaachuu ykn diduun gufuu guddaa barsiisaa quunnamudha.\', \'multiple_choice\', 1),
(3050, 11, 406, \'Ragaa: 1, 5, 2, 2, 2, 2, 3, 3, 3, 3, 3, 3, 3, 3, 3. Moodin (Mode) meeqa?\', \'d\', \'Moodiin lakkoofsa hunda caalaa deddeebi’ee dhufeedha. 3 yeroo 9 dhufeera, kanaaf moodiin 3.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (41-50)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q41
(3041, \'a\', \'maqaatiin\', 0), (3041, \'b\', \'maqi ibsiitin\', 0), (3041, \'c\', \'xumur ibsiitin\', 0), (3041, \'d\', \'xumuraatin\', 1),
-- Q42
(3042, \'a\', \'Afuura/qilleensa (atmosphere)\', 1), (3042, \'b\', \'Dhugaa fakkaachuu\', 0), (3042, \'c\', \'Yeoofi iddoo\', 0), (3042, \'d\', \'Bal’ina\', 0),
-- Q43
(3043, \'a\', \'Qabiyyee ogbarruu barattoonni jireenya qabatamaa isaaniin walqabsiisan\', 0), (3043, \'b\', \'Barattoonni beekumsa ganamaafi muuxannoo akka argatan\', 0), (3043, \'c\', \'Ogbarruu akka kakaastuutti dhimma itti baha\', 1), (3043, \'d\', \'Adeemsi baruu barsiisuu barataa giddugaleessa godhate\', 0),
-- Q44
(3044, \'a\', \'Ol\', 0), (3044, \'b\', \'Loon\', 1), (3044, \'c\', \'Shan\', 0), (3044, \'d\', \'Lama\', 0),
-- Q45
(3045, \'a\', \'Jechoota kuma kudhanii gadi ta’een dhiyaata\', 0), (3045, \'b\', \'Namfakkiiwwan hedduu hirmaachisa.\', 1), (3045, \'c\', \'Hojii kalaqaati\', 0), (3045, \'d\', \'Yoomessa murtaawaa qaba\', 0),
-- Q46
(3046, \'a\', \'Dabaliinsa burruulee jaallatamoo\', 0), (3046, \'b\', \'Baay’inni namoota dubbisuu danda’anii dabaluu\', 0), (3046, \'c\', \'Beekumsi dubbistootaa dabaluu\', 0), (3046, \'d\', \'Hir’achuu fedhii dubbistootaa\', 1),
-- Q47
(3047, \'a\', \'Firoo/firoommii\', 1), (3047, \'b\', \'Ibsaa/ addeessaa\', 0), (3047, \'c\', \'Qorannoo gochaa/raawwii\', 0), (3047, \'d\', \'Seenawaa ykn aadaa\', 0),
-- Q48
(3048, \'a\', \'20\', 0), (3048, \'b\', \'24\', 0), (3048, \'c\', \'16\', 0), (3048, \'d\', \'23\', 1),
-- Q49
(3049, \'a\', \'Diddaa ykn sodaa barattoonni dubbannaaf qaban.\', 1), (3049, \'b\', \'Hirmaannaa guddaa ykn walqixa ta’e argamu\', 0), (3049, \'c\', \'Barattoonni sodaa malee shaakala dubbachuu hojjechuu\', 0), (3049, \'d\', \'Gareen keessatti waliqixa hirmaachun shaakaluu\', 0),
-- Q50
(3050, \'a\', \'2\', 0), (3050, \'b\', \'1\', 0), (3050, \'c\', \'5\', 0), (3050, \'d\', \'3\', 1);

COMMIT;


START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS (51-60)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(3051, 11, 406, \'Dawwannaaafi yaaliin, akkasumas afgaaffin (observations, experiments, and interviews) madda ragaa ___________ jalatti ramadama.\', \'d\', \'Ragaaleen kallattiin namoota dhimmi ilaalatu irraa ykn gocha irraa walitti qabaman madda ragaa tokkoffaa (Primary sources) jedhamu.\', \'multiple_choice\', 1),
(3052, 11, 404, \'Kanneen asiin gadii keessaa af-hololoo (afseenaa) kan ta’e kami?\', \'d\', \'Af-hololoon (Oral Prose) og-afaanii bifa tiraasitiin (prose) dhiyaatudha. Oduu durii as keessatti ramadama.\', \'multiple_choice\', 1),
(3053, 11, 404, \'Ogafaan guddina ogbarruutiif haala kamiin bu’aa buusa?\', \'c\', \'Ogafaan akka bu’uuraa ykn mi’eessituu (spice/enrichment) ta’ee ogbarruu ammayyaatiif galtee guddaa ta’a.\', \'multiple_choice\', 1),
(3054, 11, 403, \'Saayinsiin dhamjechootaa ykn caasaa jechootaa keessaa qo’atuu ___________ jedhama.\', \'a\', \'Xiinjechi (Morphology) saayinsii caasaa jechootaa fi dhamjechoota (morphemes) qo’atudha.\', \'multiple_choice\', 1),
(3055, 11, 403, \'Akka qoqqooddiina gareewwan jechoota caasluga ammayyaatti garee jechootaa ijoo (content words) jalatti kan hinramadamne kami?\', \'a\', \'Content words (Maqaa, Xumura, Maqibsaa) hiika of danda’ee qabu. Durdeebeen (Preposition) immoo function word (jecha tajaajilaa) dha.\', \'multiple_choice\', 1),
(3056, 11, 407, \'Qoramaata afaanii tokko sirreessuu (marking) keessatti isa kamtu irra caalaa dhiibbaa sororsaa irraa bilsa?\', \'b\', \'Gaaffilee filannoo (Multiple Choice) deebii murtaa’aa waan qabaniif, loogii ykn dhiibbaa nama sirreessuu (marker bias) irraa bilisa.\', \'multiple_choice\', 1),
(3057, 11, 403, \'Jechoonni akka deeme, nyaate, kaate jedhaman garee jechoota kam jalatti ramadamu?\', \'a\', \'Jechoonni kunniin gocha (action) waan agarsiisaniif Xumura (Verbs) jedhamu.\', \'multiple_choice\', 1),
(3058, 11, 404, \'Amaloota ogwalaloo keessaa tokko wantoota mul’ataan, dhagahaman, tuqaman, dhandhamamaniifi miiraan hubataman hirmaachisuun muuxannootti lubbuu hora.\', \'d\', \'Miira keenya (sight, sound, touch) fayyadamuun fakkii sammuu keessatti uumuun Arga-yaadummaa (Imagery) jedhama.\', \'multiple_choice\', 1),
(3059, 11, 404, \'Caasaa jaargochaa keessaa yoomessi, namfakkii muummeefi yaadni bu’uuraa isa kam keessatti hundeeffamu/ijaaramu?\', \'b\', \'Saaxilli (Exposition) kutaa asoosamaa isa jalqabaa yoo ta’u, yoomessa fi namfakkiiwwan beeksisuuf gargaara.\', \'multiple_choice\', 1),
(3060, 11, 407, \'Afaan barsiisuun akka ogummaa tokkootti of danda’ee eegale kan jedhamu:\', \'b\', \'Afaan barsiisuun saayinsawaa ta’ee akka ogummaa tokkootti kan guddate jaarraa 19ffaa keessatti.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (51-60)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q51
(3051, \'a\', \'Tokkoffaafi lammaaffaa\', 0), (3051, \'b\', \'Lammaffaa\', 0), (3051, \'c\', \'Sadaffaa\', 0), (3051, \'d\', \'Tokkoffaa\', 1),
-- Q52
(3052, \'a\', \'Faaruu\', 0), (3052, \'b\', \'Ciigoo\', 0), (3052, \'c\', \'weedduu\', 0), (3052, \'d\', \'Oduu durii\', 1),
-- Q53
(3053, \'a\', \'Akeekkachiisuun\', 0), (3053, \'b\', \'Gorsaafi qeequun\', 0), (3053, \'c\', \'Akka mi’eessituutti galuun\', 1), (3053, \'d\', \'Bashannansiisuun\', 0),
-- Q54
(3054, \'a\', \'xiinjecha\', 1), (3054, \'b\', \'jecha\', 0), (3054, \'c\', \'dhamjecha\', 0), (3054, \'d\', \'latii\', 0),
-- Q55
(3055, \'a\', \'Durdeebee\', 1), (3055, \'b\', \'Maqaa\', 0), (3055, \'c\', \'Xumura\', 0), (3055, \'d\', \'Maqibsaa\', 0),
-- Q56
(3056, \'a\', \'Gaaffilee barruu guutuu (Essay)\', 0), (3056, \'b\', \'Gaaffilee Filannoo\', 1), (3056, \'c\', \'Deebii gabaabaa kennu\', 0), (3056, \'d\', \'Iddoo duwwaa guutu\', 0),
-- Q57
(3057, \'a\', \'Xumura\', 1), (3057, \'b\', \'Xumuribsii\', 0), (3057, \'c\', \'Maqaa\', 0), (3057, \'d\', \'Maqibsii\', 0),
-- Q58
(3058, \'a\', \'Qusatamummaa\', 0), (3058, \'b\', \'Muuziqummaa\', 0), (3058, \'c\', \'Qabatamummaa\', 0), (3058, \'d\', \'Arga yaadummaa\', 1),
-- Q59
(3059, \'a\', \'Olka’insa\', 0), (3059, \'b\', \'Saaxila\', 1), (3059, \'c\', \'Guutmiira\', 0), (3059, \'d\', \'Haala kakaastuu\', 0),
-- Q60
(3060, \'a\', \'Dh. K.D Bara 800\', 0), (3060, \'b\', \'Jaarraa 19ffaa keessaa\', 1), (3060, \'c\', \'Jalqaba jaarraa 20ffaa keessaa\', 0), (3060, \'d\', \'Jaarraa 19ffaa dura\', 0);

COMMIT;

START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS (61-70)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(3061, 11, 403, \'Amala bu’uuraa sagalee dubbifamaan ibsamuun kan hintaane isa kami?\', \'c\', \'Sagaleen dubbifamaan bakka uumamaa, haala uumamaa fi haala dibbee sagaleetiin ibsama. Dheerachuun (vowel length) amala dubbifamaa osoo hin taane amala dubbachiiftuuti.\', \'multiple_choice\', 1),
(3062, 11, 404, \'“Ogbarruun dhimma ilma nama maraati.” yaada jedhu kan hinibsine isa kami?\', \'c\', \'Ogbarruun jireenya namaa dhimma itti godhata. Jireenya namaafi ogbarruu walitti fiduun ulfaata jechuun yaada kana faallessa.\', \'multiple_choice\', 1),
(3063, 11, 407, \'Damee barnoota afaanii keessatti kaayyoon ijoo qorannoo afaanii hojjechuu maali?\', \'a\', \'Barnoota afaanii keessatti qorannoon haala barumsaa xiinxaluufi rakkoolee addaan baasee furmaata uumuuf gaggeeffama.\', \'multiple_choice\', 1),
(3064, 11, 405, \'Malaawwan keeyyata gabbifamuun keessa malli yaada hima ijootiin dhiyaate sana dhugoomeuf ragaawwan callaan himoota deeggarootiin dhiyaatan fakkeenya tokkoffaa lammaffaa jedhamanii dhiyaatu mala ___________ jedama.\', \'a\', \'Malli ragaa dhiyeessuun yaada mirkaneessuuf fakkeenyota adda addaa gargaaramu mala Fakkeenyaati.\', \'multiple_choice\', 1),
(3065, 11, 406, \'Ragaa qorannoo ilaalchisee himoota armaan gadii yoo madaaltu kamtu soba?\', \'c\', \'Ragaaleen hundi qindoominaafi tooftaa walfakkaatuun qaacceffamu jechuun dogoggora; ragaan kantiitii (quantitative) fi ragaan kualitii (qualitative) tooftaa adda addaa qabu.\', \'multiple_choice\', 1),
(3066, 11, 403, \'Fakkeenya firoommii gamtokkee (Partial assimilation) kan ta’e kami?\', \'c\', \'Bitne -> Binne keessatti /t/n/ gara /nn/ tti jijjiiramuun isaa guutummaatti (total) osoo hin taane dhimma firoommii sagaleeti.\', \'multiple_choice\', 1),
(3067, 11, 404, \'Asoosamni dheeraan akka addunyaatti yeroo jalqabaaf biyya Ispeenitti barreeffame isa kami?\', \'a\', \'Don Quixote kan Miguel de Cervantes isaan barreeffame asoosama dheeraa (novel) addunyaa isa jalqabaati.\', \'multiple_choice\', 1),
(3068, 11, 403, \'Gosa xiinsagaa Sagaleeleen dubbii kallattii uumama isaaniitii fi sochii qaamoolee dubbii ilma namootatiin xinxala.\', \'d\', \'Xiinsaga dubbannoo (Articulatory phonetics) sochii qaamolee dubbii (arraba, hidi, kkf) irratti xiyyeeffata.\', \'multiple_choice\', 1),
(3069, 11, 407, \'Mala kallattii (Direct method) walqabatee kamtu sirrii miti?\', \'b\', \'Malli kallattii jijjiirraa (translation) ni dhorga; afaan barachuu jiru qofaan akka barsiifamu ajaja.\', \'multiple_choice\', 1),
(3070, 11, 407, \'Kannen armaan gadii keessa dandeettii barreessuu barsiisu keessatti adeemsi barsiisan akka hordofu filatamu kami?\', \'d\', \'Dandeettii barreessuu keessatti adeemsa (process approach) hordofuun barataa qopheessuu, qaxxaamuruu fi sirreessuuf gargaara.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (61-70)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q61
(3061, \'a\', \'Haala uumamaa\', 0), (3061, \'b\', \'Bakka uumamaa\', 0), (3061, \'c\', \'Dheerachuu/gabaabbachuu\', 1), (3061, \'d\', \'Haala dibbee sagalee\', 0),
-- Q62
(3062, \'a\', \'Namaaan qophaa’ee namumaaf dhiyaata\', 0), (3062, \'b\', \'Maddi isaas, uumamni isaas nama\', 0), (3062, \'c\', \'Jireenya ilma namaafi ogbarruu walitti fiduun ni ulfaata\', 1), (3062, \'d\', \'Ittifayadamaan isaas nama\', 0),
-- Q63
(3063, \'a\', \'Haala afaan baratamuunifi rakkoo barnoota afaanii addaan baasun hiikufi\', 1), (3063, \'b\', \'Dubbisaafi dubbattoota afaanii gammachisuufi onnachisuufi\', 0), (3063, \'c\', \'Namoota qorannoo beekaniifi gaggeessan hawaasa keessa mirkaneeffachuuf\', 0), (3063, \'d\', \'Fayyadama afaaniifi miidhagina barreeffamaa ogbarruu adda addaa beekufi\', 0),
-- Q64
(3064, \'a\', \'Fakkeenyaa\', 1), (3064, \'b\', \'Dorgomsiisuu\', 0), (3064, \'c\', \'Walbira qabuu\', 0), (3064, \'d\', \'Mormisiisuu\', 0),
-- Q65
(3065, \'a\', \'barreeffamaan yookaan lakkoofsaan kan dhiyaatu ta’uu danda’a.\', 0), (3065, \'b\', \'fakkiin, suuraan, bar/afgaaffin, mariin, daawwannaafi kkf kan argamudha.\', 0), (3065, \'c\', \'hundi qindoominaafi tooftaa ragaa qaaccessuu walfakkaatuun qaacceffama.\', 1), (3065, \'d\', \'qaaccessuu eagaluun dura ragaan qindaa’ee dhiyaachuu qaba.\', 0),
-- Q66
(3066, \'a\', \'qalne -> qalle\', 0), (3066, \'b\', \'Jikse -> jisse\', 0), (3066, \'c\', \'bitne -> binne\', 1), (3066, \'d\', \'Cabse -> capse\', 0),
-- Q67
(3067, \'a\', \'Don Quixote\', 1), (3067, \'b\', \'Xoobbiyaa\', 0), (3067, \'c\', \'Oliyaadii fi Odisey\', 0), (3067, \'d\', \'Kuusaa Gadoo\', 0),
-- Q68
(3068, \'a\', \'Xiinsaga daddarbiinsaa\', 0), (3068, \'b\', \'Xiinsaga dhageettii\', 0), (3068, \'c\', \'Xiinsaga dhageettiifi dubbannoo\', 0), (3068, \'d\', \'Xiinsaga dubbannoo\', 1),
-- Q69
(3069, \'a\', \'Dhaggeeffachuufi dubbachuunis nibaratama\', 0), (3069, \'b\', \'Jijjiirraan dhorkaadha\', 1), (3069, \'c\', \'Barnoonni afaan dhalootaatiin kennama\', 0), (3069, \'d\', \'Seerlugni yaada murtaa’aarraa (inductive) gara waliigalaatti deema\', 0),
-- Q70
(3070, \'a\', \'Dhiyeenya caasaa sirreessuu (Accuracy)\', 0), (3070, \'b\', \'Dhiyeenya barsiisaa jiddugaleeffate\', 0), (3070, \'c\', \'Dhiyeenya bu’aa (product approach)\', 0), (3070, \'d\', \'Dhiyeenya adeemsaa (process approach)\', 1);

COMMIT;
START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS (71-80)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(3071, 11, 403, \'Damee xiinqooqaa ta’ee waa’ee sagaleelee dubbi ilma namaa kan qo’atu:\', \'d\', \'Xiinsaga (Phonetics/Phonology) waa’ee uumama, daddarbiinsaafi dhageettii sagalelee dubbi ilma namaa qo’ata.\', \'multiple_choice\', 1),
(3072, 11, 404, \'Seenaa ogbarruu Afrikaa weeraraan duraa ilaalchisee kamtu dhugaadha?\', \'b\', \'Weerara (koloneeffataa) dura ogbarruun Afrikaa baay’inaan og-afaan (oral literature) irratti hirkata ture.\', \'multiple_choice\', 1),
(3073, 11, 404, \'Jalqabbii asoosama duriitiin walqabatee bakka madda asoosamaa kan ta’e kami?\', \'c\', \'Asoosamni durii (Classic novels/epics) madda isaanii hedduu uummata naannoo galaana Mediteraaniyaanii irraa maddan.\', \'multiple_choice\', 1),
(3074, 11, 407, \'Kaayyoo bu’uura mala walqunnamtiitiin (Communicative Language Teaching) dandeettiiwan afaanii barsiisuu maali?\', \'a\', \'CLT-n xiyyeeffannoo isaa guddaan barattoonni haala qabatamaa keessatti afaanitti fayyadamanii ergaa akka walii dabarsan gochuudha.\', \'multiple_choice\', 1),
(3075, 11, 406, \'Kannen armaan gadii keessaa mala iddattessuu carraa (probability sampling) kan hin taane kami?\', \'c\', \'Quota sampling mala iddattessuu carraa-malee (non-probability) dha; Cluster, Stratified fi Systematic ammoo mala carraati.\', \'multiple_choice\', 1),
(3076, 11, 404, \'Gooroo ogbarruu barreeffamaa keessaa amala waltajjummaa qabaachuun kan beekamu isa kami?\', \'c\', \'Diraamaan (Drama) amala waltajjii irratti agarsiifamuu qaba; kun amala isaa isa ijoodha.\', \'multiple_choice\', 1),
(3077, 11, 406, \'Akaaku bargaaffi keessaa bargaaffii ______ jedhamuuf odeeffennaan ragaa/deebii yoo kennu filannoo lamaafi lamaa ol ta’an keessa tokko filachuun deebii kenna.\', \'d\', \'Bargaaffiin cufaan (Closed-ended) filannoowwan qophaa’an keessaa tokko akka filatamu taasisa.\', \'multiple_choice\', 1),
(3078, 11, 407, \'Mala Jijjiirraa-Caaslugaa (Grammar Translation Method) keessatti dandeettiin guutummaa guututti xiyyeeffannaa hinarganne isa kami?\', \'c\', \'Malli kun dubbisaafi barreeffama irratti xiyyeeffata; dandeettiin dubbachuu (speaking) baay’ee dagatama.\', \'multiple_choice\', 1),
(3079, 11, 403, \'Bakka uumamaa, haala uumamaafi haala dibbee sagalee dhamsaga /p’/ ykn qubee ‘ph’ wal duraa duubaan kan sirrii ta’e filadhu.\', \'b\', \'Dhamsagni /p’/ hidhlamee (bilabial), dhootuu (plosive/stop), fi mit-xiixaa (ejective/unvoiced) dha.\', \'multiple_choice\', 1),
(3080, 11, 407, \'Himoota armaan gadii keessaa dandeettii dhaggeeffachuu barsiisuu ilaalchisee kamtu sirri miti?\', \'b\', \'Dandeettiin dhaggeeffachuu uumamaan argama malee barnootan hinargamu jechuun dogoggora; dhaggeeffachuun ogummaa baratamuu fi leemmanuudha.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (71-80)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q71
(3071, \'a\', \'Xiinhima\', 0), (3071, \'b\', \'Xiindhamsaga\', 0), (3071, \'c\', \'Xiinjecha\', 0), (3071, \'d\', \'Xiinsaga\', 1),
-- Q72
(3072, \'a\', \'Asoosamoonni dhedheeroon barreeffamuu eegalani\', 0), (3072, \'b\', \'Yeroo sanatti ogbarruun Afrikaa ogaafaan ture\', 1), (3072, \'c\', \'Seeneffamoonni waa’ee gabrummaa balaaleffatan mul’achuu eegalani\', 0), (3072, \'d\', \'Seeneffamoonni weerara balaaleffatan mul’achuu eegalani\', 0),
-- Q73
(3073, \'a\', \'Uummata Afrikaa\', 0), (3073, \'b\', \'Ameerikaa Kibbaa\', 0), (3073, \'c\', \'Uummata garba Mediteraniyaanii marsanii jiran\', 1), (3073, \'d\', \'Uummata Ameerikaa\', 0),
-- Q74
(3074, \'a\', \'Haala hiika qabeessaa keessatti afaanin ergaa waligalteef oolu uumuu danda’u\', 1), (3074, \'b\', \'Caasaafi jechoota dandeettiiwan afaanii keessattii barsiisan ibsaa barsiisu\', 0), (3074, \'c\', \'Dandeettii dubbisuufi barreessurrati xiyyeeffachuu afaan barsiisuu\', 0), (3074, \'d\', \'Afaan sirrii ta’e /sirrumma (accuracy) barattoota irratti xiyyeeffachuun barsiisuu\', 0),
-- Q75
(3075, \'a\', \'Mala iddattessuu wiirtuu (cluster sampling)\', 0), (3075, \'b\', \'Mala iddattessuu amala walmakoo (stratified sampling)\', 0), (3075, \'c\', \'Mala iddattessuu qoodaa (quota sampling)\', 1), (3075, \'d\', \'Mala iddattessuu tooftawaa (systematic sampling)\', 0),
-- Q76
(3076, \'a\', \'Asoosama dheeraa\', 0), (3076, \'b\', \'Asoosama gabaabaa\', 0), (3076, \'c\', \'Diraamaa\', 1), (3076, \'d\', \'Novelette\', 0),
-- Q77
(3077, \'a\', \'Banaa\', 0), (3077, \'b\', \'Cufaafi banaa\', 0), (3077, \'c\', \'Al kallattiifi banaa\', 0), (3077, \'d\', \'Cufaa\', 1),
-- Q78
(3078, \'a\', \'dandeettii dubbisuuti\', 0), (3078, \'b\', \'dandeettii barreessuuti\', 0), (3078, \'c\', \'dandeettii dubbachuuti\', 1), (3078, \'d\', \'seerluga\', 0),
-- Q79
(3079, \'a\', \'Hidhlamee, rigduu, mitxiixaa\', 0), (3079, \'b\', \'Hidhlamee, dhootuu, mitxiixaa\', 1), (3079, \'c\', \'Hidhilkee, dhootuu, xiixaa\', 0), (3079, \'d\', \'Hidhlamee, batee, xiixaa\', 0),
-- Q80
(3080, \'a\', \'Dhaggeeffachuun akkuma ogummaa afaanii biroo dareetti barsiifamuu qaba\', 0), (3080, \'b\', \'Dandeettiin dhaggeeffachuu uumamaan argama malee barnootan hinargamu\', 1), (3080, \'c\', \'Dandeettiiwan dhageeffachuu dandeettiiwan kaan waliin qabuun barsiisun nidanda’ama\', 0), (3080, \'d\', \'Afaan barsiisuu keessatti dandeettiin dhaggeeffachuu barsiisun dagatamaa ta’uu\', 0);

COMMIT;
START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS (81-90)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(3081, 11, 403, \'Himoota armaan gadii keessatti kenneen hammattuu keessatti gurraacha’uuni gaalee xumuraa/gochimaa siirrin agarsiisan kami?\', \'d\', \'Gaaleen gochimaa (Verb Phrase) xumuraafi deeggartoota isaa of keessatti qabata. "Marqaa nyaatte" gaalee gochimaa guutuudha.\', \'multiple_choice\', 1),
(3082, 11, 407, \'Afaan tokko barachuuf fedhii ykn kaka’umsa keessaa (intrinsic motivation) kan agarsiisu fakkeenyota armaan gadii keessaa isa kami?\', \'a\', \'Kaka’umsi keessaa (Intrinsic motivation) dhuunfatti aadaa fi afaan sana jaallachuu fi beekuu fedhuu irraa madda.\', \'multiple_choice\', 1),
(3083, 11, 407, \'Malli dhagdubbiin (Audio-lingual method) afaan barsiisuu dandeettiiwwan afaanii keessaa kami irratti xiyyeeffata?\', \'d\', \'Malli kun dhaggeeffachuu fi dubbachuu (listening and speaking) irratti xiyyeeffachuun irra deddeebiin leemmanuu irratti hirkata.\', \'multiple_choice\', 1),
(3084, 11, 403, \'Gaalee mataansaa maqaa ta’e gaalee ________ jedhama.\', \'d\', \'Gaaleen mataansaa (head) isaa maqaa ta’e Gaalee Maqaa (Noun Phrase) jedhama.\', \'multiple_choice\', 1),
(3085, 11, 403, \'Dhamsagoonni yommuu waliin hiriiran amaloota maal maal waliin qoodachuu hindanddye kan ibsuu kannen armaan gadii keessa kami?\', \'a\', \'Faca’iinsi dhamsagootaa (Distribution) seera dhamsagoonni itti waliin hiriiran kan murteessudha.\', \'multiple_choice\', 1),
(3086, 11, 407, \'Barattoonni bashannanaa barachuu kan qabaniifi, dareen barnoota afaaniis hawwataa ta’uu qaba kan jedhu mala isa kamiidha?\', \'d\', \'Malli Sajjestoopiidiyaa (Suggestopedia) barattoonni haala tasgabbaa’aa fi bashannansiisaa ta’een akka baratan jajjabeessa.\', \'multiple_choice\', 1),
(3087, 11, 407, \'Xiyyeeffannoon bu’uuraa mala caasaafi jijjiirraa (Structural-Transformational) maali?\', \'a\', \'Malli kun caasaa afaanii hubachuun jijjiirraa isaa (transformation) irratti xiyyeeffata.\', \'multiple_choice\', 1),
(3088, 11, 403, \'Abbaa xiinqooqa ammayyaa jedhamee hayyuun beekamuufi yaadxiina Caasaa Waliigalaa (theory of Universal Grammar) kan beekamu eenyu?\', \'c\', \'Noam Chomsky "Abbaa Xiinqooqa Ammayyaa" jedhamuun beekama, yaad-iddoola Universal Grammar maddisiises isuma.\', \'multiple_choice\', 1),
(3089, 11, 407, \'Tarsimoolee dubbisuu kanneen armaan gadii keessaa gaaffii "Akkamitti dubbisna?" jedhuu kan hinilaallanne kami?\', \'c\', \'Odeeffannoof dubbisuun (Reading for information) "maaliif" akka dubbisnu ibsa malee "akkamitti" (tooftaa) miti.\', \'multiple_choice\', 1),
(3090, 11, 406, \'Qormaata qopheessuu keessatti faayidaa ijoo gaaffii qormaata barruu guutuu (essay) kan ta’e kami?\', \'d\', \'Gaaffiin Essay dandeettii yaada walxaxaa ibsuu fi xiinxaluu (higher-order thinking) madaaluuf gargaara.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (81-90)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q81
(3081, \'a\', \'[Namichi uleen] nama rukute.\', 0), (3081, \'b\', \'[Namichi uleen nama] rukute.\', 0), (3081, \'c\', \'Namichi [uleen nama] rukute.\', 0), (3081, \'d\', \'Caaltuun [marqaa nyaatte.]\', 1),
-- Q82
(3082, \'a\', \'Aadaa hawaasa sanaa akka nama dhuunfaatti beekuufi barachuu\', 1), (3082, \'b\', \'Dhiibbaa hiriyootatiin afaanicha barachuu\', 0), (3082, \'c\', \'Biyya tokko deemuuf fedhii afaan barachuu horachuu\', 0), (3082, \'d\', \'Sadarkaa guddina hojiitiif afaan barachuu\', 0),
-- Q83
(3083, \'a\', \'Barreessuufi dubbisuu\', 0), (3083, \'b\', \'Dhaggeeffachuufi barreessuu\', 0), (3083, \'c\', \'Dhaggeeffachuu fi dubbisuu\', 0), (3083, \'d\', \'Dubbachuu fi dhaggeeffachuu\', 1),
-- Q84
(3084, \'a\', \'xumur ibsii\', 0), (3084, \'b\', \'xumuraa\', 0), (3084, \'c\', \'maqibsii\', 0), (3084, \'d\', \'maqaa\', 1),
-- Q85
(3085, \'a\', \'Faca’iinsaan dhamjechoota\', 1), (3085, \'b\', \'Haala dibbee sagalee\', 0), (3085, \'c\', \'haala uumamsaa\', 0), (3085, \'d\', \'bakka uumamsaa\', 0),
-- Q86
(3086, \'a\', \'Mala kallattii\', 0), (3086, \'b\', \'Mala callisaa\', 0), (3086, \'c\', \'Mala dhagdubbii\', 0), (3086, \'d\', \'Mala sajjestoopiidiyaa\', 1),
-- Q87
(3087, \'a\', \'Caasaafi jechootaa karaa dubbisanii hubachuun jijjiruun keessa barsiisuu.\', 1), (3087, \'b\', \'Afaan baratamuu sanaan waliigaltee uummu danda’uu.\', 0), (3087, \'c\', \'Meeshalee deeggarsa barnootaan dubbachuu jijjiiraa barsiisuuf fayyadamu.\', 0), (3087, \'d\', \'Barattonni afaan baratan sanaan akka fayyadaman taasisuu.\', 0),
-- Q88
(3088, \'a\', \'B.F. Skinner\', 0), (3088, \'b\', \'Jean Piaget\', 0), (3088, \'c\', \'Noam Chomsky\', 1), (3088, \'d\', \'Lev Vygotsky\', 0),
-- Q89
(3089, \'a\', \'Ariitiin (saffisaan) dubbisuu\', 0), (3089, \'b\', \'Sakatta’aan dubbisuu\', 0), (3089, \'c\', \'Odeeffannoof dubbisuu\', 1), (3089, \'d\', \'Gadifageenyan dubbisuu\', 0),
-- Q90
(3090, \'a\', \'Rakkoo barachuu barattoota addan baasuu danda’uu\', 0), (3090, \'b\', \'Deebii sororsuun haal salphaadhaan ta’uu danda’uu\', 0), (3090, \'c\', \'Barattoonni deebii sirrii tilmaamuu danda’uu\', 0), (3090, \'d\', \'Bu’aa barnoota walxaxaa gaaffi akaakuu birootii hinmadalamne madaaluu\', 1);

COMMIT;


START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS (91-100)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(3091, 11, 403, \'Isa kamtu seera firsagaafi dhamsagaa eegee barreeffame?\', \'c\', \'Dhamsagoonni (phonemes) "//" keessatti, firsagoonni (allophones) immoo "[]" keessatti barreeffamu. "/n/ -> [ŋ]" seera kana eega.\', \'multiple_choice\', 1),
(3092, 11, 407, \'Dandeettiiwwan dubbisuu barsiisuu keessatti gulaantaa dubbiisa duraa keessatti kan raawwatamuu hinqabne isa kami?\', \'d\', \'Dubbisuun dura tilmaama ni kennama, jechoota ni baratu; garuu gadifageenyan dubbisuun (intensive reading) yeroo dubbisaa (while-reading) kan raawwatamudha.\', \'multiple_choice\', 1),
(3093, 11, 407, \'Gulantaa dhageeffachuun boodaa (post-listening) jalattii wanti raawwatamu:\', \'d\', \'Dhageeffachuun booda barattoonni hojii hojjetan waliif sirreessuu ykn barsiisaa wajjin irratti mari’atu.\', \'multiple_choice\', 1),
(3094, 11, 403, \'Kannen armaan gadii keessaa dhamjechi ofdanda’aa ta’e kami?\', \'c\', \'Dhamjechi ofdanda’aa (Free morpheme) kophaa isaa hiika qaba. "Laga" dhamjecha ofdanda’aadha; kaan fofofisoodha.\', \'multiple_choice\', 1),
(3095, 11, 403, \'Himoota armaan gadii wa’ee hojirra olmaa xinjechaa ilaalchisee kamtu soba?\', \'d\', \'Xiinjechi (Morphology) afaan waaltessuu (standardization) keessatti gahee guddaa qaba; "gahee hinqabu" kan jedhu sobadha.\', \'multiple_choice\', 1),
(3096, 11, 406, \'Barreeffama tokko yeroo barreessitu jechootaa sirrii ta’e filachuun maaliif barbaachisa?\', \'d\', \'Jechoonni sirriin odeeffannoon akka dubbisootaaf salphaatti galee fi ifa ta’uuf gargaaru.\', \'multiple_choice\', 1),
(3097, 11, 406, \'Kanneen asiin gadii keessa sirna tuqaalee sirrii ta’een kan barreeffame kami?\', \'a\', \'Himni "Saree gurraachi bishaan booruu dhuge." qubee guddaan jalqabee tuqaan xumuramee jira.\', \'multiple_choice\', 1),
(3098, 11, 405, \'Ija nama sadaffaa haala diraamaa kan mul’isu isa kami?\', \'c\', \'Ija nama sadaffaa (Third-person/Omniscient) wa’ee ta’iinsa hundaafi wanta namfakkii keessa jiru hunda beeka.\', \'multiple_choice\', 1),
(3099, 11, 403, \'Ulaagaa dhamsagootaa keessaa tokko jechoota keessatti bakka walbu’uun jijjiirama hiikaa kan fiduu danda’u isa kami?\', \'b\', \'Xunda xiqqa (Minimal pair) jechoota sagalee tokkoon qofa wal-caalanii hiika garaa garaa qabaniidha.\', \'multiple_choice\', 1),
(3100, 11, 407, \'Barataa barnoota fagoo baratu tokkoof tarsiimoo barsiisuu isa kam yoo fayyadamne irra danda’amaadha?\', \'d\', \'Barataan barnoota fagoo (distance learning) dhuunfaan (independent study) dandeettii isaa akka cimsatu jajjabeessuun gaariidha.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (91-100)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q91
(3091, \'a\', \'/m/ -> /m/\', 0), (3091, \'b\', \'/ɲ/ -> [n]\', 0), (3091, \'c\', \'/n/ -> [ŋ]\', 1), (3091, \'d\', \'/m/ -> [n]\', 0),
-- Q92
(3092, \'a\', \'Muuxannoo duraa qaban akka fayyadaman barattoota mari’achisuu\', 0), (3092, \'b\', \'Hiika jechootaa ciccimoo dursanii barsiisuun hubachiisuu\', 0), (3092, \'c\', \'Dhimma dubbisuuf deeman barattoonni akka tilmaaman taasisuu\', 0), (3092, \'d\', \'Jalqabuma gadifageenyan dubbisuun gaaffi shaakalchiisuu.\', 1),
-- Q93
(3093, \'a\', \'Gaaffilee dimshaashaa kaasuudhaan akka barattoonni yaada isaanii gara mata dureetti fidatan gochuu.\', 0), (3093, \'b\', \'Fedhii barattootaa kakaasuu; mata duricha akka tilmaaman gochuu.\', 0), (3093, \'c\', \'Jechoota hubannoo dhaggeeffannaa hir’isan jedhamanii yaadaman adda baasanii hiika isaanii itti himu.\', 0), (3093, \'d\', \'Gaaffiwwan hojjetan akka waliif sirreessan gochuun ykn barsiisaa wajjin hojjecuu.\', 1),
-- Q94
(3094, \'a\', \'-ota\', 0), (3094, \'b\', \'-t\', 0), (3094, \'c\', \'laga\', 1), (3094, \'d\', \'-e\', 0),
-- Q95
(3095, \'a\', \'Uumama jechootaa keessatti xiinjechi gahee cimaa qaba.\', 0), (3095, \'b\', \'Yaadrimeewwan haaraatiif bakka bu’aa barbaaduuf/moggaasuuf.\', 0), (3095, \'c\', \'Xiinjechi beekumsa caashima afaan tokkoo keessatti gahee guddaa taphata.\', 0), (3095, \'d\', \'Afaan waaltessuu keessatti xiinjechi gahee hinqabu.\', 1),
-- Q96
(3096, \'a\', \'Haala dubbistoota keenyatiin ergaa dabarsuuf barbaadame barreessuuf\', 0), (3096, \'b\', \'Dubbistoota keenya sadarkaan addan baasne kaa’uf\', 0), (3096, \'c\', \'Jechoota barbaanne akka tasaa filachuun barreessuf\', 0), (3096, \'d\', \'Odeeffannoon keenya nama dubbisu biratti akka salphaan hinhubataneef\', 1),
-- Q97
(3097, \'a\', \'Saree gurraachi bishaan booruu dhuge.\', 1), (3097, \'b\', \'Saree gurraachi Bishaan booruu Dhuge\', 0), (3097, \'c\', \'Saree Gurraachi bishaan Booruu dhuge\', 0), (3097, \'d\', \'sareen gurraachi bishaan akkami dhuge.\', 0),
-- Q98
(3098, \'a\', \'Odeeffannoo barbaachisan hunda dubbisaa biraan ga’a\', 0), (3098, \'b\', \'Namfakkii-leen akka waliin dubbii taasisan affeera\', 0), (3098, \'c\', \'Ta’insa seeneffama keessa jiran hunda beeka\', 1), (3098, \'d\', \'Kaka’umsaafi fedhii namfakkii-leerratti yaada kenna\', 0),
-- Q99
(3099, \'a\', \'Irra deddeebii\', 0), (3099, \'b\', \'Xunda xiqqa\', 1), (3099, \'c\', \'Faca’insa\', 0), (3099, \'d\', \'Waljafuu\', 0),
-- Q100
(3100, \'a\', \'Tarsiimoo barsiisaa/tuu\', 0), (3100, \'b\', \'Tarsiimoo garee 5-8\', 0), (3100, \'c\', \'Tarsiimoo garee miseensa baay’ee\', 0), (3100, \'d\', \'Tarsiimoo dhuunfaan dalagsiisuu\', 1);

COMMIT;
';
            
            // Replace the hardcoded exam_id (11) and topic_ids (like 201, 401) with our new dynamic IDs.
            // The questions inserts look like: (2001, 11, 201, ...
            // We use regex to target the values in the questions table insert.
            // Notice we only replace in the questions table insert part by looking for 3 numbers at the start of a tuple.
            $sql = preg_replace_callback('/\\((\\d+),\\s*11,\\s*\\d+,/', function($m) use ($examId, $topicId) {
                return '(' . $m[1] . ', ' . $examId . ', ' . $topicId . ',';
            }, $sql);
            $sql = str_replace(['START TRANSACTION;', 'COMMIT;'], '', $sql);

            // Inject created_by into questions INSERT
            $sql = str_replace(
                'INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES',
                'INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points, created_by) VALUES',
                $sql
            );
            // Add created_by value at end of each question row
            $sql = preg_replace("/('multiple_choice', (\\d+))\\)/", '$1, ' . $adminId . ')', $sql);

            DB::unprepared($sql);

            // Validation: ensure exactly 100 questions were inserted
            $questionCount = DB::table('questions')->where('exam_id', $examId)->count();
            if ($questionCount !== 100) {
                throw new Exception("Expected 100 questions, but found {$questionCount}");
            }

            // Validation: ensure each question has exactly 4 options
            $optionCounts = DB::table('question_options')
                ->whereIn('question_id', function($query) use ($examId) {
                    $query->select('id')->from('questions')->where('exam_id', $examId);
                })
                ->select('question_id', DB::raw('COUNT(*) as cnt'))
                ->groupBy('question_id')
                ->havingRaw('COUNT(*) != 4')
                ->get();
            if ($optionCounts->isNotEmpty()) {
                $ids = $optionCounts->pluck('question_id')->join(', ');
                throw new Exception("Questions with IDs {$ids} do not have exactly 4 options");
            }
            echo "Successfully seeded " . __CLASS__ . ".\n";
            
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception("Failed to seed: " . $e->getMessage());
        }
    }
}