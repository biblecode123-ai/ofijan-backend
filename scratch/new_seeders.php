<?php
/**
 * Build brand-new seeders for the bank-only exams (10, 19-23).
 * SELF-CONTAINED: the old scratch/gen_seeder.php library was removed by the
 * cleanup commit, so parseBank/emitEntry/dq/sq are inlined here.
 *
 * Structure is cloned from Academic/ITProjectManagementExitExam2015Seeder.php
 * (the house style): category/department resolution, Exam::updateOrCreate,
 * topic helper, idempotent delete, $questions array, transactional insert tail.
 *
 * Usage:  php scratch/new_seeders.php           (dry run / plan)
 *         php scratch/new_seeders.php --apply   (write files)
 *         php scratch/new_seeders.php --verify  (compare written seeders to bank)
 */

$ROOT = dirname(__DIR__);
$APPLY = in_array('--apply', $argv ?? []);
$VERIFY = in_array('--verify', $argv ?? []);

/* ---------------------------------------------------------------- */
/* bank parser (verbatim from the old gen_seeder.php)                */
/* ---------------------------------------------------------------- */

function parseBank(string $path): array {
    $out = [];
    $lines = file($path);
    if ($lines === false) { fwrite(STDERR, "cannot read $path\n"); exit(1); }
    $examNo = null;
    for ($i = 0; $i < count($lines); $i++) {
        $l = $lines[$i];
        if (preg_match('/^#\s*EXAM\s*(\d+)\s*:/i', $l, $m)) { $examNo = (int)$m[1]; $out[$examNo] = []; continue; }
        if ($examNo === null) continue;
        if (preg_match('/^\*\*(\d+)\.\s*(.*?)\*\*\s*$/', rtrim($l, "\r\n"), $m)) {
            $qNo = (int)$m[1]; $text = $m[2];
            $block = '';
            for ($j = $i + 1; $j < count($lines); $j++) {
                if (preg_match('/^\*\*\d+\.\s/', $lines[$j])) break;
                if (preg_match('/^#\s*EXAM\s*\d+\s*:/i', $lines[$j])) break;
                if (preg_match('/^---\s*$/', $lines[$j])) break;
                $block .= $lines[$j]; $i = $j;
            }
            $ansRaw = ''; $exp = '';
            if (preg_match('/\*\*Answer:\s*(.*?)\*\*\s*(?:—\s*(.*))?/s', $block, $am)) {
                $ansRaw = trim($am[1]);
                $exp = isset($am[2]) ? rtrim(trim($am[2]), "\r\n") : '';
            }
            $code = '';
            if (preg_match_all('/```[a-zA-Z]*\n(.*?)```/s', $block, $cm)) {
                $code = implode("\n\n", array_map('rtrim', $cm[1]));
            }
            $pre = preg_replace('/```.*?```/s', ' ', $block);
            $pre = preg_replace('/\*\*Answer:.*$/s', ' ', $pre);
            $pre = str_replace("\n", ' ', $pre);
            $opts = [];
            if (preg_match_all('/(?:(?<=^)|(?<=\s))([A-F])\.(?=\s)/m', $pre, $om, PREG_OFFSET_CAPTURE)) {
                $pos = []; $letters = [];
                foreach ($om[1] as $hit) { $pos[] = $hit[1]; $letters[] = $hit[0]; }
                $pos[] = strlen($pre);
                for ($k = 0; $k < count($letters); $k++) {
                    $slice = substr($pre, $pos[$k] + 2, $pos[$k + 1] - $pos[$k] - 2);
                    $idx = ord($letters[$k]) - 65;
                    if (!isset($opts[$idx])) $opts[$idx] = trim(preg_replace('/\s+/', ' ', $slice));
                }
                ksort($opts);
            }
            $full = $text . ($code !== '' ? "\n\n" . $code : '');
            $out[$examNo][$qNo] = ['q' => $text, 'full' => $full, 'opts' => $opts, 'ansRaw' => $ansRaw, 'exp' => $exp];
        }
    }
    return $out;
}

/* ---------------------------------------------------------------- */
/* emitters (verbatim from the old gen_seeder.php)                   */
/* ---------------------------------------------------------------- */

