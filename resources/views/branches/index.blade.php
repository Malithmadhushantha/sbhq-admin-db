<x-app-layout>
    @section('page-title', 'Branch Management')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0 text-primary">අංශ කළමනාකරණය</h4>
                <small class="text-muted">Branch Management</small>
            </div>
            <div>
                <a href="{{ route('branches.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>නව අංශයක් එකතු කරන්න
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
                <h6 class="mb-0"><i class="fas fa-building me-2"></i>අංශ ලැයිස්තුව</h6>
            </div>
            <div class="card-body">
                @if($branches->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>අංශයේ නම</th>
                                    <th>අංශය පිහිටි ස්ථානය</th>
                                    <th>අංශයේ කෙටි කේතය</th>
                                    <th>අංශයේ ඉමේල් ලිපිනය</th>
                                    <th>අංශයේ දුරකථන අංකය</th>
                                    <th class="text-center">අනුයුක්ත නිලධාරින් සංඛ්‍යාව</th>
                                    <th class="text-center">ඇක්ෂන්</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($branches as $branch)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $branch->branch_name_sinhala }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $branch->branch_name }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                {{ $branch->branch_location_sinhala ?? '-' }}
                                                @if($branch->branch_location_english)
                                                    <br>
                                                    <small class="text-muted">{{ $branch->branch_location_english }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if($branch->branch_code)
                                                <span class="badge bg-secondary">{{ $branch->branch_code }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($branch->branch_email)
                                                <a href="mailto:{{ $branch->branch_email }}" class="text-decoration-none">
                                                    <i class="fas fa-envelope me-1"></i>{{ $branch->branch_email }}
                                                </a>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($branch->branch_telephone)
                                                <a href="tel:{{ $branch->branch_telephone }}" class="text-decoration-none">
                                                    <i class="fas fa-phone me-1"></i>{{ $branch->branch_telephone }}
                                                </a>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info">{{ $branch->officers_count }} නිලධාරි</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('branches.show', $branch) }}"
                                                   class="btn btn-sm btn-outline-primary" title="බලන්න">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('branches.edit', $branch) }}"
                                                   class="btn btn-sm btn-outline-warning" title="සංස්කරණය">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @if($branch->officers_count == 0)
                                                    <form action="{{ route('branches.destroy', $branch) }}"
                                                          method="POST" class="d-inline"
                                                          onsubmit="return confirm('ඔබට මෙම අංශය මකා දැමීමට අවශ්‍ය බව විශ්වාසද?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="මකා දමන්න">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-building fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">කිසිදු අංශයක් සොයා ගත නොහැක</h5>
                        <p class="text-muted">නව අංශයක් එකතු කිරීමට ඉහත "නව අංශයක් එකතු කරන්න" බොත්තම ක්ලික් කරන්න.</p>
                        <a href="{{ route('branches.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>නව අංශයක් එකතු කරන්න
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
