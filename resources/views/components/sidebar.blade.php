<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <!--begin::Brand Link-->
        <a href="/" class="brand-link">
            <!--begin::Brand Image-->
            <img src="{{ asset('template/assets/img/AdminLTELogo.png') }}" alt="AdminLTE Logo"
                class="brand-image opacity-75 shadow" />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">AdminLTE 4</span>
            <!--end::Brand Text-->
        </a>
        <!--end::Brand Link-->
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation"
                aria-label="Main navigation" data-accordion="false" id="navigation">

                {{-- ====================== LATIHAN ====================== --}}
                @php
                    $isLatihanActive = Request::is('pendaftaran*') || Request::is('index2*') || Request::is('index3*');
                @endphp
                <li class="nav-header">MENU LATIHAN</li>
                <li class="nav-item {{ $isLatihanActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $isLatihanActive ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Master Latihan <i class="nav-arrow bi bi-chevron-right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('pendaftaran') }}"
                                class="nav-link {{ Request::is('pendaftaran*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Latihan 1</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('index2') }}"
                                class="nav-link {{ Request::is('index2*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Latihan 2</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('index3') }}"
                                class="nav-link {{ Request::is('index3*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>CRUD PRODUCT</p>
                            </a>
                        </li>
                    </ul>
                </li>
                {{-- ====================== END LATIHAN ====================== --}}
                <li class="nav-item">
                    <a href="./generate/theme.html" class="nav-link">
                        <i class="nav-icon bi bi-palette"></i>
                        <p>Theme Generate</p>
                    </a>
                </li>

                <li class="nav-header">MENU TUGAS</li>
                {{-- <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-box-arrow-in-right"></i>
                        <p>
                            Auth
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-box-arrow-in-right"></i>
                                <p>
                                    Version 1
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="./examples/login.html" class="nav-link">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Login</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="./examples/register.html" class="nav-link">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Register</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-box-arrow-in-right"></i>
                                <p>
                                    Version 2
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="./examples/login-v2.html" class="nav-link">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Login</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="./examples/register-v2.html" class="nav-link">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Register</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="./examples/lockscreen.html" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Lockscreen</p>
                            </a>
                        </li>
                    </ul>
                </li> --}}
                {{-- ====================== TUGAS ====================== --}}
                @php
                    $isTugasActive = Request::is('inputmhs*') || Request::is('dosen*');
                @endphp

                <li class="nav-item {{ $isTugasActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $isTugasActive ? 'active' : '' }}">
                        <i class="nav-icon bi bi-box-seam-fill"></i>
                        <p> Menu Tugas <i class="nav-arrow bi bi-chevron-right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('biodata.index') }}"
                                class="nav-link {{ Request::is('biodata*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>(P2) Biodata </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('mahasiswa.create') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>(P4) Passing Request Data</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('dosen.index') }}"
                                class="nav-link {{ Request::is('dosen*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>(P5) Dosen </p>
                            </a>
                        </li>
                    </ul>
                </li>
                {{-- ====================== END TUGAS ====================== --}}


                <li class="nav-header">QUIZ UTS</li>
                <li class="nav-item">
                    <a href="{{ route('buku.index') }}" class="nav-link">
                        <i class="nav-icon bi bi-book"></i>
                        <p>BUKU</p>
                    </a>
                </li>
                <li class="nav-header">UJIAN UTS</li>
                <li class="nav-item">
                    <a href="{{route('pelanggan.index')}}" class="nav-link">
                        <i class="nav-icon bi bi-download"></i>
                        <p>Pelanggan (PLN)</p>
                    </a>
                </li>

                <li class="nav-header">UJIAN UAS</li>
                <li class="nav-item">
                    <a href="./docs/layout.html" class="nav-link">
                        <i class="nav-icon bi bi-grip-horizontal"></i>
                        <p>Layout</p>
                    </a>
                </li>
                <li class="nav-header">PROYEK AKHIR</li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-circle-fill"></i>
                        <p>Level 1</p>
                    </a>
                </li>
                <li class="nav-header">KELUAR</li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-circle-fill"></i>
                        <p>Logout</p>
                    </a>
                </li>
            </ul>
            <!--end::Sidebar Menu-->
        </nav>
    </div>
    <!--end::Sidebar Wrapper-->
</aside>
