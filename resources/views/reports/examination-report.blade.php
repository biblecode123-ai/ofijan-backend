<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invigilation Report</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10.5pt; color: #111827; margin: 28px; }
        h1 { font-size: 15pt; margin: 0 0 2px; }
        h2 { font-size: 11pt; margin: 18px 0 6px; padding-bottom: 3px; border-bottom: 1px solid #d1d5db; }
        .muted { color: #6b7280; font-size: 9pt; }
        table { width: 100%; border-collapse: collapse; margin-top: 4px; }
        th, td { text-align: left; padding: 5px 6px; border: 1px solid #e5e7eb; vertical-align: top; }
        th { background: #f3f4f6; font-weight: 600; width: 34%; }
        .grid td { width: 50%; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; background: #eef2ff; font-size: 9pt; }
        ul { margin: 4px 0 0 16px; padding: 0; }
        li { margin-bottom: 3px; }
    </style>
</head>
<body>
    <h1>Madda Walabu University — Invigilation Report</h1>
    <div class="muted">Generated {{ $generatedAt }} · Report #{{ $report['id'] }} · Revision {{ $report['revision_number'] }}</div>
    <div style="margin-top:8px"><span class="badge">Report status: {{ ucwords(str_replace('_', ' ', $report['status'])) }}</span>
        <span class="badge">Assignments: {{ $status['label'] }}</span></div>

    <h2>Examination</h2>
    <table>
        <tr><th>Examination title</th><td>{{ $report['exam']['exam_title'] }}</td></tr>
        @php($courseName = $report['exam']['course']['name'] ?? null)
        @php($courseCode = $report['exam']['course']['code'] ?? null)
        <tr><th>Course</th><td>{{ $courseName ?? '—' }}{{ $courseCode ? ' ('.$courseCode.')' : '' }}</td></tr>
        <tr><th>Date</th><td>{{ $report['exam']['exam_date'] ?? '—' }}</td></tr>
        <tr><th>Time</th><td>{{ $report['exam']['start_time'] ?? '—' }} – {{ $report['exam']['end_time'] ?? '—' }}</td></tr>
        <tr><th>Section</th><td>{{ $report['section']['title'] ?? '—' }}</td></tr>
        <tr><th>Invigilator</th><td>{{ $report['invigilator']['name'] }} ({{ $report['invigilator']['email'] }})</td></tr>
    </table>

    <h2>Student attendance</h2>
    <table class="grid">
        <tr><td><strong>Registered:</strong> {{ $report['attendance']['total_registered'] ?? '—' }}</td><td><strong>Present:</strong> {{ $report['attendance']['total_present'] ?? '—' }}</td></tr>
        <tr><td><strong>Absent:</strong> {{ $report['attendance']['total_absent'] ?? '—' }}</td><td><strong>Late:</strong> {{ $report['attendance']['total_late'] ?? '—' }}</td></tr>
    </table>
    @if (!empty($report['attendance']['notes']))
        <p>{{ $report['attendance']['notes'] }}</p>
    @endif

    <h2>Supervision</h2>
    <table>
        @foreach ([
            'started_on_schedule' => 'Started as scheduled',
            'finished_on_schedule' => 'Finished as scheduled',
            'had_interruptions' => 'Interruptions',
            'had_technical_problems' => 'Technical problems',
            'had_rule_violations' => 'Examination rule violations',
            'suspected_cheating' => 'Suspected cheating',
            'other_unusual_events' => 'Other unusual events',
        ] as $key => $label)
            @php($value = $report['supervision'][$key] ?? null)
            <tr><th>{{ $label }}</th><td>{{ $value === null ? '—' : ($value ? 'Yes' : 'No') }}</td></tr>
        @endforeach
    </table>

    @if (!empty($report['incidents']))
        <h2>Incidents ({{ count($report['incidents']) }})</h2>
        <table>
            <tr><th>Category</th><th>Student</th><th>When</th><th>Description</th><th>Action taken</th></tr>
            @foreach ($report['incidents'] as $incident)
                <tr>
                    <td>{{ ucwords(str_replace('_', ' ', $incident['category'])) }}</td>
                    <td>{{ $incident['student']['name'] ?? '—' }}</td>
                    <td>{{ $incident['occurred_at'] ?? '—' }}</td>
                    <td>{{ $incident['description'] }}</td>
                    <td>{{ $incident['action_taken'] ?? '—' }}</td>
                </tr>
            @endforeach
        </table>
        <p class="muted">Incidents are recorded as observations/allegations. They do not constitute a confirmed finding of misconduct.</p>
    @endif

    @if (!empty($report['additional_observations']))
        <h2>Additional observations</h2>
        <p>{{ $report['additional_observations'] }}</p>
    @endif

    <h2>Review</h2>
    <table>
        <tr><th>Submitted</th><td>{{ $report['submitted_at'] ?? '—' }}</td></tr>
        <tr><th>Reviewed by</th><td>{{ $report['reviewer'] ?? '—' }}</td></tr>
        <tr><th>Reviewed at</th><td>{{ $report['reviewed_at'] ?? '—' }}</td></tr>
        <tr><th>Review comments</th><td>{{ $report['review_comments'] ?? '—' }}</td></tr>
        <tr><th>Clarification request</th><td>{{ $report['clarification_request'] ?? '—' }}</td></tr>
    </table>

    @if (!empty($report['reviews']))
        <h2>Review history</h2>
        <ul>
            @foreach ($report['reviews'] as $review)
                <li>{{ $review['created_at'] }} — {{ $review['reviewer'] }} ({{ str_replace('_', ' ', $review['capacity']) }}) — {{ str_replace('_', ' ', $review['action']) }}@if($review['comments']): {{ $review['comments'] }}@endif</li>
            @endforeach
        </ul>
    @endif

    <p class="muted" style="margin-top:24px">Invigilator signature: ______________________________ &nbsp;&nbsp; Date: ______________</p>
    <p class="muted">Department Head signature: ______________________________ &nbsp;&nbsp; Date: ______________</p>
</body>
</html>
