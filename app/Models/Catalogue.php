<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use App\Models\Order;

/**
 * App\Models\Catalogue
 *
 * Tabel  : tb_catalogue
 * Tujuan : Menyimpan data paket (nama, harga, deskripsi, dsb).
 */
class Catalogue extends Model
{
    use HasFactory;

    /** Nama tabel yang digunakan */
    protected $table = 'tb_catalogue';

    /**
     * Boleh mass-assign semua kolom (aman karena input divalidasi di controller).
     * Jika ingin spesifik, pakai $fillable.
     */
    protected $guarded = [];

    /** Casting tipe kolom */
    protected $casts = [
        'photos_json' => 'array',
        'addons_json' => 'array',
        'meta_json'   => 'array',
        'is_active'   => 'boolean',
        'price'       => 'integer',
    ];

    /** Nilai default kolom */
    protected $attributes = [
        'is_active' => 1,
    ];

    /** Route model binding: gunakan kolom `slug` */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /* ====================== Scopes ====================== */

    /** Ambil paket yang aktif saja */
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    /** Pencarian sederhana by name/description */
    public function scopeSearch($query, ?string $q)
    {
        if (!$q) return $query;

        $q = trim($q);
        return $query->where(function ($qq) use ($q) {
            $qq->where('name', 'like', "%{$q}%")
               ->orWhere('description', 'like', "%{$q}%");
        });
    }

    /** Urutan default (nama ASC) */
    public function scopeOrdered($query)
    {
        return $query->orderBy('name');
    }

    /* ===================== Accessors ==================== */

    /** Format harga untuk tampilan: Rp 1.000.000 */
    public function getPriceFormattedAttribute(): string
    {
        return number_format((int)($this->price ?? 0), 0, ',', '.');
    }

    /** Alias singkat */
    public function getPriceRpAttribute(): string
    {
        return 'Rp ' . $this->price_formatted;
    }

    /* ==================== Relationships ================= */

    /** Relasi ke pesanan (opsional, jika ingin dipakai) */
    public function orders()
    {
        return $this->hasMany(Order::class, 'catalogue_id');
    }

    /* ===================== Model Hooks ================== */

    protected static function booted(): void
    {
        // Saat membuat: generate slug unik jika belum ada
        static::creating(function (self $model) {
            if (empty($model->slug) && !empty($model->name)) {
                $model->slug = static::uniqueSlugFrom($model->name);
            }
        });

        // Saat mengubah nama: update slug (tetap jaga unik)
        static::updating(function (self $model) {
            if ($model->isDirty('name')) {
                $model->slug = static::uniqueSlugFrom($model->name, $model->id);
            }
        });
    }

    /**
     * Generate slug unik dari nama.
     *
     * @param  string    $name
     * @param  int|null  $ignoreId  (jika update, abaikan id sendiri)
     */
    protected static function uniqueSlugFrom(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;

        while (static::query()
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()
        ) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }
}
