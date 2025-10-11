<aside class="w-64 bg-biru fixed top-0 left-0 h-screen flex flex-col justify-between z-50 shadow-md">
    <div>
        <!-- Logo -->
        <div class="px-6 py-6 border-b border-gray-500">
            <img src="{{ asset('logoadmin.png') }}" alt="Logo" class="h-16">
            <p class="mt-2 text-sm font-semibold">PT. Kampung Inggris Pontianak</p>
        </div>

        <!-- Menu -->
        <nav class="px-6 py-4 space-y-4">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-2 font-semibold {{ request()->routeIs('admin.dashboard') ? 'text-primary' : 'text-secondary' }} hover:text-secondary">
                <i class="fas fa-home"></i> Dashboard
            </a>

            <a href="{{ route('admin.absensi') }}"
               class="flex items-center gap-2 font-semibold {{ request()->routeIs('admin.absensi') ? 'text-primary' : 'text-secondary' }} hover:text-secondary">
                <i class="fas fa-clipboard-list"></i> Absensi
            </a>

            <a href="{{ route('admin.program') }}"
               class="flex items-center gap-2 font-semibold {{ request()->routeIs('admin.program') ? 'text-primary' : 'text-secondary' }} hover:text-secondary">
                <i class="fas fa-clipboard-list"></i> Program
            </a>
        </nav>
    </div>

    <!-- User info + Logout -->
    <div class="px-6 py-4 border-t border-gray-500 space-y-3">
        <div class="flex items-center gap-2">
            <i class="fas fa-user-circle text-2xl"></i>
            <div>
                @if(Session::has('admin'))
                    <p class="font-semibold">{{ Session::get('admin.name') }}</p>
                    <p class="text-xs text-gray-600">{{ Session::get('admin.email') }}</p>
                @else
                    <p class="font-semibold">admin1</p>
                    <p class="text-xs text-gray-600">admin1@example.com</p>
                @endif
            </div>
        </div>

        <!-- Logout Button -->
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="flex items-center gap-2 font-semibold text-red-600 hover:text-red-800 w-full text-left">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>
</aside>
