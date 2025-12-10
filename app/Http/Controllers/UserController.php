<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function signupSubmit(Request $request){
        $data=$request->validate([
            'name'=> 'required|min:2',
            'email' => 'required|email|unique:users,email',
            'password'=> 'required|min:4|max:8',
        ],[
        'name.required' => 'Please enter your name.',
        'name.min' => 'Name must be at least 2 characters.',

        'email.required' => 'Email field is required.',
        'email.email' => 'Please enter a valid email address.',
        'email.unique' => 'This email is already registered.',

        'password.required' => 'Password is required.',
        'password.min' => 'Password must be at least 4 characters.',
        'password.max' => 'Password cannot be more than 8 characters.',
    
        ]);
        $data['password']=Hash::make($data['password']);
        User::create($data);
        $user_db=User::where('email',$data['email'])->first();
        if($user_db){
            session(['user_id'=>$user_db->id]);
            return redirect()->route('dashboard')->with('success','User Added SuccessFully');
        }
        else{
            return redirect()->route('signup')->with('error','User Not Addedd');
        }
    }
    public function index(){
        if(session()->has('user_id')){
            $user_id=session('user_id');
            $user=User::find($user_id);
            return view('dashboard',compact('user'));
        }
        else{
            return redirect()->route('login')->with('error', 'Please login first.');
        }
    }
    public function logout(){
        session()->flush();
        return redirect()->route('login')->with('success','Logged out successfully');
    }
    public function loginSubmit(Request $request){
        $request->validate([
            'email'=>'required|email',
            'password'=>'required',
        ],[
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Please enter your password.',
        ]);
        $email=$request->email;
        $password=$request->password;
        $user=User::where('email',$email)->first();
        if($user){
            if(Hash::check($password,$user->password)){
                session(['user_id'=>$user->id]);
                return redirect()->route('dashboard')->with('success', 'Login successful');
            }
            else{
                return redirect()->route('login')->with('error', 'Password is incorrect');
            }
        }
        else{
            return redirect()->route('login')->with('error', 'Email not found');
        }
    }
}
