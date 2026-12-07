<!DOCTYPE html>
<html lang="id" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi FPBS - LIMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config={theme:{extend:{fontFamily:{sans:['Inter','sans-serif']}}}}}</script>
</head>
<body class="font-sans">

<div class="min-h-screen bg-gray-50">
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center"><svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 12l10-10m0 0l-10-10m10 10l-10 10"/></svg></div>
                    <div><h1 class="text-xl font-semibold">LIMS Laboratorium Kimia</h1><p class="text-sm text-gray-500">Bidang Kesmas Prov Kalbar</p></div>
                </div>
                <a href="/dashboard" class="inline-flex items-center rounded-md border border-blue-500 bg-blue-50 px-3 py-1.5 text-sm font-medium text-blue-600 hover:bg-blue-100">
                    <i class="mr-2 bi bi-arrow-left-circle"></i> Kembali
                </a>
            </div>
        </div>
    </nav>
    <main class="max-w-7xl mx-auto py-6">
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Registrasi FPBS &amp; Sampel</h2>
                <form action="/test-requests" method="POST" class="space-y-6">
                    @csrf
                    <div><label class="block text-sm font-medium text-gray-700">No. FPBS <span class="text-red-500">*</span></label><input type="text" name="fpps_number" required class="w-full rounded-md border border-gray-300 py-2 px-3"></div>
                    <div><label class="block text-sm font-medium text-gray-700">Customer <span class="text-red-500">*</span></label><select name="customer_id" required class="w-full rounded-md border border-gray-300 py-2 px-3"><option value="" disabled>-- Pilih --</option>@foreach ($customers as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                    <div><label class="block text-sm font-medium text-gray-700">Jenis Pengantaran <span class="text-red-500">*</span></label><div class="space-y-2"><label class="flex items-center rounded-md border border-gray-300 px-3 py-1.5 cursor-pointer select-none"><input type="radio" name="delivery_type" value="antar_sendiri" class="rounded border-primary bg-primary text-white"><span>Antar Sendiri</span></label><label class="flex items-center rounded-md border border-gray-300 px-3 py-1.5 cursor-pointer select-none"><input type="radio" name="delivery_type" value="sampling_lokasi" class="rounded border-primary bg-primary text-white"><span>Sampling Lokasi</span></label></div></div>
                    <div><label class="block text-sm font-medium text-gray-700">Tanggal Input <span class="text-red-500">*</span></label><input type="date" name="request_date" value="<?php echo date('Y-m-d'); ?>" readonly class="w-full rounded-md border border-gray-300 py-2 px-3"></div>
                    <div><label class="block text-sm font-medium text-gray-700">Total Sampel <span class="text-red-500">*</span></label><input type="number" name="total_samples" min="1" max="20" value="1" required class="w-full rounded-md border border-gray-300 py-2 px-3"></div>
                    <button type="submit" class="w-full rounded-md border-0 bg-primary py-3 px-4 text-lg font-medium text-white hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2"><i class="mr-2 bi bi-check-lg"></i> Daftar FPBS & Mulai Pengujian</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>