<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class AfaanOromoExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10011;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Afaan Oromo Exit Exam 2018', 'category_id' => $categoryId, 'department_id' => 34,
            'total_time' => 120, 'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('questions')->where('exam_id', 10011)->delete();
        DB::table('exam_questions')->where('exam_id', 10011)->delete();

        $questions = [
            [
                'question_text' => '\'Ergaan keeyyata kanaan darbuu dandaΓÇÖu', 'answer' => '\'Ariifachuun waa dagachuuf sababa taΓÇÖuu akka dandaΓÇÖu\\', 'explanation' => '\'a\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Ariifachuun waa dagachuuf sababa taΓÇÖuu akka dandaΓÇÖu\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Ariifachuun dafanii gahuuf gaarii akka taΓÇÖe\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Ariifachuun human milkaaΓÇÖinaa akka taΓÇÖe\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Ariifachuun human guddaa nama baasisuu akka dandaΓÇÖu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Keeyyanni armaan olitti dhiyaate kun gosa keeyyataa kam jalatti ramadama?\\', 'answer' => '\'Keeyyata ibsaa\\', 'explanation' => '\'Keeyyanni kun waaΓÇÖee dhimma tokkoo ibsa balΓÇÖaa waan kennuuf keeyyata ibsaa (Expository) jedhama.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Keeyyata seenessaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Keeyyata ibsaa\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Keeyyata amansiisaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Keeyyata addeessaa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Keeyyaticha ilaalchisee kamtu sirriidha?\\', 'answer' => '\'Ergaan keeyyatichaa akkataa milkaaΓÇÖinaa agrsiisa\\', 'explanation' => '\'Keeyyatichi ergaa isaa karaa milkaaΓÇÖina qabuun dhiyeessuu isaa irratti xiyyeeffata.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Keeyyatichi osoo hin goolabamiin hafe\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Keeyyatichi qunnama namootaarraa qindeeffame\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Keeyyatichi walqabsiiftuu heedduutti dhimma baheera\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Ergaan keeyyatichaa akkataa milkaaΓÇÖinaa agrsiisa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Keeyyatichi fayyadama hima goolabaatiin yoo madaalamu', 'answer' => '\'Keeyyatichi hima goolabaa bakka sirrii qubachiise\\', 'explanation' => '\'d\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Keeyyatichi hima goolabaa ofirraa hinqabu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Hima ijootu akka hima goolabaatti tajaajile\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Himni goolabaa yaadicha banaa dhiise\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Keeyyatichi hima goolabaa bakka sirrii qubachiise\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Wole Soyinkaan digirii doktorummaa isaa yunivarsiitii kamii fudhate?\\', 'answer' => '\'Leed\\', 'explanation' => '\'Wole Soyinkaan digirii isaa Yunivarsiitii Leed (University of Leeds) irraa fudhate.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Yale\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Leed\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Kembriij\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Sheffield\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Sababni Wole Soyinkaa itti hidhameef maal?\\', 'answer' => '\'Waraanni dhaabbatee nagaan akka buΓÇÖu waan jedheef\\', 'explanation' => '\'Yeroo waraana siviilii Naayijeeriyaa nagaa buusuuf yaalii waan taasiseef mootummaan isa hidhe.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Ummata mootummaarratti waan kakaaseef\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Finciltoota mootummaaf odeeffannoo waan kenneef\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Waraanni dhaabbatee nagaan akka buΓÇÖu waan jedheef\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Yunivarsiitiiwwan biyya alaa deddeemuu waan baayΓÇÖiseef\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Wole Soyinkaan yeroo ammamiiif hidhame?\\', 'answer' => '\'Waggoota lama\\', 'explanation' => '\'Wole Soyinkaan waggoota lamaaf (1967ΓÇô1969) mana hidhaa ture.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Waggaa tokkoof jiΓÇÖa kudhan\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Waggoota 20\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Waggoota 22\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Waggoota lama\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Dubbisa kanarraa wanti guddaan barattu maal?\\', 'answer' => '\'Dhugaaf jiraachuufi biyya ofii jaalachuu\\', 'explanation' => '\'Dubbisichi dhugaa fi qajeelfama jireenyaaf dhaabbachuu fi biyya ofii jaallachuu barsiisa.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Afrikaadhaf dhimmi ogbarruufi manneen tiyaatiraa kan qananii akka taΓÇÖan\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Dhaabbilee garagaraa keessa hojjechuun dinagdeen ofcimsuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Abbootiin irree biyyoota Afrikaa yoo nama dhiibdee jalaa baqachuu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Dhugaaf jiraachuufi biyya ofii jaalachuu\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Kitaabonni Wole Soyinkaa kan akkamii turan?\\', 'answer' => '\'Kan ogbarruu\\', 'explanation' => '\'Wole Soyinkaan hojiiwwan ogbarruu (Literature) kan akka diraamaa',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Kan seenaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Kan dinagdee\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Kan siyaasaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Kan ogbarruu\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Wole Soyinkaan kan hidhame yoom?\\', 'answer' => '\'Erga doktorummaa isaa fudhatee booda\\', 'explanation' => '\'Erga doktorummaa isaa fudhatee fi hojii ogbarruu keessatti hirmaachuu eegalee booda hidhame.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Osoo piroofeesera hintaΓÇÖin dura\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Yeroo barataa yunivarsiitii ture\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Erga doktorummaa isaa fudhatee booda\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Dargaggeessa waggaa 20 taΓÇÖee\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Wolee Soyinkaan Afaan isaa dhiisee afaan Ingliiziin maaliif barreessaa ture?\\', 'answer' => '\'Dubbistoota addunyaa bira qaqqabuuf\\', 'explanation' => '\'Soyinkaan ergaa isaa dubbistoota addunyaa mara biraan gahuuf afaan Ingliizii fayyadame.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Dubbistoota addunyaa bira qaqqabuuf\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Biyyi Ingiliizii hanga doktorummaatti waan isaa barsiifteef\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Aangoo waan dhoowwataniif\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Hanqina dandeettii afaan Afrikaa waan qabuuf\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Gochimoota armaan gadii keessaa galumsa himaa keessatti yoo hintaane', 'answer' => '\'Harma\\', 'explanation' => '\'d\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Hodhe\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Deeme\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Rafe\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Harma\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Waraana waliin waliinii Itoophiyaa keessatti gaggeeffamaa jiruufi miidhaa inni geessisaa jiru gabaasuun akaakuu oduu kam jalatti ramadda?\\', 'answer' => '\'Oduu cimaa\\', 'explanation' => '\'Oduun waraanaa fi miidhaa isaa gabaasu "Oduu Cimaa" (Hard News) jedhamuun beekama.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Oduu cimaa\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Oduu cimaafi salphaa taΓÇÖuu dandaΓÇÖa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Ulaagaa oduu hin guutu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Oduu salphaa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Himoota armaan gadii keessaa himni tajaajila buΓÇÖuureffate kami?\\', 'answer' => '\'b\\', 'explanation' => '\'Himni "Leensaa',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Aduun dhiite\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Leensaa', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Waan bishaan dheeboteef', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Boonsaan dhufee deebiΓÇÖe\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Ati osoo ogeessa hariiroo hawaasaa taatee gaagaΓÇÖamani dhaabbata sana irratti osoo hin muudatin dura maal raawwachuutu sirraa eegama?\\', 'answer' => '\'Rakkoowwan sababa gaagaΓÇÖamichaan wal qabatanii gara fulduraa mudatan hambisuudhaaf carraaquu\\', 'explanation' => '\'Hojiin PR inni guddaan rakkoo dhufuu danda\'u duraan dursee tilmaamuun akka inni hin uumamne ittisuudha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Rakkoowwan sababa gaagaΓÇÖamichaan wal qabatanii gara fulduraa mudatan hambisuudhaaf carraaquu\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Walitti dhufeenya sirriifi gaarii taΓÇÖe miidiyaa wajjiin uumuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Qaama mootummaafi dhaabbilee biroo iddoo gaagaΓÇÖamni itti muudate sanatti affeeruu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'GaagaΓÇÖama mudateef miidiyaaleef odeeffannoo kennuuf\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Hima "Biliseen qormaata dabarte" jedhu keessatti dhamjechi hennaa agarsiiftu kami?\\', 'answer' => '\'-te\\', 'explanation' => '\'Dhumtii "-te" jedhu gochi sun yeroo darbe keessatti raawwatamuu isaa (past tense) agarsiisa.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'-t-\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'-te\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'dabar-\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'-e\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Namoota kana jidduutti gosti walquunnamtii gufuu itti taΓÇÖe maal?\\', 'answer' => '\'Garaagarummaa aadaa\\', 'explanation' => '\'Garaagarummaan hiika jechootaa ("quufe" vs "nan nyadanyada") aadaa fi naannoo irraa kan ka\'e gufuu walqunnamtii uume.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Haalaan caqasuu dhabuu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Garaagarummaa afaanii\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Garaagarummaa aadaa\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Dhiibbaa miira namootaa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Gosoota diraamaa armaan gadii keessaa yeroo gabaabatti hawaasa hedduu bira gahuu kan dandaΓÇÖu kami?\\', 'answer' => '\'Diraamaa raadiyoo\\', 'explanation' => '\'Raadiyoon baadiyyaa fi magaalaa keessatti salphaatti waan argamuuf',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Diraamaa manaan alaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Diraamaa televijiinii\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Diraamaa waltajjii\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Diraamaa raadiyoo\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Jaargocha (Plot) ilaalchisee yaanni sirrii hintaane kami?\\', 'answer' => '\'Seenaa raawwate qofa walduraa duubaan kan dhiyeessudha\\', 'explanation' => '\'Jaargochi seenaa raawwate qofa tartiiba yeroon dhiyeessuu osoo hin taane',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Seenaa raawwate qofa walduraa duubaan kan dhiyeessudha\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Gochaalee walduraa duuba seenaatiin seeneffamudha\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Seenaa inni ijoon akka guddataa deemu godha\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Akka lafee dugdaa asoosamaatti ilaallama\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Walaloon "Jirraa jirtuu..." jedhu boΓÇÖoo (lines) meeqa qaba?\\', 'answer' => '\'Afur\\', 'explanation' => '\'Walaloon dhiyaate kun sararoota ykn bo\'oowwan afur (4) of keessaa qaba.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Afur\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Shan\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Lama\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Sadi\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Adeemsa hiika balΓÇÖisuu kan agarsiisu kami?\\', 'answer' => '\'c\\', 'explanation' => '\'Hiika bal\'isuun (semantic features) jecha tokko amaloota isaa (+) fi (-) fayyadamuun fageessanii hiikuudha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Muka: jirma', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Leenca:bineensa bosonaa', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Obboleessa: + dargaggeessa', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Kophee: kan dhiiraa', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Fufii ΓÇôoota jedhu maxxanfachuu/fufachuurratti kanneen eeraman irraa jijjiirama agarsiisuun kan fufatu', 'answer' => '\'Biyya\\', 'explanation' => '\'c\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Saree\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Harree\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Biyya\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Barsiisaa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Ati osoo gaazexeessaa taatee qajeelfamoota afgaaffii milkaΓÇÖaawaa gaggeessuuf filannoowwan armaan gadii keessaa isa kam hojiirra oolchita?\\', 'answer' => '\'Gaaffii qopheessuufi yaadannoo qabachuutu narraa eegama\\', 'explanation' => '\'Afgaaffiin milkaa\'aan qophii duraa',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Akkan gabaasaa taΓÇÖe ofibsuu nan barbaachisu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Gaaffilee yeroon gaafaadhu akka qorataa fakkeesseen gaafadha\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Gaaffii qopheessuufi yaadannoo qabachuutu narraa eegama\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Gaaffilee sassalphoo gonkuma hin gaafadhu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Kanneen armaan gadii keessaa iddattoo baayyee kan hingargaaramne kami?\\', 'answer' => '\'Amerikaan dhimma keessoo biyyoota hedduu keessa maaliif seenti?\\', 'explanation' => '\'Gaaffiin waa\'ee dubbi keessoo Ameerikaa bal\'inaan odeeffannoo madda garaagaraa irraa sassaabuu gaafata malee iddattoo (sampling) muraasa irratti hin hunda\'u.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Namoota walitti buΓÇÖiinsaan naannoo isaanirraa buqqaΓÇÖanii gargaarsa barbaadan\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Qotee bultoonni sanyii filatamaa fayyadaman maal fakkaata?\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Dubartoota biyya Arabaa deemanii miidhaan qaamaa irra gahe\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Amerikaan dhimma keessoo biyyoota hedduu keessa maaliif seenti?\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Qorannoo ilaalchisee kan soba taΓÇÖe kami?\\', 'answer' => '\'Argannoon tokko kan biraatiin fashalaaΓÇÖaa deemuu hinqabu\\', 'explanation' => '\'Qorannoon adeemsa saayinsaawaa waan ta\'eef',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Beekumsi haaraa tokko kan ittiin argamuudha\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Argannoon tokko kan biraatiin fashalaaΓÇÖaa deemuu hinqabu\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Ragaa walitti qabachuu', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Adeemsa saayinsaawaa rakkoon tokko ittiin furamuudha\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Kanneen armaan gadii keessaa faayidaa qorannoo hariiroo hawaasaa kan hintaane kami?\\', 'answer' => '\'Fedhii dhaabbatichaa qofa guutuuf\\', 'explanation' => '\'Hojiin PR fedhii dhaabbatichaa qofa guutuu osoo hin taane',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Hoggansa keessatti amanamummaa cimsuuf\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Raawwii hojii hariiroo hawaasaa madaaluudhaaf\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'MilkaaΓÇÖina madaalaa deemuuf\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Fedhii dhaabbatichaa qofa guutuuf\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Afwalaloon "Maaliif hin falmannee..." jedhu faayidaa walaloo kamii itti oolu dandaΓÇÖa?\\', 'answer' => '\'Ilaalcha eenyummaa/ sabboonummaa cimsa\\', 'explanation' => '\'Walaloon kun seenaa fi gootummaa gootota Oromoo waan kaasuuf eenyummaa fi sabboonummaa cimsachuuf gargaara.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Galmee agarsiiftuu seenaati\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Ilaalcha eenyummaa/ sabboonummaa cimsa\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Ibsitu haala umamaati\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Duudhaa', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Tooftaawwan dhiyeessa walaloo keessaa waloon sababoota adda addaatiif duraa duuba jechootaa waljala dabarsuun unka addaa uumee itti fayyadamuu isaa kan agarsiisu kami?\\', 'answer' => '\'Garagalchoo (Inversion)\\', 'explanation' => '\'Garagalchoon (Inversion) unka idilee himaa (S-O-V) jijjiiruun miira walaloo cimsuuf tajaajila.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Garagalchoo (Inversion)\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Jechoota Duriitti (classical words)\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Haquu (Omission)\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Xuqseena (Allusion)\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Gochimni dhufeera jedhu', 'answer' => '\'Dhamsaga haquu\\', 'explanation' => '\'c\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Birsaga haquu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Waljafuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Dhamsaga haquu\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Saaguu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Obboo Badhaasoon gabaa bahee erga sangaa gurguratee booda mana xaasaan balbala irratti gadigaragaltee fannifamte tokko seene. Walqunnamtii kana keessatti toorri (chaanaliin) kami?\\', 'answer' => '\'Xaasaa\\', 'explanation' => '\'Mallattoon "Xaasaa balbala irratti fannifamte" sun akka chaanaaliitti odeeffannoo "bakka farsoo" ta\'uu isaa dabarsiti.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Mana farsoo\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Sangaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Obboo Badhaasoo\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Xaasaa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Bakkeen (position) namni tokko gita hawaasummaa keessatti qabu maal akka taΓÇÖe lugni nutti agarsiisu kan ___________ti\\', 'answer' => '\'Hawaasummaa\\', 'explanation' => '\'Lugni hawaasummaa (sociolect) garaagarummaa afaanii gita hawaasummaa',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Dhimmaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Hawaasummaa\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Biyyaaleessummaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Naannummaa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Kanneen armaan gadii keessaa tokko piriinsiippiloota naamusa gaazexeessummaa miti\\', 'answer' => '\'Beekamtii qabaachuun\\', 'explanation' => '\'Beekamtii qabaachuun fedhii dhuunfaati malee naamusa ogummaa gaazexeessummaa (ethics) keessatti hin hammatamu.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Madaalummaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Sirrummaa Haqummaafi\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Dhugaa barbaaduufi gabaasuu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Beekamtii qabaachuun\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Qaacceessa ayyaaneeffannaa sirna Ateetee irratti nama qorannoo gaggeessuu barbaadu tokkoof malli iddattoo filatamaa taΓÇÖe kami?\\', 'answer' => '\'Iddatteessuu miticarraa akkaayyoo\\', 'explanation' => '\'Sirni Ateetee amantii fi aadaa muraasa qofa waan taΓÇÖeef',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Iddatteessuu miticarraa akkaayyoo\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Iddatteessuu carraa salphaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Iddatteessuu carraa sirna qabeessaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Iddatteessuu carraa ramaddii\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Jechi birsaga sadiirraa ijaarameefi birsagoonni sadeenuu cufaa ofirraa qaban kami?\\', 'answer' => '\'Walmorman\\', 'explanation' => '\'Jechi "Wal-mor-man" birsaga sadii (Wal, mor, man) qaba; sadeenuu dubbatamaan (consonant) waan xumuramaniif cufaadha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Kormammuu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Birbirsa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Waddeessa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Walmorman\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Ogeessi hariiroo hawaasaa tokko beekumsa qabuun hawaasa tajaajiluuf maaltu irraa eeggama?\\', 'answer' => '\'Barnoota gahaafi naamusa ogummicha irraa egamu qabaachuu qaba\\', 'explanation' => '\'Ogeessi PR kamiyyuu barnoota ogummaa fi naamusa (ethics) hojichaaf barbaachisu qabaachuu qaba.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Qabeenya guddaa qabaachuu qaba\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Abbootii aangoo waliin hariiroo cimaa qabaachuu qaba\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Mootummaa waliin hariiroo cimaa qabaachuu qaba\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Barnoota gahaafi naamusa ogummicha irraa egamu qabaachuu qaba\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Faayidaa yoomessa asoosamaa dheeraa kan hintaane kami?\\', 'answer' => '\'Waldiddaa baayΓÇÖisa\\', 'explanation' => '\'Yoomessi (setting) amala namfakkii fi dhugoomuun asoosamaa cimsa malee',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Amala namfakkii mulΓÇÖisa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Seenaa dhiyaatu sanatti caasaa hora\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Dhugoomuun akka horatu gargaara\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Waldiddaa baayΓÇÖisa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Ati akka barataa ogbarruutti qooddattoota asoosama tokkoo irratti xiinxala gadi fageenyaa gaggeessuuf osoo kaatee qabxiilee armaan gaditti dhiyaatan keessaa hojii kanaaf kan si hingargaarre kami?\\', 'answer' => '\'Waan qooddattoonni biraa jedhan qofa fudhachuu\\', 'explanation' => '\'Xiinxala namfakkii keessatti waan namfakkiin biraa jedhu qofa fudhachuun ragaa guutuu hin taΓÇÖu; amala isaa gochaan madaaluutu filatama.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Odeeffannoo waaΓÇÖee eenyummaa qooddattootaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Waan qooddattoonni biraa jedhan qofa fudhachuu\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Amala taΓÇÖanii fi akkaataa dubbii isaanii\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Adeemsaafi sadarkaalee qooddattoonni hordofan\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Akaakuuwwan gaazexeessummaa misoomaa ilaalchisee kan adda taΓÇÖe kami?\\', 'answer' => '\'MilkaaΓÇÖina gaariifi adeemsa milkaaΓÇÖinaa qofatu gabaafama\\', 'explanation' => '\'Gaazexeessummaa misoomaa keessatti milkaaΓÇÖina qofa osoo hin taane',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'MilkaaΓÇÖina gaariifi adeemsa milkaaΓÇÖinaa qofatu gabaafama\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Odeeffannoo mootummarraa gara hawaasaa dabarsa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Gochaawwan adeemsa guddinaa danqan ni gabaafamu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Jaataniin misooma biyyaa deeggaramee gabaafama\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Asoosama kana keessatti akaakuun waldiddaa muulΓÇÖatu kami?\\', 'answer' => '\'Waldiddaa namaafi sammuu isaa\\', 'explanation' => '\'Namni asoosama keessatti ofii isaa gaaffii of gaafatu ("maal na fayyada?") waldiddaa sammuu (internal conflict) agarsiisa.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Waldiddaa namfakkiifi namfakkii\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Waldiddaa namaafi sammuu isaa\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Waldiddaa namfakkiifi hawaasaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Waldiddaa namaafi uumama\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Keeyyata barreessuu keessatti barreessaan muuxannoo hinqabne hima ijoo bakka kam yoo qubachiise irracaalaatti gaarii taΓÇÖa?\\', 'answer' => '\'Jalqaba keeyyatichaarratti\\', 'explanation' => '\'Barreessaan muuxannoo hin qabne hima ijoo jalqaba irratti yoo kaaΓÇÖe yaada isaa qindeessuuf salphaa taΓÇÖaaf.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Jalqaba keeyyatichaarratti\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Xumura keeyyataarratti\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Jalqabaafi xumura keeyyataarratti\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Gidduu keeyyataarratti\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'ΓÇ£IfaΓÇ¥ jedhee ΓÇ£dukkanaΓÇ¥ yoo jedhe', 'answer' => '\'Faallaa qaraa\\', 'explanation' => '\'b\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Faallaa waliin deemaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Faallaa qaraa\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Faallaa sadarkeessaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Faallaa hirkataa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Biyyoota armaan gadii keessaa modeelii afaan karoorsuu kanoonikaal kan mijataa hintaaneef kami?\\', 'answer' => '\'Itiyoophiyaa\\', 'explanation' => '\'Itiyoophiyaan biyya afaan hedduu (multilingual) waan taateef',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Itiyoophiyaa\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Somaaliyaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Chaadii\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Faransaay\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Qoqqooddii xiinhiikaa keessatti', 'answer' => '\'Xiinhiika hawaasummaa\\', 'explanation' => '\'c\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Xiinhiika wixinee\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Xiinhiika mijatiinsa agarsiistuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Xiinhiika hawaasummaa\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Xiinhiika akkeessuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Jechoota Afaan Oromoo armaan gadii keessaa jechi mala yaasaatiin uumame kami?\\', 'answer' => '\'BalΓÇÖina\\', 'explanation' => '\'Jechi "BalΓÇÖina" jedhu hundee "BalΓÇÖaa" jedhurraa dabalata (suffix) "-ina" fayyadamuun mala yaasaan uumame.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Awwaaldiigeessa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'BalΓÇÖina\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Kukkutuu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Xiinjecha\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Komunikeeshinii afaanii ilaalchisee kan soba taΓÇÖe kami?\\', 'answer' => '\'Komunikeeshinii miti-afaanii itti makanii gargaaramuun dhorkaadha\\', 'explanation' => '\'Komunikeeshiniin miti-afaanii (non-verbal) komunikeeshinii afaanii waliin makamee gargaaruun dhorkaa osoo hin taane',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Jireenya', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Komunikeeshinii miti-afaanii itti makanii gargaaramuun dhorkaadha\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Sagaleelee dubbii qindeessuun fayyadama\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Garaagarummaan afaanota keessatti mulΓÇÖatu hubannoo namootaa daangessuu dandaΓÇÖa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Garee jechootaa Afaan Oromoo irratti hundaaΓÇÖuun himni dhugaa taΓÇÖe kami?\\', 'answer' => '\'Maqaan akka maqibsaatti tajaajiluu nidandaΓÇÖa\\', 'explanation' => '\'Afaan Oromoo keessatti maqaan (noun) tajaajila maqibsaa (adjective) biqilsuun tajaajiluu ni dandaΓÇÖa.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Maqaan akka maqibsaatti tajaajiluu nidandaΓÇÖa\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Durduubeewwan jechoota qabiyyee jalatti ramadamu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Gochimni akkaataa gochi tokko itti raawwate ibsa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Maqibsi gochima yoo ibsu gochimni maqaa ibsa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Moodeelota hariiroo hawaasaa keessaa dhaabbataafi hawaasa gidduutti walhubannoon waliinii akka jiraatu gochuudhaaf kan gargaaru kam?\\', 'answer' => '\'Moodeela walgitaa kal-lamee\\', 'explanation' => '\'Modeelli walgitaa kal-lamee (Two-way symmetrical model) dhaabbataa fi hawaasa gidduutti maree fi walhubannoo uuma.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Moodeela walgitaa kal-lamee\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Moodeela miti-walgitaa kal-lamee\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Moodeela odeeffannoo hawaasaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Moodeela beeksisuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'ΓÇ£Haacaaluu Hundeessaa goota namaa ture.ΓÇ¥ Hima kana keessatti gosti gaalee gurraacheffame (goota namaa) maali?\\', 'answer' => '\'Gaalee maqaa\\', 'explanation' => '\'ΓÇ£Goota namaaΓÇ¥ gaalee maqaa (Noun Phrase) dha',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Gaalee durduubee\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Gaalee maqaa\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Gaalee gochimaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Gaalee maqibsii\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Itiyoophiyaan gama dinagdeefi siyaasaan biyyoota biroo wajjin salphaatti walbaruufi qaroomina saayinsiifi teknooloojii waljijjiruuf Afaan Ingilizii akka afaan hojii biyyaatti osoo fudhatte ayidooloojiin kuni maal jedhama?\\', 'answer' => '\'Addunyummaa\\', 'explanation' => '\'Addunyummaa (Internationalism) ilaalcha afaan addunyaa irratti beekamtii qabu tokko dhimma dorgommii fi teknooloojiitiif fayyadamuu deeggarudha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Danoomina\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Vernakulaarayizeeshinii\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Naashinaliziimii\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Addunyummaa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Afwalaloon armaan olitti kenname kuni haalawwan dubbii keessatti isaa kam jalatti ramadama?\\', 'answer' => '\'Wanteessuu/Hasaasee\\', 'explanation' => '\'Afwalaloon kun "Wanteessuu/Hasaasee" (Allusion) jalatti ramadama',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Wanteessuu/Hasaasee\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Miti hee/Sobdhugaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Bakkasaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Habalaka\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Afgaaffii ilaalchisee kan soba taΓÇÖe kami?\\', 'answer' => '\'Yeroo gabaabaa fudhata\\', 'explanation' => '\'Afgaaffiin (Interview) yeroo baayΓÇÖee qophii fi gaggeessuuf yeroo dheeraa fudhata; "yeroo gabaabaa fudhata" kan jedhu dogoggora.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Odeeffannoo sirritti argamsiisuu dandaΓÇÖa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Odeeffannoo kan kennu bilisa taΓÇÖee hirmaachuu dhiisuu dandaΓÇÖa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Dandeettii dubbisuu hin gaafatu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Yeroo gabaabaa fudhata\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Akaakuuwwan namfakkii keessaa jalqabaa hanga dhuma seeneffama tokkootti kan deemuufi irra caalaa ergaa seeneffama tokkoo qabatee kan deemu kami?\\', 'answer' => '\'Namfakkii guddaa\\', 'explanation' => '\'Namfakkii guddaa (Major/Protagonist) seeneffama keessatti shoora olaanaa qaba akkasumas jalqabaa hanga dhumatti jira.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Namfakkii joonjaΓÇÖaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Namfakkii raatuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Namfakkii xixiqqoo\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Namfakkii guddaa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Hiika xiinxaluu keessatti xiyyeeffannoon isaa inni guddaan haasaa kan taΓÇÖe', 'answer' => '\'Xiinhaala/qordubbii\\', 'explanation' => '\'d\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Xiinhiika\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Xiinhimaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Xiinjecha\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Xiinhaala/qordubbii\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Bakse jedhee baske yoo jedhe', 'answer' => '\'Waljafuu\\', 'explanation' => '\'b\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Saaguu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Waljafuu\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Haquu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Birduma\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Kanneen armaan gadii keessaa kan dhamjecha lama ofkeessaa qabu kami?\\', 'answer' => '\'Jabbilee\\', 'explanation' => '\'ΓÇ£JabbileeΓÇ¥ dhamjecha lama qaba: ΓÇ£JabbiΓÇ¥ (hundee) + ΓÇ£-leeΓÇ¥ (baayΓÇÖina).\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Haamilee\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Shan\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Jabbilee\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Sagalee\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Hojii Hariiroo hawaasaa ilaalchisee yaanni dogoggora qabu kami?\\', 'answer' => '\'Hojii qunnamtiin odeeffannoo isaa kal-tokkee taΓÇÖeedha\\', 'explanation' => '\'Hariiroon hawaasaa (PR) qunnamtii kal-lamee (two-way) dha; "kal-tokkee" (one-way) taΓÇÖuun isaa dogoggora.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Hojii akka tasaatti yeruma sana raawwatamee xumuramee miti\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Hojii itti karoorfameefi itti fuufiinsaan raawwatamuudha\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Galma gahiinsa kaayyoo dhaabbata tookkootiif hojiilee hojjataman\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Hojii qunnamtiin odeeffannoo isaa kal-tokkee taΓÇÖeedha\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Kanneen armaan gadii keessaa mala iddeessuun hiika kan gonfachiisu kami?\\', 'answer' => '\'Intala mudhii sonsaa\\', 'explanation' => '\'ΓÇ£Intala mudhii sonsaaΓÇ¥ mala iddeessuu (Metaphor) dha; "akka" malee mudhii intalaa fi sonsaa walitti dhufeenyaan ibsa.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Intala mudhii sonsaa\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Intala akka leemmanaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Intala abbaa fakkaattu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Intala sinboo qabdu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'ΓÇ£Dhugaan suuta tirattiΓÇ¥ Hima kana keessatti gochibsi gurraacheffame (suuta)', 'answer' => '\'Gochibsa haalaa\\', 'explanation' => '\'d\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Gochibsa suutaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Gochibsa bakkaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Gochibsa yeroo\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Gochibsa haalaa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Caacculee walaloo keessaa sararoonni boΓÇÖoo walaloo tokkoo yookan buufataa walqixa dheerachuu akkasumas', 'answer' => '\'Safara (Meter)\\', 'explanation' => '\'c\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Marmaartuu (Refrain)\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Suura (Image)\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Safara (Meter)\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Dhiikkisa (Rhythm)\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Diraamaan tokko waltajjiirratti jamaaf akka dhiyaatu meeshaaleefi maallaqa barbaachisu hundumaa kan guutu eenyu?\\', 'answer' => '\'Qopheessaa (proodusera)\\', 'explanation' => '\'Qopheessaa (Producer) nama bajataa fi meeshaalee diraamaa tokkoof barbaachisu dhiyeessudha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Ogeessaa suursagalee\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Qopheessaa (proodusera)\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Daayireektara\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Barreessaa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Kanneen dhiyaatan keessaa amala sagalee /m/ kan agarsiisu kami?\\', 'answer' => '\'a\\', 'explanation' => '\'Sagaleen /m/ "Hidh-lamee" (bilabial)',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Hidh-lamee', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Irgee', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Laagee', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Hidh-lamee', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Gaazexeessaan tokko osoo afgaaffii hineegalin dura dhimmoota raawwachuu qabu jalatti kan hinramadamne kami?\\', 'answer' => '\'Maqaa guutuu of beeksisuu\\', 'explanation' => '\'Osoo afgaaffii hin jalqabin dura eenyummaa ofii beeksisuun qophii duraa osoo hin taane',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'GaΓÇÖee hojii isaa ibsuu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Bakka hojii addeessuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Galma odeeffannoo irratti barbaaduu ibsuu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Maqaa guutuu of beeksisuu\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Ati osoo gaazexeessaa taatee seenaaa', 'answer' => '\'Afgaaffii dhuunfaa\\', 'explanation' => '\'b\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Afgaaffii garee\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Afgaaffii dhuunfaa\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Afgaaffii paanaalii\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Afgaaffii gartuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Firsagaaf dhamsaga yoo jenne', 'answer' => '\'Xiinjecha\\', 'explanation' => '\'a\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Xiinjecha\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Dhamsaga\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Dhamjecha\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Xiimsaga\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Yeroo ammaa kana sababoota adda addaan kan kaΓÇÖe gosti qorannoo baayΓÇÖee hojiirra oolaa hinjirre adda baasi\\', 'answer' => '\'Qorannoo seenawaa\\', 'explanation' => '\'Qorannoon seenawaa (Historical Research) yeroo baayΓÇÖee ragaalee durii irratti xiyyeeffata; qorannoowwan birootti dorgomuun hojiirra ooluun isaa xiqqaadha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Qorannoo mana kitaabaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Qorannoo yaalii\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Qorannoo addeessaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Qorannoo seenawaa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Afwalaloon kuni caacculeewwan walaloo (poetic devices/figures) armaan gaditti dhiyaatan keessaa isa kam buΓÇÖuureeffatee barreeffame?\\\\n"Ijaarii ijaarsisii kan nugusni jaalatu taabotaa\\\\nIrree naaf boraasisi morma tee jalaan natti dhaamotaa"\\', 'answer' => '\'Deddeebbii Dubbifamaa Duraa (Alliteration)\\', 'explanation' => '\'Sarara duraa irratti sagaleen "i" fi "j" deddeebiΓÇÖee jira; kuni "Deddeebbii Dubbifamaa Duraa" (Alliteration) dha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Deddeebbii Dubbifamaa (Consonance)\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Deddeebbii Dubbifamaa Duraa (Alliteration)\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Deddeebbii/Durdura Dubbachiiftuu (Assonance)\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Waraabbii Sagalee (Onomatopia)\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Adeemsa walqunnamtii keesstti hiika kan itti kennu eenyu?\\', 'answer' => '\'Namoota\\', 'explanation' => '\'Walqunnamtii keessatti hiika kan kennu (decode kan godhu) "Namoota" (ergaa fudhattuu) dha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Yoomeessa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Mallattoolee\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Namoota\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Haalawwan\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Biyyoonni Afrikaa hedduun afaan isaanii filatanii waaltineessuu dhiisanii afaanota koloneeffattoota isaanii afaan hojii godhanii kan labsan maaliif?\\', 'answer' => '\'Rakkina uumamuu dandaΓÇÖu baqachuuf\\', 'explanation' => '\'Sababni guddaan waldhabdee fi rakkina uumamuu dandaΓÇÖu (unstable ethnic politics) baqachuufi.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Rakkina uumamuu dandaΓÇÖu baqachuuf\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Afaanota waaltineessuuf hanqinni hayyoota xiinqooqaa waan jiruuf\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Akka meesha walqunnamtiitti afaan kolonii fayyadamuun rakkoo waan hinqabneef\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Afaan guddate dhiisanii kan biraa guddisuuf yaaluun dadhabsiisaa waan taΓÇÖeef\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Himoota armaan gaditti barreeffaman keessaa kan walqunnamtii nam-lamee jalatti hinramadamne adda baasi\\', 'answer' => '\'Haasaa barsiisaan kutaa keessatti godhu\\', 'explanation' => '\'Barsiisaan kutaa keessatti haasaΓÇÖuun walqunnamtii garee ykn "Public speaking" jalatti ramadama; nam-lamee (interpersonal) miti.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Konkolaachisaafi gargaaraan isaa waaΓÇÖee poolisii tiraafikaa haasaΓÇÖuu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Haasaa barsiisaan kutaa keessatti godhu\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Haatii muca isheetiin keekii siifkennuu jennaan morma isaa bitaa mirga naanneessuu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'WalgaΓÇÖii keessatti yaada amansiisaan mormuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Xiinxala (critical analysis) yoomeessa asoosama tokkoo gama yerootiin gaggeessuun fayidaa akkamii qaba?\\', 'answer' => '\'Seenichi jalqabee xumuramuuf yeroo hagam akka fudhate mulΓÇÖisuuf\\', 'explanation' => '\'Yoomeessi yeroo (Time setting) seenichi jalqabee hamma xumuramutti yeroo hagam akka fudhate mulΓÇÖisa.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Qooddattoota jidduutti gama kamiin waldiddaan akka uumame tilmaamuuf\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Seenichi jalqabee xumuramuuf yeroo hagam akka fudhate mulΓÇÖisuuf\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Odeeffannoo waaΓÇÖee eenyummaa qoddattootaa tilmaamuuf\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Qooddattoonni asoosama tokkoo qooda kennameefi hojjete sana haala kamiin akka hojjetee tilmaamuuf\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Afaanonni lammiilee Itiyoophiyaa hedduun afaan hojiifi barnootaa akkasumas afaan manneen murtii ittiin hojjetu taΓÇÖanii kan turan yoom?\\', 'answer' => '\'Baroota shanan Xaaliyaaniin biyyattii qabde\\', 'explanation' => '\'Baroota shanan Xaaliyaaniin biyyattii qabatte keessa afaanonni saba adda addaa tajaajila mootummaaf oolaa turan.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Baroota shanan Xaaliyaaniin biyyattii qabde\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Yeroo Mootii Miniliik\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Yeroo Mootii Tewoodros\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Yeroo Mootii Yohaannis IV\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Taatoo guddaan yeroo baayΓÇÖee kan moΓÇÖamu gosa diraamaa _________ keessatti\\', 'answer' => '\'Tiraajedii\\', 'explanation' => '\'Diraamaa "Tiraajedii" (Tragedy) keessatti taatoon guddaan carraa hammaan ykn kufaatiin xumurama.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Tiraajiikoomeedii\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Koomeedii\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Tiraajedii\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Meeloodiraamaa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Barruu guutuun keeyyatarraa maaliin adda taΓÇÖuu dandaΓÇÖa?\\', 'answer' => '\'BalΓÇÖina qabiyyeen\\', 'explanation' => '\'Barruun guutuun (Essay/Text) keeyyata tokko ol waan qabuuf "BalΓÇÖina qabiyyeetiin" adda baΓÇÖa.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Gosoota inni qabuun\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Tartiiba qindoominaan\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'BalΓÇÖina qabiyyeen\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Caasaa irraa ijaaramuun\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Gaalee "sangaa foonii guddaa" jedhu keessatti', 'answer' => '\\', 'explanation' => '\'b\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Sangaan mataa gaalichaa yootaΓÇÖu', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Sangaan mataa gaalichaa yootaΓÇÖu', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Foon mataa gaalichaa yootaΓÇÖu', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Guddaan mataa gaalichaa yootaΓÇÖu', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Qorannoo gaggeessuu keesstti odeeffennitoota hunda fudhachuu dhiisanii iddattoodhan daangeessuun maaliif barbaachise?\\', 'answer' => '\'Qabeenya fixuu malee buΓÇÖaa addaa waan hinfinneef\\', 'explanation' => '\'Odeeffannoo hunda walitti qabuun "Qabeenya (yeroo, maallaqa) fixuu malee buΓÇÖaa addaa" waan hin fenneefi.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Yeroo gabaabatti xumuramuu waan hindandeenyeef\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Odeefkennitoonni heyyamamoo yoo taΓÇÖuu dhiisan qorannichi waan guufatuuf\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Odeefkennitoonni dhimma adda addaatiin nuffuu waan dandaΓÇÖaniif\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Qabeenya fixuu malee buΓÇÖaa addaa waan hinfinneef\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Walaloon "Finfinnee loon geessanii..." jedhu kuni faayidaa walaloo armaan gadii keessaa isa kamiif ooluu dandaΓÇÖa?\\', 'answer' => '\'Galmee agarsiiftuu jireenyaa taΓÇÖuusaa\\', 'explanation' => '\'Walaloon kuni seenaa fi jireenya sabaa waan calaqqisiisuuf "Galmee agarsiiftuu jireenyaa" (Record: Reflexive) dha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Duudhaa: Sona Safuu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Ibsitu haala ummamaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Ibsituu namoomaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Galmee agarsiiftuu jireenyaa taΓÇÖuusaa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Amala keeyyata gaarii kan hintaΓÇÖiin kami?\\', 'answer' => '\'Sadarkaa barreessuun duraa\\', 'explanation' => '\'"Sadarkaa barreessuun duraa" amala keeyyata dhumateen ibsamu osoo hin taane adeemsa barreessuuti.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Walqabsiiftootatti dhimma bahuu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'YaaΓÇÖinsa yaadaa qabaachuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Sadarkaa barreessuun duraa\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Tokkummaa qabaachuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Obboo Bulchaan odeeffannoo dabalataa gaafachuun isaa adeemsalee ergaa hubachuu kamirra jiraachuu isaa agarsiisa?\\', 'answer' => '\'Filachuu\\', 'explanation' => '\'Odeeffannoo filachuu fi dhimma dhuunfaa waliin walitti fiduun "Filachuu" (Selection) keessatti ramadama.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Filachuu\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Murteessuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Kan ofii taasuu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Miiraan simachuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\' "Haacaaluu Hundeessaa goota namaa ture" Hima kana keessatti gosti gaalee gurraacheffame (goota namaa)', 'answer' => '\'Gaalee maqaa\\', 'explanation' => '\'b\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Gaalee gochimaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Gaalee maqaa\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Gaalee maqibsii\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Gaalee durduubee\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Walaloon "Jirraa jirtuu hin jenne..." jedhu kun boΓÇÖoo meeqa qaba?\\', 'answer' => '\'Afur\\', 'explanation' => '\'Walaloon kun sararoota (lines) afur of keessaa qaba.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Shan\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Afur\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Lama\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Sadi\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Ati osoo ogeessa hariiroo hawaasaa taatee filannoowwan armaan gadii keessaa isa kam hojiirra oolchita?\\', 'answer' => '\'Ilaalcha gaarii dhaabbatichaafi hawaasa gidduutti uumuu\\', 'explanation' => '\'Hojiin ogeessa hariiroo hawaasaa (PR) inni guddaan dhaabbataa fi hawaasa gidduutti ilaalcha gaarii uumuudha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Ilaalcha gaarii dhaabbatichaafi hawaasa gidduutti uumuu\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Hojii daldala beeksisuu qofarratti hojjechuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Gurgurtaa omishaatiif qofa haala mijeessuu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Odeeffannoo dhugummaa hin qabneen namootaa amansiisuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Gosoota maqaa armaan gadii keessaa kan wantoota yaadaan jiraniif moggaafamu', 'answer' => '\'Maqaa killiyyaa\\', 'explanation' => '\'d\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Maqaa dhuunfaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Maqaa meeshaalee\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Maqaa gamtaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Maqaa killiyyaa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Dhufaatii diraamaa ilaalchisee kan dhugaa taΓÇÖe kami?\\', 'answer' => '\'Gochoota ayyaaneffannaan walqabata\\', 'explanation' => '\'Diraamaan jalqaba irratti gochoota amantii fi ayyaaneffannaa (Rituals) waliin walqabata.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Kaayyoon isaa duraa barsiisuu caalaa bashannansiisuuf ture\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Gochoota ayyaaneffannaan walqabata\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Seenaa guddaa kan fudhatan biyyoota giddu gala bahaati\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Hammayyaan walqabata\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Obboo Badhaasoon gabaa bahee... mana xaasaan balbala irratti gadigaragaltee fannifamte tokko seene. Walqunnamtii kana keessatti toorri (chaanaliin) kami?\\', 'answer' => '\'Xaasaa\\', 'explanation' => '\' "Xaasaan" (sign/symbol) mana farsoo akka jiru agarsiisu sun meeshaa ergaan ittiin darbe (channel) dha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Mana farsoo\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Sangaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Obboo Badhaasoo\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Xaasaa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Caacculee walaloo keessaa sararoonni boΓÇÖoo walaloo tokkoo yookaan buufataa walqixa dheerachuu akkasumas yeroon sararoota sana dubbisuuf fudhatu walqixa taΓÇÖuufi baayΓÇÖinni birsagoota boΓÇÖoowwanii walmadaaluu isaanii kan agarsiisu kami?\\', 'answer' => '\'Safara (Meter)\\', 'explanation' => '\'Safara (Meter) jechuun walmadaalinsa birsagootaa fi dheerina sararoota walaloo jechuudha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Suura (Image)\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Safara (Meter)\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Dhiikkisa (Rhythm)\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Marmaartuu (Refrain)\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Gosoota xiinsagaa keessaa kan waaΓÇÖee bakka uumamaafi haala uumama sagaleelee dubbii qoratu maal jedhama?\\', 'answer' => '\'Xiinsaga uumamsaa\\', 'explanation' => '\'Xiinsaga uumamsaa (Articulatory Phonetics) bakka fi haala sagaleen dubbii itti uumamu qorata.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Xiinsaga darbinsaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Xiinsaga dhageettii\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Xiinsaga uumamsaa\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Xiinsaga sagalee\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Qorannoo qulqulleeffataa (qualitative) keessatti ragaalee walitti qabuuf kan gargaaru kami?\\', 'answer' => '\'Afgaaffii\\', 'explanation' => '\'Afgaaffiin (Interview) ragaalee qulqulleeffataa (qualitative data) funaanuuf mala buΓÇÖuuraati.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Afgaaffii\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Saba-himaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Madaallii\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Lakkoofsa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Biyyi tokko afaanota biyya ishee keessa jiran keessaa tokko filattee afaan hojii gochuun ishee maal jedhama?\\', 'answer' => '\'Afaan-tokkee\\', 'explanation' => '\'Imaammata "Afaan Tokkee" (Monolingual Policy) jedhama.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Danoomina\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Afaan-tokkee\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Afaan-lamee\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Waaltina\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Jechoota "Bareedduu" fi "Miidhagduu" gidduu walitti dhufeenyi jiru maali?\\', 'answer' => '\'Hiik-tokkee\\', 'explanation' => '\'Jechoonni kunniin hiika wal-fakkaataa waan qabaniif "Hiik-tokkee" (Synonymy) jedhamu.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Hiik-hedduu\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Faallaa\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Hiik-tokkee\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Moggaa\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Afaan Oromoo keessatti dubbachiiftuun "dheeraa" fi "gabaabaa" gidduu garaagarummaan jiru maali?\\', 'answer' => '\'Dheerina\\', 'explanation' => '\'Garaagarummaan isaanii "Dheerina" (Length/Duration) sagalee dubbachiiftuuti.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Bakka uumamaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Qooga\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Haala uumamaa\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Dheerina\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Adeemsa barreessuu keessatti dogoggora qubeewwanii fi seer-lugaa sirreessuun sadarkaa kamitti raawwatama?\\', 'answer' => '\'Gulaallii\\', 'explanation' => '\'Gulaallii (Editing) irratti dogoggorri qubeewwanii fi caasaa sirreeffama.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Gulaallii\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'Wixinee\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Yaada walitti qabuu\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Maxxansuu\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Mata-duree qorannoo gaarii tokko keessatti kan hin beekamne kami?\\', 'answer' => '\'Argannoo qorannichaa\\', 'explanation' => '\' "Argannoo qorannichaa" (Research findings) mata-duree keessatti hin dhiyaatu; inni erga qorannoon dhumateen booda dhufa.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Bakka qorannichaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Dhimma qoratamu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Namoota qorataman\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Argannoo qorannichaa\\', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'Caacculee asoosamaa keessaa bakka waldiddaan qofaa isaa ol-aantummaa itti argatuu fi furmaataaf deemu maal jedhama?\\', 'answer' => '\'Fiixee\\', 'explanation' => '\' "Fiixee" (Climax) bakka waldiddaan itti jabaatee gara furmaataa deemuudha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Seensa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Goolaba\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Fiixee\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Furmaata\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Hariiroo hawaasaa keessatti amanamummaan (Ethics) maaliif barbaachisa?\\', 'answer' => '\'Fudhatama argachuuf\\', 'explanation' => '\'Amanamuun dhaabbatichaaf fudhatama hawaasa biratti waan uumuufi.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Maallaqa argachuuf\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Fudhatama argachuuf\\', 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => '\'Beekamtii qofaaf\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Mormii hirΓÇÖisuuf\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Birsagoota walaloo keessatti ceeΓÇÖumsa sagalee (foot) jedhamuun kan beekamu kami?\\', 'answer' => '\'Iyaambikii\\', 'explanation' => '\' "Iyaambikii" (Iambic) gosa ceeΓÇÖumsa birsaga walaloo keessatti beekamudha.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Iyaambikii\\', 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => '\'BoΓÇÖoo\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Birsaga\\', 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => '\'Rami\\', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Walaloon bifa barreeffamaa kan biroorraa maaliin adda baΓÇÖa?\\', 'answer' => '\'Sabaqaafi safara qabaachuu\\', 'explanation' => '\'Walaloon "Sabaqa/Miira" (Emotion) fi "Safara" (Meter) qabaachuun isaa bifa barreeffamaa biroorraa adda isa taasisa.\\',
                'options' => [
                    ['label' => '\'a\\', 'text' => '\'Dheerina isaa\\', 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => '\'Barreeffama qofa taΓÇÖuu\\', 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => '\'Sabaqaafi safara qabaachuu\\', 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => '\'Seenessuu isaa\\', 'is_correct' => 0],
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
