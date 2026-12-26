@extends('layouts.public')
@section('title', 'Verify Email')
@section('content')
<div class="container py-5" style="max-width: 520px;">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4 text-center">
            <i class="bi bi-envelope-check display-4 text-primary mb-3"></i>
            <h2 class="h4 fw-bold">Verify Your Email Address</h2>
            <p class="text-muted small">Before accessing your company workspace, please check your email for a verification link.</p>
            @if (session('status'))
                <div class="alert alert-success small">{{ session('status') }}</div>
            @endif
            <form method="POST" action="{{ route('verification.send') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm">Resend Verification Email</button>
            </form>
            <form method="POST" action="{{ route('logout') }}" class="d-inline ms-2">
                @csrf
                <button type="submit" class="btn btn-outline-secondary btn-sm">Sign Out</button>
            </form>
        </div>
    </div>
</div>
@endsection
