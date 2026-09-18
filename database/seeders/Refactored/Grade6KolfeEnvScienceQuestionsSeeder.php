<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6KolfeEnvScienceQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'ኮልፌ ቀራንዮ ክፍለ ከተማ የ6ኛ ክፍል አካባቢ ሳይንስ ሞዴል ፈተና (ጥር 2017)';
        $examId = DB::table('exams')->where('exam_title', $examTitle)->value('id');
        if (! $examId) {
            $this->command->error("Exam '$examTitle' not found. Run Grade6KolfeEnvScienceExamSeeder first.");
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
            ['text' => 'የአንድን ቦታ አንፃራዊ መገኛ በቀጥታ ለመግለፅ የማይጠቅመው አገላለፅ የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'በሰተ ቀኝ', 'B' => 'በሰተ ግራ', 'C' => 'ፊት ለፊት', 'D' => '15° ምስራቅ']],
            ['text' => 'ከሚከተሉት ሀገራት ውስጥ ኢትዮጵያን በሰተ ደቡብ በኩል የሚያዋስነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ኤርትራ', 'B' => 'ጅቡቲ', 'C' => 'ኬንያ', 'D' => 'ሱዳን']],
            ['text' => 'የጥያ ትክል ድንጋዮች መገኛ የት ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'በኦሮሚያ', 'B' => 'በጉራጌ', 'C' => 'በወላይታ', 'D' => 'በትግራይ']],
            ['text' => 'ስለ ንድፍ ካርታ ትክክል ያልሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'በአጭር ጊዜ መሳል ይቻላል', 'B' => 'በዝርግ ወረቀት የሚሳል ነው', 'C' => 'በቀላሉ መለየት ይቻላል', 'D' => 'ለመስራት አስቸጋሪ ነው']],
            ['text' => 'የምግብ ልመት የሚጠናቀቅበት የስርዓተ ልመት የአካል ክፍል ----------------ይባላል።', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'አፍ', 'B' => 'ትንሹ አንጀት', 'C' => 'ጨጓራ', 'D' => 'ትልቁ አንጀት']],
            ['text' => 'ከሚከተሉት ውስጥ ቁስ አካል ያልሆነው የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ብረት', 'B' => 'ውሃ', 'C' => 'ብርሃን', 'D' => 'ድንጋይ']],
            ['text' => 'ሁለትና ከዚያ በላይ ከሆኑ ንጥረ ነገሮች በኬሚካዊ መስተጋብር የሚፈጠር ልዩ ቁስ የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ንጥረ ነገር', 'B' => 'ውህድ', 'C' => 'ድብልቅ', 'D' => 'ቁስ አካል']],
            ['text' => 'ከሚከተሉት ውስጥ "ጨው" የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ማግኒዚየም ኦክሳይድ', 'B' => 'ሶድየም ኦክሳይድ', 'C' => 'ሶድየም ክሎራይድ', 'D' => 'ሰልፈር ዳይኦክሳይድ']],
            ['text' => 'ከሚከተሉት ውስጥ አለም አቀፍ የመጠነ ቁስ መለኪያ አሀድ ምን ተብሎ ይጠራል?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ኪሎ ግራም', 'B' => 'ሜትር', 'C' => 'ቴርሞ ሜትር', 'D' => 'ሚዛን']],
            ['text' => 'ድምፅን በከፍተኛ ፍጥነት ማስተላለፍ የሚችለው የትኛው ቁስ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ወና', 'B' => 'አየር', 'C' => 'ብረት', 'D' => 'ውሃ']],
            ['text' => 'በአንድ አካባቢ የሚስተዋል የዕለቱ የአየር ሙቀት፣ ቅዝቃዜ፣ የዝናብ እና የነፋስ ሁኔታ ነው።', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የአየር ንብረት', 'B' => 'የአየር ፀባይ', 'C' => 'የአየር ግፊት', 'D' => 'ደመና']],
            ['text' => 'በጣም ሞቃታማ እና ደረቃማ የሆነ የአየር ንብረት ክልል የሆነው የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'በረሃማ', 'B' => 'ቆላማ', 'C' => 'ወይና ደጋማ', 'D' => 'ደጋማ']],
            ['text' => 'ከሚከተሉት ውስጥ የአየር ንብረት ተቆጣጣሪ ያልሆነው የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ከፍታ', 'B' => 'ከባህር ያለው ርቀት', 'C' => 'ኬክሮስ', 'D' => 'ኬንትሮስ']],
            ['text' => 'ከሚከተሉት ውሰጥ ታዳሽ ያልሆነ የተፈጥሮ ሀብት የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የከሰል ድንጋይ', 'B' => 'እንጨት', 'C' => 'ወርቅ', 'D' => 'ሁሉም']],
            ['text' => 'ለተክሎች ዕድገት ተስማሚ የሆነው የአፈር አይነት የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'አሸዋማ አፈር', 'B' => 'ለም አፈር', 'C' => 'ሸክላ አፈር', 'D' => 'ቀይ አፈር']],
            ['text' => 'ከሚከተሉት ውስጥ የአፈር መሸርሸር መንስኤ ያልሆነው የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ተዳፋት መሬትን ቁልቁል ማረስ', 'B' => 'ኩታ ገጠም የአስተራረስ ዘዴን አለመጠቀም', 'C' => 'ዛፍ መትከል', 'D' => 'የደን መጨፍጨፍ']],
            ['text' => 'በካርታ ወይም በሉል ላይ ከምስራቅ ወደ ምዕራብ የተሰመሩ የሃሳብ መስመሮች ምን ይባላሉ?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የኬክሮስ መስመሮች', 'B' => 'የኬንትሮስ መስመሮች', 'C' => 'ቋሚ መስመሮች', 'D' => 'ተቋራጭ መስመሮች']],
            ['text' => 'ስለ አግዳሚና ቋሚ መስመሮች ትክክል ያልሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ቋሚ መስመሮች ከሰሜን ወደ ደቡብ ይሰመራሉ', 'B' => 'የአግዳሚ መስመሮችመነሻግሪኒዊችሜሪዲያንነው', 'C' => 'ቋሚ መስመሮች መሬትን ምስራቃዊና ምዕራባዊ ብሎ ለመክፈል ይጠቅማሉ', 'D' => 'ቋሚ እና አግዳሚ መስመሮች በሉል እና በካርታ ላይ ብቻ የሚገኙ መስመሮች ናቸው']],
            ['text' => 'የምስራቅ አፍሪካ ቀንድ ሀገር ያልሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ኤርትራ', 'B' => 'ኬንያ', 'C' => 'ጅቡቲ', 'D' => 'ሶማሊያ']],
            ['text' => 'ከሚከተሉት ውስጥ የምስራቅ አፍሪካ ሀገር የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ቡርንዲ', 'B' => 'ኢትዮጵያ', 'C' => 'ሩዋንዳ', 'D' => 'ሁሉም መልስ ናቸው']],
            ['text' => 'የታላቁ የምስራቅ አፍሪካ ሰምጥ ሸለቆ መዳረሻ የሆነው ሀገር የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ሩሲያ', 'B' => 'ሞዛምቢክ', 'C' => 'ሶሪያ', 'D' => 'ኮሪያ']],
            ['text' => 'የካፕሪኮርን መስመር የሚገኘው በስንት ዲግሪ ላይ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => '23½° ደቡብ', 'B' => '66½° ደቡብ', 'C' => '23½° ሰሜን', 'D' => '66½° ሰሜን']],
            ['text' => 'የኢትዮጵያ ፍጹማዊ መገኛ ትክክል የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => '12°-19°ሰ ኬክሮስ እና 43°-44° ምስራቅ ኬንትሮስ', 'B' => '12° ሰ እና 2° ደኬክሮስ እና 41°-51° ምስራቅ ኬንትሮስ', 'C' => '12°-18° ሰ ኬክሮስ እና 36°-44° ምስራቅ ኬንትሮስ', 'D' => '3°-15° ሰ ኬክሮስ እና 33°-48° ምስራቅ ኬንትሮስ']],
            ['text' => 'ኦክስጂንንና አልሚ ምግቦችን ለሰውነታችን ህዋሶች የሚሰራጩበት እንዱሁም ካርቦንዲይኦክሣይድ እና ሌሎች ቆሻሻዎች በደም አማካኝነት የሚሄደበት ሂደት ምን ይባላል?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የደም ዑደት', 'B' => 'ደም', 'C' => 'ትንፈሣ', 'D' => 'የምግብ መፈጨት']],
            ['text' => 'ኦክስጂንን ለመሸከም የሚያስችል የቀይ የደም ህዋስ ሀመልሚል ምን ይባላል?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ሄሞግሎቢን', 'B' => 'መቅኔ', 'C' => 'ፕላዝማ', 'D' => 'የጎድን አጥንት']],
            ['text' => 'ከቀኝ ተቀባይ ልበገንዳ የተቀበለውን ደም በፑሌሞናሪ አርተሪ ወደ ሳንባ የሚረጨው የልብ ክፍል የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ግራ አቀባይ ልበገንዳ', 'B' => 'ግራ ተቀባይ ልበገንዳ', 'C' => 'ቀኝ ተቀባይ ልበገንደ', 'D' => 'ቀኝ አቀባይ ልበገንዳ']],
            ['text' => 'በጉርምስና ወቅት በወንዶች ላይ የሚታይ አካላዊና ስነሕይወታዊ ለውጥ የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የድምፅ መጎርነን', 'B' => 'የዳሌ መስፋት', 'C' => 'ድምፅ ይቀጥናል', 'D' => 'የወር አበባ መታየት መጀመር']],
            ['text' => 'ከሚከተሉት ውሰጥ በወር አበባ ጊዜ የማይከሰተው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የማህፀን ግድግዳ መፈራረስ', 'B' => 'እንቁላል ከእንቁልጢ መውጣት', 'C' => 'እርግዝና መካሄድ', 'D' => 'የማህፀን ግድግዳ በደም ስሮች መደራጀት']],
            ['text' => 'ከሚከተሉት ውስጥ ልዩ የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ደም', 'B' => 'አየር', 'C' => 'ወተት', 'D' => 'የአሸዋና የውሃ ድብልቅ']],
            ['text' => 'የዘይት፣የውሃና የአልኮል ድብልቅን በየትኛው የልየታ ዘዴ በመጠቀም መለየት ይቻላል።', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ቀረራና ንጥረት', 'B' => 'ንጥረትና ቀረራ', 'C' => 'ጥሊያና ቀረራ', 'D' => 'ጥሊያና ንጥረት']],
            ['text' => 'በምጋት እና በኢምጋት ጊዜ ተመሳሳይ መጠን ያለው የአየር ምንዝር የትኛው ጋዝነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ኦክስጅን', 'B' => 'ካርቦንዳይ ኦክሳይድ', 'C' => 'ናይትሮጅን', 'D' => 'የውሃ ትነት']],
            ['text' => 'ከሚከተሉት ውስጥ በልይ ዘር ድብልቅ የሚመደበው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ሙሙት', 'B' => 'ደም', 'C' => 'ሸቶ', 'D' => 'አየር']],
            ['text' => 'ሁለት የሚዋሃዱ ፈሳሾችን በነጥበ-ፍሌታቸው መሠረት የምንለይበት የልየታ ዘዴ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ንጥረት', 'B' => 'ቀረራ', 'C' => 'ጥሊያ', 'D' => 'ትነት']],
            ['text' => 'ከሚከተሉት ውስጥ የተፈጥሮ ሀብት ያልሆነው የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'አየር', 'B' => 'ውሃ', 'C' => 'ቤት', 'D' => 'እፅዋት']],
            ['text' => 'ከሚከተሉት ውስጥ ታዳሽ ያልሆነ የጉልበት ምንጭ የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ዉሃ', 'B' => 'የፀሃይ ብርሃን', 'C' => 'ነፋስ', 'D' => 'የተፈጥሮ ጋዝ']],
            ['text' => 'ረጅም የእንጨት ወይም የብረት ዘንግ ሲሆን በድጋፍ በመጠቀም ድንጋይ ለመፈንቀል ወይም ሚስማር በመዶሻ ለመንቀል የሚያገለግለው የቀላል መኪና አይነት የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ዘንባይ ወለል', 'B' => 'መፈንቅል', 'C' => 'ሸብልቅ', 'D' => 'መፍቻ']],
            ['text' => 'ውሀን ከጉድጓድ ለማውጣት የምንጠቀመው የቀላል መኪና አይነት ምን ይባላል?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ሽብልቅ', 'B' => 'መፍቻ', 'C' => 'ሽክርክሪት', 'D' => 'ዘንባይ ወለል']],
            ['text' => 'በመሬት ላይ የሙቀት፣የነፋስ፣የዝናብና የአየር ግፊት ስርጭት እኩል እንዳይሆን የሚያደርጉ ተፈጥሮዊ ምክኒያቶች ምን ይባላል?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የአየር ንብረት ክልል', 'B' => 'የአየር ንብረት ተቆጣጣሪዎች', 'C' => 'የአየር ንብረት ይዘቶች', 'D' => 'የአየር ንብረት ልዪነቶች']],
            ['text' => 'ጉባገብ ዝናብ በየትኛው የአየር ንብረት ክልል የሚስተዋል የዝናብ ዓይነት ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'የሳር ምድር ሞቃታማ የአየር ንብረት ክልል', 'B' => 'የበረሃ የአየር ንብረት ክልል', 'C' => 'የደጋ የአየር ንብረት ክልል', 'D' => 'የሐሩር ሞቃታማ የአየር ንብረት ክልል']],
            ['text' => 'የምስራቅ አፍሪካ ውጤታማ የተፈጥሮ ሀብት አጠቃቀም ዘዴ ያልሆነው የቱነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer based on environmental science principles.', 'options' => ['A' => 'ሀገር በቀል እፅዋትን መትከል', 'B' => 'ባዮ ጋዝን መጠቀም', 'C' => 'ታዳሽ የተፈጥሮ ሀብቶችን አለመጠቀም', 'D' => 'ሰለ ተፈጥሮ ሀብት አያያዝ የወጡ ሕግና ደንቦችን መተግበር']],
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
