@extends('layouts.app')
@section('title' ,'Register')

@section('content')
 <h1> User Registration</h1>
  <form action="{{ route('register.store') }}" method="POST" class="">
      @csrf
      <x-input label="Name" name="name"/>
        <x-input label="Email" name="email" type="email"/>
        <x-input label="Phone" name="phone" type="text"/>
        <x-input label="Password" name="password" type="password"/>
        <x-input label="Confirm Password" name="password_confirmation" type="password"/>
        <x-button>Register</x-button>
  </form>
 @endsection