<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        $users = User::all();

        return view('users.index', compact('users'));
    }

    public function create(){
        return view('users.create');
    }
    public function store(Request $request){
        $request->validate([
            'name' =>'required|min:3|max:200',
            'email' =>'required|email',
            'password' =>'required|min:8|max:100',

        ]);

        User::create([
            'name' =>$request->name,
            'password' =>bcrypt($request->password),
            'email'=>$request->email
        ]);

        return redirect()->route('users.index')->with('success','Usuario creado correctamente.');
    }


    public function delete($userId){
        $user = User::find($userId);

        if(!$user){
            return response()->json(['mensaje'=>'Usuario no encontrado']);
            
        }else{
            $user->delete($user);
            return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente.');
        }
    }
}
