
<nav class="navbar navbar-expand-sm bg-white border-bottom" data-bs-theme="light">
    <div class="container">

        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <x-application-logo class="d-inline-block align-text-top text-dark" width="32" height="32" />
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="{{ __('Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <div class="navbar-nav me-auto">

                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-nav-link>

                <x-nav-link :href="route('ibu.index')" :active="request()->routeIs('ibu.*')">
                    Data Ibu
                </x-nav-link>

                <x-nav-link :href="route('balita.index')" :active="request()->routeIs('balita.*')">
                    Data Balita
                </x-nav-link>

            </div>

            <div class="navbar-nav ms-auto">
                <x-dropdown align="right">
                    <x-slot name="trigger">
                        <button class="btn btn-link nav-link dropdown-toggle text-decoration-none"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                            {{ Auth::user()->name }}

                            <span class="ms-1">
                                <svg class="align-text-bottom"
                                    width="16"
                                    height="16"
                                    fill="currentColor"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">

                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </span>
                        </button>
                    </x-slot>

                    <x-slot name="content">

                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>

                    </x-slot>
                </x-dropdown>
            </div>

        </div>
    </div>
</nav>
