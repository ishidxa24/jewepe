@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-2xl mt-8 bg-white rounded-2xl shadow p-6">

  <h1 class="text-xl font-semibold mb-4">Tambah Paket</h1>

  {{-- tampilkan error validasi singkat --}}
  @if ($errors->any())
    <div class="mb-4 text-sm text-rose-700 bg-rose-50 border border-rose-200 rounded-lg px-3 py-2">
      {{ $errors->first() }}
    </div>
  @endif

  <form method="POST" action="{{ route('admin.catalog.store') }}" class="space-y-5">
    @csrf

    <div>
      <label class="block text-sm mb-1">Nama Paket</label>
      <input name="name" value="{{ old('name') }}"
             class="w-full rounded-lg bg-slate-100 px-4 py-2" required>
    </div>

    <div>
      <label class="block text-sm mb-1">Harga (Rp)</label>
      <input name="price" type="number" min="0" step="1" value="{{ old('price') }}"
             class="w-full rounded-lg bg-slate-100 px-4 py-2" required>
    </div>

    <div>
      <label class="block text-sm mb-1">Deskripsi</label>
      <textarea name="description" rows="4"
                class="w-full rounded-lg bg-slate-100 px-4 py-2"
      >{{ old('description') }}</textarea>
    </div>

    <label class="inline-flex items-center gap-2">
      <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
      <span class="text-sm">Aktif</span>
    </label>

    <div class="flex gap-3">
      <a href="{{ route('admin.catalog.index') }}" class="px-4 py-2 rounded-lg bg-slate-200">Batal</a>
      <button class="px-4 py-2 rounded-lg bg-slate-900 text-white">Simpan</button>
    </div>
  </form>
</div>
@endsection
