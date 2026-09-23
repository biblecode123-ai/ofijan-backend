<?php
/**
 * Apply audience=specific support + tutorial badges to ofijan-cms and ofijan-new-front.
 * Whitespace-tolerant block matching: compares trimmed lines, preserves original indentation.
 * Idempotent: skips patches whose replacement is already present.
 * Run: php scratch/apply_audience_cms_front.php
 */

function readLines(string $file): array {
    return explode("\n", str_replace(["\r\n", "\r"], "\n", file_get_contents($file)));
}

function findBlock(array $lines, array $needleTrimmed): int {
    $n = count($needleTrimmed);
    $total = count($lines);
    for ($i = 0; $i + $n <= $total; $i++) {
        $match = true;
        for ($j = 0; $j < $n; $j++) {
            if (trim($lines[$i + $j]) !== $needleTrimmed[$j]) { $match = false; break; }
        }
        if ($match) return $i;
    }
    return -1;
}

function indentOf(string $line): string {
    return preg_replace('/\S.*$/', '', $line);
}

/** Replace a contiguous block (matched trimmed) with new lines (indented by the anchor indent). */
function applyBlock(string $file, array $oldTrimmed, array $newTrimmed): string {
    $lines = readLines($file);
    $i = findBlock($lines, $oldTrimmed);
    if ($i === -1) {
        $j = findBlock($lines, $newTrimmed);
        if ($j !== -1) return "SKIP (already applied): " . substr($oldTrimmed[0], 0, 55);
        return "NOT FOUND: " . substr($oldTrimmed[0], 0, 55);
    }
    $indent = indentOf($lines[$i]);
    $built = [];
    foreach ($newTrimmed as $nl) {
        $built[] = $nl === '' ? '' : $indent . $nl;
    }
    array_splice($lines, $i, count($oldTrimmed), $built);
    file_put_contents($file, implode("\n", $lines));
    return "OK: " . substr($oldTrimmed[0], 0, 55);
}

/** Insert new lines immediately before the line that contains $needle. */
function insertBeforeContaining(string $file, string $needle, array $newTrimmed, string $marker): string {
    $lines = readLines($file);
    foreach ($lines as $l) {
        if (str_contains($l, $marker)) return "SKIP (already applied): " . substr($marker, 0, 45);
    }
    $idx = -1;
    foreach ($lines as $i => $l) {
        if (str_contains($l, $needle)) { $idx = $i; break; }
    }
    if ($idx === -1) return "NOT FOUND needle: " . substr($needle, 0, 45);
    $indent = indentOf($lines[$idx]);
    $built = [];
    foreach ($newTrimmed as $nl) {
        $built[] = $nl === '' ? '' : $indent . $nl;
    }
    array_splice($lines, $idx, 0, $built);
    file_put_contents($file, implode("\n", $lines));
    return "OK: insert before " . substr($needle, 0, 45);
}

$CMS = 'C:/Users/k/Documents/ofijan-cms';
$FRONT = 'C:/Users/k/Documents/ofijan-new-front';
$log = [];

/* ============ CMS: exam-editor.tsx ============ */
$f = "$CMS/src/components/admin/exam-editor.tsx";
$log[] = "== exam-editor.tsx ==";
$log[] = applyBlock($f,
    ["audience?: 'public' | 'premium' | 'tutorial';", "}"],
    ["audience?: 'public' | 'premium' | 'tutorial' | 'specific';", "audience_user_ids?: number[];", "}"]);
$log[] = applyBlock($f,
    ["audience: initialData?.audience || (initialData?.is_premium ? 'premium' : 'public'),", "});"],
    ["audience: initialData?.audience || (initialData?.is_premium ? 'premium' : 'public'),", "audience_user_ids: initialData?.audience_user_ids || [],", "});"]);
