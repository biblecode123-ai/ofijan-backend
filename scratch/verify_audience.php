<?php

/**
 * Standalone verification of the Audience entitlement system.
 *
 * The repo's SQLite test path is broken by pre-existing MySQL-only
 * migrations, and local MySQL cannot start (InnoDB perms). This script builds
 * ONLY the tables the audience system needs in an in-memory SQLite DB and
 * exercises the full access matrix against EntitlementService + models.
 *
 * Run: php scratch/verify_audience.php
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use App\Models\User;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\StudyMaterial;
use App\Models\Role;
use App\Services\EntitlementService;

// --- 1. Prepare an isolated in-memory schema ---------------------------
config(['database.default' => 'sqlite']);
config(['database.connections.sqlite.database' => ':memory:']);
DB::purge('sqlite');
DB::connection()->getPdo();

Schema::create('roles', function (Blueprint $t) {
    $t->id();
    $t->string('name');
    $t->string('slug')->unique();
    $t->string('description')->nullable();
    $t->timestamps();
});

Schema::create('users', function (Blueprint $t) {
    $t->id();
    $t->string('name');
    $t->string('email')->unique();
    $t->string('password');
    $t->foreignId('role_id')->nullable();
    $t->boolean('is_active')->default(true);
    $t->boolean('is_premium')->default(false);
    $t->timestamp('premium_expires_at')->nullable();
    $t->timestamps();
    $t->softDeletes();
});

Schema::create('plans', function (Blueprint $t) {
    $t->id();
    $t->string('name');
    $t->decimal('price', 10, 2)->default(0);
    $t->integer('duration_days')->default(365);
    $t->string('trial_type')->default('time');
    $t->json('feature_limits')->nullable();
    $t->boolean('has_unlimited_access')->default(false);
    $t->text('description')->nullable();
    $t->boolean('is_active')->default(true);
    $t->timestamps();
    $t->softDeletes();
});

Schema::create('subscriptions', function (Blueprint $t) {
    $t->id();
    $t->foreignId('user_id')->constrained()->cascadeOnDelete();
    $t->foreignId('plan_id')->constrained()->cascadeOnDelete();
    $t->timestamp('start_date')->nullable();
    $t->timestamp('end_date')->nullable();
    $t->string('status')->default('active');
    $t->string('source')->nullable();
    $t->timestamps();
    $t->softDeletes();
});

Schema::create('exam_categories', function (Blueprint $t) {
    $t->id();
    $t->string('name');
    $t->string('slug')->nullable();
    $t->timestamps();
});

Schema::create('exams', function (Blueprint $t) {
    $t->id();
    $t->string('exam_title');
    $t->foreignId('category_id')->constrained('exam_categories');
    $t->string('exam_type')->default('normal');
    $t->integer('total_time')->default(60);
    $t->foreignId('created_by')->constrained('users');
    $t->boolean('is_active')->default(true);
    $t->boolean('is_premium')->default(true);
    $t->string('audience')->default('public');
    $t->timestamps();
    $t->softDeletes();
});

Schema::create('study_materials', function (Blueprint $t) {
    $t->id();
    $t->string('title');
    $t->string('type')->default('short_note');
    $t->string('file_path')->nullable();
    $t->foreignId('created_by')->constrained('users');
    $t->boolean('is_active')->default(true);
    $t->string('audience')->default('public');
    $t->timestamps();
});

Schema::create('audience_assignments', function (Blueprint $t) {
    $t->id();
    $t->morphs('audienceable');
    $t->foreignId('user_id')->constrained()->cascadeOnDelete();
    $t->timestamps();
    $t->unique(['audienceable_type', 'audienceable_id', 'user_id']);
});

// --- 2. Seed helpers ----------------------------------------------------
function makeUser(string $plan = 'free', bool $expired = false): User
{
    $role = Role::firstOrCreate(['slug' => 'student'], ['name' => 'Student']);
    $user = User::create([
        'name' => 'Student '.uniqid(),
        'email' => uniqid().'@test.local',
        'password' => bcrypt('secret'),
        'role_id' => $role->id,
    ]);

    if ($plan !== 'free') {
        $planModel = Plan::where('name', ucfirst($plan))->first();
        Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $planModel->id,
            'start_date' => now()->subDays(10),
            'end_date' => $expired ? now()->subDay() : now()->addMonths(11),
            'status' => 'active',
            'source' => 'verify',
        ]);
    }

    return $user;
}

foreach ([
    ['name' => 'Free', 'price' => 0],
    ['name' => 'Premium', 'price' => 200],
    ['name' => 'Tutorial', 'price' => 400],
] as $p) {
    Plan::create(['name' => $p['name'], 'price' => $p['price'], 'duration_days' => 365]);
}

$cat = ExamCategory::create(['name' => 'Test', 'slug' => 'test']);

function makeExam(string $audience): Exam
{
    $cat = ExamCategory::first();
    $creator = makeUser();

    return Exam::create([
        'exam_title' => 'Exam '.$audience.' '.uniqid(),
        'category_id' => $cat->id,
        'exam_type' => 'normal',
        'total_time' => 60,
        'created_by' => $creator->id,
        'is_active' => true,
        'audience' => $audience,
    ]);
}

function makeMaterial(string $audience): StudyMaterial
{
    $creator = makeUser();

    return StudyMaterial::create([
        'title' => 'Note '.$audience.' '.uniqid(),
        'type' => 'short_note',
        'file_path' => 'notes/x.pdf',
        'created_by' => $creator->id,
        'is_active' => true,
        'audience' => $audience,
    ]);
}

// --- 3. Run the matrix ---------------------------------------------------
$failures = 0;
$checks = 0;

function check(string $label, bool $actual, bool $expected): void
{
    global $failures, $checks;
    $checks++;
    if ($actual !== $expected) {
        $failures++;
        echo "FAIL  {$label}  (expected ".($expected ? 'ALLOW' : 'DENY').", got ".($actual ? 'ALLOW' : 'DENY').")\n";
    } else {
        echo "ok    {$label}\n";
    }
}

$free = makeUser('free');
$premium = makeUser('premium');
$tutorial = makeUser('tutorial');
$expiredPremium = makeUser('premium', true);
$expiredTutorial = makeUser('tutorial', true);

$publicExam = makeExam('public');
$premiumExam = makeExam('premium');
$tutorialExam = makeExam('tutorial');
$specificExam = makeExam('specific');
$assigned = makeUser('tutorial');
$specificExam->syncAudienceUsers([$assigned->id]);

$publicNote = makeMaterial('public');
$premiumNote = makeMaterial('premium');
$tutorialNote = makeMaterial('tutorial');
$specificNote = makeMaterial('specific');
$specificNote->syncAudienceUsers([$assigned->id]);

echo "\n--- EXAMS (EntitlementService::canAccess) ---\n";

foreach ([['guest', null], ['free', $free], ['premium', $premium], ['tutorial', $tutorial]] as [$lbl, $u]) {
    check("public exam / {$lbl}", EntitlementService::canAccess($u, 'public', $publicExam), true);
    check("premium exam / {$lbl}", EntitlementService::canAccess($u, 'premium', $premiumExam), $lbl !== 'free' && $lbl !== 'guest');
    check("tutorial exam / {$lbl}", EntitlementService::canAccess($u, 'tutorial', $tutorialExam), $lbl === 'tutorial');
}
check('specific exam / assigned tutorial', EntitlementService::canAccess($assigned, 'specific', $specificExam), true);
check('specific exam / unassigned tutorial', EntitlementService::canAccess($tutorial, 'specific', $specificExam), false);
check('specific exam / guest', EntitlementService::canAccess(null, 'specific', $specificExam), false);
check('expired premium on premium exam', EntitlementService::canAccess($expiredPremium, 'premium', $premiumExam), false);
check('expired tutorial on tutorial exam', EntitlementService::canAccess($expiredTutorial, 'tutorial', $tutorialExam), false);
check('expired tutorial on premium exam', EntitlementService::canAccess($expiredTutorial, 'premium', $premiumExam), false);

echo "\n--- STUDY MATERIALS ---\n";

foreach ([['free', $free], ['premium', $premium], ['tutorial', $tutorial]] as [$lbl, $u]) {
    check("public note / {$lbl}", EntitlementService::canAccess($u, 'public', $publicNote), true);
    check("premium note / {$lbl}", EntitlementService::canAccess($u, 'premium', $premiumNote), $lbl !== 'free');
    check("tutorial note / {$lbl}", EntitlementService::canAccess($u, 'tutorial', $tutorialNote), $lbl === 'tutorial');
}
check('specific note / assigned', EntitlementService::canAccess($assigned, 'specific', $specificNote), true);
check('specific note / unassigned premium', EntitlementService::canAccess($premium, 'specific', $specificNote), false);

echo "\n--- USER STATUS ---\n";
check('premium user isPremium', $premium->isPremium(), true);
check('tutorial user isPremium (superset)', $tutorial->isPremium(), true);
check('free user isPremium', $free->isPremium(), false);
check('tutorial user isTutorial', $tutorial->isTutorial(), true);
check('premium user isTutorial', $premium->isTutorial(), false);
check('expired tutorial isTutorial', $expiredTutorial->isTutorial(), false);

echo "\n--- LISTING FILTERS ---\n";
$allExams = Exam::query();
EntitlementService::applyAudienceFilter($allExams, $free);
$freeExamAudiences = $allExams->pluck('audience')->all();
sort($freeExamAudiences);
check('free listing = public only', $freeExamAudiences === ['public'], true);

$allExams2 = Exam::query();
EntitlementService::applyAudienceFilter($allExams2, $premium);
$premAud = $allExams2->pluck('audience')->unique()->sort()->values()->all();
check('premium listing = public+premium', $premAud === ['premium', 'public'], true);

$allExams3 = Exam::query();
EntitlementService::applyAudienceFilter($allExams3, $tutorial);
$tutAud = $allExams3->pluck('audience')->unique()->sort()->values()->all();
check('tutorial listing = public+premium+tutorial', $tutAud === ['premium', 'public', 'tutorial'], true);

$allExams4 = Exam::query();
EntitlementService::applyAudienceFilter($allExams4, $assigned);
$assAud = $allExams4->pluck('audience')->unique()->sort()->values()->all();
check('assigned listing includes specific', in_array('specific', $assAud, true), true);

echo "\n==============================================\n";
echo $checks." checks, ".$failures." failures\n";
exit($failures === 0 ? 0 : 1);
