{{-- resources/views/admin/catalog/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl mt-8 space-y-6">

  {{-- Header + tombol balik & tambah --}}
  <div class="flex items-center justify-between gap-3">
    <div class="flex items-center gap-3">
      <a href="{{ route('admin.dashboard') }}"
         class="rounded-xl border border-slate-300 px-3 py-2 text-sm hover:bg-slate-50">
        ← Dashboard
      </a>
      <h1 class="text-2xl font-semibold text-slate-900">Katalog</h1>
    </div>

    <a href="{{ route('admin.catalog.create') }}"
       class="rounded-xl bg-slate-900 text-white px-4 py-2">
      Tambah
    </a>
  </div>

  {{-- Flash --}}
  @if(session('ok'))
    <div class="rounded-xl border border-green-200 bg-green-50 text-green-700 px-4 py-2">
      {{ session('ok') }}
    </div>
  @endif

  {{-- Ringkasan cepat (opsional) --}}
  @isset($counts)
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
      <div class="rounded-lg border border-slate-200 bg-white p-3">
        <div class="text-slate-500">Semua</div>
        <div class="text-lg font-semibold">{{ $counts['all'] ?? 0 }}</div>
      </div>
      <div class="rounded-lg border border-green-200 bg-green-50 p-3">
        <div class="text-slate-600">Aktif</div>
        <div class="text-lg font-semibold text-green-700">{{ $counts['active'] ?? 0 }}</div>
      </div>
      <div class="rounded-lg border border-amber-200 bg-amber-50 p-3">
        <div class="text-slate-600">Nonaktif</div>
        <div class="text-lg font-semibold text-amber-700">{{ $counts['inactive'] ?? 0 }}</div>
      </div>
    </div>
  @endisset

  {{-- Filter & Pencarian --}}
  <form method="GET" action="{{ route('admin.catalog.index') }}" class="flex flex-wrap items-end gap-3">
    <div>
      <label class="text-sm block">Aktif?</label>
      <select name="active" class="rounded-lg border-slate-300">
        <option value="">Semua</option>
        <option value="1" @selected(request('active')==='1')>Aktif</option>
        <option value="0" @selected(request('active')==='0')>Nonaktif</option>
      </select>
    </div>
    <div>
      <label class="text-sm block">Cari</label>
      <input type="text" name="q" value="{{ request('q') }}" placeholder="nama/slug"
             class="rounded-lg border-slate-300">
    </div>
    <button class="rounded-lg bg-slate-900 text-white px-4 py-2">Terapkan</button>
    @if(request()->hasAny(['q','active']))
      <a href="{{ route('admin.catalog.index') }}" class="text-sm underline text-slate-600">Reset</a>
    @endif
  </form>

  {{-- List item --}}
  @if($items->count())
    <div class="space-y-3">
      @foreach ($items as $it)
        <div class="rounded-2xl border border-slate-200 bg-white px-5 py-4">
          <div class="flex items-center justify-between gap-4">
            <div class="min-w-0">
              <div class="flex items-center gap-2">
                <div class="font-medium truncate">{{ $it->name }}</div>
                @if($it->is_active)
                  <span class="px-2 py-0.5 rounded text-xs border border-green-200 bg-green-50 text-green-700">Aktif</span>
                @else
                  <span class="px-2 py-0.5 rounded text-xs border border-amber-200 bg-amber-50 text-amber-700">Nonaktif</span>
                @endif
              </div>
              <div class="text-sm text-slate-600">
                Rp {{ number_format((int)$it->price, 0, ',', '.') }}
                <span class="mx-2">•</span>
                <span class="text-xs">Slug: {{ $it->slug }}</span>
              </div>
              @if($it->description)
                <div class="text-sm text-slate-600 line-clamp-2 mt-1">{{ $it->description }}</div>
              @endif
            </div>

            {{-- Aksi --}}
            <div class="flex items-center gap-2 shrink-0">
              {{-- Toggle aktif/nonaktif --}}
              <form method="POST" action="{{ route('admin.catalog.toggle', $it) }}">
                @csrf @method('PATCH')
                <button class="rounded-lg border px-3 py-2 text-sm
                               {{ $it->is_active ? 'border-amber-300 text-amber-700 bg-amber-50' : 'border-green-300 text-green-700 bg-green-50' }}">
                  {{ $it->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                </button>
              </form>

              {{-- Edit --}}
              <a href="{{ route('admin.catalog.edit', $it) }}"
                 class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                Edit
              </a>

              {{-- Duplikat (opsional, tampil jika rute ada) --}}
              @if (Route::has('admin.catalog.duplicate'))
                <form method="POST" action="{{ route('admin.catalog.duplicate', $it) }}"
                      onsubmit="return confirm('Gandakan paket \"{{ $it->name }}\"?');">
                  @csrf
                  <button class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    Duplikat
                  </button>
                </form>
              @endif

              {{-- Hapus --}}
              <form method="POST" action="{{ route('admin.catalog.destroy', $it) }}"
                    onsubmit="return confirm('Hapus paket \"{{ $it->name }}\"?');">
                @csrf @method('DELETE')
                <button class="rounded-lg border border-rose-300 text-rose-700 bg-rose-50 px-3 py-2 text-sm">
                  Hapus
                </button>
              </form>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    {{-- Pagination --}}
    <div>
      {{ $items->withQueryString()->links() }}
    </div>
  @else
    {{-- Empty state --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center">
      <div class="text-slate-600">Belum ada paket yang sesuai filter.</div>
      <div class="mt-3">
        <a href="{{ route('admin.catalog.create') }}" class="rounded-xl bg-slate-900 text-white px-4 py-2 inline-block">
          Tambah Paket Pertama
        </a>
      </div>
    </div>
  @endif

</div>
@endsection
