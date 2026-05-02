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
            'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('questions')->where('exam_id', $examId)->delete();

        $questions = [
            [
                'question_text' => "\'Ergaan keeyyata kanaan darbuu dandaΓÇÖu", 'answer' => "\\", 'explanation' => "\'a\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Ariifachuun waa dagachuuf sababa taΓÇÖuu akka dandaΓÇÖu\\", 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => "\'Ariifachuun dafanii gahuuf gaarii akka taΓÇÖe\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Ariifachuun human milkaaΓÇÖinaa akka taΓÇÖe\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Ariifachuun human guddaa nama baasisuu akka dandaΓÇÖu\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Keeyyanni armaan olitti dhiyaate kun gosa keeyyataa kam jalatti ramadama?\\", 'answer' => "\'b\\", 'explanation' => "\'Keeyyanni kun waaΓÇÖee dhimma tokkoo ibsa balΓÇÖaa waan kennuuf keeyyata ibsaa (Expository) jedhama.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Keeyyata seenessaa\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Keeyyata ibsaa\\", 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => "\'Keeyyata amansiisaa\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Keeyyata addeessaa\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Keeyyaticha ilaalchisee kamtu sirriidha?\\", 'answer' => "\'d\\", 'explanation' => "\'Keeyyatichi ergaa isaa karaa milkaaΓÇÖina qabuun dhiyeessuu isaa irratti xiyyeeffata.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Keeyyatichi osoo hin goolabamiin hafe\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Keeyyatichi qunnama namootaarraa qindeeffame\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Keeyyatichi walqabsiiftuu heedduutti dhimma baheera\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Ergaan keeyyatichaa akkataa milkaaΓÇÖinaa agrsiisa\\", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\'Keeyyatichi fayyadama hima goolabaatiin yoo madaalamu", 'answer' => "\\", 'explanation' => "\'d\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Keeyyatichi hima goolabaa ofirraa hinqabu\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Hima ijootu akka hima goolabaatti tajaajile\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Himni goolabaa yaadicha banaa dhiise\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Keeyyatichi hima goolabaa bakka sirrii qubachiise\\", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\'Wole Soyinkaan digirii doktorummaa isaa yunivarsiitii kamii fudhate?\\", 'answer' => "\'b\\", 'explanation' => "\'Wole Soyinkaan digirii isaa Yunivarsiitii Leed (University of Leeds) irraa fudhate.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Yale\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Leed\\", 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => "\'Kembriij\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Sheffield\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Sababni Wole Soyinkaa itti hidhameef maal?\\", 'answer' => "\'c\\", 'explanation' => "\'Yeroo waraana siviilii Naayijeeriyaa nagaa buusuuf yaalii waan taasiseef mootummaan isa hidhe.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Ummata mootummaarratti waan kakaaseef\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Finciltoota mootummaaf odeeffannoo waan kenneef\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Waraanni dhaabbatee nagaan akka buΓÇÖu waan jedheef\\", 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => "\'Yunivarsiitiiwwan biyya alaa deddeemuu waan baayΓÇÖiseef\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Wole Soyinkaan yeroo ammamiiif hidhame?\\", 'answer' => "\'d\\", 'explanation' => "\'Wole Soyinkaan waggoota lamaaf (1967ΓÇô1969) mana hidhaa ture.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Waggaa tokkoof jiΓÇÖa kudhan\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Waggoota 20\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Waggoota 22\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Waggoota lama\\", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\'Dubbisa kanarraa wanti guddaan barattu maal?\\", 'answer' => "\'d\\", 'explanation' => "\'Dubbisichi dhugaa fi qajeelfama jireenyaaf dhaabbachuu fi biyya ofii jaallachuu barsiisa.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Afrikaadhaf dhimmi ogbarruufi manneen tiyaatiraa kan qananii akka taΓÇÖan\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Dhaabbilee garagaraa keessa hojjechuun dinagdeen ofcimsuu\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Abbootiin irree biyyoota Afrikaa yoo nama dhiibdee jalaa baqachuu\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Dhugaaf jiraachuufi biyya ofii jaalachuu\\", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\'Kitaabonni Wole Soyinkaa kan akkamii turan?\\", 'answer' => "\'d\\", 'explanation' => "\'Wole Soyinkaan hojiiwwan ogbarruu (Literature) kan akka diraamaa",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Kan seenaa\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Kan dinagdee\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Kan siyaasaa\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Kan ogbarruu\\", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\'Wole Soyinkaan kan hidhame yoom?\\", 'answer' => "\'c\\", 'explanation' => "\'Erga doktorummaa isaa fudhatee fi hojii ogbarruu keessatti hirmaachuu eegalee booda hidhame.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Osoo piroofeesera hintaΓÇÖin dura\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Yeroo barataa yunivarsiitii ture\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Erga doktorummaa isaa fudhatee booda\\", 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => "\'Dargaggeessa waggaa 20 taΓÇÖee\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Wolee Soyinkaan Afaan isaa dhiisee afaan Ingliiziin maaliif barreessaa ture?\\", 'answer' => "\'a\\", 'explanation' => "\'Soyinkaan ergaa isaa dubbistoota addunyaa mara biraan gahuuf afaan Ingliizii fayyadame.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Dubbistoota addunyaa bira qaqqabuuf\\", 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => "\'Biyyi Ingiliizii hanga doktorummaatti waan isaa barsiifteef\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Aangoo waan dhoowwataniif\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Hanqina dandeettii afaan Afrikaa waan qabuuf\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Gochimoota armaan gadii keessaa galumsa himaa keessatti yoo hintaane", 'answer' => "kan dhaabbiitti hiikuuf nama rakkisu kami?\\", 'explanation' => "\'d\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Hodhe\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Deeme\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Rafe\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Harma\\", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\'Waraana waliin waliinii Itoophiyaa keessatti gaggeeffamaa jiruufi miidhaa inni geessisaa jiru gabaasuun akaakuu oduu kam jalatti ramadda?\\", 'answer' => "\'a\\", 'explanation' => "\'Oduun waraanaa fi miidhaa isaa gabaasu \"Oduu Cimaa\" (Hard News) jedhamuun beekama.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Oduu cimaa\\", 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => "\'Oduu cimaafi salphaa taΓÇÖuu dandaΓÇÖa\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Ulaagaa oduu hin guutu\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Oduu salphaa\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Himoota armaan gadii keessaa himni tajaajila buΓÇÖuureffate kami?\\", 'answer' => "\'b\\", 'explanation' => "\'Himni \"Leensaa",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Aduun dhiite\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Leensaa", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Waan bishaan dheeboteef", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Boonsaan dhufee deebiΓÇÖe\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Ati osoo ogeessa hariiroo hawaasaa taatee gaagaΓÇÖamani dhaabbata sana irratti osoo hin muudatin dura maal raawwachuutu sirraa eegama?\\", 'answer' => "\'a\\", 'explanation' => "\'Hojiin PR inni guddaan rakkoo dhufuu danda\'u duraan dursee tilmaamuun akka inni hin uumamne ittisuudha.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Rakkoowwan sababa gaagaΓÇÖamichaan wal qabatanii gara fulduraa mudatan hambisuudhaaf carraaquu\\", 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => "\'Walitti dhufeenya sirriifi gaarii taΓÇÖe miidiyaa wajjiin uumuu\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Qaama mootummaafi dhaabbilee biroo iddoo gaagaΓÇÖamni itti muudate sanatti affeeruu\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'GaagaΓÇÖama mudateef miidiyaaleef odeeffannoo kennuuf\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Hima \"Biliseen qormaata dabarte\" jedhu keessatti dhamjechi hennaa agarsiiftu kami?\\", 'answer' => "\'b\\", 'explanation' => "\'Dhumtii \"-te\" jedhu gochi sun yeroo darbe keessatti raawwatamuu isaa (past tense) agarsiisa.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'-t-\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'-te\\", 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => "\'dabar-\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'-e\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Namoota kana jidduutti gosti walquunnamtii gufuu itti taΓÇÖe maal?\\", 'answer' => "\'c\\", 'explanation' => "\'Garaagarummaan hiika jechootaa (\"quufe\" vs \"nan nyadanyada\") aadaa fi naannoo irraa kan ka\'e gufuu walqunnamtii uume.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Haalaan caqasuu dhabuu\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Garaagarummaa afaanii\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Garaagarummaa aadaa\\", 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => "\'Dhiibbaa miira namootaa\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Gosoota diraamaa armaan gadii keessaa yeroo gabaabatti hawaasa hedduu bira gahuu kan dandaΓÇÖu kami?\\", 'answer' => "\'d\\", 'explanation' => "\'Raadiyoon baadiyyaa fi magaalaa keessatti salphaatti waan argamuuf",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Diraamaa manaan alaa\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Diraamaa televijiinii\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Diraamaa waltajjii\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Diraamaa raadiyoo\\", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\'Jaargocha (Plot) ilaalchisee yaanni sirrii hintaane kami?\\", 'answer' => "\'a\\", 'explanation' => "\'Jaargochi seenaa raawwate qofa tartiiba yeroon dhiyeessuu osoo hin taane",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Seenaa raawwate qofa walduraa duubaan kan dhiyeessudha\\", 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => "\'Gochaalee walduraa duuba seenaatiin seeneffamudha\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Seenaa inni ijoon akka guddataa deemu godha\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Akka lafee dugdaa asoosamaatti ilaallama\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Walaloon \"Jirraa jirtuu...\" jedhu boΓÇÖoo (lines) meeqa qaba?\\", 'answer' => "\'a\\", 'explanation' => "\'Walaloon dhiyaate kun sararoota ykn bo\'oowwan afur (4) of keessaa qaba.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Afur\\", 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => "\'Shan\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Lama\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Sadi\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Adeemsa hiika balΓÇÖisuu kan agarsiisu kami?\\", 'answer' => "\'c\\", 'explanation' => "\'Hiika bal\'isuun (semantic features) jecha tokko amaloota isaa (+) fi (-) fayyadamuun fageessanii hiikuudha.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Muka: jirma", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Leenca:bineensa bosonaa", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Obboleessa: + dargaggeessa", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Kophee: kan dhiiraa", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Fufii ΓÇôoota jedhu maxxanfachuu/fufachuurratti kanneen eeraman irraa jijjiirama agarsiisuun kan fufatu", 'answer' => "\\", 'explanation' => "\'c\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Saree\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Harree\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Biyya\\", 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => "\'Barsiisaa\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Ati osoo gaazexeessaa taatee qajeelfamoota afgaaffii milkaΓÇÖaawaa gaggeessuuf filannoowwan armaan gadii keessaa isa kam hojiirra oolchita?\\", 'answer' => "\'c\\", 'explanation' => "\'Afgaaffiin milkaa\'aan qophii duraa",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Akkan gabaasaa taΓÇÖe ofibsuu nan barbaachisu\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Gaaffilee yeroon gaafaadhu akka qorataa fakkeesseen gaafadha\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Gaaffii qopheessuufi yaadannoo qabachuutu narraa eegama\\", 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => "\'Gaaffilee sassalphoo gonkuma hin gaafadhu\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Kanneen armaan gadii keessaa iddattoo baayyee kan hingargaaramne kami?\\", 'answer' => "\'d\\", 'explanation' => "\'Gaaffiin waa\'ee dubbi keessoo Ameerikaa bal\'inaan odeeffannoo madda garaagaraa irraa sassaabuu gaafata malee iddattoo (sampling) muraasa irratti hin hunda\'u.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Namoota walitti buΓÇÖiinsaan naannoo isaanirraa buqqaΓÇÖanii gargaarsa barbaadan\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Qotee bultoonni sanyii filatamaa fayyadaman maal fakkaata?\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Dubartoota biyya Arabaa deemanii miidhaan qaamaa irra gahe\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Amerikaan dhimma keessoo biyyoota hedduu keessa maaliif seenti?\\", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\'Qorannoo ilaalchisee kan soba taΓÇÖe kami?\\", 'answer' => "\'b\\", 'explanation' => "\'Qorannoon adeemsa saayinsaawaa waan ta\'eef",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Beekumsi haaraa tokko kan ittiin argamuudha\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Argannoon tokko kan biraatiin fashalaaΓÇÖaa deemuu hinqabu\\", 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => "\'Ragaa walitti qabachuu", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Adeemsa saayinsaawaa rakkoon tokko ittiin furamuudha\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Kanneen armaan gadii keessaa faayidaa qorannoo hariiroo hawaasaa kan hintaane kami?\\", 'answer' => "\'d\\", 'explanation' => "\'Hojiin PR fedhii dhaabbatichaa qofa guutuu osoo hin taane",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Hoggansa keessatti amanamummaa cimsuuf\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Raawwii hojii hariiroo hawaasaa madaaluudhaaf\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'MilkaaΓÇÖina madaalaa deemuuf\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Fedhii dhaabbatichaa qofa guutuuf\\", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\'Afwalaloon \"Maaliif hin falmannee...\" jedhu faayidaa walaloo kamii itti oolu dandaΓÇÖa?\\", 'answer' => "\'b\\", 'explanation' => "\'Walaloon kun seenaa fi gootummaa gootota Oromoo waan kaasuuf eenyummaa fi sabboonummaa cimsachuuf gargaara.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Galmee agarsiiftuu seenaati\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Ilaalcha eenyummaa/ sabboonummaa cimsa\\", 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => "\'Ibsitu haala umamaati\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Duudhaa", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Tooftaawwan dhiyeessa walaloo keessaa waloon sababoota adda addaatiif duraa duuba jechootaa waljala dabarsuun unka addaa uumee itti fayyadamuu isaa kan agarsiisu kami?\\", 'answer' => "\'a\\", 'explanation' => "\'Garagalchoon (Inversion) unka idilee himaa (S-O-V) jijjiiruun miira walaloo cimsuuf tajaajila.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Garagalchoo (Inversion)\\", 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => "\'Jechoota Duriitti (classical words)\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Haquu (Omission)\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Xuqseena (Allusion)\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Gochimni dhufeera jedhu", 'answer' => "jechoota dhufeefi jira jedhan irraa tolfame. Tooftaa kana keessatti adeemsi walbaqannaa (dissimilation) hojiirra oole kami?\\", 'explanation' => "\'c\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Birsaga haquu\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Waljafuu\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Dhamsaga haquu\\", 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => "\'Saaguu\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Obboo Badhaasoon gabaa bahee erga sangaa gurguratee booda mana xaasaan balbala irratti gadigaragaltee fannifamte tokko seene. Walqunnamtii kana keessatti toorri (chaanaliin) kami?\\", 'answer' => "\'d\\", 'explanation' => "\'Mallattoon \"Xaasaa balbala irratti fannifamte\" sun akka chaanaaliitti odeeffannoo \"bakka farsoo\" ta\'uu isaa dabarsiti.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Mana farsoo\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Sangaa\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Obboo Badhaasoo\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Xaasaa\\", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\'Bakkeen (position) namni tokko gita hawaasummaa keessatti qabu maal akka taΓÇÖe lugni nutti agarsiisu kan ___________ti\\", 'answer' => "\'b\\", 'explanation' => "\'Lugni hawaasummaa (sociolect) garaagarummaa afaanii gita hawaasummaa",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Dhimmaa\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Hawaasummaa\\", 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => "\'Biyyaaleessummaa\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Naannummaa\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Kanneen armaan gadii keessaa tokko piriinsiippiloota naamusa gaazexeessummaa miti\\", 'answer' => "\'d\\", 'explanation' => "\'Beekamtii qabaachuun fedhii dhuunfaati malee naamusa ogummaa gaazexeessummaa (ethics) keessatti hin hammatamu.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Madaalummaa\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Sirrummaa Haqummaafi\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Dhugaa barbaaduufi gabaasuu\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Beekamtii qabaachuun\\", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\'Qaacceessa ayyaaneeffannaa sirna Ateetee irratti nama qorannoo gaggeessuu barbaadu tokkoof malli iddattoo filatamaa taΓÇÖe kami?\\", 'answer' => "\'a\\", 'explanation' => "\'Sirni Ateetee amantii fi aadaa muraasa qofa waan taΓÇÖeef",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Iddatteessuu miticarraa akkaayyoo\\", 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => "\'Iddatteessuu carraa salphaa\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Iddatteessuu carraa sirna qabeessaa\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Iddatteessuu carraa ramaddii\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Kanneen dhiyaatan keessaa amala sagalee /m/ kan agarsiisu kami?\\", 'answer' => "\'a\\", 'explanation' => "\'Sagaleen /m/ \"Hidh-lamee\" (bilabial)",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Hidh-lamee", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Irgee", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Laagee", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Hidh-lamee", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Gaazexeessaan tokko osoo afgaaffii hineegalin dura dhimmoota raawwachuu qabu jalatti kan hinramadamne kami?\\", 'answer' => "\'d\\", 'explanation' => "\'Osoo afgaaffii hin jalqabin dura eenyummaa ofii beeksisuun qophii duraa osoo hin taane",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'GaΓÇÖee hojii isaa ibsuu\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Bakka hojii addeessuu\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Galma odeeffannoo irratti barbaaduu ibsuu\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Maqaa guutuu of beeksisuu\\", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\'Ati osoo gaazexeessaa taatee seenaaa", 'answer' => "hojiifi akkaataa jireenya goota Oromoo tokkoo barreessuu yoo barbaadde akaakuu afgaaffii kam fayyadamta?\\", 'explanation' => "\'b\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Afgaaffii garee\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Afgaaffii dhuunfaa\\", 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => "\'Afgaaffii paanaalii\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Afgaaffii gartuu\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Afaanonni lammiilee Itiyoophiyaa hedduun afaan hojiifi barnootaa akkasumas afaan manneen murtii ittiin hojjetu taΓÇÖanii kan turan yoom?\\", 'answer' => "\'a\\", 'explanation' => "\'Baroota shanan Xaaliyaaniin biyyattii qabatte keessa afaanonni saba adda addaa tajaajila mootummaaf oolaa turan.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Baroota shanan Xaaliyaaniin biyyattii qabde\\", 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => "\'Yeroo Mootii Miniliik\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Yeroo Mootii Tewoodros\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Yeroo Mootii Yohaannis IV\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Taatoo guddaan yeroo baayΓÇÖee kan moΓÇÖamu gosa diraamaa _________ keessatti\\", 'answer' => "\'c\\", 'explanation' => "\'Diraamaa \"Tiraajedii\" (Tragedy) keessatti taatoon guddaan carraa hammaan ykn kufaatiin xumurama.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Tiraajiikoomeedii\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Koomeedii\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Tiraajedii\\", 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => "\'Meeloodiraamaa\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Barruu guutuun keeyyatarraa maaliin adda taΓÇÖuu dandaΓÇÖa?\\", 'answer' => "\'c\\", 'explanation' => "\'Barruun guutuun (Essay/Text) keeyyata tokko ol waan qabuuf \"BalΓÇÖina qabiyyeetiin\" adda baΓÇÖa.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Gosoota inni qabuun\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Tartiiba qindoominaan\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'BalΓÇÖina qabiyyeen\\", 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => "\'Caasaa irraa ijaaramuun\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Gaalee \"sangaa foonii guddaa\" jedhu keessatti", 'answer' => "\\", 'explanation' => "\'b\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Sangaan mataa gaalichaa yootaΓÇÖu", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Sangaan mataa gaalichaa yootaΓÇÖu", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Foon mataa gaalichaa yootaΓÇÖu", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Guddaan mataa gaalichaa yootaΓÇÖu", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Qorannoo gaggeessuu keesstti odeeffennitoota hunda fudhachuu dhiisanii iddattoodhan daangeessuun maaliif barbaachise?\\", 'answer' => "\'d\\", 'explanation' => "\'Odeeffannoo hunda walitti qabuun \"Qabeenya (yeroo, maallaqa) fixuu malee buΓÇÖaa addaa\" waan hin fenneefi.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Yeroo gabaabatti xumuramuu waan hindandeenyeef\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Odeefkennitoonni heyyamamoo yoo taΓÇÖuu dhiisan qorannichi waan guufatuuf\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Odeefkennitoonni dhimma adda addaatiin nuffuu waan dandaΓÇÖaniif\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Qabeenya fixuu malee buΓÇÖaa addaa waan hinfinneef\\", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\'Walaloon \"Finfinnee loon geessanii...\" jedhu kuni faayidaa walaloo armaan gadii keessaa isa kamiif ooluu dandaΓÇÖa?\\", 'answer' => "\'d\\", 'explanation' => "\'Walaloon kuni seenaa fi jireenya sabaa waan calaqqisiisuuf \"Galmee agarsiiftuu jireenyaa\" (Record: Reflexive) dha.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Duudhaa: Sona Safuu\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Ibsitu haala ummamaa\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Ibsituu namoomaa\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Galmee agarsiiftuu jireenyaa taΓÇÖuusaa\\", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\'Amala keeyyata gaarii kan hintaΓÇÖiin kami?\\", 'answer' => "\'c\\", 'explanation' => "\'\"Sadarkaa barreessuun duraa\" amala keeyyata dhumateen ibsamu osoo hin taane adeemsa barreessuuti.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Walqabsiiftootatti dhimma bahuu\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'YaaΓÇÖinsa yaadaa qabaachuu\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Sadarkaa barreessuun duraa\\", 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => "\'Tokkummaa qabaachuu\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Obboo Bulchaan odeeffannoo dabalataa gaafachuun isaa adeemsalee ergaa hubachuu kamirra jiraachuu isaa agarsiisa?\\", 'answer' => "\'a\\", 'explanation' => "\'Odeeffannoo filachuu fi dhimma dhuunfaa waliin walitti fiduun \"Filachuu\" (Selection) keessatti ramadama.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Filachuu\\", 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => "\'Murteessuu\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Kan ofii taasuu\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Miiraan simachuu\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Firsagaaf dhamsaga yoo jenne", 'answer' => "firdhamjechaaf maal jenna?\\", 'explanation' => "\'d\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Dhamsaga\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Dhamjecha\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Xiimsaga\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Xiinjecha\\", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\'Walaloon \"Jirraa jirtuu hin jenne...\" jedhu kun boΓÇÖoo meeqa qaba?\\", 'answer' => "\'b\\", 'explanation' => "\'Walaloon kun sararoota (lines) afur of keessaa qaba.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Shan\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Afur\\", 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => "\'Lama\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Sadi\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Ati osoo ogeessa hariiroo hawaasaa taatee filannoowwan armaan gadii keessaa isa kam hojiirra oolchita?\\", 'answer' => "\'a\\", 'explanation' => "\'Hojiin ogeessa hariiroo hawaasaa (PR) inni guddaan dhaabbataa fi hawaasa gidduutti ilaalcha gaarii uumuudha.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Ilaalcha gaarii dhaabbatichaafi hawaasa gidduutti uumuu\\", 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => "\'Hojii daldala beeksisuu qofarratti hojjechuu\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Gurgurtaa omishaatiif qofa haala mijeessuu\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Odeeffannoo dhugummaa hin qabneen namootaa amansiisuu\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Gosoota maqaa armaan gadii keessaa kan wantoota yaadaan jiraniif moggaafamu", 'answer' => "\\", 'explanation' => "\'d\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Maqaa dhuunfaa\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Maqaa meeshaalee\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Maqaa gamtaa\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Maqaa killiyyaa\\", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\'Dhufaatii diraamaa ilaalchisee kan dhugaa taΓÇÖe kami?\\", 'answer' => "\'b\\", 'explanation' => "\'Diraamaan jalqaba irratti gochoota amantii fi ayyaaneffannaa (Rituals) waliin walqabata.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Kaayyoon isaa duraa barsiisuu caalaa bashannansiisuuf ture\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Gochoota ayyaaneffannaan walqabata\\", 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => "\'Seenaa guddaa kan fudhatan biyyoota giddu gala bahaati\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Hammayyaan walqabata\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Obboo Badhaasoon gabaa bahee... mana xaasaan balbala irratti gadigaragaltee fannifamte tokko seene. Walqunnamtii kana keessatti toorri (chaanaliin) kami?\\", 'answer' => "\'d\\", 'explanation' => "\' \"Xaasaan\" (sign/symbol) mana farsoo akka jiru agarsiisu sun meeshaa ergaan ittiin darbe (channel) dha.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Mana farsoo\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Sangaa\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Obboo Badhaasoo\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Xaasaa\\", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\'Caacculee walaloo keessaa sararoonni boΓÇÖoo walaloo tokkoo yookaan buufataa walqixa dheerachuu akkasumas yeroon sararoota sana dubbisuuf fudhatu walqixa taΓÇÖuufi baayΓÇÖinni birsagoota boΓÇÖoowwanii walmadaaluu isaanii kan agarsiisu kami?\\", 'answer' => "\'b\\", 'explanation' => "\'Safara (Meter) jechuun walmadaalinsa birsagootaa fi dheerina sararoota walaloo jechuudha.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Suura (Image)\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Safara (Meter)\\", 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => "\'Dhiikkisa (Rhythm)\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Marmaartuu (Refrain)\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Gosoota xiinsagaa keessaa kan waaΓÇÖee bakka uumamaafi haala uumama sagaleelee dubbii qoratu maal jedhama?\\", 'answer' => "\'c\\", 'explanation' => "\'Xiinsaga uumamsaa (Articulatory Phonetics) bakka fi haala sagaleen dubbii itti uumamu qorata.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Xiinsaga darbinsaa\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Xiinsaga dhageettii\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Xiinsaga uumamsaa\\", 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => "\'Xiinsaga sagalee\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Qorannoo qulqulleeffataa (qualitative) keessatti ragaalee walitti qabuuf kan gargaaru kami?\\", 'answer' => "\'a\\", 'explanation' => "\'Afgaaffiin (Interview) ragaalee qulqulleeffataa (qualitative data) funaanuuf mala buΓÇÖuuraati.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Afgaaffii\\", 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => "\'Saba-himaa\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Madaallii\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Lakkoofsa\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Biyyi tokko afaanota biyya ishee keessa jiran keessaa tokko filattee afaan hojii gochuun ishee maal jedhama?\\", 'answer' => "\'b\\", 'explanation' => "\'Imaammata \"Afaan Tokkee\" (Monolingual Policy) jedhama.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Danoomina\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Afaan-tokkee\\", 'is_correct' => 1],
                    ['label' => '\'c\\', 'text' => "\'Afaan-lamee\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Waaltina\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Jechoota \"Bareedduu\" fi \"Miidhagduu\" gidduu walitti dhufeenyi jiru maali?\\", 'answer' => "\'c\\", 'explanation' => "\'Jechoonni kunniin hiika wal-fakkaataa waan qabaniif \"Hiik-tokkee\" (Synonymy) jedhamu.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Hiik-hedduu\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Faallaa\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Hiik-tokkee\\", 'is_correct' => 1],
                    ['label' => '\'d\\', 'text' => "\'Moggaa\\", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\'Afaan Oromoo keessatti dubbachiiftuun \"dheeraa\" fi \"gabaabaa\" gidduu garaagarummaan jiru maali?\\", 'answer' => "\'d\\", 'explanation' => "\'Garaagarummaan isaanii \"Dheerina\" (Length/Duration) sagalee dubbachiiftuuti.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Bakka uumamaa\\", 'is_correct' => 0],
                    ['label' => '\'b\\', 'text' => "\'Qooga\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Haala uumamaa\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Dheerina\\", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\'Adeemsa barreessuu keessatti dogoggora qubeewwanii fi seer-lugaa sirreessuun sadarkaa kamitti raawwatama?\\", 'answer' => "\'a\\", 'explanation' => "\'Gulaallii (Editing) irratti dogoggorri qubeewwanii fi caasaa sirreeffama.\\",
                'options' => [
                    ['label' => '\'a\\', 'text' => "\'Gulaallii\\", 'is_correct' => 1],
                    ['label' => '\'b\\', 'text' => "\'Wixinee\\", 'is_correct' => 0],
                    ['label' => '\'c\\', 'text' => "\'Yaada walitti qabuu\\", 'is_correct' => 0],
                    ['label' => '\'d\\', 'text' => "\'Maxxansuu\\", 'is_correct' => 0],
                ]
            ],
        ];

        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'exam_id' => $examId, 'question_text' => $q['question_text'], 'answer' => $q['answer'], 'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice', 'points' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
            foreach ($q['options'] as $o) {
                DB::table('question_options')->insert([
                    'question_id' => $qId, 'option_label' => $o['label'], 'option_text' => $o['text'], 'is_correct' => $o['is_correct'],
                ]);
            }
        }
    }
}
