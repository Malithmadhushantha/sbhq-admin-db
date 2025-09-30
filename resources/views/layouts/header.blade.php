<header class="header bg-primary text-white shadow-sm" style="background-color: #034c6b !important;">
    <div class="d-flex align-items-center justify-content-between px-4 py-1">
        <!-- Left side: Sidebar toggle and page title -->
        <div class="d-flex align-items-center">
            <button class="btn btn-link text-white p-0 me-3"
                    @click="toggleSidebar()"
                    style="font-size: 1.2rem;">
                <i class="fas fa-bars"></i>
            </button>
            <h5 class="mb-0 fw-bold">
                @yield('page-title', 'Dashboard')
            </h5>
        </div>

        <!-- Right side: User info and dropdown -->
        @auth
        <div class="dropdown">
            <button class="btn btn-link text-white text-decoration-none dropdown-toggle d-flex align-items-center"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                <div class="me-3 text-end d-none d-md-block">
                    <div class="fw-bold">{{ Auth::user()->rank }} {{ Auth::user()->name_with_initials }}</div>
                    <small class="opacity-75">{{ Auth::user()->regiment_number }}</small>
                </div>
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center"
                     style="width: 40px; height: 40px;">
                    @if(Auth::user()->profile_picture)
                        <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}"
                             alt="Profile"
                             class="rounded-circle"
                             style="width: 36px; height: 36px; object-fit: cover;">
                    @else
                        <i class="fas fa-user text-primary"></i>
                    @endif
                </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow">
                <li>
                    <h6 class="dropdown-header">
                        {{ Auth::user()->rank }} {{ Auth::user()->name_with_initials }}
                        <br><small class="text-muted">{{ Auth::user()->regiment_number }}</small>
                    </h6>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                        <i class="fas fa-user-cog me-2"></i>Profile
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a class="dropdown-item text-danger"
                           href="{{ route('logout') }}"
                           onclick="event.preventDefault(); this.closest('form').submit();">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a>
                    </form>
                </li>
            </ul>
        </div>
        @endauth
    </div>
</header>
