@extends('layouts.app')

@section('content')
  <div class="mx-auto max-w-6xl mt-8 space-y-6">

    {{-- Header --}}
    <header class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-semibold text-slate-900">Admin Dashboard</h1>
        <p class="text-slate-600 text-sm">
          Kelola pesanan, ubah status, dan (opsional) atur katalog WO.
        </p>
      </div>
      <span class="text-xs rounded-full bg-slate-900 text-white px-3 py-1">Admin</span>
    </header>

    {{-- Kartu CTA utama --}}
    <section class="grid gap-6 md:grid-cols-2" aria-label="Tautan cepat">
      {{-- Kelola Pesanan (UTAMA) --}}
      <a href="{{ route('admin.orders.index') }}"
         class="group rounded-2xl bg-white shadow hover:shadow-lg transition-shadow p-6 border border-slate-100 focus:outline-none focus:ring-2 focus:ring-slate-300">
        <h3 class="text-lg font-semibold text-slate-900">Kelola Pesanan</h3>
        <p class="text-slate-600 mt-1 text-sm">
          Lihat daftar pesanan, approve/cancel/done, kirim notifikasi Email/WhatsApp.
        </p>
        <div class="mt-4 inline-flex items-center text-slate-900 group-hover:underline">
          Buka Pesanan
          <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
          </svg>
        </div>
      </a>

      {{-- Kelola Katalog (opsional/maintenance) --}}
      <a href="{{ route('admin.catalog.index') }}"
         class="group rounded-2xl bg-white shadow hover:shadow-lg transition-shadow p-6 border border-slate-100 focus:outline-none focus:ring-2 focus:ring-slate-300">
        <h3 class="text-lg font-semibold text-slate-900">Kelola Katalog</h3>
        <p class="text-slate-600 mt-1 text-sm">Tambah, ubah, atau nonaktifkan paket (opsional/maintenance).</p>
        <div class="mt-4 inline-flex items-center text-slate-900 group-hover:underline">
          Buka Katalog
          <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
          </svg>
        </div>
      </a>
    </section>

    {{-- Ringkasan cepat --}}
    @php
      // Fallback aman kalau variabel belum dikirim dari route/controller
      $counts = $counts ?? ['new'=>0,'processed'=>0,'done'=>0,'cancelled'=>0];
      $recent = $recent ?? [];
      $badge = fn ($s) => [
        'new'       => 'bg-yellow-50 text-yellow-700 border-yellow-200',
        'processed' => 'bg-blue-50 text-blue-700 border-blue-200',
        'done'      => 'bg-green-50 text-green-700 border-green-200',
        'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
      ][$s] ?? 'bg-slate-50 text-slate-700 border-slate-200';
    @endphp

    <section class="grid gap-6 md:grid-cols-2">
      {{-- KPI status --}}
      <div class="rounded-2xl bg-white shadow p-6 border border-slate-100">
        <h3 class="text-lg font-semibold text-slate-900 mb-3">Ringkasan Status</h3>
        <dl class="grid grid-cols-2 gap-3 text-sm">
          <div class="rounded-lg border border-yellow-200 bg-yellow-50 p-3">
            <dt class="text-slate-600">Baru</dt>
            <dd class="text-xl font-semibold text-yellow-700">{{ (int)($counts['new'] ?? 0) }}</dd>
          </div>
          <div class="rounded-lg border border-blue-200 bg-blue-50 p-3">
            <dt class="text-slate-600">Diproses</dt>
            <dd class="text-xl font-semibold text-blue-700">{{ (int)($counts['processed'] ?? 0) }}</dd>
          </div>
          <div class="rounded-lg border border-green-200 bg-green-50 p-3">
            <dt class="text-slate-600">Selesai</dt>
            <dd class="text-xl font-semibold text-green-700">{{ (int)($counts['done'] ?? 0) }}</dd>
          </div>
          <div class="rounded-lg border border-rose-200 bg-rose-50 p-3">
            <dt class="text-slate-600">Batal</dt>
            <dd class="text-xl font-semibold text-rose-700">{{ (int)($counts['cancelled'] ?? 0) }}</dd>
          </div>
        </dl>
      </div>

      {{-- Pesanan terbaru --}}
      <div class="rounded-2xl bg-white shadow p-6 border border-slate-100">
        <h3 class="text-lg font-semibold text-slate-900 mb-3">Pesanan Terbaru</h3>

        @if (count($recent))
          <ul class="divide-y" aria-label="Daftar pesanan terbaru">
            @foreach($recent as $o)
              <li class="py-3 flex items-start justify-between gap-4">
                <div class="min-w-0">
                  <div class="font-medium truncate">
                    {{ $o->order_code ?? ('#'.$o->id) }} — {{ optional($o->catalogue)->name ?? '-' }}
                  </div>
                  <div class="text-xs text-slate-600">
                    {{ $o->customer_name }} • {{ $o->created_at->format('Y-m-d H:i') }}
                  </div>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                  <span class="px-2 py-1 rounded text-[11px] border {{ $badge($o->status) }}">
                    {{ ucfirst($o->status) }}
                  </span>
                  <a href="{{ route('admin.orders.show', $o) }}"
                     class="text-slate-900 underline text-sm">Detail</a>
                </div>
              </li>
            @endforeach
          </ul>
          <div class="mt-3">
            <a href="{{ route('admin.orders.index') }}" class="text-sm underline text-slate-600">
              Lihat semua pesanan →
            </a>
          </div>
        @else
          <p class="text-sm text-slate-500">Belum ada pesanan.</p>
        @endif
      </div>
    </section>

    {{-- Info bebas --}}
    <section class="rounded-2xl bg-white shadow p-6 border border-slate-100">
      <h3 class="text-lg font-semibold text-slate-900">Informasi</h3>
      <p class="text-slate-600 mt-2 text-sm">
        Konten bebas: pengumuman, SOP singkat, atau quick tips untuk admin.
      </p>
    </section>

  </div>
@endsection
