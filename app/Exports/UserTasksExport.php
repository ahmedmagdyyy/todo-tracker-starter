<?php

namespace App\Exports;

use App\Models\Task;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UserTasksExport implements FromCollection, WithHeadings
{
    public function __construct(public User $user){}

    public function collection(){
        return Task::with(['project','assignee','creator'])
            ->where('assigned_to',$this->user->id)
            ->get()->map(function($t){
                return [
                    'project' => $t->project->name,
                    'task' => $t->name,
                    'assignee' => optional($t->assignee)->name,
                    'creator' => $t->creator->name,
                    'status' => $t->status,
                    'priority' => $t->priority,
                    'est_days' => $t->est_days,
                    'due_date' => optional($t->due_date)?->format('Y-m-d'),
                    'completed_at' => optional($t->completed_at)?->format('Y-m-d H:i'),
                    'actual_days' => $t->completed_at ? $t->created_at->diffInDays($t->completed_at) : null,
                    'created_at' => $t->created_at->format('Y-m-d H:i'),
                ];
            });
    }
    public function headings(): array {
        return ['Project','Task','Assignee','Creator','Status','Priority','Est Days','Due Date','Completed At','Actual Days','Created At'];
    }
}
