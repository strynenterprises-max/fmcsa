@extends('layouts.app')
@section('title', 'User Profile')
@section('page_title', 'My Profile')
@section('content')
<div class="card border-0 shadow-sm" style="max-width: 560px;">
    <div class="card-body">
        <form method="POST" action="{{ route('company.profile.update') }}">
            @csrf @method('PUT')
            <div class="mb-3"><label class="form-label small">Full Name</label><input type="text" name="name" class="form-control form-control-sm" value="{{ old('name', $user->name) }}" required></div>
            <div class="mb-3"><label class="form-label small">Email</label><input type="email" class="form-control form-control-sm" value="{{ $user->email }}" disabled></div>
            <div class="mb-3"><label class="form-label small">Phone</label><input type="text" name="phone" class="form-control form-control-sm" value="{{ old('phone', $user->phone) }}"></div>
            <div class="mb-3"><label class="form-label small">New Password (leave blank to keep current)</label><input type="password" name="password" class="form-control form-control-sm"></div>
            <div class="mb-3"><label class="form-label small">Confirm New Password</label><input type="password" name="password_confirmation" class="form-control form-control-sm"></div>
            <button type="submit" class="btn btn-primary btn-sm">Update Profile</button>
        </form>
    </div>
</div>
@endsection
