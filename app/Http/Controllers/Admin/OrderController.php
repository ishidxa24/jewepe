<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    /**
     * GET /admin/orders
     * Filter: ?status=new|processed|done|cancelled
     * Cari:   ?q=kata (nama/email/phone)
     */
    public function index(Request $request)
    {
        $status = $request->string('status')->toString() ?: null;
        $q      = $request->string('q')->toString() ?: null;

        $orders = Order::with('catalogue')
            ->when($status, fn ($qq) => $qq->status($status))   // scope di Model Order
            ->search($q)                                        // scope di Model Order
            ->recent()                                          // scope di Model Order
            ->paginate(15)
            ->withQueryString();

        // Counter status (opsional, enak buat badge/tab)
        $counts = [
            'all'       => Order::count(),
            'new'       => Order::status('new')->count(),
            'processed' => Order::status('processed')->count(),
            'done'      => Order::status('done')->count(),
            'cancelled' => Order::status('cancelled')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'status', 'q', 'counts'));
    }

    /**
     * GET /admin/orders/{order}
     * Halaman detail pesanan (opsional).
     */
    public function show(Order $order)
    {
        $order->load('catalogue');
        return view('admin.orders.show', compact('order'));
    }

    /**
     * PATCH /admin/orders/{order}/status
     * Ubah status pesanan + catat timeline_json bila kolomnya tersedia.
     */
    public function updateStatus(Order $order, Request $request)
    {
        $data = $request->validate([
            'status' => 'required|in:new,processed,done,cancelled',
            'note'   => 'nullable|string|max:300',
        ]);

        $from = $order->status;
        $order->status = $data['status'];

        // Catat ke timeline bila kolom tersedia di DB (aman meski tidak ada cast)
        if (\array_key_exists('timeline_json', $order->getAttributes())) {
            $timeline = $order->timeline_json;

            // pastikan array
            if (!\is_array($timeline)) {
                $timeline = \json_decode($timeline ?? '[]', true) ?: [];
            }

            $timeline[] = [
                'ts'    => now()->toDateTimeString(),
                'by'    => 'admin',
                'event' => 'status_changed',
                'from'  => $from,
                'to'    => $data['status'],
                'note'  => $data['note'] ?? null,
            ];

            $order->timeline_json = $timeline; // jika ada cast -> otomatis jadi json
        }

        $order->save();

        return back()->with('ok', 'Status pesanan diperbarui.');
    }

    /**
     * POST /admin/orders/{order}/notify/email
     * Kirim email sederhana (di dev: MAIL_MAILER=log agar aman).
     */
    public function notifyEmail(Order $order, Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        // Kirim email raw (cepat). Di dev, hasilnya ke storage/logs/laravel.log
        Mail::raw($request->message, function ($m) use ($order) {
            $m->to($order->email, $order->customer_name)
              ->subject('Informasi Pesanan ' . ($order->order_code ?? '#'.$order->id));
        });

        // Catat timeline bila kolom tersedia
        if (\array_key_exists('timeline_json', $order->getAttributes())) {
            $timeline = $order->timeline_json;
            if (!\is_array($timeline)) {
                $timeline = \json_decode($timeline ?? '[]', true) ?: [];
            }
            $timeline[] = [
                'ts'    => now()->toDateTimeString(),
                'by'    => 'admin',
                'event' => 'email_sent',
                'note'  => 'Email notifikasi dikirim ke '.$order->email,
            ];
            $order->timeline_json = $timeline;
            $order->save();
        }

        return back()->with('ok', 'Email terkirim (cek storage/logs bila MAIL_MAILER=log).');
    }

    /**
     * POST /admin/orders/{order}/notify/wa
     * Buat link WhatsApp (redirect ke wa.me).
     */
    public function notifyWa(Order $order, Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        // Bersihkan nomor (digit saja)
        $phone = \preg_replace('/\D+/', '', (string) $order->phone);
        $url   = 'https://wa.me/'.$phone.'?text='.urlencode($request->message);

        // Catat timeline bila kolom tersedia
        if (\array_key_exists('timeline_json', $order->getAttributes())) {
            $timeline = $order->timeline_json;
            if (!\is_array($timeline)) {
                $timeline = \json_decode($timeline ?? '[]', true) ?: [];
            }
            $timeline[] = [
                'ts'    => now()->toDateTimeString(),
                'by'    => 'admin',
                'event' => 'wa_prepared',
                'note'  => 'Link WA disiapkan untuk '.$order->phone,
            ];
            $order->timeline_json = $timeline;
            $order->save();
        }

        return redirect()->away($url);
    }

    /**
     * DELETE /admin/orders/{order}
     * Hapus pesanan.
     */
    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('ok', 'Pesanan dihapus.');
    }
}
