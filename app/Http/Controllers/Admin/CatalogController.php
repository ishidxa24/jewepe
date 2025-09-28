<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Catalogue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class CatalogController extends Controller
{
    /** GET /admin/catalog */
    public function index(Request $r)
    {
        $q = Catalogue::query()->orderBy('name');

        // Search (?q=)
        if ($r->filled('q')) {
            $term = trim($r->q);
            $q->where(function ($qq) use ($term) {
                $qq->where('name', 'like', "%{$term}%")
                   ->orWhere('slug', 'like', "%{$term}%");
            });
        }

        // Filter aktif (?active=1|0)
        if ($r->filled('active')) {
            $q->where('is_active', (int) $r->active);
        }

        $items = $q->paginate(15)->withQueryString();

        // Ringkasan kecil (opsional)
        $counts = [
            'all'      => Catalogue::count(),
            'active'   => Catalogue::where('is_active', 1)->count(),
            'inactive' => Catalogue::where('is_active', 0)->count(),
        ];

        return view('admin.catalog.index', compact('items', 'counts'));
    }

    /** GET /admin/catalog/create */
    public function create()
    {
        $catalogue = new Catalogue();

        // Kirim dua nama variabel agar kompatibel dengan Blade kamu
        return view('admin.catalog.form', [
            'catalogue' => $catalogue,
            'item'      => $catalogue,
            'mode'      => 'create',
        ]);
    }

    /** POST /admin/catalog */
    public function store(Request $r)
    {
        $data = $r->validate([
            'name'        => 'required|string|max:150',
            'price'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'is_active'   => 'sometimes|boolean',
        ]);

        $data['slug']      = $this->uniqueSlug($data['name']);
        $data['is_active'] = $r->boolean('is_active');

        Catalogue::create($data);

        $this->flushPublicCache();

        return redirect()->route('admin.catalog.index')->with('ok', 'Paket berhasil dibuat.');
    }

    /** GET /admin/catalog/{catalogue}/edit */
    public function edit(Catalogue $catalogue)
    {
        return view('admin.catalog.form', [
            'catalogue' => $catalogue,
            'item'      => $catalogue,
            'mode'      => 'edit',
        ]);
    }

    /** PUT/PATCH /admin/catalog/{catalogue} */
    public function update(Request $r, Catalogue $catalogue)
    {
        $data = $r->validate([
            'name'        => 'required|string|max:150',
            'price'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'is_active'   => 'sometimes|boolean',
        ]);

        // Perbarui slug jika nama berubah (tetap unik)
        if ($catalogue->name !== $data['name']) {
            $data['slug'] = $this->uniqueSlug($data['name'], $catalogue->id);
        }

        $data['is_active'] = $r->boolean('is_active');

        $catalogue->update($data);

        $this->flushPublicCache();

        return redirect()->route('admin.catalog.index')->with('ok', 'Paket diperbarui.');
    }

    /** DELETE /admin/catalog/{catalogue} */
    public function destroy(Catalogue $catalogue)
    {
        $catalogue->delete();

        $this->flushPublicCache();

        return back()->with('ok', 'Paket dihapus.');
    }

    /** PATCH /admin/catalog/{catalogue}/toggle */
    public function toggle(Catalogue $catalogue)
    {
        $catalogue->update(['is_active' => ! $catalogue->is_active]);

        $this->flushPublicCache();

        return back()->with('ok', 'Status paket diubah.');
    }

    /** POST /admin/catalog/{catalogue}/duplicate (opsional) */
    public function duplicate(Catalogue $catalogue)
    {
        $copy = $catalogue->replicate(['slug']); // slug akan digenerate baru
        $copy->name = $catalogue->name.' (Copy)';
        $copy->slug = $this->uniqueSlug($copy->name);
        $copy->save();

        $this->flushPublicCache();

        return redirect()->route('admin.catalog.index')->with('ok', 'Paket digandakan.');
    }

    /* ================== Helpers ================== */

    /** Buat slug unik; abaikan ID tertentu saat update */
    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;

        while (
            Catalogue::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }

    /** Bersihkan cache publik agar halaman user ikut update */
    private function flushPublicCache(): void
    {
        Cache::forget('home_items');
        Cache::forget('packages_items');
    }
}
