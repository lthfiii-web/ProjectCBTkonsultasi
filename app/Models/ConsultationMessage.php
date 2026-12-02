<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationMessage extends Model
{
    protected $fillable = [
        'consultation_id',
        'user_id',
        'message',
    ];

    // Pesan ini milik satu konsultasi.
    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    // Pesan ini dikirim oleh satu user.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
