<x-app-layout>
    @section('page-title', 'Branch Details')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0 text-primary">{{ $branch->branch_name_sinhala }}</h4>
                <small class="text-muted">{{ $branch->branch_name }}</small>
            </div>
            <div>
                <a href="{{ route('branches.edit', $branch) }}" class="btn btn-warning me-2">
                    <i class="fas fa-edit me-2"></i>සංස්කරණය
                </a>
                <a href="{{ route('branches.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>අංශ ලැයිස්තුවට
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid">
        <div class="row">
            <!-- Branch Information -->
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="fas fa-building me-2"></i>අංශයේ තොරතුරු</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="info-item mb-3">
                                    <label class="fw-bold text-muted">අංශයේ නම සිංහලෙන්:</label>
                                    <div class="fs-5">{{ $branch->branch_name_sinhala }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item mb-3">
                                    <label class="fw-bold text-muted">අංශයේ නම ඉංග්‍රීසියෙන්:</label>
                                    <div class="fs-5">{{ $branch->branch_name }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item mb-3">
                                    <label class="fw-bold text-muted">අංශය පිහිටි ස්ථානය සිංහලෙන්:</label>
                                    <div>{{ $branch->branch_location_sinhala ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item mb-3">
                                    <label class="fw-bold text-muted">අංශය පිහිටි ස්ථානය ඉංග්‍රීසියෙන්:</label>
                                    <div>{{ $branch->branch_location_english ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-item mb-3">
                                    <label class="fw-bold text-muted">අංශයේ කෙටි කේතය:</label>
                                    <div>
                                        @if($branch->branch_code)
                                            <span class="badge bg-secondary fs-6">{{ $branch->branch_code }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-item mb-3">
                                    <label class="fw-bold text-muted">අංශයේ ඉමේල් ලිපිනය:</label>
                                    <div>
                                        @if($branch->branch_email)
                                            <a href="mailto:{{ $branch->branch_email }}" class="text-decoration-none">
                                                <i class="fas fa-envelope me-1"></i>{{ $branch->branch_email }}
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-item mb-3">
                                    <label class="fw-bold text-muted">අංශයේ දුරකථන අංකය:</label>
                                    <div>
                                        @if($branch->branch_telephone)
                                            <a href="tel:{{ $branch->branch_telephone }}" class="text-decoration-none">
                                                <i class="fas fa-phone me-1"></i>{{ $branch->branch_telephone }}
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>සංඛ්‍යාලේඛන</h6>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-users fa-3x text-info mb-2"></i>
                            <h3 class="mb-1">{{ $branch->officers->count() }}</h3>
                            <p class="text-muted mb-0">අනුයුක්ත නිලධාරින්</p>
                        </div>
                        @if($branch->officers->count() > 0)
                            <div class="mt-3">
                                <a href="#officers-list" class="btn btn-info btn-sm">
                                    <i class="fas fa-list me-1"></i>නිලධාරින් බලන්න
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Officers List -->
        @if($branch->officers->count() > 0)
            <div class="card" id="officers-list">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fas fa-users me-2"></i>අනුයුක්ත නිලධාරින්</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>නිලය</th>
                                    <th>නම සමඟ මුලකුරු</th>
                                    <th>කාර්යාල අංකය</th>
                                    <th>අනුයුක්ත රාජකාරිය</th>
                                    <th>ජංගම අංකය</th>
                                    <th class="text-center">ක්‍රියාමාර්ග</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($branch->officers as $officer)
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary">{{ $officer->policeRank->sinhala_rank }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $officer->name_with_initials_sinhala }}</strong>
                                        </td>
                                        <td>{{ $officer->office_number }}</td>
                                        <td>{{ $officer->attached_duty }}</td>
                                        <td>
                                            <a href="tel:{{ $officer->mobile_number }}" class="text-decoration-none">
                                                <i class="fas fa-phone me-1"></i>{{ $officer->mobile_number }}
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('officers.show', $officer) }}"
                                               class="btn btn-sm btn-outline-primary" title="නිලධාරියාගේ විස්තර">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @else
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">මෙම අංශයට නිලධාරින් අනුයුක්ත වී නොමැත</h5>
                    <p class="text-muted">නිලධාරින් එකතු කිරීමට නිලධාරී කළමනාකරණ පිටුවට යන්න.</p>
                    <a href="{{ route('officers.index') }}" class="btn btn-primary">
                        <i class="fas fa-users me-2"></i>නිලධාරී කළමනාකරණය
                    </a>
                </div>
            </div>
        @endif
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

        .table th {
            font-weight: 600;
            border-top: none;
        }
    </style>
</x-app-layout>
