@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="mb-2">Dashboard</h3>
        <p class="mb-0">Welcome, <b>{{ auth()->user()->name }}</b> ✅</p>
        <p class="text-muted mt-2 mb-0">Go to <a href="/products">Products</a></p>
    </div>
</div>
@endsection
