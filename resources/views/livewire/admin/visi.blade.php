<div>
    <div class="card">
        <h5 class="card-header">Visi & Misi Wilayah Kelurahan</h5>
        <div class="card-body">
            <div class="mb-3" wire:ignore>
                <label for="defaultInput" class="form-label">Visi</label>
                <textarea name="" id="visi" cols="30" rows="10">{!! $visi !!}</textarea>
            </div>
            <div class="mb-3" wire:ignore>
                <label for="defaultInput" class="form-label">Misi</label>
                <textarea name="" id="misi" cols="30" rows="10">{!! $misi !!}</textarea>
            </div>
            <div class="mb-3">
                <label for="defaultInput" class="form-label">Poster Visi & Misi</label>
                    <div class="row">
                        <div class="col-12 text-center">
                            <div class="image-input image-input-outline" data-kt-image-input="true">
                                <div class="image-input-wrapper w-450px h-450px"
                                    style="background-image: url({{ $newImage ? $newImage->temporaryUrl() : asset($image) }})">
                                </div>
                                <label
                                    class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                    data-bs-placement="left" data-bs-html="true" title="<span>Ganti poster visi & misi wilayah</span>"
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
        .create( document.querySelector('#visi'))
        .then(editor => {
                editor.model.document.on('change:data', () => {
                @this.set('visi', editor.getData());
                })
            })
        .catch( error => {
            console.error( error );
        });
        
        ClassicEditor
        .create( document.querySelector('#misi'))
        .then(editor => {
                editor.model.document.on('change:data', () => {
                @this.set('misi', editor.getData());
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