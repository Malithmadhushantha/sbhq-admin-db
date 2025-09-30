<x-app-layout>
    @section('page-title', 'Add New SB Unit')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0 text-primary">නව SB යුනිට් එකක් එකතු කරන්න</h4>
                <small class="text-muted">Add New SB Unit</small>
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

        <form action="{{ route('sb-units.store') }}" method="POST" class="needs-validation" novalidate>
            @csrf

            <!-- Basic Information Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>SB යුනිට් මූලික තොරතුරු</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Province -->
                        <div class="col-md-6">
                            <label for="province" class="form-label">යුනිට් එක අයත් පළාත <span class="text-danger">*</span></label>
                            <select class="form-select" id="province" name="province" required>
                                <option value="">පළාත තෝරන්න</option>
                                @foreach($provinces as $provinceEn => $provinceSi)
                                    <option value="{{ $provinceEn }}" {{ old('province') == $provinceEn ? 'selected' : '' }}>
                                        {{ $provinceEn }} - {{ $provinceSi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Unit Code -->
                        <div class="col-md-6">
                            <label for="unit_code" class="form-label">යුනිට් කෝඩ් එක <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="unit_code" name="unit_code"
                                   value="{{ old('unit_code', 'U-01') }}"
                                   placeholder="U-01" required>
                        </div>

                        <!-- Unit Name Sinhala -->
                        <div class="col-md-6">
                            <label for="unit_name_sinhala" class="form-label">යුනිට් එකේ නම සිංහලෙන් <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="unit_name_sinhala" name="unit_name_sinhala"
                                   value="{{ old('unit_name_sinhala', 'කොළඹ මධ්‍යම ඒකකය') }}"
                                   placeholder="කොළඹ මධ්‍යම ඒකකය" required>
                        </div>

                        <!-- Unit Name English -->
                        <div class="col-md-6">
                            <label for="unit_name_english" class="form-label">යුනිට් එකේ නම ඉංග්‍රීසියෙන් <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="unit_name_english" name="unit_name_english"
                                   value="{{ old('unit_name_english', 'Colombo Central Unit') }}"
                                   placeholder="Colombo Central Unit" required>
                        </div>

                        <!-- Unit Telephone -->
                        <div class="col-md-6">
                            <label for="unit_telephone" class="form-label">යුනිට් එකේ දුරකථන අංකය <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="unit_telephone" name="unit_telephone"
                                   value="{{ old('unit_telephone', '0112345678') }}"
                                   placeholder="0112345678" required>
                        </div>

                        <!-- Unit Email -->
                        <div class="col-md-6">
                            <label for="unit_email" class="form-label">යුනිට් එකේ ඊමේල් ලිපිනය <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="unit_email" name="unit_email"
                                   value="{{ old('unit_email', 'sb.colomboc@police.gov.lk') }}"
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
                                   value="{{ old('officer_in_charge_rank_name', 'පොලිස් පරීක්ෂක ජේ.ඒ.සමන්ත කුමාර') }}"
                                   placeholder="පොලිස් පරීක්ෂක ජේ.ඒ.සමන්ත කුමාර" required>
                        </div>

                        <!-- Officer in Charge Telephone -->
                        <div class="col-md-6">
                            <label for="officer_in_charge_telephone" class="form-label">ස්ථානාධිපතිගේ දුරකථන අංකය <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="officer_in_charge_telephone" name="officer_in_charge_telephone"
                                   value="{{ old('officer_in_charge_telephone', '0771234567') }}"
                                   placeholder="0771234567" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Administrative Information -->
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0"><i class="fas fa-cogs me-2"></i>පරිපාලන තොරතුරු</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Under Provincial OIC -->
                        <div class="col-md-12">
                            <label for="under_provincial_oic" class="form-label">යුනිට් එක පළාත් ඕ අයිසි යටතේ ද <span class="text-danger">*</span></label>
                            <select class="form-select" id="under_provincial_oic" name="under_provincial_oic" required>
                                <option value="">තෝරන්න</option>
                                <option value="ඔව්" {{ old('under_provincial_oic') == 'ඔව්' ? 'selected' : '' }}>ඔව්</option>
                                <option value="නැත" {{ old('under_provincial_oic') == 'නැත' ? 'selected' : '' }}>නැත</option>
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
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>SB යුනිට් එක සුරකින්න
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-generate unit code based on province selection
            const provinceSelect = document.getElementById('province');
            const unitCodeInput = document.getElementById('unit_code');

            // Auto-generate English name based on Sinhala input
            const sinhalaNameInput = document.getElementById('unit_name_sinhala');
            const englishNameInput = document.getElementById('unit_name_english');

            // Auto-generate email based on unit name
            const unitEmailInput = document.getElementById('unit_email');

            // Province code mapping
            const provinceCodes = {
                'Western Province': 'WP',
                'Central Province': 'CP',
                'Southern Province': 'SP',
                'Northern Province': 'NP',
                'Eastern Province': 'EP',
                'North Western Province': 'NW',
                'North Central Province': 'NC',
                'Uva Province': 'UV',
                'Sabaragamuwa Province': 'SG'
            };

            // Common translations for Sinhala to English
            const translations = {
                'කොළඹ': 'Colombo',
                'මධ්‍යම': 'Central',
                'දකුණ': 'South',
                'උතුරු': 'North',
                'නැගෙනහිර': 'East',
                'වයඹ': 'Northwest',
                'ඒකකය': 'Unit',
                'කාර්යාලය': 'Office',
                'ශාඛාව': 'Branch',
                'අංශය': 'Division',
                'මූලස්ථානය': 'Headquarters',
                'ගම්පහ': 'Gampaha',
                'කළුතර': 'Kalutara',
                'මාතර': 'Matara',
                'හම්බන්තොට': 'Hambantota',
                'ගාල්ල': 'Galle',
                'කුරුණෑගල': 'Kurunegala',
                'පුත්තලම': 'Puttalam',
                'අනුරාධපුර': 'Anuradhapura',
                'පොළොන්නරුව': 'Polonnaruwa',
                'යාපනය': 'Jaffna',
                'වව්නියාව': 'Vavuniya',
                'මන්නාරම': 'Mannar',
                'ත්‍රිකුණාමලය': 'Trincomalee',
                'අම්පාර': 'Ampara',
                'බදුල්ල': 'Badulla',
                'මොණරාගල': 'Monaragala',
                'රත්නපුර': 'Ratnapura',
                'කෑගල්ල': 'Kegalle'
            };

            function translateToEnglish(sinhalaText) {
                let englishText = sinhalaText;
                for (const [sinhala, english] of Object.entries(translations)) {
                    englishText = englishText.replace(new RegExp(sinhala, 'g'), english);
                }
                return englishText;
            }

            function generateUnitCode(province) {
                const code = provinceCodes[province];
                return code ? `${code}-U01` : 'U-01';
            }

            function generateEmail(englishName) {
                // Convert to lowercase, replace spaces with dots, remove special chars
                const cleanName = englishName
                    .toLowerCase()
                    .replace(/\s+/g, '.')
                    .replace(/[^a-z0-9.]/g, '');
                return `sb.${cleanName}@police.gov.lk`;
            }

            provinceSelect.addEventListener('change', function() {
                if (!unitCodeInput.dataset.userModified) {
                    unitCodeInput.value = generateUnitCode(this.value);
                }
            });

            sinhalaNameInput.addEventListener('input', function() {
                if (!englishNameInput.dataset.userModified) {
                    const englishName = translateToEnglish(this.value);
                    englishNameInput.value = englishName;

                    if (!unitEmailInput.dataset.userModified) {
                        unitEmailInput.value = generateEmail(englishName);
                    }
                }
            });

            englishNameInput.addEventListener('input', function() {
                this.dataset.userModified = 'true';
                if (!unitEmailInput.dataset.userModified) {
                    unitEmailInput.value = generateEmail(this.value);
                }
            });

            // Mark fields as user-modified when manually edited
            unitCodeInput.addEventListener('input', function() {
                this.dataset.userModified = 'true';
            });

            unitEmailInput.addEventListener('input', function() {
                this.dataset.userModified = 'true';
            });
        });
    </script>
    @endpush
</x-app-layout>
