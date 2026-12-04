@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 class="h3 mb-3">Dashboard</h1>
    <p>Bienvenido, {{ auth()->user()->name }}.</p>
@endsection