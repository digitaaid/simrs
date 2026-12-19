<nav class="main-header navbar
    {{ config('adminlte.classes_topnav_nav', 'navbar-expand') }}
    {{ config('adminlte.classes_topnav', 'navbar-white navbar-light') }}">

    {{-- Navbar left links --}}
    <ul class="navbar-nav">
        {{-- Left sidebar toggler link --}}
        @include('adminlte::partials.navbar.menu-item-left-sidebar-toggler')

        {{-- Configured left links --}}
        @each('adminlte::partials.navbar.menu-item', $adminlte->menu('navbar-left'), 'item')

        {{-- Custom left links --}}
        @yield('content_top_nav_left')
    </ul>

    {{-- Navbar right links --}}
    <ul class="navbar-nav ml-auto">
        {{-- UI Mode Switcher (Livewire -> RILT) --}}
        @auth
            <li class="nav-item d-flex align-items-center mr-1">
                <form method="POST" action="{{ route('ui-mode.switch') }}" class="m-0">
                    @csrf
                    <input type="hidden" name="mode" value="{{ \App\Support\UiMode::MODE_RILT }}">
                    <input type="hidden" name="from" value="{{ request()->path() }}">
                    <button type="submit"
                        class="btn btn-sm btn-outline-primary d-inline-flex align-items-center"
                        title="Beralih ke Mode RILT (React + Inertia)">
                        <i class="fas fa-bolt mr-1"></i>
                        <span class="d-none d-sm-inline">Mode RILT</span>
                    </button>
                </form>
            </li>
        @endauth

        {{-- Custom right links --}}
        @yield('content_top_nav_right')

        {{-- Configured right links --}}
        @each('adminlte::partials.navbar.menu-item', $adminlte->menu('navbar-right'), 'item')

        {{-- User menu link --}}
        @if(Auth::user())
            @if(config('adminlte.usermenu_enabled'))
                @include('adminlte::partials.navbar.menu-item-dropdown-user-menu')
            @else
                @include('adminlte::partials.navbar.menu-item-logout-link')
            @endif
        @endif

        {{-- Right sidebar toggler link --}}
        @if(config('adminlte.right_sidebar'))
            @include('adminlte::partials.navbar.menu-item-right-sidebar-toggler')
        @endif
    </ul>

</nav>
