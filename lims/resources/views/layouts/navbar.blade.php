<nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <div class="flex-shrink-0 inline-flex items-center justify-center w-10 h-10 bg-blue-700 rounded-lg mr-3">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <span class="font-semibold text-gray-900 tracking-tight">LIMS Labkesmas</span>
                <span class="ml-2 text-xs font-medium text-blue-700 bg-blue-100 px-2 py-1 rounded">Kalbar</span>
            </div>

            <div class="flex items-center space-x-4">
                <div class="ml-3 relative">
                    <div class="flex items-center cursor-pointer">
                        <span class="mr-2 text-sm font-medium text-gray-700 hidden sm:block">
                            {{ auth()->user()->name }}
                        </span>
                        <span class="text-xs text-gray-500 hidden sm:block">{{ optional(auth()->user()->role)->name }}</span>
                        <img class="w-8 h-8 rounded-full bg-gray-200" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=random">
                    </div>
                    <div class="absolute right-0 mt-2 w-48 origin-top-right rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none hidden" id="user-dropdown">
                        <div class="px-4 py-2 border-b border-gray-200">
                            <p class="text-sm font-medium text-gray-900">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ optional(auth()->user()->role)->name }} • NIP: {{ auth()->user()->nip ?? '-' }}</p>
                        </div>
                        <div class="py-1">
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Dashboard</a>
                            <div class="border-t border-gray-100"></div>
                            <form method="POST" action="{{ route('logout') }}" class="block">@csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Keluar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<div class="bg-gray-50 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center py-4 overflow-x-auto md:overflow-visible">
            <a href="{{ route('dashboard') }}" class="flex items-center whitespace-nowrap px-3 py-2 text-sm font-medium rounded-md bg-blue-600 text-white mr-2 mb-2 md:mb-0">Dashboard</a>

            @php $roleSlug = optional(auth()->user()->role)->slug; @endphp

            @if ($roleSlug === 'admin_sistem')
                <a href="{{ route('admin.roles.index') }}" class="flex items-center whitespace-nowrap px-3 py-2 text-sm font-medium rounded-md bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 mr-2 mb-2 md:mb-0">Manajemen Peran</a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center whitespace-nowrap px-3 py-2 text-sm font-medium rounded-md bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 mr-2 mb-2 md:mb-0">Manajemen Pengguna</a>
                <a href="{{ route('admin.customers.index') }}" class="flex items-center whitespace-nowrap px-3 py-2 text-sm font-medium rounded-md bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 mr-2 mb-2 md:mb-0">Customer</a>
                <a href="{{ route('admin.sample-categories.index') }}" class="flex items-center whitespace-nowrap px-3 py-2 text-sm font-medium rounded-md bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 mr-2 mb-2 md:mb-0">Kategori Sampel</a>
            @endif

            @if (in_array($roleSlug, ['analis', 'penyelia', 'manajer_teknis', 'kasi_kesmas', 'manajer_mutu', 'admin_sistem']))
                <a href="#" class="flex items-center whitespace-nowrap px-3 py-2 text-sm font-medium rounded-md bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 mr-2 mb-2 md:mb-0">Input Hasil Uji</a>
            @endif

            @if (in_array($roleSlug, ['penyelia', 'manajer_teknis', 'kasi_kesmas', 'admin_sistem']))
                <a href="#" class="flex items-center whitespace-nowrap px-3 py-2 text-sm font-medium rounded-md bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 mr-2 mb-2 md:mb-0">Verifikasi</a>
            @endif

            @if (in_array($roleSlug, ['manajer_teknis', 'kasi_kesmas', 'admin_sistem']))
                <a href="#" class="flex items-center whitespace-nowrap px-3 py-2 text-sm font-medium rounded-md bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 mr-2 mb-2 md:mb-0">Validasi Teknis</a>
            @endif

            @if (in_array($roleSlug, ['kasi_kesmas', 'admin_sistem']))
                <a href="#" class="flex items-center whitespace-nowrap px-3 py-2 text-sm font-medium rounded-md bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 mr-2 mb-2 md:mb-0">Pengesahan LHU</a>
            @endif

            @if (in_array($roleSlug, ['manajer_mutu', 'admin_sistem', 'penyelia', 'manajer_teknis', 'kasi_kesmas']))
                <a href="#" class="flex items-center whitespace-nowrap px-3 py-2 text-sm font-medium rounded-md bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 mr-2 mb-2 md:mb-0">Laporan MS/TMS</a>
            @endif

            <div class="flex-1 min-w-0"></div>
        </div>
    </div>
</div>