<?php

namespace App\Http\Controllers;
use App\Models\tanggapan;
use App\Models\pengaduan;
use Illuminate\Http\Request;

class TanggapanController extends Controller
{
    public function store(Request $request)
    {
        if(auth()->user()->role !== 'admin') {
            abort(403, 'Hanya admin yang bisa memberikan tanggapan!');
        }

        $request->validate([
            'pengaduan_id' => 'required|exists:pengaduans,id',
            'isi'          => 'required|string',
        ]);

        Tanggapan::create([
            'pengaduan_id' => $request->pengaduan_id,
            'user_id'      => auth()->id(),
            'isi'          => $request->isi,
        ]);

        return back()->with('success', 'Tanggapan berhasil diunggah.');
    }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $tanggapan = Tanggapan::findOrFail($id);
        $tanggapan->delete();

        return back()->with('success', 'Tanggapan berhasil dihapus');
    }
}
