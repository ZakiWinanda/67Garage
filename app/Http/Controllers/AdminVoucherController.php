<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use App\Models\Booking;
use Illuminate\Http\Request;

class AdminVoucherController extends Controller
{
    /**
     * Tampilkan daftar voucher promo
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $query = Voucher::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $vouchers = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total_vouchers'       => Voucher::count(),
            'active_vouchers'      => Voucher::where('is_active', true)->count(),
            'total_redeemed'       => (int) Voucher::sum('used_count'),
            'total_discount_given' => (float) Booking::sum('discount_amount'),
        ];

        return view('admin.vouchers.index', compact('vouchers', 'stats', 'search', 'status'));
    }

    /**
     * Simpan voucher promo baru
     */
    public function createVoucher(Request $request)
    {
        $validated = $request->validate([
            'code'           => 'required|string|max:50|unique:vouchers,code',
            'title'          => 'required|string|max:100',
            'description'    => 'nullable|string|max:500',
            'discount_type'  => 'required|in:fixed,percentage',
            'discount_value' => 'required|numeric|min:1',
            'max_discount'   => 'nullable|numeric|min:0',
            'min_purchase'   => 'nullable|numeric|min:0',
            'quota'          => 'nullable|integer|min:1',
            'valid_from'     => 'nullable|date',
            'valid_until'    => 'nullable|date|after_or_equal:valid_from',
            'is_active'      => 'nullable|boolean',
        ], [
            'code.required'               => 'Kode voucher wajib diisi.',
            'code.unique'                 => 'Kode voucher sudah terdaftar, gunakan kode lain.',
            'title.required'              => 'Nama/Judul promo voucher wajib diisi.',
            'discount_value.required'     => 'Besaran nilai potongan diskon wajib diisi.',
            'valid_until.after_or_equal'  => 'Tanggal kedaluwarsa harus setelah atau sama dengan tanggal mulai.',
        ]);

        $validated['code'] = strtoupper(trim(preg_replace('/\s+/', '', $validated['code'])));
        $validated['is_active'] = $request->has('is_active');
        $validated['min_purchase'] = $validated['min_purchase'] ?? 0;

        Voucher::create($validated);

        return redirect()->route('admin.vouchers.index')
            ->with('success', "🎉 Voucher '{$validated['code']}' berhasil dibuat dan siap digunakan pelanggan!");
    }

    /**
     * Hapus voucher promo
     */
    public function deleteVoucher(Voucher $voucher)
    {
        $code = $voucher->code;
        $voucher->delete();

        return redirect()->route('admin.vouchers.index')
            ->with('success', "🗑️ Voucher '{$code}' berhasil dihapus dari sistem.");
    }

    /**
     * Toggle status aktif/nonaktif voucher
     */
    public function toggleStatus(Voucher $voucher)
    {
        $voucher->is_active = !$voucher->is_active;
        $voucher->save();

        $statusLabel = $voucher->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.vouchers.index')
            ->with('success', "Voucher '{$voucher->code}' berhasil {$statusLabel}.");
    }
}