$log[] = applyBlock($f,
    ["const handleInputChange = (field: keyof ExamFormData, value: any) => {",
     "setFormData((prev) => {",
     "const next = { ...prev, [field]: value };",
     "// Reset department when category changes",
     "if (field === \"category_id\") {",
     "next.department_id = 0;",
     "}",
     "return next;",
     "});",
     "};"],
    ["const handleInputChange = (field: keyof ExamFormData, value: any) => {",
     "setFormData((prev) => {",
     "const next = { ...prev, [field]: value };",
     "// Reset department when category changes",
     "if (field === \"category_id\") {",
     "next.department_id = 0;",
     "}",
     "return next;",
     "});",
     "};",
     "",
     "const loadStudents = async () => {",
     "if (formData.audience !== \"specific\") return;",
     "setStudentsLoading(true);",
     "try {",
     "let res: any = null;",
     "try {",
     "res = await adminApi.getAllUsers({ role: \"student\", limit: 1000 });",
     "} catch {",
     "res = await teacherApi.getStudents(1, 1000);",
     "}",
     "const list = Array.isArray(res) ? res : res?.data?.data ?? res?.data ?? [];",
     "setStudents(Array.isArray(list) ? list.map((s: any) => ({ id: s.student?.id ?? s.id, name: s.student?.name ?? s.name, email: s.student?.email ?? s.email })) : []);",
     "} catch {",
     "setStudents([]);",
     "} finally {",
     "setStudentsLoading(false);",
     "}",
     "};",
     "",
     "useEffect(() => {",
     "loadStudents();",
     "// eslint-disable-next-line react-hooks/exhaustive-deps",
     "}, [formData.audience]);",
     "",
     "const filteredStudents = useMemo(() => {",
     "const q = studentSearchQuery.trim().toLowerCase();",
     "if (!q) return students;",
     "return students.filter((s: any) =>",
     "String(s?.name || \"\").toLowerCase().includes(q) ||",
     "String(s?.email || \"\").toLowerCase().includes(q)",
     ");",
     "}, [students, studentSearchQuery]);",
     "",
     "const toggleStudentAssignment = (userId: number) => {",
     "setFormData((prev) => {",
     "const current = prev.audience_user_ids || [];",
     "const next = current.includes(userId)",
     "? current.filter((id) => id !== userId)",
     ": [...current, userId];",
     "return { ...prev, audience_user_ids: next };",
     "});",
     "};"]);
$log[] = applyBlock($f,
    ["audience: formData.audience,", "questions: questions,"],
    ["audience: formData.audience,", "audience_user_ids: formData.audience_user_ids,", "questions: questions,"]);
$log[] = applyBlock($f,
    ["<SelectItem value=\"tutorial\">Tutorial</SelectItem>"],
    ["<SelectItem value=\"tutorial\">Tutorial</SelectItem>", "<SelectItem value=\"specific\">Specific Students</SelectItem>"]);
$log[] = insertBeforeContaining($f, 'id="exam-editor-form"',
    ["{formData.audience === \"specific\" && (",
     "<div className=\"rounded-2xl border border-blue-200 bg-blue-50/60 dark:bg-blue-900/20 dark:border-blue-800 p-4 space-y-3 mb-6\">",
     "<div className=\"flex items-center justify-between\">",
     "<div>",
     "<p className=\"font-bold text-sm text-slate-800 dark:text-slate-200\">Assign to Specific Students</p>",
     "<p className=\"text-xs text-slate-500\">Only the selected students can access this exam.</p>",
     "</div>",
     "<span className=\"text-xs font-semibold px-2 py-1 rounded-full bg-blue-100 text-blue-700\">",
     "{(formData.audience_user_ids || []).length} selected",
     "</span>",
     "</div>",
     "<Input",
     "placeholder=\"Search students by name or email...\"",
     "value={studentSearchQuery}",
     "onChange={(e) => setStudentSearchQuery(e.target.value)}",
     "className=\"rounded-xl bg-white dark:bg-slate-900\"",
     "/>",
     "<div className=\"max-h-56 overflow-y-auto space-y-1 rounded-xl border border-slate-200 dark:border-slate-800 p-2\">",
     "{studentsLoading ? (",
     "<div className=\"flex items-center justify-center py-6 text-sm text-slate-400\">",
     "<Loader2 className=\"h-4 w-4 animate-spin mr-2\" /> Loading students...",
     "</div>",
     ") : filteredStudents.length === 0 ? (",
     "<p className=\"text-sm text-slate-400 text-center py-6\">No students found</p>",
     ") : (",
     "filteredStudents.map((s: any) => {",
     "const uid = Number(s.id);",
     "return (",
     "<label key={uid} className=\"flex items-center gap-3 px-2 py-1.5 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer\">",
     "<Checkbox",
     "checked={(formData.audience_user_ids || []).includes(uid)}",
     "onCheckedChange={() => toggleStudentAssignment(uid)}",
     "/>",
     "<div className=\"min-w-0\">",
     "<p className=\"text-sm font-medium text-slate-800 dark:text-slate-200 truncate\">{s.name || `Student #${uid}`}</p>",
     "{s.email && <p className=\"text-xs text-slate-400 truncate\">{s.email}</p>}",
     "</div>",
     "</label>",
     ");",
     "})",
     ")",
     "</div>",
     "</div>",
     ")}",
     ""],
    '{formData.audience === "specific" && (');

