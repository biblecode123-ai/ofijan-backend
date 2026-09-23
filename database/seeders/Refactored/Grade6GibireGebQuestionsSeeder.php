<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6GibireGebQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = '6ኛ ክፍል ግብረ ገብ ፈተና 2018';
        $examId = DB::table('exams')->where('exam_title', $examTitle)->value('id');
        if (! $examId) {
            $this->command->error("Exam '$examTitle' not found. Run Grade6GibireGebExamSeeder first.");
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

        $topicId = DB::table('topics')->where('topic_name', 'Gibire-Geb')->value('id');
        if (! $topicId) {
            $topicId = DB::table('topics')->insertGetId([
                'topic_name' => 'Gibire-Geb',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $questions = [
            ['text' => 'ግብረገባዊ ውሳኔዎችን ለመወሰን የሌሎችን ሰዎች አስተያየትና ይሁንታ አለመጠየቅ ምንን ይገልጻል?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'በራስ መተማመን', 'B' => 'ለሌሎች ማሰብ', 'C' => 'ድፍረት', 'D' => 'ኢ-ተለዋዋጭ']],
            ['text' => 'ውስጣዊ እሳቤያችን ከውጫዊ ድርጊታችን ጋር መጣጣሙን የሚገልፅ ሀሳብ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ተጠያቂነት', 'B' => 'ልዩነት', 'C' => 'መቻቻል', 'D' => 'ሙሉዕነት']],
            ['text' => 'በኢትዮጵያውያን መካከል የሚገኙ የግብረገብ እሴቶች ውስጥ ምሳሌ የማይሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ታላላቆችን ማክበር', 'B' => 'ስርዓት አልበኝነት', 'C' => 'እንግዳ ተቀባይነት', 'D' => 'ስጦታን በሁለት እጅ መቀበል']],
            ['text' => 'በቤተሰብ ሆነ በማህበረሰብ ውስጥ በስምምነት ለመኖር እያንዳንዱ ሰው የሚጠበቅበትን ሀላፊነት በአግባቡ መወጣት የየትኛውን የሀላፊነት አይነት ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'የግለሰብ ሀላፊነት', 'B' => 'የቤተሰብ እና የማህበረሰብ', 'C' => 'ሀገራዊ ሀላፊነት', 'D' => 'ቃልን መጠበቅ']],
            ['text' => 'በጠንካራ የሥራ ባህል ውስጥ ሁለት ወሳኝ ሀሳቦች የትኞቹ ናቸው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ጥገኝነት እና በራስ አለመተማመን', 'B' => 'ባህል እና ታታሪነት', 'C' => 'ኋላቀርነት እና ዘመናዊነት', 'D' => 'ጉብዝና እና ስንፍና']],
            ['text' => 'ከሚከተሉት ውስጥ የግብረገብ ሙሉዕነት ጠቀሜታን የሚያሳየው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ማህበራዊ ችግሮችን ለመፍታት ያስችላል', 'B' => 'ማህበራዊ ችግሮችን ያሰፋል', 'C' => 'ማህበራዊ ግንኙነቶችን ያጠፋል', 'D' => 'በማህበረሰብ ዘንድ ተቀባይነትን ያሳጣል']],
            ['text' => 'ከሚከተሉት ውስጥ የአንድ ሰው ጠንካራ የሥራ ባህል መገለጫ የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'የሥራ ሰዓትን ማክበር እና ሁሉንም ሥራ ለብቻ መሥራት', 'B' => 'የተሰጠንን ሥራ እንደታዘዘው አጠናቆ በወቅቱ እና በአግባቡ ማስረከብ', 'C' => 'የማያደክሙ ሥራዎችን መምረጥ', 'D' => 'ሥራን ሳይማሩ መሥራት']],
            ['text' => 'ከሚከተሉት ባህሪያት ውስጥ የታታሪ ተማሪዎች መገለጫ የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'በጋራ ሰርቶ ለብቻ ሁሉንም ጥቅም መውሰድ', 'B' => 'ለፈተናዎች አለመዘጋጀት እና ከጓደኛ መኮረጅ', 'C' => 'አብዝቶ እንቅልፍ መውደድ', 'D' => 'ከመደበኛ ትምህርት ውጭ ያሉ መጻሕፍትን ማንበብ']],
            ['text' => 'ከሚከተሉት ውስጥ የግብረገብ ሙሉዕነት ያላቸው ተማሪዎች መገለጫ የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ቡድን ሥራዎች ላይ በንቃት አለመሳተፍ', 'B' => 'ለጓደኞቻቸው ችግር ብዙም ትኩረት አለመስጠት', 'C' => 'የቤት ሥራዎችን መኮረጅ', 'D' => 'ጓደኞቻቸውን ሲያስቀይሙ ይቅርታ መጠየቅ']],
            ['text' => 'የግብረገብ ሙሉዕነት ያላቸው ሰዎች ________.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'በህብረተሰቡ ዘንድ ይናቃሉ', 'B' => 'ማንኛውም ጫና ለመቋቋም ብቃት አላቸው', 'C' => 'ከህብረተሰቡ የተገለሉ ናቸው', 'D' => 'ሁሉም መልስ ናቸው']],
            ['text' => 'በግብረገብ ሙሉዕነት ውስጥ የሚገኙ ሰዎች ከሚፈጽሙት ተግባራት የማይካተት አንዱ ________ ነው።', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'የማያውቁት ነገር ሲገጥማቸው አይናገሩም', 'B' => 'ለራሳቸውም ሆነ ለሌሎች ሰዎች ሐቀኛ ናቸው', 'C' => 'ማንኛውንም ነገር ለማስመሰል አይሞክሩም', 'D' => 'የሌሎችን ሰዎች ሚስጥር ይጠብቃሉ']],
            ['text' => 'ከሚከተሉት ውስጥ ስለ ግብረገብ ሙሉዕነት ትክክል የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'በግል እምነት ተለዋዋጭ አቋም ማሳየት', 'B' => 'በድርጊትና በግል እምነት መካከል ልዩነት መኖር', 'C' => 'በግል እምነት ኢ-ተለዋዋጭ አቋምን ማሳየት', 'D' => 'በስነምግባር መጥፎ መሆን']],
            ['text' => 'ገንዘብ፣ ሽልማት፣ ስጦታና አድናቆት ሳይጠብቁ በነፃ የሚፈጸም ተግባር ________ ይባላል።', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'የጉልበት ሥራ', 'B' => 'ሥራ ፈጠራ', 'C' => 'በጎ አድራጎት', 'D' => 'የሀብት ክምችት']],
            ['text' => 'ከሚከተሉት ውስጥ አንዱ ህይወታችንን በሙሉዕነት ለመምራት ከሚያስፈልጉ ነገሮች መካከል አይካተትም።', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ሐቀኛ መሆን', 'B' => 'ውሸት መናገር', 'C' => 'በራስ መተማመን', 'D' => 'ሚስጥር መጠበቅ']],
            ['text' => 'ከሚከተሉት ውስጥ የግብረገብ ሙሉዕነት ጠቀሜታ የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ቃላቸውን የሚያፈርሱ ግለሰቦች መበራከት', 'B' => 'ችግሮችን በብቃት የመፍታት አቅምን መቀነስ', 'C' => 'መጥፎ ተግባራትን የሚያጋልጡ ግለሰቦች ማነስ', 'D' => 'በራሳቸው የሚተማመኑ ጠንካራ የሥራ ባህል ያለው ማህበረሰብ ይፈጠራል']],
            ['text' => 'ሙሉዕነት ያላቸው ግለሰቦች ከሚኖራቸው መሰረታዊ እምነቶች መካከል የማይካተተው የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ተጠያቂነት', 'B' => 'ተለዋዋጭ', 'C' => 'ድፍረት', 'D' => 'ርህራሄ']],
            ['text' => 'አንድ ሰው ትክክል ነው ብሎ የሚያምንበትን ነገር እንዲተገብር የሚያደርግ ውስጣዊ ችሎታ ምን ይባላል?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ታማኝነት', 'B' => 'ድፍረት', 'C' => 'ሀላፊነት መወጣት', 'D' => 'ተጠያቂነት']],
            ['text' => 'አጭበርባሪነትን እና ሌብነትን ማስወገድ መቻል ከሚከተሉት የትኛውን ይገልጻል?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ተጠያቂነት', 'B' => 'ሐቀኝነት', 'C' => 'ታማኝነት', 'D' => 'ሙሉዕነት']],
            ['text' => 'የንባብ ጠቀሜታ የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'እውቀትን ያሰፋል', 'B' => 'የቋንቋ አጠቃቀም ክህሎትን ያዳብራል', 'C' => 'ጭንቀት ይቀንሳል', 'D' => 'ሁሉም መልስ ናቸው']],
            ['text' => 'ከመልካም ባህሪ ማሳደጊያ ወይም ማዳበሪያ መንገዶች መካከል የሚመደበው የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ለሕግ ተገዥ መሆን', 'B' => 'የትምህርት ቤት ሕግና ደንብ ማክበር', 'C' => 'ራስን መቆጣጠር', 'D' => 'ሁሉም']],
            ['text' => 'ስለ ሕግ ትክክል የሆነው የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ሕግ የአንድ ሀገር መተዳደሪያ ነው', 'B' => 'ሕግ ሲወጣ ለተወሰነ ጊዜ ነው', 'C' => 'ሕግ የሚወጣው ሰዎችን ለማበላለጥ ነው', 'D' => 'ሕጎች የሰዎችን መብት ይጥሳሉ']],
            ['text' => 'በአንድ ሀገር ውስጥ የትኛውም ሕግ ማሟላት ካለበት መስፈርቶች ውስጥ የሚካተተው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ተለዋጭነት', 'B' => 'ቋሚነት', 'C' => 'ወጥነት', 'D' => 'ሁሉም']],
            ['text' => 'ከሚከተሉት ውስጥ ስለ ግብር ስወራ ተጽዕኖ ውስጥ የማይካተተው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'መንግስት መሰብሰብ የሚችለውን ገቢ እንዲቀንስ ያደርጋል', 'B' => 'መንግስት ለዜጎች የሚያቀርበውን አገልግሎት እንዲቀንስ ያደርጋል', 'C' => 'ግብር ስወራ በሀገር ላይ እንጂ በግለሰብ ሕይወት ላይ ተጽዕኖ አይኖረውም', 'D' => 'የልማት ሥራዎች እንዳይሰሩ ያደርጋል']],
            ['text' => 'አንድ ሀገር ታታሪ ዜጎች እንዲኖሯትና በኢኮኖሚ እንድታድግ ጠንካራ የሥራ ባህልን ከየት ጀምራ ማስተማር አለባት?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ዜጎች ሥራ ሲቀጠሩ', 'B' => 'ከተማሪነት ጊዜ ጀምሮ', 'C' => 'በጎልማሳነት ዕድሜ ላይ', 'D' => 'ዜጎች ከሀገር ሊወጡ ሲፈልጉ']],
            ['text' => 'ከሚከተሉት መካከል ከጣልቃ ገብነት ነፃ ሆኖ ራስን ማስተዳደርን የሚገልጽ ሀሳብ የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'የሕግ ተገዥነት', 'B' => 'ሉዓላዊነት', 'C' => 'የሕግ ከለላ', 'D' => 'ሕገመንግስት']],
            ['text' => 'ከሚከተሉት መካከል ግብር ስወራ ውስጥ የማይካተተው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ገቢን አሳንሶ ማቅረብ', 'B' => 'የተጋነነ ወጪ', 'C' => 'መረጃን በአግባቡ ማደራጀት', 'D' => 'ሐሰተኛ የግብር ሰነድ']],
            ['text' => 'ሕገወጥ የሕፃናት ዝውውር ልጆች ላይ ከሚያስከትለው ችግር ውስጥ የማይካተተው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ሕይወታቸውን በመጥፎ ሁኔታ እንዲመሩ ያደርጋቸዋል', 'B' => 'የቤተሰብ ፍቅር የማግኘት መብታቸውን ያጣሉ', 'C' => 'መሰረታዊ ፍላጎታቸው የማግኘት መብት ይከበርላቸዋል', 'D' => 'ለአካላዊ እና ስነልቦናዊ ችግሮች ይጋለጣሉ']],
            ['text' => 'መልካም ባህሪ የብዙ ምክንያቶች ድምር ውጤት እንደሆነ ይታሰባል። ከእነዚህም መካከል የማይመደበው የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ጊዜ', 'B' => 'ዕድል', 'C' => 'ቤተሰብ', 'D' => 'ምርጫ']],
            ['text' => 'የሰውነታችን ጤና እንዳይቃወስና ጉዳት እንዳያጋጥመው ተገቢውን ትኩረትና እንክብካቤ መስጠትን የሚያመለክተው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ለአካላዊ ሰውነት ክብር መስጠት', 'B' => 'ለአስተሳሰብ ክብር መስጠት', 'C' => 'ለጤና ክብር መስጠት', 'D' => 'ለጓደኛ ክብር መስጠት']],
            ['text' => 'ከሚከተሉት ውስጥ ከመልካም ባህሪ ምሳሌዎች የማይካተተው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ትሁት መሆን', 'B' => 'ስህተትን አለመቀበል', 'C' => 'ጥሩ ጓደኛ መምረጥ', 'D' => 'ፈቃድ መጠየቅ']],
            ['text' => 'ራስን መቆጣጠር ሲባል ______ ማለት ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ስሜትንና ምኞትን መግታት', 'B' => 'በራስ ላይ ማዕቀብ መጣል', 'C' => 'ራስን መጣል', 'D' => 'ንብረት መቆጣጠር']],
            ['text' => 'መልካም ባህሪን አለመላበስ ከሚያስከትላቸው አሉታዊ ውጤቶች መካከል የሚመደበው የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ከስህተት መማር', 'B' => 'የትምህርት ቤት ንብረት መውደም', 'C' => 'ራስን መቻል', 'D' => 'አመስጋኝ መሆን']],
            ['text' => 'ሰዎች ሰው በመሆናቸው ብቻ የሚያገኙት መሰረታዊ መብት ነው።', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ዲሞክራሲያዊ መብት', 'B' => 'የደህንነት መብት', 'C' => 'ሰብዓዊ መብት', 'D' => 'የሴቶች መብት']],
            ['text' => 'መንግስት ከህዝቦችና ከተቋማት ገንዘብ በመሰብሰብ የማህበረሰቡን የልማት ጥያቄ የሚመልስበት መንገድ ይባላል።', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'የግብር ሰነድ', 'B' => 'ግብር ስወራ', 'C' => 'ግብር', 'D' => 'የተጋነነ ወጪ']],
            ['text' => 'ስልጣንን አለአግባብ በመጠቀም እና ለቤተሰብ ወይም ለወዳጅ ያልተገባ ጥቅም በመስጠት የሚከናወን የሙስና ወንጀል አፈፃፀም ይባላል።', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ሐሰተኛ የግብር ሰነድ', 'B' => 'ወገንተኝነት', 'C' => 'ግብር ስወራ', 'D' => 'ጉቦ መስጠት']],
            ['text' => 'ሕግን ለማክበር ወይም ላለመጣስ የሚደረግ እንቅስቃሴ ምን ይባላል?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ሕገመንግስት', 'B' => 'የሕግ የበላይነት', 'C' => 'ለሕግ ተገዥነት', 'D' => 'መልስ የለም']],
            ['text' => 'ከሚከተሉት ውስጥ ለሕግ ተገዥ የሆኑ ሰዎች መገለጫ ባህሪ ያልሆነው የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ሕግን አለማወቅ ከተጠያቂነት እንደሚያድን ያውቃሉ', 'B' => 'ሕግ ለማክበር ፈቃደኞች ናቸው', 'C' => 'መብታቸውንና ግዴታቸውን አያውቁም', 'D' => 'የሀገራቸውን ሕግ ያውቃሉ']],
            ['text' => 'ለሕግ ተገዥነት ከሚያስገኘው ጠቀሜታ መካከል የማይመደበው የትኛው ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'የስልጣን ገደብ መኖር', 'B' => 'ፍትሃዊ የሀብት ክፍፍል', 'C' => 'ሙስናን ለመዋጋት', 'D' => 'የመመብቶች ጥሰት']],
            ['text' => 'ፍትሃዊ የሀብት ክፍፍል ማለት ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'የማያልቅ መሆን አለበት', 'B' => 'ለረዥም ጊዜ መቆየት አለበት', 'C' => 'የማንኛውም ሀገር ዜጋ መብት ነው', 'D' => 'የጥቂት ግለሰቦች መብት ነው']],
            ['text' => 'ገንዘብን፣ ጊዜንና ንብረትን በአግባቡ መጠቀምና ለቀጣይ ፍጆታ ማቆየት ምን ይባላል?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in civic and ethical education.', 'options' => ['A' => 'ንብረት', 'B' => 'ቁጠባ', 'C' => 'ኢኮኖሚ', 'D' => 'መዝናናት']],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $questionId = DB::table('questions')->insertGetId([
                'topic_id' => $topicId,
                'question_text' => $q['text'],
                'question_type' => $q['type'],
                'answer' => $q['answer'],
                'bloom_level' => 'apply',
                'explanation' => $q['explanation'] ?? '',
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
