<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = [
            [
                'name' => 'Yayu Sri Rahayu, S.Pd',
                'email' => 'yayu.guru@sekolah.sch.id',
                'role' => 'guru',
                'subject' => 'Indonesia',
                'password' => 'guru123',
            ],
            [
                'name' => 'Dede Hermansyah, S.Pd',
                'email' => 'dede.guru@sekolah.sch.id',
                'role' => 'guru',
                'subject' => 'Matematika',
                'password' => 'guru123',
            ],
            [
                'name' => 'Lia Isti Sholeah, S.Pd',
                'email' => 'lia.guru@sekolah.sch.id',
                'role' => 'guru',
                'subject' => 'Fisika',
                'password' => 'guru123',
            ],
        ];

        foreach ($teachers as $teacher) {
            User::updateOrCreate(
                ['email' => $teacher['email']],
                $teacher
            );
        }
    }
}