/* ============ CMS: exams/page.tsx badge ============ */
$f = "$CMS/src/app/(cms)/admin/exams/page.tsx";
$log[] = "== exams/page.tsx ==";
$log[] = applyBlock($f,
    ["if (aud === 'tutorial') return <Badge variant=\"outline\" className=\"bg-purple-100 text-purple-700 border-purple-200\">Tutorial</Badge>;",
     "if (aud === 'premium') return <Badge variant=\"outline\" className=\"bg-amber-100 text-amber-700 border-amber-200\">Premium</Badge>;",
     "return <Badge variant=\"outline\" className=\"bg-emerald-100 text-emerald-700 border-emerald-200\">Public</Badge>;"],
    ["if (aud === 'tutorial') return <Badge variant=\"outline\" className=\"bg-purple-100 text-purple-700 border-purple-200\">Tutorial</Badge>;",
     "if (aud === 'premium') return <Badge variant=\"outline\" className=\"bg-amber-100 text-amber-700 border-amber-200\">Premium</Badge>;",
     "if (aud === 'specific') return <Badge variant=\"outline\" className=\"bg-blue-100 text-blue-700 border-blue-200\">Specific</Badge>;",
     "return <Badge variant=\"outline\" className=\"bg-emerald-100 text-emerald-700 border-emerald-200\">Public</Badge>;"]);

/* ============ CMS: short-notes/create/page.tsx ============ */
$f = "$CMS/src/app/(cms)/admin/short-notes/create/page.tsx";
$log[] = "== short-notes/create/page.tsx ==";
$log[] = applyBlock($f,
    ["import React, { useState, useEffect } from \"react\";"],
    ["import React, { useState, useEffect, useMemo } from \"react\";"]);
$log[] = applyBlock($f,
    ["import { Label } from \"@/components/ui/label\";"],
    ["import { Label } from \"@/components/ui/label\";", "import { Checkbox } from \"@/components/ui/checkbox\";"]);
$log[] = applyBlock($f,
    ["const [status, setStatus] = useState(\"published\");"],
    ["const [status, setStatus] = useState(\"published\");",
     "const [audience, setAudience] = useState(\"public\");",
     "const [audienceUserIds, setAudienceUserIds] = useState<number[]>([]);",
     "const [students, setStudents] = useState<any[]>([]);",
     "const [studentsLoading, setStudentsLoading] = useState(false);",
     "const [studentSearchQuery, setStudentSearchQuery] = useState(\"\");"]);
$log[] = applyBlock($f,
    ["const handleTopicChange = (value: string) => {",
     "setSelectedTopicId(value);",
     "setSelectedSubTopicId(\"\");",
     "};"],
    ["const handleTopicChange = (value: string) => {",
     "setSelectedTopicId(value);",
     "setSelectedSubTopicId(\"\");",
     "};",
     "",
     "const loadStudents = async () => {",
     "if (audience !== \"specific\") return;",
     "setStudentsLoading(true);",
     "try {",
     "const res = await proxyGet(\"/api/admin/users?role=student&per_page=1000\");",
     "const list = Array.isArray(res) ? res : res?.data?.data ?? res?.data ?? [];",
     "setStudents(Array.isArray(list) ? list : []);",
     "} catch {",
     "setStudents([]);",
     "} finally {",
     "setStudentsLoading(false);",
     "}",
     "};",
     "",
     "useEffect(() => {",
     "loadStudents();",
     "// eslint-disable-next-line react-hooks/exhaustive-deps",
     "}, [audience]);",
     "",
     "const filteredStudents = useMemo(() => {",
     "const q = studentSearchQuery.trim().toLowerCase();",
     "if (!q) return students;",
     "return students.filter((s: any) =>",
     "String(s?.name || \"\").toLowerCase().includes(q) ||",
     "String(s?.email || \"\").toLowerCase().includes(q)",
     ");",
     "}, [students, studentSearchQuery]);"]);
