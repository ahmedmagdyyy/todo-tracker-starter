<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Inertia\Inertia;

class TimelineController extends Controller
{
    public function project(Project $project){
        $project->load('tasks');
        $items = $project->tasks->map(function($t){
            $start = $t->created_at->toDateString();
            $end = ($t->due_date?->toDateString()) ?? $t->created_at->addDays(max(1,$t->est_days))->toDateString();
            return [
                'id'=>$t->id,
                'label'=>$t->name,
                'start'=>$start,
                'end'=>$end,
                'color'=> null,
            ];
        });
        return Inertia::render('Projects/Timeline', ['project'=>$project->only(['id','name']),'items'=>$items]);
    }

    public function user(User $user){
        $tasks = $user->tasksAssigned()->with('project')->get();
        $items = $tasks->map(function($t){
            $start = $t->created_at->toDateString();
            $end = ($t->due_date?->toDateString()) ?? $t->created_at->addDays(max(1,$t->est_days))->toDateString();
            return [
                'id'=>$t->id,
                'label'=>$t->project->name.' — '.$t->name,
                'start'=>$start,
                'end'=>$end,
                'color'=> null,
            ];
        });
        return Inertia::render('Timeline/User', ['user'=>$user->only(['id','name']),'items'=>$items]);
    }
}