function dq(string $s): string {
    $s = str_replace('\\', '\\\\', $s);
    $s = str_replace('"', '\\"', $s);
    $s = str_replace('$', '\\$', $s);
    $s = str_replace("\r", '', $s);
    $s = str_replace("\n", '\\n', $s);
    $s = str_replace("\t", '\\t', $s);
    return '"' . $s . '"';
}
function sq(string $s): string {
    return "'" . str_replace(['\\', "'"], ['\\\\', "\\'"], $s) . "'";
}
function emitEntry(string $partKey, ?string $part, string $text, array $opts, int $ans, string $exp, string $style = 'answer'): string {
    $o  = "            [\n";
    $o .= "                '{$partKey}' => " . sq((string)$part) . ",\n";
    $o .= "                'text' => " . dq($text) . ",\n";
    $o .= "                'options' => [" . implode(', ', array_map('sq', $opts)) . "],\n";
    if ($style === 'indices') {
        $o .= "                'correct_indices' => [{$ans}], // " . chr(65 + $ans) . "\n";
    } else {
        $o .= "                'answer' => {$ans}, // " . chr(65 + $ans) . "\n";
    }
    $o .= "                'explanation' => " . dq($exp) . ",\n";
    $o .= "            ],\n";
    return $o;
}

/* split the template seeder into head (up to and incl. `$questions = [` line)
   and tail (starting at its closing `];` line). Strings are stripped before
   bracket counting; all literals in the file are single-line. */
function splitTemplate(string $path): array {
    $raw = file_get_contents($path);
    $eol = strpos($raw, "\r\n") !== false ? "\r\n" : "\n";
    $lines = explode($eol, $raw);
    $qStart = null;
    for ($i = 0; $i < count($lines); $i++) if (preg_match('/^\s*\$questions = \[\s*$/', $lines[$i])) { $qStart = $i; break; }
    if ($qStart === null) { fwrite(STDERR, "no \$questions array in $path\n"); exit(1); }
    $depth = 0; $qEnd = null;
    for ($i = $qStart; $i < count($lines); $i++) {
        $s = preg_replace("/'(?:\\\\\\\\.|[^'\\\\\\\\])*'|\"(?:\\\\\\\\.|[^\"\\\\\\\\])*\"/", '', $lines[$i]);
        $depth += substr_count($s, '[') - substr_count($s, ']');
        if ($depth === 0 && $i > $qStart) { $qEnd = $i; break; }
    }
    if ($qEnd === null) { fwrite(STDERR, "unbalanced \$questions array in $path\n"); exit(1); }
    return ['eol' => $eol, 'lines' => $lines, 'qStart' => $qStart, 'qEnd' => $qEnd];
}

/* ---------------------------------------------------------------- */
/* topic classifier (no original seeder to inherit parts from)       */
/* ---------------------------------------------------------------- */

