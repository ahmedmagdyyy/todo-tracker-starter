<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(){
        $users = User::with('roles')->get(['id','name','email']);
        return inertia('Team/Index', ['users'=>$users]);
    }
    public function store(Request $r){
        $this->middleware('permission:team.manage');
        $data = $r->validate([
            'name'=>['required','string','max:255'],
            'email'=>['required','email','max:255','unique:users,email'],
            'password'=>['nullable','string','min:8'],
            'role'=>['required','string'],
        ]);
        $u = User::create([
            'name'=>$data['name'],
            'email'=>$data['email'],
            'password'=>bcrypt($data['password'] ?? 'ChangeMe!123'),
        ]);
        $u->assignRole($data['role']);
        return back();
    }
}