$log[] = applyBlock($f,
    ["formData.append(\"status\", status);"],
    ["formData.append(\"status\", status);",
     "formData.append(\"audience\", audience);",
     "audienceUserIds.forEach((id) => formData.append(\"audience_user_ids[]\", String(id)));"]);
$log[] = applyBlock($f,
    ["<div className=\"grid gap-2\">",
     "<Label>Status</Label>",
     "<Select value={status} onValueChange={setStatus}>",
     "<SelectTrigger className=\"w-40\">",
     "<SelectValue />",
     "</SelectTrigger>",
     "<SelectContent>",
     "<SelectItem value=\"published\">Published</SelectItem>",
     "<SelectItem value=\"draft\">Draft</SelectItem>",
     "<SelectItem value=\"archived\">Archived</SelectItem>",
     "</SelectContent>",
     "</Select>",
     "</div>"],
    ["<div className=\"grid gap-2\">",
     "<Label>Status</Label>",
     "<Select value={status} onValueChange={setStatus}>",
     "<SelectTrigger className=\"w-40\">",
     "<SelectValue />",
     "</SelectTrigger>",
     "<SelectContent>",
     "<SelectItem value=\"published\">Published</SelectItem>",
     "<SelectItem value=\"draft\">Draft</SelectItem>",
     "<SelectItem value=\"archived\">Archived</SelectItem>",
     "</SelectContent>",
     "</Select>",
     "</div>",
     "<div className=\"grid gap-2\">",
     "<Label>Audience</Label>",
     "<Select value={audience} onValueChange={setAudience}>",
     "<SelectTrigger className=\"w-48\">",
     "<SelectValue />",
     "</SelectTrigger>",
     "<SelectContent>",
     "<SelectItem value=\"public\">Everyone</SelectItem>",
     "<SelectItem value=\"premium\">Premium Students</SelectItem>",
     "<SelectItem value=\"tutorial\">Tutorial Students</SelectItem>",
     "<SelectItem value=\"specific\">Specific Students</SelectItem>",
     "</SelectContent>",
     "</Select>",
     "</div>",
     "{audience === \"specific\" && (",
     "<div className=\"rounded-xl border border-blue-200 bg-blue-50/60 dark:bg-blue-900/20 dark:border-blue-800 p-3 space-y-2\">",
     "<div className=\"flex items-center justify-between\">",
     "<p className=\"text-sm font-semibold text-slate-800 dark:text-slate-200\">Assign to Specific Students</p>",
     "<span className=\"text-xs font-semibold px-2 py-0.5 rounded-full bg-blue-100 text-blue-700\">",
     "{audienceUserIds.length} selected",
     "</span>",
     "</div>",
     "<Input",
     "placeholder=\"Search students...\"",
     "value={studentSearchQuery}",
     "onChange={(e) => setStudentSearchQuery(e.target.value)}",
     "/>",
     "<div className=\"max-h-44 overflow-y-auto space-y-1 rounded-lg border border-slate-200 dark:border-slate-800 p-1.5\">",
     "{studentsLoading ? (",
     "<div className=\"flex items-center justify-center py-4 text-xs text-slate-400\">",
     "<Loader2 className=\"h-3.5 w-3.5 animate-spin mr-2\" /> Loading students...",
     "</div>",
     ") : filteredStudents.length === 0 ? (",
     "<p className=\"text-xs text-slate-400 text-center py-4\">No students found</p>",
     ") : (",
     "filteredStudents.map((s: any) => (",
     "<label key={s.id} className=\"flex items-center gap-2.5 px-2 py-1.5 rounded-md hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer\">",
     "<Checkbox",
     "checked={audienceUserIds.includes(Number(s.id))}",
     "onCheckedChange={() =>",
     "setAudienceUserIds((prev) =>",
     "prev.includes(Number(s.id))",
     "? prev.filter((id) => id !== Number(s.id))",
     ": [...prev, Number(s.id)]",
     ")",
     "}",
     "/>",
     "<span className=\"text-sm text-slate-800 dark:text-slate-200 truncate\">{s.name || `Student #${s.id}`}</span>",
     "</label>",
     "))",
     ")",
     "</div>",
     "</div>",
     ")}"]);

