<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\Rule;
class UserController extends Controller
{
    public function login(Request $request){
        $inputtedData = $request->validate([
            'loginname'=>'required',
            'loginpassord'=>'required'
        ]);

        if(auth()->attempt(['name'=> $inputtedData['loginname'] , 'password'=> $inputtedData['loginpassword']])){
           $request->session()->regenerate(); 
        }
        redirect('/');
    }
    
    public function logout(){
        auth()->logout();
        return redirect('/');
    }

    public function register(Request $request){
        $inputtedData = $request->validate([
            'name'=>['required', Rule::unique('users','name')],
            'email'=>['required', Rule::unique('users', 'email')],
            'password'=>['required','min:8']
        ]);
        
        $inputtedData['password'] = bcrypt($inputtedData['password']);
         $user = User::create($inputtedData);

         auth()->login($user);
        return redirect('/');
    } 
}
