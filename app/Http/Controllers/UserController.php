<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public const ROLES = [
        'admin'    => 'Admin: semua akses, termasuk kelola user',
        'logistik' => 'Logistik: tambah, ubah, hapus, dan import data DO',
        'finance'  => 'Finance: melihat data dan mengisi invoice',
        'viewer'   => 'Viewer: hanya melihat',
    ];

    private function pesan(): array
    {
        return [
            'name.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email ini sudah dipakai user lain.',
            'role.required'      => 'Role wajib dipilih.',
            'role.in'            => 'Role tidak valid.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ];
    }

    public function index()
    {
        return view('users.index', [
            'users' => User::orderBy('name')->get(),
            'roles' => self::ROLES,
        ]);
    }

    public function create()
    {
        $user = new User();
        $user->role = 'viewer';

        return view('users.form', ['user' => $user, 'roles' => self::ROLES]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'role'     => ['required', Rule::in(array_keys(self::ROLES))],
            'password' => 'required|string|min:8|confirmed',
        ], $this->pesan());

        $user = new User();
        $user->forceFill([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'role'     => $data['role'],
            'password' => Hash::make($data['password']),
        ])->save();

        return redirect()->route('users.index')->with('ok', "User {$user->email} berhasil dibuat.");
    }

    public function edit(User $user)
    {
        return view('users.form', ['user' => $user, 'roles' => self::ROLES]);
    }

    public function update(Request $request, User $user)
    {
        $isSelf = $user->is($request->user());

        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role'     => [$isSelf ? 'nullable' : 'required', Rule::in(array_keys(self::ROLES))],
            'password' => 'nullable|string|min:8|confirmed',
        ], $this->pesan());

        $fill = ['name' => $data['name'], 'email' => $data['email']];

        // Role akun sendiri tidak bisa diubah, supaya admin tidak mengunci dirinya sendiri
        if (!$isSelf) {
            $fill['role'] = $data['role'];
        }

        $passwordDiganti = !empty($data['password']);
        if ($passwordDiganti) {
            $fill['password'] = Hash::make($data['password']);
        }

        $user->forceFill($fill)->save();

        // Password user lain direset admin: keluarkan sesi login lamanya
        if ($passwordDiganti && !$isSelf && config('session.driver') === 'database') {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        return redirect()->route('users.index')->with('ok', "User {$user->email} berhasil diperbarui.");
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['hapus' => 'Akun yang sedang kamu pakai tidak bisa dihapus.']);
        }

        $email = $user->email;
        $user->delete();

        return redirect()->route('users.index')->with('ok', "User {$email} dihapus.");
    }
}
