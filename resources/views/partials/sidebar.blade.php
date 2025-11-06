<nav>
    <div class="logo-name">
        <span class="logo_name">
            <img width="200px" src="/images/logo.svg" alt="">
        </span>
    </div>

    <div class="menu-items">
        <ul class="nav-links">

            {{-- ================= ADMIN ================= --}}
            @if (session('is_admin'))
                <li>
                    <a href="{{ route('admin.index') }}" class="{{ Request::is('admin') ? 'active' : '' }}">
                        <i class="uil uil-estate"></i>
                        <span class="link-name">Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.nasabah.index') }}"
                        class="{{ Request::is('admin/nasabah*') ? 'active' : '' }}">
                        <i class="uil uil-user-check"></i>
                        <span class="link-name">Data Nasabah</span>
                    </a>
                </li>
            @endif

        </ul>

        {{-- ================= FOOTER (Logout & Mode) ================= --}}
        <ul class="logout-mode">
            @if (session('is_admin') || session('is_user'))
                <li>
                    <a href="{{ route('logout') }}">
                        <i class="uil uil-signout"></i>
                        <span class="link-name">Logout</span>
                    </a>
                </li>
            @endif

            <li class="mode">
                <a href="#">
                    <i class="uil uil-moon"></i>
                    <span class="link-name">Dark Mode</span>
                </a>
                <div class="mode-toggle">
                    <span class="switch"></span>
                </div>
            </li>
        </ul>
    </div>
</nav>
