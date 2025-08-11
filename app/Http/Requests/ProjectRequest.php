<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    public function authorize(){ return auth()->user()->can('projects.create'); }
    public function rules(){ return [
        'name'=>['required','string','max:255'],
        'est_days'=>['required','integer','min:0'],
        'due_date'=>['nullable','date']
    ]; }
}
