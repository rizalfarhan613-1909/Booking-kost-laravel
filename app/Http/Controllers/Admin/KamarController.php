<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KostRoom;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    /**
     * Menampilkan daftar kamar
     */
    public function index()
    {
        $kamars = KostRoom::all();
        return view('admin.kamar.index', compact('kamars'));
    }

    /**
     * Form tambah kamar
     */
    public function create()
    {
        return view('admin.kamar.create');
    }

    /**
     * Simpan data kamar
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_code'       => 'required|unique:kost_rooms,room_code',
            'room_name'       => 'required|string|max:100',
            'facilities'      => 'nullable|string',
            'price_per_month' => 'required|numeric',
            'status'          => 'required|in:available,booked,maintenance',
            'photo'           => 'nullable|string'
        ]);

        KostRoom::create($validated);

        return redirect()
            ->route('admin.kamar.index')
            ->with('success', 'Data kamar berhasil ditambahkan');
    }

    /**
     * Form edit kamar
     */
    public function edit($id)
    {
        $kamar = KostRoom::findOrFail($id);
        return view('admin.kamar.edit', compact('kamar'));
    }

    public function update(Request $request, $id)
    {
        $kamar = KostRoom::findOrFail($id);

        $request->validate([
            'room_name' => 'required',
            'facilities' => 'required',
            'price_per_month' => 'required|numeric',
            'status' => 'required|in:available,booked,maintenance',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('photo');

        // 🔹 Jika upload foto baru
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $filename = time() . '_' . $photo->getClientOriginalName();
            $photo->storeAs('kamar', $filename, 'public');

            $data['photo'] = $filename;
        }

        $kamar->update($data);

        return redirect()
            ->route('admin.kamar.index')
            ->with('success', 'Data kamar berhasil diperbarui');
    }
    /**
     * Hapus kamar
     */
    public function destroy($id)
    {
        KostRoom::findOrFail($id)->delete();

        return redirect()
            ->route('admin.kamar.index')
            ->with('success', 'Data kamar berhasil dihapus');
    }

}
