<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id','name','est_days','due_date','status','priority','assigned_to','created_by','completed_at'
    ];

    protected $casts = ['due_date'=>'date','completed_at'=>'datetime'];

    public function project(){ return $this->belongsTo(Project::class); }
    public function assignee(){ return $this->belongsTo(User::class, 'assigned_to'); }
    public function creator(){ return $this->belongsTo(User::class, 'created_by'); }
}
