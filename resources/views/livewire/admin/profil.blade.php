<div>
    <div class="card">
        <h5 class="card-header text-capitalize">Pengaturan halaman profil wilayah</h5>
        <div class="card-body">
            <div class="mb-3">
                <label for="defaultInput" class="form-label">Judul profil</label>
                <input id="defaultInput" class="form-control" type="text" wire:model="title"
                    placeholder="Ex: Selamat Datang Dikelurahan Aur Tajungkang Tangah Sawah" />
            </div>
            <div class="mb-3" wire:ignore>
                <label for="defaultInput" class="form-label">Deskripsi profil</label>
                <textarea name="" id="profil" cols="30" rows="10">{!! $description !!}</textarea>
            </div>
            <div class="mb-3">
                <label for="defaultInput" class="form-label">Poster profil</label>
                    <div class="row">
                        <div class="col-12 text-center">
                            <div class="image-input image-input-outline" data-kt-image-input="true">
                                <div class="image-input-wrapper w-450px h-450px"
                                    style="background-image: url({{ $newImage ? $newImage->temporaryUrl() : asset($image) }})">
                                </div>
                                <label
                                    class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                    data-bs-placement="left" data-bs-html="true" title="<span>Ganti poster profil wilayah</span>"
                                    aria-label="Change poster" data-kt-initialized="1">
                                    <i class="bx bx-pencil fs-7"></i>
                                    <input type="file" wire:model="newImage" accept=".png, .jpg, .jpeg">
                                </label>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end">
            <button class="btn btn-primary d-block" wire:click="save"><i class="fa-regular fa-floppy-disk me-2"
                style="color: #fff;"></i> Simpan</button>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        ClassicEditor
        .create( document.querySelector('#profil'))
        .then(editor => {
                editor.model.document.on('change:data', () => {
                @this.set('description', editor.getData());
                })
            })
        .catch( error => {
            console.error( error );
        });

        Livewire.on("finishProfil", (status, message) => {
            alertMessage(status, message)
        })
    </script>
@endpush