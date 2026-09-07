<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6AradaAmharicQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'አራዲ ክፍሇ ከተማ የ6ኛ ክፍል አማርኛ የ2018 ዓ.ም ሞዳል ፇተና';
        $examId = DB::table('exams')->where('exam_title', $examTitle)->value('id');
        if (! $examId) {
            $this->command->error("Exam '$examTitle' not found. Run Grade6AradaAmharicExamSeeder first.");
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
            ['text' => 'አሪዎች የሚናገሩት ቋንቋ ________ ተብሎ ይጠራል፡፡', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ማሌኛ', 'B' => 'ባኮ ጋዘርኛ', 'C' => 'አሪኛ', 'D' => 'አማርኛ']],
            ['text' => 'አሪዎችን በምዕራብ በኩል የሚዋሰኑት ስንት ብሔረሰቦች ናቸው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሁሇት', 'B' => 'አራት', 'C' => 'አንዴ', 'D' => 'ሶስት']],
            ['text' => 'የአሪ ብሔረሰብ አባላት ብዛት ስንት ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አስራ አምስት ሺ', 'B' => 'አንዴ መቶ አምስት ሺ', 'C' => 'አንዴ መቶ ሃምሳ ሺ', 'D' => 'ሃምሳ ሺ']],
            ['text' => 'ቡና በአብዛኛው የሚያመርቱት ሇገበያ ነው፡፡ ሇተሠመረበት ቃል ተመሳሳይ ፍቺ ___ ነው፡፡', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሇንግዴ ልውውጥ', 'B' => 'ምርት ሇማሳዯግ', 'C' => 'ሇእርዲታ', 'D' => 'ሇከተብቶች መኖ']],
            ['text' => 'በምዕራብ ከአሪዎች ጋር የሚጎራበቱት የትኞቹ ብሔረሰቦች ናቸው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሙርሲ', 'B' => 'ማሌ', 'C' => 'ሀመር', 'D' => 'በና']],
            ['text' => 'የአሪ ብሔረሰብ ዴንበርተኛ የሆኑት ብሔረሰቦች የትኞቹ ናቸው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ከጎፊ', 'B' => 'ከሀመር', 'C' => 'ከገሇብ', 'D' => 'ሁለም']],
            ['text' => '________ ትርጉም አዘል የሆነ የመጨረሻ የቋንቋ ንዑስ ክፍል ነው፡፡', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ቅጥያ', 'B' => 'ምዕላዴ', 'C' => 'ዓረፍተ ነገር', 'D' => 'አንቀፅ']],
            ['text' => 'እሱ፣ እሷ፣ እነሱ የሚለት ተውላጠ ስሞች ስንተኛ መዯብ ናቸው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አንዯኛ መዯብ', 'B' => 'ሁሇተኛ መዯብ', 'C' => 'ሶስተኛ መዯብ', 'D' => 'መዯብን አይገልጹም']],
            ['text' => 'ሁከት ብሇን ጫጫታ ካልን ህቡዕ ብሇን ________እንላሇን፡፡', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ዴብቅ', 'B' => 'ገሀዴ', 'C' => 'ሀቅ', 'D' => 'ልዩ']],
            ['text' => 'ከሚከተለት ውስጥ የቢጋር ሳጥን ጥቅም ያልሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የፅሁፈን ዋና ዋና ዝርዝር ሀሳቦች ሇመሇየት', 'B' => 'መካተት ያሇበትን በፅሁፍ ሇማካተት', 'C' => 'የአንባቢን ማንነት መሇየት', 'D' => 'ሀሳቦችን በተገቢው ቅዯም ተከተል ሇማቅረብ']],
            ['text' => 'ከሚከተለት መካከል ከሀይሇኛነቱ የሚሇው ቃል በትክክል ተነጣጥሎ የተፃፇው በየትኛው አማራጭ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ከ- ሀይል -ኧኛ -ነቱ', 'B' => 'ከሀይል -ኧኛ -ነት -ኡ', 'C' => 'ከሀይል-ኧኛ -ነቱ -ኡ', 'D' => 'ከ -ሀይል -ኧኛ -ነት -ኡ']],
            ['text' => 'ቃላዊ ግጥም የማህበረሰቡ አንጡር ሀብት ነው። ሇተሰመረበት ቃል አገባባዊ ፍቺው -------- ነው።', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ወርቅና ብር', 'B' => 'የሚሸጥ', 'C' => 'የግል', 'D' => 'ፇላጊ ያጣ']],
            ['text' => 'ከሚከተለት አ/ነገሮች አንደ ስሇ ገሇጭ ዴርሰት ትክክሇኛ ሀሳብ የያዘ ነው።', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የአንዴን ነገር ጠንካራና ዯካማ፣ጠቃሚና ጎጂ ጎን እያነፃፀሩ ሇማቅረብ የሚችል የዴርሰት አይነት ነው።', 'B' => 'አንዴን ነገር ከምን ከምን እንዯተሰራ በውስጡ የሚገኙ ንጥረ ነገሮች ባህሪያት ሇመስራዲት የሚውል የዴርሰት አይነት ነው።', 'C' => 'አንዴን ዴርጊት ወይም ክስተት የተፇፀመበትን ሁኔታ በጊዜ፣ በዴርጊትና በቅዯም ተከተል የሚቀርብበት ዴርሰት አይነት ነው።', 'D' => 'የአንዴን ነገር ወይም ዴርጊት አጠቃላይ ሁኔታ በአይን እንዯሚታይ፣ በጆሮ እንዯሚዯመጥ፣ በአካል እንዯሚዲሰስ አዴርጎ የሚያቀርብ የዴርሰት አይነት ነው።']],
            ['text' => 'ከሚከተለት ውስጥ የሁኔታ ተውሳከ ግስ የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ቅዴም', 'B' => 'ክፈኛ', 'C' => 'የዛሬ አመት', 'D' => 'እዚህ']],
            ['text' => 'ስሇ አንቀፅ ከተዘረዘሩት ውስጥ ስህተት የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የሀሳብ ዝምዴና ያላቸውን አ/ነገሮችን ይይዛል።', 'B' => 'ከአንዴ በላይ ነጠላ ሀሳቦችን ይይዛል።', 'C' => 'አነስተኛ የዴርሰት ክፍል ነው።', 'D' => 'አንዴ ነጠላ ሀሳብ ብቻ ይይዛል።']],
            ['text' => 'የጊዜ ተውሳከግስ በአረፍተ ነገር ውስጥ ምን የሚሇውን ጥያቄ ይመልሳል?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የት?', 'B' => 'ምን ?', 'C' => 'መቼ?', 'D' => 'ሇምን?']],
            ['text' => 'ከሚከተለት መካከል በትክክል ተነጣጥሎ የተፃፇው ቃል የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የ- አባቶች- ኣች- ሁ', 'B' => 'የአባት- ኦች- ኣች- ሁ- ን', 'C' => 'የ- አባት- ኦች- ኣችሁን', 'D' => 'የ- አባት- ኦች- ኣችሁ- ን']],
            ['text' => 'ከሚከተለት ጥንዴ ቃላት መካከል ተቃራኒ ሆነው የተፃፈት በየትኛው አማራጭ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ጭንቅ፤ጥብብ', 'B' => 'እጥን፤ምጥን', 'C' => 'ዋጥ ፤ ሰልቅጥ', 'D' => 'ብዴግ ፤ ቁጭ']],
            ['text' => 'ከሚከተለት ውስጥ በጥያቄና መልስ የሚቀርበው የስነ-ቃል አይነት የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'እንቆቅልሽ', 'B' => 'ሙሾ', 'C' => 'ተረት', 'D' => 'ፈከራና ሽሇላ']],
            ['text' => 'ከተዘረዘሩት ውስጥ የተጽዎ ስም የሆኑት የትኞቹ ናቸው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ወንጪ፣ አዱስ አበባ፣ ዯጀኔ', 'B' => 'ወንዴ፣ ተራራ፣ ቤት', 'C' => 'ትምህርት፣ ጥላቻ፣ እውቀት', 'D' => 'ዴንጋይ፣ ከተማ፣ እንጨት']],
            ['text' => 'አንዲንዴ መጤ ባህሎች የራሳችንን ባህል እንዱያጠፈብን መጠንቀቅ አሇብን፡፡ የተሠመረበት ቃል ተመሳሳይ ________ ነው፡፡', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የዴሮ', 'B' => 'አዱስ', 'C' => 'ነባር', 'D' => 'የቆየ']],
            ['text' => 'ሁሇት ነገሮችን በመውሰዴ ስሇ ልዩነታቸው ብንጽፍ ከዴርሰት አይነቶች ውስጥ በየትኛው ይመዯባል?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ተራኪ ዴርሰት', 'B' => 'ገላጭ ዴርሰት', 'C' => 'ስእላዊ ዴርሰት', 'D' => 'አከራካሪ ዯርሰት']],
            ['text' => 'የ- ሚመረት- ኡ- በት- ና ከሚከተሇው አማራጭ ውስጥ በትክክል ተጣምሮ የተፃፇው በየትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የሚመረቱበትና', 'B' => 'የሚመረቱበት', 'C' => 'የሚመረቱበትን', 'D' => 'የሚመረት']],
            ['text' => 'የሚከተለትን ቅዯም ተከተላቸውን ያልጠበቁ የዴርጊቶች ሂዯቶች ተስተካክሇው የሚነበቡት በየትኛው አማራጭ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => '4፣ 6፣ 5፣ 2፣ 3፣ 1', 'B' => '4፣ 6፣ 3፣ 1፣ 5፣ 2', 'C' => '4፣ 3፣ 6፣ 1፣ 2፣ 5', 'D' => '4፣ 5፣ 3፣ 1፣ 6፣ 2']],
            ['text' => 'ሠዎች የተናገሩትን ንግግር በፅሁፍ ውስጥ ሇማመልከት የምንጠቀምበት የስርዓተ ነጥብ ዓይነት ________ ነው፡፡', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ትምህርተ ስላቅ', 'B' => 'ትምህርተ ጥቅስ', 'C' => 'አራት ነጥብ', 'D' => 'ሁሇት ነጥብ']],
            ['text' => 'የሚከተሇው ፅሁፍ ከየትኛው የዴርሰት አይነት እንዯሚመዯብ የሚያመሇክተው አማራጭ የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ገላጭ ዴርሰት', 'B' => 'ተራኪ ዴርሰት', 'C' => 'አመዛዛኝ ዴርሰት', 'D' => 'ስዕላዊ ዴርሰት']],
            ['text' => '‹‹ተማሪ ጎበዝ እናቴ ትፇልጋሇች እንዴሆንላት›› የሚለት ቃላት ቅዯም ተከተል የምናገኘው ዓረፍተ ነገር የትኛው ነው', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ተማሪ ጎበዝ እናቴ እንዴሆንላት ትፇልጋሇች፡፡', 'B' => 'እናቴ ትፇልጋሇች ተማሪ ጎበዝ እንዴሆንላት፡፡', 'C' => 'እናቴ ጎበዝ ተማሪ እንዴሆንላት ትፇልጋሇች፡፡', 'D' => 'ትፇልጋሇችእናቴ እንዴሆንላት ጎበዝ ተማሪ፡፡']],
            ['text' => 'ከሚከተለት ቅርፆች መካከል ሀይሇቃለ መጀመሪያ ሲመጣ የትኛውን ቅርጽ እንጠቀማሇን?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሀ', 'B' => 'ሇ', 'C' => 'ሐ', 'D' => 'መ']],
            ['text' => 'ፇሪ ጨነቀው ተርበዯበዯ፣ ጥይት ዘነበ እሳት ወረዯ፡፡ ውረዴ እንውረዴ ተባባለና፣ አስዯበዯቡት አፊፍ-----------፡፡ ከሚከተለት ውስጥ ግጥሙን የሚያሟላው ቃል የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አዩና', 'B' => 'ሄደና', 'C' => 'ቆሙና', 'D' => 'ቁጭ ብሇው']],
            ['text' => 'ምኞት ቆቅ ናት፡፡ በሚሇው አ/ነገር ውስጥ የተሰመረበት ቃል ፍካሬያዊ ፍቺው-------ነው፡፡', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ወፍ', 'B' => 'ፇሪ', 'C' => 'በራሪ', 'D' => 'ንቁ']],
            ['text' => 'አስቴር በሁሇተኛ ዱግሪ ተመረቀች፡፡ በሚሇው አ/ነገር ውስጥ የዴርጊት ጊዜው-------- ነው፡፡', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አሁን ጊዜ', 'B' => 'የትንቢት ጊዜ', 'C' => 'የወዯፉት ጊዜ', 'D' => 'የሀላፉ ጊዜ']],
            ['text' => 'አንዴ ቃል በቀጥታ ከሚኖረው ፍቺ ባሻገር የሚሰጠው ሚስጥራዊ ፍቺ------- ነው፡፡', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'እማሬያዊ ፍቺ', 'B' => 'አውዲዊ ፍቺ', 'C' => 'ፍካሬያዊ ፍቺ', 'D' => 'ተቃራኒ ፍቺ']],
            ['text' => 'ጀግና ነህ ይላለ የታል ጀግንነትህ፣ ሴት በፇተሇችው የታሰረው ጣትህ፡፡ ይህ ስነ-ቃላዊ ግጥም የሚነገረው በምን ጊዜ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'በፈከራ', 'B' => 'በሙሾ', 'C' => 'በአጨዲ', 'D' => 'በሰርግ']],
            ['text' => 'የተዋስኩትን መፅሀፍ በማግስቱ እንዴመልስ ጠይቆኝ ነበር፡፡ በሚሇው አ/ነገር ውስጥ የተሰመረበት ቃል የምን ተውሳከ ግስ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የቦታ', 'B' => 'የጊዜ', 'C' => 'የሁኔታ', 'D' => 'መልሱ አልተሰጠም']],
            ['text' => 'ከሚከተለት ቃላት መካከል የመነሻ ቅጥያ ብቻ ያሇው ቃል የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የዲበረው', 'B' => 'ዯበራት', 'C' => 'ያልዲበረ', 'D' => 'በመዲበራቸው']],
            ['text' => 'በአንቀፁ የሚነሳውን ጉዲይ ጠቅሇል አዴርጎ የሚያነሳ ዓ/ነገር ምን ይባላል?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሀይሇ ቃል', 'B' => 'መግቢያ', 'C' => 'ሀተታ', 'D' => 'መዘርዘር ዓ/ነገር']],
            ['text' => 'በአንዴ ትንፊሽ የሚነበብ የስንኝ አካል ምን ይባላል?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አንጓ(አርኤ)', 'B' => 'ቤት', 'C' => 'ሀረግ', 'D' => 'ቤት ፇረሰ']],
            ['text' => 'አንዴ ዴርሰት ሇመጻፍ ርዕስ ከተመረጠ በኋላ ቀጣዩ ተግባር ---------- ነው፡፡', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ርዕሱን መግሇጽ', 'B' => 'አስተዋፅኦ መንዯፍ', 'C' => 'ቃላት መምረጥ', 'D' => 'አንቀፅ መፃፍ']],
            ['text' => 'ከሚከተለት ቃላት መካከል መነሻና መዴረሻ ቅጥያ የያዘው ቃል የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ገዛችን', 'B' => 'ከሄዯበት', 'C' => 'ከመጣ', 'D' => 'ሄዲቹ']],
            ['text' => 'አይነት ገላጭን የሚያመሇክት ምዕላዴ የያዘው ቃል የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አሸዋማ', 'B' => 'ኢትዮጵያዊ', 'C' => 'በጉ', 'D' => 'ዴመቶች']],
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
