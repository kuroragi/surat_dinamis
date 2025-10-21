<div>
    <div class="card">
        <h5 class="card-header">Nama Website / Kelurahan</h5>
        <div class="card-body">
            <div class="form-floating">
                <form wire:submit.prevent="changeName" style="display: flex">
                    <div class="input-group">
                        <input type="text" class="form-control" id="floatingInput"
                            placeholder="Kelurahan Kubu Gulai Bancah" aria-describedby="floatingInputHelp"
                            wire:model="name">
                        <button class="input-group-text" id="floatingInputHelp"><i
                                class="fa-solid fa-floppy-disk fa-beat me-2"
                                style="color: #8d8b8b !important;"></i>Simpan nama</button>
                    </div>
                </form>
            </div>
        </div>
        <h5 class="card-header">Alamat Kelurahan</h5>
        <div class="card-body">
            <div class="form-floating">
                <form wire:submit.prevent="changeAddress" style="display: flex">
                    <div class="input-group">
                        <input type="text" class="form-control" id="floatingInput"
                            placeholder="Alamat kantor" aria-describedby="floatingInputHelp"
                            wire:model="address">
                        <button class="input-group-text" id="floatingInputHelp"><i
                                class="fa-solid fa-floppy-disk fa-beat me-2"
                                style="color: #8d8b8b !important;"></i>Simpan alamat</button>
                    </div>
                </form>
            </div>
        </div>
        <h5 class="card-header">Email Kelurahan</h5>
        <div class="card-body">
            <div class="form-floating">
                <form wire:submit.prevent="changeEmail" style="display: flex">
                    <div class="input-group">
                        <input type="email" class="form-control" id="floatingInput"
                            placeholder="Email" aria-describedby="floatingInputHelp"
                            wire:model="email">
                        <button class="input-group-text" id="floatingInputHelp"><i
                                class="fa-solid fa-floppy-disk fa-beat me-2"
                                style="color: #8d8b8b !important;"></i>Simpan email</button>
                    </div>
                </form>
            </div>
        </div>
        <h5 class="card-header">Telepon Kelurahan</h5>
        <div class="card-body">
            <div class="form-floating">
                <form wire:submit.prevent="changePhone" style="display: flex">
                    <div class="input-group">
                        <input type="number" class="form-control" id="floatingInput"
                            placeholder="Email" aria-describedby="floatingInputHelp"
                            wire:model="phone">
                        <button class="input-group-text" id="floatingInputHelp"><i
                                class="fa-solid fa-floppy-disk fa-beat me-2"
                                style="color: #8d8b8b !important;"></i>Simpan telepon</button>
                    </div>
                </form>
            </div>
        </div>
        <h5 class="card-header">Logo Website</h5>
        <div class="card-body">
            <div class="d-flex justify-content-center align-items-center align-items-sm-center gap-4">
                <img src="{{ $newLogo ? $newLogo->temporaryUrl() : asset($logo) }}" alt="logo" class="d-block rounded"
                    height="100" width="400" id="uploadedAvatar">
                <div class="button-wrapper">
                    <label for="upload" class="btn btn-primary me-2 mb-4" data-bs-toggle="tooltip"
                        data-bs-placement="left" data-bs-html="true" title="<span>Ganti logo website</span>"
                        tabindex="0">
                        <span class="d-none d-sm-block">Ganti logo</span>
                        <i class="bx bx-upload d-block d-sm-none"></i>
                        <input type="file" id="upload" wire:model="newLogo" class="account-file-input" hidden=""
                            accept="image/png, image/jpeg">
                    </label>
                    @if ($newLogo)
                    <form wire:submit.prevent="changeLogo" style="display: contents">
                        <button type="submit" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-html="true"
                            title="<span>Simpan logo</span>" class="btn btn-primary mb-4"><i
                                class="fa-solid fa-floppy-disk fa-beat me-2" style="color: #fff !important;"></i>
                            Simpan</button>
                    </form>
                    @endif

                    <p class="text-muted mb-0">Tipe yang diperbolehkan JPG, GIF or PNG.</p>
                </div>
            </div>
        </div>
        <h5 class="card-header">Logo Footer</h5>
        <div class="card-body">
            <div class="d-flex justify-content-center align-items-center align-items-sm-center gap-4">
                <img src="{{ $newLogoFooter ? $newLogoFooter->temporaryUrl() : asset($logoFooter) }}" alt="logo" class="d-block rounded"
                    height="100" width="400" id="uploadedAvatar2" style=" background: #00000021;">
                <div class="button-wrapper">
                    <label for="upload2" class="btn btn-primary me-2 mb-4" data-bs-toggle="tooltip"
                        data-bs-placement="left" data-bs-html="true" title="<span>Ganti logo footer</span>"
                        tabindex="0">
                        <span class="d-none d-sm-block">Ganti logo footer</span>
                        <i class="bx bx-upload d-block d-sm-none"></i>
                        <input type="file" id="upload2" wire:model="newLogoFooter" class="account-file-input" hidden=""
                            accept="image/png, image/jpeg">
                    </label>
                    @if ($newLogoFooter)
                    <form wire:submit.prevent="changeLogo" style="display: contents">
                        <button type="submit" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-html="true"
                            title="<span>Simpan logo</span>" class="btn btn-primary mb-4"><i
                                class="fa-solid fa-floppy-disk fa-beat me-2" style="color: #fff !important;"></i>
                            Simpan</button>
                    </form>
                    @endif

                    <p class="text-muted mb-0">Tipe yang diperbolehkan JPG, GIF or PNG.</p>
                </div>
            </div>
        </div>
        <h5 class="card-header">Text Footer</h5>
        <div class="card-body">
            <div class="form-floating">
                <form wire:submit.prevent="changeText" style="display: flex">
                    <div class="input-group">
                        <textarea name="" class="form-control" id="" cols="30" rows="10" wire:model="textFooter">{{ $textFooter }}</textarea>
                        <button class="input-group-text" id="floatingInputHelp"><i
                                class="fa-solid fa-floppy-disk fa-beat me-2"
                                style="color: #8d8b8b !important;"></i>Simpan text footer</button>
                    </div>
                </form>
            </div>
        </div>
        <h5 class="card-header">Slider Website</h5>
        <div class="card-body">
            <form wire:submit.prevent="changeSlider">
                <div class="row">
                    <div class="col-md-6 col-12 text-center">
                        <div class="image-input image-input-outline" data-kt-image-input="true">
                            <div class="image-input-wrapper w-500px h-300px"
                                style="background-image: url({{ $newSlider1 ? $newSlider1->temporaryUrl() : asset($slider1) }})">
                            </div>
                            <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                data-kt-image-input-action="change" data-bs-toggle="tooltip" data-bs-placement="left"
                                data-bs-html="true" title="<span>Ganti slider 1</span>" aria-label="Change slider"
                                data-kt-initialized="1">
                                <i class="bx bx-pencil fs-7"></i>
                                <input type="file" wire:model="newSlider1" accept=".png, .jpg, .jpeg">
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6 col-12 text-center">
                        <div class="image-input image-input-outline" data-kt-image-input="true">
                            <div class="image-input-wrapper w-500px h-300px"
                                style="background-image: url({{ $newSlider2 ? $newSlider2->temporaryUrl() : asset($slider2) }});">
                            </div>
                            <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                data-kt-image-input-action="change" data-bs-toggle="tooltip" data-bs-placement="left"
                                data-bs-html="true" title="<span>Ganti slider 2</span>" aria-label="Change slider"
                                data-kt-initialized="1">
                                <i class="bx bx-pencil fs-7"></i>
                                <input type="file" wire:model="newSlider2" accept=".png, .jpg, .jpeg">
                            </label>
                            <!--end::Label-->
                        </div>
                    </div>
                </div>
                @if ($newSlider1 || $newSlider2)
                <div class="card-footer d-flex justify-content-end">
                    <button class="btn btn-primary" type="submit">Simpan Slider</button>
                </div>
                @endif
            </form>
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