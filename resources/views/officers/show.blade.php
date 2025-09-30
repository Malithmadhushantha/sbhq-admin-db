<x-app-layout>
    @section('page-title', 'Officer Profile - ' . $officer->name_with_initials_sinhala)

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0 text-primary">නිලධාරී පැතිකඩ</h4>
                <small class="text-muted">{{ $officer->policeRank->sinhala_rank }} {{ $officer->name_with_initials_sinhala }}</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('officers.edit', $officer) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-2"></i>සංස්කරණය කරන්න
                </a>
                <button onclick="window.print()" class="btn btn-success">
                    <i class="fas fa-print me-2"></i>මුද්‍රණය කරන්න
                </button>
                <a href="{{ route('officers.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>ලැයිස්තුවට යන්න
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid">
        <!-- CV Container for A4 Print -->
        <div class="cv-container" id="officer-cv">
            <!-- Header Section -->
            <div class="cv-header text-center mb-4">
                <div class="row align-items-center">
                    <div class="col-2">
                        <div class="officer-photo">
                            <i class="fas fa-user-circle fa-5x text-primary"></i>
                        </div>
                    </div>
                    <div class="col-8">
                        <h2 class="text-primary mb-1">{{ $officer->full_name_sinhala }}</h2>
                        <h4 class="text-secondary mb-2">{{ $officer->name_with_initials_sinhala }}</h4>
                        <h5 class="badge bg-primary fs-6 px-3 py-2">{{ $officer->policeRank->sinhala_rank }}</h5>
                        <p class="text-muted mb-0">{{ $officer->branch->branch_name_sinhala }}</p>
                    </div>
                    <div class="col-2 text-end">
                        <div class="officer-id">
                            <strong class="text-primary">නිල අංකය</strong><br>
                            <span class="fs-4 fw-bold">{{ $officer->office_number }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="cv-divider">

            <!-- Basic Information -->
            <div class="cv-section mb-4">
                <h5 class="cv-section-title"><i class="fas fa-user me-2"></i>මූලික තොරතුරු</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>සම්පූර්ණ නම:</label>
                            <span>{{ $officer->full_name_sinhala }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>මුලකුරු සමඟ නම:</label>
                            <span>{{ $officer->name_with_initials_sinhala }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>නිලය:</label>
                            <span class="badge bg-primary">{{ $officer->policeRank->sinhala_rank }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>අනුයුක්ත අංශය:</label>
                            <span>{{ $officer->branch->branch_name_sinhala }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service Information -->
            <div class="cv-section mb-4">
                <h5 class="cv-section-title"><i class="fas fa-briefcase me-2"></i>සේවා තොරතුරු</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>අනුයුක්ත ස්ථානය:</label>
                            <span>{{ $officer->attached_location }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>අනුයුක්ත රාජකාරිය:</label>
                            <span>{{ $officer->attached_duty }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>සේවයට එක්වූ දිනය:</label>
                            <span>{{ \Carbon\Carbon::parse($officer->service_joining_date)->format('Y-m-d') }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>පොලිස් හැඳුනුම්පත් අංකය:</label>
                            <span>{{ $officer->police_id_number }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>වත්මන් රාජකාරි තත්ත්වය:</label>
                            <span class="badge bg-{{ $officer->officer_status == 'රාජකාරි' ? 'success' : 'warning' }}">{{ $officer->officer_status }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>වත්මන් සේවයෙහි තත්ත්වය:</label>
                            <span class="badge bg-{{ $officer->officer_availability_status == 'රාජකාරි' ? 'success' : 'secondary' }}">{{ $officer->officer_availability_status }}</span>
                        </div>
                    </div>
                    @if($officer->special_bureau_attachment_date)
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>විශේෂ කාර්යාංශය වෙත අනුයුක්ත වූ දිනය:</label>
                            <span>{{ $officer->special_bureau_attachment_date->format('Y-m-d') }}</span>
                        </div>
                    </div>
                    @endif
                    @if($officer->special_bureau_hq_attachment_date)
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>විශේෂ කාර්යාංශ මූලස්ථානය වෙත අනුයුක්ත වූ දිනය:</label>
                            <span>{{ $officer->special_bureau_hq_attachment_date->format('Y-m-d') }}</span>
                        </div>
                    </div>
                    @endif
                    @if($officer->branch_attachment_date)
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>අංශය වෙත අනුයුක්ත වූ දිනය:</label>
                            <span>{{ $officer->branch_attachment_date->format('Y-m-d') }}</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Personal Information -->
            <div class="cv-section mb-4">
                <h5 class="cv-section-title"><i class="fas fa-id-card me-2"></i>පුද්ගලික තොරතුරු</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>උපන් දිනය:</label>
                            <span>{{ \Carbon\Carbon::parse($officer->date_of_birth)->format('Y-m-d') }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>ජාතික හැඳුනුම්පත් අංකය:</label>
                            <span>{{ $officer->national_id }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>විවාහක /අවිවාහක තත්ත්වය:</label>
                            <span>{{ $officer->marital_status }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>ජාතිය:</label>
                            <span>{{ $officer->ethnicity }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>ආගම:</label>
                            <span>{{ $officer->religion }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>රුධිර වර්ගය:</label>
                            <span class="badge bg-danger">{{ $officer->blood_type }}</span>
                        </div>
                    </div>
                    @if($officer->current_rank_date)
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>දැනට සිටින නිලයෙහි පිහිට වූ දිනය:</label>
                            <span>{{ $officer->current_rank_date->format('Y-m-d') }}</span>
                        </div>
                    </div>
                    @endif
                    @if($officer->service_confirmation_date && $officer->academic_status == 'සේවය ස්ථිරයි')
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>සේවය ස්ථිර වූ දිනය:</label>
                            <span>{{ $officer->service_confirmation_date->format('Y-m-d') }}</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Calculated Information - Auto-Updated Daily -->
            <div class="cv-section mb-4">
                <h5 class="cv-section-title"><i class="fas fa-calculator me-2"></i>ගණනය කරන ලද තොරතුරු <small class="text-muted">(ස්වයංක්‍රීයව යාවත්කාලීන කරනු ලැබේ)</small></h5>
                <div class="row g-3">
                    <!-- Officer's Age -->
                    @if($officer->age)
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>නිලධාරියාගේ වයස:</label>
                            <span class="text-primary fw-bold">{{ $officer->age }}</span>
                        </div>
                    </div>
                    @endif

                    <!-- Retirement Date -->
                    @if($officer->retirement_date)
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>විශ්‍රාම යාමට නියමිත දිනය:</label>
                            <span class="text-danger fw-bold">{{ $officer->retirement_date }}</span>
                        </div>
                    </div>
                    @endif

                    <!-- Service Period -->
                    @if($officer->service_period)
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>නිලධාරියාගේ සම්පූර්ණ සේවා කාලය:</label>
                            <span class="text-success fw-bold">{{ $officer->service_period }}</span>
                        </div>
                    </div>
                    @endif

                    <!-- Special Bureau Service Period -->
                    @if($officer->special_bureau_service_period)
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>විශේෂ කාර්යාංශයෙහි සේවා කාලය:</label>
                            <span class="text-info fw-bold">{{ $officer->special_bureau_service_period }}</span>
                        </div>
                    </div>
                    @endif

                    <!-- Special Bureau HQ Service Period -->
                    @if($officer->special_bureau_hq_service_period)
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>විශේෂ කාර්යාංශ මූලස්ථානයෙහි සේවා කාලය:</label>
                            <span class="text-info fw-bold">{{ $officer->special_bureau_hq_service_period }}</span>
                        </div>
                    </div>
                    @endif

                    <!-- Branch Service Period -->
                    @if($officer->branch_service_period)
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>අනුයුක්ත අංශයෙහි සේවා කාලය:</label>
                            <span class="text-warning fw-bold">{{ $officer->branch_service_period }}</span>
                        </div>
                    </div>
                    @endif

                    <!-- Current Rank Service Period -->
                    @if($officer->current_rank_service_period)
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>දැනට සිටින නිලයෙහි සේවා කාලය:</label>
                            <span class="text-secondary fw-bold">{{ $officer->current_rank_service_period }}</span>
                        </div>
                    </div>
                    @endif

                    <!-- Service Confirmation Period -->
                    @if($officer->service_confirmation_period && $officer->academic_status == 'සේවය ස්ථිරයි')
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>සේවය ස්ථිර වූ දින සිට වත්මන් දිනට කාලය:</label>
                            <span class="text-dark fw-bold">{{ $officer->service_confirmation_period }}</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Contact Information -->
            <div class="cv-section mb-4">
                <h5 class="cv-section-title"><i class="fas fa-phone me-2"></i>සම්බන්ධතා තොරතුරු</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>ජංගම දුරකථන අංකය:</label>
                            <span>{{ $officer->mobile_number }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>WhatsApp දුරකථන අංකය:</label>
                            <span>{{ $officer->whatsapp_number }}</span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="info-item">
                            <label>ඊමේල් ලිපිනය:</label>
                            <span>{{ $officer->email_address }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Address Information -->
            <div class="cv-section mb-4">
                <h5 class="cv-section-title"><i class="fas fa-home me-2"></i>ලිපින තොරතුරු</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>ස්ථිර ලිපිනය:</label>
                            <div class="address-box">{{ $officer->permanent_address }}</div>
                            <small class="text-muted">පොලිස් වසම: {{ $officer->permanent_address_police_division }}</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>තාවකාලික ලිපිනය:</label>
                            <div class="address-box">{{ $officer->temporary_address }}</div>
                            <small class="text-muted">පොලිස් වසම: {{ $officer->temporary_address_police_division }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Duty Reporting Information -->
            <div class="cv-section mb-4">
                <h5 class="cv-section-title"><i class="fas fa-map-marker-alt me-2"></i>රාජකාරි වාර්තා කිරීම පිළිබඳ තොරතුරු</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>රාජකාරි වාර්තා කිරීම සඳහා පැමිණෙන ස්ථානය:</label>
                            <span>{{ $officer->duty_reporting_from }}</span>
                        </div>
                    </div>
                    @if($officer->barracks_id && $officer->barracks)
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>භට නිවාසය:</label>
                            <span class="badge bg-info">{{ $officer->barracks->barracks_name_sinhala }}</span>
                        </div>
                    </div>
                    @endif
                    @if($officer->quarters_id && $officer->quarters)
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>නිල නිවාසය:</label>
                            <span class="badge bg-info">{{ $officer->quarters->quarters_name_sinhala }}</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Additional Information -->
            <div class="cv-section mb-4">
                <h5 class="cv-section-title"><i class="fas fa-clipboard-list me-2"></i>අමතර තොරතුරු</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>සේවය ආධුනික/ස්ථිර තත්ත්වය:</label>
                            <span>{{ $officer->academic_status }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>රාජකාරියේ තත්ත්වය:</label>
                            <span>{{ $officer->duty_status }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>වැන්දඹු අනත්දරු අංකය:</label>
                            <span>{{ $officer->widow_orphan_number ?? 'නොමැත' }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label>වෙනත් රාජකාරි සඳහා ලබා ගත හැකි බව:</label>
                            <span class="badge bg-{{ $officer->availability_for_other_duty == 'පුළුවන්' ? 'success' : 'secondary' }}">{{ $officer->availability_for_other_duty }}</span>
                        </div>
                    </div>
                    @if($officer->other_notes)
                    <div class="col-md-12">
                        <div class="info-item">
                            <label>වෙනත් කරුණු:</label>
                            <div class="notes-box">{{ $officer->other_notes }}</div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Footer -->
            <div class="cv-footer text-center mt-5">
                <hr>
                <small class="text-muted">
                    This document was generated on {{ now()->format('Y-m-d H:i:s') }}<br>
                    Police Special Branch Headquarters - Administration Branch - Officer Management System
                </small>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .cv-container {
            max-width: 210mm;
            margin: 0 auto;
            background: white;
            padding: 20mm;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        .cv-header {
            border-bottom: 3px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .cv-divider {
            border: none;
            height: 2px;
            background: linear-gradient(to right, #007bff, transparent);
            margin: 20px 0;
        }

        .cv-section {
            margin-bottom: 25px;
        }

        .cv-section-title {
            color: #007bff;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 8px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .info-item {
            margin-bottom: 10px;
        }

        .info-item label {
            font-weight: 600;
            color: #495057;
            display: block;
            margin-bottom: 3px;
            font-size: 0.9rem;
        }

        .info-item span {
            display: block;
            color: #212529;
            font-size: 0.95rem;
        }

        .address-box, .notes-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 8px 12px;
            margin-top: 5px;
            line-height: 1.4;
        }

        .officer-photo {
            text-align: center;
            margin-bottom: 10px;
        }

        .officer-id {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
        }

        @media print {
            body * {
                visibility: hidden;
            }

            #officer-cv, #officer-cv * {
                visibility: visible;
            }

            #officer-cv {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                padding: 15mm;
                box-shadow: none;
            }

            .cv-container {
                max-width: none;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }

            .btn, .card-header, .breadcrumb {
                display: none !important;
            }

            @page {
                size: A4;
                margin: 15mm;
            }
        }

        @media screen and (max-width: 768px) {
            .cv-container {
                padding: 15px;
                margin: 15px;
            }

            .cv-header .row {
                text-align: center;
            }

            .cv-header .col-2,
            .cv-header .col-8,
            .cv-header .col-2 {
                flex: 0 0 100%;
                max-width: 100%;
                margin-bottom: 15px;
            }
        }
    </style>
    @endpush
</x-app-layout>
