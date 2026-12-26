@extends('layouts.public')
@section('title', $title)
@section('content')
<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 560px;">
        <div class="card-body p-4 text-center">
            <i class="bi bi-shield-exclamation display-4 text-danger mb-3"></i>
            <h2 class="h4 fw-bold">{{ $title }}</h2>
            <p class="text-muted">{{ $message }}</p>
            <p class="small text-secondary mb-4">Company: <strong>{{ $company->name }}</strong></p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-secondary btn-sm">Sign Out</button>
            </form>
        </div>
    </div>
</div>
@endsection
