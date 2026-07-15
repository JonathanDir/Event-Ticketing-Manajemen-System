<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    use HasFactory;

    /**
     * Field yang boleh diisi menggunakan create() atau update()
     */
    protected $fillable = [
        'user_id',
        'kategori_id',
        'judul',
        'deskripsi',
        'lokasi',
        'gambar',
        'tanggal_waktu',
    ];

    /**
     * Attribute tambahan yang otomatis ikut ketika model dipanggil
     */
    protected $appends = [
        'status',
        'image_url',
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'tanggal_waktu' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    /**
     * Event dimiliki oleh satu kategori
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    /**
     * Event dibuat oleh satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Event memiliki banyak tiket
     */
    public function tikets()
    {
        return $this->hasMany(Tiket::class);
    }

    /**
     * Event memiliki banyak order
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR STATUS
    |--------------------------------------------------------------------------
    */

    public function getStatusAttribute(): string
    {
        $tanggal = $this->tanggal_waktu;

        if ($tanggal->isFuture()) {
            return 'Upcoming';
        }

        if ($tanggal->copy()->addHours(3)->isFuture()) {
            return 'Ongoing';
        }

        return 'Completed';
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER
    |--------------------------------------------------------------------------
    */

    /**
     * Mengecek apakah event sudah memiliki penjualan
     */
    public function hasSales(): bool
    {
        return $this->orders()->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Event yang akan datang
     */
    public function scopeUpcoming(Builder $query)
    {
        return $query->where('tanggal_waktu', '>', now());
    }

    /**
     * Event yang sedang berlangsung
     */
    public function scopeOngoing(Builder $query)
    {
        return $query
            ->where('tanggal_waktu', '<=', now())
            ->where('tanggal_waktu', '>=', now()->subHours(3));
    }

    /**
     * Event yang sudah selesai
     */
    public function scopeCompleted(Builder $query)
    {
        return $query
            ->where('tanggal_waktu', '<', now()->subHours(3));
    }

    /*
    |--------------------------------------------------------------------------
    | IMAGE URL ACCESSOR
    |--------------------------------------------------------------------------
    */

    public function getImageUrlAttribute(): string
    {
        // Jika kosong gunakan gambar default
        if (!$this->gambar) {
            return asset('images/konser.jpg');
        }

        // Jika berupa URL
        if (filter_var($this->gambar, FILTER_VALIDATE_URL)) {
            return $this->gambar;
        }

        // Jika file ada di storage
        if (Storage::disk('public')->exists($this->gambar)) {
            return Storage::url($this->gambar);
        }

        // Fallback
        return asset('images/konser.jpg');
    }
}