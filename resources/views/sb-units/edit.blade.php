<x-app-layout>
    @section('page-title', 'Edit SB Unit')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0 text-primary">SB යුනිට් සංස්කරණය</h4>
                <small class="text-muted">Edit SB Unit: {{ $sbUnit->unit_name_sinhala }}</small>
            </div>
            <div>
                <a href="{{ route('sb-units.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>SB යුනිට් ලැයිස්තුවට
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">
                <h6>කරුණාකර පහත දෝෂ නිවැරදි කරන්න:</h6>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('sb-units.update', $sbUnit) }}" method="POST" class="needs-validation" novalidate>
            @csrf
            @method('PUT')

            <!-- Basic Information Card -->
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0"><i class="fas fa-edit me-2"></i>SB යුනිට් තොරතුරු සංස්කරණය</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Province -->
                        <div class="col-md-6">
                            <label for="province" class="form-label">යුනිට් එක අයත් පළාත <span class="text-danger">*</span></label>
                            <select class="form-select" id="province" name="province" required>
                                <option value="">පළාත තෝරන්න</option>
                                @foreach($provinces as $provinceEn => $provinceSi)
                                    <option value="{{ $provinceEn }}" {{ (old('province') ?? $sbUnit->province) == $provinceEn ? 'selected' : '' }}>
                                        {{ $provinceEn }} - {{ $provinceSi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Unit Code -->
                        <div class="col-md-6">
                            <label for="unit_code" class="form-label">යුනිට් කෝඩ් එක <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="unit_code" name="unit_code"
                                   value="{{ old('unit_code', $sbUnit->unit_code) }}"
                                   placeholder="U-01" required>
                        </div>

                        <!-- Unit Name Sinhala -->
                        <div class="col-md-6">
                            <label for="unit_name_sinhala" class="form-label">යුනිට් එකේ නම සිංහලෙන් <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="unit_name_sinhala" name="unit_name_sinhala"
                                   value="{{ old('unit_name_sinhala', $sbUnit->unit_name_sinhala) }}"
                                   placeholder="කොළඹ මධ්‍යම ඒකකය" required>
                        </div>

                        <!-- Unit Name English -->
                        <div class="col-md-6">
                            <label for="unit_name_english" class="form-label">යුනිට් එකේ නම ඉංග්‍රීසියෙන් <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="unit_name_english" name="unit_name_english"
                                   value="{{ old('unit_name_english', $sbUnit->unit_name_english) }}"
                                   placeholder="Colombo Central Unit" required>
                        </div>

                        <!-- Unit Telephone -->
                        <div class="col-md-6">
                            <label for="unit_telephone" class="form-label">යුනිට් එකේ දුරකථන අංකය <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="unit_telephone" name="unit_telephone"
                                   value="{{ old('unit_telephone', $sbUnit->unit_telephone) }}"
                                   placeholder="0112345678" required>
                        </div>

                        <!-- Unit Email -->
                        <div class="col-md-6">
                            <label for="unit_email" class="form-label">යුනිට් එකේ ඊමේල් ලිපිනය <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="unit_email" name="unit_email"
                                   value="{{ old('unit_email', $sbUnit->unit_email) }}"
                                   placeholder="sb.colomboc@police.gov.lk" required>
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
                        <!-- Officer in Charge Rank and Name -->
                        <div class="col-md-6">
                            <label for="officer_in_charge_rank_name" class="form-label">ස්ථානාධිපතිගේ නිලය හා නම <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="officer_in_charge_rank_name" name="officer_in_charge_rank_name"
                                   value="{{ old('officer_in_charge_rank_name', $sbUnit->officer_in_charge_rank_name) }}"
                                   placeholder="පොලිස් පරීක්ෂක ජේ.ඒ.සමන්ත කුමාර" required>
                        </div>

                        <!-- Officer in Charge Telephone -->
                        <div class="col-md-6">
                            <label for="officer_in_charge_telephone" class="form-label">ස්ථානාධිපතිගේ දුරකථන අංකය <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="officer_in_charge_telephone" name="officer_in_charge_telephone"
                                   value="{{ old('officer_in_charge_telephone', $sbUnit->officer_in_charge_telephone) }}"
                                   placeholder="0771234567" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Administrative Information -->
            <div class="card mb-4">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0"><i class="fas fa-cogs me-2"></i>පරිපාලන තොරතුරු</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Under Provincial OIC -->
                        <div class="col-md-12">
                            <label for="under_provincial_oic" class="form-label">යුනිට් එක පළාත් ඕ අයිසි යටතේ ද <span class="text-danger">*</span></label>
                            <select class="form-select" id="under_provincial_oic" name="under_provincial_oic" required>
                                <option value="">තෝරන්න</option>
                                <option value="ඔව්" {{ (old('under_provincial_oic') ?? $sbUnit->under_provincial_oic) == 'ඔව්' ? 'selected' : '' }}>ඔව්</option>
                                <option value="නැත" {{ (old('under_provincial_oic') ?? $sbUnit->under_provincial_oic) == 'නැත' ? 'selected' : '' }}>නැත</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-between">
                <a href="{{ route('sb-units.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>අවලංගු කරන්න
                </a>
                <button type="submit" class="btn btn-warning text-dark">
                    <i class="fas fa-save me-2"></i>වෙනස්කම් සුරකින්න
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
