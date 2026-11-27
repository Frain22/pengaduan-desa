<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'icon'];

    // Kategori bawaan, dipakai seeder dan sebagai cadangan jika tabel masih kosong
    public const DEFAULTS = [
        ['name' => 'Jalan Rusak',         'icon' => 'bi-cone-striped'],
        ['name' => 'Penerangan Jalan',    'icon' => 'bi-lightbulb'],
        ['name' => 'Kebersihan & Sampah', 'icon' => 'bi-trash3'],
        ['name' => 'Air & Drainase',      'icon' => 'bi-droplet'],
        ['name' => 'Keamanan',            'icon' => 'bi-shield-check'],
        ['name' => 'Lainnya',             'icon' => 'bi-chat-dots'],
    ];

    // Isi kategori bawaan hanya jika tabel kategori masih kosong
    public static function ensureDefaults(): void
    {
        if (static::query()->doesntExist()) {
            foreach (self::DEFAULTS as $category) {
                static::create($category);
            }
        }
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }
}
