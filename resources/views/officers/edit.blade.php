<x-app-layout>
    @section('page-title', 'Edit Officer - ' . $officer->name_with_initials_sinhala)

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0 text-primary">නිලධාරියාගේ තොරතුරු සංස්කරණය කරන්න</h4>
                <small class="text-muted">{{ $officer->policeRank->sinhala_rank }} {{ $officer->name_with_initials_sinhala }}</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('officers.show', $officer) }}" class="btn btn-outline-info">
                    <i class="fas fa-eye me-2"></i>නිලධාරී පැතිකඩ
                </a>
                <a href="{{ route('officers.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>නිලධාරී ලැයිස්තුවට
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

        <form action="{{ route('officers.update', $officer) }}" method="POST" class="needs-validation" novalidate>
            @csrf
            @method('PUT')

            <!-- Basic Information Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-user me-2"></i>මූලික තොරතුරු</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Rank -->
                        <div class="col-md-4">
                            <label for="police_rank_id" class="form-label">නිලය <span class="text-danger">*</span></label>
                            <select class="form-select" id="police_rank_id" name="police_rank_id" required>
                                <option value="">නිලය තෝරන්න</option>
                                @foreach($ranks as $rank)
                                    <option value="{{ $rank->id }}" {{ old('police_rank_id', $officer->police_rank_id) == $rank->id ? 'selected' : '' }}>
                                        {{ $rank->sinhala_rank }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Office Number -->
                        <div class="col-md-4">
                            <label for="office_number" class="form-label">කාර්යාල අංකය <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="office_number" name="office_number"
                                   value="{{ old('office_number', $officer->office_number) }}" placeholder="93037" required>
                        </div>

                        <!-- Full Name -->
                        <div class="col-md-4">
                            <label for="full_name_sinhala" class="form-label">සම්පූර්ණ නම <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="full_name_sinhala" name="full_name_sinhala"
                                   value="{{ old('full_name_sinhala', $officer->full_name_sinhala) }}"
                                   placeholder="සත්කුමාර මුදියන්සේලාගේ මලිත් මධුශාන්ත" required>
                        </div>

                        <!-- Name with Initials -->
                        <div class="col-md-4">
                            <label for="name_with_initials_sinhala" class="form-label">නම සමඟ මුලකුරු <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name_with_initials_sinhala" name="name_with_initials_sinhala"
                                   value="{{ old('name_with_initials_sinhala', $officer->name_with_initials_sinhala) }}"
                                   placeholder="එස්.එම්.එම්.මධුශාන්ත" required>
                        </div>

                        <!-- Attached Location -->
                        <div class="col-md-4">
                            <label for="attached_location" class="form-label">අනුයුක්ත ස්ථානය <span class="text-danger">*</span></label>
                            <select class="form-select" id="attached_location" name="attached_location" required>
                                <option value="">ස්ථානය තෝරන්න</option>
                                <option value="වැල්ලවත්ත" {{ old('attached_location', $officer->attached_location) == 'වැල්ලවත්ත' ? 'selected' : '' }}>වැල්ලවත්ත</option>
                                <option value="පාගොඩ" {{ old('attached_location', $officer->attached_location) == 'පාගොඩ' ? 'selected' : '' }}>පාගොඩ</option>
                                <option value="පාමංකඩ" {{ old('attached_location', $officer->attached_location) == 'පාමංකඩ' ? 'selected' : '' }}>පාමංකඩ</option>
                                <option value="ඇඹුල්දෙණිය" {{ old('attached_location', $officer->attached_location) == 'ඇඹුල්දෙණිය' ? 'selected' : '' }}>ඇඹුල්දෙණිය</option>
                                <option value="මූලස්ථානය" {{ old('attached_location', $officer->attached_location) == 'මූලස්ථානය' ? 'selected' : '' }}>මූලස්ථානය</option>
                                <option value="ගණකාධිකාරී කාර්යාලය" {{ old('attached_location', $officer->attached_location) == 'ගණකාධිකාරී කාර්යාලය' ? 'selected' : '' }}>ගණකාධිකාරී කාර්යාලය</option>
                            </select>
                        </div>

                        <!-- Branch -->
                        <div class="col-md-4">
                            <label for="branch_id" class="form-label">අනුයුක්ත අංශය <span class="text-danger">*</span></label>
                            <select class="form-select" id="branch_id" name="branch_id" required>
                                <option value="">අංශය තෝරන්න</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ old('branch_id', $officer->branch_id) == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->branch_name_sinhala }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Duty Information Card -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-briefcase me-2"></i>රාජකාරි තොරතුරු</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Attached Duty -->
                        <div class="col-md-6">
                            <label for="attached_duty" class="form-label">අනුයුක්ත රාජකාරිය <span class="text-danger">*</span></label>
                            <select class="form-select" id="attached_duty" name="attached_duty" required>
                                <option value="">රාජකාරිය තෝරන්න</option>
                                <option value="අංශ ස්ථානාධිපති" {{ old('attached_duty', $officer->attached_duty) == 'අංශ ස්ථානාධිපති' ? 'selected' : '' }}>අංශ ස්ථානාධිපති</option>
                                <option value="පරිගණක ක්‍රියාකරු" {{ old('attached_duty', $officer->attached_duty) == 'පරිගණක ක්‍රියාකරු' ? 'selected' : '' }}>පරිගණක ක්‍රියාකරු</option>
                                <option value="සාමාන්‍ය රාජකාරි" {{ old('attached_duty', $officer->attached_duty) == 'සාමාන්‍ය රාජකාරි' ? 'selected' : '' }}>සාමාන්‍ය රාජකාරි</option>
                                <option value="විමර්ෂණ රාජකාරි" {{ old('attached_duty', $officer->attached_duty) == 'විමර්ෂණ රාජකාරි' ? 'selected' : '' }}>විමර්ෂණ රාජකාරි</option>
                                <option value="වර්තා සකස් කිරීම" {{ old('attached_duty', $officer->attached_duty) == 'වර්තා සකස් කිරීම' ? 'selected' : '' }}>වර්තා සකස් කිරීම</option>
                                <option value="උපසේවක" {{ old('attached_duty', $officer->attached_duty) == 'උපසේවක' ? 'selected' : '' }}>උපසේවක</option>
                                <option value="ආරක්ෂක රාජකාරි" {{ old('attached_duty', $officer->attached_duty) == 'ආරක්ෂක රාජකාරි' ? 'selected' : '' }}>ආරක්ෂක රාජකාරි</option>
                                <option value="භෝජනාගාර පාලක" {{ old('attached_duty', $officer->attached_duty) == 'භෝජනාගාර පාලක' ? 'selected' : '' }}>භෝජනාගාර පාලක</option>
                            </select>
                        </div>

                        <!-- Other Notes -->
                        <div class="col-md-6">
                            <label for="other_notes" class="form-label">වෙනත් කරුණු</label>
                            <textarea class="form-control" id="other_notes" name="other_notes" rows="3"
                                      placeholder="අමතර කරුණු මෙහි ලියන්න">{{ old('other_notes', $officer->other_notes) }}</textarea>
                        </div>
                    </div>

                    <!-- Service Dates Row -->
                    <div class="row g-3 mt-2">
                        <div class="col-md-4">
                            <label for="special_bureau_attachment_date" class="form-label">විශේෂ කාර්යාංශය වෙත අනුයුක්ත වූ දිනය</label>
                            <input type="date" class="form-control" id="special_bureau_attachment_date" name="special_bureau_attachment_date"
                                   value="{{ old('special_bureau_attachment_date', $officer->special_bureau_attachment_date?->format('Y-m-d') ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="special_bureau_hq_attachment_date" class="form-label">විශේෂ කාර්යාංශ මූලස්ථානය වෙත අනුයුක්ත වූ දිනය</label>
                            <input type="date" class="form-control" id="special_bureau_hq_attachment_date" name="special_bureau_hq_attachment_date"
                                   value="{{ old('special_bureau_hq_attachment_date', $officer->special_bureau_hq_attachment_date?->format('Y-m-d') ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="branch_attachment_date" class="form-label">බ්රාන්ච් එක වෙත අනුයුක්ත වූ දිනය</label>
                            <input type="date" class="form-control" id="branch_attachment_date" name="branch_attachment_date"
                                   value="{{ old('branch_attachment_date', $officer->branch_attachment_date?->format('Y-m-d') ?? '') }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information Card -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fas fa-phone me-2"></i>සම්බන්ධතා තොරතුරු</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="whatsapp_number" class="form-label">WhatsApp අංකය <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="whatsapp_number" name="whatsapp_number"
                                   value="{{ old('whatsapp_number', $officer->whatsapp_number) }}" placeholder="0719803639" required>
                        </div>
                        <div class="col-md-4">
                            <label for="mobile_number" class="form-label">ජංගම දුරකථන අංකය <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="mobile_number" name="mobile_number"
                                   value="{{ old('mobile_number', $officer->mobile_number) }}" placeholder="0777656469" required>
                        </div>
                        <div class="col-md-4">
                            <label for="email_address" class="form-label">ඊමේල් ලිපිනය <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email_address" name="email_address"
                                   value="{{ old('email_address', $officer->email_address) }}" placeholder="madhu.slpsb@gmail.com" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Address Information Card -->
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0"><i class="fas fa-home me-2"></i>ලිපින තොරතුරු</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="permanent_address" class="form-label">ස්ථිර ලිපිනය <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="permanent_address" name="permanent_address" rows="3"
                                      placeholder="අංක 19, දෙවන පටුමග, කොළඹ 1" required>{{ old('permanent_address', $officer->permanent_address) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="permanent_address_police_division" class="form-label">ස්ථිර ලිපිනයේ පොලිස් කොට්ඨාසය <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="permanent_address_police_division" name="permanent_address_police_division"
                                   value="{{ old('permanent_address_police_division', $officer->permanent_address_police_division) }}" placeholder="කොටුව පොලිස් ස්ථානය" required>
                        </div>
                        <div class="col-md-6">
                            <label for="temporary_address" class="form-label">තාවකාලික ලිපිනය <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="temporary_address" name="temporary_address" rows="3"
                                      placeholder="පොලිස් නිල නිවාස, නාරාහේන්පිට" required>{{ old('temporary_address', $officer->temporary_address) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="temporary_address_police_division" class="form-label">තාවකාලික ලිපිනයේ පොලිස් කොට්ඨාසය <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="temporary_address_police_division" name="temporary_address_police_division"
                                   value="{{ old('temporary_address_police_division', $officer->temporary_address_police_division) }}" placeholder="නාරාහේන්පිට පොලිස් නිවාස සංකීර්ණය" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Duty Reporting Information -->
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h6 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>රාජකාරි වාර්තා කිරීම</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3 align-items-start">
                        <!-- Duty From Selection -->
                        <div class="col-md-6">
                            <label for="duty_reporting_from" class="form-label">රාජකාරි වාර්තා කරන ස්ථානය <span class="text-danger">*</span></label>
                            <select class="form-select" id="duty_reporting_from" name="duty_reporting_from" required>
                                <option value="">ස්ථානය තෝරන්න</option>
                                <option value="නිවසේ සිට" {{ old('duty_reporting_from', $officer->duty_reporting_from) == 'නිවසේ සිට' ? 'selected' : '' }}>නිවසේ සිට</option>
                                <option value="බෝඩිමේ සිට" {{ old('duty_reporting_from', $officer->duty_reporting_from) == 'බෝඩිමේ සිට' ? 'selected' : '' }}>බෝඩිමේ සිට</option>
                                <option value="තනිකඩ භට නිවාසයේ සිට" {{ old('duty_reporting_from', $officer->duty_reporting_from) == 'තනිකඩ භට නිවාසයේ සිට' ? 'selected' : '' }}>තනිකඩ භට නිවාසයේ සිට</option>
                                <option value="නිල නිවාසයේ සිට" {{ old('duty_reporting_from', $officer->duty_reporting_from) == 'නිල නිවාසයේ සිට' ? 'selected' : '' }}>නිල නිවාසයේ සිට</option>
                            </select>
                        </div>

                        <!-- Always-visible accommodation selector -->
                        <div class="col-md-6">
                            <label class="form-label">තෝරාගත නවාතැන් (භට නිවාස / නිල නිවාස) <span class="text-danger" id="accommodation_required_marker" style="display:none;">*</span></label>
                            <div id="accommodation_selector" class="border rounded p-2" style="min-height:140px; background:#fafafa;">
                                <!-- Barracks list -->
                                <div id="barracks_list_wrapper" class="d-none">
                                    <div class="small text-muted mb-1">භට නිවාස ලැයිස්තුවෙන් එක් ඕනෑම එකක් තෝරන්න</div>
                                    <div class="list-group list-group-flush" id="barracks_list">
                                        @forelse($barracks as $barrack)
                                            <button type="button" class="list-group-item list-group-item-action py-1 barracks-item"
                                                    data-id="{{ $barrack->id }}">
                                                {{ $barrack->barracks_name_sinhala }}
                                            </button>
                                        @empty
                                            <div class="text-muted small">භට නිවාස දත්ත නොමැත</div>
                                        @endforelse
                                    </div>
                                </div>
                                <!-- Quarters list -->
                                <div id="quarters_list_wrapper" class="d-none">
                                    <div class="small text-muted mb-1">නිල නිවාස ලැයිස්තුවෙන් තෝරන්න</div>
                                    <div class="list-group list-group-flush" id="quarters_list">
                                        @forelse($quarters as $quarter)
                                            <button type="button" class="list-group-item list-group-item-action py-1 quarters-item"
                                                    data-id="{{ $quarter->id }}">
                                                {{ $quarter->quarters_name_sinhala }}
                                            </button>
                                        @empty
                                            <div class="text-muted small">නිල නිවාස දත්ත නොමැත</div>
                                        @endforelse
                                    </div>
                                </div>
                                <!-- Placeholder when not needed -->
                                <div id="no_accommodation_placeholder" class="text-muted small py-2">
                                    වාර්තා කරන ස්ථානයක් ලෙස "තනිකඩ භට නිවාසයේ සිට" හෝ "නිල නිවාසයේ සිට" තෝරා ගත් පසු මෙහි ලැයිස්තුව දිස්වේ.
                                </div>
                            </div>
                            <!-- Hidden inputs to submit selection -->
                            <input type="hidden" name="barracks_id" id="barracks_id" value="{{ old('barracks_id', $officer->barracks_id) }}">
                            <input type="hidden" name="quarters_id" id="quarters_id" value="{{ old('quarters_id', $officer->quarters_id) }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Personal Information -->
            <div class="card mb-4">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0"><i class="fas fa-user-circle me-2"></i>පුද්ගලික තොරතුරු</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="date_of_birth" class="form-label">උපන් දිනය <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="date_of_birth" name="date_of_birth"
                                   value="{{ old('date_of_birth', $officer->date_of_birth?->format('Y-m-d') ?? '') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label for="national_id" class="form-label">ජාතික හැඳුනුම්පත් අංකය <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="national_id" name="national_id"
                                   value="{{ old('national_id', $officer->national_id) }}" placeholder="199832101429" required>
                        </div>
                        <div class="col-md-3">
                            <label for="service_joining_date" class="form-label">සේවයට එක්වූ දිනය <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="service_joining_date" name="service_joining_date"
                                   value="{{ old('service_joining_date', $officer->service_joining_date?->format('Y-m-d') ?? '') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label for="police_id_number" class="form-label">පොලිස් හැඳුනුම්පත් අංකය <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="police_id_number" name="police_id_number"
                                   value="{{ old('police_id_number', $officer->police_id_number) }}" placeholder="120124" required>
                        </div>
                        <div class="col-md-4">
                            <label for="widow_orphan_number" class="form-label">වැන්දඹු අනාථ අංකය</label>
                            <input type="text" class="form-control" id="widow_orphan_number" name="widow_orphan_number"
                                   value="{{ old('widow_orphan_number', $officer->widow_orphan_number) }}" placeholder="WNOP01234">
                        </div>
                        <div class="col-md-4">
                            <label for="academic_status" class="form-label">ශාස්ත්‍රීය/ස්ථිර තත්ත්වය <span class="text-danger">*</span></label>
                            <select class="form-select" id="academic_status" name="academic_status" required>
                                <option value="">තෝරන්න</option>
                                <option value="සේවය ස්ථිරයි" {{ old('academic_status', $officer->academic_status) == 'සේවය ස්ථිරයි' ? 'selected' : '' }}>සේවය ස්ථිරයි</option>
                                <option value="ආධුණිකයි" {{ old('academic_status', $officer->academic_status) == 'ආධුණිකයි' ? 'selected' : '' }}>ආධුණිකයි</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="marital_status" class="form-label">විවාහක/අවිවාහක තත්ත්වය <span class="text-danger">*</span></label>
                            <select class="form-select" id="marital_status" name="marital_status" required>
                                <option value="">තෝරන්න</option>
                                <option value="අවිවාහකයි" {{ old('marital_status', $officer->marital_status) == 'අවිවාහකයි' ? 'selected' : '' }}>අවිවාහකයි</option>
                                <option value="විවාහකයි" {{ old('marital_status', $officer->marital_status) == 'විවාහකයි' ? 'selected' : '' }}>විවාහකයි</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="ethnicity" class="form-label">ජාතිය <span class="text-danger">*</span></label>
                            <select class="form-select" id="ethnicity" name="ethnicity" required>
                                <option value="">තෝරන්න</option>
                                <option value="සිංහල" {{ old('ethnicity', $officer->ethnicity) == 'සිංහල' ? 'selected' : '' }}>සිංහල</option>
                                <option value="මුස්ලිම්" {{ old('ethnicity', $officer->ethnicity) == 'මුස්ලිම්' ? 'selected' : '' }}>මුස්ලිම්</option>
                                <option value="දෙමළ" {{ old('ethnicity', $officer->ethnicity) == 'දෙමළ' ? 'selected' : '' }}>දෙමළ</option>
                                <option value="මැලේ" {{ old('ethnicity', $officer->ethnicity) == 'මැලේ' ? 'selected' : '' }}>මැලේ</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="religion" class="form-label">ආගම <span class="text-danger">*</span></label>
                            <select class="form-select" id="religion" name="religion" required>
                                <option value="">තෝරන්න</option>
                                <option value="බෞද්ධ" {{ old('religion', $officer->religion) == 'බෞද්ධ' ? 'selected' : '' }}>බෞද්ධ</option>
                                <option value="කතොලික" {{ old('religion', $officer->religion) == 'කතොලික' ? 'selected' : '' }}>කතොලික</option>
                                <option value="හින්දු" {{ old('religion', $officer->religion) == 'හින්දු' ? 'selected' : '' }}>හින්දු</option>
                                <option value="ඉස්ලාම්" {{ old('religion', $officer->religion) == 'ඉස්ලාම්' ? 'selected' : '' }}>ඉස්ලාම්</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="blood_type" class="form-label">රුධිර වර්ගය <span class="text-danger">*</span></label>
                            <select class="form-select" id="blood_type" name="blood_type" required>
                                <option value="">තෝරන්න</option>
                                <option value="A positive (A+)" {{ old('blood_type', $officer->blood_type) == 'A positive (A+)' ? 'selected' : '' }}>A positive (A+)</option>
                                <option value="A negative (A-)" {{ old('blood_type', $officer->blood_type) == 'A negative (A-)' ? 'selected' : '' }}>A negative (A-)</option>
                                <option value="B positive (B+)" {{ old('blood_type', $officer->blood_type) == 'B positive (B+)' ? 'selected' : '' }}>B positive (B+)</option>
                                <option value="B negative (B-)" {{ old('blood_type', $officer->blood_type) == 'B negative (B-)' ? 'selected' : '' }}>B negative (B-)</option>
                                <option value="AB positive (AB+)" {{ old('blood_type', $officer->blood_type) == 'AB positive (AB+)' ? 'selected' : '' }}>AB positive (AB+)</option>
                                <option value="AB negative (AB-)" {{ old('blood_type', $officer->blood_type) == 'AB negative (AB-)' ? 'selected' : '' }}>AB negative (AB-)</option>
                                <option value="O positive (O+)" {{ old('blood_type', $officer->blood_type) == 'O positive (O+)' ? 'selected' : '' }}>O positive (O+)</option>
                                <option value="O negative (O-)" {{ old('blood_type', $officer->blood_type) == 'O negative (O-)' ? 'selected' : '' }}>O negative (O-)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="duty_status" class="form-label">රාජකාරියේ තත්ත්වය <span class="text-danger">*</span></label>
                            <select class="form-select" id="duty_status" name="duty_status" required>
                                <option value="">තෝරන්න</option>
                                <option value="සාමාන්‍ය" {{ old('duty_status', $officer->duty_status) == 'සාමාන්‍ය' ? 'selected' : '' }}>සාමාන්‍ය</option>
                                <option value="විශේෂ රාජකාරි" {{ old('duty_status', $officer->duty_status) == 'විශේෂ රාජකාරි' ? 'selected' : '' }}>විශේෂ රාජකාරි</option>
                                <option value="තාවකාලික" {{ old('duty_status', $officer->duty_status) == 'තාවකාලික' ? 'selected' : '' }}>තාවකාලික</option>
                            </select>
                        </div>
                    </div>

                    <!-- Additional Personal Information Dates -->
                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label for="current_rank_date" class="form-label">දැනට සිටින නිලයෙහි පිහිට වූ දිනය</label>
                            <input type="date" class="form-control" id="current_rank_date" name="current_rank_date"
                                   value="{{ old('current_rank_date', $officer->current_rank_date?->format('Y-m-d') ?? '') }}">
                        </div>
                        <div class="col-md-6" id="service_confirmation_date_wrapper" style="display:none;">
                            <label for="service_confirmation_date" class="form-label">සේවය ස්ථිර වූ දිනය</label>
                            <input type="date" class="form-control" id="service_confirmation_date" name="service_confirmation_date"
                                   value="{{ old('service_confirmation_date', $officer->service_confirmation_date?->format('Y-m-d') ?? '') }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Officer Status -->
            <div class="card mb-4">
                <div class="card-header" style="background-color: #034c6b; color: white;">
                    <h6 class="mb-0"><i class="fas fa-clipboard-check me-2"></i>නිලධාරී තත්ත්වය</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="availability_for_other_duty" class="form-label">වෙනත් රාජකාරි සඳහා ලබා ගත හැකි බව <span class="text-danger">*</span></label>
                            <select class="form-select" id="availability_for_other_duty" name="availability_for_other_duty" required>
                                <option value="">තෝරන්න</option>
                                <option value="පුළුවන්" {{ old('availability_for_other_duty', $officer->availability_for_other_duty) == 'පුළුවන්' ? 'selected' : '' }}>පුළුවන්</option>
                                <option value="බැහැ" {{ old('availability_for_other_duty', $officer->availability_for_other_duty) == 'බැහැ' ? 'selected' : '' }}>බැහැ</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="officer_status" class="form-label">නිලධාරී තත්ත්වය <span class="text-danger">*</span></label>
                            <select class="form-select" id="officer_status" name="officer_status" required>
                                <option value="">තෝරන්න</option>
                                <option value="රාජකාරි" {{ old('officer_status', $officer->officer_status) == 'රාජකාරි' ? 'selected' : '' }}>රාජකාරි</option>
                                <option value="පුද්ගලික නිවාඩු" {{ old('officer_status', $officer->officer_status) == 'පුද්ගලික නිවාඩු' ? 'selected' : '' }}>පුද්ගලික නිවාඩු</option>
                                <option value="හිලව් නිවාඩු" {{ old('officer_status', $officer->officer_status) == 'හිලව් නිවාඩු' ? 'selected' : '' }}>හිලව් නිවාඩු</option>
                                <option value="දින විවේක" {{ old('officer_status', $officer->officer_status) == 'දින විවේක' ? 'selected' : '' }}>දින විවේක</option>
                                <option value="අසනීප නිවාඩු" {{ old('officer_status', $officer->officer_status) == 'අසනීප නිවාඩු' ? 'selected' : '' }}>අසනීප නිවාඩු</option>
                                <option value="ප්‍රසූත නිවාඩු" {{ old('officer_status', $officer->officer_status) == 'ප්‍රසූත නිවාඩු' ? 'selected' : '' }}>ප්‍රසූත නිවාඩු</option>
                                <option value="පිතෘ නිවාඩු" {{ old('officer_status', $officer->officer_status) == 'පිතෘ නිවාඩු' ? 'selected' : '' }}>පිතෘ නිවාඩු</option>
                                <option value="කෙටි පුහුණු පාඨමාලා" {{ old('officer_status', $officer->officer_status) == 'කෙටි පුහුණු පාඨමාලා' ? 'selected' : '' }}>කෙටි පුහුණු පාඨමාලා</option>
                                <option value="විශ්‍රාම පූර්ව නිවාඩු" {{ old('officer_status', $officer->officer_status) == 'විශ්‍රාම පූර්ව නිවාඩු' ? 'selected' : '' }}>විශ්‍රාම පූර්ව නිවාඩු</option>
                                <option value="දේශීය නිවාඩු" {{ old('officer_status', $officer->officer_status) == 'දේශීය නිවාඩු' ? 'selected' : '' }}>දේශීය නිවාඩු</option>
                                <option value="විදේශ නිවාඩු" {{ old('officer_status', $officer->officer_status) == 'විදේශ නිවාඩු' ? 'selected' : '' }}>විදේශ නිවාඩු</option>
                                <option value="විශේෂ රාජකාරි" {{ old('officer_status', $officer->officer_status) == 'විශේෂ රාජකාරි' ? 'selected' : '' }}>විශේෂ රාජකාරි</option>
                                <option value="දීර්ඝ කාලීන පුහුණු පාඨමාලා" {{ old('officer_status', $officer->officer_status) == 'දීර්ඝ කාලීන පුහුණු පාඨමාලා' ? 'selected' : '' }}>දීර්ඝ කාලීන පුහුණු පාඨමාලා</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="officer_availability_status" class="form-label">නිලධාරී ලබා ගත හැකි තත්ත්වය <span class="text-danger">*</span></label>
                            <select class="form-select" id="officer_availability_status" name="officer_availability_status" required>
                                <option value="">තෝරන්න</option>
                                <option value="රාජකාරි" {{ old('officer_availability_status', $officer->officer_availability_status) == 'රාජකාරි' ? 'selected' : '' }}>රාජකාරි</option>
                                <option value="විශ්‍රාම යාම" {{ old('officer_availability_status', $officer->officer_availability_status) == 'විශ්‍රාම යාම' ? 'selected' : '' }}>විශ්‍රාම යාම</option>
                                <option value="සේවය අතහැරයාම" {{ old('officer_availability_status', $officer->officer_availability_status) == 'සේවය අතහැරයාම' ? 'selected' : '' }}>සේවය අතහැරයාම</option>
                                <option value="සේවයෙන් පහ කිරීම" {{ old('officer_availability_status', $officer->officer_availability_status) == 'සේවයෙන් පහ කිරීම' ? 'selected' : '' }}>සේවයෙන් පහ කිරීම</option>
                                <option value="සේවය අත්හිටුවීම" {{ old('officer_availability_status', $officer->officer_availability_status) == 'සේවය අත්හිටුවීම' ? 'selected' : '' }}>සේවය අත්හිටුවීම</option>
                                <option value="මිය යාම" {{ old('officer_availability_status', $officer->officer_availability_status) == 'මිය යාම' ? 'selected' : '' }}>මිය යාම</option>
                                <option value="නිල ඇඳුම් ස්ථාන මාරුවීම්" {{ old('officer_availability_status', $officer->officer_availability_status) == 'නිල ඇඳුම් ස්ථාන මාරුවීම්' ? 'selected' : '' }}>නිල ඇඳුම් ස්ථාන මාරුවීම්</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('officers.show', $officer) }}" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>අවලංගු කරන්න
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save me-2"></i>වෙනස්කම් සුරකින්න
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dutySelect = document.getElementById('duty_reporting_from');
            const barracksListWrapper = document.getElementById('barracks_list_wrapper');
            const quartersListWrapper = document.getElementById('quarters_list_wrapper');
            const placeholder = document.getElementById('no_accommodation_placeholder');
            const barracksHidden = document.getElementById('barracks_id');
            const quartersHidden = document.getElementById('quarters_id');
            const accommodationRequiredMarker = document.getElementById('accommodation_required_marker');

            function clearSelections() {
                // remove active states
                document.querySelectorAll('.barracks-item.active').forEach(el => el.classList.remove('active'));
                document.querySelectorAll('.quarters-item.active').forEach(el => el.classList.remove('active'));
                // clear hidden inputs
                if (barracksHidden) barracksHidden.value = '';
                if (quartersHidden) quartersHidden.value = '';
            }

            function updateAccommodationUI() {
                if (!dutySelect) return;
                const val = dutySelect.value;

                // reset
                barracksListWrapper.classList.add('d-none');
                quartersListWrapper.classList.add('d-none');
                placeholder.classList.remove('d-none');
                accommodationRequiredMarker.style.display = 'none';

                if (val === 'තනිකඩ භට නිවාසයේ සිට') {
                    placeholder.classList.add('d-none');
                    barracksListWrapper.classList.remove('d-none');
                    quartersHidden.value = '';
                    accommodationRequiredMarker.style.display = 'inline';
                } else if (val === 'නිල නිවාසයේ සිට') {
                    placeholder.classList.add('d-none');
                    quartersListWrapper.classList.remove('d-none');
                    barracksHidden.value = '';
                    accommodationRequiredMarker.style.display = 'inline';
                } else {
                    clearSelections();
                }
            }

            // Event: change of duty reporting from
            if (dutySelect) {
                dutySelect.addEventListener('change', function() {
                    clearSelections();
                    updateAccommodationUI();
                });
            }

            // Delegate click for barracks items
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('barracks-item')) {
                    // toggle active selection (single select)
                    document.querySelectorAll('.barracks-item').forEach(btn => btn.classList.remove('active'));
                    e.target.classList.add('active');
                    const id = e.target.getAttribute('data-id');
                    if (barracksHidden) barracksHidden.value = id;
                }
                if (e.target.classList.contains('quarters-item')) {
                    document.querySelectorAll('.quarters-item').forEach(btn => btn.classList.remove('active'));
                    e.target.classList.add('active');
                    const id = e.target.getAttribute('data-id');
                    if (quartersHidden) quartersHidden.value = id;
                }
            });

            // Form validation hook
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const dutyVal = dutySelect ? dutySelect.value : '';
                    if (dutyVal === 'තනිකඩ භට නිවාසයේ සිට' && !barracksHidden.value) {
                        e.preventDefault();
                        alert('කරුණාකර භට නිවාසයක් තෝරන්න');
                        return false;
                    }
                    if (dutyVal === 'නිල නිවාසයේ සිට' && !quartersHidden.value) {
                        e.preventDefault();
                        alert('කරුණාකර නිල නිවාසයක් තෝරන්න');
                        return false;
                    }
                });
            }

            // Initial paint
            updateAccommodationUI();

            // Restore existing selection from database (edit scenario)
            if (barracksHidden.value) {
                const btn = document.querySelector('.barracks-item[data-id="' + barracksHidden.value + '"]');
                if (btn) btn.classList.add('active');
            }
            if (quartersHidden.value) {
                const btn = document.querySelector('.quarters-item[data-id="' + quartersHidden.value + '"]');
                if (btn) btn.classList.add('active');
            }

            // Handle service confirmation date visibility
            const academicStatusSelect = document.getElementById('academic_status');
            const serviceConfirmationWrapper = document.getElementById('service_confirmation_date_wrapper');

            function updateServiceConfirmationVisibility() {
                if (academicStatusSelect && serviceConfirmationWrapper) {
                    if (academicStatusSelect.value === 'සේවය ස්ථිරයි') {
                        serviceConfirmationWrapper.style.display = 'block';
                    } else {
                        serviceConfirmationWrapper.style.display = 'none';
                        if (academicStatusSelect.value !== 'සේවය ස්ථිරයි') {
                            document.getElementById('service_confirmation_date').value = '';
                        }
                    }
                }
            }

            if (academicStatusSelect) {
                academicStatusSelect.addEventListener('change', updateServiceConfirmationVisibility);
                // Initial check on page load
                updateServiceConfirmationVisibility();
            }
        });
    </script>

    @push('styles')
    <style>
        .list-group-item-action:hover {
            background-color: #f8f9fa;
        }
        .list-group-item-action.active {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }
        .btn-group .btn {
            margin-right: 0.25rem;
        }
        #accommodation_selector {
            min-height: 140px;
        }
    </style>
    @endpush

    @endpush
</x-app-layout>
