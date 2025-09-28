<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Catalogue;

class Order extends Model
{
    use HasFactory;

    /** Nama tabel */
    protected $table = 'tb_orders';

    /** Status baku */
    public const STATUS_NEW       = 'new';
    public const STATUS_PROCESSED = 'processed';
    public const STATUS_DONE      = 'done';
    public const STATUS_CANCELLED = 'cancelled';

    /**
     * Kolom yang boleh di-mass-assign.
     * Catatan:
     * - Sisakan semua kemungkinan kolom yang kamu gunakan di proyek (skema simple & lengkap).
     * - Tidak masalah ada kolom di sini tapi tidak ada di DB, selama kamu tidak ikut mengirimkannya saat create().
     */
    protected $fillable = [
        'catalogue_id',
        'order_code',

        'customer_name',
        'email',
        'phone',

        'event_date',
        'venue',
        'notes',

        // Skema simple
        'quantity',
        'total',

        // Skema lengkap
        'items_json',
        'subtotal',
        'discount',
        'total_amount',
        'payment_json',
        'timeline_json',

        'status',
    ];

    /**
     * Casting kolom
     */
    protected $casts = [
        'event_date'   => 'date:Y-m-d',

        // angka
        'quantity'     => 'integer',
        'total'        => 'integer',
        'subtotal'     => 'integer',
        'discount'     => 'integer',
        'total_amount' => 'integer',

        // json
        'items_json'   => 'array',
        'payment_json' => 'array',
        'timeline_json'=> 'array',
    ];

    /** Aksesori agar total tampak rupiah saat dipanggil $order->total_rp */
    protected $appends = ['total_rp'];

    /* =====================  RELATIONSHIPS  ===================== */

    public function catalogue()
    {
        return $this->belongsTo(Catalogue::class, 'catalogue_id');
    }

    /* =====================  MODEL HOOKS  ===================== */

    protected static function booted(): void
    {
        static::creating(function (self $order) {
            // default status
            if (empty($order->status)) {
                $order->status = self::STATUS_NEW;
            }

            // Hitung 'total' otomatis untuk skema simple (jika belum diisi)
            if (is_null($order->total) && $order->catalogue_id && $order->quantity) {
                if ($catalog = Catalogue::find($order->catalogue_id)) {
                    $order->total = (int) $catalog->price * (int) $order->quantity;
                }
            }

            // Jika kamu memakai skema lengkap, biasanya total_amount dihitung di controller.
            // Dibiarkan apa adanya supaya tidak menimpa perhitungan di controller.
        });
    }

    /* =====================  SCOPES  ===================== */

    public function scopeRecent($q)
    {
        return $q->orderByDesc('created_at');
    }

    public function scopeStatus($q, string $status)
    {
        return $q->where('status', $status);
    }

    public function scopeSearch($q, ?string $term)
    {
        if (!$term) return $q;
        $term = trim($term);

        return $q->where(function ($qq) use ($term) {
            $qq->where('customer_name', 'like', "%{$term}%")
               ->orWhere('email', 'like', "%{$term}%")
               ->orWhere('phone', 'like', "%{$term}%");
        });
    }

    /* =====================  ACCESSORS  ===================== */

    public function getTotalRpAttribute(): string
    {
        // Prioritaskan total_amount jika ada, kalau tidak pakai total
        $value = $this->total_amount ?? $this->total ?? 0;
        return 'Rp ' . number_format((int)$value, 0, ',', '.');
    }
}
