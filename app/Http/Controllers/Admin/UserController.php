<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderByDesc('id')->get();
        return view('admin.user.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username'  => 'required|unique:users',
            'email'     => 'required|email|unique:users',
            'password'  => 'required|min:6',
            'full_name' => 'required',
            'phone'     => 'nullable',
            'role'      => 'required|in:user,admin'
        ]);

        User::create([
            'username'      => $request->username,
            'email'         => $request->email,
            'password_hash' => Hash::make($request->password),
            'full_name'     => $request->full_name,
            'phone'         => $request->phone,
            'role'          => $request->role
        ]);

        return redirect()->route('admin.user.index')
            ->with('success','User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'username'  => 'required',
            'email'     => 'required|email',
            'full_name' => 'required',
            'phone'     => 'nullable',
            'role'      => 'required|in:user,admin'
        ]);

        User::where('id',$id)->update([
            'username'  => $request->username,
            'email'     => $request->email,
            'full_name' => $request->full_name,
            'phone'     => $request->phone,
            'role'      => $request->role
        ]);

        return redirect()->route('admin.user.index')
            ->with('success','User berhasil diperbarui');
    }

    public function destroy($id)
    {
        User::destroy($id);

        return redirect()->route('admin.user.index')
            ->with('success','User berhasil dihapus');
    }
}
