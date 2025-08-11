<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function view(User $u, Task $t): bool {
        if ($u->can('tasks.view:any')) return true;
        return $t->assigned_to === $u->id || $t->created_by === $u->id;
    }
    public function update(User $u, Task $t): bool {
        if ($u->can('tasks.update:any')) return true;
        return $t->assigned_to === $u->id || $t->created_by === $u->id;
    }
    public function create(User $u): bool {
        return $u->can('tasks.create:any') || $u->can('tasks.create:own');
    }
}
