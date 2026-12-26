<section id="features" class="section-pad bg-section border-top border-bottom border-subtle">
    <div class="container">
        <div class="mb-5 reveal-item" style="max-width: 620px;">
            <div class="text-uppercase small fw-semibold text-accent mb-2">Value Proposition</div>
            <h2 class="h2 fw-bold mb-2">The Information You Need. In One Workflow.</h2>
            <p class="text-slate mb-0">Standardize how your organization collects, reviews, and exports motor carrier records.</p>
        </div>

        <div class="row g-4">
            @foreach ([
                ['fa-magnifying-glass', 'Carrier Search', 'Search by MC/MX or USDOT number with structured validation and request tracking.'],
                ['fa-id-card', 'Structured Carrier Profiles', 'Access organized company, operating authority, and fleet classification information.'],
                ['fa-shield-halved', 'Safety & Inspection Data', 'Review available US and Canadian inspection, crash, and safety rating records.'],
                ['fa-file-excel', 'Excel Export', 'Save and export carrier information to XLSX or CSV for your downstream workflows.'],
            ] as [$icon, $title, $desc])
                <div class="col-md-6 col-lg-3 reveal-item">
                    <div class="h-100 p-4 enterprise-card">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-2 mb-3" style="width: 42px; height: 42px; background-color: #EEF2F6; color: var(--color-primary);">
                            <i class="fa-solid {{ $icon }}"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">{{ $title }}</h3>
                        <p class="text-slate small mb-0">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
