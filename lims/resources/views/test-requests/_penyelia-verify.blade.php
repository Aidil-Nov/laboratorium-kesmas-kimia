<!--- Penyelia Verify View --->
<div class="bg-white rounded-lg shadow-sm p-6">
    <h3 class="text-lg font-medium text-gray-900 mb-4">Verifikasi Tahap 1 - Penyelia</h3>
    
    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">No. LHU</label>
        <input type="text" class="w-full rounded-md border border-gray-300 shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" readonly>
    </div>
    
    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">No. FPBS</label>
        <input type="text" class="w-full rounded-md border border-gray-300 shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" readonly>
    </div>
    
    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Customer</label>
        <input type="text" class="w-full rounded-md border border-gray-300 shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" readonly>
    </div>
    
    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Sampel</label>
        <input type="text" class="w-full rounded-md border border-gray-300 shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" readonly>
    </div>
    
    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700">Hasil Uji</label>
        <p class="text-sm text-gray-500">Silakan evaluasi hasil uji di bawah ini:</p>
        
        <div class="grid grid-cols-2 gap-4 mt-3">
            <div>
                <p class="text-xs text-gray-500">Parameter</p>
                <p class="font-medium" id="param-name">--</p>
            </div>
            <div>
                <p class="text-xs text-gray-500">Hasil</p>
                <p class="font-medium" id="param-result">--</p>
            </div>
            <div>
                <p class="text-xs text-gray-500">Baku Mutu</p>
                <p class="font-medium" id="param-bm">--</p>
            </div>
            <div>
                <p class="text-xs text-gray-500">Status</p>
                <span id="param-status" class="badge-pending">PENDING</span>
            </div>
        </div>
    </div>
    
    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700">Catatan Verifikasi</label>
        <textarea rows="3" class="w-full rounded-md border border-gray-300 shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" required></textarea>
    </div>
    
    <div class="flex gap-3">
        <button type="button" id="btn-reject"
            class="flex-1 rounded-md border-2 border-red-500 bg-white px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
            Kembalikan ke Analis (Re-test)
        </button>
        <button type="button" id="btn-approve"
            class="flex-1 rounded-md border-2 border-green-500 bg-white px-4 py-2 text-sm font-medium text-green-600 hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
            Setujui & Lanjut ke Manajer Teknis
        </button>
    </div>
</div>

<script>
document.getElementById('btn-reject').addEventListener('click', function() {
    const notes = prompt('Masukkan catatan revisi wajib:');
    if (notes && notes.trim()) {
        // Submit verification reject
        fetch('/verification-log', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                test_request_id: {{ $testRequest->id }},
                sample_id: {{ $sample->id ?? 'null' }},
                sample_test_parameter_id: {{ $stp->id }},
                role: 'penyelia',
                stage: 'penyelia_verify',
                action: 'reject_revision',
                notes: notes.trim()
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Catatan revisi berhasil terkirim');
                window.location.href = '/test-requests/' + {{ $testRequest->id }};
            } else {
                alert('Error: ' + data.message);
            }
        });
    }
});

document.getElementById('btn-approve').addEventListener('click', function() {
    // Submit verification approve
    fetch('/verification-log', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            test_request_id: {{ $testRequest->id }},
            sample_id: {{ $sample->id ?? 'null' }},
            sample_test_parameter_id: {{ $stp->id }},
            role: 'penyelia',
            stage: 'penyelia_verify',
            action: 'approve',
            notes: ''
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Verifikasi berhasil');
            window.location.href = '/test-requests/' + {{ $testRequest->id }};
        } else {
            alert('Error: ' + data.message);
        }
    });
});
</script>