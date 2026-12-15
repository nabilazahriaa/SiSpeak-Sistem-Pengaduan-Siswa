@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Edit Kategori</h3>
            <p class="text-slate mb-0">Ubah informasi kategori.</p>
        </div>
        <a href="{{ route('admin.kategori.index') }}" class="btn btn-light-custom">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card-premium">
        <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" 
                       name="name" 
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $kategori->name) }}"
                       placeholder="Contoh: Fasilitas">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" 
                          rows="3"
                          class="form-control @error('deskripsi') is-invalid @enderror"
                          placeholder="Deskripsi kategori...">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="{{ route('admin.kategori.index') }}" class="btn btn-light-custom">
                    Batal
                </a>
            </div>

        </form>
    </div>

</div>
@endsection