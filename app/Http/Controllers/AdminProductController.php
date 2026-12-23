<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Booking;
use App\Models\BookingItem;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $search   = $request->get('search');
        $category = $request->get('category');
        $activeTab = $request->get('tab', 'katalog'); // 'katalog' or 'omset'

        // 1. Query Produk Inventaris
        $products = Product::query()
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            })
            ->when($category, fn ($q) => $q->where('category', $category))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $categories = Product::whereNotNull('category')
            ->distinct()
            ->pluck('category');

        // 2. Statistik Inventaris Fisik
        $stats = [
            'total'     => Product::count(),
            'active'    => Product::where('is_active', true)->count(),
            'low_stock' => Product::where('stock', '<=', 5)->count(),
        ];

        // 3. Statistik Dashboard Pendapatan / Omset (hanya dari servis yang sudah selesai / completed)
        $completedProductRevenue = (float) BookingItem::whereHas('booking', fn($q) => $q->where('status', 'completed'))->sum('subtotal');
        $completedTotalWorkshop  = (float) Booking::where('status', 'completed')->sum('total_price');
        $completedItemsSold      = (int)   BookingItem::whereHas('booking', fn($q) => $q->where('status', 'completed'))->sum('quantity');
        $inventoryAssetValue     = (float) Product::all()->sum(fn($p) => (float)$p->price * (int)$p->stock);

        $revenueStats = [
            'product_revenue'     => $completedProductRevenue,
            'total_workshop'      => $completedTotalWorkshop,
            'items_sold'          => $completedItemsSold,
            'asset_value'         => $inventoryAssetValue,
        ];

        // 4. Top Selling Products (Produk Terlaris dari servis selesai)
        $topProducts = BookingItem::selectRaw('product_name, sum(quantity) as total_qty, sum(subtotal) as total_revenue')
            ->whereHas('booking', fn($q) => $q->where('status', 'completed'))
            ->groupBy('product_name')
            ->orderByDesc('total_revenue')
            ->take(5)
            ->get();

        // 5. Riwayat Transaksi Penjualan Produk Tambahan (konsisten hanya servis selesai)
        $recentSales = BookingItem::with(['booking.user', 'product'])
            ->whereHas('booking', fn($q) => $q->where('status', 'completed'))
            ->latest()
            ->take(20)
            ->get();

        return view('admin.products.index', compact(
            'products',
            'categories',
            'search',
            'category',
            'stats',
            'revenueStats',
            'topProducts',
            'recentSales',
            'activeTab'
        ));
    }

    public function addProduct(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'sku'         => 'nullable|string|max:50|unique:products,sku',
            'category'    => 'nullable|string|max:100',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'unit'        => 'required|string|max:30',
            'description' => 'nullable|string|max:1000',
        ]);

        $validated['is_active'] = true;

        Product::create($validated);

        return redirect()->route('admin.products.index', ['tab' => 'katalog'])
            ->with('success', 'Produk inventaris "' . $validated['name'] . '" berhasil ditambahkan.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'sku'         => 'nullable|string|max:50|unique:products,sku,' . $product->id,
            'category'    => 'nullable|string|max:100',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'unit'        => 'required|string|max:30',
            'description' => 'nullable|string|max:1000',
        ]);

        $product->update($validated);

        return redirect()->route('admin.products.index', ['tab' => 'katalog'])
            ->with('success', 'Data produk "' . $product->name . '" berhasil diperbarui.');
    }

    public function toggle(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);
        $statusText = $product->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.products.index', ['tab' => 'katalog'])
            ->with('success', "Produk \"{$product->name}\" berhasil {$statusText}.");
    }

    public function deleteProduct(Product $product)
    {
        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index', ['tab' => 'katalog'])
            ->with('success', "Produk \"{$name}\" berhasil dihapus dari inventaris.");
    }
}
