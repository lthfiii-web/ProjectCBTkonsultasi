<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        return view('profile.show', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];

        // Siswa mengisi kelas, guru mengisi mata pelajaran.
        if ($user->role === 'siswa') {
            $rules['kelas'] = ['required', 'string', 'max:50'];
        }

        if ($user->role === 'guru') {
            $rules['subject'] = ['required', 'string', 'max:100'];
        }

        $data = $request->validate($rules);

        $user->name = $data['name'];
        $user->email = $data['email'];

        if ($user->role === 'siswa') {
            $user->kelas = $data['kelas'];
        }

        if ($user->role === 'guru') {
            $user->subject = $data['subject'];
        }

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return redirect()->route('profile.show')->with('status', 'Profil berhasil diperbarui.');
    }
}
