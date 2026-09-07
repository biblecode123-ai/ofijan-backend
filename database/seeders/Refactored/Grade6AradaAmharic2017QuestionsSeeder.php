<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6AradaAmharic2017QuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'አራዳ ክፍለ ከተማ የ6ኛ ክፍል አማርኛ ሞዴል ፈተና (ጥር 2017)';
        $examId = DB::table('exams')->where('exam_title', $examTitle)->value('id');
        if (! $examId) {
            $this->command->error("Exam '$examTitle' not found. Run Grade6AradaAmharic2017ExamSeeder first.");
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
            ['text' => 'ከሊይ የቀረበው ምንባብ ርዕስ ምን ሉሆን ይችሊሌ?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ጀሌባ', 'B' => 'የተማረ ሰው', 'C' => 'አውል ነፊስ', 'D' => 'ያሌተማረ ሰው']],
            ['text' => 'ምንባቡ ሉያስተሊሌፍ የፇሇገው መሌዕክት ምንድን ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሰውን መናቅ እንዳሇብን', 'B' => 'በጀሌባ መሄድ አስፇሪ እንደሆነ', 'C' => 'በሰው ሊይ ማሾፍ እንደላሇብን', 'D' => 'ሰውን ማናደድ እንዳሇብን']],
            ['text' => 'በምንባቡ ውስጥ “ከማዕበለ ጋር እየታገሇ” ሲሌ ምንን ያመሇክታሌ?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ዜናብ መኖሩን ያመሇክታሌ', 'B' => 'ፀሐይ መኖሩን ያመሇክታሌ', 'C' => 'ነፊስ መኖሩን ያመሇክታሌ', 'D' => 'ጎርፍ መኖሩን ያመሇክታሌ']],
            ['text' => 'ሇዓሇም የሚጠቅመው የትኛው ግሇሰብ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የተማረው ሰው', 'B' => 'ያሌተማረው ሰው', 'C' => 'ደካማው ሰው', 'D' => 'ሰነፈ ሰው']],
            ['text' => 'ምንባቡ የተዋቀረው በስንት አንቀፅ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'በአራት', 'B' => 'በሁሇት', 'C' => 'በሶስት', 'D' => 'በአምስት']],
            ['text' => 'በምንባቡ ውስጥ “ጀሌባ” ሲሌ ምን ማሇቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'በውሀ ሊይ የሚገጓዜ', 'B' => 'በአየር ሊይ የሚጓዜ', 'C' => 'በመሬት ሊይ የሚጓዜ', 'D' => 'በየብስ ሊይ የሚጓዜ']],
            ['text' => 'ከሚከተለት የቢጋር ጥቅም የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሀሳቦችን በተገቢው ቅደም ተከተሌ ሇማቅረብ', 'B' => 'ከርዕሳችን እንድንወጣ ያደርገናሌ', 'C' => 'ከፅሑፈ ርዕሰ ጉዳይ ውጪ የሆኑ ሀሳቦችን ሇማካተት', 'D' => 'በፅሑፈ መካተት ያሇባቸውን ሀሳቦች ሇመ዗ንጋት']],
            ['text' => 'በአንቀፅ ውስጥ ሀይሇቃሌ የት ቦታ ሊይ ሉገኝ ይችሊሌ?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'መጀመሪያ ሊይ', 'B' => 'መጨረሻ ሊይ', 'C' => 'መሀሌ ሊይ', 'D' => 'ሁለም መሌስ ነው']],
            ['text' => '“ትምህርት ጠቃሚ ነገር ነው፡፡ ሰዎች የማያውቁትን የዙህን አሇም ሚስጢር መረዳት እና መጠቀም የሚችለት በትምህርት ሀይሌ ነው፡፡ ያሇ ትምህርት ሇውጥም ዕድገትም የሇም፡፡” የዙህ ጽሑፍ መሪ ዓረፍተነገሩ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሰዎች የማያውቁትን ሇመረዳት ያስችሊሌ', 'B' => 'ትምህርት ሇሇውጥ አስፇሊጊ ነው', 'C' => 'ትምህርት ጠቃሚ ነገር ነው', 'D' => 'ትምህርት ሇእድገት አስፇሊጊ ነው']],
            ['text' => 'ተያያዥነት ያሊቸው ዓረፍተነገሮች ተገጣጥመው ስሇአንድ ፍሬሀሳብ ብቻ የሚቀርብበት ምን ይባሊሌ?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ቃሊት', 'B' => 'ዏረፍተነገር', 'C' => 'አንቀፅ', 'D' => 'ሀረጋት']],
            ['text' => '“በሊይ ዗ሇቀ በ11902 በጎጃም ተወሇዱ፡፡ አስራአራት አመት እስኪሞሊቸው ድረስ በግብርና ስራ ይተዳደሩ ነበር፡፡” ይህ ጽሁፍ ከየትኛው የድርሰት አይነት ይመደባሌ?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ከገሊጭ ድርሰት', 'B' => 'ከተራኪ ድርሰት', 'C' => 'ከአከራካሪ ድርሰት', 'D' => 'ስዕሊዊ ድርሰት']],
            ['text' => 'የቋንቋ ችልታችንን ሇማሳደግ ሳይታክቱ ማንበብ ያስፇሌጋሌ፡፡ ሇተሰመረበት ቃሌ አውዳዊ ፍቺ ሉሆን የሚችሇው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሳይደክሙ', 'B' => 'ችሊብሇው', 'C' => 'ሳይሰሇቹ', 'D' => 'ገዜተው']],
            ['text' => 'ስራ መስራት ትሌቅ ፊይዳ አሇው፡፡ የተሰመረበት አውዳዊ ፍቺ:', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ጉዳት', 'B' => 'ጥቅም', 'C' => 'ተስፊ', 'D' => 'ደስታ']],
            ['text' => 'ውስብስብ ቃሊትንና ሀረጋትን በመነጣጠሌ የምናነብበት ዗ዴ ምን ይባሊሌ?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ማጣመር', 'B' => 'መነጠሌ', 'C' => 'ማቀናጀት', 'D' => 'መሇየት']],
            ['text' => '“እንደ-ቃሌ-ኣቸው” የሚሇው ተጣምሮ ሲፃፍ:', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'እንደቃሌኣቸው', 'B' => 'እንደቃሌ', 'C' => 'ቃሊቸው', 'D' => 'እንደቃሊቸው']],
            ['text' => 'ከሚከተለት ውስጥ ሇፍካሬያዊ ፍቺ ምሳላ ሉሆን የሚችሇው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የሱፍ በትምህርቱ እሳት ነው፡፡', 'B' => 'የሱፍ እሳት አቀጣጠሇ፡፡', 'C' => 'የሱፍ እሳቱን አጠፊው፡፡', 'D' => 'የሱፍ እሳት አቃጠሇው፡፡']],
            ['text' => 'ከሚከተለት በትርጉም የማይመሳሰሇው ቃሌ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ዳገት', 'B' => 'ቁሌቁሇት', 'C' => 'ሽቅብ', 'D' => 'አቀበት']],
            ['text' => 'ከሚከተለት ቃሊት መካከሌ ትርጉም የማይሰጠው ቃሊት የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ብዕር', 'B' => 'መፅሐፍት', 'C' => 'ርደተብ', 'D' => 'እርሳስ']],
            ['text' => 'ከሚከተለት ሌዩ የሆነው ቃሌ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አስዋበ', 'B' => 'አሳመረ', 'C' => 'አበሊሸ', 'D' => 'አስጌጠ']],
            ['text' => '“ደንኞመችገ” በትክክሌ ሲዋቀር ምን የሚሌ ቃሌ ይፇጥራሌ?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'መንገዶች', 'B' => 'መንገደኞች', 'C' => 'መንገደኛ', 'D' => 'ደንበኞች']],
            ['text' => 'የሚከተለት ዏረፍተ ነገሮች ተ዗በራርቀው የተቀመጡ ናቸው፡፡ ትክክሇኛ ቅደም ተከተል:', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => '1፣2፣3፣4', 'B' => '3፣2፣4፣1', 'C' => '4፣2፣1፣3', 'D' => '3፣2፣1፣4']],
            ['text' => 'ሇአንድ ግሇሰብ ወይም ነገር የሚሰጥ የግሌ መጠሪያ ምን ይባሊሌ?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የወሌ ስም', 'B' => 'ተውሊጠ ስም', 'C' => 'የተጸውዖ ስም', 'D' => 'የጋራ ስም']],
            ['text' => 'ከሚከተለት ውስጥ የወሌ ስም ያሌሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሰው', 'B' => 'አሳ', 'C' => 'ከበደ', 'D' => 'ቅርስ']],
            ['text' => 'ብቻውን ቢነገር ተግባቦት መፍጠር የሚችሇው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ጥገኛ መዕሊድ', 'B' => 'ነፃ ምዕሊድ', 'C' => 'ውስጠ ግንድ ቅጥያ', 'D' => 'መስተዋድድ']],
            ['text' => '”ቂመኛ” በሚሇው ቃሌ ውስጥ ጥገኛ ምዕሊድ የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ቂም', 'B' => '-éኛ', 'C' => '-ኣም', 'D' => 'ቂመኛ']],
            ['text' => '“ዓይነቶች” የሚሇው ቃሌ ተነጣጥል ሲጻፍ ከሚከተለት ውስጥ የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ዓይነት-ኦች', 'B' => 'ዓይን-ት-ኦች', 'C' => 'ዓይን-ት-ኦ-ች', 'D' => 'አይነት-ች']],
            ['text' => '“ሀገራችንን” የሚሇው ቃሌ በምዕሊድ ሲከፊፇሌ እንዴት ይሆናሌ?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሀገራችን-ን', 'B' => 'ሀገር-ኣችንን', 'C' => 'ሀገር-ኣችን-ን', 'D' => 'ሀገር-ችን-ን']],
            ['text' => 'ዚሬ ፇተና እየተፇተንን ነው፡፡ በዙህ አረፍተ ነገር ውስጥ ያሇው ተውሳከ ግስ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የሁኔታ', 'B' => 'የጊዛ', 'C' => 'የምክንያት', 'D' => 'የቦታ']],
            ['text' => 'ህፃኑ ስሇራበው አምርሮ አሇቀሰ፡፡ በዙህ ዏ.ነገር ውስጥ የሁኔታ ተውሳከ ግስ የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አምርሮ', 'B' => 'ስሇራበው', 'C' => 'ህፃኑ', 'D' => 'አሇቀሰ']],
            ['text' => 'ከዋናው ቃሌ በፉት በመግባት ቃሌ በፉት ይዝት የነበረውን ትርጉምና አገሌግልት እንዲቀይር የሚያደርጉ የቅጥያ አይነት ምን ይባሊሌ?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ድህረ ግንድ ቅጥያ', 'B' => 'ቅድመ ግንድ ቅጥያ', 'C' => 'ውስጠ ግንድ ቅጥያ', 'D' => 'መድረሻ ቅጥያ']],
            ['text' => '“ቤቶች” በሚሇው ቃሌ ውስጥ ድህረ ግንድ ቅጥያ የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ቤት', 'B' => '-ች', 'C' => '-ኦች', 'D' => '-ዎች']],
            ['text' => '“ገን዗ባችን” በሚሇው ቃሌ ውስጥ /-ኣችን/ የሚሇው ቅጥያ ምንን ያመሇክታሌ?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አይነትን አመሌካች', 'B' => 'ፆታን አመሌካች', 'C' => 'እምርነትን አመሌካች', 'D' => 'ንብረትነትን አመሌካች']],
            ['text' => 'ከሚከተለት ቃሊት መካከሌ ወገንን አመሌካች ቅጥያ የያ዗ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሌብሴ', 'B' => 'ሱዳናዊ', 'C' => 'ድንጋያማ', 'D' => 'ሌጁ']],
            ['text' => 'ነገ ጠዋት ወሊጅህን አሳዳጊህን ይ዗ህ መምጣት አሇብህ፡፡ በዓረፍተ ነገር ውስጥ መግባት ያሇበት ስርዓተ ነጥብ የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ነጠሊ ሰረዜ', 'B' => 'ሁሇት ነጥብ', 'C' => 'ቅንፍ', 'D' => 'የጥያቄ ምሌክት']],
            ['text' => '“እዜባር” የሚያገሇግሇው ሇምንድን ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ምህፃረ ቃሊትን ሇመፃፍ', 'B' => 'ዏረፍተ ነገሮችን ሇማያያዜ', 'C' => 'አንድን ነገር ሇማድነቅ', 'D' => 'ነገሮችን ሇመ዗ር዗ር']],
            ['text' => '“ሇምን ከትምህርቷ ተሰናከሇች” በዓረፍተ ነገሩ መጨረሻ ሊይ የሚገባው ስርዓተ ነጥብ?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ቃሇ አጋኖ', 'B' => 'የጥያቄ ምሌክት', 'C' => 'ትዕምርተ ጥቅስ', 'D' => 'አራት ነጥብ']],
            ['text' => 'ይህ ግጥም በስንት ስኝኝ የተዋቀረ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'በሰባት', 'B' => 'በአስር', 'C' => 'በስምንት', 'D' => 'በ዗ጠኝ']],
            ['text' => 'በግጥሙ ውስጥ በሳድስ ፉደሌ የሚጨርሱ ስንት መድረሻ ሀረግ አለ?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ስድስት', 'B' => 'አራት', 'C' => 'ሁሇት', 'D' => 'አምስት']],
            ['text' => 'በግጥሙ ውስጥ “የጥበብ በራፍ” ሲሌ ምን ማሇቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የጥበብ መገናኛ', 'B' => 'የጥበብ ሚስጢር', 'C' => 'የጥበብ መጀመሪያ', 'D' => 'የጥበብ መጨረሻ']],
            ['text' => 'ግጥሙ በስንት ሀረጋት የተዋቀረ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'በሃያ', 'B' => 'በስድስት', 'C' => 'በአስር', 'D' => 'በአንድ']],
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

            // Fix the answer to be the text, not the option identifier
            $correctOption = DB::table('question_options')
                ->where('question_id', $questionId)
                ->where('is_correct', 1)
                ->value('option_text');
            DB::table('questions')->where('id', $questionId)->update(['answer' => $correctOption]);

            $order++;
        }

        $this->command->info("Seeded " . count($questions) . " questions for '$examTitle'.");
    }
}
