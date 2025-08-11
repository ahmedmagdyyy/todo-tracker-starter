<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = ['name','est_days','due_date','owner_id','created_by'];

    public function tasks(){ return $this->hasMany(Task::class); }
    public function owner(){ return $this->belongsTo(User::class, 'owner_id'); }
    public function creator(){ return $this->belongsTo(User::class, 'created_by'); }
}
