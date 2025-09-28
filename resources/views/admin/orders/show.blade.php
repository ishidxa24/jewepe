@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-6 space-y-5">
  <h1 class="text-2xl font-semibold">Detail Pesanan</h1>

  <div class="rounded-xl bg-white border border-slate-200 p-5 space-y-3">
    <div class="flex justify-between">
      <div>
        <div class="text-slate-500 text-sm">Order</div>
        <div class="text-lg font-semibold">{{ $order->order_code ?? ('#'.$order->id) }}</div>
      </div>
      <div class="text-right">
        <div class="text-slate-500 text-sm">Tanggal</div>
        <div>{{ $order->created_at->format('Y-m-d H:i') }}</div>
      </div>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <div class="text-slate-500 text-sm">Pemesan</div>
        <div class="font-medium">{{ $order->customer_name }}</div>
        <div class="text-sm text-slate-600">{{ $order->email }} • {{ $order->phone }}</div>
      </div>
      <div>
        <div class="text-slate-500 text-sm">Paket</div>
        <div class="font-medium">{{ $order->catalogue->name ?? '-' }}</div>
        <div class="text-sm text-slate-600">Qty: {{ $order->quantity }}</div>
      </div>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <div class="text-slate-500 text-sm">Total</div>
        <div class="font-semibold">
          {{ 'Rp '.number_format((int)($order->total_amount ?? $order->total ?? 0),0,',','.') }}
        </div>
      </div>
      <div>
        <div class="text-slate-500 text-sm">Status</div>
        <div class="font-medium">{{ ucfirst($order->status) }}</div>
      </div>
    </div>

    @if($order->notes)
      <div>
        <div class="text-slate-500 text-sm">Catatan</div>
        <div>{{ $order->notes }}</div>
      </div>
    @endif
  </div>

  <a href="{{ route('admin.orders.index') }}" class="inline-flex underline text-slate-600">← Kembali</a>
</div>
@endsection
