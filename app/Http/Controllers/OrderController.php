<?php

namespace App\Http\Controllers;

use App\Models\Catalogue;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        // 1) Validasi input dari form public
        $data = $request->validate([
            'catalogue_id'  => 'required|exists:tb_catalogue,id',
            'customer_name' => 'required|string|max:120',
            'email'         => 'required|email:rfc,dns|max:120',
            'phone'         => 'required|string|max:50',
            'event_date'    => 'nullable|date',      // format dari <input type="date"> = Y-m-d
            'quantity'      => 'required|integer|min:1',
            'notes'         => 'nullable|string',
            // Opsi 2 bisa punya kolom venue; jika ada kolom ini di DB, buka komentar baris berikut:
            // 'venue'         => 'nullable|string|max:255',
        ]);

        // 2) Pastikan paket aktif
        $catalog = Catalogue::query()
            ->whereKey($data['catalogue_id'])
            ->where('is_active', 1)
            ->firstOrFail();

        // 3) Normalisasi ringan
        $qty                    = (int) $data['quantity'];
        $data['customer_name']  = trim($data['customer_name']);
        $data['email']          = strtolower(trim($data['email']));
        $data['phone']          = preg_replace('/\s+/', '', trim($data['phone']));
        $data['notes']          = isset($data['notes']) ? strip_tags($data['notes']) : null;
        if (empty($data['event_date'])) {
            $data['event_date'] = null;
        }

        // 4) Susun ringkasan item + hitung angka
        $price     = (int) $catalog->price;
        $subtotal  = $price * $qty;
        $discount  = 0;                        // logika diskon bisa ditaruh sini nantinya
        $grandTotal= $subtotal - $discount;

        // Snapshot item yang dipesan (disimpan ke items_json)
        $items = [[
            'catalogue_id' => $catalog->id,
            'name'         => $catalog->name,
            'price'        => $price,
            'qty'          => $qty,
            'total'        => $subtotal,
        ]];

        // Timeline (jejak status) awal
        $timeline = [[
            'ts'    => now()->toDateTimeString(),
            'by'    => 'guest',
            'event' => 'created',
            'note'  => 'Order dibuat dari halaman publik',
        ]];

        // 5) Generate kode order singkat
        $orderCode = 'ORD-' . now()->format('ymd') . '-' . Str::upper(Str::random(6));

        // 6) Simpan ke DB (transaksi supaya aman)
        DB::transaction(function () use ($data, $items, $timeline, $subtotal, $discount, $grandTotal, $orderCode) {
            Order::create([
                'catalogue_id'  => $data['catalogue_id'],
                'order_code'    => $orderCode,
                'customer_name' => $data['customer_name'],
                'email'         => $data['email'],
                'phone'         => $data['phone'],
                'event_date'    => $data['event_date'] ?? null,
                'venue'         => $data['venue'] ?? null,   // hapus baris ini jika kolom venue tidak ada
                'notes'         => $data['notes'] ?? null,

                // kolom-kolom finansial
                'items_json'    => $items,
                'subtotal'      => $subtotal,
                'discount'      => $discount,
                'total_amount'  => $grandTotal,

                // pembayaran & status
                'payment_json'  => null,                     // nanti diisi saat ada payment
                'status'        => Order::STATUS_NEW,

                // timeline status
                'timeline_json' => $timeline,
            ]);
        });

        // 7) Redirect kembali ke detail paket + flash message
        return redirect()
            ->route('package.show', $catalog->slug)
            ->with('ok', 'Pesanan terkirim! Admin akan menghubungi Anda.');
    }
}
