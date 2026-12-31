<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    protected $fillable = [
        'nama_paket',
        'kode',
        'harga',
        'kuota_edit',
        'durasi',
        'deskripsi',
        'is_active',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'kuota_edit' => 'integer',
            'is_active' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(ClientGallery::class);
    }

    public function formattedPrice(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
