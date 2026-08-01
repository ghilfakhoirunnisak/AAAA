<!-- Header start/Menu Atas -->
<div class="header">
    <div class="header-content">
        <nav class="navbar navbar-expand">
            <div class="collapse navbar-collapse justify-content-between">
                <div class="header-left">
                    <div class="dashboard_bar">
                        @yield('page_title', 'DASHBOARD')
                        <div class="input-group search-area d-lg-inline-flex d-none"></div>
                    </div>
                </div>
                <ul class="navbar-nav header-right">
                    <li class="nav-item dropdown header-profile">
                        @php
                            $user = Auth::user();
                            $name = 'User';
                            $role = 'No Role';
                            $fotoUrl = asset('assets3/images/no-profile.jpg');
                            $userRoles = collect();

                            if ($user) {
                                $name = $user->name ?? $user->nama_penguji_eksternal ?? 'User';

                                if (method_exists($user, 'getRoleNames')) {
                                    $userRoles = $user->roles;
                                    $activeRole = session('active_role');
                                    if (!$activeRole || !$userRoles->pluck('name')->contains($activeRole)) {
                                        $activeRole = $userRoles->pluck('name')->first();
                                    }
                                    $role = $activeRole ?? 'No Role';
                                } elseif (class_basename($user) === 'PengujiEksternal') {
                                    $role = 'Penguji Eksternal';
                                }

                                if (class_basename($user) === 'PengujiEksternal' && $user->foto) {
                                    $fotoUrl = asset('storage/' . $user->foto);
                                } elseif (isset($user->mahasiswa) && $user->mahasiswa && $user->mahasiswa->foto) {
                                    $fotoUrl = asset('storage/' . $user->mahasiswa->foto);
                                } elseif (isset($user->dosen) && $user->dosen && $user->dosen->foto) {
                                    $fotoUrl = asset('storage/' . $user->dosen->foto);
                                } elseif (isset($user->karyawan) && $user->karyawan && $user->karyawan->foto) {
                                    $fotoUrl = asset('storage/' . $user->karyawan->foto);
                                }
                            }
                        @endphp
                        
                        <a class="nav-link" href="javascript:void(0)" role="button" data-bs-toggle="dropdown">
                            <div class="header-info">
                                <span class="text-black">Hello, <strong>{{ $name }}</strong></span>
                                <p class="fs-12 mb-0">{{ $role }}</p>
                            </div>
                            <img src="{{ $fotoUrl }}" width="20" alt="" style="object-fit: cover; border-radius: 50%;">
                        </a>
                        
                        <div class="dropdown-menu dropdown-menu-end">
                            <a href="{{ route('profil.index') }}" class="dropdown-item ai-icon">
                                <svg id="icon-user1" xmlns="http://www.w3.org/2000/svg" class="text-primary"
                                    width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <span class="ms-2">Profile </span>
                            </a>

                            @if ($userRoles->count() > 1)
                                <div class="dropdown-divider"></div>
                                <div class="px-3 pt-1 pb-2 text-muted"
                                    style="font-size: 10.5px; text-transform: uppercase; letter-spacing: 0.4px;">
                                    Ganti Role Aktif
                                </div>
                                @foreach ($userRoles as $r)
                                    <form action="{{ route('switch-role') }}" method="POST" class="m-0">
                                        @csrf
                                        <input type="hidden" name="role" value="{{ $r->name }}">
                                        <button type="submit"
                                            class="dropdown-item d-flex align-items-center justify-content-between {{ $role === $r->name ? 'active' : '' }}">
                                            {{ $r->name }}
                                            @if ($role === $r->name)
                                                <i class="fa fa-check text-primary ms-2"></i>
                                            @endif
                                        </button>
                                    </form>
                                @endforeach
                                <div class="dropdown-divider"></div>
                            @endif

                            <!-- Tombol Logout Aktif dengan Form POST -->
                            <a href="javascript:void(0)" class="dropdown-item ai-icon" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <svg id="icon-logout" xmlns="http://www.w3.org/2000/svg" class="text-danger"
                                    width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg>
                                <span class="ms-2">Logout </span>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</div>
<!-- Header end ti-comment-alt/Akhir Menu Atas -->
