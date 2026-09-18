<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6KolfeAmharicQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'ኮልፌ ቀራንዮ ክፍለ ከተማ የ6ኛ ክፍል አማርኛ ሞዴል ፈተና';
        $examId = DB::table('exams')->where('exam_title', $examTitle)->value('id');
        if (! $examId) {
            $this->command->error("Exam '$examTitle' not found. Run Grade6KolfeAmharicExamSeeder first.");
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
            ['text' => 'በአንቀጹ የሚነሳውን ጉዳይ ጠቅለል አድርጎ የሚያነሳ ዓ.ነገር ምን ይባላል?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ዋና ዓ.ነገር', 'B' => 'መዘርዝራዊ ዓ.ነገር', 'C' => 'ሀይለ ቃል', 'D' => 'ሀ እና ሐ']],
            ['text' => 'ከሚከተሉት የቢጋር ጠቀሜታ ያልሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሀሳቦችን በተገቢ ቅደም ተከተል ለማቅረብ', 'B' => 'በጽሁፍ ውስጥ መካተት ያለባቸው ሀሳቦች እንዳይረሱ', 'C' => 'የጽሁፉን ዋናና ዝርዝር ሀሳቦች ለመለየት', 'D' => 'በአንቀጹ ውስጥ ከአንድ በላይ ሀሳቦችን ለማካተት']],
            ['text' => '“አፄ ሚኒሊክ ነሐሴ 13 ቀን 1835 ዓ.ም. በአንኮበር ከተማ በሸዋ ንጉሥ ሀይለመለኮት እና ከወ/ሮ እጅጋየሁ ተወለዱ።” ይህ ዓ.ነገር የተጻፈው በየትኛው የድርሰት ዓይነት ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ገላጭ ድርሰት', 'B' => 'ተራኪ ድርሰት', 'C' => 'ስዕላዊ ድርሰት', 'D' => 'አመዛዛኝ ድርሰት']],
            ['text' => 'ውሃ በሕይወት ለመኖር በጣም አስፈላጊ ከሆኑ ነገሮች አንዱ ነው። ውሃ በአካባቢያችን የሚገኝ እና ብዙ ማህበረሰብ በቀላሉ ሊያገኘው የሚችል የተፈጥሮ ሀብት ነው። በመሆኑም ሰዎች ውሃን ለመጠጥነት፣ ለምግብ ማብሰያ፣ ለግንባታ፣ ንጽህና ለመጠበቂያ እንዲሁም ለተለያዩ አገልግሎቶች ይጠቀሙበታል። የሀይለ ቃል የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ውሃ በአካባቢያችን በቀላሉ ይገኛል።', 'B' => 'ውሃ በሕይወት ለመኖር በጣም አስፈላጊ ከሆኑ ነገሮች አንዱ ነው።', 'C' => 'ውሃ ለመጠጥነት እና ለምግብ ማብሰያነት ያገለግላል።', 'D' => 'ውሃ የተፈጥሮ ሀብት ነው።']],
            ['text' => 'ከሚከተሉት ዓ.ነገሮች ሀይለ ቃል የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የሕዳሴ ግድብ ለኃይል ማመንጫነት ያገለግላል።', 'B' => 'የሕዳሴ ግድብ ለሀገራችን በርካታ ጥቅሞች አሉት።', 'C' => 'የሕዳሴ ግድብ ለመስኖ ሥራ ያገለግላል።', 'D' => 'ለአሳ እርባታ።']],
            ['text' => '“ሐኪሞቻችን” የሚለው ቃል ተነጣጥሎ ሲጻፍ ትክክለኛው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሐኪሞች-አችን', 'B' => 'ሐኪም-ኦች-አችን', 'C' => 'ሐኪም-አችን', 'D' => 'ሐኪም-ኦች']],
            ['text' => '“ቅጠሎቹ” የሚለው ቃል ተነጣጥሎ ሲጻፍ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ቅጠል-ኡ', 'B' => 'ቅጠል-ኦች', 'C' => 'ቅጠል-ኦች-ኡ', 'D' => 'ቅጠል-አችን']],
            ['text' => '“ጽሕፈት ቤት” በእዝባር ስናሳጥረው ትክክለኛው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ጽሕ/ቤት', 'B' => 'ጽ/ቤት', 'C' => 'ጽ/ት', 'D' => 'ጽሕፈት/ት']],
            ['text' => '“ቤተሰቦቻችንን በሥራ ማገዝ (መርዳት) ተገቢ ነው።” በዓ.ነገሩ ውስጥ ቅንፍን የምንጠቀመው የቱ ጋር ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'በሥራ (ማገዝ)', 'B' => 'ማገዝ (መርዳት)', 'C' => 'መርዳት (ተገቢ)', 'D' => 'መልስ የለም']],
            ['text' => 'የሚከተሉትን ዓ.ነገሮች በማስተካከል ትክክለኛ አንቀጽ የሚያደርገው ምርጫ የቱ ነው? 1. እናቷ እሷንና ታናሽ ወንድሟን ለማሳደግ ብዙ ለፍታለች። 2. አሁን ትርሲት ከአዲስ አበባ ዩኒቨርሲቲ በጥሩ ውጤት ተመርቃ ጥሩ ሥራ ይዛ እናቷን እየደገፈች ነው። 3. ትርሲት የ6ኛ ክፍል ተማሪ እያለች ነበር አባቷን በመኪና አደጋ ያጣችው። 4. ትርሲትም እናቷን ከልፋት በማሰብ ጠንክራ ተማረች።', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => '1፣ 3፣ 4፣ 2', 'B' => '3፣ 2፣ 4፣ 1', 'C' => '2፣ 4፣ 3፣ 1', 'D' => '3፣ 1፣ 4፣ 2']],
            ['text' => 'አንድ ዓይነት የሆኑ ነገሮች የጋራ መጠሪያ ምን ይባላል?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የተፀውኦ ስም', 'B' => 'የወል ስም', 'C' => 'የሰው ስም', 'D' => 'መልስ የለም']],
            ['text' => 'ከሚከተሉት ቃላት የተፀውኦ ስም የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሀገር', 'B' => 'ሀይቅ', 'C' => 'እህል', 'D' => 'አፍሪካ']],
            ['text' => 'ከሚከተሉት ስለ ጥገኛ ምዕላድ ትክክል ያልሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'በራሱ ትርጉም አለው።', 'B' => 'ብቻውን መቆም የሚችል ቃል ነው።', 'C' => 'ብቻውን መቆም ስለማይችል ከነፃ ምዕላድ ጋር ይጣመራል።', 'D' => 'ሀ እና ለ መልስ ናቸው።']],
            ['text' => 'ከሚከተሉት ነፃ ምዕላድ የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'እንደ-', 'B' => 'ቤት', 'C' => '-ዎች', 'D' => '-ኦች']],
            ['text' => 'ከሚከተሉት ምዕላዶች በትክክል የተከፋፈለው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'በቅሎዎ-ች', 'B' => 'በ-ቅሎዎች', 'C' => 'በቅሎ-ዎች', 'D' => 'በቅ-ሎዎች']],
            ['text' => 'ከሚከተሉት ምዕላዶች በትክክል የተከፋፈለው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ነፃ-ነት', 'B' => 'ልጅነ-ት', 'C' => 'ትምህር-ትሽ', 'D' => 'ወረ-ቀት']],
            ['text' => '“አስቴር ክፉኛ ታማለች።” በዚህ ዓ.ነገር ውስጥ ተውሳከ ግሱ ______ ነው።', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ክፉኛ', 'B' => 'ታማለች', 'C' => 'አስቴር', 'D' => 'መልስ የለም']],
            ['text' => '“አለሙ ነገ በጠዋት ይመጣል።” በዚህ ዓ.ነገር ውስጥ የጊዜ ተውሳከ ግሱ ______ ነው።', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ነገ', 'B' => 'ይመጣል', 'C' => 'በጠዋት', 'D' => 'ሀ እና ሐ መልስ ናቸው']],
            ['text' => 'ከሚከተሉት ቃላት ቅድመ ግንድ ቅጥያ ያለው ቃል የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'መከራት', 'B' => 'ገንዘባችን', 'C' => 'ተማሪዎች', 'D' => 'ስለወደቀች']],
            ['text' => 'ከሚከተሉት ቃላት ድህረ ግንድ ቅጥያ ያለው ቃል የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የሀና', 'B' => 'ወደ ቤቴ', 'C' => 'እንደ እናት', 'D' => 'በመኪና']],
            ['text' => '“የሳምሶን አባት ዝግባ ያክላል።” የተሰመረበት ቃል በዓ.ነገር ውስጥ የሚሰጠው ፍቺ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አጭር', 'B' => 'ቀጫጫ', 'C' => 'ግዙፍ', 'D' => 'ዛፍ']],
            ['text' => '“የሳባ ወንድም ልግመኛ ነው።” የተሰመረበት ቃል አውዳዊ ፍቺ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ጎበዝ', 'B' => 'ታታሪ', 'C' => 'ሰነፍ', 'D' => 'ሀ እና ለ']],
            ['text' => '“ችግኝ-ኦች-ም” የሚለው ቃል በማጣመር ሲነበብ ______ ነው።', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ችግኝም', 'B' => 'ችግኛችን', 'C' => 'ችግኛም', 'D' => 'ችግኞችም']],
            ['text' => '“አካባቢ-ይ-አችን-ን” የሚለው ቃል በማጣመር ሲነበብ ______ ነው።', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አካባቢአችን', 'B' => 'አካባቢዎችን', 'C' => 'አካባቢን', 'D' => 'አካባቢያችንን']],
            ['text' => '“አል-ተፈፀሙ-ኡ-ብ-ኣት-ም” የሚለው ቃል በማጣመር ሲነበብ ______ ነው።', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አልተፈፀሙባትም', 'B' => 'አልፈፀሙም', 'C' => 'አልፈፀሙትም', 'D' => 'መልስ የለም']],
            ['text' => 'ከተዘረዘሩት ቃላት በትርጉም የማይመሳሰለው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አበጠ', 'B' => 'ተነፈገ', 'C' => 'ተቀበተተ', 'D' => 'ተነፋ']],
            ['text' => 'በትርጉምም ሆነ በአገባብ ልዩ የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አዛውንት', 'B' => 'ሽማግሌ', 'C' => 'አረጋዊ', 'D' => 'ወጣት']],
            ['text' => '“እሳት” ለሚለው ቃል ፍካሬያዊ ፍቺው ______ ነው።', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የሚያቃጥል', 'B' => 'ቀልጣፋ', 'C' => 'ነበልባል', 'D' => 'የሚፋጅ']],
            ['text' => '“ርባፀትገያህ” የሚለው ቃል ትርጉም እንዲሰጥ ተደርጎ ሲዋቀር ______ ነው።', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ፀትገያህባር', 'B' => 'ትፀገያህባር', 'C' => 'ባርፀትገያህ', 'D' => 'ገፀ ባህርያት']],
            ['text' => '“ሀፅመፍ” የሚለው ቃል ትርጉም እንዲሰጥ ተደርጎ ሲዋቀር ______ ነው።', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ፅመፍሀ', 'B' => 'መሀፍፅ', 'C' => 'መፅሃፍ', 'D' => 'መልስ የለም']],
            ['text' => '“የስነ-ጽሁፍ ክልል እዚህ ድረስ ነው ተብሎ ሊገደብ አይችልም።” የተባለው ለምንድን ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሕይወት ባለብዙ ፈርጅ ስለሆነች', 'B' => 'የሰው ልጅ ሕይወት መገለጫ ብዙ ስለሆነ', 'C' => 'ስነ-ጽሁፍ የፈጠራ ሥራ በመሆኑ', 'D' => 'መልስ የለም']],
            ['text' => 'በጽሁፉ መጀመሪያ ላይ ያለው ስርዓተ-ነጥብ ምንን ያመለክታል?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሀሳቡ የሚቀጥል መሆኑን', 'B' => 'የተቆራረጠ ሀሳብ መያዙን', 'C' => 'ተቆርጦ የቀረ ሀሳብ መኖሩን', 'D' => 'ሁሉም']],
            ['text' => '“አያሌ” ለሚለው ቃል አውዳዊ ፍቺ ______ ነው።', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ትንሽ', 'B' => 'ብዙ', 'C' => 'መልክ', 'D' => 'መልስ የለም']],
            ['text' => '“ገደብ አልባ” ለሚለው ሀረግ ተመሳሳይ ፍቺው ______ ነው።', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'መጨረሻ የሌለው', 'B' => 'ሥርዓት አልባ', 'C' => 'ሀ እና ለ', 'D' => 'መልስ የለም']],
            ['text' => 'እንደ ምንባቡ አገላለጽ ስነ-ጽሁፍ ______ ነው።', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የሰው ልጅ ገጠመኝ ማንፀባረቂያ', 'B' => 'የሕይወት መልክ መግለጫ', 'C' => 'የተከሰተን እና ሊከሰት የሚችልን ነገር ማሳያ', 'D' => 'ሁሉም መልስ ናቸው']],
            ['text' => '“እቴ ያገሬ ልጅ፣ ስሪ ጉልቻ” የሚለው ስንኝ ምንን ያመለክታል?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ጉልቻ መሥራቷን', 'B' => 'ጓዳ መግባቷን', 'C' => 'ትዳር መያዟን', 'D' => 'መልስ የለም']],
            ['text' => 'ይህ ቃላዊ ግጥም የምን ግጥም ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'የእርሻ', 'B' => 'የሰርግ', 'C' => 'የልመና', 'D' => 'የሙሾ']],
            ['text' => 'ቃላዊ ግጥሙ ስንት ስንኞች አሉት?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሁለት', 'B' => 'ስድስት', 'C' => 'አስር', 'D' => 'ስምንት']],
            ['text' => 'ይህ ቃላዊ ግጥም ስንት ሀረጋት አሉት?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'ሀያ', 'B' => 'አስራ ስምንት', 'C' => 'ስድስት', 'D' => 'ስምንት']],
            ['text' => 'ቃላዊ ግጥሙ በስንት አርኬ (አንጓ) ተዋቀረ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Amharic language studies.', 'options' => ['A' => 'አምስት', 'B' => 'አራት', 'C' => 'ሦስት', 'D' => 'ሁለት']],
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
