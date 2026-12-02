<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationMaterial extends Model
{
    // Tabel materi hanya punya created_at, jadi updated_at dimatikan.
    public const UPDATED_AT = null;

    // Kolom yang boleh diisi saat guru mengunggah materi.
    protected $fillable = ['consultation_id', 'teacher_id', 'title', 'file_path', 'description'];

    // Konsultasi tempat materi ini diberikan.
    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    // Guru yang mengunggah materi.
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
