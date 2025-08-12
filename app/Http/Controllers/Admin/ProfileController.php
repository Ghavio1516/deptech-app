<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // Menampilkan form untuk mengedit profil
    public function edit()
    {
        $user = Auth::user();  // Ambil user yang sedang login
        return view('admin.profile.edit', compact('user'));
    }

    // Memperbarui profil dan password
    public function update(Request $request)
    {
        $user = Auth::user();  // Ambil user yang sedang login

        // Validasi data profil
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'birth_date' => 'nullable|date',
            'gender' => 'required|in:L,P',
        ]);

        // Update profil
        $user->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'birth_date' => $request->birth_date,
            'gender' => $request->gender,
        ]);

        // Jika password baru diisi, update password
        if ($request->filled('password')) {
            // Validasi password baru
            $request->validate([
                'password' => 'required|string|confirmed|min:8',
            ]);

            // Update password
            $user->update([
                'password' => bcrypt($request->password),
            ]);
        }

        return redirect()->route('admin.profile.edit')->with('status', 'Profil berhasil diperbarui!');
    }
}