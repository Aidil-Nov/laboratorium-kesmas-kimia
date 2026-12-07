<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tambah Customer - LIMS Labkesmas</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 min-h-screen">
        @include('layouts.navbar')

        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="bg-white shadow rounded-lg border border-gray-200 overflow-hidden">
                <div class="bg-gray-50 px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900">Tambah Customer Baru</h3>
                    <p class="text-sm text-gray-500 mt-1">Isi data customer / instansi baru.</p>
                </div>
                <div class="px-4 py-5 sm:px-6">
                    <form method="POST" action="{{ route('admin.customers.store') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Customer</label>
                            <input type="text" name="name" id="name" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Contoh: RSUD X">
                        </div>

                        <div>
                            <label for="origin_type" class="block text-sm font-medium text-gray-700">Asal Sampel</label>
                            <select name="origin_type" id="origin_type" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                <option value="PT/CV">PT/CV</option>
                                <option value="RSUD">RSUD</option>
                                <option value="Klinik">Klinik</option>
                                <option value="Puskesmas">Puskesmas</option>
                                <option value="Rumah Makan">Rumah Makan</option>
                                <option value="Hotel">Hotel</option>
                                <option value="Lain-lain">Lain-lain</option>
                            </select>
                        </div>

                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700">Alamat</label>
                            <textarea name="address" id="address" rows="3" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Alamat lengkap customer"></textarea>
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                            <input type="tel" name="phone" id="phone"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Contoh: 081234567890">
                        </div>

                        <div>
                            <label for="external_ref_id" class="block text-sm font-medium text-gray-700">Referensi Eksternal (Opsional)</label>
                            <input type="text" name="external_ref_id" id="external_ref_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="ID referensi dari sistem lain">
                            <p class="mt-1 text-xs text-gray-500">Digunakan untuk sinkronisasi dengan Web Mikrobiologi.</p>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('admin.customers.index') }}" class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md text-sm font-medium transition-colors">Batal</a>
                            <button type="submit" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-md text-sm font-medium transition-colors">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>