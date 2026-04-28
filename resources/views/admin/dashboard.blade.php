@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
    <div class="bg-white p-4 rounded shadow">
        <h1 class="text-xl font-bold">Admin Dashboard ✅</h1>
        <p class="text-gray-600 mt-2">Welcome, {{ auth()->user()->name }}.</p>
    </div>
@endsection
