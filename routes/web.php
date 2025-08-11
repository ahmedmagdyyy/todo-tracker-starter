<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TimelineController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\ExportController;

Route::middleware(['auth','verified'])->group(function(){
    Route::get('/', [ProjectController::class,'index'])->name('dashboard');
    Route::resource('projects', ProjectController::class);
    Route::resource('projects.tasks', TaskController::class)->shallow();

    Route::get('/timeline/projects/{project}', [TimelineController::class,'project'])->name('timeline.project');
    Route::get('/timeline/users/{user}', [TimelineController::class,'user'])->name('timeline.user');

    Route::get('/team', [TeamController::class,'index'])->middleware('permission:team.manage');
    Route::post('/team', [TeamController::class,'store'])->middleware('permission:team.manage');

    Route::get('/exports/tasks', [ExportController::class,'allTasks'])->middleware('permission:exports.run');
    Route::get('/exports/user/{user}', [ExportController::class,'userTasks'])->middleware('permission:exports.run');

    Route::get('/exports/tasks.csv', [ExportController::class,'allTasksCsv'])->middleware('permission:exports.run');
    Route::get('/exports/project/{project}/summary.pdf', [ExportController::class,'projectPdf'])
        ->name('exports.project.pdf')->middleware('permission:exports.run');
});
