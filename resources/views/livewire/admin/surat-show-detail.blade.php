<div>
    <div class="card">
        <h5 class="card-header text-center text-uppercase">{{ $title }}</h5>
        <div class="card-body">
            <div class="container">
                <div class="form-floating">
                    <div class="row">
                        @foreach ($detail as $d)
                        <div class="mb-3">
                            <label for="nameBasic" class="form-label">{{ $d->name }}</label>
                            <input type="text" class="form-control"
                                value="{{ $d->value }}" disabled>
                        </div>
                        @endforeach
                        @if ($output)
                        <embed src="{{ asset($output) }}" height="500px" width="500px" type="">
                        @endif
                        <div class="mt-3">
                            <label for="nameBasic" class="form-label">Status</label>
                            <input type="text" class="form-control"
                                value="{{ $status }}" disabled>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end">
            @if ($status == 'menunggu')
                <a href="{{ route('report.generate', ['id' => $id_pengajuan]) }}" target="_blank" class="btn btn-info me-2" wire:click="$emit('updateStatusSurat', 'diproses')" data-bs-toggle="tooltip" title="Cetak pengajuan">Proses & Generate surat</a>
                <button class="btn btn-danger me-2" wire:click.prevent="$emit('updateStatusSurat', 'ditolak')" data-bs-toggle="tooltip" title="Tolak pengajuan">Tolak</button>
            @elseif ($status == 'diproses')
            <div class="d-block w-100">
                <div class="done-form me-auto d-flex align-items-center">
                    <form wire:submit.prevent="uploadSurat" class="d-flex">
                        <div class="upload-file">
                            <label for="" class="form-label">Upload surat yang sudah selesai <small class="text-danger text-lowercase">(Tipe file yang diperbolehkan .pdf)</small></label>
                            <input type="file" wire:model="surat_selesai" class="form-control" accept="application/pdf">
                            @error('surat_selesai')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="d-flex ms-2">
                            <button type="submit" class="btn btn-success mt-auto text-capiptalize" data-bs-toggle="tooltip" title="Upload surat pengajuan dan selesaikan status pengajuan">Simpan & selesaikan pengajuan</button>
                        </div>
                    </form>
                </div>
                <div class="button-download d-flex justify-content-end">
                    <a href="{{ route('report.generate', ['id' => $id_pengajuan]) }}" target="_blank" class="btn btn-info me-2 ms-auto" data-bs-toggle="tooltip" title="Cetak pengajuan">Download pengajuan</a>
                    <button class="btn btn-danger me-2" wire:click.prevent="$emit('updateStatusSurat', 'ditolak')" data-bs-toggle="tooltip" title="Tolak pengajuan">Batalakan status diproses</button>
                </div>
            </div>
            @elseif($status == 'selesai')
            <div class="d-block w-100">
                <div class="done-form me-auto d-flex align-items-center">
                    <form wire:submit.prevent="gantiSurat" class="d-flex">
                        <div class="upload-file">
                            <label for="" class="form-label">Ganti surat yang sudah selesai <small class="text-danger text-lowercase">(Tipe file yang diperbolehkan .pdf)</small></label>
                            <input type="file" wire:model="surat_selesai" class="form-control" accept="application/pdf">
                            @error('surat_selesai')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="d-flex ms-2">
                            <button type="submit" class="btn btn-success mt-auto text-capiptalize" data-bs-toggle="tooltip" title="Upload surat pengajuan dan selesaikan status pengajuan">Ubah pengajuan</button>
                        </div>
                    </form>
                </div>
                <div class="button-download d-flex justify-content-end">
                    <a href="{{ route('report.generate', ['id' => $id_pengajuan]) }}" target="_blank" class="btn btn-info me-2 ms-auto" data-bs-toggle="tooltip" title="Cetak pengajuan">Download pengajuan</a>
                    <button class="btn btn-danger me-2" wire:click.prevent="$emit('updateStatusSurat', 'ditolak')" data-bs-toggle="tooltip" title="Tolak pengajuan">Batalakan status selesai</button>
                </div>
            </div>
            @elseif('ditolak')
            <div class="d-block w-100">
                <div class="done-form me-auto d-flex align-items-center">
                    <form wire:submit.prevent="gantiSurat" class="d-flex">
                        <div class="upload-file">
                            <label for="" class="form-label">Ganti surat yang sudah selesai <small class="text-danger text-lowercase">(Tipe file yang diperbolehkan .pdf)</small></label>
                            <input type="file" wire:model="surat_selesai" class="form-control" accept="application/pdf">
                            @error('surat_selesai')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="d-flex ms-2">
                            <button type="submit" class="btn btn-success mt-auto text-capiptalize" data-bs-toggle="tooltip" title="Upload surat pengajuan dan selesaikan status pengajuan">Simpan & Terima pengajuan yang ditolak</button>
                        </div>
                    </form>
                </div>
                {{-- <div class="button-download d-flex justify-content-end">
                    <a href="{{ route('report.generate', ['id' => $id_pengajuan]) }}" target="_blank" class="btn btn-info me-2 ms-auto" data-bs-toggle="tooltip" title="Cetak pengajuan">Download pengajuan</a>
                    <button class="btn btn-danger me-2" wire:click.prevent="$emit('updateStatusSurat', 'ditolak')" data-bs-toggle="tooltip" title="Tolak pengajuan">Batalakan status diterima</button>
                </div> --}}
            </div>
            @endif
            {{-- <button class="btn btn-warning" data-bs-toggle="tooltip" title="Buat surat {{ $title }}">Generate Surat</button> --}}
        </div>
    </div>
</div>
@push('scripts')
    <script>
        Livewire.on('updateStatusSurat', (status) => {
            @this.set('status', status);
            Livewire.emit('updateStatus', status);
        })

        Livewire.on("finishUpdate", (status, message) => {
            alertMessage(status, message)
        })
    </script>
@endpush