function classifyNew(string $text): string {
    $t = strtolower($text);
    $rules = [
        'Networking & Cisco' => '/router|router\(|\bvlans?\b|switchport|\bswitch\b(?! statement)|cisco|\bosi\b|tcp\/ip|dhcp|\bsubnet|packet|telnet|\bvty\b|nvram|administrative distance|link-state|802\.1q|ethernet|\bmac address|\bping\b|\barp\b|\bicmp\b|\bnat\b|access-list|\beigrp\b|\bospf\b|\bripv?\d?\b|default gateway|console port|rollover|straight.through|coaxial|fibre.optic|fiber optic|startup-config|running-config|banner motd|serial cable|ip address|transport layer|data link layer|network device|firewall|port security|secure mac|switch port|classful|routing protocol|\budp\b|internet layer|crossover|full.duplex/',
        'Theory of Computation & Compilers' => '/turing|\bfsm\b|finite state|automata|regular (language|expression|grammar)|pumping lemma|context.free|context sensitive|\bgrammar\b|lexeme|lexical|\blexer\b|\byacc\b|\blex\b|parser|syntax analysis|syntax check|semantic analysis|compiler|code generation|code optimization|\bpda\b|recursively enumerable|decidable|rice.s theorem|postfix form|\btokens?\b|front.end phase|intermediate code|deterministic pda|pumping/',
        'Operating Systems' => '/operating system|scheduler|scheduling|deadlock|mutual exclusion|virtual memory|interrupt|multiprocessor|multiprogram|multitask|ready queue|process control block|\bpcb\b|fork\(|cpu scheduling|time.sharing|real.time system|\bdma\b|\bkernel\b|\bunix\b|ms-dos|\bcp\/m\b|blocked state|fcfs|round robin|starvation|quantum|process creation|long term scheduler|short term scheduler|halt state|multi.user/',
        'Data Structures & Algorithms' => '/linked list|\bstack\b|\bqueue\b|binary (search )?tree|in-order|traversal|knapsack|merge sort|binary search|hash table|time complexity|worst.case|divide and conquer|greedy algorithm|dynamic programming|\blifo\b|\bfifo\b|doubly|sort(ing)? algorithm/',
        'Artificial Intelligence' => '/artificial intelligence|\bai\b|machine learning|classification problem|prediction problem|acting (humanly|rationally)|thinking (humanly|rationally)|goal achievement|customer segments/',
        'Logic & Mathematics' => '/propositional|first.order logic|modus|quantifier|predicate|sentential|satisfiable|\blogic\b|boolean algebra|inference rule|unification/',
        'Database Systems' => '/\bsql\b|database|\bdbms\b|normaliz|grant |transaction|\bquery\b|functional depend|\brelation\b|\brelations\b|attribute|concurrency control|\block\b|primary key|foreign key|relational|tuple|\bacid\b|rollback|\bjoin\b|\bdml\b|\bddl\b|schema|mysql|atomicity|durability|isolation|consistency constraint|stored procedure|natural join/',
        'Project Management' => '/\bprojects?\b|stakeholder|earned.value|gantt|\bcpm\b|\bpert\b|procurement|deliverable|bidding|bidder/',
        'Web Technologies' => '/html|css|\bphp\b|javascript|web page|web framework|cookie|servlet|\bjsp\b|hyperlink|stylesheet|browser|\burl\b|\bhttp\b|\bhttps\b|sub domain|redirect|session_start|\$_request|\$_get|\$_post|ajax|jquery|doctype/',
        'Software Engineering & UML' => '/\bsdlc\b|\buml\b|waterfall|spiral model|agile|class diagram|use case|sequence diagram|activity diagram|state chart|state diagram|collaboration diagram|deployment diagram|interaction diagram|object interaction|requirement|feasibilit|prototyp|\btesting\b|test case|unit test|integration test|system test|acceptance test|white box|black box|maintenance|walkthrough|inspection|\bcoupling\b|\bcohesion\b|decomposition|\bdfd\b|data flow diagram|system development|software process|software engineering|software design|configur|version management|engineering process|coding standard|implementation phase/',
        'Information Security' => '/hacker|digital signature|vulnerabilit|cryptograph|steganograph|\bsecurity\b|non-repudiation|confidentiality|intrusion detection|malware|encrypt|decrypt/',
        'Computer Hardware & Maintenance' => '/bios|bootstrap|\bram\b|\brom\b|\bcpu\b|partition|file system|power supply|\bemi\b|troubleshoot|overclock|\bmemory\b|cluster|motherboard|battery|brightness|hard drive|rackmount|form factor|\bkvm\b|\busb\b|\bled\b|\bfan\b|microprocessor|front side bus|flip flop|\bcache\b|\bregisters?\b|\bbus\b|hardware|peripheral|screen|laptop|8086|8085|8080|processor|cooling|power settings|airplane mode|external device|monitor|keyboard|computer case|secondary storage|auxiliary memory|seek time|storage location/',
        'Programming Concepts' => '/object.oriented|\boop\b|polymorphism|encapsulation|inheritance|\bclass\b|constructor|override|overload|\bjava\b|\binterface\b|exception|\bfinally\b|\bcatch\b|\bthrow\b|static method|final variable|\bthis\b keyword|\bpackage\b|loop|if.else|ternary|break statement|\bcontinue\b|scanner|bufferedreader|fileinputstream|randomaccessfile|javac|\bjvm\b|bytecode|entry point|main\(\)|event|callback|listener|\bgui\b|\bswing\b|button|delegate|mouse|keyword is used|variable|syntax for|control structure|output of the following|iterate over|execute a block of code/',
        'System Analysis & Design' => '/object orient|interrelated|\bsystems?\b|structural paradigm|\bdiagrams?\b|needs to solve a problem|user manual|installation approach|initial working version|cannot characterize|quality characteristics|navigates|criterion to classify|mechanism enables|breaking down|scaled.down|measure of how two/',
        'General' => '/^/',
    ];
    foreach ($rules as $part => $pat) if (preg_match($pat, $t)) return $part;
    return 'General';
}

