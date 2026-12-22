<?php
// ini buat ngurus login dan logout
// kayak namanya, authentication, jadi dia nanyain "siapa kamu?"

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function form()
    {
        if (session('iduser')) {
            return redirect('/dashboard');
        }

        return view('login');
    }

    // Memeriksa username dan password
    public function proses(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'required' => ':attribute wajib diisi.',
        ], [
            'username' => 'Username',
            'password' => 'Password',
        ]);

        $user = DB::selectOne(
            'SELECT u.iduser, u.username, u.password, u.idrole, r.nama_role
               FROM `user` u
               JOIN `role` r ON r.idrole = u.idrole
              WHERE u.username = ?',
            [$request->username]
        );

        if (! $user || $user->password !== $request->password) {
            return back()
                ->withInput($request->only('username'))
                ->with('galat', 'Username atau password salah.');
        }

        session([
            'iduser'    => $user->iduser,
            'username'  => $user->username,
            'idrole'    => $user->idrole,
            'nama_role' => $user->nama_role,
        ]);

        return redirect('/dashboard');
    }

    // Logout
    public function keluar()
    {
        session()->flush();

        return redirect('/login');
    }
}
