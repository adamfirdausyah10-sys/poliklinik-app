<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link text-center">
        <span class="brand-text font-weight-light">Poliklinik</span>
    </a>

    <div class="sidebar">
        @auth
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="info">
                    <span class="d-block text-white">
                        <i class="fas fa-user-circle mr-1"></i>
                        {{ auth()->user()->nama }} ({{ ucfirst(auth()->user()->role) }})
                    </span>
                </div>
            </div>
        @endauth

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
                <li class="nav-item">
                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard Admin</p>
                        </a>
                    @elseif(auth()->check() && auth()->user()->role === 'dokter')
                        <a href="{{ route('dokter.dashboard') }}" class="nav-link">
                            <i class="nav-icon fas fa-stethoscope"></i>
                            <p>Dashboard Dokter</p>
                        </a>
                    @elseif(auth()->check() && auth()->user()->role === 'pasien')
                        <a href="{{ route('pasien.dashboard') }}" class="nav-link">
                            <i class="nav-icon fas fa-user-injured"></i>
                            <p>Dashboard Pasien</p>
                        </a>
                    @endif
                </li>
            </ul>
        </nav>
    </div>
</aside>