/* ============ CMS: short-notes/[id]/edit/page.tsx ============ */
$f = "$CMS/src/app/(cms)/admin/short-notes/[id]/edit/page.tsx";
$log[] = "== short-notes/[id]/edit/page.tsx ==";
$log[] = applyBlock($f,
    ["import React, { useState, useEffect } from \"react\";"],
    ["import React, { useState, useEffect, useMemo } from \"react\";"]);
$log[] = applyBlock($f,
    ["import { shortNoteApi, departmentApi, curriculumApi, type ShortNoteAsset } from \"@/lib/api\";"],
    ["import { shortNoteApi, departmentApi, curriculumApi, adminApi, type ShortNoteAsset } from \"@/lib/api\";"]);
$log[] = applyBlock($f,
    ["import { Label } from \"@/components/ui/label\";"],
    ["import { Label } from \"@/components/ui/label\";", "import { Checkbox } from \"@/components/ui/checkbox\";"]);
$log[] = applyBlock($f,
    ["const [status, setStatus] = useState(\"published\");"],
    ["const [status, setStatus] = useState(\"published\");",
     "const [audience, setAudience] = useState(\"public\");",
     "const [audienceUserIds, setAudienceUserIds] = useState<number[]>([]);",
     "const [students, setStudents] = useState<any[]>([]);",
     "const [studentsLoading, setStudentsLoading] = useState(false);",
     "const [studentSearchQuery, setStudentSearchQuery] = useState(\"\");"]);
$log[] = applyBlock($f,
    ["setStatus(noteData.status || \"published\");"],
    ["setStatus(noteData.status || \"published\");",
     "setAudience(noteData.audience || \"public\");",
     "setAudienceUserIds(Array.isArray(noteData.audience_user_ids) ? noteData.audience_user_ids.map(Number) : []);"]);
$log[] = applyBlock($f,
    ["const handleChapterChange = (value: string) => {",
     "setSelectedChapterId(value);",
     "setSelectedTopicId(\"\");",
     "setChapters([]);",
     "if (value && (level === \"topic\" || level === \"sub_topic\")) loadTopics(value);",
     "};"],
    ["const handleChapterChange = (value: string) => {",
     "setSelectedChapterId(value);",
     "setSelectedTopicId(\"\");",
     "setChapters([]);",
     "if (value && (level === \"topic\" || level === \"sub_topic\")) loadTopics(value);",
     "};",
     "",
     "const loadStudents = async () => {",
     "if (audience !== \"specific\") return;",
     "setStudentsLoading(true);",
     "try {",
     "const res: any = await adminApi.getAllUsers({ role: \"student\", limit: 1000 });",
     "const list = Array.isArray(res) ? res : res?.data?.data ?? res?.data ?? [];",
     "setStudents(Array.isArray(list) ? list : []);",
     "} catch {",
     "setStudents([]);",
     "} finally {",
     "setStudentsLoading(false);",
     "}",
     "};",
     "",
     "useEffect(() => {",
     "loadStudents();",
     "// eslint-disable-next-line react-hooks/exhaustive-deps",
     "}, [audience]);",
     "",
     "const filteredStudents = useMemo(() => {",
     "const q = studentSearchQuery.trim().toLowerCase();",
     "if (!q) return students;",
     "return students.filter((s: any) =>",
     "String(s?.name || \"\").toLowerCase().includes(q) ||",
     "String(s?.email || \"\").toLowerCase().includes(q)",
     ");",
     "}, [students, studentSearchQuery]);"]);
$log[] = applyBlock($f,
    ["formData.append(\"status\", status);"],
    ["formData.append(\"status\", status);",
     "formData.append(\"audience\", audience);",
     "audienceUserIds.forEach((id) => formData.append(\"audience_user_ids[]\", String(id)));"]);
