@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items mb-4">
        <div>
            <h3 class="mb-1">Kelola Kategori</h3>
            <p class="text-slate mb-0">Daftar kategori pengaduan siswa.</p>
        </div>
        <div>
            <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Kategori
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card-premium p-0" style="overflow-x: auto;">
        <table class="table-clean">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th style="width: 180px;" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $index => $kategori)
                <tr>
                    <td class="text-slate">{{ $index + 1 }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="kategori-icon">
                                <i class="bi bi-tag-fill"></i>
                            </div>
                            <strong>{{ $kategori->name }}</strong>
                        </div>
                    </td>
                    <td class="text-slate">{{ $kategori->deskripsi ?? '-' }}</td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.kategori.edit', $kategori->id) }}"
                               class="btn btn-icon btn-edit"
                               title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.kategori.destroy', $kategori->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-icon btn-delete" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-5 text-slate">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        Belum ada kategori.
                        <a href="{{ route('admin.kategori.create') }}">Tambah sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