/* ---------------------------------------------------------------- */
/* exam configs                                                       */
/* ---------------------------------------------------------------- */

$EXAMS = [
    10 => [
        'bank' => 'bank_v2_batch3.md',
        'class' => 'EventDrivenProgrammingModelExamSeeder',
        'title' => 'Event-Driven Programming Model Exam',
        'desc' => 'Event-Driven Programming Model Exam with 45 questions covering event-driven concepts, GUI programming, callbacks, and related topics.',
        'year' => null,
        'time' => 60,
    ],
    19 => [
        'bank' => 'bank_v2_batch5.md',
        'class' => 'ModelForNationalExitExamSeeder',
        'title' => 'Model for National Exit Examination',
        'desc' => 'Model for National Exit Examination with 89 questions spanning data structures, networking, databases, operating systems, OOP, algorithms, and web technologies.',
        'year' => null,
        'time' => 150,
    ],
    20 => [
        'bank' => 'bank_v2_batch5.md',
        'class' => 'ModelQuestion1And2Seeder',
        'title' => 'Model Question 1,2',
        'desc' => 'Model Question 1,2 with 100 questions covering hardware, networking, Java, databases, project management, PHP, and network/device configuration.',
        'year' => null,
        'time' => 150,
    ],
    21 => [
        'bank' => 'bank_v2_batch6.md',
        'class' => 'NetworkDeviceConfigurationExitExam2015Seeder',
        'title' => 'Network Device & Configuration MCQ Worksheet for Exit Exam 2015',
        'desc' => 'Network Device & Configuration MCQ Worksheet for Exit Exam 2015 with 49 questions covering switching, VLANs, routing, ACLs, NAT, port security, and Cisco IOS commands.',
        'year' => '2015 E.C.',
        'time' => 90,
    ],
    22 => [
        'bank' => 'bank_v2_batch6.md',
        'class' => 'OOPModelExam1Seeder',
        'title' => 'OOP Model Exam 1',
        'desc' => 'OOP Model Exam 1 with 49 questions covering Java classes, inheritance, polymorphism, encapsulation, exceptions, and control structures.',
        'year' => null,
        'time' => 90,
    ],
    23 => [
        'bank' => 'bank_v2_batch6.md',
        'class' => 'SystemAnalysisDesignExitExam2015Seeder',
        'title' => 'System Analysis & Design MCQ Worksheet for Exit Exam 2015',
        'desc' => 'System Analysis & Design MCQ Worksheet for Exit Exam 2015 with 50 questions covering SDLC, requirements, UML modeling, testing, and project selection.',
        'year' => '2015 E.C.',
        'time' => 90,
    ],
];

$tplPath = $ROOT . '/database/seeders/Academic/ITProjectManagementExitExam2015Seeder.php';

/* ---------------------------------------------------------------- */
/* --verify: compare written seeders against the bank                */
/* ---------------------------------------------------------------- */

