<div>
    <div class="card">
        <h5 class="card-header text-center">Data Sarana Pendidikan</h5>
        <div class="card-body">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-6 d-flex justify-content-center">
                        <embed src="{{ asset($wilayah) }}" height="500px" width="500px" type="">
                    </div>
                </div>
                <div class="button-wrapper d-flex justify-content-end mt-4">
                    <label for="upload2" class="btn btn-primary me-2 mb-4" data-bs-toggle="tooltip"
                        data-bs-placement="left" data-bs-html="true" title="<span>Ganti data</span>"
                        tabindex="0">
                        <span class="d-none d-sm-block">Upload Data Sarana Pendidikan</span>
                        <i class="bx bx-upload d-block d-sm-none"></i>
                        <input type="file" id="upload2" wire:model="newWilayah" class="account-file-input" hidden=""
                            accept="application/pdf">
                    </label>
                    @if ($newWilayah)
                    <form wire:submit.prevent="changeLogo" style="display: contents">
                        <button type="submit" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-html="true"
                            title="<span>Simpan data</span>" class="btn btn-primary mb-4"><i
                                class="fa-solid fa-floppy-disk fa-beat me-2" style="color: #fff !important;"></i>
                            Simpan</button>
                    </form>
                    @endif

                    <p class="text-muted mb-0">Tipe yang diperbolehkan PDF.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
    Livewire.on("finishConfig", (status, message) => {
              alertMessage(status, message)
              console.log('called')
          })
</script>
@endpush
