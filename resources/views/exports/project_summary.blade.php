<!doctype html>
<html>
<head>
  <meta charset="utf-8"/>
  <style>
    body{ font-family: DejaVu Sans, sans-serif; font-size:12px; }
    .h1{ font-size:20px; font-weight:700; margin-bottom:6px; }
    .muted{ color:#666; }
    table{ width:100%; border-collapse: collapse; margin-top:12px; }
    th, td{ border:1px solid #ddd; padding:6px; }
    th{ background:#f5f5f5; text-align:left; }
    .bar{ height:8px; background:#e9ecef; border-radius:4px; overflow:hidden; }
    .fill{ height:8px; background:#22c55e; }
    .badge{ display:inline-block; padding:2px 6px; border-radius:999px; font-size:10px; }
    .P1{ background:#fee2e2; } .P2{ background:#fef3c7; } .P3{ background:#d1fae5; }
  </style>
</head>
<body>
  <div class="h1">{{ $project->name }}</div>
  <div class="muted">Due: {{ optional($project->due_date)->format('Y-m-d') ?? '—' }} | Est Days: {{ $project->est_days }}</div>

  @php
    $total = max(1, $stats['total']);
    $pct = intval(($stats['done']/$total)*100);
  @endphp

  <div style="margin-top:10px;">Progress: {{ $stats['done'] }}/{{ $stats['total'] }} ({{ $pct }}%)</div>
  <div class="bar"><div class="fill" style="width: {{ $pct }}%"></div></div>

  <table>
    <thead>
      <tr>
        <th>Task</th>
        <th>Assignee</th>
        <th>Priority</th>
        <th>Est Days</th>
        <th>Due</th>
        <th>Status</th>
        <th>Completed At</th>
      </tr>
    </thead>
    <tbody>
      @foreach($project->tasks as $t)
      <tr>
        <td>{{ $t->name }}</td>
        <td>{{ optional($t->assignee)->name }}</td>
        <td><span class="badge {{ $t->priority }}">{{ $t->priority }}</span></td>
        <td>{{ $t->est_days }}</td>
        <td>{{ optional($t->due_date)->format('Y-m-d') }}</td>
        <td>{{ $t->status }}</td>
        <td>{{ optional($t->completed_at)->format('Y-m-d H:i') }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
