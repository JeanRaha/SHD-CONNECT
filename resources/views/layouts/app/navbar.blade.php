@php
$menus = [
    [
        'title' => 'Dashboard',
        'route' => 'dashboard',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18v18H3z"/></svg>'
    ],
    [
        'title' => 'Beneficiere',
        'route' => 'baneficiary.index',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor"><path d="M17 20h5V4H2v16h5"/></svg>'
    ],
    [
        'title' => 'Deplecer',
        'route' => 'displacement.index',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor"><path d="M16 14a4 4 0 10-8 0"/></svg>'
    ],
    [
        'title' => 'Rapport Emergency',
        'route' => 'emergencyreport.index',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor"><path d="M3 21h18M9 8h6"/></svg>'
    ],
    [
        'title' => 'Household',
        'route' => 'household.index',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor"><path d="M3 21h18M9 8h6"/></svg>'
    ],
    [
        'title' => 'Intervention',
        'route' => 'intervention.index',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor"><path d="M9 17v-2h6v2"/></svg>'
    ]
];
@endphp












<nav class="sticky top-0 z-50 bg-white/80 backdrop-blur border-b border-gray-200">

    <div class="md:max-w-7xl w-full mx-auto px-6">
        <div class="flex justify-between items-center h-16">

            <!-- LEFT -->
            <div class="flex items-center gap-4">

                <!-- HAMBURGER -->
                <button id="hamburgerBtn"
                        class="lg:hidden p-2 rounded-lg hover:bg-gray-100 transition bg-amber-400">
                    ☰
                </button>

                <!-- LOGO -->
                <a href="{{ route('admin.dashboard') }}"
                   class="hidden md:block text-xl font-bold text-slate-800">
                   IGREC INGENIERIE
                </a>

                <!-- SEARCH -->
                <div class="hidden md:flex items-center relative w-72 ml-6">
                    <input type="text"
                           placeholder="Search anything..."
                           class="w-full pl-10 pr-4 py-2 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 outline-none text-sm shadow-sm">

                    <span class="absolute left-3 text-gray-400">🔍</span>
                </div>

            </div>

            <!-- RIGHT -->
            <div class="flex items-center gap-4">

                <!-- NOTIFICATIONS -->
                <div class="relative">
                    <button id="notifBtn"
                        class="relative p-2 rounded-xl hover:bg-gray-100 transition">

                        🔔

                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs px-1.5 rounded-full">
                            3
                        </span>
                    </button>

                    <!-- DROPDOWN -->
                    <div id="notifDropdown"
                        class="hidden absolute right-0 mt-2 w-72 bg-white rounded-2xl shadow-xl border p-4 space-y-3">

                        <p class="font-semibold text-sm">Notifications</p>

                        <div class="text-sm text-gray-600">
                            ✔ New user registered
                        </div>

                        <div class="text-sm text-gray-600">
                            💰 Payment received
                        </div>

                        <div class="text-sm text-gray-600">
                            ⚠ Server alert
                        </div>

                    </div>
                </div>

                <!-- USER -->
                <div class="relative">

                    <button id="userBtn"
                        class="flex items-center gap-3 p-2 rounded-xl hover:bg-gray-100 transition">

                        <img src="{{ Auth::user()->profile?->avatar
                        ? asset('storage/'.Auth::user()->profile->avatar)
                        : asset('assets/avatar/default_avatar.png') }}"
                            class="w-8 h-8rounded-3xl object-cover shadow-xl transition duration-500 group-hover:scale-105"
                         alt="avatar"
                            >

                        <div class="hidden md:block text-left">
                            <p class="text-sm font-semibold text-slate-900">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ auth()->user()->role->slug ?? 'User' }}
                            </p>
                        </div>

                    </button>

                    <!-- DROPDOWN -->
                    <div id="userDropdown"
                         class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border py-2">

                        <a href="{{ route('auth.profile') }}"
                           class="block px-4 py-2 text-sm hover:bg-gray-50">
                            👤 Profile
                        </a>

                            <a href="{{ route('profiles.index') }}"
                           class="block px-4 py-2 text-sm hover:bg-gray-50">
                            ⚙ Paramètres
                        </a>

                        @if(auth()->user()->role?->slug === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="block px-4 py-2 text-sm hover:bg-gray-50">
                            🛠 Admin
                        </a>
                        @endif

                        <hr class="my-2">

                        <form method="POST" action="{{ route('auth.logout') }}">
                            @csrf
                            <button class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-red-50">
                                🚪 Logout
                            </button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>
</nav>


<!-- MOBILE SIDEBAR -->
<div id="mobileSidebar"
     class="fixed inset-y-0 left-0 w-64 bg-white shadow-xl transform -translate-x-full transition duration-300 z-50 lg:hidden">

    <div class="p-6 space-y-4">

        <h2 class="font-bold text-lg">Menu</h2>
    <!-- MENU -->
    <div class="flex-1 overflow-y-auto sidebar-scroll">
        @foreach($menus as $menu)
            <a href="{{ route($menu['route']) }}" 
            class="flex gap-2 p-2 rounded hover:bg-gray-100"> 
                <span class="icon">{!! $menu['icon'] !!}</span>
                <span>{{ $menu['title'] }}</span>
            </a>
        @endforeach
    </div>
        {{-- <a href="{{ route('clients.index') }}" class="block p-2 rounded hover:bg-gray-100">Clients</a>
        <a href="{{ route('projets.index') }}" class="block p-2 rounded hover:bg-gray-100">Projects</a>
        <a href="{{ route('profiles.index') }}" class="block p-2 rounded hover:bg-gray-100">Settings</a>
        <a href="{{ route('employees.index') }}" class="block p-2 rounded hover:bg-gray-100">Employees</a>
        <a href="{{ route('departments.index') }}" class="block p-2 rounded hover:bg-gray-100">Departments</a>
        <a href="{{ route('factures.index') }}" class="block p-2 rounded hover:bg-gray-100">Factures</a>
        <a href="{{ route('paiements.index') }}" class="block p-2 rounded hover:bg-gray-100">Paiements</a> --}}

    </div>
</div>

<!-- OVERLAY -->
<div id="overlay"
     class="fixed inset-0 bg-black/30 hidden z-40 lg:hidden"></div>


<!-- SCRIPT -->
<script>
document.addEventListener("DOMContentLoaded", () => {

    const hamburgerBtn = document.getElementById("hamburgerBtn");
    const mobileSidebar = document.getElementById("mobileSidebar");
    const overlay = document.getElementById("overlay");

    const userBtn = document.getElementById("userBtn");
    const userDropdown = document.getElementById("userDropdown");

    const notifBtn = document.getElementById("notifBtn");
    const notifDropdown = document.getElementById("notifDropdown");

    // MOBILE
    hamburgerBtn.onclick = () => {
        mobileSidebar.classList.toggle("-translate-x-full");
        overlay.classList.toggle("hidden");
    };

    overlay.onclick = () => {
        mobileSidebar.classList.add("-translate-x-full");
        overlay.classList.add("hidden");
    };

    // USER
    userBtn.onclick = (e) => {
        e.stopPropagation();
        userDropdown.classList.toggle("hidden");
        notifDropdown.classList.add("hidden");
    };

    // NOTIF
    notifBtn.onclick = (e) => {
        e.stopPropagation();
        notifDropdown.classList.toggle("hidden");
        userDropdown.classList.add("hidden");
    };

    // CLOSE OUTSIDE
    document.addEventListener("click", () => {
        userDropdown.classList.add("hidden");
        notifDropdown.classList.add("hidden");
    });

});
</script>
