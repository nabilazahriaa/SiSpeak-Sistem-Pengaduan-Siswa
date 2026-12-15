<section>
    <form method="post" action="{{ route('password.update') }}" class="mt-4">
        @csrf
        @method('put')

        {{-- PASSWORD LAMA --}}
        <div class="mb-3">
            <label for="update_password_current_password" class="form-label fw-semibold">Password Saat Ini</label>
            <input type="password" 
                   name="current_password" 
                   id="update_password_current_password" 
                   class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" 
                   autocomplete="current-password">
            @error('current_password', 'updatePassword')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- PASSWORD BARU --}}
        <div class="mb-3">
            <label for="update_password_password" class="form-label fw-semibold">Password Baru</label>
            <input type="password" 
                   name="password" 
                   id="update_password_password" 
                   class="form-control @error('password', 'updatePassword') is-invalid @enderror" 
                   autocomplete="new-password">
            @error('password', 'updatePassword')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- KONFIRMASI --}}
        <div class="mb-3">
            <label for="update_password_password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
            <input type="password" 
                   name="password_confirmation" 
                   id="update_password_password_confirmation" 
                   class="form-control" 
                   autocomplete="new-password">
        </div>

        {{-- TOMBOL SIMPAN --}}
        <div class="d-flex align-items-center gap-3 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-key"></i> Simpan
            </button>

            @if (session('status') === 'password-updated')
                <span class="text-success small">
                    <i class="bi bi-check-circle"></i> Tersimpan.
                </span>
            @endif
        </div>
    </form>
</section>