if ($VERIFY) {
    $totalQ = 0; $totalOk = 0; $problems = [];
    foreach ($EXAMS as $exam => $cfg) {
        $bankFile = __DIR__ . '/' . $cfg['bank'];
        $sFile = $ROOT . '/database/seeders/Academic/' . $cfg['class'] . '.php';
        if (!file_exists($bankFile)) { echo "exam $exam: bank file missing (pending re-paste) — skipped\n"; continue; }
        if (!file_exists($sFile)) { $problems[] = "exam $exam: seeder missing"; continue; }
        $bank = parseBank($bankFile)[$exam] ?? [];
        ksort($bank);

        // extract $questions = [...] from the written seeder and eval it
        $sp = splitTemplate($sFile);
        $block = implode($sp['eol'], array_slice($sp['lines'], $sp['qStart'], $sp['qEnd'] - $sp['qStart'] + 1));
        $questions = null;
        eval('$questions = null; ' . str_replace('$questions = [', '$questions = [', $block) . '');
        // eval of "$questions = [ ... ];" needs assignment form:
        $block2 = preg_replace('/^\s*\$questions = \[/m', '$questions =', $block, 1);
        $questions = null;
        eval($block2);
        if (!is_array($questions)) { $problems[] = "exam $exam: cannot eval \$questions"; continue; }

        $qi = 0; $ok = 0;
        foreach ($bank as $qNo => $b) {
            if (count($b['opts']) < 2) continue; // intentionally not seeded
            $e = $questions[$qi++] ?? null;
            $totalQ++;
            if ($e === null) { $problems[] = "exam $exam Q$qNo: missing in seeder"; continue; }
            $errs = [];
            if (array_values($e['options']) !== array_values($b['opts'])) $errs[] = 'options differ';
            $raw = trim($b['ansRaw'], " \t\r\n`");
            $expIdx = null;
            if (preg_match('/^[A-F]$/', $raw)) $expIdx = ord($raw) - 65;
            elseif (preg_match('/\b([A-F])\b/', $raw, $m)) $expIdx = ord($m[1]) - 65;
            if ($expIdx !== null && $e['answer'] !== $expIdx) $errs[] = "answer seeder={$e['answer']} bank=$expIdx";
            if ($e['text'] !== $b['full']) $errs[] = 'question text differs';
            if (($e['explanation'] ?? '') !== $b['exp']) $errs[] = 'explanation differs';
            if ($errs) $problems[] = "exam $exam Q$qNo: " . implode('; ', $errs);
            else $ok++;
        }
        if ($qi !== count($questions)) $problems[] = "exam $exam: seeder has " . count($questions) . " questions, bank matched $qi";
        $totalOk += $ok;
        printf("Exam %2d (%s): %d/%d questions verified OK\n", $exam, $cfg['class'], $ok, $qi);
    }
    echo "\nTotal: $totalOk/$totalQ questions verified\n";
    if ($problems) { echo "\nPROBLEMS:\n"; foreach ($problems as $p) echo "  - $p\n"; exit(1); }
    echo "No problems found.\n";
    exit(0);
}

/* ---------------------------------------------------------------- */
/* generate                                                          */
/* ---------------------------------------------------------------- */

$partHist = [];
$specials = [];
$warnings = [];

