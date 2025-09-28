@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-8">
  <h1 class="text-2xl font-semibold mb-4">Katalog Paket</h1>

  @if ($items->isEmpty())
    <div class="rounded-2xl bg-white border border-slate-200 p-6 text-slate-600">
      Belum ada paket aktif.
      <a href="{{ route('home') }}" class="underline">Kembali</a>
    </div>
  @else
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
      @foreach ($items as $it)
        <div class="rounded-2xl bg-white border border-slate-200 shadow-sm">
          <div class="p-5 space-y-2">
            <h2 class="text-lg font-semibold">{{ $it->name }}</h2>
            <div class="text-sm text-slate-600">
              Rp <span class="font-semibold">{{ number_format($it->price,0,',','.') }}</span>
            </div>
            @if($it->description)
              <p class="text-sm text-slate-600 line-clamp-3">{{ $it->description }}</p>
            @endif

            <div class="pt-3">
              <a href="{{ route('package.show', $it->slug) }}"
                 class="inline-flex items-center rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">
                Lihat Detail
              </a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection
