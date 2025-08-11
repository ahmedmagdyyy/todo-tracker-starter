<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function view(User $u, Project $p): bool {
        if ($u->can('projects.view:any')) return true;
        return $p->tasks()->where(function($q) use ($u){
            $q->where('assigned_to',$u->id)->orWhere('created_by',$u->id);
        })->exists();
    }
    public function create(User $u): bool { return $u->can('projects.create'); }
    public function update(User $u, Project $p): bool { return $u->can('projects.update:any'); }
}
