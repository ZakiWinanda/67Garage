<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil pengguna beserta riwayat booking
     */
    public function show(Request $request)
    {
        $user = Auth::user();

        $bookings = $user
            ->bookings()
            ->with(['service', 'voucher', 'items.product'])
            ->latest()
            ->paginate(10);

        $stats = [
            'total' => $user->bookings()->count(),
            'completed' => $user->bookings()->where('status', 'completed')->count(),
            'in_progress' => $user->bookings()->whereIn('status', ['pending', 'confirmed', 'in_progress'])->count(),
        ];

        return view('pages.profile', compact('user', 'bookings', 'stats'));
    }

    /**
     * Endpoint AJAX untuk memantau perubahan status booking secara live tanpa refresh
     */
    public function bookingsStatus(Request $request)
    {
        $user = Auth::user();

        $bookings = $user
            ->bookings()
            ->withCount('items')
            ->latest()
            ->take(20)
            ->get()
            ->map(function ($b) {
                $st = $b->status_label;
                return [
                    'id'                    => $b->id,
                    'booking_code'          => $b->booking_code,
                    'status'                => $b->status,
                    'status_label'          => $st,
                    'receipt_number'        => $b->receipt_number,
                    'formatted_total_price' => $b->formatted_total_price,
                    'items_count'           => $b->items_count,
                ];
            });

        $stats = [
            'total'       => $user->bookings()->count(),
            'completed'   => $user->bookings()->where('status', 'completed')->count(),
            'in_progress' => $user->bookings()->whereIn('status', ['pending', 'confirmed', 'in_progress'])->count(),
        ];

        return response()->json([
            'bookings' => $bookings,
            'stats'    => $stats,
        ]);
    }

    /**
     * Perbarui data diri (Nama, No HP/WA, Alamat)
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'address.max' => 'Alamat maksimal 500 karakter.',
        ]);

        $user->update($validated);

        return redirect()->route('profile')->with('success', 'Data profil Anda berhasil diperbarui.');
    }

    /**
     * Ganti kata sandi pengguna
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak cocok dengan data kami.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('profile')->with('success_password', 'Kata sandi akun Anda berhasil diperbarui.');
    }
}