foreach ($EXAMS as $exam => $cfg) {
    $bankFile = __DIR__ . '/' . $cfg['bank'];
    if (!file_exists($bankFile)) {
        $warnings[] = "exam $exam: bank file {$cfg['bank']} missing (not yet re-paste[d]) — skipped";
        continue;
    }
    $bank = parseBank($bankFile)[$exam] ?? [];
    if (!$bank) { $warnings[] = "exam $exam: no questions parsed"; continue; }
    ksort($bank);

    $sd = splitTemplate($tplPath);
    $eol = $sd['eol'];
    $head = implode($eol, array_slice($sd['lines'], 0, $sd['qStart'] + 1)) . $eol;
    $tail = implode($eol, array_slice($sd['lines'], $sd['qEnd']));

    // --- patch the head -------------------------------------------------
    $head = str_replace('class ITProjectManagementExitExam2015Seeder extends Seeder',
                        'class ' . $cfg['class'] . ' extends Seeder', $head);
    $head = str_replace('Seeding IT Project Management MCQ Worksheet for Exit Exam 2015...',
                        'Seeding ' . $cfg['title'] . '...', $head);
    $head = str_replace("'exam_title' => 'IT Project Management MCQ Worksheet for Exit Exam 2015'",
                        "'exam_title' => '" . $cfg['title'] . "'", $head);
    $head = preg_replace("/'description' => '[^']*'/", "'description' => '" . str_replace("'", "\\'", $cfg['desc']) . "'", $head, 1);
    if ($cfg['year'] === null) {
        $head = preg_replace("/[ \t]*'academic_year' => '[^']*',\r?\n/", '', $head, 1);
    } else {
        $head = str_replace("'academic_year' => '2015 E.C.'", "'academic_year' => '" . $cfg['year'] . "'", $head);
    }
    $head = preg_replace("/'total_time' => \d+/", "'total_time' => " . $cfg['time'], $head, 1);
    $tail = preg_replace('/questions for .* \(Exam ID/', 'questions for ' . $cfg['title'] . ' (Exam ID', $tail);

    // --- build the questions body --------------------------------------
    $body = '';
    $n = 0;
    foreach ($bank as $qNo => $b) {
        $opts = array_values($b['opts']);
        if (count($opts) < 2) {
            $warnings[] = sprintf('exam %d Q%d: no options in source data — skipped (bank keeps the entry)', $exam, $qNo);
            continue;
        }
        $nOpt = count($opts);
        $raw = trim($b['ansRaw'], " \t\r\n`");
        $idx = null;
        if (preg_match('/^[A-F]$/', $raw)) {
            $c = ord(strtoupper($raw)) - 65;
            if ($c < $nOpt) $idx = $c;
        }
        if ($idx === null && preg_match_all('/\b([A-F])\b/', $raw, $mm)) {
            $first = strtoupper($mm[1][0]);
            if (ord($first) - 65 < $nOpt) {
                $idx = ord($first) - 65;
                $specials[] = sprintf("exam %d Q%d: special answer '%s' -> first letter %s", $exam, $qNo, $raw, $first);
            }
        }
        if ($idx === null) {
            $warnings[] = sprintf("exam %d Q%d: cannot resolve answer '%s' — skipped", $exam, $qNo, $raw);
            continue;
        }
        $part = classifyNew($b['full']);
        $partHist[$part] = ($partHist[$part] ?? 0) + 1;
        $body .= emitEntry('part', $part, $b['full'], $opts, $idx, $b['exp']);
        $n++;
    }

    $head = preg_replace('|// 6\. Questions definition \(\d+ Questions\)|', "// 6. Questions definition ($n Questions)", $head);

    $new = $head . str_replace("\n", $eol, rtrim($body, "\r\n")) . $eol . $tail;
    $outPath = $ROOT . '/database/seeders/Academic/' . $cfg['class'] . '.php';
    if ($APPLY) file_put_contents($outPath, $new);
    printf("%s exam %d -> %s (%d questions)\n", $APPLY ? 'WROTE' : 'PLAN ', $exam, $outPath, $n);

    // --- wrapper in database/seeders/ for CLI seeding -------------------
    $w = "<?php\r\n\r\n"
       . "namespace Database\\Seeders;\r\n\r\n"
       . "use Database\\Seeders\\Academic\\{$cfg['class']} as Academic{$cfg['class']};\r\n"
       . "use Illuminate\\Database\\Seeder;\r\n\r\n"
       . "class {$cfg['class']} extends Seeder\r\n"
       . "{\r\n"
       . "    public function run(): void\r\n"
       . "    {\r\n"
       . "        \$this->call(Academic{$cfg['class']}::class);\r\n"
       . "    }\r\n"
       . "}\r\n";
    $wPath = $ROOT . '/database/seeders/' . $cfg['class'] . '.php';
    if ($APPLY) file_put_contents($wPath, $w);
    printf("%s exam %d -> %s (wrapper)\n", $APPLY ? 'WROTE' : 'PLAN ', $exam, $wPath);
}

echo "\n-- topic distribution --\n";
arsort($partHist);
foreach ($partHist as $p => $c) echo "  $p: $c\n";
if ($specials) { echo "\n-- special answers --\n"; foreach ($specials as $s) echo "  $s\n"; }
if ($warnings) { echo "\n-- warnings (skipped) --\n"; foreach ($warnings as $w) echo "  $w\n"; }
echo $APPLY ? "\nFiles written.\n" : "\nDry run — nothing written (use --apply).\n";
