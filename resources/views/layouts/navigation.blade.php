<nav x-data="{ open: false }" class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-14">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-sm font-bold tracking-tight text-slate-900 no-underline">
                        ITMS
                    </a>
                </div>

                <div class="hidden space-x-6 sm:-my-px sm:ms-8 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>
                    <x-nav-link :href="route('tickets.index')" :active="request()->routeIs('tickets.*')">
                        Tiket Aktif
                    </x-nav-link>
                    @if(auth()->user()->hasAnyRole(['admin', 'it-staff']))
                    <x-nav-link :href="route('assets.index')" :active="request()->routeIs('assets.*')">
                        Inventaris Aset
                    </x-nav-link>
                    @endif
                    @if(auth()->user()->hasAnyRole(['admin', 'it-staff', 'manager']))
                    <x-nav-link :href="route('incidents.index')" :active="request()->routeIs('incidents.*')">
                        Insiden
                    </x-nav-link>
                    <x-nav-link :href="route('change-requests.index')" :active="request()->routeIs('change-requests.*')">
                        Perubahan
                    </x-nav-link>
                    <x-nav-link :href="route('maintenance.index')" :active="request()->routeIs('maintenance.*')">
                        Pemeliharaan
                    </x-nav-link>
                    @endif
                    @if(auth()->user()->hasAnyRole(['admin', 'manager']))
                    <x-nav-link :href="route('reports.tickets')" :active="request()->routeIs('reports.*')">
                        Laporan
                    </x-nav-link>
                    @endif
                    @if(auth()->user()->hasRole('admin'))
                    <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                        Pengguna
                    </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-1.5 border border-slate-200 text-xs leading-4 font-medium rounded-md text-slate-700 bg-white hover:bg-slate-50 focus:outline-none transition">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profil Akun</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-500 hover:text-slate-700 hover:bg-slate-100 focus:outline-none transition">
                    <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-slate-200">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('tickets.index')" :active="request()->routeIs('tickets.*')">Tiket Aktif</x-responsive-nav-link>
            @if(auth()->user()->hasAnyRole(['admin', 'it-staff']))
            <x-responsive-nav-link :href="route('assets.index')" :active="request()->routeIs('assets.*')">Inventaris Aset</x-responsive-nav-link>
            @endif
            @if(auth()->user()->hasAnyRole(['admin', 'it-staff', 'manager']))
            <x-responsive-nav-link :href="route('incidents.index')" :active="request()->routeIs('incidents.*')">Insiden</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('change-requests.index')" :active="request()->routeIs('change-requests.*')">Perubahan</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('maintenance.index')" :active="request()->routeIs('maintenance.*')">Pemeliharaan</x-responsive-nav-link>
            @endif
        </div>
        <div class="pt-3 pb-2 border-t border-slate-200">
            <div class="px-4">
                <div class="font-medium text-sm text-slate-900">{{ Auth::user()->name }}</div>
                <div class="font-medium text-xs text-slate-500">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-2 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">Profil Akun</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        Keluar
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
