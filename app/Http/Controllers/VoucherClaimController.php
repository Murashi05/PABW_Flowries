<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherClaimController extends Controller
{
    public function index()
    {
        $availableVouchers = Voucher::where('valid_until', '>=', now())
                                    ->where('quota', '>', 0)
                                    ->get();
        
        $claimedVouchers = auth()->user()->vouchers()->get();
        
        return view('pembeli.vouchers', [
            'availableVouchers' => $availableVouchers,
            'claimedVouchers' => $claimedVouchers
        ]);
    }

    public function claim($id)
    {
        $voucher = Voucher::findOrFail($id);
        
        // Check if voucher is still active
        if (!$voucher->isActive()) {
            return back()->with('error', 'Voucher ini sudah tidak aktif atau kuota habis');
        }

        // Check if user already claimed this voucher
        if (auth()->user()->vouchers()->where('voucher_id', $id)->exists()) {
            return back()->with('error', 'Anda sudah mengklaim voucher ini sebelumnya');
        }

        // Claim the voucher
        auth()->user()->vouchers()->attach($id);
        $voucher->decreaseQuota();

        return back()->with('success', 'Voucher berhasil diklaim! Gunakan saat membayar');
    }
}
