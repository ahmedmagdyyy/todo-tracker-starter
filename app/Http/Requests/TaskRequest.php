<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize(){ return auth()->user()->can('tasks.create:any') || auth()->user()->can('tasks.create:own'); }
    public function rules(){ return [
        'name'=>['required','string','max:255'],
        'assigned_to'=>['nullable','exists:users,id'],
        'est_days'=>['required','integer','min:0'],
        'due_date'=>['nullable','date'],
        'status'=>['nullable','in:todo,in_progress,blocked,done'],
        'priority'=>['nullable','in:P1,P2,P3'],
        'completed_at'=>['nullable','date']
    ]; }
}
