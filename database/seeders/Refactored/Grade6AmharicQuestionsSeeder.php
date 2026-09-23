<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6AmharicQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = '6ኛ ክፍል የአማርኛ ቋንቋ ፈተና 2018';
        $examId = DB::table('exams')->where('exam_title', $examTitle)->value('id');
        if (! $examId) {
            $this->command->error("Exam '$examTitle' not found. Run Grade6AmharicExamSeeder first.");
            return;
        }

        // Idempotency: skip if questions already exist for this exam
        $existingCount = DB::table('exam_questions')->where('exam_id', $examId)->count();
        if ($existingCount > 0) {
            $this->command->info("Questions for '$examTitle' already exist (" . $existingCount . ' questions). Skipping.');
            return;
        }

        $createdBy = 1;
        $now = now();

        $topicId = DB::table('topics')->where('topic_name', 'Amharic')->value('id');
        if (! $topicId) {
            $topicId = DB::table('topics')->insertGetId([
                'topic_name' => 'Amharic',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $questions = [
            ['text' => 'ሰውዬው ከዛፍ ላይ ክፉኛ ወደቀ። በሚለው አረፍተ ነገር የቃል ክፍሉ ተውሳከ ግስ የሆነው ቃል የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሰውዬው', 'B' => 'ከዛፍ', 'C' => 'ወደቀ', 'D' => 'ክፉኛ']],
            ['text' => 'ልጁ ለጓደኛው መጽሐፍ አዋሰው። በሚለው አረፍተ ነገር ኢ-ርዕቱ ተሳቢ የሆነው ቃል የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አዋሰው', 'B' => 'ለጓደኛው', 'C' => 'መጽሐፍ', 'D' => 'ልጁ']],
            ['text' => 'ከሚከተሉት ውስጥ በጥያቄና መልስ የሚቀርበው የስነ-ቃል አይነት የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ተረት', 'B' => 'ሙሾ', 'C' => 'እንቆቅልሽ', 'D' => 'ፉከራና ሽለላ']],
            ['text' => 'ከታች ከተዘረዘሩት ውስጥ የቃል ክፍላቸው ስም የሆኑት ቃላት የትኞቹ ናቸው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አረመ፣ ኮተኮተ፣ ለመለመ', 'B' => 'ትሁት፣ ብርቱ፣ ደግ', 'C' => 'አዋሽ፣ መጥረቢያ፣ ጎመን', 'D' => 'ወደ፣ እንደ፣ ስለ']],
            ['text' => 'አለሚቱ ከገበያ አዳራሽ ቦርሳ------- ጫማ-------- ቀሚስ------- ሽቶና ሻንጣ ገዛች። በክፍት ቦታው ገብቶ አረፍተ ነገሩን የሚያሟላው ስርዓተ ነጥብ የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => '/፡፡/', 'B' => '/፣/', 'C' => '/?/', 'D' => '/./']],
            ['text' => 'ልጅቷ የምትወደው ውሻ ስለጠፋባት አዘነች። የተሰመረበት ቃል አይነት ምንድነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የማይሻገር ግስ', 'B' => 'ተሻጋሪ ግስ', 'C' => 'የትንቢት ጊዜ ግስ', 'D' => 'የአሁን ጊዜ ግስ']],
            ['text' => '“ከወዳጆቻቸው” የሚለው ቃል ተተንትኖ ሲጻፍ ትክክል የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => '/ከ-ወዳጆች-ኣቸው/', 'B' => '/ከወዳጅ-ኦች-ኣቸው/', 'C' => '/ከ-ወዳጅ-ኦች-ኣቸው/', 'D' => '/ከ-ወዳጆች-ቻቸው/']],
            ['text' => 'ልቦለድ ከደራሲው ምናባዊ ፈጠራ የሚመነጭ፣ የሰውን ልዩ ልዩ ገጽታዎችን ማሳየት የሚችል የስነ-ጽሁፍ ዘርፍ ነው። በመሆኑም ህይወትን በተመሳስሎ ቀርጾ ማሳየት የሚችል በቁሙ ግን እውነት ያልሆነ ድርሰት ነው። የሚለው ሀሳብ በየትኛው የአንቀጽ ማስፋፊያ ስልት የቀረበ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'በትረካ', 'B' => 'በገላጭ', 'C' => 'በአመዛዛኝ', 'D' => 'በስዕላዊ']],
            ['text' => 'ከስር ከቀረቡት ውስጥ የተጽኦ ስም የሆኑት የትኞቹ ናቸው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ወንጪ፣ አዲስ አበባ፣ ደጀኔ', 'B' => 'ወንድ፣ ተራራ፣ ቤት', 'C' => 'ትምህርት፣ ጥላቻ፣ እውቀት', 'D' => 'ድንጋይ፣ ከተማ፣ እንጨት']],
            ['text' => 'ከሚከተሉት ውስጥ ስለ አንቀጽ ምንነት ትክክል የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'በልዩ ልዩ ነጠላ ሀሳቦች የተደራጀ የድርሰት አካል ነው።', 'B' => 'በአንድ ነጠላ ሀሳብ የተደራጀ የድርሰት አካል ነው።', 'C' => 'በሁለትና ከዚያ በላይ በሆኑ ሀይለ ቃሎች የተደራጀ ድርሰት ነው።', 'D' => 'በአንድ መዘርዝራዊ አረፍተ ነገር የተደራጀ ድርሰት ነው።']],
            ['text' => '“የዛሬ ዓመት--------በአሁኑ ዓመት ለጉብኝት ወደ ጃፓን እሄዳለሁ።” ለሚለው አረፍተ ነገር ተስማሚ የሆነው መሸጋገሪያ ቃል የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ይሁን እንጂ', 'B' => 'ስለዚህ', 'C' => 'ወይም', 'D' => 'ነገር ግን']],
            ['text' => 'ከታች ከተዘረዘሩት ቃላት ውስጥ ቅጽል ሆነው የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ርህራሄ', 'B' => 'ዋሉያ', 'C' => 'አንበሳ', 'D' => 'ዝሆን']],
            ['text' => 'ከሚከተሉት ውስጥ የቃል ክፍላቸው ስም የሆነውን ስብስብ የያዘው ሆሄ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሰበረ፣ ወቀጠ፣ ቀጠፈ', 'B' => 'ደግ፣ የዋህ፣ ሩህሩህ', 'C' => 'ክፉኛ፣ ግምኛ፣ ጅልኛ', 'D' => 'በቀለ፣ ወንበር፣ ድንጋይ']],
            ['text' => '“መባቻ” ለሚለው በፍች ተመሳሳይ የሆነው ቃል የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'መጨረሻ', 'B' => 'መጀመሪያ', 'C' => 'መመገቢያ', 'D' => 'መስሪያ']],
            ['text' => '“ጨለማ” ብለን “ብርሃን” ካልን “ተከዘ” ብለን ------------ እንላለን።', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አዘነ', 'B' => 'ፈዘዘ', 'C' => 'ፈነደቀ', 'D' => 'ዘለዘለ']],
            ['text' => 'ከሚከተሉት በራስ የህይወት ታሪክ ውስጥ ከማይካተተው የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የእናትና አባት ስም', 'B' => 'የራስ ስምና የትምህርት ሁኔታ', 'C' => 'ባለታሪኩ የሰራቸው አኩሪ ተግባር', 'D' => 'የቤተሰብን አጠቃላይ ተግባር']],
            ['text' => 'ከሚከተሉት ውስጥ የሰላምታ ደብዳቤ አካል ያልሆነው የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሀተታ', 'B' => 'መግቢያ', 'C' => 'ጉዳዩ', 'D' => 'መደምደሚያ']],
            ['text' => '“የልጅቷ ከብቶች ሰቡ።” የተሰመረበት ቃል አውዳዊ ፍች ምንድነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ብዛታቸው ሰባ ሆነ', 'B' => 'መጠናቸው አነሰ', 'C' => 'ሰውነታቸው ደለበ', 'D' => 'ሰውነታቸው መነመነ']],
            ['text' => '“ሰውዬው ታላቁን መጽሐፍ እያነበበ ነው።” የሚለው አረፍተ ነገር በየትኛው ጊዜ የቀረበ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'በአሁን ጊዜ', 'B' => 'በትንቢት ጊዜ', 'C' => 'በሀላፊ ጊዜ', 'D' => 'በመጪ ጊዜ']],
            ['text' => 'ከታች ከቀረቡት ውስጥ የልቦለድ አላባውያን ያልሆነው የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ግጭት', 'B' => 'ጭብጥ', 'C' => 'ታሪክ', 'D' => 'ተለዋዋጭነት']],
            ['text' => '“መስሪያ ቤት” የሚለው በእዝባር አጥሮ ሲጻፍ ይሆናል።', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'መስ/ቤት', 'B' => 'መ/ት', 'C' => 'መስ/ት', 'D' => 'መ/ቤት']],
            ['text' => '“ብክነት የምጣኔ ሀብት ችግር__ማህበረሰቡ ግንዛቤ አለው።” በክፍት ቦታው የሚገባው አያያዥ ቃል የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ከሚያመጣ', 'B' => 'እንደሚያመጣ', 'C' => 'በሚያመጣ', 'D' => 'የሚያመጣ']],
            ['text' => '“ልጁ ቦርሳውን__ የልጁ አባት ተቆጣ።” በክፍት ቦታው የሚገባው አያያዥ ቃል የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ስለወሰደ', 'B' => 'በወሰደ', 'C' => 'የወሰደ', 'D' => 'ለወሰደ']],
            ['text' => 'በልቦለድ ውስጥ ጊዜና ቦታ የሚያሳየው የልቦለድ አላባ____ ይባላል።', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ታሪክ', 'B' => 'ገጸባህሪ', 'C' => 'መቼት', 'D' => 'ግጭት']],
            ['text' => 'በልቦለድ ውስጥ የሚገኘው ፍትጊያ/ፍልሚያ ___ ይባላል።', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ታሪክ', 'B' => 'ግጭት', 'C' => 'ጭብጥ', 'D' => 'መልዕክት']],
            ['text' => 'ስለህይወት ታሪክ ጽሁፍ ትክክል ያልሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'በባለታሪኩ ብቻ የሚዘጋጅ ጽሁፍ ነው።', 'B' => 'የባለታሪኩን የትውልድ ዘመን ይጠቅሳል።', 'C' => 'የባለታሪኩን የአስተዳደግ ሁኔታ ይጠቅሳል።', 'D' => 'የባለታሪኩን የትምህርት ደረጃን ያካትታል።']],
            ['text' => 'ከሚከተሉት ቃላት ውስጥ አንዱ የወል ስም ነው።', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'እኛ', 'B' => 'ሀረር', 'C' => 'ውሃ', 'D' => 'አጭር']],
            ['text' => 'የተጽኦ ስም የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አንቺ', 'B' => 'ቤት', 'C' => 'ክፋት', 'D' => 'ጅማ']],
            ['text' => '“ሁለቱ ልጆች ማለዳ ይመጣሉ።” በዚህ አ/ነገር ውስጥ የጊዜ ተውሳከ ግስ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ማለዳ', 'B' => 'ሁለቱ', 'C' => 'ልጆቹ', 'D' => 'ይመጣሉ']],
            ['text' => '“ጎበዙ ሯጭ______ተሸለመ።” በክፍት ቦታው የሚገባው የጊዜ ተውሳከ ግስ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ድንገት', 'B' => 'በወረዳ', 'C' => 'ወዲያው', 'D' => 'ወርቅ']],
            ['text' => '“ከየበሩ” በሚለው ቃል ውስጥ ድህረ ግንድ ቅጥያ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ከ', 'B' => 'የ', 'C' => 'ሩ', 'D' => 'ኡ']],
            ['text' => '“ፈይሳ በሰፈሩ ምስጉን ልጅ ነው።” የተሰመረበትን የሚተካው ተውላጠ ስም የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አንተ', 'B' => 'እሱ', 'C' => 'እናንተ', 'D' => 'እኔ']],
            ['text' => '“ሰማያዊ ልብስ ደስ ይለኛል።” የተሰመረበት ቃል _____ ቅጽል ነው።', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የአይነት', 'B' => 'የባህሪ', 'C' => 'የመጠን', 'D' => 'የቁጥር']],
            ['text' => '“ቸር ሰው መሆን ጥሩ ነው።” የተሰመረበት ቃል _____ ቅጽል ነው።', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የአይነት', 'B' => 'የመጠን', 'C' => 'የባህሪ', 'D' => 'የቁጥር']],
            ['text' => 'ከሚከተሉት አረፍተ ነገሮች ውስጥ አንዱ በማይሻገር ግስ የተጻፈ ነው።', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ልጁ በላ።', 'B' => 'ልጁ መጣ።', 'C' => 'ልጁ ጻፈ።', 'D' => 'ልጁ ተጫወተ።']],
            ['text' => 'በተሻጋሪ ግስ የተመሰረተ አረፍተ ነገር የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ልጅቷ ተማሪ ነበረች።', 'B' => 'ልጅቷ ቤት ውስጥ አለች።', 'C' => 'ልጅቷ ተማሪ ናት።', 'D' => 'ልጅቷ መኪና ገዛች።']],
            ['text' => 'ይህ ቃላዊ ግጥም በምን ወቅት ነው የሚባለው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'በአጨዳ', 'B' => 'በውቂያ', 'C' => 'በእርሻ', 'D' => 'በሰብል ጥበቃ']],
            ['text' => '“ሽንጥን ገትሮ” ሲል ምን ለማለት ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'በርትቶ', 'B' => 'ደክሞ', 'C' => 'ሽንጥን ይዞ', 'D' => 'ወገብን ይዞ']],
            ['text' => 'የግጥሙ መልእክት ምንድን ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'እርሻ አድካሚ መሆኑን ያመለክታል።', 'B' => 'ማረስ ደስ የሚያሰኝ ሥራ መሆኑን ያሳያል።', 'C' => 'እርሻ የሚመር ሥራ መሆኑን ያሳያል።', 'D' => 'ጠንክረን መስራት እንዳለብን ይመክራል።']],
            ['text' => '“የሚቀመስ የለም” ሲል _____ ለማለት ነው።', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የሚሞከር የለም', 'B' => 'የሚበላ የለም', 'C' => 'የሚቆነጠር የለም', 'D' => 'የሚቦካ የለም']],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $questionId = DB::table('questions')->insertGetId([
                'topic_id' => $topicId,
                'question_text' => $q['text'],
                'question_type' => $q['type'],
                'answer' => $q['answer'],
                'bloom_level' => 'apply',
                'approved' => 1,
                'points' => 1,
                'order_number' => $order,
                'created_by' => $createdBy,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('exam_questions')->insertOrIgnore([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'order_number' => $order,
                'points' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($q['options'] as $key => $optText) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_text' => $optText,
                    'is_correct' => ($key == $q['answer']),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $order++;
        }

        $this->command->info("Seeded " . count($questions) . " questions for '$examTitle'.");
    }
}
