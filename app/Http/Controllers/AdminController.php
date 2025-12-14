<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function AdminPanel(){

        return view ("Templates.register");
    }
    public function login(){
       
        return view("Templates.login");
    }
    public function store(Request $request){
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6',
        ]);
       User::create([
        'name'=>$request->name,
        'email'=>$request->email,
        'password'=>Hash::make($request->password),
       ]); 
       return redirect()->route('login')->with ('register','User registered successfully!!!');


    }

    public function loginin(Request $request){

    $login= $request->validate([
        
            'email'=>'required|email',
            'password'=>'required|min:6',
        ]);
        if (Auth::attempt($login)){
            return redirect()->route('dashboard')->with ('user-login',' User logged successfully!!!');
       
;
        }
       
         if (Auth::guard('employees')->attempt($login)){
            return redirect()->route('emp.dashboard')->with ('employee-login','Employee logged successfully!!!');
       
;
        }
         
            return back()->withErrors(['email'=>'invalid credentials']);
        
    }
    public function dashboard(){
        return view('welcome');
    }
   public function logout()
{
    if (Auth::guard('employees')->check()) {
        Auth::guard('employees')->logout();
        return redirect()->route('login');
    }

    Auth::logout();
    return redirect()->route('login');
}

}

