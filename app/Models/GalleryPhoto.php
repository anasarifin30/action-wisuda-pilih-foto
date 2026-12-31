<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class GalleryPhoto extends Model
{
    protected $fillable = [
        'client_gallery_id',
        'nama_file',
        'drive_file_id',
        'thumbnail_url',
        'local_path',
        'urutan',
        'is_selected',
        'catatan_edit',
        'selected_at',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'is_selected' => 'boolean',
            'selected_at' => 'datetime',
        ];
    }

    public function gallery(): BelongsTo
    {
        return $this->belongsTo(ClientGallery::class, 'client_gallery_id');
    }

    public function previewUrl(): ?string
    {
        if (! empty($this->local_path)) {
            return Storage::disk('public')->url($this->local_path);
        }

        if (! empty($this->thumbnail_url)) {
            return $this->thumbnail_url;
        }

        if (! empty($this->drive_file_id)) {
            return 'https://drive.google.com/thumbnail?id=' . $this->drive_file_id . '&sz=w1000';
        }

        return null;
    }

    public function driveViewUrl(): ?string
    {
        if (empty($this->drive_file_id)) {
            return null;
        }

        return 'https://drive.google.com/file/d/' . $this->drive_file_id . '/view';
    }
}
