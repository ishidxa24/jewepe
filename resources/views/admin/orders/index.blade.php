@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-6 space-y-5">
  <h1 class="text-2xl font-semibold">Daftar Pesanan</h1>

  @if(session('ok'))
    <div class="rounded-lg border border-green-200 bg-green-50 text-green-700 px-4 py-2">
      {{ session('ok') }}
    </div>
  @endif

  {{-- Filter --}}
  <form class="flex flex-wrap gap-3 items-end" method="GET" action="{{ route('admin.orders.index') }}">
    <div>
      <label class="text-sm block">Status</label>
      <select name="status" class="rounded-lg border-slate-300">
        <option value="">Semua</option>
        @foreach (['new'=>'Baru','processed'=>'Diproses','done'=>'Selesai','cancelled'=>'Batal'] as $k => $v)
          <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
        @endforeach
      </select>
    </div>

    <div>
      <label class="text-sm block">Cari</label>
      <input name="q" value="{{ request('q') }}" class="rounded-lg border-slate-300" placeholder="nama/email/hp">
    </div>

    <button class="rounded-lg bg-slate-900 text-white px-4 py-2">Terapkan</button>
    @if(request()->hasAny(['status','q']))
      <a href="{{ route('admin.orders.index') }}" class="text-sm underline text-slate-600">Reset</a>
    @endif
  </form>

  <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
    <table class="min-w-full text-sm">
      <thead class="bg-slate-50">
        <tr class="text-left">
          <th class="px-4 py-3">Tgl</th>
          <th class="px-4 py-3">Order</th>
          <th class="px-4 py-3">Paket</th>
          <th class="px-4 py-3">Pemesan</th>
          <th class="px-4 py-3">Total</th>
          <th class="px-4 py-3">Status</th>
          <th class="px-4 py-3 w-[420px]">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($orders as $o)
          <tr class="border-t">
            <td class="px-4 py-3 whitespace-nowrap">
              {{ optional($o->created_at)->format('Y-m-d H:i') ?? '—' }}
            </td>

            <td class="px-4 py-3">
              <div class="font-medium">{{ $o->order_code ?? '—' }}</div>
              <div class="text-xs text-slate-500">ID: {{ $o->id }}</div>
            </td>

            <td class="px-4 py-3">
              {{ $o->catalogue->name ?? '-' }}
            </td>

            <td class="px-4 py-3">
              <div class="font-medium">{{ $o->customer_name }}</div>
              <div class="text-xs text-slate-500">
                {{ $o->email }} • {{ $o->phone }}
              </div>
            </td>

            <td class="px-4 py-3 whitespace-nowrap">
              @php
                $nominal = (int)($o->total_amount ?? $o->total ?? 0);
              @endphp
              {{ 'Rp '.number_format($nominal, 0, ',', '.') }}
            </td>

            {{-- STATUS (tanpa @class agar tidak memicu cssConflict) --}}
            <td class="px-4 py-3">
              @php
                $badge = [
                  'new'       => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                  'processed' => 'bg-blue-50 text-blue-700 border-blue-200',
                  'done'      => 'bg-green-50 text-green-700 border-green-200',
                  'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
                ][$o->status] ?? 'bg-slate-50 text-slate-700 border-slate-200';
              @endphp
              <span class="px-2 py-1 rounded text-xs border {{ $badge }}">
                {{ ucfirst($o->status) }}
              </span>
            </td>

            <td class="px-4 py-3">
              <div class="flex flex-wrap gap-2 items-center">
                {{-- Form ubah status cepat --}}
                <form action="{{ route('admin.orders.updateStatus', $o) }}" method="POST" class="flex items-center gap-2">
                  @csrf
                  @method('PATCH')
                  <select name="status" class="rounded-lg border-slate-300">
                    @foreach (['new','processed','done','cancelled'] as $s)
                      <option value="{{ $s }}" @selected($o->status === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                  </select>
                  <input type="text" name="note" class="rounded-lg border-slate-300" placeholder="Catatan (opsional)">
                  <button class="rounded-lg bg-slate-900 text-white px-3 py-2">Simpan</button>
                </form>

                {{-- Aksi cepat opsional --}}
                @if(Route::has('admin.orders.show'))
                  <a href="{{ route('admin.orders.show', $o) }}" class="text-sm underline text-slate-700">Detail</a>
                @endif
                <a href="mailto:{{ $o->email }}?subject={{ rawurlencode('Informasi Pesanan #'.($o->order_code ?: $o->id)) }}"
                   class="text-sm underline text-slate-700">Email</a>
                @php
                  $wa = preg_replace('/\D+/', '', $o->phone ?? '');
                @endphp
                @if($wa)
                  <a href="{{ 'https://wa.me/'.$wa.'?text='.rawurlencode('Halo '.$o->customer_name.', kami dari admin WO mengenai pesanan Anda.') }}"
                     target="_blank" rel="noopener" class="text-sm underline text-slate-700">WA</a>
                @endif>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td class="px-4 py-8 text-center text-slate-500" colspan="7">Belum ada pesanan.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Pagination --}}
  <div>
    {{ $orders->withQueryString()->links() }}
  </div>
</div>
@endsection
