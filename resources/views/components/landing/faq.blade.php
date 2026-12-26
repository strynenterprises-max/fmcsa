<section id="faq" class="section-space bg-light-surface border-top border-bottom border-hairline gsap-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4 gsap-header">
                <div class="section-kicker mb-2">FAQ</div>
                <h2 class="editorial-h2 mb-3">Quick answers for dispatchers and brokers.</h2>
                <p class="text-muted-ink small mb-0" style="max-width: 34ch;">
                    Everything you need to know about carrier lookups, team access, and Excel exports.
                </p>
            </div>

            <div class="col-lg-8 gsap-card">
                @php
                    $faqs = [
                        [
                            'q' => 'What is the FMCSA SAFER database?',
                            'a' => 'SAFER is the official public system run by FMCSA that shows motor carrier safety, authority, fleet, and inspection records.',
                        ],
                        [
                            'q' => 'How do I look up a carrier?',
                            'a' => 'Pick USDOT or MC/MX in your workspace, type the number, and click Search. The platform pulls the available carrier snapshot for you.',
                        ],
                        [
                            'q' => 'Can I search using an MC number?',
                            'a' => 'Yes. You can search with an MC, MX, or USDOT number and view the matching carrier profile.',
                        ],
                        [
                            'q' => 'What carrier details does it collect?',
                            'a' => 'When published on SAFER, it collects legal name, DBA, address, phone, power units, drivers, authority status, cargo types, inspections, crashes, and safety rating.',
                        ],
                        [
                            'q' => 'Can I export carrier records to Excel?',
                            'a' => 'Yes. You can export one carrier, selected carriers, or your filtered carrier list to Excel (XLSX) or CSV.',
                        ],
                        [
                            'q' => 'Can multiple dispatchers use one account?',
                            'a' => 'Yes. Each company gets its own private workspace where admins can add dispatchers and control what each team member can do.',
                        ],
                        [
                            'q' => 'Does every carrier have all the same details?',
                            'a' => 'No. Some carriers do not have every field published on SAFER. Any missing detail is marked as unavailable instead of showing zero.',
                        ],
                        [
                            'q' => 'Can I update a carrier record later?',
                            'a' => 'Yes. You can refresh any saved carrier anytime within your plan limit. Previous snapshots stay saved so you can check what changed.',
                        ],
                    ];
                @endphp

                <div class="accordion bento-card p-0 overflow-hidden" id="faqAccordion">
                    @foreach ($faqs as $index => $item)
                        <div class="accordion-item border-0 {{ $index > 0 ? 'border-top border-hairline' : '' }}">
                            <h3 class="accordion-header">
                                <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }} fw-semibold text-ink bg-white shadow-none py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faqItem{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                                    {{ $item['q'] }}
                                </button>
                            </h3>
                            <div id="faqItem{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted-ink small pt-0 pb-3">
                                    {{ $item['a'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
