<div>
    <div class="card">
        <h5 class="card-header text-center">Ganti Password Akun</h5>
        <div class="card-body">
            <div class="container">
                <div class="form-floating">
                    <form wire:submit.prevent="save">
                        <div class="row">
                            <div class="mb-3">
                                <label for="nameBasic" class="form-label">Password Baru</label>
                                <input type="text" wire:model="password" class="form-control"
                                    placeholder="Masukan password">
                                @error('password')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="nameBasic" class="form-label">Konfirmasi Password</label>
                                <input type="text" wire:model="c_password" class="form-control"
                                    placeholder="Konfirmasi password">
                                @error('c_password')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="footer d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        Livewire.on("finishNews", (status, message) => {
            alertMessage(status, message)
        })
    </script>
@endpush