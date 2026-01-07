@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <a href="{{ route('laporan.index') }}" class="text-blue-600 hover:text-blue-700 font-semibold flex items-center mb-4">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Kembali ke Laporan Penjualan
            </a>
            <h1 class="text-3xl font-bold text-blue-700">Laporan Penjualan Custom</h1>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="mb-6">
                <label for="periode" class="block text-sm font-bold text-gray-700 mb-2">Pilih Periode (Bulan-Tahun)</label>
                <select id="periode" class="w-full md:w-64 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600">
                    <option value="">-- Pilih Periode --</option>
                    @foreach ($months as $key => $label)
                        <option value="{{ $key }}" {{ $key === now()->format('Y-m') ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div id="reportContent" class="hidden">
                <div class="border-t pt-6">
                    <!-- Informasi Laporan -->
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="text-gray-600 text-sm">Periode Laporan</p>
                            <p id="periodeDisplay" class="text-2xl font-bold text-blue-600">-</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <p class="text-gray-600 text-sm">Jumlah Pesanan Terjual</p>
                            <p id="jumlahProduk" class="text-2xl font-bold text-green-600">-</p>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <p class="text-gray-600 text-sm">Penghasilan Total</p>
                            <p id="totalPenghasilan" class="text-2xl font-bold text-purple-600">Rp -</p>
                        </div>
                    </div>

                    <!-- Catatan -->
                    <div class="mb-8">
                        <label for="catatan" class="block text-sm font-bold text-gray-700 mb-2">Catatan (Opsional)</label>
                        <textarea id="catatan" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" placeholder="Tambahkan catatan sebelum mencetak laporan..."></textarea>
                    </div>

                    <!-- Detail Pesanan -->
                    <div class="mb-8">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Detail Pesanan Custom</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse border border-gray-300">
                                <thead class="bg-blue-100">
                                    <tr>
                                        <th class="border border-gray-300 px-4 py-2 text-left">No</th>
                                        <th class="border border-gray-300 px-4 py-2 text-left">Pelanggan</th>
                                        <th class="border border-gray-300 px-4 py-2 text-left">Ukuran Buket</th>
                                        <th class="border border-gray-300 px-4 py-2 text-right">Harga</th>
                                        <th class="border border-gray-300 px-4 py-2 text-center">Tanggal Pesanan</th>
                                    </tr>
                                </thead>
                                <tbody id="detailTable">
                                    <tr>
                                        <td colspan="5" class="border border-gray-300 px-4 py-2 text-center text-gray-500">Pilih periode untuk melihat detail</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tombol Cetak -->
                    <div class="flex gap-4">
                        <button id="cetakBtn" onclick="cetakLaporan('custom')" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2z"></path>
                            </svg>
                            Cetak PDF
                        </button>
                        <button onclick="document.getElementById('periode').value = ''; location.reload();" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                            Reset
                        </button>
                    </div>
                </div>
            </div>

            <div id="noData" class="text-center py-8">
                <p class="text-gray-500">Pilih periode untuk menampilkan laporan</p>
            </div>
        </div>
    </div>

<script>
document.getElementById('periode').addEventListener('change', function() {
    if (!this.value) {
        document.getElementById('reportContent').classList.add('hidden');
        document.getElementById('noData').classList.remove('hidden');
        return;
    }

    fetch(`{{ route('admin.laporan.getLaporanCustom') }}?periode=${this.value}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('periodeDisplay').textContent = data.periode;
            document.getElementById('jumlahProduk').textContent = data.jumlahProduk;
            document.getElementById('totalPenghasilan').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.totalPenghasilan);
            
            let html = '';
            data.pesanan.forEach((pesanan, index) => {
                html += `<tr>
                    <td class="border border-gray-300 px-4 py-2">${index + 1}</td>
                    <td class="border border-gray-300 px-4 py-2">${pesanan.nama_pelanggan}</td>
                    <td class="border border-gray-300 px-4 py-2">${pesanan.ukuran_buket}</td>
                    <td class="border border-gray-300 px-4 py-2 text-right">Rp ${new Intl.NumberFormat('id-ID').format(pesanan.harga)}</td>
                    <td class="border border-gray-300 px-4 py-2 text-center">${new Date(pesanan.created_at).toLocaleDateString('id-ID')}</td>
                </tr>`;
            });
            
            document.getElementById('detailTable').innerHTML = html || '<tr><td colspan="5" class="border border-gray-300 px-4 py-2 text-center text-gray-500">Tidak ada data pesanan</td></tr>';
            
            document.getElementById('reportContent').classList.remove('hidden');
            document.getElementById('noData').classList.add('hidden');
        });
});

// Trigger change event jika ada periode default
if (document.getElementById('periode').value) {
    document.getElementById('periode').dispatchEvent(new Event('change'));
}

function cetakLaporan(tipe) {
    const periode = document.getElementById('periode').value;
    const catatan = document.getElementById('catatan').value;
    
    if (!periode) {
        alert('Pilih periode terlebih dahulu');
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `{{ route('admin.laporan.cetakCustom') }}`;
    
    const input1 = document.createElement('input');
    input1.type = 'hidden';
    input1.name = '_token';
    input1.value = '{{ csrf_token() }}';
    form.appendChild(input1);
    
    const input2 = document.createElement('input');
    input2.type = 'hidden';
    input2.name = 'periode';
    input2.value = periode;
    form.appendChild(input2);
    
    const input3 = document.createElement('input');
    input3.type = 'hidden';
    input3.name = 'catatan';
    input3.value = catatan;
    form.appendChild(input3);
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}
</script>
@endsection
