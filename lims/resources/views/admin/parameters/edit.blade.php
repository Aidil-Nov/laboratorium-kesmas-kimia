<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Ubah Parameter Kimia - LIMS Labkesmas</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 min-h-screen">
        @include('layouts.navbar')

        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="bg-white shadow rounded-lg border border-gray-200 overflow-hidden">
                <div class="bg-gray-50 px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900">Ubah Parameter Kimia</h3>
                    <p class="text-sm text-gray-500 mt-1">Perbarui data {{ $parameter->name }}.</p>
                </div>
                <div class="px-4 py-5 sm:px-6">
                    <form method="POST" action="{{ route('admin.parameters.update', $parameter) }}" class="space-y-4">
                        @csrf @method('PUT')

                        <div>
                            <label for="code" class="block text-sm font-medium text-gray-700">Kode Parameter</label>
                            <input type="text" name="code" id="code" value="{{ old('code', $parameter->code) }}" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        </div>

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Parameter</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $parameter->name) }}" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        </div>

                        <div>
                            <label for="default_unit" class="block text-sm font-medium text-gray-700">Satuan Default</label>
                            <input type="text" name="default_unit" id="default_unit" value="{{ old('default_unit', $parameter->default_unit) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        </div>

                        <div>
                            <label for="test_method" class="block text-sm font-medium text-gray-700">Metode Uji</label>
                            <input type="text" name="test_method" id="test_method" value="{{ old('test_method', $parameter->test_method) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        </div>

                        <div>
                            <label for="default_formula_type" class="block text-sm font-medium text-gray-700">Tipe Rumus Default</label>
                            <select name="default_formula_type" id="default_formula_type" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                <option value="direct" {{ old('default_formula_type') == 'direct' ? 'selected' : '' }}>Direct</option>
                                <option value="dilution" {{ old('default_formula_type') == 'dilution' ? 'selected' : '' }}>Dilution</option>
                                <option value="titration" {{ old('default_formula_type') == 'titration' ? 'selected' : '' }}>Titrasi</option>
                                <option value="gravimetry" {{ old('default_formula_type') == 'gravimetry' ? 'selected' : '' }}>Gravimetri</option>
                                <option value="spectrophotometry" {{ old('default_formula_type') == 'spectrophotometry' ? 'selected' : '' }}>Spectrophotometri</option>
                                <option value="custom" {{ old('default_formula_type') == 'custom' ? 'selected' : '' }}>Custom</option>
                            </select>
                        </div>

                        <div>
                            <label for="formula_schema" class="block text-sm font-medium text-gray-700">Skema Rumus</label>
                            <textarea name="formula_schema" id="formula_schema" rows="3"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">{{ old('formula_schema', $parameter->formula_schema) }}</textarea>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $parameter->is_active) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-600">Aktif</label>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('admin.parameters.index') }}" class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md text-sm font-medium transition-colors">Batal</a>
                            <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md text-sm font-medium transition-colors">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>