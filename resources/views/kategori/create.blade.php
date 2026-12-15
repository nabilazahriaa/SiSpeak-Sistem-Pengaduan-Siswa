@extends ('layouts.app')

@section('title', 'Buat Kategori')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-1">Tambah Kategori</h3>
                <p class="text-slate mb-0">Buat Kategori Baru Untuk Pengaduan.</p>
            </div>
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-light-custom">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card-premium">
            <form action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Kategori<span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" Placeholder="Contoh: Fasilitas">
                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" class="form-control" required>{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                    <a href="{{ route('admin.kategori.index') }}" class="btn btn-light-custom">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

@endsection