$log[] = applyBlock($f,
    ["<div className=\"grid gap-2\">",
     "<Label>Status</Label>",
     "<Select value={status} onValueChange={setStatus}>",
     "<SelectTrigger className=\"w-40\">",
     "<SelectValue />",
     "</SelectTrigger>",
     "<SelectContent>",
     "<SelectItem value=\"published\">Published</SelectItem>",
     "<SelectItem value=\"draft\">Draft</SelectItem>",
     "<SelectItem value=\"archived\">Archived</SelectItem>",
     "</SelectContent>",
     "</Select>",
     "</div>"],
    ["<div className=\"grid gap-2\">",
     "<Label>Status</Label>",
     "<Select value={status} onValueChange={setStatus}>",
     "<SelectTrigger className=\"w-40\">",
     "<SelectValue />",
     "</SelectTrigger>",
     "<SelectContent>",
     "<SelectItem value=\"published\">Published</SelectItem>",
     "<SelectItem value=\"draft\">Draft</SelectItem>",
     "<SelectItem value=\"archived\">Archived</SelectItem>",
     "</SelectContent>",
     "</Select>",
     "</div>",
     "<div className=\"grid gap-2\">",
     "<Label>Audience</Label>",
     "<Select value={audience} onValueChange={setAudience}>",
     "<SelectTrigger className=\"w-48\">",
     "<SelectValue />",
     "</SelectTrigger>",
     "<SelectContent>",
     "<SelectItem value=\"public\">Everyone</SelectItem>",
     "<SelectItem value=\"premium\">Premium Students</SelectItem>",
     "<SelectItem value=\"tutorial\">Tutorial Students</SelectItem>",
     "<SelectItem value=\"specific\">Specific Students</SelectItem>",
     "</SelectContent>",
     "</Select>",
     "</div>",
     "{audience === \"specific\" && (",
     "<div className=\"rounded-xl border border-blue-200 bg-blue-50/60 dark:bg-blue-900/20 dark:border-blue-800 p-3 space-y-2\">",
     "<div className=\"flex items-center justify-between\">",
     "<p className=\"text-sm font-semibold text-slate-800 dark:text-slate-200\">Assign to Specific Students</p>",
     "<span className=\"text-xs font-semibold px-2 py-0.5 rounded-full bg-blue-100 text-blue-700\">",
     "{audienceUserIds.length} selected",
     "</span>",
     "</div>",
     "<Input",
     "placeholder=\"Search students...\"",
     "value={studentSearchQuery}",
     "onChange={(e) => setStudentSearchQuery(e.target.value)}",
     "/>",
     "<div className=\"max-h-44 overflow-y-auto space-y-1 rounded-lg border border-slate-200 dark:border-slate-800 p-1.5\">",
     "{studentsLoading ? (",
     "<div className=\"flex items-center justify-center py-4 text-xs text-slate-400\">",
     "<Loader2 className=\"h-3.5 w-3.5 animate-spin mr-2\" /> Loading students...",
     "</div>",
     ") : filteredStudents.length === 0 ? (",
     "<p className=\"text-xs text-slate-400 text-center py-4\">No students found</p>",
     ") : (",
     "filteredStudents.map((s: any) => (",
     "<label key={s.id} className=\"flex items-center gap-2.5 px-2 py-1.5 rounded-md hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer\">",
     "<Checkbox",
     "checked={audienceUserIds.includes(Number(s.id))}",
     "onCheckedChange={() =>",
     "setAudienceUserIds((prev) =>",
     "prev.includes(Number(s.id))",
     "? prev.filter((id) => id !== Number(s.id))",
     ": [...prev, Number(s.id)]",
     ")",
     "}",
     "/>",
     "<span className=\"text-sm text-slate-800 dark:text-slate-200 truncate\">{s.name || `Student #${s.id}`}</span>",
     "</label>",
     "))",
     ")",
     "</div>",
     "</div>",
     ")}"]);

/* ============ CMS: short-notes/page.tsx list ============ */
$f = "$CMS/src/app/(cms)/admin/short-notes/page.tsx";
$log[] = "== short-notes/page.tsx ==";
$log[] = applyBlock($f,
    ["status: 'published' | 'draft' | 'archived';"],
    ["status: 'published' | 'draft' | 'archived';", "audience?: string;"]);
