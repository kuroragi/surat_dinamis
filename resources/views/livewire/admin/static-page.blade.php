<div>
    <div class="card">
        <h5 class="card-header">Seksi Perkenalan Singkat</h5>
        <div class="card-body">
            <div class="mb-3">
                <label for="defaultInput" class="form-label">Poster Perkenalan singkat</label>
                <form wire:submit.prevent="changePoster">
                    <div class="row">
                        <div class="col-md-6 col-12 text-center">
                            <div class="image-input image-input-outline" data-kt-image-input="true">
                                <div class="image-input-wrapper w-250px h-450px"
                                    style="background-image: url({{ $newPoster1 ? $newPoster1->temporaryUrl() : asset($poster1) }})">
                                </div>
                                <label
                                    class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                    data-bs-placement="left" data-bs-html="true" title="<span>Ganti poster 1</span>"
                                    aria-label="Change poster" data-kt-initialized="1">
                                    <i class="bx bx-pencil fs-7"></i>
                                    <input type="file" wire:model="newPoster1" accept=".png, .jpg, .jpeg">
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 col-12 text-center">
                            <div class="image-input image-input-outline" data-kt-image-input="true">
                                <div class="image-input-wrapper w-250px h-450px"
                                    style="background-image: url({{ $newPoster2 ? $newPoster2->temporaryUrl() : asset($poster2) }})">
                                </div>
                                <label
                                    class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                    data-bs-placement="left" data-bs-html="true" title="<span>Ganti poster 2</span>"
                                    aria-label="Change poster" data-kt-initialized="1">
                                    <i class="bx bx-pencil fs-7"></i>
                                    <input type="file" wire:model="newPoster2" accept=".png, .jpg, .jpeg">
                                </label>
                                <!--end::Label-->
                            </div>
                        </div>
                    </div>
                    @if ($newPoster1 || $newPoster2)
                    <div class="card-footer d-flex justify-content-end">
                        <button class="btn btn-primary" type="submit">Simpan Poster</button>
                    </div>
                    @endif
                </form>
            </div>
            <div class="mb-3">
                <label for="defaultInput" class="form-label">Judul Perkenalan Singkat</label>
                <input id="defaultInput" class="form-control" type="text" wire:model="title"
                    placeholder="Ex: Selamat Datang Dikelurahan Aur Tajungkang Tangah Sawah" />
            </div>
            <div class="mb-3">
                <label for="defaultInput" class="form-label">Deskripsi Perkenalan Singkat</label>
                <input id="defaultInput" class="form-control" type="text" wire:model="description"
                    placeholder="Ex: Kelurahan Aur Tajungkang Tengah Sawah berada di Kecamatan Guguk Panjang, Kota Bukittinggi, Provinsi Sumatra Barat. Luas: 0,69 kilometer persegi." />
            </div>
            <div class="row" wire:ignore>
                <div class="col col-md-6">
                    <div class="mb-3">
                        <label for="defaultInput" class="form-label">Fasilitas Pendidikan</label>
                        <textarea name="" id="pendidikan" cols="30" rows="10">{{ $pendidikan }}</textarea>
                    </div>
                </div>
                <div class="col col-md-6">
                    <div class="mb-3">
                        <label for="defaultInput" class="form-label">Fasilitas Kesehatan</label>
                        <textarea name="" id="kesehatan" cols="30" rows="10">{{ $kesehatan }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end">
            <button class="btn btn-primary" wire:click="save"><i class="fa-regular fa-floppy-disk me-2"
                    style="color: #fff;"></i> Simpan</button>
        </div>
    </div>
</div>
@push('scripts')
<script>
    window.addEventListener('contentChange', event => {
    })
    ClassicEditor
        .create( document.querySelector('#pendidikan'),{
            toolbar: [ 'undo', 'redo', 'bold', 'italic', 'numberedList', 'bulletedList' ]
        })
        .then(editor => {
                editor.model.document.on('change:data', () => {
                @this.set('pendidikan', editor.getData());
                })
            })
        .catch( error => {
            console.error( error );
        });
    
        ClassicEditor
        .create( document.querySelector('#kesehatan'), {
            toolbar: [ 'undo', 'redo', 'bold', 'italic', 'numberedList', 'bulletedList' ]
        })
        .then(editor => {
                editor.model.document.on('change:data', () => {
                @this.set('kesehatan', editor.getData());
                })
        })
        .catch( error => {
            console.error( error );
        });

    Livewire.on('changePendidikan', () => {
        console.log('changed', $('#pendidikan').val())
    })

    Livewire.on('refresh', () => {
    })

    Livewire.on("finishProfil", (status, message) => {
        alertMessage(status, message)
    })
</script>
@endpush