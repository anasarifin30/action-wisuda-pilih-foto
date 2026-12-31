<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClientGallery extends Model
{
    public const STATUS_MENUNGGU = 'menunggu_pilihan';
    public const STATUS_TERKIRIM = 'terkirim';
    public const STATUS_DIEDIT = 'sedang_diedit';
    public const STATUS_SELESAI = 'selesai';

    public const EXTRA_STEP = 4;
    public const EXTRA_PRICE_PER_STEP = 20000;

    protected $fillable = [
        'token',
        'nama_klien',
        'kampus',
        'no_wa',
        'tanggal_sesi',
        'package_id',
        'kuota_edit',
        'extra_edit',
        'drive_folder_url',
        'drive_folder_id',
        'access_pin',
        'status',
        'catatan_klien',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_sesi' => 'date',
            'kuota_edit' => 'integer',
            'extra_edit' => 'integer',
            'submitted_at' => 'datetime',
        ];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(GalleryPhoto::class)->orderBy('urutan')->orderBy('id');
    }

    public function totalKuota(): int
    {
        return (int) $this->kuota_edit + (int) $this->extra_edit;
    }

    public function extraPacks(): int
    {
        return (int) ceil(max(0, (int) $this->extra_edit) / self::EXTRA_STEP);
    }

    public function extraCost(): int
    {
        return $this->extraPacks() * self::EXTRA_PRICE_PER_STEP;
    }

    public function formattedExtraCost(): string
    {
        return 'Rp ' . number_format($this->extraCost(), 0, ',', '.');
    }

    public function selectedCount(): int
    {
        return $this->photos()->where('is_selected', true)->count();
    }

    public function isLocked(): bool
    {
        return in_array($this->status, [
            self::STATUS_TERKIRIM,
            self::STATUS_DIEDIT,
            self::STATUS_SELESAI,
        ], true);
    }

    /**
     * @return array{label: string, badge: string}
     */
    public function statusPresentation(): array
    {
        return match ($this->status) {
            self::STATUS_TERKIRIM => [
                'label' => 'Pilihan Terkirim',
                'badge' => 'bg-red-50 text-[#8C1D18] border-red-200',
            ],
            self::STATUS_DIEDIT => [
                'label' => 'Sedang Diedit',
                'badge' => 'bg-zinc-900 text-white border-zinc-800',
            ],
            self::STATUS_SELESAI => [
                'label' => 'Selesai',
                'badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            ],
            default => [
                'label' => 'Menunggu Pilihan',
                'badge' => 'bg-stone-100 text-zinc-700 border-stone-300',
            ],
        };
    }
}