$log[] = applyBlock($f,
    ["{", "key: \"status\",", "header: \"Status\","],
    ["{",
     "key: \"audience\",",
     "header: \"Audience\",",
     "render: (item) => {",
     "const aud = item.audience || 'public';",
     "if (aud === 'tutorial') return <Badge variant=\"outline\" className=\"bg-purple-100 text-purple-700 border-purple-200\">Tutorial</Badge>;",
     "if (aud === 'premium') return <Badge variant=\"outline\" className=\"bg-amber-100 text-amber-700 border-amber-200\">Premium</Badge>;",
     "if (aud === 'specific') return <Badge variant=\"outline\" className=\"bg-blue-100 text-blue-700 border-blue-200\">Specific</Badge>;",
     "return <Badge variant=\"outline\" className=\"bg-emerald-100 text-emerald-700 border-emerald-200\">Public</Badge>;",
     "},",
     "},",
     "{",
     "key: \"status\",",
     "header: \"Status\","]);

/* ============ CMS: teacher/students/page.tsx ============ */
$f = "$CMS/src/app/(cms)/teacher/students/page.tsx";
$log[] = "== teacher/students/page.tsx ==";
$log[] = applyBlock($f,
    ["last_activity: string;", "enrolled_at: string;", "}"],
    ["last_activity: string;", "enrolled_at: string;", "is_tutorial?: boolean;", "}"]);
$log[] = applyBlock($f,
    ["enrolled_at: student.created_at,", "}));"],
    ["enrolled_at: student.created_at,", "is_tutorial: student.is_tutorial ?? false,", "}));"]);
$log[] = applyBlock($f,
    ["<span className=\"font-semibold text-slate-900 group-hover:text-[#4F46E5] transition-colors\">",
     "{student.name}",
     "</span>"],
    ["<span className=\"font-semibold text-slate-900 group-hover:text-[#4F46E5] transition-colors inline-flex items-center gap-2\">",
     "{student.name}",
     "{student.is_tutorial && (",
     "<span className=\"inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-purple-100 text-purple-700 text-[10px] font-bold\">",
     "🎓 Tutorial",
     "</span>",
     ")}",
     "</span>"]);

/* ============ FRONTEND: PublicExamBrowser.tsx ============ */
$f = "$FRONT/src/apps/exams/pages/PublicExamBrowser.tsx";
$log[] = "== PublicExamBrowser.tsx ==";
$log[] = applyBlock($f,
    ["{exam.audience === 'tutorial' ? (",
     "<span className=\"px-3 py-1 bg-purple-100 text-purple-700 text-xs font-semibold rounded-full flex items-center gap-1\">",
     "<Lock className=\"w-3 h-3\" />",
     "Tutorial",
     "</span>",
     ") : exam.audience === 'premium' || exam.isPremium ? ("],
    ["{exam.audience === 'specific' ? (",
     "<span className=\"px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full flex items-center gap-1\">",
     "<Lock className=\"w-3 h-3\" />",
     "Assigned",
     "</span>",
     ") : exam.audience === 'tutorial' ? (",
     "<span className=\"px-3 py-1 bg-purple-100 text-purple-700 text-xs font-semibold rounded-full flex items-center gap-1\">",
     "<Lock className=\"w-3 h-3\" />",
     "Tutorial",
     "</span>",
     ") : exam.audience === 'premium' || exam.isPremium ? ("]);

/* ============ FRONTEND: ShortNotesPage.tsx ============ */
$f = "$FRONT/src/apps/home/pages/ShortNotesPage.tsx";
$log[] = "== ShortNotesPage.tsx ==";
$log[] = applyBlock($f,
    ["note.audience === 'tutorial' ? 'bg-purple-100 text-purple-700' :",
     "note.audience === 'premium' ? 'bg-amber-100 text-amber-700' :",
     "'bg-emerald-100 text-emerald-700'"],
    ["note.audience === 'tutorial' ? 'bg-purple-100 text-purple-700' :",
     "note.audience === 'premium' ? 'bg-amber-100 text-amber-700' :",
     "note.audience === 'specific' ? 'bg-blue-100 text-blue-700' :",
     "'bg-emerald-100 text-emerald-700'"]);

echo "==== PATCH RESULTS ====\n";
$ok = 0; $fail = 0;
foreach ($log as $line) {
    if (str_starts_with($line, 'NOT FOUND')) { $fail++; echo "$line\n"; }
    else { $ok++; }
}
echo "OK: $ok, FAIL: $fail\n";
