@extends('layouts.admin')
@section('title', 'Manajemen Pesanan')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div>
            <h2 class="text-3xl font-bold text-gray-800">Manajemen Pesanan</h2>
            <p class="text-gray-500">Lihat dan kelola semua pesanan dari pembeli</p>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Pesanan Table -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">ID Pesanan</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Pembeli</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Telepon</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Total Pembayaran</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Metode</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Status</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tanggal</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($pesanan as $p)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-900">#{{ $p->id }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-gray-900 font-medium">{{ $p->nama_pengguna ?? $p->user->name ?? 'N/A' }}</p>
                            <p class="text-xs text-gray-500">{{ $p->user->email ?? 'N/A' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-gray-600">{{ $p->nomor_hp ?? 'N/A' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-semibold text-gray-900">Rp {{ number_format($p->total_pembayaran, 0, ',', '.') }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-block bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm font-medium border border-gray-200">
                                {{ $p->metode_pembayaran ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                @if($p->status === 'Menunggu Pembayaran') bg-yellow-50 text-yellow-700 border border-yellow-200
                                @elseif($p->status === 'Pembayaran Dikonfirmasi') bg-blue-50 text-blue-700 border border-blue-200
                                @elseif($p->status === 'Pesanan Dikirim') bg-purple-50 text-purple-700 border border-purple-200
                                @elseif($p->status === 'Pesanan Diterima') bg-green-50 text-green-700 border border-green-200
                                @elseif($p->status === 'Pesanan Selesai') bg-green-50 text-green-700 border border-green-200
                                @else bg-gray-50 text-gray-700 border border-gray-200
                                @endif
                            ">
                                {{ $p->status ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-gray-600">{{ $p->created_at->format('d/m/Y H:i') }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-2">
                                @if($p->status !== 'Pesanan Selesai')
                                <button onclick="openStatusModal({{ $p->id }})" class="text-blue-600 hover:text-blue-800 transition" title="Update Status">
                                    <i class="fas fa-edit"></i>
                                </button>
                                @else
                                <span class="text-gray-400 cursor-not-allowed" title="Pesanan selesai, tidak bisa diubah">
                                    <i class="fas fa-lock"></i>
                                </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-2xl mb-2"></i>
                            <p class="mt-2">Belum ada pesanan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Update Status -->
<div id="statusModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Update Status Pesanan</h3>
        
        <form id="statusForm" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Status Baru</label>
                <select name="status" id="statusSelect" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-flowries-pink">
                    <option value="">-- Pilih Status --</option>
                    <option value="Menunggu Pembayaran">Menunggu Pembayaran</option>
                    <option value="Pembayaran Dikonfirmasi">Pembayaran Dikonfirmasi</option>
                    <option value="Pesanan Dikirim">Pesanan Dikirim</option>
                    <option value="Pesanan Diterima">Pesanan Diterima</option>
                    <option value="Pesanan Selesai">Pesanan Selesai</option>
                    <option value="Pesanan Dibatalkan">Pesanan Dibatalkan</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                <textarea name="catatan" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-flowries-pink" placeholder="Tambahkan catatan untuk pembeli..."></textarea>
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="closeStatusModal()" class="flex-1 bg-gray-200 text-gray-800 py-2 rounded-lg hover:bg-gray-300 transition">
                    Batal
                </button>
                <button type="submit" class="flex-1 bg-flowries-pink text-white py-2 rounded-lg hover:bg-pink-600 transition">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentPesananId = null;

    function openStatusModal(pesananId) {
        currentPesananId = pesananId;
        document.getElementById('statusModal').classList.remove('hidden');
        document.getElementById('statusForm').action = `/admin/pesanan/${pesananId}/status`;
    }

    function closeStatusModal() {
        document.getElementById('statusModal').classList.add('hidden');
        document.getElementById('statusSelect').value = '';
        document.querySelector('textarea[name="catatan"]').value = '';
    }

    // Close modal when clicking outside
    document.getElementById('statusModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeStatusModal();
        }
    });
</script>
@endsection
