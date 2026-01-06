@extends('layouts.app')

@section('content')
  <div class="flex-1 p-8">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Kelola Pesanan Custom</h2>

    <table class="min-w-full bg-white rounded-xl shadow-lg overflow-hidden">
      <thead class="bg-pink-200">
        <tr>
          <th class="border py-3 px-4">No</th>
          <th class="border py-3 px-4">Nama Pelanggan</th>
          <th class="border py-3 px-4">Bunga</th>
          <th class="border py-3 px-4">Ukuran</th>
          <th class="border py-3 px-4">Harga</th>
          <th class="border py-3 px-4">Status</th>
          <th class="border py-3 px-4">Bukti Pembayaran</th>
        </tr>
      </thead>
      <tbody>
        @foreach($pesanan as $index => $p)
        <tr class="border-b hover:bg-pink-50 text-center">
          <td class="border">{{ $index + 1 }}</td>
          <td class="border">{{ $p->nama_pelanggan }}</td>
          <td class="border">{{ $p->bunga }}</td>
          <td class="border">{{ $p->ukuran_buket }}</td>
          <td class="border">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
          <td class="border">
            <form method="POST" action="{{ route('admin.pesanan.updateStatus', $p->id) }}">
              @csrf
              <input type="hidden" name="type" value="custom">
              <select name="status" class="border rounded-lg px-2 py-1 bg-pink-50">
                <option {{ $p->status == 'Pesanan Diterima' ? 'selected':'' }}>Pesanan Diterima</option>
                <option {{ $p->status == 'Pesanan Diproses' ? 'selected':'' }}>Pesanan Diproses</option>
                <option {{ $p->status == 'Pesanan Selesai' ? 'selected':'' }}>Pesanan Selesai</option>
              </select>
              <button class="ml-2 bg-pink-600 text-white px-2 py-1 rounded hover:bg-pink-700 text-sm">✔</button>
            </form>
          </td>
          <td class="border"><img src="/images/{{ $p->bukti_pembayaran }}" width="60" class="mx-auto"></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@endsection
