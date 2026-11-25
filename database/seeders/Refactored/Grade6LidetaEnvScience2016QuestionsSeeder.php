<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6LidetaEnvScience2016QuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'የ6ኛ ክፍል የአካባቢ ሳይንስ የመጀመሪያ መንፈቅ አመት ሞዴል ፈተና (ጥር 2016 ዓ.ም)';
        $examId = DB::table('exams')->where('exam_title', $examTitle)->value('id');
        if (! $examId) {
            $this->command->error("Exam '$examTitle' not found. Run Grade6LidetaEnvScience2016ExamSeeder first.");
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

        $topicId = DB::table('topics')->where('topic_name', 'Environmental Science')->value('id');
        if (! $topicId) {
            $topicId = DB::table('topics')->insertGetId([
                'topic_name' => 'Environmental Science',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $questions = [
            ['text' => 'ፍፁማዊ መገኛ ማሇት ምን ማሇት ነው ?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'አንዴን ታዋቂ ቦታ በመጠቆም ማግኘት የምንችሌበት', 'B' => 'ተራራማ ቦታዎችን በመጠቀም አንዴን ቦታ የምናገኝበት', 'C' => 'በካርታ ወይም በሌኡሌ ሊይ የዴግሪ ሌኬትን በመጠቀም አንዴን ቦታ የምናገኝበት', 'D' => 'አራቱንም መሰረታዊ አቅጣጫዎች በመሬት ሊይ በመጠቀም አንዴን ቦታ የምናገኝበት']],
            ['text' => 'ኢትዮጵያን በስተሰሜን አቅጣጫ የሚያዋስን አገር የቱ ነው ?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ሱዳን', 'B' => 'ሶማሉያ', 'C' => 'ኤርትራ', 'D' => 'ኬንያ']],
            ['text' => 'የጥያ ትክሌ ዴንጋይ ፍፁማዊ መገኛው የቱ ነው ?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => '80 25 \'58"ሰሜን ኬክሮስ እና 350 36\' 35" ምስራቅ ኬንትሮስ', 'B' => '90 21\' 56" ዯቡብ ኬክሮስ እና 350 35\' 36" ምስራቅ ኬንትሮስ', 'C' => '70 25 \'57"ዯቡብ ኬክሮስ እና 400 35\' 37" ምስራቅ ኬንትሮስ', 'D' => '80 25 \'58"ሰሜን ኬክሮስ እና 380 36\' 35" ምስራቅ ኬንትሮስ']],
            ['text' => 'ከሚከተለት ውስጥ የጎግሌ ካርታ ጥቅም ያሌሆነው የቱ ነው ?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'መረጃን ማከማቸት', 'B' => 'የአየር ሊይ ፎቶ ግራፍ ሇማንሳት', 'C' => 'የሳተሊይት ምስልችን ሇመውሰዴ', 'D' => 'የገበያ ትስስር ሇመፍጠር']],
            ['text' => 'ምግብ ጥቃቅን ወዯ ሆኑና በቀሊለ ወዯ ዯም ውስጥ ሉሰርጉ ወዯሚችለበት ዯረጃ የመቀየር ሂሇት ምን ተብል ይጠራሌ ?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ስርአተ ትንፈሳ', 'B' => 'ስርአተ ሌመት', 'C' => 'የዯም ዑዯት', 'D' => 'ስርአተ ፅዲጅ']],
            ['text' => 'ከሚከተለት ውስጥ ንጥረ ነገር የሆነው የቱ ነው ?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ውሀ', 'B' => 'ካርበን ዲይ ኦክሳይዴ', 'C' => 'ኦክስጅን', 'D' => 'ሰሌፈር ኦክሳይዴ']],
            ['text' => 'ሁሇት ኩንታሌ ስንት ኪል ግራም ይሆናሌ ?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => '200 ኪ.ግ', 'B' => '400 ኪ.ግ', 'C' => '2.5 ኪ.ግ', 'D' => '800 ኪ.ግ']],
            ['text' => 'ከሚከተለት የጉሌበት ምንጮች ውስጥ ሇምዴራችን ዋና የጉሌበት ምንጭ የሆነው አካሌ የቱ ነው ?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የነዲጅ ጉሌበት', 'B' => 'የንፋስ ጉሌበት', 'C' => 'የውሃ ጉሌበት', 'D' => 'የፀሀይ ጉሌበት']],
            ['text' => 'ከሚከተለት ውስጥ ሀይዴሮ ክልሪክ አሲዴ የሚይዘው የስርአተ ሌመት አካሌ ክፍሌ የቱ ነው ?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'አፍ', 'B' => 'ጨጓራ', 'C' => 'ትንሹ አንጀት', 'D' => 'ትሌቁ አንጀት']],
            ['text' => 'በአንዴ በተወሰነ አካባቢ በሰአት፣በዯቂቃ እና በየእሇቱ የሚቀያየር የአየር ፀባይ ምን ተብል ይጠራሌ', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የአየር ግፊት', 'B' => 'የአየር ንብረት', 'C' => 'የአየር ሁኔታ', 'D' => 'የአየር እፍጋት']],
            ['text' => 'ከሚከተለት ውስጥ ከፍተኛ ቦታ የሚገኝበት የኢትዮጵያ ክፍሌ የቱ ነው ?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ጎንዯር', 'B' => 'ኤርታላ', 'C' => 'ዳሌ', 'D' => 'የዯንከሌ በረሃ']],
            ['text' => 'ከሚከተለት ውስጥ ታዲሽ የተፈጥሮ ሀብት ያሌሆነው የቱ ነው ?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ውሃ', 'B' => 'ነዲጅ', 'C' => 'ንፋስ', 'D' => 'እፅዋት']],
            ['text' => 'ከአፈር አይነቶች ውስጥ ትንንሽ ቅንጣጢት(መጠን) ያሇው አፈር የቱ ነው ?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ሇም አፈር', 'B' => 'አሸዋማ አፈር', 'C' => 'ሇም አሸዋማ አፈር', 'D' => 'ሸክሊ አፈር']],
            ['text' => 'አፈር እንዲይሸረሸር ከምንጠቀምባቸው ዘዳዎች ውስጥ የማይካተተው የቱ ነው ?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'አግዴም ማረስ', 'B' => 'ዘር ማፈራረቅ', 'C' => 'ያሇገዯብ እፅዋትን መጠቀም', 'D' => 'እርከን መስራት']],
            ['text' => 'በየአመቱ የሚከበረው የጨምበሊሊ በዓሌ በዋናነት በየትኛው የማህበረሰብ ክፍሌ ይከበራሌ ?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ትግራይ', 'B' => 'ሲዲማ', 'C' => 'ወሊይታ', 'D' => 'ቤኒሻንጉሌ']],
            ['text' => 'የሴም ቋንቋ በይበሌጥ የሚናገሩ የማህበረሰቦች ክፍልች የትኞቹ ናቸው ?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የጉራጌ ማህበረሰቦች', 'B' => 'የኦሮሞ ማህበረሰቦች', 'C' => 'የሲዲማ ማህበረሰቦች', 'D' => 'የአፋር ማህበረሰቦች']],
            ['text' => 'ከሚከተለት ውስጥ በኢትዮጵያ የማይገኘው ቅርስ የቱ ነው ?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የሜሮይ የዴንጋይ ሊይ ፅሁፍ', 'B' => 'የአክሱም ሐውሌት', 'C' => 'የጥያ ትክሌ ዴንጋይ', 'D' => 'የሶፍ ዑመር ዋሻ']],
            ['text' => 'በሰሜን ብሔራዊ ፓርክ ውስጥ የሚገኝ በመጥፋት ሊይ ያሇ ብርቅዬ የደር እንስሳ የቱ ነው ?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ጉሬሊ', 'B' => 'ዝሆን', 'C' => 'አንበሳ', 'D' => 'ቀይ ቀበሮ']],
            ['text' => 'በሲጋራ ውስጥ የሚገኝ ሱስ አስያዥ ንጥረ ነገር የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ታር', 'B' => 'ቅርጣን', 'C' => 'ኒኮቲን', 'D' => 'ካርቦን ሞኖ ኦክሳይዴ']],
            ['text' => 'በኢትዮጵያ ውስጥ ሇዴርቅ መከሰት መንስኤ ያሌሆነው የቱ ነው ?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'በርሃማነት', 'B' => 'የዯን ቃጠል', 'C' => 'ተራራማ ቦታዎችን ቁሌቁሌ ማረስ', 'D' => 'ዲግም ዴነና']],
            ['text' => 'የምስራቅ አፍሪካ ዯቡባዊ ጫፍ (270 ዯቡብ) የሚገኝ አገር ማን ይባሊሌ?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ሶማሉያ', 'B' => 'ኬንያ', 'C' => 'ሞዛምቢክ', 'D' => 'ዛምቢያ']],
            ['text' => 'የካፕሪኮን መስመር የሚገኘው በስንት ዱግሪ ሊይ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => '23 1/2 ሰሜን', 'B' => '23 1/2 ዯቡብ', 'C' => '66 1/2 ሰሜን', 'D' => '66 1/2 ዯቡብ']],
            ['text' => 'ከሚከተለት ውስጥ ምሥራቅ አፍሪካን በዯቡብ በኩሌ የሚያዋስነው አገር የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ሰሜን ሱዳን', 'B' => 'ኤርትራ', 'C' => 'ዯቡብ ሱዳን', 'D' => 'ስዋዝሊንዴ']],
            ['text' => 'በምስራቅ አፍሪካ ከሚገኙ የውሃ አካሊት ውስጥ የማዲጋስካር ዯሴት የሚገኘው በየትኛው ነው ?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'በቀይ ባህር', 'B' => 'በኤዯን ባሕረ ሰሊጤ', 'C' => 'በአትሊንቲክ ውቅያኖስ', 'D' => 'ህንዴ ውቅያኖስ']],
            ['text' => 'በምስራቅ አፍሪካ ከሚገኙ ታሊሊቅ ተራራሮች መካከሌ በኢትዮጵያ የሚገኘው የቱ ነው ?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ራስ ዯጀን ተራራ', 'B' => 'ኪሉማንጃሮ ተራራ', 'C' => 'ሩዋንዛሪ ተራራ', 'D' => 'የኬንያ ተራራ']],
            ['text' => 'ከሚከተለት ወንዞች ውስጥ በዛምቢያ፣ዝምባቡዬ እና ሞዛምቢክ ዴንበር ሊይ የሚገኘው ወንዝ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የዛምቤዚ ወንዝ', 'B' => 'የሩቫማ ወንዝ', 'C' => 'የገናላ ወንዝ', 'D' => 'የአዋሽ ወንዝ']],
            ['text' => 'ኦክስጅንን ሇመሸከም የሚያስችሌ ሔሞግልቢን የሚባሌ ሀመሌማሌ ያሊቸው የዯም ህዋሶች ምን ተብሇው ይጠራለ?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ነጭ የዯም ህዋሶች', 'B' => 'ቀይ የዯም ህዋሶች', 'C' => 'ፕሊትላቶች', 'D' => 'ፕሊዝማዎች']],
            ['text' => 'ዯም በትሌቁ ዯም መሌስ ከሰውነታችን ወዯ ቀኝ አቀባይ ሌበ ገንዲ ከገባ በኋሊ ወዯ ሳንባ የሚዯርሰው በምን አይነት የዯም ስር ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'በትሌቁ ዯም ቅዲ', 'B' => 'በፑሌሞናሪ ቬይን', 'C' => 'በፑሌሞናሪ አርተሪ', 'D' => 'በትሌቁ ዯም መሌስ']],
            ['text' => 'በጉርምስና እና ኮርዲነት ወቅት በወንድችና በሴቶች ሊይ በጋራ የሚከሰት አካሊዊ ሇውጥ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የዴምፅ መጎርነን', 'B' => 'የዴምፅ መቅጠን', 'C' => 'የዘር ፈሳሽ ማመንጨት', 'D' => 'ክብዯት መጨመር']],
            ['text' => 'ከሚከተለት ውስጥ የስርአተ ትንፈሳ ጥቅም ያሌሆነው የቱ ነው ?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ሇማሽተት', 'B' => 'ሇመቅመስ', 'C' => 'ሇማውራት', 'D' => 'ሙቀት ሇማመጣጠን']],
            ['text' => 'አየር ወዯ ሰውነታችን ስናስገባ ዝቅተኛ መጠን ያሇውና ስናስወጣ ዯግሞ ከፍተኛ ሆኖ የሚወጣው የአየር ምንዝር የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ካርቦን ዲይኦክሳይዴ', 'B' => 'ኦክስጅን', 'C' => 'ናይትሮጅን', 'D' => 'አርገን']],
            ['text' => 'በንጥረት የዴብሌቅ መሇያ ዘዳ ውስጥ የሚከናወኑ ሁሇት አካሊዊ ሇውጦች ወይም ሂዯቶች ምን ምን ናቸው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ከፈሳሽ ወዯ ጠጣር', 'B' => 'ከጠጣር ወዯ ፈሳሽ', 'C' => 'ከጋዝ ወዯ ጠጣር', 'D' => 'ከጋዝ ወዯ ፈሳሽ']],
            ['text' => 'የተቀሊቀሇ ዘይትና ውሃ ሇመሇየት መጀመሪያ ማወቅ ያሇብን የትኛውን ባህሪ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ነጥበ ፍላት', 'B' => 'ነጥበ ቅሌጠት', 'C' => 'እፍግታ', 'D' => 'ሟሚነት']],
            ['text' => 'የእጅ ጋሪ፣መቀስ፣የጥፍር መቁረጫ በየትኛው ቀሊሌ ማሽን ውስጥ ይካተታሌ?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ሽብሌቅ', 'B' => 'መፈንቅሌ', 'C' => 'ሽክርክሪትና ዘንግ', 'D' => 'ሽክርክሪት']],
            ['text' => 'በምዴር ወገብ በስተ ዯቡብ የሚገኙ ሀገራት ዝናብ የሚያገኙት መቼ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ከሰኔ እስከ መስከረም', 'B' => 'ከሰኔ እስከ ሀምላ', 'C' => 'ከታህሳስ እስከ የካቲት', 'D' => 'በጥቅምት እና በሚያዝያ']],
            ['text' => 'በከፍተኛ እርጠበት እና በዯረቅ የአየር ንብረት ክሌልች ሊይ ከ50- 150 ሰሜን እና ዯቡብ ንፈቀ ክበብ የሚገኘው የአየር ንብረት ክሌሌ የትኛው ነው ?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የበረሃ የአየር ንብረት ክሌሌ', 'B' => 'የሐሩር ሞቃት የባህር ዲርቻ', 'C' => 'የሳር ምዴር ሞቃት የአየር ንብረት ክሌሌ', 'D' => 'የበረሃ የአየር ንብረት ክሌሌ']],
            ['text' => 'በሞዛምቢክና ማዲጋስካር ዲርቻዎች አካባቢ ሞቃት የአየር ንብረት እንዱኖር ያዯረገው የአየር ንብረት ተቆጣጣሪ የቱ ነው ?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ከፍታ', 'B' => 'የውቅያኖስ ሞገዴ', 'C' => 'ከምዴር ወገብ ያሇው ርቀት', 'D' => 'ከባህር ያሇው ርቀት']],
            ['text' => 'ስሇ ማእዴን ትክክሌ ያሌሆነው የቱ ነው ?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ማዕዴናት የገቢ ምንጭ ናቸው', 'B' => 'መሰረተ ሌማት ሇማስፋፋት ይጠቅማለ', 'C' => 'በቀሊለ ሉተኩ ወይም ሉታዯሱ ይችሊለ', 'D' => 'ማህበራዊ አገሌግልቶችን ሇማስፋፋት ይጠቅማለ']],
            ['text' => 'በምሥራቅ አፍሪካ የማዕዴን አጠቃቀም ተግዲሮት የሆነው የቱ ነው ?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ማዕዴናትን ከከርሰ ምዴር ሇማውጣት በቂ መሰረተ ሌማት አሇመኖር', 'B' => 'ማዕዴናትን ከከርሰ ምዴር ሇማውጣት በሙያው የሰሇጠነ የሰው ሀይሌ መኖር', 'C' => 'በማዕዴን ቁፋሮ የቴክኖልጂ እጥረት አሇመኖር', 'D' => 'አነስተኛ የሀገር ውሰጥ ፍሊጎት መኖር']],
            ['text' => 'ውጤታማ የተፈጥሮ ሀብት አጠቃቀም ሇማከናወን የትኛውን ዘዳ ተግባራዊ ማዴረግ አሇብን ?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የአፈር መሸርሸርን ሇመከሊከሌ ዛፍ መቁረጥ', 'B' => 'በቤት ውስጥ ውሃን ያሇገዯብ መጠቀም', 'C' => 'በወንዞች አካባቢ ያለ ዛፎችን ማስወገዴ', 'D' => 'ባዮ ጋዝ መጠቀም']],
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
