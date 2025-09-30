<x-app-layout>
    @section('page-title', 'SB Unit Details')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0 text-primary">{{ $sbUnit->unit_name_sinhala }}</h4>
                <small class="text-muted">{{ $sbUnit->unit_name_english }}</small>
            </div>
            <div>
                <a href="{{ route('sb-units.edit', $sbUnit) }}" class="btn btn-warning me-2">
                    <i class="fas fa-edit me-2"></i>සංස්කරණය
                </a>
                <a href="{{ route('sb-units.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>SB යුනිට් ලැයිස්තුවට
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid">
        <div class="row">
            <!-- Unit Information -->
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>යුනිට් තොරතුරු</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="info-item mb-3">
                                    <label class="fw-bold text-muted">යුනිට් එක අයත් පළාත:</label>
                                    <div class="fs-5">
                                        {{ $sbUnit->province }}
                                        @php
                                            $provinces = \App\Models\SBUnit::getProvinces();
                                            $sinhalaProvince = $provinces[$sbUnit->province] ?? '';
                                        @endphp
                                        @if($sinhalaProvince)
                                            <br><small class="text-muted">{{ $sinhalaProvince }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item mb-3">
                                    <label class="fw-bold text-muted">යුනිට් කෝඩ් එක:</label>
                                    <div>
                                        <span class="badge bg-secondary fs-6">{{ $sbUnit->unit_code }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item mb-3">
                                    <label class="fw-bold text-muted">යුනිට් එකේ නම සිංහලෙන්:</label>
                                    <div class="fs-5">{{ $sbUnit->unit_name_sinhala }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item mb-3">
                                    <label class="fw-bold text-muted">යුනිට් එකේ නම ඉංග්‍රීසියෙන්:</label>
                                    <div>{{ $sbUnit->unit_name_english }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item mb-3">
                                    <label class="fw-bold text-muted">යුනිට් එකේ දුරකථන අංකය:</label>
                                    <div>
                                        <a href="tel:{{ $sbUnit->unit_telephone }}" class="text-decoration-none">
                                            <i class="fas fa-phone me-1"></i>{{ $sbUnit->unit_telephone }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item mb-3">
                                    <label class="fw-bold text-muted">යුනිට් එකේ ඊමේල් ලිපිනය:</label>
                                    <div>
                                        <a href="mailto:{{ $sbUnit->unit_email }}" class="text-decoration-none">
                                            <i class="fas fa-envelope me-1"></i>{{ $sbUnit->unit_email }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Officer in Charge Information -->
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0"><i class="fas fa-user-tie me-2"></i>ස්ථානාධිපති තොරතුරු</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <div class="info-item mb-3">
                                    <label class="fw-bold text-muted">ස්ථානාධිපතිගේ නිලය හා නම:</label>
                                    <div class="fs-5">{{ $sbUnit->officer_in_charge_rank_name }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-item mb-3">
                                    <label class="fw-bold text-muted">ස්ථානාධිපතිගේ දුරකථන අංකය:</label>
                                    <div>
                                        <a href="tel:{{ $sbUnit->officer_in_charge_telephone }}" class="text-decoration-none">
                                            <i class="fas fa-phone me-1"></i>{{ $sbUnit->officer_in_charge_telephone }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Administrative Information -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0"><i class="fas fa-cogs me-2"></i>පරිපාලන තත්ත්වය</h6>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-sitemap fa-3x text-warning mb-2"></i>
                            <h5 class="mb-1">පළාත් ඕ අයිසි යටතේ ද?</h5>
                            @if($sbUnit->under_provincial_oic == 'ඔව්')
                                <span class="badge bg-success fs-6">ඔව්</span>
                                <p class="text-success mt-2 mb-0">මෙම යුනිට් එක පළාත් ඕ අයිසි යටතේ ක්‍රියා කරයි</p>
                            @else
                                <span class="badge bg-danger fs-6">නැත</span>
                                <p class="text-danger mt-2 mb-0">මෙම යුනිට් එක ස්වාධීනව ක්‍රියා කරයි</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Quick Contact Card -->
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="fas fa-phone me-2"></i>ඉක්මන් සම්බන්ධතා</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="tel:{{ $sbUnit->unit_telephone }}" class="btn btn-outline-primary">
                                <i class="fas fa-phone me-2"></i>යුනිට් වෙත ඇමතුම
                            </a>
                            <a href="tel:{{ $sbUnit->officer_in_charge_telephone }}" class="btn btn-outline-info">
                                <i class="fas fa-user-tie me-2"></i>ස්ථානාධිපතිවට ඇමතුම
                            </a>
                            <a href="mailto:{{ $sbUnit->unit_email }}" class="btn btn-outline-success">
                                <i class="fas fa-envelope me-2"></i>ඊමේල් යවන්න
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .info-item {
            border-left: 3px solid #007bff;
            padding-left: 15px;
        }

        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: 1px solid rgba(0, 0, 0, 0.125);
        }

        .card-header {
            font-weight: 600;
        }
    </style>
</x-app-layout>
