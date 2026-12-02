<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationRating extends Model
{
    // Tabel rating hanya punya created_at, jadi updated_at dimatikan.
    public const UPDATED_AT = null;

    // Kolom yang boleh diisi saat siswa memberi rating.
    protected $fillable = ['consultation_id', 'student_id', 'rating', 'review'];

    // Konsultasi yang diberi rating.
    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    // Siswa yang memberi rating.
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
