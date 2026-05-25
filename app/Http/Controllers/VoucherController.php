<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoucherController extends Controller
{
    public function validateVoucher(Request $request)
    {
        $code = $request->code;

        $voucher = DB::table('vouchers')
            ->where('code', $code)
            ->where('used', 0)
            ->first();

        if (!$voucher) {

            return response()->json([
                'success' => false,
                'message' => 'Invalid or Used Voucher'
            ]);
        }

        DB::table('vouchers')
            ->where('id', $voucher->id)
            ->update([
                'used' => 1
            ]);

        return response()->json([
            'success' => true,
            'minutes' => $voucher->minutes
        ]);
    }
}