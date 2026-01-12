<?php

namespace App\Http\Controllers;

use App\Models\KostRoom;

class PublicKamarController extends Controller
{
    public function index()
    {
        $rooms = KostRoom::orderBy('room_name')->get();
        return view('kamar.index', compact('rooms'));
    }

    public function show($id)
    {
        $kamar = KostRoom::findOrFail($id);
        return view('kamar.show', compact('kamar'));
    }
}
