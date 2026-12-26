@extends('layouts.public')
@section('title', 'Features')
@section('content')
<div class="container py-5">
    <h1 class="h2 fw-bold mb-4">Platform Features</h1>
    <div class="row g-4">
        @foreach ([
            ['bi-search', 'USDOT & MC/MX Search', 'Resolve carrier records directly from FMCSA SAFER Company Snapshot with structured error handling and queue support.'],
            ['bi-layers', 'Complete Snapshot Collection', 'Captures company info, operating authority, 11 operation classifications, 29 cargo types, US & Canadian inspections, crashes, and safety ratings.'],
            ['bi-clock-history', 'Immutable Snapshot History', 'Refreshes create new timestamped snapshots with field-level diff tracking without overwriting historical records.'],
            ['bi-file-earmark-excel', 'Flexible XLSX & CSV Exports', 'Export single carriers, selected rows, or your entire filtered database with custom column selection.'],
            ['bi-buildings', 'Isolated Company Workspaces', 'Every tenant gets private carrier lists, internal notes, team permissions, and usage tracking.'],
            ['bi-shield-check', 'Enterprise Access Controls', 'Role-based permissions for Company Admins and Employees, plus centralized Super Admin oversight.'],
        ] as [$icon, $title, $desc])
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <i class="bi {{ $icon }} fs-3 text-primary mb-3 d-block"></i>
                        <h5 class="fw-bold">{{ $title }}</h5>
                        <p class="text-muted small mb-0">{{ $desc }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
