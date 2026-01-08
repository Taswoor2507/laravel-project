@extends('layouts.app')
@section('title' ,  "Profile")
@section('content')
   <h1 class="text-2xl font-bold mb-4">User Profile</h1>
    <ul class="space-y-2">
        <li>
            <strong>Name :</strong> {{ $user['name'] }}  
        </li>
        <li>
            <strong>Email :</strong> {{ $user['email']}}  
        </li>
        <li>
            <strong>Phone :</strong> {{ $user['phone'] }}  
        </li>
        <li>
            <strong>Password:</strong> {{ $user['password'] }}  
        </li>
    </ul>
@endsection