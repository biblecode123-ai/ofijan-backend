<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class AfaanOromoBedExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10012;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Afaan Oromo Bed Exit Exam 2018', 'category_id' => $categoryId, 'department_id' => 34,
            'total_time' => 120, 'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('questions')->where('exam_id', 10012)->delete();
        DB::table('exam_questions')->where('exam_id', 10012)->delete();

        $questions = [
            [
                'question_text' => '\'Barreeffama kana keessatti maalif maaltu waliin dorgomsiifame?\\', 'answer' => '\'Qola kitaabafi bifa namaa\\', 'explanation' => '\'Barreeffamichi qola kitaabaa bifa namaa waliin dorgomsiisuun jalqaba.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Qola kitaabafi bifa namaa\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Qola kitaabafi mana kitaabaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Mana kitaabafi fedhii nama\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Mataduree kitaabafi mana kitaabaa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'GÇ£Achii kitaaba isaa bannee baala isaa tokko tokkoon garagalchinee dubbisna.GÇ¥ Akka barreeffama kanaatti GÇÿbaalaGÇÖ jechuun:\\', 'answer' => '\'Fuula kitaabaa\\', 'explanation' => '\'Akkaataa hiika galumsaatti',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Qola kitaabaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Qaama biqiltootaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Fuula kitaabaa\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Amala ilma namaa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Barreeffama armaan olii kana eenyutu barreesse? (Odeeffannoo barreeffamicharraa fayyadami)\\', 'answer' => '\'Dhaabaa Wayyeessaa\\', 'explanation' => '\'Madda barreeffamaa irratti Dhaabaa Wayyeessaa jedhamee caqasamee jira.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Gaaddisaa Birruu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Kumsaa Buraayyuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Isaayas Hordofaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Dhaabaa Wayyeessaa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Yaadni barreessaa dubbisa armaan olii kun tooftaa barreessuu akkamitiin baballate? Tooftaa:\\', 'answer' => '\'Wal dorgomsissuudhaan\\', 'explanation' => '\'Yaada isaa dorgomsiisuu (Comparison) fayyadamuun balGÇÖiseera.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Ibsuudhan\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Wal dorgomsissuudhaan\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Addeessudhaan\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Fakkeenya dhiyeessuudhaan\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'GÇ£Bifti isaa irra keessas taGÇÖee maqaan isaa eenyummaafii sansaka isaa dhugaa wajjin walfakkaachuus walfakkaachuu dhabuu nidandaGÇÖa.GÇ¥ Akka barreeffama kanaatti GÇÿsansakaGÇÖ jechuun:\\', 'answer' => '\'Amala waliigala eenymaa namaa ibsu\\', 'explanation' => '\'Sansaka jechuun amala ykn uumama keessoo eenyummaa namaa ibsu dha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Jiruufi jireenya kitaaba keessaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Amala waliigala eenymaa namaa ibsu\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Amala sobaa qola kitaabaan walfakaatu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Yaada kitaaba keessa jiru\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'GÇ£Achii kitaaba isaa bannee baala isaa tokko tokkoon garagalchinee dubbisna.GÇ¥ Akka barreeffama kanaatti bamaqaan GÇÿisaaGÇÖ kan jedhu maal bakka buGÇÖa:\\', 'answer' => '\'Kitaaba\\', 'explanation' => '\'Bamaqaan "isaa" asitti kitaaba sana abboommii isaa jalatti galchuun agarsiisa.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Kitaaba\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Nama\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Biqiltu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Amala\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Birsaga Afaan Oromoo ilaalchisee kamtu dogoggora?\\', 'answer' => '\'Utubaan birsagaa yeroo hundumaa dubbichiistuudha\\', 'explanation' => '\'Utubaan birsagaa yeroo hunda dubbachiistuu dha; dubbifamaan utubaa taGÇÖuu hin dandaGÇÖu.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Birsagni jabaan utubaa lama qaba.\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Utubaan birsagaa yeroo hundumaa dubbichiistuudha\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Utubaan birsagaa dubbifamaadha\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Cufaan birsagaa dubbifamaadha\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Gosa ogwalaloo taGÇÖee kan oduu duriifi taGÇÖinsa tokko himu kami?\\', 'answer' => '\'Ogwalaloo seenessamaa\\', 'explanation' => '\'Ogwalaloon seenessamaa (Narrative Poetry) taGÇÖiiwwan akka seenaatti dhiyeessa.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Ogwalaloo liirikii\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Ogwalaloo bifa doGÇÖii\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Ogwalaloo gootaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Ogwalaloo seenessamaa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Kanneen armaan gadii keessaa gaalee maqaa ilaalchisee kamtu soba?\\', 'answer' => '\'Maqaan tokko kophaa isaa gaalee maqaa hinijaaru.\\', 'explanation' => '\'Maqaan tokko kophaa isaa gaalee maqaa ijaaruu ni dandaGÇÖa (Sobiin asitti "hin ijaaru" kan jedhu dha).\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Gaaleen maqaa maqaafi guuttuurraa ijaaramuu dadnaaGÇÖa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Maqaan tokko kophaa isaa gaalee maqaa hinijaaru.\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Galeen maqaaafi gabbistoota gaalee maqaa biroorraa ijaaramuu dandaGÇ¥a.\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Gaaleen maqaa maqaarrraa ijaaramuu dandaGÇÖa.\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Amaloota ogafaanii keessaa kan raawwii (performance) agarsiisu kami?\\', 'answer' => '\'Hurruubummaa\\', 'explanation' => '\'Hurruubummaan (Performance/Act) amala raawwii ogafaanii agarsiisu dha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Yoomessa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Sababa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Hurruubummaa\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Jijjiirama\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Asoosama dheeraa asoosama gabaafi GÇÿNoveletteGÇÖ irraa adda kan godhu:\\', 'answer' => '\'Seenaa dhalootaa GÇô duGÇÖaa dhiyeessuu\\', 'explanation' => '\'Asoosamni dheeraan balGÇÖinaan seenaa dhalootaa hanga duGÇÖaa dhiyeessuu dandaGÇÖa.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Qooddattoota muraasatti dhimma bahuu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Bifa seenessuutiin dhiyaachuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Hojii kalaqaan walqabachuu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Seenaa dhalootaa GÇô duGÇÖaa dhiyeessuu\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Himoota asiin gadii yoo madaaltu kamtu sirna tuqaaleefi qube guddistuu sirriin barreeffame?\\', 'answer' => '\'Namni abdii kutu hinmooyu; namni mooyu abdii hin kutu.\\', 'explanation' => '\'Himi kun jalqaba irratti qube guddaa fayyadamee sirna tuqaalee (colon) sirriitti itti fayyadameera.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'namni abdii kutu hinmooyu: namni mooyu abdii hin kutu.\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'namni abdii kutu hinmooyu; namni mooyu Abdii hin kutu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Namni abdii kutu hinmooyu. namni mooyu abdii hin kutu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Namni abdii kutu hinmooyu; namni mooyu abdii hin kutu.\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Kannen armaan gadii keessaa kamtu amala qorannooti miti? Qorannoon:\\', 'answer' => '\'Kan hinkoorofamene\\', 'explanation' => '\'Qorannoon yeroo hunda kan karoorfame (planned) taGÇÖuu qaba; "kan hinkoorofamene" amala isaa miti.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Amanamaadha (Reliable).\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Sirnaawaadha (systematic)\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Yaada dhunfaa hinqabu (Objective)\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Kan hinkoorofamene\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Kanneen asiin gadii keessaa hima sirna xuqaalee sirrii taGÇÖeen barreeffame filadhu.\\', 'answer' => '\'c\\', 'explanation' => '\'Mallattoon waraabbii (quotation marks) yaada namni dubbate keessatti qabachuuf sirriitti galaniiru.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'GÇ£Barnootaa', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'GÇ£BarnootaaGÇ¥ barnootaa ammas barnootaa jedhe Alii Birraa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'GÇ£Barnootaa', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Barnootaa GÇ£barnootaa ammas barnootaaGÇ¥ jedhe Alii Birraa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Qormaanni daree tokko qabiyyee barattoonni baratan hunda ykn qabiyyee madaalamu qabu hunda yoo madaaluu dandaGÇÖe qormaanni sun gahumsa _________ qaba jechuudha.\\', 'answer' => '\'fudhatamummaa qabiyyee (content validity)\\', 'explanation' => '\'Qabiyyee barame hunda madaaluun "Content Validity" (Fudhatamummaa qabiyyee) jedhama.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'amanumummaa (reliability)\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'fudhatamummaa qabiyyee (content validity)\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'kaayyoo barnootaa (instructional objective)\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'fudhatamummaa tilmaamaa (Predictive validity)\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Garaagarummaa dubbii malee garaagarummaa hiikaa fiduu kan hindandeenye kami?\\', 'answer' => '\'Kissaga/tone\\', 'explanation' => '\'Kissagaan (Tone) Afaan Oromoo keessatti hiika jechaa hin jijjiiru',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Kissaga/tone\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Firsaga\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Xunda xiqqaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'FacaGÇÖinsa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Mala afaan barachuu inni hangafaa isa kami?\\', 'answer' => '\'Mala kallattii\\', 'explanation' => '\'Malli kallattii (Direct Method) mala afaan ittiin baratan keessaa isa buGÇÖuuraati.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Mala jijjiirraa seerlugaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Mala dhagargee\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Mala kallattii\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Mala qaama guutuun deebii kennuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Dandeetti dubbisuu barsiisuf kaayyoon buGÇÖuura gulaantaa dubbisa duraa (pre reading) maali?\\', 'answer' => '\'Barattoota keessatti fedhiifi kakaGÇÖumsa uumuu\\', 'explanation' => '\'Dubbisa dura kaayyoon guddaan barattoota kakaasuu (motivation) fi beekumsa duraa (prior knowledge) sosochoosuu dha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Yaada balGÇÖaafi gadi fageenya qabuuf dubbisuu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Barattoota keessatti fedhiifi kakaGÇÖumsa uumuu\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Yaada waliigalaaf akka dubbisan gochuu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'dubbisicha xiinxalufi madaalan jajjabeessuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Qilleensa gara sombaatti seenuun dhamsagni uumamu isa kami?\\', 'answer' => '\'/dh/\\', 'explanation' => '\'Sagaleen /dh/ (implosive) qilleensa gara keessaatti harkisuun uumama.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'/t/\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'/c/\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'/d/\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'/dh/\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Yoomessa waliigalaa diraamaa tokkoo kan ibsu isa kami?\\', 'answer' => '\'Bara 1983 magaalaa Jimmaatti\\', 'explanation' => '\'Yoomessi waliigalaa bakkaafi yeroo balGÇÖaa (fkn: Bara 1983, Magaalaa Jimmaatti) agarsiisa.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'SaGÇÖaa shan irratti gorroo duuba taaGÇÖee\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Wiixata ganama bakka ciisichaatti\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Bara 1983 magaalaa Jimmaatti\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Ganna bacaqii', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Qabiyyeen wixinee (proposal) qorannoo armaan gadii kunnin tartiiba sirriin hindhiyaanne. Tartiiba sirrii kan agarsiisu kami?\\', 'answer' => '\'d\\', 'explanation' => '\'Tartiibni sirriin: Seenduubee (III)',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'III', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'I', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'II', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'III', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Yaadni guddina ogbarruu ammayyaa ilaalchise dhugaan kami?\\', 'answer' => '\'a\\', 'explanation' => '\'Guddinni ogbarruu ammayyaa sochii roomantizimii',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Sochii obarruu Roomantizimiii', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Jijjiirama ogbarruu sababa kufaattii impaayera Roomaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Fakkeenya walaloo Hommer\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Walaloo William Shakespeare\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Dareen mala walqunnamtii (communicative) keessatti gaGÇÖeen barsiisaa maali?\\', 'answer' => '\'Barachuuf haala mijeessuu fi qajeelchuu\\', 'explanation' => '\'Mala kana keessatti barsiisaan haala mijeessituu (facilitator) fi qajeelchituu dha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Seera cimaa baGÇÖe eeguhn amalaan akka baratan taasisuu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Barachuuf haala mijeessuu fi qajeelchuu\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Dogongora sirreessuu irratti xiyyeeffachuu.\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Odibsa (leekichara) taasisuun odeeffannoo barattootaaf kennuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Gulantaalee dubbiisuun duraa keessaatti raawwiiwan raawwatamu hinqabne kami?\\', 'answer' => '\'Ilaalcha barreessaan mata duree sanaaf qabu hubachuun\\', 'explanation' => '\'Ilaalcha barreessaan mata duree sanaaf qabu hubachuun adeemsa dubbisa keessatti (while-reading) raawwatama.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Kaayyoo dubbifmuuf addaan baasuu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Ilaalcha barreessaan mata duree sanaaf qabu hubachuun\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Hiika jechootaa ulfaata dursanii hiikkachuu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Mata duree dubbisichaa waan kanaan dura beeknani walqabsiisuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Hiikkawwan dhamjecha (morpheme) ilaalchise kan armaan gadii keessa kamtu soba?\\', 'answer' => '\'Qaamni dhamjechaa gadi taGÇÖee afaan keessatti hiika qabu jira.\\', 'explanation' => '\'Dhamjechi hundi kophaa dhaabbatee hiika hin kennu (fkn: dhamjechoota hidhaatti)',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Qaamni dhamjechaa gadi taGÇÖee afaan keessatti hiika qabu jira.\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Qaama afaanii isa xiqqaa hiika qabuu kan odeeffannoo hiikaafi faayidaa qabaatudha.\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Qaamolee xixiqqoo hiika qaban birootti caccabuu kan hindandeenyedha.\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Dhamjechi qamaa caasaa jechaa keessa isa buGÇÖuura taGÇÖeedha.\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Kanneen armaan gadii keessaa qorannoo qulqulleeffataa (qualitative research) ilaalchise kamtu dhugaadha?\\', 'answer' => '\'odeeffannoo irra caalaa jechootan ibsamu buGÇÖuura taasifata.\\', 'explanation' => '\'Qorannoon qulqulleeffataan odeeffannoo irra caalaa jechootaan ibsuu irratti xiyyeeffata.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'odeeffannoo irra caalaa lakkoofsaan ibsamu buGÇÖuura taasifata.\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'odeeffannoo irra caalaa jechootan ibsamu buGÇÖuura taasifata.\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'gaaffiiwwan GÇ£hammami/hagamii?GÇ¥ jedhan deebisuuf carraaqata.\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'gosa barnootaa saayinsii uummamaa wajjiin deeman keessatti filatamaadha.\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Barsiisaan seerluga barsiisuuf jalqaba seera afaanichaa addaan baasee itti fufuun fakkeenya yoo kenne mala kam?\\', 'answer' => '\'Kallattiin (deductive method)\\', 'explanation' => '\'Seera irraa gara fakkeenyaatti deemun mala Kallattii (Deductive method) jedhama.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Garee lama lamaan\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Kallattiin (deductive method)\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Miti kallattiitiin (inductive method)\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Fakkii agarsiisun\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Fakkeenya malleen uumamsa jechootaa keessaa suphaadhan (blending) jechi uumame kami?\\', 'answer' => '\'Xiindhamsaga\\', 'explanation' => '\'Xiindhamsaga = Xiin + Dhamsaga (jechoota lama mummuruun walitti suphuun uumame).\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'OBN\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Xiindhamsaga\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'haadha manaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'mana barumsa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Seeneffama asoosama tokkoo keessatti namfakkiin tokko duudhaa ykn safuu naannoo isaa yoo cabse', 'answer' => '\'Waldiddaa namfakkii fi hawaasaa\\', 'explanation' => '\'c\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Waldiddaa namfakkii fi mataaisa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Waldiddaa namaa fi uumamaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Waldiddaa namfakkii fi hawaasaa\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Waldiddaa namfakkii fi namfakkii\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Kanneen asiin gadii keessaa amaloota qorannoo gochaa (action research) kan hintaane kami?\\', 'answer' => '\'Qorataan rakkoof furmaata hinkennu; qaama birootiif dhiisa.\\', 'explanation' => '\'Qorannoo gochaa keessatti qorataan rakkoo mudateef furmaata ofuma isaatii kenna malee qaama biraatti hin dhiisu.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Qorannoon gochaa geengoodha (cyclical).\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Qorataan rakkoof furmaata hinkennu; qaama birootiif dhiisa.\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Qabatamaadha (practical)\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Qaama hojiirra jiru qofaan geggeeffama.\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Akkuma beekkamu himni qaamolee guguddoo lama matihimaafi xumurarraa ijaarama. Iddoo matihimaa gaalee maqaan', 'answer' => '\'xumuraatin\\', 'explanation' => '\'d\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'maqaatiin\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'maqi ibsiitin\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'xumur ibsiitin\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'xumuraatin\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Amaloota asoosamaa keessaa dhageettii ykn miira asoosamichi ofkeessatti qabate kan ibsu:\\', 'answer' => '\'Afuura/qilleensa (atmosphere)\\', 'explanation' => '\'Miira (feeling) fi qilleensa asoosamaa kan ibsu "Atmosphere" (Afuura/Qilleensa) dha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Afuura/qilleensa (atmosphere)\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Dhugaa fakkaachuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Yeoofi iddoo\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'BalGÇÖina\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Ogbarruun afaan barsiisuu keessatti moodela Afaanii kan ibsu kami?\\', 'answer' => '\'Ogbarruu akka kakaastuutti dhimma itti baha\\', 'explanation' => '\'Moodelli afaanii ogbarruu akka meeshaa ykn kakaastuutti (stimulus) fayyadamee dandeettii afaanii gabbisuu irratti xiyyeeffata.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Qabiyyee ogbarruu barattoonni jireenya qabatamaa isaaniin walqabsiisan\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Barattoonni beekumsa ganamaafi muuxannoo akka argatan\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Ogbarruu akka kakaastuutti dhimma itti baha\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Adeemsi baruu barsiisuu barataa giddugaleessa godhate\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Jechoota armaan gadii keessaa birsaga jabaa (heavy syllable) kan qabu kami?\\', 'answer' => '\'Loon\\', 'explanation' => '\'Birsagga jabaan dubbachiiftuu dheeraa ykn dubbifamaa jabaa qaba. "Loon" dubbachiiftuu dheeraa (oo) waan qabuuf jabaadha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Ol\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Loon\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Shan\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Lama\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Asoosama gabaabaa waliin kan hindeemne kami?\\', 'answer' => '\'Namfakkiiwwan hedduu hirmaachisa.\\', 'explanation' => '\'Asoosamni gabaabaan namfakkiiwwan muraasa qofa qaba; namfakkiiwwan hedduu qabaachuun amala asoosama dheeraati.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Jechoota kuma kudhanii gadi taGÇÖeen dhiyaata\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Namfakkiiwwan hedduu hirmaachisa.\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Hojii kalaqaati\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Yoomessa murtaawaa qaba\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Guddina asoosama gabaabaa ammayyaatiif sababa kan taGÇÖuu hindandeenye filadhu.\\', 'answer' => '\'HirGÇÖachuu fedhii dubbistootaa\\', 'explanation' => '\'Fedhiin dubbistootaa hirGÇÖachuun guddina asoosamaa ni quucsa malee hin guddisu.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Dabaliinsa burruulee jaallatamoo\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'BaayGÇÖinni namoota dubbisuu dandaGÇÖanii dabaluu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Beekumsi dubbistootaa dabaluu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'HirGÇÖachuu fedhii dubbistootaa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Qorannoo sadarkaa walitti dhufeenya jijjiiramtoota lamaafi isaa ol jidduu jiru qorachuuf gargaaru qorannoo ___________ jedhama.\\', 'answer' => '\'Firoo/firoommii\\', 'explanation' => '\'Walitti dhufeenya (relationship) qorachuun qorannoo Firoommii (Correlational Research) jedhama.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Firoo/firoommii\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Ibsaa/ addeessaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Qorannoo gochaa/raawwii\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Seenawaa ykn aadaa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Afaan Oromoo dhamsagoota dubbifamoo ergifatamaniin alatti meeqa qaba?\\', 'answer' => '\'23\\', 'explanation' => '\'Afaan Oromoo dhamsagoota dubbifamoo dhalootaa (native) 23 qaba; /p',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'20\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'24\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'16\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'23\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Dandeettii dubbachuu barsiisuu keessatti rakkoolee guguddoon barsiisaa quunnamuu dandaGÇÖan kan taGÇÖan kami?\\', 'answer' => '\'Diddaa ykn sodaa barattoonni dubbannaaf qaban.\\', 'explanation' => '\'Barattoonni dubbachuuf sodaachuu ykn diduun gufuu guddaa barsiisaa quunnamudha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Diddaa ykn sodaa barattoonni dubbannaaf qaban.\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Hirmaannaa guddaa ykn walqixa taGÇÖe argamu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Barattoonni sodaa malee shaakala dubbachuu hojjechuu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Gareen keessatti waliqixa hirmaachun shaakaluu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Ragaa: 1', 'answer' => '\'3\\', 'explanation' => '2',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'2\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'1\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'5\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'3\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Dawwannaaafi yaaliin', 'answer' => '\'Tokkoffaa\\', 'explanation' => '\'d\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Tokkoffaafi lammaaffaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Lammaffaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Sadaffaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Tokkoffaa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Kanneen asiin gadii keessaa af-hololoo (afseenaa) kan taGÇÖe kami?\\', 'answer' => '\'Oduu durii\\', 'explanation' => '\'Af-hololoon (Oral Prose) og-afaanii bifa tiraasitiin (prose) dhiyaatudha. Oduu durii as keessatti ramadama.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Faaruu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Ciigoo\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'weedduu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Oduu durii\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Ogafaan guddina ogbarruutiif haala kamiin buGÇÖaa buusa?\\', 'answer' => '\'Akka miGÇÖeessituutti galuun\\', 'explanation' => '\'Ogafaan akka buGÇÖuuraa ykn miGÇÖeessituu (spice/enrichment) taGÇÖee ogbarruu ammayyaatiif galtee guddaa taGÇÖa.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Akeekkachiisuun\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Gorsaafi qeequun\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Akka miGÇÖeessituutti galuun\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Bashannansiisuun\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Saayinsiin dhamjechootaa ykn caasaa jechootaa keessaa qoGÇÖatuu ___________ jedhama.\\', 'answer' => '\'xiinjecha\\', 'explanation' => '\'Xiinjechi (Morphology) saayinsii caasaa jechootaa fi dhamjechoota (morphemes) qoGÇÖatudha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'xiinjecha\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'jecha\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'dhamjecha\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'latii\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Akka qoqqooddiina gareewwan jechoota caasluga ammayyaatti garee jechootaa ijoo (content words) jalatti kan hinramadamne kami?\\', 'answer' => '\'Durdeebee\\', 'explanation' => '\'Content words (Maqaa, Xumura, Maqibsaa) hiika of dandaGÇÖee qabu. Durdeebeen (Preposition) immoo function word (jecha tajaajilaa) dha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Durdeebee\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Maqaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Xumura\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Maqibsaa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Qoramaata afaanii tokko sirreessuu (marking) keessatti isa kamtu irra caalaa dhiibbaa sororsaa irraa bilsa?\\', 'answer' => '\'Gaaffilee Filannoo\\', 'explanation' => '\'Gaaffilee filannoo (Multiple Choice) deebii murtaaGÇÖaa waan qabaniif',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Gaaffilee barruu guutuu (Essay)\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Gaaffilee Filannoo\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Deebii gabaabaa kennu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Iddoo duwwaa guutu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Jechoonni akka deeme', 'answer' => '\'Xumura\\', 'explanation' => 'kaate jedhaman garee jechoota kam jalatti ramadamu?\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Xumura\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Xumuribsii\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Maqaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Maqibsii\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Amaloota ogwalaloo keessaa tokko wantoota mulGÇÖataan', 'answer' => '\'Arga yaadummaa\\', 'explanation' => 'tuqaman',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Qusatamummaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Muuziqummaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Qabatamummaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Arga yaadummaa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Caasaa jaargochaa keessaa yoomessi', 'answer' => '\'Saaxila\\', 'explanation' => '\'b\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'OlkaGÇÖinsa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Saaxila\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Guutmiira\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Haala kakaastuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Afaan barsiisuun akka ogummaa tokkootti of dandaGÇÖee eegale kan jedhamu:\\', 'answer' => '\'Jaarraa 19ffaa keessaa\\', 'explanation' => '\'Afaan barsiisuun saayinsawaa taGÇÖee akka ogummaa tokkootti kan guddate jaarraa 19ffaa keessatti.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Dh. K.D Bara 800\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Jaarraa 19ffaa keessaa\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Jalqaba jaarraa 20ffaa keessaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Jaarraa 19ffaa dura\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Amala buGÇÖuuraa sagalee dubbifamaan ibsamuun kan hintaane isa kami?\\', 'answer' => '\'Dheerachuu/gabaabbachuu\\', 'explanation' => '\'Sagaleen dubbifamaan bakka uumamaa',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Haala uumamaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Bakka uumamaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Dheerachuu/gabaabbachuu\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Haala dibbee sagalee\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'GÇ£Ogbarruun dhimma ilma nama maraati.GÇ¥ yaada jedhu kan hinibsine isa kami?\\', 'answer' => '\'Jireenya ilma namaafi ogbarruu walitti fiduun ni ulfaata\\', 'explanation' => '\'Ogbarruun jireenya namaa dhimma itti godhata. Jireenya namaafi ogbarruu walitti fiduun ulfaata jechuun yaada kana faallessa.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Namaaan qophaaGÇÖee namumaaf dhiyaata\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Maddi isaas', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Jireenya ilma namaafi ogbarruu walitti fiduun ni ulfaata\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Ittifayadamaan isaas nama\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Damee barnoota afaanii keessatti kaayyoon ijoo qorannoo afaanii hojjechuu maali?\\', 'answer' => '\'Haala afaan baratamuunifi rakkoo barnoota afaanii addaan baasun hiikufi\\', 'explanation' => '\'Barnoota afaanii keessatti qorannoon haala barumsaa xiinxaluufi rakkoolee addaan baasee furmaata uumuuf gaggeeffama.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Haala afaan baratamuunifi rakkoo barnoota afaanii addaan baasun hiikufi\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Dubbisaafi dubbattoota afaanii gammachisuufi onnachisuufi\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Namoota qorannoo beekaniifi gaggeessan hawaasa keessa mirkaneeffachuuf\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Fayyadama afaaniifi miidhagina barreeffamaa ogbarruu adda addaa beekufi\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Malaawwan keeyyata gabbifamuun keessa malli yaada hima ijootiin dhiyaate sana dhugoomeuf ragaawwan callaan himoota deeggarootiin dhiyaatan fakkeenya tokkoffaa lammaffaa jedhamanii dhiyaatu mala ___________ jedama.\\', 'answer' => '\'Fakkeenyaa\\', 'explanation' => '\'Malli ragaa dhiyeessuun yaada mirkaneessuuf fakkeenyota adda addaa gargaaramu mala Fakkeenyaati.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Fakkeenyaa\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Dorgomsiisuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Walbira qabuu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Mormisiisuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Ragaa qorannoo ilaalchisee himoota armaan gadii yoo madaaltu kamtu soba?\\', 'answer' => '\'hundi qindoominaafi tooftaa ragaa qaaccessuu walfakkaatuun qaacceffama.\\', 'explanation' => '\'Ragaaleen hundi qindoominaafi tooftaa walfakkaatuun qaacceffamu jechuun dogoggora; ragaan kantiitii (quantitative) fi ragaan kualitii (qualitative) tooftaa adda addaa qabu.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'barreeffamaan yookaan lakkoofsaan kan dhiyaatu taGÇÖuu dandaGÇÖa.\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'fakkiin', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'hundi qindoominaafi tooftaa ragaa qaaccessuu walfakkaatuun qaacceffama.\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'qaaccessuu eagaluun dura ragaan qindaaGÇÖee dhiyaachuu qaba.\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Fakkeenya firoommii gamtokkee (Partial assimilation) kan taGÇÖe kami?\\', 'answer' => '\'bitne -> binne\\', 'explanation' => '\'Bitne -> Binne keessatti /t/n/ gara /nn/ tti jijjiiramuun isaa guutummaatti (total) osoo hin taane dhimma firoommii sagaleeti.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'qalne -> qalle\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Jikse -> jisse\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'bitne -> binne\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Cabse -> capse\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Asoosamni dheeraan akka addunyaatti yeroo jalqabaaf biyya Ispeenitti barreeffame isa kami?\\', 'answer' => '\'Don Quixote\\', 'explanation' => '\'Don Quixote kan Miguel de Cervantes isaan barreeffame asoosama dheeraa (novel) addunyaa isa jalqabaati.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Don Quixote\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Xoobbiyaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Oliyaadii fi Odisey\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Kuusaa Gadoo\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Gosa xiinsagaa Sagaleeleen dubbii kallattii uumama isaaniitii fi sochii qaamoolee dubbii ilma namootatiin xinxala.\\', 'answer' => '\'Xiinsaga dubbannoo\\', 'explanation' => '\'Xiinsaga dubbannoo (Articulatory phonetics) sochii qaamolee dubbii (arraba, hidi, kkf) irratti xiyyeeffata.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Xiinsaga daddarbiinsaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Xiinsaga dhageettii\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Xiinsaga dhageettiifi dubbannoo\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Xiinsaga dubbannoo\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Mala kallattii (Direct method) walqabatee kamtu sirrii miti?\\', 'answer' => '\'Jijjiirraan dhorkaadha\\', 'explanation' => '\'Malli kallattii jijjiirraa (translation) ni dhorga; afaan barachuu jiru qofaan akka barsiifamu ajaja.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Dhaggeeffachuufi dubbachuunis nibaratama\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Jijjiirraan dhorkaadha\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Barnoonni afaan dhalootaatiin kennama\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Seerlugni yaada murtaaGÇÖaarraa (inductive) gara waliigalaatti deema\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Kannen armaan gadii keessa dandeettii barreessuu barsiisu keessatti adeemsi barsiisan akka hordofu filatamu kami?\\', 'answer' => '\'Dhiyeenya adeemsaa (process approach)\\', 'explanation' => '\'Dandeettii barreessuu keessatti adeemsa (process approach) hordofuun barataa qopheessuu',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Dhiyeenya caasaa sirreessuu (Accuracy)\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Dhiyeenya barsiisaa jiddugaleeffate\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Dhiyeenya buGÇÖaa (product approach)\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Dhiyeenya adeemsaa (process approach)\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Damee xiinqooqaa taGÇÖee waaGÇÖee sagaleelee dubbi ilma namaa kan qoGÇÖatu:\\', 'answer' => '\'Xiinsaga\\', 'explanation' => '\'Xiinsaga (Phonetics/Phonology) waaGÇÖee uumama',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Xiinhima\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Xiindhamsaga\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Xiinjecha\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Xiinsaga\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Seenaa ogbarruu Afrikaa weeraraan duraa ilaalchisee kamtu dhugaadha?\\', 'answer' => '\'Yeroo sanatti ogbarruun Afrikaa ogaafaan ture\\', 'explanation' => '\'Weerara (koloneeffataa) dura ogbarruun Afrikaa baayGÇÖinaan og-afaan (oral literature) irratti hirkata ture.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Asoosamoonni dhedheeroon barreeffamuu eegalani\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Yeroo sanatti ogbarruun Afrikaa ogaafaan ture\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Seeneffamoonni waaGÇÖee gabrummaa balaaleffatan mulGÇÖachuu eegalani\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Seeneffamoonni weerara balaaleffatan mulGÇÖachuu eegalani\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Jalqabbii asoosama duriitiin walqabatee bakka madda asoosamaa kan taGÇÖe kami?\\', 'answer' => '\'Uummata garba Mediteraniyaanii marsanii jiran\\', 'explanation' => '\'Asoosamni durii (Classic novels/epics) madda isaanii hedduu uummata naannoo galaana Mediteraaniyaanii irraa maddan.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Uummata Afrikaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Ameerikaa Kibbaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Uummata garba Mediteraniyaanii marsanii jiran\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Uummata Ameerikaa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Kaayyoo buGÇÖuura mala walqunnamtiitiin (Communicative Language Teaching) dandeettiiwan afaanii barsiisuu maali?\\', 'answer' => '\'Haala hiika qabeessaa keessatti afaanin ergaa waligalteef oolu uumuu dandaGÇÖu\\', 'explanation' => '\'CLT-n xiyyeeffannoo isaa guddaan barattoonni haala qabatamaa keessatti afaanitti fayyadamanii ergaa akka walii dabarsan gochuudha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Haala hiika qabeessaa keessatti afaanin ergaa waligalteef oolu uumuu dandaGÇÖu\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Caasaafi jechoota dandeettiiwan afaanii keessattii barsiisan ibsaa barsiisu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Dandeettii dubbisuufi barreessurrati xiyyeeffachuu afaan barsiisuu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Afaan sirrii taGÇÖe /sirrumma (accuracy) barattoota irratti xiyyeeffachuun barsiisuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Kannen armaan gadii keessaa mala iddattessuu carraa (probability sampling) kan hin taane kami?\\', 'answer' => '\'Mala iddattessuu qoodaa (quota sampling)\\', 'explanation' => '\'Quota sampling mala iddattessuu carraa-malee (non-probability) dha; Cluster',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Mala iddattessuu wiirtuu (cluster sampling)\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Mala iddattessuu amala walmakoo (stratified sampling)\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Mala iddattessuu qoodaa (quota sampling)\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Mala iddattessuu tooftawaa (systematic sampling)\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Gooroo ogbarruu barreeffamaa keessaa amala waltajjummaa qabaachuun kan beekamu isa kami?\\', 'answer' => '\'Diraamaa\\', 'explanation' => '\'Diraamaan (Drama) amala waltajjii irratti agarsiifamuu qaba; kun amala isaa isa ijoodha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Asoosama dheeraa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Asoosama gabaabaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Diraamaa\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Novelette\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Akaaku bargaaffi keessaa bargaaffii ______ jedhamuuf odeeffennaan ragaa/deebii yoo kennu filannoo lamaafi lamaa ol taGÇÖan keessa tokko filachuun deebii kenna.\\', 'answer' => '\'Cufaa\\', 'explanation' => '\'Bargaaffiin cufaan (Closed-ended) filannoowwan qophaaGÇÖan keessaa tokko akka filatamu taasisa.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Banaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Cufaafi banaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Al kallattiifi banaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Cufaa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Mala Jijjiirraa-Caaslugaa (Grammar Translation Method) keessatti dandeettiin guutummaa guututti xiyyeeffannaa hinarganne isa kami?\\', 'answer' => '\'dandeettii dubbachuuti\\', 'explanation' => '\'Malli kun dubbisaafi barreeffama irratti xiyyeeffata; dandeettiin dubbachuu (speaking) baayGÇÖee dagatama.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'dandeettii dubbisuuti\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'dandeettii barreessuuti\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'dandeettii dubbachuuti\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'seerluga\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Bakka uumamaa', 'answer' => 'haala uumamaafi haala dibbee sagalee dhamsaga /pGÇÖ/ ykn qubee GÇÿphGÇÖ wal duraa duubaan kan sirrii taGÇÖe filadhu.\\', 'explanation' => '\'b\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Hidhlamee', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Hidhlamee', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Hidhilkee', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Hidhlamee', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Himoota armaan gadii keessaa dandeettii dhaggeeffachuu barsiisuu ilaalchisee kamtu sirri miti?\\', 'answer' => '\'Dandeettiin dhaggeeffachuu uumamaan argama malee barnootan hinargamu\\', 'explanation' => '\'Dandeettiin dhaggeeffachuu uumamaan argama malee barnootan hinargamu jechuun dogoggora; dhaggeeffachuun ogummaa baratamuu fi leemmanuudha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Dhaggeeffachuun akkuma ogummaa afaanii biroo dareetti barsiifamuu qaba\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Dandeettiin dhaggeeffachuu uumamaan argama malee barnootan hinargamu\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Dandeettiiwan dhageeffachuu dandeettiiwan kaan waliin qabuun barsiisun nidandaGÇÖama\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Afaan barsiisuu keessatti dandeettiin dhaggeeffachuu barsiisun dagatamaa taGÇÖuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Himoota armaan gadii keessatti kenneen hammattuu keessatti gurraachaGÇÖuuni gaalee xumuraa/gochimaa siirrin agarsiisan kami?\\', 'answer' => '\'Caaltuun [marqaa nyaatte.]\\', 'explanation' => '\'Gaaleen gochimaa (Verb Phrase) xumuraafi deeggartoota isaa of keessatti qabata. "Marqaa nyaatte" gaalee gochimaa guutuudha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'[Namichi uleen] nama rukute.\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'[Namichi uleen nama] rukute.\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Namichi [uleen nama] rukute.\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Caaltuun [marqaa nyaatte.]\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Afaan tokko barachuuf fedhii ykn kakaGÇÖumsa keessaa (intrinsic motivation) kan agarsiisu fakkeenyota armaan gadii keessaa isa kami?\\', 'answer' => '\'Aadaa hawaasa sanaa akka nama dhuunfaatti beekuufi barachuu\\', 'explanation' => '\'KakaGÇÖumsi keessaa (Intrinsic motivation) dhuunfatti aadaa fi afaan sana jaallachuu fi beekuu fedhuu irraa madda.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Aadaa hawaasa sanaa akka nama dhuunfaatti beekuufi barachuu\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Dhiibbaa hiriyootatiin afaanicha barachuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Biyya tokko deemuuf fedhii afaan barachuu horachuu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Sadarkaa guddina hojiitiif afaan barachuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Malli dhagdubbiin (Audio-lingual method) afaan barsiisuu dandeettiiwwan afaanii keessaa kami irratti xiyyeeffata?\\', 'answer' => '\'Dubbachuu fi dhaggeeffachuu\\', 'explanation' => '\'Malli kun dhaggeeffachuu fi dubbachuu (listening and speaking) irratti xiyyeeffachuun irra deddeebiin leemmanuu irratti hirkata.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Barreessuufi dubbisuu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Dhaggeeffachuufi barreessuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Dhaggeeffachuu fi dubbisuu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Dubbachuu fi dhaggeeffachuu\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Gaalee mataansaa maqaa taGÇÖe gaalee ________ jedhama.\\', 'answer' => '\'maqaa\\', 'explanation' => '\'Gaaleen mataansaa (head) isaa maqaa taGÇÖe Gaalee Maqaa (Noun Phrase) jedhama.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'xumur ibsii\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'xumuraa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'maqibsii\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'maqaa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Dhamsagoonni yommuu waliin hiriiran amaloota maal maal waliin qoodachuu hindanddye kan ibsuu kannen armaan gadii keessa kami?\\', 'answer' => '\'FacaGÇÖiinsaan dhamjechoota\\', 'explanation' => '\'FacaGÇÖiinsi dhamsagootaa (Distribution) seera dhamsagoonni itti waliin hiriiran kan murteessudha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'FacaGÇÖiinsaan dhamjechoota\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Haala dibbee sagalee\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'haala uumamsaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'bakka uumamsaa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Barattoonni bashannanaa barachuu kan qabaniifi', 'answer' => '\'Mala sajjestoopiidiyaa\\', 'explanation' => '\'d\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Mala kallattii\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Mala callisaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Mala dhagdubbii\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Mala sajjestoopiidiyaa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Xiyyeeffannoon buGÇÖuuraa mala caasaafi jijjiirraa (Structural-Transformational) maali?\\', 'answer' => '\'Caasaafi jechootaa karaa dubbisanii hubachuun jijjiruun keessa barsiisuu.\\', 'explanation' => '\'Malli kun caasaa afaanii hubachuun jijjiirraa isaa (transformation) irratti xiyyeeffata.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Caasaafi jechootaa karaa dubbisanii hubachuun jijjiruun keessa barsiisuu.\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Afaan baratamuu sanaan waliigaltee uummu dandaGÇÖuu.\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Meeshalee deeggarsa barnootaan dubbachuu jijjiiraa barsiisuuf fayyadamu.\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Barattonni afaan baratan sanaan akka fayyadaman taasisuu.\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Abbaa xiinqooqa ammayyaa jedhamee hayyuun beekamuufi yaadxiina Caasaa Waliigalaa (theory of Universal Grammar) kan beekamu eenyu?\\', 'answer' => '\'Noam Chomsky\\', 'explanation' => '\'Noam Chomsky "Abbaa Xiinqooqa Ammayyaa" jedhamuun beekama',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'B.F. Skinner\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Jean Piaget\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Noam Chomsky\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Lev Vygotsky\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Tarsimoolee dubbisuu kanneen armaan gadii keessaa gaaffii "Akkamitti dubbisna?" jedhuu kan hinilaallanne kami?\\', 'answer' => '\'Odeeffannoof dubbisuu\\', 'explanation' => '\'Odeeffannoof dubbisuun (Reading for information) "maaliif" akka dubbisnu ibsa malee "akkamitti" (tooftaa) miti.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Ariitiin (saffisaan) dubbisuu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'SakattaGÇÖaan dubbisuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Odeeffannoof dubbisuu\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Gadifageenyan dubbisuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Qormaata qopheessuu keessatti faayidaa ijoo gaaffii qormaata barruu guutuu (essay) kan taGÇÖe kami?\\', 'answer' => '\'BuGÇÖaa barnoota walxaxaa gaaffi akaakuu birootii hinmadalamne madaaluu\\', 'explanation' => '\'Gaaffiin Essay dandeettii yaada walxaxaa ibsuu fi xiinxaluu (higher-order thinking) madaaluuf gargaara.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Rakkoo barachuu barattoota addan baasuu dandaGÇÖuu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Deebii sororsuun haal salphaadhaan taGÇÖuu dandaGÇÖuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Barattoonni deebii sirrii tilmaamuu dandaGÇÖuu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'BuGÇÖaa barnoota walxaxaa gaaffi akaakuu birootii hinmadalamne madaaluu\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Isa kamtu seera firsagaafi dhamsagaa eegee barreeffame?\\', 'answer' => '\'/n/ -> [+ï]\\', 'explanation' => '\'Dhamsagoonni (phonemes) "//" keessatti',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'/m/ -> /m/\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'/+¦/ -> [n]\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'/n/ -> [+ï]\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'/m/ -> [n]\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Dandeettiiwwan dubbisuu barsiisuu keessatti gulaantaa dubbiisa duraa keessatti kan raawwatamuu hinqabne isa kami?\\', 'answer' => '\'Jalqabuma gadifageenyan dubbisuun gaaffi shaakalchiisuu.\\', 'explanation' => '\'Dubbisuun dura tilmaama ni kennama',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Muuxannoo duraa qaban akka fayyadaman barattoota mariGÇÖachisuu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Hiika jechootaa ciccimoo dursanii barsiisuun hubachiisuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Dhimma dubbisuuf deeman barattoonni akka tilmaaman taasisuu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Jalqabuma gadifageenyan dubbisuun gaaffi shaakalchiisuu.\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Gulantaa dhageeffachuun boodaa (post-listening) jalattii wanti raawwatamu:\\', 'answer' => '\'Gaaffiwwan hojjetan akka waliif sirreessan gochuun ykn barsiisaa wajjin hojjecuu.\\', 'explanation' => '\'Dhageeffachuun booda barattoonni hojii hojjetan waliif sirreessuu ykn barsiisaa wajjin irratti mariGÇÖatu.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Gaaffilee dimshaashaa kaasuudhaan akka barattoonni yaada isaanii gara mata dureetti fidatan gochuu.\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Fedhii barattootaa kakaasuu; mata duricha akka tilmaaman gochuu.\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Jechoota hubannoo dhaggeeffannaa hirGÇÖisan jedhamanii yaadaman adda baasanii hiika isaanii itti himu.\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Gaaffiwwan hojjetan akka waliif sirreessan gochuun ykn barsiisaa wajjin hojjecuu.\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Kannen armaan gadii keessaa dhamjechi ofdandaGÇÖaa taGÇÖe kami?\\', 'answer' => '\'laga\\', 'explanation' => '\'Dhamjechi ofdandaGÇÖaa (Free morpheme) kophaa isaa hiika qaba. "Laga" dhamjecha ofdandaGÇÖaadha; kaan fofofisoodha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'-ota\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'-t\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'laga\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'-e\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Himoota armaan gadii waGÇÖee hojirra olmaa xinjechaa ilaalchisee kamtu soba?\\', 'answer' => '\'Afaan waaltessuu keessatti xiinjechi gahee hinqabu.\\', 'explanation' => '\'Xiinjechi (Morphology) afaan waaltessuu (standardization) keessatti gahee guddaa qaba; "gahee hinqabu" kan jedhu sobadha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Uumama jechootaa keessatti xiinjechi gahee cimaa qaba.\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Yaadrimeewwan haaraatiif bakka buGÇÖaa barbaaduuf/moggaasuuf.\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Xiinjechi beekumsa caashima afaan tokkoo keessatti gahee guddaa taphata.\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Afaan waaltessuu keessatti xiinjechi gahee hinqabu.\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Barreeffama tokko yeroo barreessitu jechootaa sirrii taGÇÖe filachuun maaliif barbaachisa?\\', 'answer' => '\'Odeeffannoon keenya nama dubbisu biratti akka salphaan hinhubataneef\\', 'explanation' => '\'Jechoonni sirriin odeeffannoon akka dubbisootaaf salphaatti galee fi ifa taGÇÖuuf gargaaru.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Haala dubbistoota keenyatiin ergaa dabarsuuf barbaadame barreessuuf\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Dubbistoota keenya sadarkaan addan baasne kaaGÇÖuf\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Jechoota barbaanne akka tasaa filachuun barreessuf\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Odeeffannoon keenya nama dubbisu biratti akka salphaan hinhubataneef\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Kanneen asiin gadii keessa sirna tuqaalee sirrii taGÇÖeen kan barreeffame kami?\\', 'answer' => '\'Saree gurraachi bishaan booruu dhuge.\\', 'explanation' => '\'Himni "Saree gurraachi bishaan booruu dhuge." qubee guddaan jalqabee tuqaan xumuramee jira.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Saree gurraachi bishaan booruu dhuge.\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Saree gurraachi Bishaan booruu Dhuge\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Saree Gurraachi bishaan Booruu dhuge\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'sareen gurraachi bishaan akkami dhuge.\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Ija nama sadaffaa haala diraamaa kan mulGÇÖisu isa kami?\\', 'answer' => '\'TaGÇÖinsa seeneffama keessa jiran hunda beeka\\', 'explanation' => '\'Ija nama sadaffaa (Third-person/Omniscient) waGÇÖee taGÇÖiinsa hundaafi wanta namfakkii keessa jiru hunda beeka.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Odeeffannoo barbaachisan hunda dubbisaa biraan gaGÇÖa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Namfakkii-leen akka waliin dubbii taasisan affeera\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'TaGÇÖinsa seeneffama keessa jiran hunda beeka\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'KakaGÇÖumsaafi fedhii namfakkii-leerratti yaada kenna\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Ulaagaa dhamsagootaa keessaa tokko jechoota keessatti bakka walbuGÇÖuun jijjiirama hiikaa kan fiduu dandaGÇÖu isa kami?\\', 'answer' => '\'Xunda xiqqa\\', 'explanation' => '\'Xunda xiqqa (Minimal pair) jechoota sagalee tokkoon qofa wal-caalanii hiika garaa garaa qabaniidha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Irra deddeebii\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Xunda xiqqa\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'FacaGÇÖinsa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Waljafuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Barataa barnoota fagoo baratu tokkoof tarsiimoo barsiisuu isa kam yoo fayyadamne irra dandaGÇÖamaadha?\\', 'answer' => '\'Tarsiimoo dhuunfaan dalagsiisuu\\', 'explanation' => '\'Barataan barnoota fagoo (distance learning) dhuunfaan (independent study) dandeettii isaa akka cimsatu jajjabeessuun gaariidha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Tarsiimoo barsiisaa/tuu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Tarsiimoo garee 5-8\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Tarsiimoo garee miseensa baayGÇÖee\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Tarsiimoo dhuunfaan dalagsiisuu\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '$sql', 'answer' => '', 'explanation' => '',
                'options' => [
                ]
            ],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'exam_id' => $examId, 'topic_id' => 1, 'question_text' => $q['question_text'], 'answer' => $q['answer'], 'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice', 'points' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
            
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $qId,
                'order_number' => $order++,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $o) {
                DB::table('question_options')->insert([
                    'question_id' => $qId, 'option_label' => $o['label'], 'option_text' => $o['text'], 'is_correct' => $o['is_correct'],
                ]);
            }
        }
    }
}
