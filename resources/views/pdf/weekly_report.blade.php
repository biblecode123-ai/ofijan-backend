<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<style>
@page { margin: 28px 30px 38px; }
body { font-family: "DejaVu Sans", sans-serif; color:#25233a; font-size:9px; line-height:1.45; }
h1 { font-size:20px; color:#594fb6; margin:0 0 5px; }
h2 { font-size:13px; color:#594fb6; margin:18px 0 8px; border-bottom:1px solid #dedbf5; padding-bottom:4px; }
h3 { font-size:10px; margin:10px 0 4px; }
small,.muted { color:#666; }
table { width:100%; border-collapse:collapse; margin:6px 0 12px; }
th,td { border:1px solid #e5e3ed; padding:5px; text-align:left; vertical-align:top; }
th { background:#f3f1fb; }
.metric { display:inline-block; width:23%; padding:7px 4px; margin:2px 0; background:#f7f6fc; }
.metric strong { display:block; font-size:14px; color:#594fb6; }
.page-break { page-break-before:always; }
.question { border:1px solid #e5e3ed; padding:7px; margin:5px 0; page-break-inside:avoid; }
.tag { color:#666; font-size:8px; }
</style>
</head>
<body>
<h1>Ofijan Weekly Performance Report</h1>
<div class="muted">{{ $report->period_start->format('d M Y') }} – {{ $report->period_end->format('d M Y') }} · Africa/Addis_Ababa</div>
<p><strong>{{ $report->student->name ?? 'Student' }}</strong></p>

<h2>1. Weekly summary</h2>
@php($s = $performance['summary'] ?? [])
<div class="metric"><strong>{{ number_format((int)($s['exams_attempted'] ?? 0)) }}</strong>Exams attempted</div>
<div class="metric"><strong>{{ number_format((int)($s['questions_shown'] ?? 0)) }}</strong>Questions shown</div>
<div class="metric"><strong>{{ number_format((int)($s['correct'] ?? 0)) }}</strong>Correct</div>
<div class="metric"><strong>{{ isset($s['score']) ? $s['score'].'%' : '—' }}</strong>Score</div>
<table>
<tr><th>Answered</th><th>Incorrect</th><th>Not answered</th><th>Retakes excluded</th><th>Active time recorded</th></tr>
<tr>
<td>{{ $s['answered'] ?? 0 }}</td><td>{{ $s['incorrect'] ?? 0 }}</td><td>{{ $s['unanswered'] ?? 0 }}</td>
<td>{{ $s['retakes_excluded'] ?? 0 }}</td><td>{{ gmdate('H:i:s', (int)($s['total_study_seconds'] ?? $s['active_seconds'] ?? 0)) }}</td>
</tr>
</table>
@if(!empty($s['change']['label']))
<p>{{ $s['change']['label'] }}</p>
@elseif(!empty($s['change']))
<p>Change vs previous week: {{ $s['change']['questions_shown'] ?? 0 }} questions; {{ $s['change']['score_points'] ?? '—' }} percentage points.</p>
@endif

@if(!empty($performance['practice_activity']))
<h3>Practice quiz activity (reported separately)</h3>
<p>{{ $performance['practice_activity']['questions_answered'] ?? 0 }} answered · {{ $performance['practice_activity']['correct'] ?? 0 }} correct · {{ $performance['practice_activity']['incorrect'] ?? 0 }} incorrect · {{ $performance['practice_activity']['accuracy'] === null ? '—' : $performance['practice_activity']['accuracy'].'%' }} accuracy · {{ gmdate('H:i:s', (int)($performance['practice_activity']['recorded_answer_seconds'] ?? 0)) }} recorded answer time</p>
@endif

<h2>2. Percentile comparison</h2>
@foreach(['department'=>'Department','university'=>'University','system'=>'Whole system'] as $scope=>$label)
<p><strong>{{ $label }}:</strong>
@if(data_get($performance, 'percentiles.weekly_weighted.'.$scope.'.available'))
{{ data_get($performance, 'percentiles.weekly_weighted.'.$scope.'.percentile') }}th percentile
@else
Not enough data
@endif
</p>
@endforeach

<h2>3. Exam results</h2>
<table>
<thead><tr><th>Exam</th><th>Date</th><th>Questions</th><th>Answered</th><th>Correct</th><th>Incorrect</th><th>Not answered</th><th>Score</th></tr></thead>
<tbody>
@forelse(($performance['exams'] ?? []) as $exam)
<tr><td>{{ $exam['name'] }}</td><td>{{ $exam['date'] }}</td><td>{{ $exam['questions'] }}</td><td>{{ $exam['answered'] }}</td><td>{{ $exam['correct'] }}</td><td>{{ $exam['incorrect'] }}</td><td>{{ $exam['unanswered'] }}</td><td>{{ $exam['score'] === null ? '—' : $exam['score'].'%' }}</td></tr>
@empty<tr><td colspan="8">No completed exam attempts recorded for this week.</td></tr>@endforelse
</tbody>
</table>
@if(!empty($performance['retakes']))
<h3>Retakes excluded from primary scores and percentiles</h3>
<table><thead><tr><th>Exam</th><th>Date</th><th>Questions</th><th>Correct</th><th>Score</th></tr></thead><tbody>
@foreach($performance['retakes'] as $retake)
<tr><td>{{ $retake['name'] }}</td><td>{{ $retake['date'] }}</td><td>{{ $retake['questions'] }}</td><td>{{ $retake['correct'] }}</td><td>{{ $retake['score'] === null ? '—' : $retake['score'].'%' }}</td></tr>
@endforeach
</tbody></table>
@endif

<h2>4. Performance breakdown</h2>
@foreach(['course'=>'Course','chapter'=>'Chapter','topic'=>'Topic','subtopic'=>'Subtopic','bloom'=>'Bloom level','difficulty'=>'Difficulty'] as $key=>$label)
<h3>{{ $label }}</h3>
<table><thead><tr><th>Area</th><th>Total</th><th>Answered</th><th>Correct</th><th>Incorrect</th><th>Unanswered</th><th>Score</th><th>Change</th></tr></thead><tbody>
@forelse(data_get($performance, 'breakdown.'.$key, []) as $row)
<tr><td>{{ $row['label'] }}</td><td>{{ $row['total'] }}</td><td>{{ $row['answered'] }}</td><td>{{ $row['correct'] }}</td><td>{{ $row['incorrect'] }}</td><td>{{ $row['unanswered'] }}</td><td>{{ $row['score'] === null ? '—' : $row['score'].'%' }}</td><td>{{ $row['change_vs_previous'] }}</td></tr>
@empty<tr><td colspan="8">No tagged question data.</td></tr>@endforelse
</tbody></table>
@endforeach

<h2>5. Three weakest chapters</h2>
@forelse(($performance['weakest_chapters'] ?? []) as $chapter)
<p>{{ $chapter['label'] }} — {{ $chapter['score'] }}% across {{ $chapter['total'] }} questions.</p>
@empty<p>No chapter has at least five recorded questions this week.</p>@endforelse
<h3>Recommended next steps</h3>
@forelse($report->recommendations as $recommendation)
@php($action = data_get($recommendation->numbers_used, 'action', []))
<div class="question">
<strong>{{ data_get($recommendation->numbers_used, 'area_label', $recommendation->area_type) }}</strong>
<p>{{ data_get($recommendation->rule->message_templates, 'en', data_get($recommendation->rule->message_templates, 'am', $recommendation->rule->name)) }}</p>
@if(!empty($action['available']) && ($action['type'] ?? null) === 'short_note')
<p>Read published short note: {{ $action['title'] ?? 'Open short note' }}</p>
@elseif(!empty($action['available']) && ($action['type'] ?? null) === 'practice_set')
<p>Next practice: 15 questions · {{ $action['unseen_count'] ?? 0 }} unseen questions prioritized.</p>
@else
<p class="muted">No published action content is currently available for this area.</p>
@endif
</div>
@empty
<p>No active recommendation rule matched this week's data.</p>
@endforelse

<div class="page-break"></div>
<h2>Appendix: question-level results</h2>
@forelse($appendix as $row)
<div class="question">
<strong>{{ $row->exam_name }} · Question {{ $row->question_order }}</strong>
<p>{{ data_get($row->question_snapshot, 'question_text', 'Question text unavailable in historical snapshot.') }}</p>
<div class="tag">
Result: {{ $row->result }} · Time: {{ gmdate('i:s', (int)$row->time_spent_seconds) }}
· Course: {{ data_get($row->tags, 'course_id', '—') }}
· Chapter: {{ data_get($row->tags, 'chapter_id', '—') }}
· Topic: {{ data_get($row->tags, 'topic_id', '—') }}
· Bloom: {{ data_get($row->tags, 'bloom_level', '—') }}
· Difficulty: {{ data_get($row->tags, 'difficulty', '—') }}
</div>
</div>
@empty<p>No question-level snapshot data is available for this period.</p>@endforelse

<p class="muted">Generated {{ optional($report->generated_at)->timezone('Africa/Addis_Ababa')->format('d M Y H:i') }} · Ofijan Exams</p>
</body></html>
