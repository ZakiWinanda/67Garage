<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class AdminServiceController extends Controller
{
    public function getAllServices(Request $request)
    {
        $search   = $request->get('search');
        $category = $request->get('category');

        $services = Service::query()
            ->withCount('bookings')
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($category, fn ($q) => $q->where('category', $category))
            ->orderByDesc('is_active')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        $categories = Service::whereNotNull('category')
            ->distinct()
            ->pluck('category');

        $stats = [
            'total'    => Service::count(),
            'active'   => Service::where('is_active', true)->count(),
            'inactive' => Service::where('is_active', false)->count(),
        ];

        return view('admin.services.index', compact(
            'services',
            'categories',
            'search',
            'category',
            'stats'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'category'           => 'required|string|max:100',
            'price'              => 'required|numeric|min:0',
            'estimated_duration' => 'required|integer|min:5|max:1440',
            'description'        => 'nullable|string|max:1000',
        ]);

        $validated['is_active'] = true;

        Service::create($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Paket servis "' . $validated['name'] . '" berhasil ditambahkan.');
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'category'           => 'required|string|max:100',
            'price'              => 'required|numeric|min:0',
            'estimated_duration' => 'required|integer|min:5|max:1440',
            'description'        => 'nullable|string|max:1000',
        ]);

        $service->update($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Paket servis "' . $service->name . '" berhasil diperbarui.');
    }

    public function toggle(Service $service)
    {
        $service->update(['is_active' => !$service->is_active]);
        $statusText = $service->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.services.index')
            ->with('success', "Paket servis \"{$service->name}\" berhasil {$statusText}.");
    }

    public function destroy(Service $service)
    {
        if ($service->bookings()->exists()) {
            return redirect()->route('admin.services.index')
                ->with('error', "Paket servis \"{$service->name}\" tidak dapat dihapus karena sudah memiliki riwayat booking. Gunakan tombol Nonaktifkan.");
        }

        $name = $service->name;
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', "Paket servis \"{$name}\" berhasil dihapus.");
    }
}
