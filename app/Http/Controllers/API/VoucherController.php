<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\VoucherResource;
use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::orderBy('valid_until', 'desc')->paginate(12);
        return VoucherResource::collection($vouchers);
    }

    public function show(Voucher $voucher)
    {
        return new VoucherResource($voucher);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:100|unique:vouchers,code',
            'discount' => 'required|numeric',
            'quota' => 'required|integer|min:1',
            'valid_until' => 'nullable|date'
        ]);

        $voucher = Voucher::create($data);
        return new VoucherResource($voucher);
    }

    public function update(Request $request, Voucher $voucher)
    {
        $data = $request->validate([
            'code' => 'sometimes|string|max:100|unique:vouchers,code,' . $voucher->id,
            'discount' => 'sometimes|numeric',
            'quota' => 'sometimes|integer|min:1',
            'valid_until' => 'nullable|date'
        ]);

        $voucher->update($data);
        return new VoucherResource($voucher);
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();
        return response()->json(null, 204);
    }
}
