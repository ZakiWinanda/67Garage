<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Booking;
use App\Models\Promo;
use App\Models\Gallery;
use App\Models\Banner;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // ─── DASHBOARD ───────────────────────────────────────────────

    public function dashboard()
    {
        $stats = [
            'total_users'        => User::where('role', 'user')->count(),
            'total_admins'       => User::where('role', 'admin')->count(),
            'total_bookings'     => Booking::count(),
            'pending_bookings'   => Booking::where('status', 'pending')->count(),
            'completed_bookings' => Booking::where('status', 'completed')->count(),
        ];

        $recent_users = User::where('role', 'user')
            ->latest()
            ->take(5)
            ->get();

        $recent_bookings = Booking::with(['user', 'service'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_users', 'recent_bookings'));
    }

    // ─── USER MANAGEMENT ─────────────────────────────────────────

    public function manageUser(Request $request)
    {
        $search = $request->get('search');
        $users  = User::where('role', 'user')
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users', 'search'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'nullable|string|max:20',
            'role'     => 'required|in:admin,user',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'role'     => $request->role,
            'address'  => $request->address,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.users')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'role'  => 'required|in:admin,user',
        ]);

        $data = $request->only('name', 'email', 'phone', 'role', 'address');

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'Pengguna berhasil dihapus.');
    }

    // ─── PROFILE ─────────────────────────────────────────────────

    public function profile()
    {
        return view('admin.profile', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'  => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
        ]);

        $data = $request->only('name', 'phone', 'address');

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    // ─── PROMO MANAGEMENT ────────────────────────────────────────

    public function getActivePromo()
    {
        $promo = Promo::firstOrCreate(
            ['id' => 1],
            [
                'is_active'       => true,
                'display_mode'    => 'text',
                'badge_text'      => 'LIMITED TIME OFFER',
                'title'           => 'Paket Servis Hemat',
                'highlight_title' => 'Akhir Bulan',
                'description'     => 'Ganti oli + tune up + cek 20 titik. Hemat hingga 40% untuk kendaraan Toyota & Honda.',
                'discount_value'  => '40%',
                'discount_label'  => 'OFF',
                'voucher_code'    => 'GARAGE67',
                'benefits'        => "Ganti Oli Gratis\nCek 20 Titik\nCuci Mobil Gratis",
                'button_text'     => 'Klaim Promo',
                'button_link'     => 'https://wa.me/62817376767',
                'banner_image'    => null,
            ]
        );

        $vouchers = \App\Models\Voucher::where('is_active', true)->get();

        return view('admin.promo', compact('promo', 'vouchers'));
    }

    public function updatePromo(Request $request)
    {
        $promo = Promo::firstOrCreate(['id' => 1]);

        $request->validate([
            'display_mode'    => 'required|in:text,banner',
            'badge_text'      => 'nullable|string|max:100',
            'title'           => 'nullable|string|max:150',
            'highlight_title' => 'nullable|string|max:150',
            'description'     => 'nullable|string|max:500',
            'discount_value'  => 'nullable|string|max:50',
            'discount_label'  => 'nullable|string|max:50',
            'voucher_code'    => 'nullable|string|max:50',
            'benefits'        => 'nullable|string|max:1000',
            'button_text'     => 'nullable|string|max:100',
            'button_link'     => 'nullable|string|max:255',
            'banner_image'    => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ]);

        $data = [
            'is_active'       => $request->boolean('is_active'),
            'display_mode'    => $request->display_mode,
            'badge_text'      => $request->badge_text,
            'title'           => $request->title,
            'highlight_title' => $request->highlight_title,
            'description'     => $request->description,
            'discount_value'  => $request->discount_value,
            'discount_label'  => $request->discount_label,
            'voucher_code'    => $request->filled('voucher_code') ? strtoupper(trim($request->voucher_code)) : null,
            'benefits'        => $request->benefits,
            'button_text'     => $request->button_text ?: 'Klaim Promo',
            'button_link'     => $request->button_link ?: 'https://wa.me/62817376767',
        ];

        // Jika upload gambar banner baru
        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');
            $filename = 'promo_banner_' . time() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('images/promos');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            // Hapus gambar lama jika ada
            if ($promo->banner_image && file_exists(public_path($promo->banner_image))) {
                @unlink(public_path($promo->banner_image));
            }

            $file->move($destinationPath, $filename);
            $data['banner_image'] = 'images/promos/' . $filename;
        }

        $promo->update($data);

        return back()->with('success', 'Pengaturan promo berhasil diperbarui dan langsung tampil di website!');
    }

    // ─── GALLERY MANAGEMENT ───────────────────────────────────────

    public function gallery()
    {
        $galleries = Gallery::latest()->paginate(12);
        return view('admin.gallery', compact('galleries'));
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'image'       => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'title'       => 'nullable|string|max:150',
            'category'    => 'nullable|string|max:50',
            'description' => 'nullable|string|max:500',
        ]);

        $file = $request->file('image');
        $filename = 'gallery_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path('images/galleries');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $file->move($destinationPath, $filename);

        Gallery::create([
            'title'       => $request->title ?: 'Dokumentasi Bengkel 67 Garage',
            'category'    => $request->category ?: 'Showoff',
            'image_path'  => 'images/galleries/' . $filename,
            'description' => $request->description,
        ]);

        if ($request->has('redirect_to') && $request->redirect_to === 'home') {
            return redirect(url('/#galeri'))->with('success', 'Foto baru berhasil ditambahkan ke Galeri Showoff Bengkel!');
        }

        return back()->with('success', 'Foto baru berhasil ditambahkan ke Galeri Showoff!');
    }

    public function deletePhoto(Gallery $gallery)
    {
        if ($gallery->image_path && file_exists(public_path($gallery->image_path))) {
            @unlink(public_path($gallery->image_path));
        }

        $gallery->delete();

        if (request()->has('redirect_to') && request()->redirect_to === 'home') {
            return redirect(url('/#galeri'))->with('success', 'Foto galeri berhasil dihapus.');
        }

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }


    // ─── BANNER CAROUSEL MANAGEMENT (MULTI-PHOTO) ─────────────────

    public function banners()
    {
        $banners = Banner::orderBy('order')->latest()->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function uploadBanner(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,avif|max:8192',
            'title' => 'nullable|string|max:150',
        ], [
            'image.required' => 'Pilih file foto banner untuk diunggah.',
            'image.image'    => 'File yang diunggah harus berupa gambar valid.',
            'image.mimes'    => 'Format gambar harus JPG, PNG, WEBP, atau AVIF.',
            'image.max'      => 'Ukuran foto maksimal adalah 8 MB.',
        ]);

        $file = $request->file('image');
        $filename = 'banner_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path('images/hero');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $file->move($destinationPath, $filename);
        $path = 'images/hero/' . $filename;

        Banner::create([
            'title'      => $request->title ?: 'Banner Fasilitas ' . (Banner::count() + 1),
            'image_path' => $path,
            'is_active'  => true,
            'order'      => Banner::count() + 1,
        ]);

        if ($request->has('redirect_to') && $request->redirect_to === 'home') {
            return redirect(url('/'))->with('success', 'Foto banner baru berhasil ditambahkan ke slider beranda!');
        }

        return back()->with('success', 'Foto banner baru berhasil ditambahkan ke carousel beranda!');
    }

    public function deleteBanner(Banner $banner)
    {
        if ($banner->image_path && file_exists(public_path($banner->image_path)) && !str_contains($banner->image_path, 'facility_main.jpg')) {
            @unlink(public_path($banner->image_path));
        }

        $banner->delete();

        if (request()->has('redirect_to') && request()->redirect_to === 'home') {
            return redirect(url('/'))->with('success', 'Foto banner berhasil dihapus dari slider.');
        }

        return back()->with('success', 'Foto banner berhasil dihapus dari carousel.');
    }

    public function toggleVisibility(Banner $banner)
    {
        $banner->update(['is_active' => !$banner->is_active]);
        return back()->with('success', 'Status visibilitas banner berhasil diperbarui.');
    }

    // ─── CAPABILITY SHEETS MANAGEMENT (SPESIFIKASI PENANGANAN) ────

    private function getCapabilityDefinitions(): array
    {
        return [
            1 => [
                'sheet'      => 1,
                'sheet_code' => '01',
                'key'        => 'capability_img_1',
                'default'    => 'images/galleries/diagnostics_ac.jpg',
                'title'      => 'PANGGILAN MONTIR DARURAT & DEREK',
                'badge'      => 'RESPON 24 JAM',
                'category'   => 'Roadside Dispatch & Penanganan Jalan',
                'desc'       => 'Solusi saat kendaraan mogok mendadak di jalan raya, parkiran mal, atau garasi rumah. Mekanik kami membawa aki cadangan, perkakas kelistrikan, dongkrak buaya, dan kompresor ban portabel.',
            ],
            2 => [
                'sheet'      => 2,
                'sheet_code' => '02',
                'key'        => 'capability_img_2',
                'default'    => 'images/galleries/engine_overhaul.jpg',
                'title'      => 'SERVIS MESIN, TUNE UP & SISTEM INJEKSI',
                'badge'      => 'PRECISION PIT',
                'category'   => 'Engine Tune-Up, Kalibrasi & Overhaul',
                'desc'       => 'Pengembalian performa mesin ke setelan pabrik. Pembersihan ruang bakar, kalibrasi sensor throttle body, cek kompresi silinder, dan peremajaan oli dengan pelumas grade original.',
            ],
            3 => [
                'sheet'      => 3,
                'sheet_code' => '03',
                'key'        => 'capability_img_3',
                'default'    => 'images/galleries/understeel_lift.jpg',
                'title'      => 'KAKI-KAKI, BRAKING SYSTEM & TRANSMISI',
                'badge'      => 'HEAVY DUTY',
                'category'   => 'Understeel, Rem ABS & Lift 4 Ton',
                'desc'       => 'Pemberantasan bunyi gluduk-gluduk dan getaran setir. Pengecekan menyeluruh pada ball joint, tie rod, bushing arm, shockbreaker, dan pembersihan sistem pengereman ABS.',
            ],
        ];
    }

    public function getCapabilityPhotos()
    {
        $defs = $this->getCapabilityDefinitions();
        $capabilities = [];

        foreach ($defs as $sheet => $item) {
            $currentPath = Setting::get($item['key'], $item['default']);
            $isCustom = ($currentPath !== $item['default']) && file_exists(public_path($currentPath));

            $capabilities[$sheet] = array_merge($item, [
                'current_image' => $currentPath,
                'is_custom'     => $isCustom,
            ]);
        }

        return view('admin.capabilities.index', compact('capabilities'));
    }

    public function updateCapabilityPhoto(Request $request, $sheet)
    {
        $defs = $this->getCapabilityDefinitions();

        if (!isset($defs[$sheet])) {
            abort(404, 'Kapabilitas tidak valid.');
        }

        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,avif|max:8192',
        ], [
            'image.required' => 'Pilih file foto untuk diunggah.',
            'image.image'    => 'File yang dipilih harus berupa gambar valid.',
            'image.mimes'    => 'Format gambar yang diperbolehkan adalah JPG, PNG, WEBP, atau AVIF.',
            'image.max'      => 'Ukuran foto maksimal adalah 8 MB.',
        ]);

        $item = $defs[$sheet];
        $file = $request->file('image');
        $filename = 'capability_' . $sheet . '_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path('images/capabilities');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        // Hapus foto kustom sebelumnya jika ada dan bukan foto default
        $oldPath = Setting::get($item['key']);
        if ($oldPath && $oldPath !== $item['default'] && file_exists(public_path($oldPath))) {
            @unlink(public_path($oldPath));
        }

        $file->move($destinationPath, $filename);
        $newPath = 'images/capabilities/' . $filename;
        Setting::set($item['key'], $newPath);

        return back()->with('success', 'Foto untuk "' . $item['title'] . '" berhasil diperbarui dan langsung tampil di website!');
    }

    public function resetCapability($sheet)
    {
        $defs = $this->getCapabilityDefinitions();

        if (!isset($defs[$sheet])) {
            abort(404, 'Kapabilitas tidak valid.');
        }

        $item = $defs[$sheet];
        $oldPath = Setting::get($item['key']);

        if ($oldPath && $oldPath !== $item['default'] && file_exists(public_path($oldPath))) {
            @unlink(public_path($oldPath));
        }

        Setting::set($item['key'], $item['default']);

        return back()->with('success', 'Foto untuk "' . $item['title'] . '" berhasil dikembalikan ke foto bawaan (default).');
    }
}
