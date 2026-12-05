<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Consultation extends Model
{
    // Kolom yang boleh diisi saat membuat atau mengubah konsultasi.
    protected $fillable = ['student_id', 'teacher_id', 'tanggal', 'tipe', 'waktu', 'tempat', 'subject', 'topic', 'description', 'status', 'catatan'];

    // Siswa yang membuat konsultasi.
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // Guru yang menangani konsultasi.
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // Satu konsultasi hanya punya satu rating.
    public function rating(): HasOne
    {
        return $this->hasOne(ConsultationRating::class);
    }

    // satu satu
    // Materi yang diunggah guru untuk konsultasi ini.
    public function materials(): HasMany
    {
        return $this->hasMany(ConsultationMaterial::class);
    }

    // Pesan chat pada konsultasi ini.
    public function messages(): HasMany
    {
        return $this->hasMany(ConsultationMessage::class);
    }

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }
}
