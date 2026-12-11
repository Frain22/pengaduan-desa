<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Complaint extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'ticket', 'title',
        'description', 'location', 'photo', 'status',
    ];

    public const STATUSES = [
        'pending' => 'Menunggu',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    protected static function booted(): void
    {
        // Buat nomor tiket otomatis saat pengaduan dibuat
        static::creating(function (Complaint $complaint) {
            if (empty($complaint->ticket)) {
                $complaint->ticket = 'ADU-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(ComplaintResponse::class)->latest();
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusClassAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'status-pending',
            'diproses' => 'status-diproses',
            'selesai' => 'status-selesai',
            'ditolak' => 'status-ditolak',
            default => 'status-pending',
        };
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }
}
