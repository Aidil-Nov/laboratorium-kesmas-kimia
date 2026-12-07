<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Ubah Customer - LIMS Labkesmas</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 min-h-screen">
        @include('layouts.navbar')

        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="bg-white shadow rounded-lg border border-gray-200 overflow-hidden">
                <div class="bg-gray-50 px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900">Ubah Customer</h3>
                    <p class="text-sm text-gray-500 mt-1">Perbarui data {{ $customer->name }}.</p>
                </div>
                <div class="px-4 py-5 sm:px-6">
                    <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="space-y-4">
                        @csrf @method('PUT')

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Customer</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $customer->name) }}" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        </div>

                        <div>
                            <label for="origin_type" class="block text-sm font-medium text-gray-700">Asal Sampel</label>
                            <select name="origin_type" id="origin_type" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                @foreach (['PT/CV', 'RSUD', 'Klinik', 'Puskesmas', 'Rumah Makan', 'Hotel', 'Lain-lain'] as $type)
                                    <option value="{{ $type }}" {{ old('origin_type', $customer->origin_type) == $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700">Alamat</label>
                            <textarea name="address" id="address" rows="3" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">{{ old('address', $customer->address) }}</textarea>
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone', $customer->phone) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        </div>

                        <div>
                            <label for="external_ref_id" class="block text-sm font-medium text-gray-700">Referensi Eksternal (Opsional)</label>
                            <input type="text" name="external_ref_id" id="external_ref_id" value="{{ old('external_ref_id', $customer->external_ref_id) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <p class="mt-1 text-xs text-gray-500">Digunakan untuk sinkronisasi dengan Web Mikrobiologi.</p>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('admin.customers.index') }}" class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md text-sm font-medium transition-colors">Batal</a>
                            <button type="submit" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-md text-sm font-medium transition-colors">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>