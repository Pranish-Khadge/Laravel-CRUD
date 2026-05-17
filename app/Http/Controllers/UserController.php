<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
     public function register(Request $request){

        $incomingFields = $request->validate([            
            'name' => ['required',  Rule::unique('users', 'name')],
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'password' => ['required']
        ]);

        $incomingFields['password'] = bcrypt($incomingFields['password']); 
        $user = User::create($incomingFields); 
        Auth::login($user);

        return redirect('/'); 
    } 

    public function login(Request $request){

        $incommingFields = $request->validate([
            'loginname'=> 'required',
            'loginpassword'=>'required'
        ]);

        if(Auth::attempt(['name'=>$incommingFields['loginname'], 'password'=>$incommingFields['loginpassword']])){
            $request->session()->regenerate();
        }
        return redirect('/');
    }

    public function logout(){
        Auth::logout();
        return redirect('/');  
    }
}
