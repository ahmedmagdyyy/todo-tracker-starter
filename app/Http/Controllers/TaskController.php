<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Http\Requests\TaskRequest;

class TaskController extends Controller
{
    public function store(Project $project, TaskRequest $r){
        $this->authorize('create', Task::class);
        $task = $project->tasks()->create($r->validated()+['created_by'=>auth()->id()]);
        return back();
    }
    public function update(TaskRequest $r, Task $task){
        $this->authorize('update', $task);
        $task->update($r->validated());
        return back();
    }
}
