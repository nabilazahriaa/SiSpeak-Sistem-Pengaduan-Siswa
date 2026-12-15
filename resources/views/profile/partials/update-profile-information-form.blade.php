<section>
    <form method="post" action="{{ route('profile.update') }}" class="mt-4">
        @csrf
        @method('patch')

        {{-- NAMA --}}
        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nama</label>
            <input type="text" 
                   name="name" 
                   id="name" 
                   class="form-control @error('name') is-invalid @enderror" 
                   value="{{ old('name', $user->name) }}" 
                   required 
                   autofocus 
                   autocomplete="name">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- EMAIL --}}
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input type="email" 
                   name="email" 
                   id="email" 
                   class="form-control @error('email') is-invalid @enderror" 
                   value="{{ old('email', $user->email) }}" 
                   required 
                   autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2 small">
                    Email belum diverifikasi.
                    <form method="post" action="{{ route('verification.send') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link btn-sm p-0">Kirim ulang verifikasi</button>
                    </form>
                </div>
            @endif
        </div>

        {{-- NISN --}}
        <div class="mb-3">
            <label for="nisn" class="form-label fw-semibold">NISN</label>
            <input type="text" 
                   name="nisn" 
                   id="nisn"
                   class="form-control @error('nisn') is-invalid @enderror"
                   value="{{ old('nisn', $user->nisn) }}">
            @error('nisn')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- NO HP --}}
        <div class="mb-3">
            <label for="phone" class="form-label fw-semibold">Nomor HP</label>
            <input type="text" 
                   name="phone" 
                   id="phone"
                   class="form-control @error('phone') is-invalid @enderror"
                   value="{{ old('phone', $user->phone) }}"
                   placeholder="08xxxxxxxxxx">
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- ALAMAT --}}
        <div class="mb-3">
            <label for="address" class="form-label fw-semibold">Alamat</label>
            <textarea name="address" 
                      id="address"
                      rows="3"
                      class="form-control @error('address') is-invalid @enderror"
                      placeholder="Alamat lengkap...">{{ old('address', $user->address) }}</textarea>
            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- TOMBOL SIMPAN --}}
        <div class="d-flex align-items-center gap-3 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan
            </button>

            @if (session('status') === 'profile-updated')
                <span class="text-success small">
                    <i class="bi bi-check-circle"></i> Tersimpan.
                </span>
            @endif
        </div>
    </form>
</section>