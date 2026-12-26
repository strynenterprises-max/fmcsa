@extends('layouts.app')
@section('title', 'Company Settings')
@section('page_title', 'Company Settings')
@section('content')
<div class="card border-0 shadow-sm" style="max-width: 680px;">
    <div class="card-body">
        <form method="POST" action="{{ route('company.settings.update') }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label small">Company Name</label><input type="text" name="name" class="form-control form-control-sm" value="{{ old('name', $company->name) }}" required></div>
                <div class="col-md-6"><label class="form-label small">Company Email</label><input type="email" name="email" class="form-control form-control-sm" value="{{ old('email', $company->email) }}"></div>
                <div class="col-md-6"><label class="form-label small">Phone</label><input type="text" name="phone" class="form-control form-control-sm" value="{{ old('phone', $company->phone) }}"></div>
                <div class="col-md-6"><label class="form-label small">Country</label><input type="text" name="country" class="form-control form-control-sm" value="{{ old('country', $company->country) }}" required></div>
                <div class="col-md-6"><label class="form-label small">Website</label><input type="url" name="website" class="form-control form-control-sm" value="{{ old('website', $company->website) }}"></div>
                <div class="col-md-6"><label class="form-label small">Company Size</label><input type="text" name="company_size" class="form-control form-control-sm" value="{{ old('company_size', $company->company_size) }}"></div>
                <div class="col-12"><button type="submit" class="btn btn-primary btn-sm">Save Settings</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
