<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfilRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Kelola profil sendiri (FR-05) — masyarakat & admin.
 */
class ProfilController extends Controller
{
    public function edit(): View
    {
        return view('profil.edit', ['user' => auth()->user()]);
    }

    public function update(ProfilRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']); // jangan ubah password bila dikosongkan
        } else {
            $data['must_change_password'] = false; // password sudah diganti → cabut paksaan ganti
        }

        auth()->user()->update($data);

        return redirect()->route('profil.edit')->with('status', 'Profil berhasil diperbarui.');
    }
}
