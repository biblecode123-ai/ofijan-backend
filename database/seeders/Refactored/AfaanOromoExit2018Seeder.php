<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Exception;

class AfaanOromoExit2018Seeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'Afaan Oromo Exit Exam 2018';
        $topicName = 'Afaan Oromo Exit 2018 General';
        
        $adminId = DB::table('users')->first()->id ?? null;

        DB::beginTransaction();
        try {
            // 1. Create Exam
            $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
            if ($existingExam) {
                $examId = $existingExam->id;
                echo "Exam '$examTitle' already exists (ID {$examId}). Cleaning up old questions/options.\n";
                
                // Ensure a clean slate for this exam
                DB::table('questions')->where('exam_id', $examId)->delete();
                DB::table('question_options')->whereIn('question_id', function($q) use ($examId) {
                    $q->select('id')->from('questions')->where('exam_id', $examId);
                })->delete();
            } else {
                // Department ID 34 is "Afan Oromo & literature" based on ExamsSeeder.php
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
            }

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
-- SECTION 1: INSERTING QUESTIONS (questions table)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(2001, 11, 201, \'Ergaan keeyyata kanaan darbuu danda’u,\', \'a\', \'Yaadni ijoo keeyyatichaa ariifachuun dogoggoraa fi daguutti nama geessuu akka danda’u agarsiisa.\', \'multiple_choice\', 1),
(2002, 11, 202, \'Keeyyanni armaan olitti dhiyaate kun gosa keeyyataa kam jalatti ramadama?\', \'b\', \'Keeyyanni kun waa’ee dhimma tokkoo ibsa bal’aa waan kennuuf keeyyata ibsaa (Expository) jedhama.\', \'multiple_choice\', 1),
(2003, 11, 201, \'Keeyyaticha ilaalchisee kamtu sirriidha?\', \'d\', \'Keeyyatichi ergaa isaa karaa milkaa’ina qabuun dhiyeessuu isaa irratti xiyyeeffata.\', \'multiple_choice\', 1),
(2004, 11, 202, \'Keeyyatichi fayyadama hima goolabaatiin yoo madaalamu,\', \'d\', \'Keeyyatichi hima goolabaa (concluding sentence) bakka sirrii fi yaadicha xumuru irratti qabaachuu isaa agarsiisa.\', \'multiple_choice\', 1),
(2005, 11, 203, \'Wole Soyinkaan digirii doktorummaa isaa yunivarsiitii kamii fudhate?\', \'b\', \'Wole Soyinkaan digirii isaa Yunivarsiitii Leed (University of Leeds) irraa fudhate.\', \'multiple_choice\', 1),
(2006, 11, 203, \'Sababni Wole Soyinkaa itti hidhameef maal?\', \'c\', \'Yeroo waraana siviilii Naayijeeriyaa nagaa buusuuf yaalii waan taasiseef mootummaan isa hidhe.\', \'multiple_choice\', 1),
(2007, 11, 203, \'Wole Soyinkaan yeroo ammamiiif hidhame?\', \'d\', \'Wole Soyinkaan waggoota lamaaf (1967–1969) mana hidhaa ture.\', \'multiple_choice\', 1),
(2008, 11, 203, \'Dubbisa kanarraa wanti guddaan barattu maal?\', \'d\', \'Dubbisichi dhugaa fi qajeelfama jireenyaaf dhaabbachuu fi biyya ofii jaallachuu barsiisa.\', \'multiple_choice\', 1),
(2009, 11, 203, \'Kitaabonni Wole Soyinkaa kan akkamii turan?\', \'d\', \'Wole Soyinkaan hojiiwwan ogbarruu (Literature) kan akka diraamaa, asoosamaa fi walalootiin beekama.\', \'multiple_choice\', 1),
(2010, 11, 203, \'Wole Soyinkaan kan hidhame yoom?\', \'c\', \'Erga doktorummaa isaa fudhatee fi hojii ogbarruu keessatti hirmaachuu eegalee booda hidhame.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (question_options table)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q1
(2001, \'a\', \'Ariifachuun waa dagachuuf sababa ta’uu akka danda’u\', 1), (2001, \'b\', \'Ariifachuun dafanii gahuuf gaarii akka ta’e\', 0), (2001, \'c\', \'Ariifachuun human milkaa’inaa akka ta’e\', 0), (2001, \'d\', \'Ariifachuun human guddaa nama baasisuu akka danda’u\', 0),
-- Q2
(2002, \'a\', \'Keeyyata seenessaa\', 0), (2002, \'b\', \'Keeyyata ibsaa\', 1), (2002, \'c\', \'Keeyyata amansiisaa\', 0), (2002, \'d\', \'Keeyyata addeessaa\', 0),
-- Q3
(2003, \'a\', \'Keeyyatichi osoo hin goolabamiin hafe\', 0), (2003, \'b\', \'Keeyyatichi qunnama namootaarraa qindeeffame\', 0), (2003, \'c\', \'Keeyyatichi walqabsiiftuu heedduutti dhimma baheera\', 0), (2003, \'d\', \'Ergaan keeyyatichaa akkataa milkaa’inaa agrsiisa\', 1),
-- Q4
(2004, \'a\', \'Keeyyatichi hima goolabaa ofirraa hinqabu\', 0), (2004, \'b\', \'Hima ijootu akka hima goolabaatti tajaajile\', 0), (2004, \'c\', \'Himni goolabaa yaadicha banaa dhiise\', 0), (2004, \'d\', \'Keeyyatichi hima goolabaa bakka sirrii qubachiise\', 1),
-- Q5
(2005, \'a\', \'Yale\', 0), (2005, \'b\', \'Leed\', 1), (2005, \'c\', \'Kembriij\', 0), (2005, \'d\', \'Sheffield\', 0),
-- Q6
(2006, \'a\', \'Ummata mootummaarratti waan kakaaseef\', 0), (2006, \'b\', \'Finciltoota mootummaaf odeeffannoo waan kenneef\', 0), (2006, \'c\', \'Waraanni dhaabbatee nagaan akka bu’u waan jedheef\', 1), (2006, \'d\', \'Yunivarsiitiiwwan biyya alaa deddeemuu waan baay’iseef\', 0),
-- Q7
(2007, \'a\', \'Waggaa tokkoof ji’a kudhan\', 0), (2007, \'b\', \'Waggoota 20\', 0), (2007, \'c\', \'Waggoota 22\', 0), (2007, \'d\', \'Waggoota lama\', 1),
-- Q8
(2008, \'a\', \'Afrikaadhaf dhimmi ogbarruufi manneen tiyaatiraa kan qananii akka ta’an\', 0), (2008, \'b\', \'Dhaabbilee garagaraa keessa hojjechuun dinagdeen ofcimsuu\', 0), (2008, \'c\', \'Abbootiin irree biyyoota Afrikaa yoo nama dhiibdee jalaa baqachuu\', 0), (2008, \'d\', \'Dhugaaf jiraachuufi biyya ofii jaalachuu\', 1),
-- Q9
(2009, \'a\', \'Kan seenaa\', 0), (2009, \'b\', \'Kan dinagdee\', 0), (2009, \'c\', \'Kan siyaasaa\', 0), (2009, \'d\', \'Kan ogbarruu\', 1),
-- Q10
(2010, \'a\', \'Osoo piroofeesera hinta’in dura\', 0), (2010, \'b\', \'Yeroo barataa yunivarsiitii ture\', 0), (2010, \'c\', \'Erga doktorummaa isaa fudhatee booda\', 1), (2010, \'d\', \'Dargaggeessa waggaa 20 ta’ee\', 0);

COMMIT;


START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS (questions table)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(2011, 11, 203, \'Wolee Soyinkaan Afaan isaa dhiisee afaan Ingliiziin maaliif barreessaa ture?\', \'a\', \'Soyinkaan ergaa isaa dubbistoota addunyaa mara biraan gahuuf afaan Ingliizii fayyadame.\', \'multiple_choice\', 1),
(2012, 11, 204, \'Gochimoota armaan gadii keessaa galumsa himaa keessatti yoo hintaane, kan dhaabbiitti hiikuuf nama rakkisu kami?\', \'d\', \'Jechi "Harma" jedhu akka galumsa isaatti hiika adda addaa qabaachuu danda\'\'uun (ambiguity) hiika dhaabbataa akka hin qabaanne taasisa.\', \'multiple_choice\', 1),
(2013, 11, 205, \'Waraana waliin waliinii Itoophiyaa keessatti gaggeeffamaa jiruufi miidhaa inni geessisaa jiru gabaasuun akaakuu oduu kam jalatti ramadda?\', \'a\', \'Oduun waraanaa fi miidhaa isaa gabaasu "Oduu Cimaa" (Hard News) jedhamuun beekama.\', \'multiple_choice\', 1),
(2014, 11, 206, \'Himoota armaan gadii keessaa himni tajaajila bu’uureffate kami?\', \'b\', \'Himni "Leensaa, balbala cufi" jedhu tajaajila ajajaa (imperative) irratti hundaa\'\'eera.\', \'multiple_choice\', 1),
(2015, 11, 207, \'Ati osoo ogeessa hariiroo hawaasaa taatee gaaga’amani dhaabbata sana irratti osoo hin muudatin dura maal raawwachuutu sirraa eegama?\', \'a\', \'Hojiin PR inni guddaan rakkoo dhufuu danda\'\'u duraan dursee tilmaamuun akka inni hin uumamne ittisuudha.\', \'multiple_choice\', 1),
(2016, 11, 208, \'Hima "Biliseen qormaata dabarte" jedhu keessatti dhamjechi hennaa agarsiiftu kami?\', \'b\', \'Dhumtii "-te" jedhu gochi sun yeroo darbe keessatti raawwatamuu isaa (past tense) agarsiisa.\', \'multiple_choice\', 1),
(2017, 11, 209, \'Namoota kana jidduutti gosti walquunnamtii gufuu itti ta’e maal?\', \'c\', \'Garaagarummaan hiika jechootaa ("quufe" vs "nan nyadanyada") aadaa fi naannoo irraa kan ka\'\'e gufuu walqunnamtii uume.\', \'multiple_choice\', 1),
(2018, 11, 210, \'Gosoota diraamaa armaan gadii keessaa yeroo gabaabatti hawaasa hedduu bira gahuu kan danda’u kami?\', \'d\', \'Raadiyoon baadiyyaa fi magaalaa keessatti salphaatti waan argamuuf, diraamaan raadiyoo hawaasa bal\'\'aa bira dafee gaha.\', \'multiple_choice\', 1),
(2019, 11, 211, \'Jaargocha (Plot) ilaalchisee yaanni sirrii hintaane kami?\', \'a\', \'Jaargochi seenaa raawwate qofa tartiiba yeroon dhiyeessuu osoo hin taane, sababaa fi bu\'\'aa (cause and effect) irratti xiyyeeffata.\', \'multiple_choice\', 1),
(2020, 11, 212, \'Walaloon "Jirraa jirtuu..." jedhu bo’oo (lines) meeqa qaba?\', \'a\', \'Walaloon dhiyaate kun sararoota ykn bo\'\'oowwan afur (4) of keessaa qaba.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (question_options table)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q11
(2011, \'a\', \'Dubbistoota addunyaa bira qaqqabuuf\', 1), (2011, \'b\', \'Biyyi Ingiliizii hanga doktorummaatti waan isaa barsiifteef\', 0), (2011, \'c\', \'Aangoo waan dhoowwataniif\', 0), (2011, \'d\', \'Hanqina dandeettii afaan Afrikaa waan qabuuf\', 0),
-- Q12
(2012, \'a\', \'Hodhe\', 0), (2012, \'b\', \'Deeme\', 0), (2012, \'c\', \'Rafe\', 0), (2012, \'d\', \'Harma\', 1),
-- Q13
(2013, \'a\', \'Oduu cimaa\', 1), (2013, \'b\', \'Oduu cimaafi salphaa ta’uu danda’a\', 0), (2013, \'c\', \'Ulaagaa oduu hin guutu\', 0), (2013, \'d\', \'Oduu salphaa\', 0),
-- Q14
(2014, \'a\', \'Aduun dhiite\', 0), (2014, \'b\', \'Leensaa, balbala cufi\', 1), (2014, \'c\', \'Waan bishaan dheeboteef, waraabbachuu deeme\', 0), (2014, \'d\', \'Boonsaan dhufee deebi’e\', 0),
-- Q15
(2015, \'a\', \'Rakkoowwan sababa gaaga’amichaan wal qabatanii gara fulduraa mudatan hambisuudhaaf carraaquu\', 1), (2015, \'b\', \'Walitti dhufeenya sirriifi gaarii ta’e miidiyaa wajjiin uumuu\', 0), (2015, \'c\', \'Qaama mootummaafi dhaabbilee biroo iddoo gaaga’amni itti muudate sanatti affeeruu\', 0), (2015, \'d\', \'Gaaga’ama mudateef miidiyaaleef odeeffannoo kennuuf\', 0),
-- Q16
(2016, \'a\', \'-t-\', 0), (2016, \'b\', \'-te\', 1), (2016, \'c\', \'dabar-\', 0), (2016, \'d\', \'-e\', 0),
-- Q17
(2017, \'a\', \'Haalaan caqasuu dhabuu\', 0), (2017, \'b\', \'Garaagarummaa afaanii\', 0), (2017, \'c\', \'Garaagarummaa aadaa\', 1), (2017, \'d\', \'Dhiibbaa miira namootaa\', 0),
-- Q18
(2018, \'a\', \'Diraamaa manaan alaa\', 0), (2018, \'b\', \'Diraamaa televijiinii\', 0), (2018, \'c\', \'Diraamaa waltajjii\', 0), (2018, \'d\', \'Diraamaa raadiyoo\', 1),
-- Q19
(2019, \'a\', \'Seenaa raawwate qofa walduraa duubaan kan dhiyeessudha\', 1), (2019, \'b\', \'Gochaalee walduraa duuba seenaatiin seeneffamudha\', 0), (2019, \'c\', \'Seenaa inni ijoon akka guddataa deemu godha\', 0), (2019, \'d\', \'Akka lafee dugdaa asoosamaatti ilaallama\', 0),
-- Q20
(2020, \'a\', \'Afur\', 1), (2020, \'b\', \'Shan\', 0), (2020, \'c\', \'Lama\', 0), (2020, \'d\', \'Sadi\', 0);

COMMIT;


START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS (questions table)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(2021, 11, 213, \'Adeemsa hiika bal’isuu kan agarsiisu kami?\', \'c\', \'Hiika bal\'\'isuun (semantic features) jecha tokko amaloota isaa (+) fi (-) fayyadamuun fageessanii hiikuudha.\', \'multiple_choice\', 1),
(2022, 11, 214, \'Fufii –oota jedhu maxxanfachuu/fufachuurratti kanneen eeraman irraa jijjiirama agarsiisuun kan fufatu,\', \'c\', \'Jechoota akka "Biyya" dhumti isaanii sagalee laafaa qabaniif, fufiin "-oota" yoo itti dabalame "Biyyoota" ta\'\'uun jijjiirama sagalee agarsiisa.\', \'multiple_choice\', 1),
(2023, 11, 215, \'Ati osoo gaazexeessaa taatee qajeelfamoota afgaaffii milka’aawaa gaggeessuuf filannoowwan armaan gadii keessaa isa kam hojiirra oolchita?\', \'c\', \'Afgaaffiin milkaa\'\'aan qophii duraa, gaaffilee sirriifi yaadannoo qabachuu irratti hundaa\'\'a.\', \'multiple_choice\', 1),
(2024, 11, 216, \'Kanneen armaan gadii keessaa iddattoo baayyee kan hingargaaramne kami?\', \'d\', \'Gaaffiin waa\'\'ee dubbi keessoo Ameerikaa bal\'\'inaan odeeffannoo madda garaagaraa irraa sassaabuu gaafata malee iddattoo (sampling) muraasa irratti hin hunda\'\'u.\', \'multiple_choice\', 1),
(2025, 11, 217, \'Qorannoo ilaalchisee kan soba ta’e kami?\', \'b\', \'Qorannoon adeemsa saayinsaawaa waan ta\'\'eef, argannoon tokko qorannoo biraatiin fashala\'\'uu ykn fooyya\'\'uu danda\'\'a.\', \'multiple_choice\', 1),
(2026, 11, 218, \'Kanneen armaan gadii keessaa faayidaa qorannoo hariiroo hawaasaa kan hintaane kami?\', \'d\', \'Hojiin PR fedhii dhaabbatichaa qofa guutuu osoo hin taane, fedhii hawaasaafi dhaabbatichaa walitti fiduudha.\', \'multiple_choice\', 1),
(2027, 11, 219, \'Afwalaloon "Maaliif hin falmannee..." jedhu faayidaa walaloo kamii itti oolu danda’a?\', \'b\', \'Walaloon kun seenaa fi gootummaa gootota Oromoo waan kaasuuf eenyummaa fi sabboonummaa cimsachuuf gargaara.\', \'multiple_choice\', 1),
(2028, 11, 220, \'Tooftaawwan dhiyeessa walaloo keessaa waloon sababoota adda addaatiif duraa duuba jechootaa waljala dabarsuun unka addaa uumee itti fayyadamuu isaa kan agarsiisu kami?\', \'a\', \'Garagalchoon (Inversion) unka idilee himaa (S-O-V) jijjiiruun miira walaloo cimsuuf tajaajila.\', \'multiple_choice\', 1),
(2029, 11, 221, \'Gochimni dhufeera jedhu, jechoota dhufeefi jira jedhan irraa tolfame. Tooftaa kana keessatti adeemsi walbaqannaa (dissimilation) hojiirra oole kami?\', \'c\', \'Jechoota lamaan walitti fiduun sagalee (dhamsega) tokko maqsuun ykn jijjiiruun "dhufeera" uumuun adeemsa dhamsega haquuti.\', \'multiple_choice\', 1),
(2030, 11, 222, \'Obboo Badhaasoon gabaa bahee erga sangaa gurguratee booda mana xaasaan balbala irratti gadigaragaltee fannifamte tokko seene. Walqunnamtii kana keessatti toorri (chaanaliin) kami?\', \'d\', \'Mallattoon "Xaasaa balbala irratti fannifamte" sun akka chaanaaliitti odeeffannoo "bakka farsoo" ta\'\'uu isaa dabarsiti.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (question_options table)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q21
(2021, \'a\', \'Muka: jirma, damee, baala\', 0), (2021, \'b\', \'Leenca:bineensa bosonaa, jabaa\', 0), (2021, \'c\', \'Obboleessa: + dargaggeessa, +nama, -durba\', 1), (2021, \'d\', \'Kophee: kan dhiiraa, kan dubartii\', 0),
-- Q22
(2022, \'a\', \'Saree\', 0), (2022, \'b\', \'Harree\', 0), (2022, \'c\', \'Biyya\', 1), (2022, \'d\', \'Barsiisaa\', 0),
-- Q23
(2023, \'a\', \'Akkan gabaasaa ta’e ofibsuu nan barbaachisu\', 0), (2023, \'b\', \'Gaaffilee yeroon gaafaadhu akka qorataa fakkeesseen gaafadha\', 0), (2023, \'c\', \'Gaaffii qopheessuufi yaadannoo qabachuutu narraa eegama\', 1), (2023, \'d\', \'Gaaffilee sassalphoo gonkuma hin gaafadhu\', 0),
-- Q24
(2024, \'a\', \'Namoota walitti bu’iinsaan naannoo isaanirraa buqqa’anii gargaarsa barbaadan\', 0), (2024, \'b\', \'Qotee bultoonni sanyii filatamaa fayyadaman maal fakkaata?\', 0), (2024, \'c\', \'Dubartoota biyya Arabaa deemanii miidhaan qaamaa irra gahe\', 0), (2024, \'d\', \'Amerikaan dhimma keessoo biyyoota hedduu keessa maaliif seenti?\', 1),
-- Q25
(2025, \'a\', \'Beekumsi haaraa tokko kan ittiin argamuudha\', 0), (2025, \'b\', \'Argannoon tokko kan biraatiin fashalaa’aa deemuu hinqabu\', 1), (2025, \'c\', \'Ragaa walitti qabachuu, qindeessuufi madaaluu gaafata\', 0), (2025, \'d\', \'Adeemsa saayinsaawaa rakkoon tokko ittiin furamuudha\', 0),
-- Q26
(2026, \'a\', \'Hoggansa keessatti amanamummaa cimsuuf\', 0), (2026, \'b\', \'Raawwii hojii hariiroo hawaasaa madaaluudhaaf\', 0), (2026, \'c\', \'Milkaa’ina madaalaa deemuuf\', 0), (2026, \'d\', \'Fedhii dhaabbatichaa qofa guutuuf\', 1),
-- Q27
(2027, \'a\', \'Galmee agarsiiftuu seenaati\', 0), (2027, \'b\', \'Ilaalcha eenyummaa/ sabboonummaa cimsa\', 1), (2027, \'c\', \'Ibsitu haala umamaati\', 0), (2027, \'d\', \'Duudhaa, safuufi sona hawaasni tokko qabu agarsiisa\', 0),
-- Q28
(2028, \'a\', \'Garagalchoo (Inversion)\', 1), (2028, \'b\', \'Jechoota Duriitti (classical words)\', 0), (2028, \'c\', \'Haquu (Omission)\', 0), (2028, \'d\', \'Xuqseena (Allusion)\', 0),
-- Q29
(2029, \'a\', \'Birsaga haquu\', 0), (2029, \'b\', \'Waljafuu\', 0), (2029, \'c\', \'Dhamsaga haquu\', 1), (2029, \'d\', \'Saaguu\', 0),
-- Q30
(2030, \'a\', \'Mana farsoo\', 0), (2030, \'b\', \'Sangaa\', 0), (2030, \'c\', \'Obboo Badhaasoo\', 0), (2030, \'d\', \'Xaasaa\', 1);

COMMIT;


START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS (questions table)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(2031, 11, 231, \'Bakkeen (position) namni tokko gita hawaasummaa keessatti qabu maal akka ta’e lugni nutti agarsiisu kan ___________ti\', \'b\', \'Lugni hawaasummaa (sociolect) garaagarummaa afaanii gita hawaasummaa, sadarkaa barnootaa fi qabeenya irratti hundaa’uun dhufu ibsa.\', \'multiple_choice\', 1),
(2032, 11, 232, \'Kanneen armaan gadii keessaa tokko piriinsiippiloota naamusa gaazexeessummaa miti\', \'d\', \'Beekamtii qabaachuun fedhii dhuunfaati malee naamusa ogummaa gaazexeessummaa (ethics) keessatti hin hammatamu.\', \'multiple_choice\', 1),
(2033, 11, 233, \'Qaacceessa ayyaaneeffannaa sirna Ateetee irratti nama qorannoo gaggeessuu barbaadu tokkoof malli iddattoo filatamaa ta’e kami?\', \'a\', \'Sirni Ateetee amantii fi aadaa muraasa qofa waan ta’eef, namoota beekumsa addaa qaban qofa (purposive sampling) filachuun barbaachisaadha.\', \'multiple_choice\', 1),
(2034, 11, 234, \'Jechi birsaga sadiirraa ijaarameefi birsagoonni sadeenuu cufaa ofirraa qaban kami?\', \'d\', \'Jechi "Wal-mor-man" birsaga sadii (Wal, mor, man) qaba; sadeenuu dubbatamaan (consonant) waan xumuramaniif cufaadha.\', \'multiple_choice\', 1),
(2035, 11, 235, \'Ogeessi hariiroo hawaasaa tokko beekumsa qabuun hawaasa tajaajiluuf maaltu irraa eeggama?\', \'d\', \'Ogeessi PR kamiyyuu barnoota ogummaa fi naamusa (ethics) hojichaaf barbaachisu qabaachuu qaba.\', \'multiple_choice\', 1),
(2036, 11, 236, \'Faayidaa yoomessa asoosamaa dheeraa kan hintaane kami?\', \'d\', \'Yoomessi (setting) amala namfakkii fi dhugoomuun asoosamaa cimsa malee, waldiddaa (conflict) baay’isuun faayidaa isaa ijoo miti.\', \'multiple_choice\', 1),
(2037, 11, 237, \'Ati akka barataa ogbarruutti qooddattoota asoosama tokkoo irratti xiinxala gadi fageenyaa gaggeessuuf osoo kaatee qabxiilee armaan gaditti dhiyaatan keessaa hojii kanaaf kan si hingargaarre kami?\', \'b\', \'Xiinxala namfakkii keessatti waan namfakkiin biraa jedhu qofa fudhachuun ragaa guutuu hin ta’u; amala isaa gochaan madaaluutu filatama.\', \'multiple_choice\', 1),
(2038, 11, 238, \'Akaakuuwwan gaazexeessummaa misoomaa ilaalchisee kan adda ta’e kami?\', \'a\', \'Gaazexeessummaa misoomaa keessatti milkaa’ina qofa osoo hin taane, gufuuwwan misoomaas ni gabaafamu.\', \'multiple_choice\', 1),
(2039, 11, 239, \'Asoosama kana keessatti akaakuun waldiddaa muul’atu kami?\', \'b\', \'Namni asoosama keessatti ofii isaa gaaffii of gaafatu ("maal na fayyada?") waldiddaa sammuu (internal conflict) agarsiisa.\', \'multiple_choice\', 1),
(2040, 11, 240, \'Keeyyata barreessuu keessatti barreessaan muuxannoo hinqabne hima ijoo bakka kam yoo qubachiise irracaalaatti gaarii ta’a?\', \'a\', \'Barreessaan muuxannoo hin qabne hima ijoo jalqaba irratti yoo kaa’e yaada isaa qindeessuuf salphaa ta’aaf.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (question_options table)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q31
(2031, \'a\', \'Dhimmaa\', 0), (2031, \'b\', \'Hawaasummaa\', 1), (2031, \'c\', \'Biyyaaleessummaa\', 0), (2031, \'d\', \'Naannummaa\', 0),
-- Q32
(2032, \'a\', \'Madaalummaa\', 0), (2032, \'b\', \'Sirrummaa Haqummaafi\', 0), (2032, \'c\', \'Dhugaa barbaaduufi gabaasuu\', 0), (2032, \'d\', \'Beekamtii qabaachuun\', 1),
-- Q33
(2033, \'a\', \'Iddatteessuu miticarraa akkaayyoo\', 1), (2033, \'b\', \'Iddatteessuu carraa salphaa\', 0), (2033, \'c\', \'Iddatteessuu carraa sirna qabeessaa\', 0), (2033, \'d\', \'Iddatteessuu carraa ramaddii\', 0),
-- Q34
(2034, \'a\', \'Kormammuu\', 0), (2034, \'b\', \'Birbirsa\', 0), (2034, \'c\', \'Waddeessa\', 0), (2034, \'d\', \'Walmorman\', 1),
-- Q35
(2035, \'a\', \'Qabeenya guddaa qabaachuu qaba\', 0), (2035, \'b\', \'Abbootii aangoo waliin hariiroo cimaa qabaachuu qaba\', 0), (2035, \'c\', \'Mootummaa waliin hariiroo cimaa qabaachuu qaba\', 0), (2035, \'d\', \'Barnoota gahaafi naamusa ogummicha irraa egamu qabaachuu qaba\', 1),
-- Q36
(2036, \'a\', \'Amala namfakkii mul’isa\', 0), (2036, \'b\', \'Seenaa dhiyaatu sanatti caasaa hora\', 0), (2036, \'c\', \'Dhugoomuun akka horatu gargaara\', 0), (2036, \'d\', \'Waldiddaa baay’isa\', 1),
-- Q37
(2037, \'a\', \'Odeeffannoo waa’ee eenyummaa qooddattootaa\', 0), (2037, \'b\', \'Waan qooddattoonni biraa jedhan qofa fudhachuu\', 1), (2037, \'c\', \'Amala ta’anii fi akkaataa dubbii isaanii\', 0), (2037, \'d\', \'Adeemsaafi sadarkaalee qooddattoonni hordofan\', 0),
-- Q38
(2038, \'a\', \'Milkaa’ina gaariifi adeemsa milkaa’inaa qofatu gabaafama\', 1), (2038, \'b\', \'Odeeffannoo mootummarraa gara hawaasaa dabarsa\', 0), (2038, \'c\', \'Gochaawwan adeemsa guddinaa danqan ni gabaafamu\', 0), (2038, \'d\', \'Jaataniin misooma biyyaa deeggaramee gabaafama\', 0),
-- Q39
(2039, \'a\', \'Waldiddaa namfakkiifi namfakkii\', 0), (2039, \'b\', \'Waldiddaa namaafi sammuu isaa\', 1), (2039, \'c\', \'Waldiddaa namfakkiifi hawaasaa\', 0), (2039, \'d\', \'Waldiddaa namaafi uumama\', 0),
-- Q40
(2040, \'a\', \'Jalqaba keeyyatichaarratti\', 1), (2040, \'b\', \'Xumura keeyyataarratti\', 0), (2040, \'c\', \'Jalqabaafi xumura keeyyataarratti\', 0), (2040, \'d\', \'Gidduu keeyyataarratti\', 0);

COMMIT;


START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS (questions table)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(2041, 11, 241, \'“Ifa” jedhee “dukkana” yoo jedhe, gosti faallaa hiikaa uumame kami?\', \'b\', \'“Ifa” fi “Dukkana” faallaa qaraa (binary/complementary antonyms) dha; tokko yoo jirre inni kaan hin jiru.\', \'multiple_choice\', 1),
(2042, 11, 242, \'Biyyoota armaan gadii keessaa modeelii afaan karoorsuu kanoonikaal kan mijataa hintaaneef kami?\', \'a\', \'Itiyoophiyaan biyya afaan hedduu (multilingual) waan taateef, modeelii kanoonikaal (biya tokko afaan tokko) ishee hin hordofne.\', \'multiple_choice\', 1),
(2043, 11, 243, \'Qoqqooddii xiinhiikaa keessatti, walitti dhufeenya jechootaafi haala keessatti jechoota sana gargaaramne kan ilaallatu?\', \'c\', \'Xiinhiika hawaasummaa (Social meaning) haala hawaasummaa jechi tokko itti dhimma bahamu irratti hunda’a.\', \'multiple_choice\', 1),
(2044, 11, 244, \'Jechoota Afaan Oromoo armaan gadii keessaa jechi mala yaasaatiin uumame kami?\', \'b\', \'Jechi "Bal’ina" jedhu hundee "Bal’aa" jedhurraa dabalata (suffix) "-ina" fayyadamuun mala yaasaan uumame.\', \'multiple_choice\', 1),
(2045, 11, 245, \'Komunikeeshinii afaanii ilaalchisee kan soba ta’e kami?\', \'b\', \'Komunikeeshiniin miti-afaanii (non-verbal) komunikeeshinii afaanii waliin makamee gargaaruun dhorkaa osoo hin taane, baay’ee barbaachisaadha.\', \'multiple_choice\', 1),
(2046, 11, 246, \'Garee jechootaa Afaan Oromoo irratti hundaa’uun himni dhugaa ta’e kami?\', \'a\', \'Afaan Oromoo keessatti maqaan (noun) tajaajila maqibsaa (adjective) biqilsuun tajaajiluu ni danda’a.\', \'multiple_choice\', 1),
(2047, 11, 247, \'Moodeelota hariiroo hawaasaa keessaa dhaabbataafi hawaasa gidduutti walhubannoon waliinii akka jiraatu gochuudhaaf kan gargaaru kam?\', \'a\', \'Modeelli walgitaa kal-lamee (Two-way symmetrical model) dhaabbataa fi hawaasa gidduutti maree fi walhubannoo uuma.\', \'multiple_choice\', 1),
(2048, 11, 248, \'“Haacaaluu Hundeessaa goota namaa ture.” Hima kana keessatti gosti gaalee gurraacheffame (goota namaa) maali?\', \'b\', \'“Goota namaa” gaalee maqaa (Noun Phrase) dha, sababni isaas mataan gaalichaa "Goota" (maqaa) waan ta’eef.\', \'multiple_choice\', 1),
(2049, 11, 249, \'Itiyoophiyaan gama dinagdeefi siyaasaan biyyoota biroo wajjin salphaatti walbaruufi qaroomina saayinsiifi teknooloojii waljijjiruuf Afaan Ingilizii akka afaan hojii biyyaatti osoo fudhatte ayidooloojiin kuni maal jedhama?\', \'d\', \'Addunyummaa (Internationalism) ilaalcha afaan addunyaa irratti beekamtii qabu tokko dhimma dorgommii fi teknooloojiitiif fayyadamuu deeggarudha.\', \'multiple_choice\', 1),
(2050, 11, 250, \'Afwalaloon armaan olitti kenname kuni haalawwan dubbii keessatti isaa kam jalatti ramadama?\', \'a\', \'Afwalaloon kun "Wanteessuu/Hasaasee" (Allusion) jalatti ramadama, sababni isaas seenaa fi namoota beekamoo (Haacaaluu, Abeebe Tufaa) waamaa waan jiruuf.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (question_options table)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q41
(2041, \'a\', \'Faallaa waliin deemaa\', 0), (2041, \'b\', \'Faallaa qaraa\', 1), (2041, \'c\', \'Faallaa sadarkeessaa\', 0), (2041, \'d\', \'Faallaa hirkataa\', 0),
-- Q42
(2042, \'a\', \'Itiyoophiyaa\', 1), (2042, \'b\', \'Somaaliyaa\', 0), (2042, \'c\', \'Chaadii\', 0), (2042, \'d\', \'Faransaay\', 0),
-- Q43
(2043, \'a\', \'Xiinhiika wixinee\', 0), (2043, \'b\', \'Xiinhiika mijatiinsa agarsiistuu\', 0), (2043, \'c\', \'Xiinhiika hawaasummaa\', 1), (2043, \'d\', \'Xiinhiika akkeessuu\', 0),
-- Q44
(2044, \'a\', \'Awwaaldiigeessa\', 0), (2044, \'b\', \'Bal’ina\', 1), (2044, \'c\', \'Kukkutuu\', 0), (2044, \'d\', \'Xiinjecha\', 0),
-- Q45
(2045, \'a\', \'Jireenya, saala, ogummaa fi umriidhan garaagarummaan mul’achuu danda’a\', 0), (2045, \'b\', \'Komunikeeshinii miti-afaanii itti makanii gargaaramuun dhorkaadha\', 1), (2045, \'c\', \'Sagaleelee dubbii qindeessuun fayyadama\', 0), (2045, \'d\', \'Garaagarummaan afaanota keessatti mul’atu hubannoo namootaa daangessuu danda’a\', 0),
-- Q46
(2046, \'a\', \'Maqaan akka maqibsaatti tajaajiluu nidanda’a\', 1), (2046, \'b\', \'Durduubeewwan jechoota qabiyyee jalatti ramadamu\', 0), (2046, \'c\', \'Gochimni akkaataa gochi tokko itti raawwate ibsa\', 0), (2046, \'d\', \'Maqibsi gochima yoo ibsu gochimni maqaa ibsa\', 0),
-- Q47
(2047, \'a\', \'Moodeela walgitaa kal-lamee\', 1), (2047, \'b\', \'Moodeela miti-walgitaa kal-lamee\', 0), (2047, \'c\', \'Moodeela odeeffannoo hawaasaa\', 0), (2047, \'d\', \'Moodeela beeksisuu\', 0),
-- Q48
(2048, \'a\', \'Gaalee durduubee\', 0), (2048, \'b\', \'Gaalee maqaa\', 1), (2048, \'c\', \'Gaalee gochimaa\', 0), (2048, \'d\', \'Gaalee maqibsii\', 0),
-- Q49
(2049, \'a\', \'Danoomina\', 0), (2049, \'b\', \'Vernakulaarayizeeshinii\', 0), (2049, \'c\', \'Naashinaliziimii\', 0), (2049, \'d\', \'Addunyummaa\', 1),
-- Q50
(2050, \'a\', \'Wanteessuu/Hasaasee\', 1), (2050, \'b\', \'Miti hee/Sobdhugaa\', 0), (2050, \'c\', \'Bakkasaa\', 0), (2050, \'d\', \'Habalaka\', 0);

COMMIT;



START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS (questions table)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(2051, 11, 251, \'Afgaaffii ilaalchisee kan soba ta’e kami?\', \'d\', \'Afgaaffiin (Interview) yeroo baay’ee qophii fi gaggeessuuf yeroo dheeraa fudhata; "yeroo gabaabaa fudhata" kan jedhu dogoggora.\', \'multiple_choice\', 1),
(2052, 11, 252, \'Akaakuuwwan namfakkii keessaa jalqabaa hanga dhuma seeneffama tokkootti kan deemuufi irra caalaa ergaa seeneffama tokkoo qabatee kan deemu kami?\', \'d\', \'Namfakkii guddaa (Major/Protagonist) seeneffama keessatti shoora olaanaa qaba akkasumas jalqabaa hanga dhumatti jira.\', \'multiple_choice\', 1),
(2053, 11, 253, \'Hiika xiinxaluu keessatti xiyyeeffannoon isaa inni guddaan haasaa kan ta’e,\', \'d\', \'Xiinhaala/qordubbii (Pragmatics/Discourse context) hiika jechootaa haala haasaa keessatti xiinxala.\', \'multiple_choice\', 1),
(2054, 11, 254, \'Bakse jedhee baske yoo jedhe, adeemsi dhamsageessuu gaggeeffame kami?\', \'b\', \'Waljafuu (Metathesis) jechuun sagaleen lama bakka wal jijjiiruu dha (k-s -> s-k).\', \'multiple_choice\', 1),
(2055, 11, 255, \'Kanneen armaan gadii keessaa kan dhamjecha lama ofkeessaa qabu kami?\', \'c\', \'“Jabbilee” dhamjecha lama qaba: “Jabbi” (hundee) + “-lee” (baay’ina).\', \'multiple_choice\', 1),
(2056, 11, 256, \'Hojii Hariiroo hawaasaa ilaalchisee yaanni dogoggora qabu kami?\', \'d\', \'Hariiroon hawaasaa (PR) qunnamtii kal-lamee (two-way) dha; "kal-tokkee" (one-way) ta’uun isaa dogoggora.\', \'multiple_choice\', 1),
(2057, 11, 257, \'Kanneen armaan gadii keessaa mala iddeessuun hiika kan gonfachiisu kami?\', \'a\', \'“Intala mudhii sonsaa” mala iddeessuu (Metaphor) dha; "akka" malee mudhii intalaa fi sonsaa walitti dhufeenyaan ibsa.\', \'multiple_choice\', 1),
(2058, 11, 258, \'“Dhugaan suuta tiratti” Hima kana keessatti gochibsi gurraacheffame (suuta),\', \'d\', \'“Suuta” gochibsa haalaa (Adverb of Manner) dha; gochi sun (tirachuu) akkamitti akka raawwatame ibsa.\', \'multiple_choice\', 1),
(2059, 11, 259, \'Caacculee walaloo keessaa sararoonni bo’oo walaloo tokkoo yookan buufataa walqixa dheerachuu akkasumas, yeroon sararoota sana dubbisuuf fudhatu walqixa ta’uufi baay’inni birsagoota bo’oowwanii walmadaaluu isaanii kan agarsiisu kami?\', \'c\', \'Safara (Meter) jechuun wal-madaaluu birsagootaa fi dheerina sarara walaloo agarsiisa.\', \'multiple_choice\', 1),
(2060, 11, 260, \'Diraamaan tokko waltajjiirratti jamaaf akka dhiyaatu meeshaaleefi maallaqa barbaachisu hundumaa kan guutu eenyu?\', \'b\', \'Qopheessaa (Producer) nama bajataa fi meeshaalee diraamaa tokkoof barbaachisu dhiyeessudha.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (question_options table)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q51
(2051, \'a\', \'Odeeffannoo sirritti argamsiisuu danda’a\', 0), (2051, \'b\', \'Odeeffannoo kan kennu bilisa ta’ee hirmaachuu dhiisuu danda’a\', 0), (2051, \'c\', \'Dandeettii dubbisuu hin gaafatu\', 0), (2051, \'d\', \'Yeroo gabaabaa fudhata\', 1),
-- Q52
(2052, \'a\', \'Namfakkii joonja’aa\', 0), (2052, \'b\', \'Namfakkii raatuu\', 0), (2052, \'c\', \'Namfakkii xixiqqoo\', 0), (2052, \'d\', \'Namfakkii guddaa\', 1),
-- Q53
(2053, \'a\', \'Xiinhiika\', 0), (2053, \'b\', \'Xiinhimaa\', 0), (2053, \'c\', \'Xiinjecha\', 0), (2053, \'d\', \'Xiinhaala/qordubbii\', 1),
-- Q54
(2054, \'a\', \'Saaguu\', 0), (2054, \'b\', \'Waljafuu\', 1), (2054, \'c\', \'Haquu\', 0), (2054, \'d\', \'Birduma\', 0),
-- Q55
(2055, \'a\', \'Haamilee\', 0), (2055, \'b\', \'Shan\', 0), (2055, \'c\', \'Jabbilee\', 1), (2055, \'d\', \'Sagalee\', 0),
-- Q56
(2056, \'a\', \'Hojii akka tasaatti yeruma sana raawwatamee xumuramee miti\', 0), (2056, \'b\', \'Hojii itti karoorfameefi itti fuufiinsaan raawwatamuudha\', 0), (2056, \'c\', \'Galma gahiinsa kaayyoo dhaabbata tookkootiif hojiilee hojjataman\', 0), (2056, \'d\', \'Hojii qunnamtiin odeeffannoo isaa kal-tokkee ta’eedha\', 1),
-- Q57
(2057, \'a\', \'Intala mudhii sonsaa\', 1), (2057, \'b\', \'Intala akka leemmanaa\', 0), (2057, \'c\', \'Intala abbaa fakkaattu\', 0), (2057, \'d\', \'Intala sinboo qabdu\', 0),
-- Q58
(2058, \'a\', \'Gochibsa suutaa\', 0), (2058, \'b\', \'Gochibsa bakkaa\', 0), (2058, \'c\', \'Gochibsa yeroo\', 0), (2058, \'d\', \'Gochibsa haalaa\', 1),
-- Q59
(2059, \'a\', \'Marmaartuu (Refrain)\', 0), (2059, \'b\', \'Suura (Image)\', 0), (2059, \'c\', \'Safara (Meter)\', 1), (2059, \'d\', \'Dhiikkisa (Rhythm)\', 0),
-- Q60
(2060, \'a\', \'Ogeessaa suursagalee\', 0), (2060, \'b\', \'Qopheessaa (proodusera)\', 1), (2060, \'c\', \'Daayireektara\', 0), (2060, \'d\', \'Barreessaa\', 0);

COMMIT;
START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS (questions table)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(2061, 11, 261, \'Kanneen dhiyaatan keessaa amala sagalee /m/ kan agarsiisu kami?\', \'a\', \'Sagaleen /m/ "Hidh-lamee" (bilabial), "funyee" (nasal), fi "qooga qabeessa" (voiced) dha.\', \'multiple_choice\', 1),
(2062, 11, 262, \'Gaazexeessaan tokko osoo afgaaffii hineegalin dura dhimmoota raawwachuu qabu jalatti kan hinramadamne kami?\', \'d\', \'Osoo afgaaffii hin jalqabin dura eenyummaa ofii beeksisuun qophii duraa osoo hin taane, jalqaba haasaa irratti kan raawwatamuudha.\', \'multiple_choice\', 1),
(2063, 11, 263, \'Ati osoo gaazexeessaa taatee seenaaa, hojiifi akkaataa jireenya goota Oromoo tokkoo barreessuu yoo barbaadde akaakuu afgaaffii kam fayyadamta?\', \'b\', \'Seenaa fi jireenya nama tokkoo qofaaf "Afgaaffii dhuunfaa" (Individual Interview) tu filatama.\', \'multiple_choice\', 1),
(2064, 11, 264, \'Firsagaaf dhamsaga yoo jenne, firdhamjechaaf maal jenna?\', \'a\', \'Firsaga (Phonetics) dhamsaga (Phoneme) qorata; firdhamjechi (Morphology) immoo xiinjecha (Morpheme) qorata.\', \'multiple_choice\', 1),
(2065, 11, 265, \'Yeroo ammaa kana sababoota adda addaan kan ka’e gosti qorannoo baay’ee hojiirra oolaa hinjirre adda baasi\', \'d\', \'Qorannoon seenawaa (Historical Research) yeroo baay’ee ragaalee durii irratti xiyyeeffata; qorannoowwan birootti dorgomuun hojiirra ooluun isaa xiqqaadha.\', \'multiple_choice\', 1),
(2066, 11, 266, \'Afwalaloon kuni caacculeewwan walaloo (poetic devices/figures) armaan gaditti dhiyaatan keessaa isa kam bu’uureeffatee barreeffame?\\n"Ijaarii ijaarsisii kan nugusni jaalatu taabotaa\\nIrree naaf boraasisi morma tee jalaan natti dhaamotaa"\', \'b\', \'Sarara duraa irratti sagaleen "i" fi "j" deddeebi’ee jira; kuni "Deddeebbii Dubbifamaa Duraa" (Alliteration) dha.\', \'multiple_choice\', 1),
(2067, 11, 267, \'Adeemsa walqunnamtii keesstti hiika kan itti kennu eenyu?\', \'c\', \'Walqunnamtii keessatti hiika kan kennu (decode kan godhu) "Namoota" (ergaa fudhattuu) dha.\', \'multiple_choice\', 1),
(2068, 11, 268, \'Biyyoonni Afrikaa hedduun afaan isaanii filatanii waaltineessuu dhiisanii afaanota koloneeffattoota isaanii afaan hojii godhanii kan labsan maaliif?\', \'a\', \'Sababni guddaan waldhabdee fi rakkina uumamuu danda’u (unstable ethnic politics) baqachuufi.\', \'multiple_choice\', 1),
(2069, 11, 269, \'Himoota armaan gaditti barreeffaman keessaa kan walqunnamtii nam-lamee jalatti hinramadamne adda baasi\', \'b\', \'Barsiisaan kutaa keessatti haasa’uun walqunnamtii garee ykn "Public speaking" jalatti ramadama; nam-lamee (interpersonal) miti.\', \'multiple_choice\', 1),
(2070, 11, 270, \'Xiinxala (critical analysis) yoomeessa asoosama tokkoo gama yerootiin gaggeessuun fayidaa akkamii qaba?\', \'b\', \'Yoomeessi yeroo (Time setting) seenichi jalqabee hamma xumuramutti yeroo hagam akka fudhate mul’isa.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (question_options table)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q61
(2061, \'a\', \'Hidh-lamee, funyee, qooga qabeessa\', 1), (2061, \'b\', \'Irgee, cufaa, qooga qabeessa\', 0), (2061, \'c\', \'Laagee, rigduu, qooga dhabeessa\', 0), (2061, \'d\', \'Hidh-lamee, funyee, qooga dhabeessa\', 0),
-- Q62
(2062, \'a\', \'Ga’ee hojii isaa ibsuu\', 0), (2062, \'b\', \'Bakka hojii addeessuu\', 0), (2062, \'c\', \'Galma odeeffannoo irratti barbaaduu ibsuu\', 0), (2062, \'d\', \'Maqaa guutuu of beeksisuu\', 1),
-- Q63
(2063, \'a\', \'Afgaaffii garee\', 0), (2063, \'b\', \'Afgaaffii dhuunfaa\', 1), (2063, \'c\', \'Afgaaffii paanaalii\', 0), (2063, \'d\', \'Afgaaffii gartuu\', 0),
-- Q64
(2064, \'a\', \'Xiinjecha\', 1), (2064, \'b\', \'Dhamsaga\', 0), (2064, \'c\', \'Dhamjecha\', 0), (2064, \'d\', \'Xiimsaga\', 0),
-- Q65
(2065, \'a\', \'Qorannoo mana kitaabaa\', 0), (2065, \'b\', \'Qorannoo yaalii\', 0), (2065, \'c\', \'Qorannoo addeessaa\', 0), (2065, \'d\', \'Qorannoo seenawaa\', 1),
-- Q66
(2066, \'a\', \'Deddeebbii Dubbifamaa (Consonance)\', 0), (2066, \'b\', \'Deddeebbii Dubbifamaa Duraa (Alliteration)\', 1), (2066, \'c\', \'Deddeebbii/Durdura Dubbachiiftuu (Assonance)\', 0), (2066, \'d\', \'Waraabbii Sagalee (Onomatopia)\', 0),
-- Q67
(2067, \'a\', \'Yoomeessa\', 0), (2067, \'b\', \'Mallattoolee\', 0), (2067, \'c\', \'Namoota\', 1), (2067, \'d\', \'Haalawwan\', 0),
-- Q68
(2068, \'a\', \'Rakkina uumamuu danda’u baqachuuf\', 1), (2068, \'b\', \'Afaanota waaltineessuuf hanqinni hayyoota xiinqooqaa waan jiruuf\', 0), (2068, \'c\', \'Akka meesha walqunnamtiitti afaan kolonii fayyadamuun rakkoo waan hinqabneef\', 0), (2068, \'d\', \'Afaan guddate dhiisanii kan biraa guddisuuf yaaluun dadhabsiisaa waan ta’eef\', 0),
-- Q69
(2069, \'a\', \'Konkolaachisaafi gargaaraan isaa waa’ee poolisii tiraafikaa haasa’uu\', 0), (2069, \'b\', \'Haasaa barsiisaan kutaa keessatti godhu\', 1), (2069, \'c\', \'Haatii muca isheetiin keekii siifkennuu jennaan morma isaa bitaa mirga naanneessuu\', 0), (2069, \'d\', \'Walga’ii keessatti yaada amansiisaan mormuu\', 0),
-- Q70
(2070, \'a\', \'Qooddattoota jidduutti gama kamiin waldiddaan akka uumame tilmaamuuf\', 0), (2070, \'b\', \'Seenichi jalqabee xumuramuuf yeroo hagam akka fudhate mul’isuuf\', 1), (2070, \'c\', \'Odeeffannoo waa’ee eenyummaa qoddattootaa tilmaamuuf\', 0), (2070, \'d\', \'Qooddattoonni asoosama tokkoo qooda kennameefi hojjete sana haala kamiin akka hojjetee tilmaamuuf\', 0);

COMMIT;


START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS (questions table)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(2071, 11, 271, \'Afaanonni lammiilee Itiyoophiyaa hedduun afaan hojiifi barnootaa akkasumas afaan manneen murtii ittiin hojjetu ta’anii kan turan yoom?\', \'a\', \'Baroota shanan Xaaliyaaniin biyyattii qabatte keessa afaanonni saba adda addaa tajaajila mootummaaf oolaa turan.\', \'multiple_choice\', 1),
(2072, 11, 272, \'Taatoo guddaan yeroo baay’ee kan mo’amu gosa diraamaa _________ keessatti\', \'c\', \'Diraamaa "Tiraajedii" (Tragedy) keessatti taatoon guddaan carraa hammaan ykn kufaatiin xumurama.\', \'multiple_choice\', 1),
(2073, 11, 273, \'Barruu guutuun keeyyatarraa maaliin adda ta’uu danda’a?\', \'c\', \'Barruun guutuun (Essay/Text) keeyyata tokko ol waan qabuuf "Bal’ina qabiyyeetiin" adda ba’a.\', \'multiple_choice\', 1),
(2074, 11, 274, \'Gaalee "sangaa foonii guddaa" jedhu keessatti,\', \'b\', \'Gaalee kana keessatti "sangaa"n mataa gaalichaa yoo ta’u, "foon" immoo miltoo sadarkaa 1ffaa dha.\', \'multiple_choice\', 1),
(2075, 11, 275, \'Qorannoo gaggeessuu keesstti odeeffennitoota hunda fudhachuu dhiisanii iddattoodhan daangeessuun maaliif barbaachise?\', \'d\', \'Odeeffannoo hunda walitti qabuun "Qabeenya (yeroo, maallaqa) fixuu malee bu’aa addaa" waan hin fenneefi.\', \'multiple_choice\', 1),
(2076, 11, 276, \'Walaloon "Finfinnee loon geessanii..." jedhu kuni faayidaa walaloo armaan gadii keessaa isa kamiif ooluu danda’a?\', \'d\', \'Walaloon kuni seenaa fi jireenya sabaa waan calaqqisiisuuf "Galmee agarsiiftuu jireenyaa" (Record: Reflexive) dha.\', \'multiple_choice\', 1),
(2077, 11, 277, \'Amala keeyyata gaarii kan hinta’iin kami?\', \'c\', \'"Sadarkaa barreessuun duraa" amala keeyyata dhumateen ibsamu osoo hin taane adeemsa barreessuuti.\', \'multiple_choice\', 1),
(2078, 11, 278, \'Obboo Bulchaan odeeffannoo dabalataa gaafachuun isaa adeemsalee ergaa hubachuu kamirra jiraachuu isaa agarsiisa?\', \'a\', \'Odeeffannoo filachuu fi dhimma dhuunfaa waliin walitti fiduun "Filachuu" (Selection) keessatti ramadama.\', \'multiple_choice\', 1),
(2079, 11, 279, \'Qorannoo ilaalchisee kan soba ta’e kami?\', \'b\', \'Qorannoon "Argannoon tokko kan biraatiin fashalaa’aa deemuu hin qabu" jechuun dogoggora; saayinsiin fooyya’aa deema.\', \'multiple_choice\', 1),
(2080, 11, 280, \' "Haacaaluu Hundeessaa goota namaa ture" Hima kana keessatti gosti gaalee gurraacheffame (goota namaa),\', \'b\', \' "Goota namaa" mataan isaa maqaa (goota) irratti waan hundaauuf "Gaalee Maqaa" (Noun Phrase) dha.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (question_options table)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q71
(2071, \'a\', \'Baroota shanan Xaaliyaaniin biyyattii qabde\', 1), (2071, \'b\', \'Yeroo Mootii Miniliik\', 0), (2071, \'c\', \'Yeroo Mootii Tewoodros\', 0), (2071, \'d\', \'Yeroo Mootii Yohaannis IV\', 0),
-- Q72
(2072, \'a\', \'Tiraajiikoomeedii\', 0), (2072, \'b\', \'Koomeedii\', 0), (2072, \'c\', \'Tiraajedii\', 1), (2072, \'d\', \'Meeloodiraamaa\', 0),
-- Q73
(2073, \'a\', \'Gosoota inni qabuun\', 0), (2073, \'b\', \'Tartiiba qindoominaan\', 0), (2073, \'c\', \'Bal’ina qabiyyeen\', 1), (2073, \'d\', \'Caasaa irraa ijaaramuun\', 0),
-- Q74
(2074, \'a\', \'Sangaan mataa gaalichaa yoota’u, guddaan miltoo sadarkaa 1ffaa\', 0), (2074, \'b\', \'Sangaan mataa gaalichaa yoota’u, foon miltoo sadarkaa 1ffaa\', 1), (2074, \'c\', \'Foon mataa gaalichaa yoota’u, sangaan miltoo sadarkaa 1ffaa\', 0), (2074, \'d\', \'Guddaan mataa gaalichaa yoota’u, foon miltoo sadarkaa 2ffaa\', 0),
-- Q75
(2075, \'a\', \'Yeroo gabaabatti xumuramuu waan hindandeenyeef\', 0), (2075, \'b\', \'Odeefkennitoonni heyyamamoo yoo ta’uu dhiisan qorannichi waan guufatuuf\', 0), (2075, \'c\', \'Odeefkennitoonni dhimma adda addaatiin nuffuu waan danda’aniif\', 0), (2075, \'d\', \'Qabeenya fixuu malee bu’aa addaa waan hinfinneef\', 1),
-- Q76
(2076, \'a\', \'Duudhaa: Sona Safuu\', 0), (2076, \'b\', \'Ibsitu haala ummamaa\', 0), (2076, \'c\', \'Ibsituu namoomaa\', 0), (2076, \'d\', \'Galmee agarsiiftuu jireenyaa ta’uusaa\', 1),
-- Q77
(2077, \'a\', \'Walqabsiiftootatti dhimma bahuu\', 0), (2077, \'b\', \'Yaa’insa yaadaa qabaachuu\', 0), (2077, \'c\', \'Sadarkaa barreessuun duraa\', 1), (2077, \'d\', \'Tokkummaa qabaachuu\', 0),
-- Q78
(2078, \'a\', \'Filachuu\', 1), (2078, \'b\', \'Murteessuu\', 0), (2078, \'c\', \'Kan ofii taasuu\', 0), (2078, \'d\', \'Miiraan simachuu\', 0),
-- Q79
(2079, \'a\', \'Beekumsi haaraa tokko kan ittiin argamuudha\', 0), (2079, \'b\', \'Argannoon tokko kan biraatiin fashalaa’aa deemuu hinqabu\', 1), (2079, \'c\', \'Ragaa walitti qabachuu, qindeessuufi madaaluu gaafata\', 0), (2079, \'d\', \'Adeemsa saayinsaawaa rakkoon tokko ittiin furamuudha\', 0),
-- Q80
(2080, \'a\', \'Gaalee gochimaa\', 0), (2080, \'b\', \'Gaalee maqaa\', 1), (2080, \'c\', \'Gaalee maqibsii\', 0), (2080, \'d\', \'Gaalee durduubee\', 0);

COMMIT;



START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS (questions table)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(2081, 11, 281, \'Firsagaaf dhamsaga yoo jenne, firdhamjechaaf maal jenna?\', \'d\', \'Xiinjirni (Morphology) xiinjecha waliin walqabata. Akkuma "firsaga" sagalee (phonics) ta’u, "firdhamjechi" Xiinjecha (Morphology) dha.\', \'multiple_choice\', 1),
(2082, 11, 282, \'Fufii –oota jedhu maxxanfachuu/fufachuurratti kanneen eeraman irraa jijjiirama agarsiisuun kan fufatu,\', \'c\', \'Jecha "Saree" jedhuurratti "-oota" yoo fufannu "Saree+oota" osoo hin taane "Sareyioota" ykn jijjiirama sagaleen "Sareen" gara "Sarey-"tti jijjiirama.\', \'multiple_choice\', 1),
(2083, 11, 283, \'Tooftaawwan dhiyeessa walaloo keessaa waloon sababoota adda addaatiif duraa duuba jechootaa waljala dabarsuun unka addaa uumee itti fayyadamuu isaa kan agarsiisu kami?\', \'b\', \'Garagalchoon (Inversion) adeemsa tartiiba jechootaa hima keessatti jijjiiruun miira addaa uumuuti.\', \'multiple_choice\', 1),
(2084, 11, 284, \'Walaloon "Jirraa jirtuu hin jenne..." jedhu kun bo’oo meeqa qaba?\', \'b\', \'Walaloon kun sararoota (lines) afur of keessaa qaba.\', \'multiple_choice\', 1),
(2085, 11, 285, \'Ati osoo ogeessa hariiroo hawaasaa taatee filannoowwan armaan gadii keessaa isa kam hojiirra oolchita?\', \'a\', \'Hojiin ogeessa hariiroo hawaasaa (PR) inni guddaan dhaabbataa fi hawaasa gidduutti ilaalcha gaarii uumuudha.\', \'multiple_choice\', 1),
(2086, 11, 286, \'Gosoota maqaa armaan gadii keessaa kan wantoota yaadaan jiraniif moggaafamu,\', \'d\', \'Maqaan Killiyyaa (Abstract Noun) wantoota harkaani fi ijaan hin qaqqabamne (kan akka jaalalaa, mirgaa) ibsa.\', \'multiple_choice\', 1),
(2087, 11, 287, \'Dhufaatii diraamaa ilaalchisee kan dhugaa ta’e kami?\', \'b\', \'Diraamaan jalqaba irratti gochoota amantii fi ayyaaneffannaa (Rituals) waliin walqabata.\', \'multiple_choice\', 1),
(2088, 11, 288, \'Obboo Badhaasoon gabaa bahee... mana xaasaan balbala irratti gadigaragaltee fannifamte tokko seene. Walqunnamtii kana keessatti toorri (chaanaliin) kami?\', \'d\', \' "Xaasaan" (sign/symbol) mana farsoo akka jiru agarsiisu sun meeshaa ergaan ittiin darbe (channel) dha.\', \'multiple_choice\', 1),
(2089, 11, 289, \'Caacculee walaloo keessaa sararoonni bo’oo walaloo tokkoo yookaan buufataa walqixa dheerachuu akkasumas yeroon sararoota sana dubbisuuf fudhatu walqixa ta’uufi baay’inni birsagoota bo’oowwanii walmadaaluu isaanii kan agarsiisu kami?\', \'b\', \'Safara (Meter) jechuun walmadaalinsa birsagootaa fi dheerina sararoota walaloo jechuudha.\', \'multiple_choice\', 1),
(2090, 11, 290, \'Gosoota xiinsagaa keessaa kan waa’ee bakka uumamaafi haala uumama sagaleelee dubbii qoratu maal jedhama?\', \'c\', \'Xiinsaga uumamsaa (Articulatory Phonetics) bakka fi haala sagaleen dubbii itti uumamu qorata.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (question_options table)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q81
(2081, \'a\', \'Dhamsaga\', 0), (2081, \'b\', \'Dhamjecha\', 0), (2081, \'c\', \'Xiimsaga\', 0), (2081, \'d\', \'Xiinjecha\', 1),
-- Q82
(2082, \'a\', \'Barsiisaa\', 0), (2082, \'b\', \'Harree\', 0), (2082, \'c\', \'Saree\', 1), (2082, \'d\', \'Biyya\', 0),
-- Q83
(2083, \'a\', \'Haquu (Omission)\', 0), (2083, \'b\', \'Garagalchoo (Inversion)\', 1), (2083, \'c\', \'Jechoota Duriitti (classical words)\', 0), (2083, \'d\', \'Xuqseena (Allusion)\', 0),
-- Q84
(2084, \'a\', \'Shan\', 0), (2084, \'b\', \'Afur\', 1), (2084, \'c\', \'Lama\', 0), (2084, \'d\', \'Sadi\', 0),
-- Q85
(2085, \'a\', \'Ilaalcha gaarii dhaabbatichaafi hawaasa gidduutti uumuu\', 1), (2085, \'b\', \'Hojii daldala beeksisuu qofarratti hojjechuu\', 0), (2085, \'c\', \'Gurgurtaa omishaatiif qofa haala mijeessuu\', 0), (2085, \'d\', \'Odeeffannoo dhugummaa hin qabneen namootaa amansiisuu\', 0),
-- Q86
(2086, \'a\', \'Maqaa dhuunfaa\', 0), (2086, \'b\', \'Maqaa meeshaalee\', 0), (2086, \'c\', \'Maqaa gamtaa\', 0), (2086, \'d\', \'Maqaa killiyyaa\', 1),
-- Q87
(2087, \'a\', \'Kaayyoon isaa duraa barsiisuu caalaa bashannansiisuuf ture\', 0), (2087, \'b\', \'Gochoota ayyaaneffannaan walqabata\', 1), (2087, \'c\', \'Seenaa guddaa kan fudhatan biyyoota giddu gala bahaati\', 0), (2087, \'d\', \'Hammayyaan walqabata\', 0),
-- Q88
(2088, \'a\', \'Mana farsoo\', 0), (2088, \'b\', \'Sangaa\', 0), (2088, \'c\', \'Obboo Badhaasoo\', 0), (2088, \'d\', \'Xaasaa\', 1),
-- Q89
(2089, \'a\', \'Suura (Image)\', 0), (2089, \'b\', \'Safara (Meter)\', 1), (2089, \'c\', \'Dhiikkisa (Rhythm)\', 0), (2089, \'d\', \'Marmaartuu (Refrain)\', 0),
-- Q90
(2090, \'a\', \'Xiinsaga darbinsaa\', 0), (2090, \'b\', \'Xiinsaga dhageettii\', 0), (2090, \'c\', \'Xiinsaga uumamsaa\', 1), (2090, \'d\', \'Xiinsaga sagalee\', 0);

COMMIT;
START TRANSACTION;

-- =============================================
-- SECTION 1: INSERTING QUESTIONS (questions table)
-- =============================================

INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES
(2091, 11, 291, \'Qorannoo qulqulleeffataa (qualitative) keessatti ragaalee walitti qabuuf kan gargaaru kami?\', \'a\', \'Afgaaffiin (Interview) ragaalee qulqulleeffataa (qualitative data) funaanuuf mala bu’uuraati.\', \'multiple_choice\', 1),
(2092, 11, 292, \'Biyyi tokko afaanota biyya ishee keessa jiran keessaa tokko filattee afaan hojii gochuun ishee maal jedhama?\', \'b\', \'Imaammata "Afaan Tokkee" (Monolingual Policy) jedhama.\', \'multiple_choice\', 1),
(2093, 11, 293, \'Jechoota "Bareedduu" fi "Miidhagduu" gidduu walitti dhufeenyi jiru maali?\', \'c\', \'Jechoonni kunniin hiika wal-fakkaataa waan qabaniif "Hiik-tokkee" (Synonymy) jedhamu.\', \'multiple_choice\', 1),
(2094, 11, 294, \'Afaan Oromoo keessatti dubbachiiftuun "dheeraa" fi "gabaabaa" gidduu garaagarummaan jiru maali?\', \'d\', \'Garaagarummaan isaanii "Dheerina" (Length/Duration) sagalee dubbachiiftuuti.\', \'multiple_choice\', 1),
(2095, 11, 295, \'Adeemsa barreessuu keessatti dogoggora qubeewwanii fi seer-lugaa sirreessuun sadarkaa kamitti raawwatama?\', \'a\', \'Gulaallii (Editing) irratti dogoggorri qubeewwanii fi caasaa sirreeffama.\', \'multiple_choice\', 1),
(2096, 11, 296, \'Mata-duree qorannoo gaarii tokko keessatti kan hin beekamne kami?\', \'d\', \' "Argannoo qorannichaa" (Research findings) mata-duree keessatti hin dhiyaatu; inni erga qorannoon dhumateen booda dhufa.\', \'multiple_choice\', 1),
(2097, 11, 297, \'Caacculee asoosamaa keessaa bakka waldiddaan qofaa isaa ol-aantummaa itti argatuu fi furmaataaf deemu maal jedhama?\', \'c\', \' "Fiixee" (Climax) bakka waldiddaan itti jabaatee gara furmaataa deemuudha.\', \'multiple_choice\', 1),
(2098, 11, 298, \'Hariiroo hawaasaa keessatti amanamummaan (Ethics) maaliif barbaachisa?\', \'b\', \'Amanamuun dhaabbatichaaf fudhatama hawaasa biratti waan uumuufi.\', \'multiple_choice\', 1),
(2099, 11, 299, \'Birsagoota walaloo keessatti cee’umsa sagalee (foot) jedhamuun kan beekamu kami?\', \'a\', \' "Iyaambikii" (Iambic) gosa cee’umsa birsaga walaloo keessatti beekamudha.\', \'multiple_choice\', 1),
(2100, 11, 300, \'Walaloon bifa barreeffamaa kan biroorraa maaliin adda ba’a?\', \'c\', \'Walaloon "Sabaqa/Miira" (Emotion) fi "Safara" (Meter) qabaachuun isaa bifa barreeffamaa biroorraa adda isa taasisa.\', \'multiple_choice\', 1);

-- =============================================
-- SECTION 2: INSERTING OPTIONS (question_options table)
-- =============================================

INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
-- Q91
(2091, \'a\', \'Afgaaffii\', 1), (2091, \'b\', \'Saba-himaa\', 0), (2091, \'c\', \'Madaallii\', 0), (2091, \'d\', \'Lakkoofsa\', 0),
-- Q92
(2092, \'a\', \'Danoomina\', 0), (2092, \'b\', \'Afaan-tokkee\', 1), (2092, \'c\', \'Afaan-lamee\', 0), (2092, \'d\', \'Waaltina\', 0),
-- Q93
(2093, \'a\', \'Hiik-hedduu\', 0), (2093, \'b\', \'Faallaa\', 0), (2093, \'c\', \'Hiik-tokkee\', 1), (2093, \'d\', \'Moggaa\', 0),
-- Q94
(2094, \'a\', \'Bakka uumamaa\', 0), (2094, \'b\', \'Qooga\', 0), (2094, \'c\', \'Haala uumamaa\', 0), (2094, \'d\', \'Dheerina\', 1),
-- Q95
(2095, \'a\', \'Gulaallii\', 1), (2095, \'b\', \'Wixinee\', 0), (2095, \'c\', \'Yaada walitti qabuu\', 0), (2095, \'d\', \'Maxxansuu\', 0),
-- Q96
(2096, \'a\', \'Bakka qorannichaa\', 0), (2096, \'b\', \'Dhimma qoratamu\', 0), (2096, \'c\', \'Namoota qorataman\', 0), (2096, \'d\', \'Argannoo qorannichaa\', 1),
-- Q97
(2097, \'a\', \'Seensa\', 0), (2097, \'b\', \'Goolaba\', 0), (2097, \'c\', \'Fiixee\', 1), (2097, \'d\', \'Furmaata\', 0),
-- Q98
(2098, \'a\', \'Maallaqa argachuuf\', 0), (2098, \'b\', \'Fudhatama argachuuf\', 1), (2098, \'c\', \'Beekamtii qofaaf\', 0), (2098, \'d\', \'Mormii hir’isuuf\', 0),
-- Q99
(2099, \'a\', \'Iyaambikii\', 1), (2099, \'b\', \'Bo’oo\', 0), (2099, \'c\', \'Birsaga\', 0), (2099, \'d\', \'Rami\', 0),
-- Q100
(2100, \'a\', \'Dheerina isaa\', 0), (2100, \'b\', \'Barreeffama qofa ta’uu\', 0), (2100, \'c\', \'Sabaqaafi safara qabaachuu\', 1), (2100, \'d\', \'Seenessuu isaa\', 0);

COMMIT;
';
            
            // Define ID offset to avoid overlapping with other seeders
            $idOffset = 1000;
            
            // Adjust question IDs with offset
            $sql = preg_replace_callback('/\((\d+),\s*11,\s*\d+,/', function($m) use ($examId, $topicId, $idOffset) {
                $newId = $m[1] + $idOffset;
                return '(' . $newId . ', ' . $examId . ', ' . $topicId . ',';
            }, $sql);

            // Adjust option question_id references with same offset
            foreach (['a', 'b', 'c', 'd'] as $label) {
                $pattern = "/\((\d+),\s*'{$label}'/";
                $sql = preg_replace_callback($pattern, function($m) use ($idOffset, $label) {
                    $newQId = $m[1] + $idOffset;
                    return '(' . $newQId . ", '{$label}'";
                }, $sql);
            }

            $sql = str_replace(['START TRANSACTION;', 'COMMIT;'], '', $sql);

            // Inject created_by into questions INSERT
            $sql = str_replace(
                'INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES',
                'INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points, created_by) VALUES',
                $sql
            );
            
            // Add created_by value at end of each question row
            $sql = preg_replace("/('multiple_choice', (\d+))\)/", '$1, ' . $adminId . ')', $sql);

            DB::unprepared($sql);
            
            // Validation: ensure exactly 100 questions were inserted
            $questionCount = DB::table('questions')->where('exam_id', $examId)->count();
            if ($questionCount !== 100) {
                throw new Exception("Expected 100 questions, but found {$questionCount}");
            }

            // Validation: ensure each question has exactly 4 options
            $optionCounts = DB::table('question_options')
                ->whereIn('question_id', function($q) use ($examId) {
                    $q->select('id')->from('questions')->where('exam_id', $examId);
                })
                ->select('question_id', DB::raw('COUNT(*) as cnt'))
                ->groupBy('question_id')
                ->havingRaw('COUNT(*) != 4')
                ->get();
                
            if ($optionCounts->isNotEmpty()) {
                $ids = $optionCounts->pluck('question_id')->join(', ');
                throw new Exception("Questions with IDs {$ids} do not have exactly 4 options");
            }
            
            DB::commit();
            echo "Successfully seeded " . __CLASS__ . ".\n";
            
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception("Failed to seed: " . $e->getMessage());
        }
    }
}