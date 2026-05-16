<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => 'ok',
            'data'   => User::select('id', 'name', 'email', 'role', 'created_at')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $b = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,user',
        ]);
        $user = User::create([
            'name'     => $b['name'],
            'email'    => $b['email'],
            'password' => Hash::make($b['password']),
            'role'     => $b['role'],
        ]);
        return response()->json(['status' => 'ok', 'id' => $user->id]);
    }

    public function update(Request $request, int $id)
    {
        $user = User::findOrFail($id);
        $b = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email,'.$id,
            'role'     => 'required|in:admin,user',
            'password' => 'nullable|string|min:6',
        ]);
        $user->name  = $b['name'];
        $user->email = $b['email'];
        $user->role  = $b['role'];
        if (!empty($b['password'])) $user->password = Hash::make($b['password']);
        $user->save();
        return response()->json(['status' => 'ok']);
    }

    public function destroy(int $id)
    {
        if (auth()->id() === $id) {
            return response()->json(['status' => 'error', 'message' => 'Tidak bisa hapus akun sendiri.'], 400);
        }
        User::findOrFail($id)->delete();
        return response()->json(['status' => 'ok']);
    }
}
