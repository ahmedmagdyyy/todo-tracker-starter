<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\Project;
use App\Exports\TasksExport;
use App\Exports\UserTasksExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function allTasks(){ return Excel::download(new TasksExport, 'all_tasks.xlsx'); }
    public function userTasks(User $user){ return Excel::download(new UserTasksExport($user), $user->name.'_tasks.xlsx'); }

    public function allTasksCsv(){
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="all_tasks.csv"',
        ];
        $rows = Task::with(['project','assignee','creator'])->get();
        $callback = function() use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Project','Task','Assignee','Creator','Status','Priority','Est Days','Due Date','Completed At','Actual Days','Created At']);
            foreach($rows as $t){
                fputcsv($out, [
                    $t->project->name,
                    $t->name,
                    optional($t->assignee)->name,
                    $t->creator->name,
                    $t->status,
                    $t->priority,
                    $t->est_days,
                    optional($t->due_date)?->format('Y-m-d'),
                    optional($t->completed_at)?->format('Y-m-d H:i'),
                    $t->completed_at ? $t->created_at->diffInDays($t->completed_at) : null,
                    $t->created_at->format('Y-m-d H:i'),
                ]);
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }

    public function projectPdf(Project $project){
        $project->load(['tasks.assignee']);
        $stats = [
            'total' => $project->tasks->count(),
            'done' => $project->tasks->where('status','done')->count(),
            'in_progress' => $project->tasks->where('status','in_progress')->count(),
            'blocked' => $project->tasks->where('status','blocked')->count(),
            'todo' => $project->tasks->where('status','todo')->count(),
        ];
        $pdf = Pdf::loadView('exports.project_summary', compact('project','stats'))
                  ->setPaper('a4','portrait');
        return $pdf->download(Str::slug($project->name).'-summary.pdf');
    }
}
