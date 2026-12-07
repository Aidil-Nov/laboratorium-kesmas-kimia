<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tambah Kategori Sampel - LIMS Labkesmas</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 min-h-screen">
        @include('layouts.navbar')

        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="bg-white shadow rounded-lg border border-gray-200 overflow-hidden">
                <div class="bg-gray-50 px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900">Tambah Kategori Sampel</h3>
                    <p class="text-sm text-gray-500 mt-1">Isi detail kategori sampel baru.</p>
                </div>
                <div class="px-4 py-5 sm:px-6">
                    <form method="POST" action="{{ route('admin.sample-categories.store') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="code" class="block text-sm font-medium text-gray-700">Kode Kategori</label>
                            <input type="text" name="code" id="code" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Contoh: AIR-MINUM">
                            <p class="mt-1 text-xs text-gray-500">Kode unik untuk kategori ini, contoh: AIR-MINUM, SUNGAI-K1, LIMBAH-DOMESTIK.</p>
                        </div>

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Kategori</label>
                            <input type="text" name="name" id="name" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Contoh: Air Minum">
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="has_quality_standard" id="has_quality_standard" value="1" class="w-4 h-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="has_quality_standard" class="ml-2 block text-sm text-gray-600">Memiliki Baku Mutu (non-aktifkan untuk "Air Limbah Tanpa Baku Mutu")</label>
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                            <textarea name="description" id="description" rows="3"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Deskripsi singkat tentang kategori sampel ini"></textarea>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" value="1" checked class="w-4 h-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-600">Aktif</label>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('admin.sample-categories.index') }}" class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md text-sm font-medium transition-colors">Batal</a>
                            <button type="submit" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-md text-sm font-medium transition-colors">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>