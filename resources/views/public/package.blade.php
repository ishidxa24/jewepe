@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-8 grid md:grid-cols-5 gap-8">

  {{-- Info paket --}}
  <div class="md:col-span-3 space-y-4">
    <h1 class="text-2xl font-semibold">{{ $catalog->name }}</h1>

    <div class="text-slate-600">
      Harga:
      <span class="font-semibold">Rp {{ number_format($catalog->price, 0, ',', '.') }}</span>
    </div>

    @if(!empty($catalog->description))
      <p class="text-slate-700">{{ $catalog->description }}</p>
    @else
      <p class="text-slate-500 text-sm">Belum ada deskripsi.</p>
    @endif

    <a href="{{ route('packages.index') }}" class="text-sm underline text-slate-600">
      ← Kembali ke Katalog
    </a>
  </div>

  {{-- Form pesan --}}
  <div class="md:col-span-2">
    <div class="rounded-2xl bg-white shadow p-6">
      <h2 class="text-lg font-semibold mb-3">Pesan Paket Ini</h2>

      @if (session('ok'))
        <div class="mb-3 text-sm text-green-700 bg-green-50 border border-green-200 rounded-lg px-3 py-2">
          {{ session('ok') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="mb-3 text-sm text-rose-700 bg-rose-50 border border-rose-200 rounded-lg px-3 py-2">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('orders.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="catalogue_id" value="{{ $catalog->id }}">

        <div>
          <label class="block text-sm mb-1">Nama</label>
          <input name="customer_name" value="{{ old('customer_name') }}" required
                 autocomplete="name"
                 class="w-full rounded-lg bg-slate-100 px-4 py-2">
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-sm mb-1">Email</label>
            <input name="email" type="email" value="{{ old('email') }}" required
                   autocomplete="email"
                   class="w-full rounded-lg bg-slate-100 px-4 py-2">
          </div>
          <div>
            <label class="block text-sm mb-1">No. HP</label>
            <input name="phone" value="{{ old('phone') }}" required
                   autocomplete="tel"
                   class="w-full rounded-lg bg-slate-100 px-4 py-2">
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-sm mb-1">Tanggal Acara</label>
            <input name="event_date" type="date" value="{{ old('event_date') }}"
                   class="w-full rounded-lg bg-slate-100 px-4 py-2">
          </div>
          <div>
            <label class="block text-sm mb-1">Jumlah (qty)</label>
            <input name="quantity" type="number" min="1" value="{{ old('quantity', 1) }}" required
                   class="w-full rounded-lg bg-slate-100 px-4 py-2">
          </div>
        </div>

        <div>
          <label class="block text-sm mb-1">Catatan</label>
          <textarea name="notes" rows="3" class="w-full rounded-lg bg-slate-100 px-4 py-2">{{ old('notes') }}</textarea>
        </div>

        <button class="w-full rounded-xl bg-slate-900 text-white py-3">Kirim Pesanan</button>
      </form>
    </div>
  </div>

</div>
@endsection
