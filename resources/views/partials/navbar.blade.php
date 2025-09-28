{{-- resources/views/partials/navbar.blade.php --}}
@php
  // Sedang berada di area admin?
  $inAdmin   = request()->is('admin') || request()->is('admin/*');
  // User admin terautentikasi?
  $adminUser = auth('admin')->user();

  // Helper kelas aktif untuk link publik
  $isActive = function (array|string $names) {
      $names = (array) $names;
      return request()->routeIs(...$names) ? 'underline underline-offset-4' : 'hover:opacity-80';
  };
@endphp

<nav class="mx-auto max-w-7xl mt-6 px-4">
  <div class="flex items-center justify-between rounded-2xl bg-slate-900 px-5 py-3 text-white">

    {{-- Brand --}}
    <a href="{{ $inAdmin ? route('admin.dashboard') : route('home') }}"
       class="font-semibold tracking-wide">
      JeWePe{{ $inAdmin ? ' Admin' : '' }}
    </a>

    {{-- Desktop menu --}}
    <div class="hidden sm:flex items-center gap-6">
      @if ($inAdmin)
        {{-- ===== ADMIN AREA ===== --}}
        <a href="{{ route('admin.dashboard') }}" class="hover:opacity-80">Dashboard</a>

        @if (Route::has('admin.orders.index'))
          <a href="{{ route('admin.orders.index') }}" class="hover:opacity-80">Orders</a>
        @endif

        @if (Route::has('admin.catalog.index'))
          <a href="{{ route('admin.catalog.index') }}" class="hover:opacity-80">Catalog</a>
        @endif

        @if ($adminUser)
          <span class="text-white/70 text-sm">Hi, {{ $adminUser->name }}</span>
          @if (Route::has('admin.logout'))
            <form method="POST" action="{{ route('admin.logout') }}" class="inline">
              @csrf
              <button class="rounded-xl bg-white/10 px-3 py-1 hover:bg-white/20">Logout</button>
            </form>
          @endif
        @endif
      @else
        {{-- ===== PUBLIC AREA ===== --}}
        <a href="{{ route('home') }}" class="{{ $isActive('home') }}">Home</a>
        <a href="{{ route('packages.index') }}" class="{{ $isActive('packages.index') }}">Paket</a>

        {{-- About & Contact menuju route (fallback ke # bila belum terdaftar) --}}
        @php
          $aboutUrl   = Route::has('about')        ? route('about')        : '#about';
          $contactUrl = Route::has('contact.form') ? route('contact.form') : '#contact';
        @endphp
        <a href="{{ $aboutUrl }}" class="{{ $isActive('about') }}">About us</a>
        <a href="{{ $contactUrl }}" class="{{ $isActive(['contact.form','contact.send']) }}">Contact us</a>
        {{-- Tidak ada tombol "Admin" di publik --}}
      @endif
    </div>

    {{-- Mobile: burger tanpa JS (pakai <details>) --}}
    <details class="sm:hidden relative">
      <summary class="list-none cursor-pointer select-none rounded-lg bg-white/10 px-3 py-1">
        Menu
      </summary>
      <div class="absolute right-0 mt-2 w-44 rounded-xl bg-white text-slate-900 shadow-lg overflow-hidden z-20">
        @if ($inAdmin)
          <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 hover:bg-slate-50">Dashboard</a>
          @if (Route::has('admin.orders.index'))
            <a href="{{ route('admin.orders.index') }}" class="block px-4 py-2 hover:bg-slate-50">Orders</a>
          @endif
          @if (Route::has('admin.catalog.index'))
            <a href="{{ route('admin.catalog.index') }}" class="block px-4 py-2 hover:bg-slate-50">Catalog</a>
          @endif
          @if ($adminUser && Route::has('admin.logout'))
            <form method="POST" action="{{ route('admin.logout') }}">
              @csrf
              <button class="w-full text-left px-4 py-2 hover:bg-slate-50">Logout</button>
            </form>
          @endif
        @else
          <a href="{{ route('home') }}" class="block px-4 py-2 hover:bg-slate-50">Home</a>
          <a href="{{ route('packages.index') }}" class="block px-4 py-2 hover:bg-slate-50">Paket</a>
          <a href="{{ $aboutUrl }}" class="block px-4 py-2 hover:bg-slate-50">About us</a>
          <a href="{{ $contactUrl }}" class="block px-4 py-2 hover:bg-slate-50">Contact us</a>
        @endif
      </div>
    </details>

  </div>
</nav>
