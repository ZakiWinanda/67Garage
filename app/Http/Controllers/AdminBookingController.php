<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Product;
use App\Mail\BookingTicketMail;
use App\Mail\BookingReminderMail;
use App\Mail\BookingReceiptMail;
use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class AdminBookingController extends Controller
{
    /**
     * Display all bookings with search and status filter
     */
    public function index(Request $request)
    {
        $status = $request->get('status');
        $search = $request->get('search');

        $bookings = Booking::with(['user', 'service', 'voucher', 'items.product'])
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($search, function($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhere('license_plate', 'like', "%{$search}%")
                  ->orWhere('vehicle_model', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all'         => Booking::count(),
            'pending'     => Booking::where('status', 'pending')->count(),
            'confirmed'   => Booking::where('status', 'confirmed')->count(),
            'in_progress' => Booking::where('status', 'in_progress')->count(),
            'completed'   => Booking::where('status', 'completed')->count(),
            'cancelled'   => Booking::where('status', 'cancelled')->count(),
        ];

        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('admin.bookings.index', compact('bookings', 'status', 'search', 'counts', 'products'));
    }

    /**
     * Endpoint AJAX untuk mengecek apakah ada booking baru atau perubahan data
     */
    public function poll(Request $request)
    {
        $status = $request->get('status');
        $search = $request->get('search');

        $query = Booking::query()
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($search, function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhere('license_plate', 'like', "%{$search}%")
                    ->orWhere('vehicle_model', 'like', "%{$search}%")
                    ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$search}%"));
            });

        $latestId = (int) ($query->max('id') ?? 0);
        $totalCount = (int) $query->count();
        $latestUpdated = (string) ($query->max('updated_at') ?? '');

        return response()->json([
            'latest_id'  => $latestId,
            'total'      => $totalCount,
            'signature'  => "{$latestId}|{$totalCount}|{$latestUpdated}",
        ]);
    }


    /**
     * Update status and notes of booking
     */
    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status'      => 'required|in:pending,confirmed,in_progress,completed,cancelled',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $booking->update([
            'status'      => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);

        if ($request->status === 'completed' && !$booking->receipt_number) {
            $booking->ensureReceiptNumber();
        }

        FonnteService::sendStatusUpdated($booking);

        return back()->with('success', 'Status booking berhasil diperbarui menjadi: ' . $booking->status_label['label']);
    }

    /**
     * Tambah produk/sparepart tambahan di luar paket servis ke booking
     */
    public function addItem(Request $request, Booking $booking)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1|max:100',
        ]);

        $product = Product::findOrFail($request->product_id);
        $qty = (int) $request->quantity;

        if ($product->stock < $qty) {
            return back()->with('error', "Stok \"{$product->name}\" tidak mencukupi (tersisa {$product->stock} {$product->unit}).");
        }

        DB::transaction(function () use ($booking, $product, $qty) {
            $existingItem = $booking->items()->where('product_id', $product->id)->first();

            if ($existingItem) {
                $newQty = $existingItem->quantity + $qty;
                $existingItem->update([
                    'quantity' => $newQty,
                    'subtotal' => $newQty * (float) $existingItem->unit_price,
                ]);
            } else {
                $booking->items()->create([
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'quantity'     => $qty,
                    'unit_price'   => $product->price,
                    'subtotal'     => $qty * (float) $product->price,
                ]);
            }

            $product->decrement('stock', $qty);
            $booking->recalculateTotals();
        });

        $redirect = back()->with('success', "Berhasil menambahkan {$qty} {$product->unit} \"{$product->name}\" ke tagihan servis #{$booking->booking_code}.");
        if ($request->input('from_modal') === 'receipt') {
            $redirect->with('open_receipt_booking_id', $booking->id);
        } elseif ($request->input('from_modal') === 'detail') {
            $redirect->with('open_detail_booking_id', $booking->id);
        }

        return $redirect;
    }

    /**
     * Hapus produk/sparepart tambahan dari booking (dan kembalikan stok)
     */
    public function removeItem(Request $request, Booking $booking, BookingItem $item)
    {
        if ($item->booking_id !== $booking->id) {
            abort(404);
        }

        $itemName = $item->product_name;

        DB::transaction(function () use ($booking, $item) {
            if ($item->product_id && $item->product) {
                $item->product->increment('stock', $item->quantity);
            }

            $item->delete();
            $booking->recalculateTotals();
        });

        $redirect = back()->with('success', "Item tambahan \"{$itemName}\" berhasil dihapus dan stok dikembalikan.");
        if ($request->input('from_modal') === 'receipt') {
            $redirect->with('open_receipt_booking_id', $booking->id);
        } elseif ($request->input('from_modal') === 'detail') {
            $redirect->with('open_detail_booking_id', $booking->id);
        }

        return $redirect;
    }

    /**
     * Halaman Pratinjau Struk Servis Resmi (bisa tambah barang tambahan & kirim ke email)
     */
    public function receipt(Booking $booking)
    {
        $booking->load(['user', 'service', 'voucher', 'items.product']);
        $booking->recalculateTotals();
        $booking->ensureReceiptNumber();
        $booking->refresh();

        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('admin.bookings.receipt', compact('booking', 'products'));
    }

    /**
     * Kirim Struk Servis Resmi ke email pelanggan
     */
    public function sendReceipt(Booking $booking)
    {
        $booking->load(['user', 'service', 'voucher', 'items.product']);
        $email = $booking->user?->email;

        if (!$email) {
            return back()->with('error', 'Pelanggan tidak memiliki alamat email yang valid.');
        }

        $booking->recalculateTotals();
        $receiptNo = $booking->ensureReceiptNumber();
        $booking->refresh();

        try {
            Mail::to($email)->send(new BookingReceiptMail($booking));
            $booking->update(['receipt_printed_at' => now()]);
            FonnteService::sendReceipt($booking);
            return back()->with('success', "🧾 Struk servis #{$receiptNo} berhasil dikirim ke email {$email}!");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengirim struk ke email: ' . $e->getMessage());
        }
    }

    /**
     * Kirim ulang tiket booking via email
     */
    public function resendTicket(Booking $booking)
    {
        $email = $booking->user?->email;
        if (!$email) {
            return back()->with('error', 'Pelanggan tidak memiliki alamat email yang valid.');
        }

        try {
            Mail::to($email)->send(new BookingTicketMail($booking));
            $booking->update(['ticket_sent_at' => now()]);
            return back()->with('success', "📧 Tiket booking #{$booking->booking_code} berhasil dikirim ke {$email}!");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengirim email: ' . $e->getMessage());
        }
    }

    /**
     * Kirim email reminder H-1 manual
     */
    public function sendReminder(Booking $booking)
    {
        $email = $booking->user?->email;
        if (!$email) {
            return back()->with('error', 'Pelanggan tidak memiliki alamat email yang valid.');
        }

        try {
            Mail::to($email)->send(new BookingReminderMail($booking));
            $booking->update(['reminder_sent_at' => now()]);
            FonnteService::sendReminder($booking);
            return back()->with('success', "🔔 Email pengingat (reminder H-1) berhasil dikirim ke {$email}!");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengirim email reminder: ' . $e->getMessage());
        }
    }

    /**
     * Delete booking
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', 'Data booking berhasil dihapus.');
    }
}
