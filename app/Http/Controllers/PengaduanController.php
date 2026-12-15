<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Kategori;
use App\Models\User;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use App\Rules\NoBadWords;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengaduan::with(['user', 'kategori', 'komentars']);

        // Filter search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                ->orWhere('isi', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengaduans = $query->latest()->get();
        $kategoris = \App\Models\Kategori::all();

        return view('pengaduan.index', compact('pengaduans', 'kategoris'));
    }

    // Tampilkan pengaduan milik pengguna yang sedang login.
    public function myReports(Request $request)
    {
        $user = $request->user();

        $totalPengaduan = \App\Models\Pengaduan::where('user_id', $user->id)->count();
        $menunggu       = \App\Models\Pengaduan::where('user_id', $user->id)->where('status',['baru', 'menunggu'])->count();
        $diproses       = \App\Models\Pengaduan::where('user_id', $user->id)->where('status', 'diproses')->count();
        $selesai        = \App\Models\Pengaduan::where('user_id', $user->id)->where('status', 'selesai')->count();

        $pengaduans = Pengaduan::with('kategori')
            ->withCount('komentars')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('pengaduan.mine', compact('totalPengaduan', 'menunggu', 'diproses', 'selesai', 'pengaduans'));
    }

    // Form tambah pengaduan
    public function create()
    {
        $kategoris = Kategori::all();
        return view('pengaduan.create', compact('kategoris'));
    }

    // Simpan pengaduan baru
    public function store(Request $request)
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255', new NoBadWords],
            'isi' => ['required', 'string', new NoBadWords],
            'kategori_id' => 'required|exists:kategoris,id',
            'jenis' => 'required|in:keluhan,saran,laporan',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf,mp4,mov,avi,mkv,webm|max:20480',
        ]);

        $data = [
            'user_id' => auth()->id(),
            'kategori_id' => $request->kategori_id,
            'judul' => $request->judul,
            'isi' => $request->isi,
            'jenis' => $request->jenis,
            'status' => 'baru',
        ];

        if ($request->hasFile('bukti')) {
            $data['bukti'] = $request->file('bukti')->store('bukti', 'public');
        }

        Pengaduan::create($data);

        return redirect()->route('pengaduan.index')
                         ->with('success', 'Pengaduan berhasil dikirim!');
    }

    // Detail satu pengaduan
    public function show(Request $request, $id)
    {
        if (!$request->session()->has('asal_pengaduan')) {
            if (url()->previous() != url()->current()) {
                $request->session()->put('asal_pengaduan', url()->previous());
            }
        }

        $pengaduan = Pengaduan::with(['user', 'kategori', 'komentars.user'])
                    ->findOrFail($id);

        return view('pengaduan.show', compact('pengaduan'));
    }

    // Form edit pengaduan
    public function edit($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $kategoris = Kategori::all();

        if (auth()->user()->role != 'admin' && auth()->id() != $pengaduan->user_id) {
            abort(403, 'Akses Ditolak!');
        }

        return view('pengaduan.edit', compact('pengaduan', 'kategoris'));
    }

    // Update pengaduan
    public function update(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if (auth()->id() != $pengaduan->user_id) {
            abort(403, 'Hanya pemilik pengaduan yang bisa mengedit pengaduan ini!');
        }

        $request->validate([
            'judul' => ['required', 'string', 'max:255', new NoBadWords],
            'isi' => ['required', 'string', new NoBadWords],
            'kategori_id' => 'required|exists:kategoris,id',
            'jenis' => 'required|in:keluhan,saran,laporan',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf,mp4,mov,avi,mkv,webm|max:20480',
        ]);

        $data = $request->only(['judul', 'isi', 'kategori_id', 'jenis']);

        if ($request->hasFile('bukti')) {
            if ($pengaduan->bukti) {
                Storage::disk('public')->delete($pengaduan->bukti);
            }
            $data['bukti'] = $request->file('bukti')->store('bukti', 'public');
        }

        $pengaduan->update($data);

        return redirect()->route('pengaduan.index')
                         ->with('success', 'Pengaduan berhasil diperbarui!');
    }

    public function updateStatus(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya admin yang bisa mengubah status!');
        }

        $request->validate([
            'status' => 'required|in:baru,menunggu,diproses,selesai,ditolak',
        ]);


        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->update(['status' =>$request->status]);

        return back()->with('success', 'Status pengaduan berhasil diperbarui');

    }

    // Hapus pengaduan
    public function destroy($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if (auth()->user()->role != 'admin' && auth()->id() != $pengaduan->user_id) {
            abort(403);
        }

        if ($pengaduan->bukti) {
            Storage::disk('public')->delete($pengaduan->bukti);
        }

        $pengaduan->delete();

        return redirect()->route('pengaduan.index')
                         ->with('success', 'Pengaduan berhasil dihapus!');
    }
}
