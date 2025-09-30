<x-app-layout>
    @section('page-title', 'SB Units Management')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0 text-primary">SB යුනිට් කළමනාකරණය</h4>
                <small class="text-muted">Special Branch Units Management</small>
            </div>
            <div>
                <a href="{{ route('sb-units.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add New SB Unit
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>SB යුනිට් ලැයිස්තුව</h6>
            </div>
            <div class="card-body">
                @if($sbUnits->count() > 0)
                    <!-- Filters Section -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label for="provinceFilter" class="form-label">යුනිට් එක අයත් පළාත</label>
                            <select class="form-select" id="provinceFilter">
                                <option value="">සියලු පළාත්</option>
                                @php
                                    $provinces = \App\Models\SBUnit::getProvinces();
                                    $uniqueProvinces = $sbUnits->pluck('province')->unique()->sort();
                                @endphp
                                @foreach($uniqueProvinces as $province)
                                    <option value="{{ $province }}">{{ $province }} - {{ $provinces[$province] ?? '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="oicFilter" class="form-label">පළාත් ඕ අයිසි යටතේ ද</label>
                            <select class="form-select" id="oicFilter">
                                <option value="">සියලුම</option>
                                <option value="ඔව්">ඔව්</option>
                                <option value="නැත">නැත</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="searchFilter" class="form-label">සෙවුම</label>
                            <input type="text" class="form-control" id="searchFilter" placeholder="යුනිට් නම හෝ කෝඩ් එක සෙවීම">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover" id="sbUnitsTable">
                            <thead class="table-light">
                                <tr>
                                    <th>යුනිට් කෝඩ් එක</th>
                                    <th>යුනිට් එකේ නම සිංහලෙන්</th>
                                    <th>යුනිට් එකේ දුරකථන අංකය</th>
                                    <th>ස්ථානාධිපතිගේ නිලය හා නම</th>
                                    <th class="text-center">ඇක්ෂන්</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sbUnits as $unit)
                                    <tr data-province="{{ $unit->province }}" data-oic="{{ $unit->under_provincial_oic }}" data-search="{{ strtolower($unit->unit_name_sinhala . ' ' . $unit->unit_name_english . ' ' . $unit->unit_code) }}">
                                        <td>
                                            <span class="badge bg-secondary">{{ $unit->unit_code }}</span>
                                            @php
                                                $provinces = \App\Models\SBUnit::getProvinces();
                                                $sinhalaProvince = $provinces[$unit->province] ?? '';
                                            @endphp
                                            <br>
                                            <small class="text-muted">{{ $unit->province }} - {{ $sinhalaProvince }}</small>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $unit->unit_name_sinhala }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $unit->unit_name_english }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="tel:{{ $unit->unit_telephone }}" class="text-decoration-none">
                                                <i class="fas fa-phone me-1"></i>{{ $unit->unit_telephone }}
                                            </a>
                                        </td>
                                        <td>
                                            <div>
                                                {{ $unit->officer_in_charge_rank_name }}
                                                <br>
                                                <small class="text-muted">
                                                    @if($unit->under_provincial_oic == 'ඔව්')
                                                        <span class="badge bg-success">පළාත් ඕ අයිසි යටතේ</span>
                                                    @else
                                                        <span class="badge bg-danger">පළාත් ඕ අයිසි යටතේ නොමැත</span>
                                                    @endif
                                                </small>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('sb-units.show', $unit) }}"
                                                   class="btn btn-sm btn-outline-primary" title="බලන්න">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('sb-units.edit', $unit) }}"
                                                   class="btn btn-sm btn-outline-warning" title="සංස්කරණය">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('sb-units.destroy', $unit) }}"
                                                      method="POST" class="d-inline"
                                                      onsubmit="return confirm('ඔබට මෙම SB යුනිට් එක මකා දැමීමට අවශ්‍ය බව විශ්වාසද?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="මකා දමන්න">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">කිසිදු SB යුනිට් එකක් සොයා ගත නොහැක</h5>
                        <p class="text-muted">නව SB යුනිට් එකක් එකතු කිරීමට ඉහත "Add New SB Unit" බොත්තම ක්ලික් කරන්න.</p>
                        <a href="{{ route('sb-units.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add New SB Unit
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const provinceFilter = document.getElementById('provinceFilter');
            const oicFilter = document.getElementById('oicFilter');
            const searchFilter = document.getElementById('searchFilter');
            const tableRows = document.querySelectorAll('#sbUnitsTable tbody tr');

            function filterTable() {
                const provinceValue = provinceFilter.value.toLowerCase();
                const oicValue = oicFilter.value;
                const searchValue = searchFilter.value.toLowerCase();

                let visibleCount = 0;

                tableRows.forEach(row => {
                    const province = row.dataset.province.toLowerCase();
                    const oic = row.dataset.oic;
                    const searchText = row.dataset.search;

                    const provinceMatch = !provinceValue || province.includes(provinceValue);
                    const oicMatch = !oicValue || oic === oicValue;
                    const searchMatch = !searchValue || searchText.includes(searchValue);

                    if (provinceMatch && oicMatch && searchMatch) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Show/hide no results message
                const tbody = document.querySelector('#sbUnitsTable tbody');
                let noResultsRow = document.querySelector('#noResultsRow');
                
                if (visibleCount === 0) {
                    if (!noResultsRow) {
                        noResultsRow = document.createElement('tr');
                        noResultsRow.id = 'noResultsRow';
                        noResultsRow.innerHTML = `
                            <td colspan="5" class="text-center py-4">
                                <i class="fas fa-search fa-2x text-muted mb-2"></i>
                                <h6 class="text-muted">සෙවුම් ප්‍රතිඵල සොයා ගත නොහැක</h6>
                                <p class="text-muted mb-0">වෙනත් සෙවුම් කොන්දේසි භාවිතා කර උත්සාහ කරන්න.</p>
                            </td>
                        `;
                        tbody.appendChild(noResultsRow);
                    }
                    noResultsRow.style.display = '';
                } else if (noResultsRow) {
                    noResultsRow.style.display = 'none';
                }
            }

            // Add event listeners
            provinceFilter.addEventListener('change', filterTable);
            oicFilter.addEventListener('change', filterTable);
            searchFilter.addEventListener('input', filterTable);

            // Clear filters function
            window.clearFilters = function() {
                provinceFilter.value = '';
                oicFilter.value = '';
                searchFilter.value = '';
                filterTable();
            };
        });
    </script>
</x-app-layout>
