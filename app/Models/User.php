<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Kolom yang boleh diisi saat membuat atau mengubah user.
    protected $fillable = ['name', 'email', 'password', 'role', 'kelas', 'subject'];

    // Kolom yang tidak ditampilkan saat data user dikirim ke luar.
    protected $hidden = ['password', 'remember_token'];

    // Konsultasi yang dibuat oleh siswa.
    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class, 'student_id');
    }

    // Konsultasi yang ditangani oleh guru.
    public function taughtConsultations(): HasMany
    {
        return $this->hasMany(Consultation::class, 'teacher_id');
    }

    // Jadwal aktif milik guru.
    public function schedules(): HasMany
    {
        return $this->hasMany(TeacherSchedule::class, 'teacher_id');
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
