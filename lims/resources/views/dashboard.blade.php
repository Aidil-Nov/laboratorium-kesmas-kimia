<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard - LIMS Labkesmas</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 min-h-screen">
        @include('layouts.navbar')

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">
                Dashboard
                <span class="ml-3 text-sm font-normal text-gray-500">
                    @php
                        $roleSlug = optional(auth()->user()->role)->slug;
                        echo '(' . ucfirst($roleSlug) . ')';
                    @endphp
                </span>
            </h1>

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="mb-6 p-4 rounded-lg bg-green-100 border border-green-400 text-green-700">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 p-4 rounded-lg bg-red-100 border border-red-400 text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white p-6 rounded-lg shadow border border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total Sampel</h3>
                    <p class="text-3xl font-bold text-gray-900 mt-2">0</p>
                    <p class="text-sm text-gray-500 mt-1">Bulan ini</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow border border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Status MS</h3>
                    <p class="text-3xl font-bold text-green-600 mt-2">0%</p>
                    <p class="text-sm text-gray-500 mt-1">Memenuhi syarat</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow border border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Revisi</h3>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">0</p>
                    <p class="text-sm text-gray-500 mt-1">Butuh perbaikan</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow border border-gray-200">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Menu Cepat</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @php $roleSlug = optional(auth()->user()->role)->slug; @endphp

                    @if ($roleSlug === 'admin_sistem')
                        <a href="{{ route('admin.users.index') }}" class="p-3 bg-blue-50 rounded-lg hover:bg-blue-100 border border-blue-100 flex items-center">
                            <span class="w-8 h-8 rounded bg-blue-200 flex items-center justify-center text-blue-700 mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            </span>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Manajemen Pengguna</p>
                                <p class="text-xs text-gray-500">Kelola akun dan role</p>
                            </div>
                        </a>
                    @endif

                    @if (in_array($roleSlug, ['analis', 'admin_sistem']))
                        <a href="#" class="p-3 bg-green-50 rounded-lg hover:bg-green-100 border border-green-100 flex items-center">
                            <span class="w-8 h-8 rounded bg-green-200 flex items-center justify-center text-green-700 mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </span>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Input Hasil Uji</p>
                                <p class="text-xs text-gray-500">Masukkan data pengujian</p>
                            </div>
                        </a>
                    @endif

                    @if (in_array($roleSlug, ['penyelia', 'manajer_teknis', 'kasi_kesmas', 'admin_sistem']))
                        <a href="#" class="p-3 bg-purple-50 rounded-lg hover:bg-purple-100 border border-purple-100 flex items-center">
                            <span class="w-8 h-8 rounded bg-purple-200 flex items-center justify-center text-purple-700 mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </span>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Verifikasi</p>
                                <p class="text-xs text-gray-500">Setujui atau revisi</p>
                            </div>
                        </a>
                    @endif

                    @if ($roleSlug === 'admin_sistem')
                        <a href="{{ route('admin.customers.index') }}" class="p-3 bg-indigo-50 rounded-lg hover:bg-indigo-100 border border-indigo-100 flex items-center">
                            <span class="w-8 h-8 rounded bg-indigo-200 flex items-center justify-center text-indigo-700 mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M23 21v-2a4 4 0 00-3-3.87M7 13a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </span>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Manajemen Customer</p>
                                <p class="text-xs text-gray-500">Kelola data customer</p>
                            </div>
                        </a>
                        <a href="{{ route('admin.sample-categories.index') }}" class="p-3 bg-purple-50 rounded-lg hover:bg-purple-100 border border-purple-100 flex items-center">
                            <span class="w-8 h-8 rounded bg-purple-200 flex items-center justify-center text-purple-700 mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </span>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Kategori Sampel</p>
                                <p class="text-xs text-gray-500">Kelola kategori sampel</p>
                            </div>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </body>
</html>
