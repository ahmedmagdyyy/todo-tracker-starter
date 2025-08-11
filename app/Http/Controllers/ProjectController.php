<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Http\Requests\ProjectRequest;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function index(){
        $user = auth()->user();
        $q = Project::withCount(['tasks as done_tasks_count'=>fn($q)=>$q->where('status','done')])
            ->withCount('tasks');
        if (!$user->can('projects.view:any')) {
            $q->whereHas('tasks', fn($t)=>$t->where('assigned_to',$user->id)->orWhere('created_by',$user->id));
        }
        $projects = $q->latest()->paginate(12);
        return Inertia::render('Projects/Index', compact('projects'));
    }

    public function show(Project $project){
        $this->authorize('view', $project);
        $project->load(['tasks.assignee','tasks.creator']);
        return Inertia::render('Projects/Show', [
            'project'=>$project,
            'tasks'=>$project->tasks->map(fn($t)=>[
                'id'=>$t->id,'name'=>$t->name,'est_days'=>$t->est_days,'due_date'=>optional($t->due_date)?->format('Y-m-d'),
                'status'=>$t->status,'priority'=>$t->priority,
                'assignee'=> $t->assignee?->only(['id','name']),
            ]),
        ]);
    }

    public function store(ProjectRequest $r){
        $this->authorize('create', Project::class);
        $p = Project::create($r->validated()+['created_by'=>auth()->id()]);
        return redirect()->route('projects.show',$p->id);
    }
}
