<?php
namespace App\Http\Controllers;
use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index() {
        $vouchers = Voucher::all();
        return view('vouchers.index', compact('vouchers'));
    }

    public function create() { return view('vouchers.form'); }

    public function store(Request $request) {
        $data = $request->validate([
            'code' => 'required|unique:vouchers,code',
            'discount' => 'required|numeric',
            'quota' => 'required|integer',
            'valid_until' => 'required|date'
        ]);
        Voucher::create($data);
        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher dibuat.');
    }

    public function edit(Voucher $voucher) { return view('vouchers.form', compact('voucher')); }

    public function update(Request $request, Voucher $voucher) {
        $data = $request->validate([
            'code' => 'required|unique:vouchers,code,'.$voucher->id,
            'discount' => 'required|numeric',
            'quota' => 'required|integer',
            'valid_until' => 'required|date'
        ]);
        $voucher->update($data);
        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher diperbarui.');
    }

    public function destroy(Voucher $voucher) {
        $voucher->delete();
        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher dihapus.');
    }
}