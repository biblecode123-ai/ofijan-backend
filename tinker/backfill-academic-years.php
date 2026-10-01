<?php
/**
 * Backfill Academic Years — run via `php artisan tinker < tinker/backfill-academic-years.php`
 *
 * Strategy:
 *  1. Find all exams with NULL/blank academic_year.
 *  2. Try to extract a 4-digit year from the exam_title (e.g. "CS Exit Exam 2018" → "2018 E.C.").
 *  3. Normalize extracted values through AcademicYear::normalize() so "2018" → "2018 E.C.",
 *     "2017/18" → "2017/18", etc.
 *  4. UPDATE those exams (dry-run first — pass --force to commit).
 *  5. List remaining unlabeled exams grouped by department for manual assignment.
 *
 * Usage:
 *   php artisan tinker < tinker/backfill-academic-years.php           # dry-run
 *   php artisan tinker < tinker/backfill-academic-years.php --force   # apply
 */

use App\Models\Exam;
use App\Support\AcademicYear;
use Illuminate\Support\Facades\DB;

$force = in_array('--force', $argv ?? []);

echo "=== Academic Year Backfill ===\n";
echo "Mode: " . ($force ? 'WRITE' : 'DRY-RUN (pass --force to commit)') . "\n\n";

$unlabeled = Exam::whereNull('academic_year')
    ->orWhere('academic_year', '')
    ->orWhereRaw('TRIM(academic_year) = ""')
    ->orderBy('id')
    ->get();

echo "Total unlabeled exams: {$unlabeled->count()}\n\n";

// ── Step 1: Auto-extract from title ──────────────────────────────────────

$titleUpdates = []; // Exam => extracted year label

foreach ($unlabeled as $exam) {
    $title = $exam->exam_title ?? '';

    // Match a 4-digit year anywhere in the title.
    // Common patterns: "2018", "(2017)", "E.C. 2016", "2017/18", "2017/2018"
    if (preg_match('/\b(20\d{2}(?:\/(?:20)?\d{2})?)\b/', $title, $m)) {
        $raw = $m[1];
        $canonical = AcademicYear::normalize($raw);
        if ($canonical !== '' && $canonical !== $exam->academic_year) {
            $titleUpdates[$exam->id] = [
                'title' => $title,
                'raw' => $raw,
                'canonical' => $canonical,
            ];
        }
    }
}

echo "── Step 1: Auto-extract from title ─────────────────────────────────\n";
echo "Exams with year extractable from title: " . count($titleUpdates) . "\n\n";

if (!empty($titleUpdates)) {
    echo sprintf("%-8s %-6s %-50s %s\n", 'ID', 'Year', 'Title', 'Canonical');
    echo str_repeat('-', 100) . "\n";
    foreach ($titleUpdates as $id => $info) {
        echo sprintf("%-8d %-6s %-50s %s\n", $id, $info['raw'], substr($info['title'], 0, 50), $info['canonical']);
    }
    echo "\n";

    if ($force) {
        $updated = 0;
        foreach ($titleUpdates as $id => $info) {
            Exam::where('id', $id)->update(['academic_year' => $info['canonical']]);
            $updated++;
        }
        echo "✔ Updated {$updated} exams with canonical year from title.\n\n";
    } else {
        echo "[DRY-RUN] Would update " . count($titleUpdates) . " exams. Re-run with --force to commit.\n\n";
    }
}

// ── Step 2: Group remaining unlabeled exams by department ─────────────────

$stillUnlabeled = $unlabeled->reject(fn($e) => isset($titleUpdates[$e->id]));

echo "── Step 2: Remaining unlabeled exams (by department) ────────────────\n";
echo "Exams still needing a year: " . $stillUnlabeled->count() . "\n\n";

if ($stillUnlabeled->isEmpty()) {
    echo "✔ All exams now have a canonical year — no manual work needed.\n";
} else {
    $byDept = $stillUnlabeled->groupBy(fn($e) => $e->department_id ?? 'unassigned');

    // Fetch department names in bulk
    $deptIds = $byDept->keys()->filter(fn($k) => $k !== 'unassigned')->map(fn($k) => (int) $k);
    $deptNames = DB::table('departments')
        ->whereIn('id', $deptIds)
        ->pluck('name', 'id')
        ->toArray();

    echo sprintf("%-55s %-8s %-8s %s\n", 'Department', 'Dept ID', 'Count', 'Exam IDs');
    echo str_repeat('-', 120) . "\n";

    foreach ($byDept as $deptId => $exams) {
        $name = $deptId === 'unassigned' ? '(no department)' : ($deptNames[$deptId] ?? "Dept #{$deptId}");
        $ids = $exams->pluck('id')->implode(', ');
        $titles = $exams->pluck('exam_title')->implode('; ');
        echo sprintf("%-55s %-8s %-8s %s\n", substr($name, 0, 55), $deptId, $exams->count(), substr($ids, 0, 60));
        // Print titles indented
        foreach ($exams->take(5) as $ex) {
            echo sprintf("  └ %d: %s\n", $ex->id, substr($ex->exam_title, 0, 80));
        }
        if ($exams->count() > 5) {
            echo "  └ ... and " . ($exams->count() - 5) . " more\n";
        }
    }
}

// ── Summary ──────────────────────────────────────────────────────────────

echo "\n── Summary ─────────────────────────────────────────────────────────\n";
$total = Exam::count();
$labeled = Exam::where('academic_year', '!=', '')->whereNotNull('academic_year')->count();
echo "Total exams: {$total}\n";
echo "Already labeled: {$labeled}\n";
echo "Auto-labeled this run: " . count($titleUpdates) . "\n";
echo "Still unlabeled: {$stillUnlabeled->count()}\n";

if (!$force && !empty($titleUpdates)) {
    echo "\nRe-run with --force to commit the " . count($titleUpdates) . " auto-extracted years.\n";
}
