<x-app-layout>
    @section('page-title', 'Edit Branch')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0 text-primary">අංශ සංස්කරණය</h4>
                <small class="text-muted">Edit Branch: {{ $branch->branch_name_sinhala }}</small>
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

        <form action="{{ route('branches.update', $branch) }}" method="POST" class="needs-validation" novalidate>
            @csrf
            @method('PUT')

            <!-- Basic Information Card -->
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0"><i class="fas fa-edit me-2"></i>අංශයේ තොරතුරු සංස්කරණය</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Branch Name in Sinhala -->
                        <div class="col-md-6">
                            <label for="branch_name_sinhala" class="form-label">අංශයේ නම සිංහලෙන් <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="branch_name_sinhala" name="branch_name_sinhala"
                                   value="{{ old('branch_name_sinhala', $branch->branch_name_sinhala) }}"
                                   placeholder="මාධ්‍ය අංශය" required>
                        </div>

                        <!-- Branch Name in English -->
                        <div class="col-md-6">
                            <label for="branch_name" class="form-label">අංශයේ නම ඉංග්‍රීසියෙන් <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="branch_name" name="branch_name"
                                   value="{{ old('branch_name', $branch->branch_name) }}"
                                   placeholder="Media Branch" required>
                        </div>

                        <!-- Branch Location in Sinhala -->
                        <div class="col-md-6">
                            <label for="branch_location_sinhala" class="form-label">අංශය පිහිටි ස්ථානය සිංහලෙන් <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="branch_location_sinhala" name="branch_location_sinhala"
                                   value="{{ old('branch_location_sinhala', $branch->branch_location_sinhala) }}"
                                   placeholder="වැල්ලවත්ත" required>
                        </div>

                        <!-- Branch Location in English -->
                        <div class="col-md-6">
                            <label for="branch_location_english" class="form-label">අංශය පිහිටි ස්ථානය ඉංග්‍රීසියෙන් <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="branch_location_english" name="branch_location_english"
                                   value="{{ old('branch_location_english', $branch->branch_location_english) }}"
                                   placeholder="Wellawatte" required>
                        </div>

                        <!-- Branch Code -->
                        <div class="col-md-4">
                            <label for="branch_code" class="form-label">අංශයේ කෙටි කේතය <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="branch_code" name="branch_code"
                                   value="{{ old('branch_code', $branch->branch_code) }}"
                                   placeholder="SBMB/02" required>
                        </div>

                        <!-- Branch Email -->
                        <div class="col-md-4">
                            <label for="branch_email" class="form-label">අංශයේ ඉමේල් ලිපිනය <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="branch_email" name="branch_email"
                                   value="{{ old('branch_email', $branch->branch_email) }}"
                                   placeholder="sb.media@police.gov" required>
                        </div>

                        <!-- Branch Telephone -->
                        <div class="col-md-4">
                            <label for="branch_telephone" class="form-label">අංශයේ දුරකථන අංකය <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="branch_telephone" name="branch_telephone"
                                   value="{{ old('branch_telephone', $branch->branch_telephone) }}"
                                   placeholder="0112345678" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Officers Count Information -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-users me-2"></i>අනුයුක්ත නිලධාරින්</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                මෙම අංශයට දැනට <strong>{{ $branch->officers()->count() }} නිලධාරින්</strong> අනුයුක්ත වී ඇත.
                                @if($branch->officers()->count() > 0)
                                    <br><small class="text-muted">අංශයට නිලධාරින් අනුයුක්ත වී ඇති බැවින් මෙම අංශය මකා දැමිය නොහැක.</small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-between">
                <a href="{{ route('branches.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>අවලංගු කරන්න
                </a>
                <button type="submit" class="btn btn-warning text-dark">
                    <i class="fas fa-save me-2"></i>වෙනස්කම් සුරකින්න
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
