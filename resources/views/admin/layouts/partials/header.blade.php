
<div class="topbar">
    <nav class="navbar-custom d-flex align-items-center justify-content-between"
         id="navbar-custom">

        {{-- Tombol Sidebar --}}
        <ul class="list-unstyled topbar-nav mb-0">
            <li>
                <button class="nav-link button-menu-mobile nav-icon"
                        id="togglemenu"
                        type="button">
                    <i class="ti ti-menu-2"></i>
                </button>
            </li>
        </ul>

        {{-- Profil Admin --}}
        <ul class="list-unstyled topbar-nav mb-0">
            @auth
                <li class="dropdown" id="adminProfile">

                    <button type="button"
                            id="adminProfileToggle"
                            class="nav-link nav-user border-0 bg-transparent"
                            aria-expanded="false">

                        <div class="d-flex align-items-center">
                            <img src="{{ asset('admin/assets/images/users/user-4.jpg') }}"
                                 alt="Profil Admin"
                                 class="rounded-circle me-2 thumb-sm">

                            <div class="text-start">
                                <small class="d-none d-md-block font-11">
                                    {{ Auth::user()->role }}
                                </small>

                                <span class="d-none d-md-block fw-semibold font-12">
                                    {{ Auth::user()->name }}
                                    <i class="mdi mdi-chevron-down"></i>
                                </span>
                            </div>
                        </div>
                    </button>

                    <div id="adminProfileMenu"
                         class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">

                        <div class="px-3 py-2">
                            <strong>{{ Auth::user()->name }}</strong>
                            <br>
                            <small class="text-muted">
                                {{ Auth::user()->email }}
                            </small>
                        </div>

                        <div class="dropdown-divider"></div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="dropdown-item text-danger py-2">
                                <i class="ti ti-logout me-2"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </li>
            @endauth
        </ul>
    </nav>
</div>

{{-- JavaScript Dropdown Profil --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const profile = document.getElementById('adminProfile');
    const toggle = document.getElementById('adminProfileToggle');
    const menu = document.getElementById('adminProfileMenu');

    if (!profile || !toggle || !menu) return;

    toggle.addEventListener('click', function (event) {
        event.stopPropagation();

        const isOpen = menu.classList.contains('show');

        menu.classList.toggle('show', !isOpen);
        toggle.setAttribute('aria-expanded', String(!isOpen));
    });

    menu.addEventListener('click', function (event) {
        event.stopPropagation();
    });

    document.addEventListener('click', function () {
        menu.classList.remove('show');
        toggle.setAttribute('aria-expanded', 'false');
    });
});
</script>
