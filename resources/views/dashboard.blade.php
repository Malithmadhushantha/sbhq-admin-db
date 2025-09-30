<x-app-layout>
    @section('page-title', 'Dashboard')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0 text-primary">Dashboard</h4>
                <small class="text-muted">SBHQ Admin Database Management System</small>
            </div>
            <div>
                <span class="badge bg-success">
                    <i class="fas fa-circle me-1" style="font-size: 0.6rem;"></i>
                    Online
                </span>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid">
        <!-- Welcome Card -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-shield-alt me-2"></i>
                            Welcome to SBHQ Admin Database
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h6 class="text-primary">Welcome, {{ Auth::user()->rank }} {{ Auth::user()->name_with_initials }}</h6>
                                <p class="mb-2">
                                    <strong>Regiment Number:</strong> {{ Auth::user()->regiment_number }}<br>
                                    <strong>Department:</strong> {{ Auth::user()->branch->branch_name ?? 'Not assigned' }}<br>
                                    <strong>Email:</strong> {{ Auth::user()->email }}
                                </p>
                                <p class="text-muted">
                                    This database system is prepared by <strong>PC 93037 SMM MADHUSHANTHA</strong>
                                    for the Administrative Department of SBHQ to manage and report all officer data
                                    including personal information, educational information, and duty information.
                                </p>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="border rounded p-3 bg-light">
                                    <h1 class="display-4 text-primary mb-0">🏛️</h1>
                                    <small class="text-muted">SBHQ</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-primary">{{ \App\Models\User::count() }}</h3>
                        <p class="card-text">Total Officers</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-info">{{ \App\Models\BranchList::count() }}</h3>
                        <p class="card-text">Departments</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-success">{{ \App\Models\PoliceRank::count() }}</h3>
                        <p class="card-text">Rank Levels</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-warning">Active</h3>
                        <p class="card-text">System Status</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Information Cards -->
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h6 class="mb-0">System Information</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li><strong>Database Name:</strong> SBHQ ADMIN DATABASE</li>
                            <li><strong>Prepared by:</strong> PC 93037 SMM MADHUSHANTHA</li>
                            <li><strong>Department:</strong> Administrative Department</li>
                            <li><strong>Purpose:</strong> Officer Data Management & Reporting</li>
                            <li><strong>Data Entry Language:</strong> Sinhala</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h6 class="mb-0">Quick Actions</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary" disabled>
                                <i class="fas fa-users me-2"></i>View All Officers
                            </button>
                            <button class="btn btn-outline-info" disabled>
                                <i class="fas fa-chart-bar me-2"></i>Generate Reports
                            </button>
                            <button class="btn btn-outline-success" disabled>
                                <i class="fas fa-user-plus me-2"></i>Add New Officer
                            </button>
                            <small class="text-muted mt-2">
                                <i class="fas fa-info-circle me-1"></i>
                                These features will be implemented in the next development phase.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
