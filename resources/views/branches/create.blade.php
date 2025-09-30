<x-app-layout>
    @section('page-title', 'Add New Branch')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0 text-primary">නව අංශයක් එකතු කරන්න</h4>
                <small class="text-muted">Add New Branch</small>
            </div>
            <div>
                <a href="{{ route('branches.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>අංශ ලැයිස්තුවට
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

        <form action="{{ route('branches.store') }}" method="POST" class="needs-validation" novalidate>
            @csrf

            <!-- Basic Information Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-building me-2"></i>අංශයේ මූලික තොරතුරු</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Branch Name in Sinhala -->
                        <div class="col-md-6">
                            <label for="branch_name_sinhala" class="form-label">අංශයේ නම සිංහලෙන් <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="branch_name_sinhala" name="branch_name_sinhala"
                                   value="{{ old('branch_name_sinhala', 'මාධ්‍ය අංශය') }}"
                                   placeholder="මාධ්‍ය අංශය" required>
                        </div>

                        <!-- Branch Name in English -->
                        <div class="col-md-6">
                            <label for="branch_name" class="form-label">අංශයේ නම ඉංග්‍රීසියෙන් <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="branch_name" name="branch_name"
                                   value="{{ old('branch_name', 'Media Branch') }}"
                                   placeholder="Media Branch" required>
                        </div>

                        <!-- Branch Location in Sinhala -->
                        <div class="col-md-6">
                            <label for="branch_location_sinhala" class="form-label">අංශය පිහිටි ස්ථානය සිංහලෙන් <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="branch_location_sinhala" name="branch_location_sinhala"
                                   value="{{ old('branch_location_sinhala', 'වැල්ලවත්ත') }}"
                                   placeholder="වැල්ලවත්ත" required>
                        </div>

                        <!-- Branch Location in English -->
                        <div class="col-md-6">
                            <label for="branch_location_english" class="form-label">අංශය පිහිටි ස්ථානය ඉංග්‍රීසියෙන් <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="branch_location_english" name="branch_location_english"
                                   value="{{ old('branch_location_english', 'Wellawatte') }}"
                                   placeholder="Wellawatte" required>
                        </div>

                        <!-- Branch Code -->
                        <div class="col-md-4">
                            <label for="branch_code" class="form-label">අංශයේ කෙටි කේතය <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="branch_code" name="branch_code"
                                   value="{{ old('branch_code', 'SBMB/02') }}"
                                   placeholder="SBMB/02" required>
                        </div>

                        <!-- Branch Email -->
                        <div class="col-md-4">
                            <label for="branch_email" class="form-label">අංශයේ ඉමේල් ලිපිනය <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="branch_email" name="branch_email"
                                   value="{{ old('branch_email', 'sb.media@police.gov') }}"
                                   placeholder="sb.media@police.gov" required>
                        </div>

                        <!-- Branch Telephone -->
                        <div class="col-md-4">
                            <label for="branch_telephone" class="form-label">අංශයේ දුරකථන අංකය <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="branch_telephone" name="branch_telephone"
                                   value="{{ old('branch_telephone', '0112345678') }}"
                                   placeholder="0112345678" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-between">
                <a href="{{ route('branches.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>අවලංගු කරන්න
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>අංශය සුරකින්න
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-generate English name based on Sinhala input
            const sinhalaInput = document.getElementById('branch_name_sinhala');
            const englishInput = document.getElementById('branch_name');

            // Auto-generate English location based on Sinhala location
            const sinhalaLocationInput = document.getElementById('branch_location_sinhala');
            const englishLocationInput = document.getElementById('branch_location_english');

            // Auto-generate branch code based on name
            const branchCodeInput = document.getElementById('branch_code');

            // Common translations
            const translations = {
                'පාලන': 'Admin',
                'ප්‍රවාහන': 'Transport',
                'ප්‍රවර්ථන': 'Logistics',
                'මාධ්‍ය': 'Media',
                'ගණකාධිකාරී': 'Accounts',
                'කාර්මික': 'Personnel',
                'තොරතුරු': 'Information',
                'තාක්ෂණ': 'Technology',
                'ආරක්ෂක': 'Security',
                'අංශය': 'Branch',
                'අංශ': 'Branch',
                'වැල්ලවත්ත': 'Wellawatte',
                'කොළඹ': 'Colombo',
                'කොටුව': 'Kotahena',
                'පේත්තාහ': 'Pettah',
                'නාරාහේන්පිට': 'Narahenpita'
            };

            function translateToEnglish(sinhalaText) {
                let englishText = sinhalaText;
                for (const [sinhala, english] of Object.entries(translations)) {
                    englishText = englishText.replace(new RegExp(sinhala, 'g'), english);
                }
                return englishText;
            }

            function generateBranchCode(sinhalaName) {
                const words = sinhalaName.split(' ');
                let code = 'SB';
                for (const word of words) {
                    if (word.length > 0) {
                        const translation = translations[word];
                        if (translation) {
                            code += translation.substring(0, 1).toUpperCase();
                        } else {
                            code += 'X';
                        }
                    }
                }
                code += '/01';
                return code;
            }

            sinhalaInput.addEventListener('input', function() {
                if (!englishInput.dataset.userModified) {
                    englishInput.value = translateToEnglish(this.value);
                }
                if (!branchCodeInput.dataset.userModified) {
                    branchCodeInput.value = generateBranchCode(this.value);
                }
            });

            sinhalaLocationInput.addEventListener('input', function() {
                if (!englishLocationInput.dataset.userModified) {
                    englishLocationInput.value = translateToEnglish(this.value);
                }
            });

            // Mark fields as user-modified when they're manually edited
            englishInput.addEventListener('input', function() {
                this.dataset.userModified = 'true';
            });

            englishLocationInput.addEventListener('input', function() {
                this.dataset.userModified = 'true';
            });

            branchCodeInput.addEventListener('input', function() {
                this.dataset.userModified = 'true';
            });
        });
    </script>
    @endpush
</x-app-layout>
