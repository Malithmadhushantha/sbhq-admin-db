<x-guest-layout>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header text-center">
                        <!-- Police Logo -->
                        <div class="police-logo mx-auto mb-3" style="
                            width: 80px;
                            height: 80px;
                            background: linear-gradient(145deg, #ffd700, #ffed4e);
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3);
                            border: 3px solid rgba(255, 255, 255, 0.2);
                        ">
                            <i class="fas fa-shield-alt" style="font-size: 2.5rem; color: #1a237e; text-shadow: 1px 1px 2px rgba(0,0,0,0.2);"></i>
                        </div>
                        <h4 class="mb-0">Police Officer Registration</h4>
                        <small class="text-muted">SBHQ Admin Database</small>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="row">
                                <!-- Rank -->
                                <div class="col-md-6 mb-3">
                                    <label for="rank" class="form-label">Rank *</label>
                                    <select id="rank" name="rank" class="form-select @error('rank') is-invalid @enderror" required>
                                        <option value="">Select Rank</option>
                                        @foreach(\App\Models\PoliceRank::orderBy('rank_order')->get() as $rank)
                                            <option value="{{ $rank->english_rank }}" {{ old('rank') == $rank->english_rank ? 'selected' : '' }}>
                                                {{ $rank->english_rank }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('rank')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Regiment Number -->
                                <div class="col-md-6 mb-3">
                                    <label for="regiment_number" class="form-label">Regiment Number *</label>
                                    <input type="text" id="regiment_number" name="regiment_number"
                                           class="form-control @error('regiment_number') is-invalid @enderror"
                                           value="{{ old('regiment_number') }}" required placeholder="e.g., 93037">
                                    @error('regiment_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Name with Initials -->
                            <div class="mb-3">
                                <label for="name_with_initials" class="form-label">Name with Initials *</label>
                                <input type="text" id="name_with_initials" name="name_with_initials"
                                       class="form-control @error('name_with_initials') is-invalid @enderror"
                                       value="{{ old('name_with_initials') }}" required
                                       placeholder="Enter name in Sinhala (e.g., SMM Madhushantha)">
                                @error('name_with_initials')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Full Name (English) -->
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name (English)</label>
                                <input type="text" id="name" name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}" placeholder="Optional: Full name in English">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Branch -->
                            <div class="mb-3">
                                <label for="branch_id" class="form-label">Attached Department *</label>
                                <select id="branch_id" name="branch_id" class="form-select @error('branch_id') is-invalid @enderror" required>
                                    <option value="">Select Department</option>
                                    @foreach(\App\Models\BranchList::all() as $branch)
                                        <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->branch_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('branch_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <!-- Email -->
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" id="email" name="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Phone Number -->
                                <div class="col-md-6 mb-3">
                                    <label for="phone_number" class="form-label">Phone Number</label>
                                    <input type="text" id="phone_number" name="phone_number"
                                           class="form-control @error('phone_number') is-invalid @enderror"
                                           value="{{ old('phone_number') }}" placeholder="e.g., 0771234567">
                                    @error('phone_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <!-- Password -->
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label">Password *</label>
                                    <input type="password" id="password" name="password"
                                           class="form-control @error('password') is-invalid @enderror" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Confirm Password -->
                                <div class="col-md-6 mb-3">
                                    <label for="password_confirmation" class="form-label">Confirm Password *</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                           class="form-control" required>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('login') }}" class="text-decoration-none">
                                    Already registered? Login here
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    Register Officer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
