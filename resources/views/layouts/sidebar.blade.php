<aside class="sidebar bg-white shadow-sm border-end"
       :class="sidebarOpen ? 'sidebar-expanded' : 'sidebar-collapsed'">
    <div class="sidebar-content h-100">
        <!-- Navigation Menu -->
        <nav class="sidebar-nav flex-grow-1">
            <ul class="nav flex-column p-0">
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center px-3 py-3 {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt me-3" style="width: 20px;"></i>
                        <span x-show="sidebarOpen">Dashboard</span>
                    </a>
                </li>

                <!-- Future menu items will go here -->
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center px-3 py-3 {{ request()->routeIs('officers.*') ? 'active' : '' }}" href="{{ route('officers.index') }}">
                        <i class="fas fa-users me-3" style="width: 20px;"></i>
                        <span x-show="sidebarOpen">Officer Management</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center px-3 py-3 {{ request()->routeIs('branches.*') ? 'active' : '' }}" href="{{ route('branches.index') }}">
                        <i class="fas fa-building me-3" style="width: 20px;"></i>
                        <span x-show="sidebarOpen">අංශ</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center px-3 py-3 {{ request()->routeIs('sb-units.*') ? 'active' : '' }}" href="{{ route('sb-units.index') }}">
                        <i class="fas fa-map-marker-alt me-3" style="width: 20px;"></i>
                        <span x-show="sidebarOpen">SB Units</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center px-3 py-3 disabled" href="#">
                        <i class="fas fa-star me-3" style="width: 20px;"></i>
                        <span x-show="sidebarOpen">Ranks</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
