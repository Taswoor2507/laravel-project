<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;


class RegisterController extends Controller
{
   public function show(){
     return view("register");
   }

   public function register(Request $request){
       $validated = $request->validate([
          'name'=>'required|string|max:40',
          'email'=>'required|email|unique:users,email',
          'password'=>'required|string|min:8|confirmed',
          'phone'=>'required|string|max:15'
       ],
       [
          'name.required'=>'Name is required',
          'email.required'=>'Email is required',
          'email.email'=>'Provide a valid email address',
          'email.unique'=>'This email is already registered',
          'password.required'=>'Password is required',
          'password.min'=>'Password must be at least 8 characters',
          'password.confirmed'=>'Password confirmation does not match',
          'phone.string'=>'Phone number must be a valid string',
          'phone.max'=>'Phone number cannot exceed 15 characters',
          'phone.required'=>'Phone number is required'
       ]);

       return redirect()->route('profile')->with('user', $validated);
   }


   public function profile(Request $request){
      $user  = $request->session()->get('user');
      if(!$user){
         return redirect()->route('register.show');
      }
      return view("profile" ,  ['user'=>$user]);
   } 
}
