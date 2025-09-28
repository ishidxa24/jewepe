<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;

// Models (dipakai di closure public)
use App\Models\Setting;
use App\Models\Catalogue;

// Public controllers
use App\Http\Controllers\OrderController;

// Admin controllers
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CatalogController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;

// Middleware
use App\Http\Middleware\AdminAuth;

/*
|--------------------------------------------------------------------------
| Global route patterns (opsional, biar aman)
|--------------------------------------------------------------------------
*/
Route::pattern('order', '\d+');      // {order} harus numerik
Route::pattern('catalogue', '\d+');  // {catalogue} harus numerik

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

// Beranda (cache ringan)
Route::get('/', function () {
    $setting = Cache::remember('setting_1', 300, fn () => Setting::find(1));

    // Prefer named scope "active" jika ada; fallback ke where('is_active',1)
    $items = Cache::remember('home_items', 300, function () {
        $q = Catalogue::query();
        if ((new Catalogue)->hasNamedScope('active')) {
            $q->active();
        } else {
            $q->where('is_active', 1);
        }
        return $q->latest()->limit(6)->get();
    });

    return view('public.home', compact('setting', 'items'));
})->name('home');

// List paket
Route::get('/packages', function () {
    $setting = Cache::remember('setting_1', 300, fn () => Setting::find(1));

    $items = Cache::remember('packages_items', 300, function () {
        $q = Catalogue::query();
        if ((new Catalogue)->hasNamedScope('active')) {
            $q->active();
        } else {
            $q->where('is_active', 1);
        }
        return $q->orderBy('name')->get();
    });

    return view('public.packages', compact('setting', 'items'));
})->name('packages.index');

// Detail paket – implicit binding {catalog:slug}
Route::get('/packages/{catalog:slug}', function (Catalogue $catalog) {
    abort_unless($catalog->is_active, 404);
    $setting = Setting::find(1);
    return view('public.package', compact('setting', 'catalog'));
})
->where('catalog', '[A-Za-z0-9\-]+')
->name('package.show');

// Simpan pesanan (rate limit biar aman dari spam)
Route::post('/orders', [OrderController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('orders.store');

/* ---------- About & Contact (BARU) ---------- */

// ABOUT
Route::get('/about', function () {
    $setting = Cache::remember('setting_1', 300, fn () => Setting::find(1));
    return view('public.about', compact('setting'));
})->name('about');

// CONTACT (form & submit)
Route::get('/contact', function () {
    $setting = Cache::remember('setting_1', 300, fn () => Setting::find(1));
    return view('public.contact', compact('setting'));
})->name('contact.form');

Route::post('/contact', function (\Illuminate\Http\Request $r) {
    $data = $r->validate([
        'name'    => 'required|string|max:120',
        'email'   => 'required|email:rfc,dns|max:120',
        'phone'   => 'nullable|string|max:50',
        'message' => 'required|string|max:2000',
    ]);

    try {
        \Illuminate\Support\Facades\Mail::raw(
            "Pesan dari {$data['name']} ({$data['email']} / {$data['phone']})\n\n{$data['message']}",
            function ($m) use ($data) {
                $to = optional(\App\Models\Setting::find(1))->contact_email ?: 'admin@example.com';
                $m->to($to)->subject('Kontak Website');
            }
        );
    } catch (\Throwable $e) {
        \Log::warning('Mail send failed: '.$e->getMessage());
    }

    return back()->with('ok', 'Terima kasih! Pesan Anda sudah kami terima.');
})
->middleware('throttle:5,1')
->name('contact.send');


/*
|--------------------------------------------------------------------------
| ADMIN AUTH
|--------------------------------------------------------------------------
*/

Route::get('/admin/login',  [AuthController::class, 'form'])->name('admin.login.form');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login');

Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');


/*
|--------------------------------------------------------------------------
| ADMIN AREA (PROTECTED)
|--------------------------------------------------------------------------
*/

Route::middleware(AdminAuth::class)
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard ringkasan
        Route::get('/', function () {
            $recent = \App\Models\Order::with('catalogue')->latest()->limit(5)->get();
            $counts = [
                'new'       => \App\Models\Order::where('status', 'new')->count(),
                'processed' => \App\Models\Order::where('status', 'processed')->count(),
                'done'      => \App\Models\Order::where('status', 'done')->count(),
                'cancelled' => \App\Models\Order::where('status', 'cancelled')->count(),
            ];
            return view('admin.dashboard', compact('recent', 'counts'));
        })->name('dashboard');

        /* ---------- CATALOG CRUD (opsional/maintenance) ---------- */
        Route::prefix('catalog')->name('catalog.')->group(function () {
            Route::get('/',                       [CatalogController::class, 'index'])->name('index');
            Route::get('/create',                 [CatalogController::class, 'create'])->name('create');
            Route::post('/',                      [CatalogController::class, 'store'])->name('store');

            Route::get('/{catalogue}/edit',       [CatalogController::class, 'edit'])->name('edit');
            Route::match(['put', 'patch'], '/{catalogue}', [CatalogController::class, 'update'])->name('update');

            Route::delete('/{catalogue}',         [CatalogController::class, 'destroy'])->name('destroy');

            // aktif/nonaktif cepat
            Route::patch('/{catalogue}/toggle',   [CatalogController::class, 'toggle'])->name('toggle');

            // Duplicate paket (baru)
            Route::post('/{catalogue}/duplicate', [CatalogController::class, 'duplicate'])->name('duplicate');
        });

        /* ---------- ORDERS (utama) ---------- */
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/',                           [AdminOrderController::class, 'index'])->name('index');
            Route::get('/{order}',                    [AdminOrderController::class, 'show'])->name('show');
            Route::patch('/{order}/status',           [AdminOrderController::class, 'updateStatus'])->name('updateStatus');

            // Notifikasi (opsional)
            Route::post('/{order}/notify/email',      [AdminOrderController::class, 'notifyEmail'])
                ->middleware('throttle:10,1')
                ->name('notify.email');

            Route::post('/{order}/notify/wa',         [AdminOrderController::class, 'notifyWa'])
                ->middleware('throttle:10,1')
                ->name('notify.wa');

            Route::delete('/{order}',                 [AdminOrderController::class, 'destroy'])->name('destroy');
        });
    });

/*
|--------------------------------------------------------------------------
| FALLBACK
|--------------------------------------------------------------------------
*/

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
