<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6EnvScienceQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = '6ኛ ክፍል አካባቢ ሳይንስ ሞዴል ፈተና 2018';
        $examId = DB::table('exams')->where('exam_title', $examTitle)->value('id');
        if (! $examId) {
            $this->command->error("Exam '$examTitle' not found. Run Grade6EnvScienceExamSeeder first.");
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
            ['text' => 'ፍፁማዊ መገኛ ማለት ምን ማለት ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'አንድን ታዋቂ ቦታ በመጠቆም ማግኘት የምንችልበት', 'B' => 'ተራራማ ቦታዎችን በመጠቀም አንድን ቦታ የምናገኝበት', 'C' => 'በካርታ ወይም በሉዕል ላይ የዲግሪ ልኬትን በመጠቀም አንድን ቦታ የምናገኝበት', 'D' => 'አራቱንም መሠረታዊ አቅጣጫዎች በመሬት ላይ በመጠቀም አንድን ቦታ የምናገኝበት']],
            ['text' => 'ኢትዮጵያን በስተሰሜን አቅጣጫ የሚያዋስን አገር የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ሱዳን', 'B' => 'ሶማሊያ', 'C' => 'ኤርትራ', 'D' => 'ኬንያ']],
            ['text' => 'የጥያ ትክሌ ድንጋይ ፍፁማዊ መገኛው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => '80°25′58″ ሰሜን ኬክሮስ እና 35°36′35″ ምስራቅ ኬንትሮስ', 'B' => '9°21′56″ ደቡብ ኬክሮስ እና 35°35′36″ ምስራቅ ኬንትሮስ', 'C' => '7°25′57″ ደቡብ ኬክሮስ እና 40°35′37″ ምስራቅ ኬንትሮስ', 'D' => '8°25′58″ ሰሜን ኬክሮስ እና 38°36′35″ ምስራቅ ኬንትሮስ']],
            ['text' => 'ከሚከተሉት ውስጥ የጎግል ካርታ ጥቅም ያልሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'መረጃን ማከማቸት', 'B' => 'የሳተላይት ምስሎችን ለመውሰድ', 'C' => 'የአየር ላይ ፎቶግራፍ ማንሳት', 'D' => 'የገበያ ትስስር ለመፍጠር']],
            ['text' => 'አንድ ቦታን ሙሉ በሙሉ ወይም በከፊል በዝርግ ወረቀት ላይ ሊያሳየን የሚችለው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ፍፁም መገኛ', 'B' => 'ካርታ', 'C' => 'ሉዕል', 'D' => 'አንፃራዊ መገኛ']],
            ['text' => 'ምግብ ጥቃቅን ወደ ሆኑና በቀላሉ ወደ ደም ውስጥ ሊሰርጉ ወደሚችሉበት ደረጃ የመቀየር ሂደት ምን ተብሎ ይጠራል?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ሥርዓተ ትንፋሽ', 'B' => 'ሥርዓተ ልመት', 'C' => 'የደም ዑደት', 'D' => 'ሥርዓተ ፅዳጅ']],
            ['text' => 'ከሚከተሉት ውስጥ ሃይድሮክሎሪክ አሲድ የሚይዘው የሥርዓተ ልመት አካል የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'አፍ', 'B' => 'ጨጓራ', 'C' => 'ትንሹ አንጀት', 'D' => 'ትልቁ አንጀት']],
            ['text' => 'ከሚከተሉት ውስጥ ንጥረ ነገር የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ውሃ', 'B' => 'ካርቦን ዳይኦክሳይድ', 'C' => 'ኦክስጅን', 'D' => 'ሰልፈር ኦክሳይድ']],
            ['text' => 'ከሚከተሉት ውስጥ የውህድ ዘር ድብልቅ የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ደም', 'B' => 'አየር', 'C' => 'ወተት', 'D' => 'የአሸዋና የውሃ ድብልቅ']],
            ['text' => 'ሁለት ኩንታል ስንት ኪሎ ግራም ይሆናል?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => '200 ኪ.ግ', 'B' => '400 ኪ.ግ', 'C' => '2.5 ኪ.ግ', 'D' => '800 ኪ.ግ']],
            ['text' => 'ከሚከተሉት ውስጥ በጨጓራ ውስጥ የሚገኘው አሲድ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ሲትሪክ አሲድ', 'B' => 'ላክቲክ አሲድ', 'C' => 'ስልፈሪክ አሲድ', 'D' => 'ሃይድሮክሎሪክ አሲድ']],
            ['text' => 'ከሚከተሉት የጉልበት ምንጮች ውስጥ ለምድራችን ዋና የጉልበት ምንጭ የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የነዳጅ ጉልበት', 'B' => 'የንፋስ ጉልበት', 'C' => 'የውሃ ጉልበት', 'D' => 'የፀሐይ ጉልበት']],
            ['text' => 'ከሚከተሉት ቁሶች ውስጥ ድምፅ በዝግታ የሚያልፈው በትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ጋዝ', 'B' => 'ፈሳሽ', 'C' => 'ብረት', 'D' => 'በውሃ']],
            ['text' => 'በአንድ በተወሰነ አካባቢ በሰዓት፣ በደቂቃ እና በየዕለቱ የሚቀያየር የአየር ፀባይ ምን ተብሎ ይጠራል?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የአየር ግፊት', 'B' => 'የአየር ንብረት', 'C' => 'የአየር ሁኔታ', 'D' => 'የአየር እፍጋት']],
            ['text' => 'ከሚከተሉት ውስጥ ከፍተኛ ቦታ የሚገኝበት የኢትዮጵያ ክፍል የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ጎንደር', 'B' => 'ኤርታሌ', 'C' => 'ዳሎል', 'D' => 'የደንከል በረሃ']],
            ['text' => 'ከሚከተሉት ውስጥ ታዳሽ የተፈጥሮ ሀብት ያልሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ውሃ', 'B' => 'ነዳጅ', 'C' => 'ንፋስ', 'D' => 'እፅዋት']],
            ['text' => 'ከአፈር ዓይነቶች ውስጥ ትንንሽ ቅንጣጢት ያለው አፈር የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ለም አፈር', 'B' => 'አሸዋማ አፈር', 'C' => 'ለም አሸዋማ አፈር', 'D' => 'ሸክላ አፈር']],
            ['text' => 'አፈር እንዳይሸረሸር ከምንጠቀምባቸው ዘዴዎች ውስጥ የማይካተተው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'አግድም ማረስ', 'B' => 'ዘር ማፈራረቅ', 'C' => 'ያለገደብ እፅዋትን መጠቀም', 'D' => 'እርከን መስራት']],
            ['text' => 'ስለ ምስራቃዊ አፍሪካ ቀጠና ትክክል የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => '18° ሰሜን እስከ 27° ደቡብ ኬክሮስ', 'B' => '22° ምስራቅ እስከ 51° ምስራቅ ኬንትሮስ', 'C' => '18° ደቡብ እስከ 27° ሰሜን ኬክሮስ', 'D' => 'በአፍሪካ አህጉር መካከለኛ ክልል ይገኛል']],
            ['text' => 'ከሚከተሉት ውስጥ ኢትዮጵያ የምትገኝበት የአፍሪካ ቀጠና የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ሰሜናዊ አፍሪካ', 'B' => 'መካከለኛ አፍሪካ', 'C' => 'ምዕራባዊ አፍሪካ', 'D' => 'ምስራቃዊ አፍሪካ']],
            ['text' => 'የምስራቅ አፍሪካ ደቡባዊ ጫፍ (27° ደቡብ) የሚገኝበት አገር ማን ይባላል?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ሶማሊያ', 'B' => 'ኬንያ', 'C' => 'ሞዛምቢክ', 'D' => 'ዛምቢያ']],
            ['text' => 'የካፕሪኮርን መስመር የሚገኘው በስንት ዲግሪ ላይ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => '23½° ሰሜን', 'B' => '23½° ደቡብ', 'C' => '66½° ሰሜን', 'D' => '66½° ደቡብ']],
            ['text' => 'ከሚከተሉት ውስጥ ምስራቅ አፍሪካን በደቡብ በኩል የሚያዋስነው አገር የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ሰሜን ሱዳን', 'B' => 'ኤርትራ', 'C' => 'ደቡብ ሱዳን', 'D' => 'ስዋዝላንድ']],
            ['text' => 'በምስራቅ አፍሪካ ከሚገኙ የውሃ አካላት ውስጥ የማዳጋስካር ደሴት የሚገኘው በየትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'በቀይ ባህር', 'B' => 'በኤደን ባህረ ሰላጤ', 'C' => 'በአትላንቲክ ውቅያኖስ', 'D' => 'በህንድ ውቅያኖስ']],
            ['text' => 'በምስራቅ አፍሪካ ከሚገኙ ታላላቅ ተራራዎች መካከል በኢትዮጵያ የሚገኘው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ራስ ደጀን ተራራ', 'B' => 'ኪሊማንጃሮ ተራራ', 'C' => 'ሩዋንዛሪ ተራራ', 'D' => 'የኬንያ ተራራ']],
            ['text' => 'ከሚከተሉት ወንዞች ውስጥ በዛምቢያ፣ ዝምባቡዌ እና ሞዛምቢክ ድንበር ላይ የሚገኘው ወንዝ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የዛምቤዚ ወንዝ', 'B' => 'የሩቫማ ወንዝ', 'C' => 'የገናላ ወንዝ', 'D' => 'የአዋሽ ወንዝ']],
            ['text' => 'ኦክስጅንን ለመሸከም የሚያስችል ሂሞግሎቢን የተባለ ሀመልማል ያላቸው የደም ህዋሶች ምን ተብለው ይጠራሉ?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ነጭ የደም ህዋሶች', 'B' => 'ቀይ የደም ህዋሶች', 'C' => 'ፕሌትሌቶች', 'D' => 'ፕላዝማዎች']],
            ['text' => 'ደም በትልቁ የደም መልስ ከሰውነታችን ወደ ቀኝ አቀባይ ልብ ገንዳ ከገባ በኋላ ወደ ሳንባ የሚደርሰው በምን ዓይነት የደም ስር ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'በትልቁ የደም ቅዳ', 'B' => 'በፑልሞናሪ ቬይን', 'C' => 'በፑልሞናሪ አርተሪ', 'D' => 'በትልቁ የደም መልስ']],
            ['text' => 'በጉርምስና እና ኮርዳነት ወቅት በወንዶችና በሴቶች ላይ በጋራ የሚከሰት አካላዊ ለውጥ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የድምፅ መጎርነን', 'B' => 'የድምፅ መቅጠን', 'C' => 'የዘር ፈሳሽ ማመንጨት', 'D' => 'ክብደት መጨመር']],
            ['text' => 'ከሚከተሉት ውስጥ የሥርዓተ ትንፋሽ ጥቅም ያልሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ለማሽተት', 'B' => 'ለመቅመስ', 'C' => 'ለማውራት', 'D' => 'ሙቀት ማመጣጠን']],
            ['text' => 'አየር ወደ ሰውነታችን ስናስገባ ዝቅተኛ መጠን ያለውና ስናስወጣ ደግሞ ከፍተኛ ሆኖ የሚወጣው የአየር ምንዝር የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ካርቦን ዳይኦክሳይድ', 'B' => 'ኦክስጅን', 'C' => 'ናይትሮጅን', 'D' => 'አርጎን']],
            ['text' => 'በንጥረት ድብልቅ መለያ ዘዴ ውስጥ የሚከናወኑ ሁለት አካላዊ ለውጦች ወይም ሂደቶች ምን ምን ናቸው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ከፈሳሽ ወደ ጠጣር', 'B' => 'ከጠጣር ወደ ፈሳሽ', 'C' => 'ከጋዝ ወደ ጠጣር', 'D' => 'ከጋዝ ወደ ፈሳሽ']],
            ['text' => 'የተቀላቀለ ዘይትና ውሃ መለየት ለመጀመሪያ ማወቅ ያለብን የትኛውን ባህሪ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ነጥብ ፍላት', 'B' => 'ነጥብ ቅልጠት', 'C' => 'እፍግታ', 'D' => 'ሟሚነት']],
            ['text' => 'የእጅ ጋሪ፣ መቀስ፣ የጥፍር መቁረጫ በየትኛው ቀላል ማሽን ውስጥ ይካተታል?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ሽብልቅ', 'B' => 'መፈንቅል', 'C' => 'ሽክርክሪትና ዘንግ', 'D' => 'ሽክርክሪት']],
            ['text' => 'በምድር ወገብ በስተደቡብ የሚገኙ ሀገራት ዝናብ የሚያገኙት መቼ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ከሰኔ እስከ መስከረም', 'B' => 'ከሰኔ እስከ ሐምሌ', 'C' => 'ከታህሳስ እስከ የካቲት', 'D' => 'በጥቅምት እና በሚያዝያ']],
            ['text' => 'በከፍተኛ እርጥበት እና በደረቅ የአየር ንብረት ክልሎች ላይ ከ5° እስከ 15° ሰሜን እና ደቡብ ንፍቀ ክበብ የሚገኘው የአየር ንብረት ክልል የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የበረሃ የአየር ንብረት ክልል', 'B' => 'የሐሩር ሞቃት የባህር ዳርቻ', 'C' => 'የሳር ምድር ሞቃት የአየር ንብረት ክልል', 'D' => 'የበረሃ የአየር ንብረት ክልል']],
            ['text' => 'በሞዛምቢክና ማዳጋስካር ዳርቻዎች አካባቢ ሞቃት የአየር ንብረት እንዲኖር ያደረገው የአየር ንብረት ተቆጣጣሪ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ከፍታ', 'B' => 'የውቅያኖስ ሞገድ', 'C' => 'ከምድር ወገብ ያለው ርቀት', 'D' => 'ከባህር ያለው ርቀት']],
            ['text' => 'ስለ ማዕድን ትክክል ያልሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ማዕድናት የገቢ ምንጭ ናቸው', 'B' => 'መሠረተ ልማት ለማስፋፋት ይጠቅማሉ', 'C' => 'በቀላሉ ሊተኩ ወይም ሊታደሱ ይችላሉ', 'D' => 'ማህበራዊ አገልግሎቶችን ለማስፋት ይጠቅማሉ']],
            ['text' => 'በምስራቅ አፍሪካ የማዕድን አጠቃቀም ተግዳሮት የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ማዕድናትን ከከርሰ ምድር ለማውጣት በቂ መሠረተ ልማት አለመኖር', 'B' => 'ማዕድናትን ከከርሰ ምድር ለማውጣት በሙያው የሰለጠነ የሰው ኃይል መኖር', 'C' => 'በማዕድን ቁፋሮ የቴክኖሎጂ እጥረት አለመኖር', 'D' => 'አነስተኛ የሀገር ውስጥ ፍላጎት መኖር']],
            ['text' => 'ውጤታማ የተፈጥሮ ሀብት አጠቃቀም ለማከናወን የትኛውን ዘዴ ተግባራዊ ማድረግ አለብን?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የአፈር መሸርሸርን ለመከላከል ዛፍ መቁረጥ', 'B' => 'በቤት ውስጥ ውሃን ያለገደብ መጠቀም', 'C' => 'በወንዞች አካባቢ ያሉ ዛፎችን ማስወገድ', 'D' => 'ባዮ ጋዝ መጠቀም']],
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
