<?php

namespace App\Http\Controllers;

use App\Models\Komentar;
use App\Rules\NoBadWords;
use Illuminate\Http\Request;

class KomentarController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'pengaduan_id' => 'required|exists:pengaduans,id',
            'isi' => ['required', 'string', 'max:255', new NoBadWords]
        ]);

        Komentar::create([
            'pengaduan_id' => $request->pengaduan_id,
            'user_id' => auth()->id(),
            'isi' => $request->isi
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $komentar = Komentar::findOrFail($id);

        if (auth()->user()->role != 'admin' && auth()->id() != $komentar->user_id) {
            abort(403, 'Akses Ditolak!');
        }

        $komentar->delete();

        return redirect()->back()->with('success', 'Komentar berhasil dihapus.');
    }
}
