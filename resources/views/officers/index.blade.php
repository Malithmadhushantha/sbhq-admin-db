<x-app-layout>
    @section('page-title', 'Officer Management')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0 text-primary">නිලධාරී කළමනාකරණය</h4>
                <small class="text-muted">Officer Management System</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('officers.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>නව නිලධාරියෙකු එකතු කරන්න
                </a>
                <button class="btn btn-outline-primary" onclick="window.location.reload()">
                    <i class="fas fa-sync me-2"></i>නිලධාරීන් නැවත ලැයිස්තුගත කරන්න
                </button>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid">
        <!-- Search and Filter Section -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="fas fa-search me-2"></i>සෙවීම සහ පෙරහන්
                </h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('officers.index') }}">
                    <div class="row g-3">
                        <!-- Search Field -->
                        <div class="col-md-4">
                            <label for="search" class="form-label">සෙවීම</label>
                            <input type="text" class="form-control" id="search" name="search"
                                   value="{{ request('search') }}"
                                   placeholder="රෙජිමේන්තු අංකය, නම, හැඳුනුම්පත් අංකය">
                        </div>

                        <!-- Rank Filter -->
                        <div class="col-md-2">
                            <label for="rank_filter" class="form-label">නිලය</label>
                            <select class="form-select" id="rank_filter" name="rank_filter">
                                <option value="">සියල්ල</option>
                                @foreach($ranks as $rank)
                                    <option value="{{ $rank->id }}" {{ request('rank_filter') == $rank->id ? 'selected' : '' }}>
                                        {{ $rank->sinhala_rank }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Location Filter -->
                        <div class="col-md-2">
                            <label for="location_filter" class="form-label">ස්ථානය</label>
                            <select class="form-select" id="location_filter" name="location_filter">
                                <option value="">සියල්ල</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location }}" {{ request('location_filter') == $location ? 'selected' : '' }}>
                                        {{ $location }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Branch Filter -->
                        <div class="col-md-2">
                            <label for="branch_filter" class="form-label">අංශය</label>
                            <select class="form-select" id="branch_filter" name="branch_filter">
                                <option value="">සියල්ල</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ request('branch_filter') == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->branch_name_sinhala }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Officer Status Filter -->
                        <div class="col-md-2">
                            <label for="officer_status_filter" class="form-label">නිලධාරී තත්ත්වය</label>
                            <select class="form-select" id="officer_status_filter" name="officer_status_filter">
                                <option value="">සියල්ල</option>
                                <option value="රාජකාරි" {{ request('officer_status_filter') == 'රාජකාරි' ? 'selected' : '' }}>රාජකාරි</option>
                                <option value="පුද්ගලික නිවාඩු" {{ request('officer_status_filter') == 'පුද්ගලික නිවාඩු' ? 'selected' : '' }}>පුද්ගලික නිවාඩු</option>
                                <option value="හිලව් නිවාඩු" {{ request('officer_status_filter') == 'හිලව් නිවාඩු' ? 'selected' : '' }}>හිලව් නිවාඩු</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-search me-1"></i>සෙවීම
                            </button>
                            <a href="{{ route('officers.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>මකන්න
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Officers Table -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0">
                    <i class="fas fa-users me-2"></i>නිලධාරීන්ගේ ලැයිස්තුව
                    <span class="badge bg-light text-primary ms-2">{{ $officers->total() }} නිලධාරීන්</span>
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>නිලය</th>
                                <th>රෙජිමේන්තු අංකය</th>
                                <th>නම සමඟ මුලකුරු</th>
                                <th>අනුයුක්ත අංශය</th>
                                <th>දුරකථන අංකය</th>
                                <th>ජාතික හැඳුනුම්පත</th>
                                <th>නිලධාරී තත්ත්වය</th>
                                <th>ලබා ගත හැකි තත්ත්වය</th>
                                <th width="120">ක්‍රියාමාර්ග</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($officers as $officer)
                                <tr>
                                    <td>
                                        <span class="badge bg-primary">{{ $officer->policeRank->sinhala_rank }}</span>
                                    </td>
                                    <td><strong>{{ $officer->office_number }}</strong></td>
                                    <td>{{ $officer->name_with_initials_sinhala }}</td>
                                    <td>{{ $officer->branch->branch_name_sinhala }}</td>
                                    <td>{{ $officer->mobile_number }}</td>
                                    <td>{{ $officer->national_id }}</td>
                                    <td>
                                        <span class="badge bg-{{ $officer->officer_status == 'රාජකාරි' ? 'success' : 'warning' }}">
                                            {{ $officer->officer_status }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $officer->officer_availability_status == 'රාජකාරි' ? 'success' : 'secondary' }}">
                                            {{ $officer->officer_availability_status }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('officers.show', $officer) }}" class="btn btn-sm btn-outline-primary" title="දර්ශනය">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('officers.edit', $officer) }}" class="btn btn-sm btn-outline-warning" title="සංස්කරණය">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">නිලධාරීන් කිසිවක් හමු නොවීය</p>
                                        <a href="{{ route('officers.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i>පළමු නිලධාරියා එකතු කරන්න
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($officers->hasPages())
                    <div class="card-footer">
                        {{ $officers->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
