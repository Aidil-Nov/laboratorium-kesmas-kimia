<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tambah Parameter Kimia - LIMS Labkesmas</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 min-h-screen">
        @include('layouts.navbar')

        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="bg-white shadow rounded-lg border border-gray-200 overflow-hidden">
                <div class="bg-gray-50 px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900">Tambah Parameter Kimia</h3>
                    <p class="text-sm text-gray-500 mt-1">Isi detail parameter kimia baru.</p>
                </div>
                <div class="px-4 py-5 sm:px-6">
                    <form method="POST" action="{{ route('admin.parameters.store') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="code" class="block text-sm font-medium text-gray-700">Kode Parameter</label>
                            <input type="text" name="code" id="code" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Contoh: pH, TSS, Fe">
                            <p class="mt-1 text-xs text-gray-500">Kode unik parameter, contoh: pH, TSS, Besi/Fe, COD.</p>
                        </div>

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Parameter</label>
                            <input type="text" name="name" id="name" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Contoh: pH, Total Suspended Solid, Besi">
                        </div>

                        <div>
                            <label for="default_unit" class="block text-sm font-medium text-gray-700">Satuan Default</label>
                            <input type="text" name="default_unit" id="default_unit"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Contoh: mg/L, pH unit">
                        </div>

                        <div>
                            <label for="test_method" class="block text-sm font-medium text-gray-700">Metode Uji</label>
                            <input type="text" name="test_method" id="test_method"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Contoh: SNI 06-6989-2003, APHA 23rd Edition">
                        </div>

                        <div>
                            <label for="default_formula_type" class="block text-sm font-medium text-gray-700">Tipe Rumus Default</label>
                            <select name="default_formula_type" id="default_formula_type" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                <option value="direct">Direct (nilai langsung)</option>
                                <option value="dilution">Dilution (faktor pengenceran)</option>
                                <option value="titration">Titrasi Umum</option>
                                <option value="gravimetry">Gravimetri (TSS/TDS)</option>
                                <option value="spectrophotometry">Spectrophotometry (kurva kalibrasi)</option>
                                <option value="custom">Custom (terparameterisasi)</option>
                            </select>
                        </div>

                        <div>
                            <label for="formula_schema" class="block text-sm font-medium text-gray-700">Skema Rumus (JSON)</label>
                            <textarea name="formula_schema" id="formula_schema" rows="3"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder='Contoh: {"variables": ["V_titran", "V_blanko", "V_sampel"], "expression": "((V_titran - V_blanko) * Normalitas * BE * 1000) / V_sampel"}'>
                            </textarea>
                            <p class="mt-1 text-xs text-gray-500">JSON mentah variabel input & ekspresi rumus (opsional).</p>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" value="1" checked class="w-4 h-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-600">Aktif</label>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('admin.parameters.index') }}" class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md text-sm font-medium transition-colors">Batal</a>
                            <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md text-sm font-medium transition-colors">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>