<div>
    <div class="card">
        <h5 class="card-header">Struktur Organisasi Kelurahan</h5>
        <form wire:submit.prevent="save">
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Lurah</label>
                            <input id="defaultInput" class="form-control" type="text" wire:model="lurah"
                                placeholder="Nama lurah" />
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Foto lurah</label>
                            <div class="d-flex justify-content-center align-items-center align-items-sm-center gap-4">
                                <img src="{{ $new_img_lurah ? $new_img_lurah->temporaryUrl() : asset($img_lurah) }}"
                                    alt="logo" class="d-block rounded" height="100" id="uploadedAvatar">
                                <div class="button-wrapper">
                                    <label for="upload" class="btn btn-primary me-2 mb-4" data-bs-toggle="tooltip"
                                        data-bs-placement="left" data-bs-html="true"
                                        title="<span>Ganti foto lurah</span>" tabindex="0">
                                        <span class="d-none d-sm-block">Ganti</span>
                                        <i class="bx bx-upload d-block d-sm-none"></i>
                                        <input type="file" id="upload" wire:model="new_img_lurah"
                                            class="account-file-input" hidden="" accept="image/png, image/jpeg">
                                    </label>

                                    <p class="text-muted mb-0">Tipe yang diperbolehkan JPG, GIF or PNG.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Sekretaris Lurah</label>
                            <input id="defaultInput" class="form-control" type="text" wire:model="sekretaris"
                                placeholder="Nama sekretaris lurah" />
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Foto sekretaris</label>
                            <div class="d-flex justify-content-center align-items-center align-items-sm-center gap-4">
                                <img src="{{ $new_img_sekretaris ? $new_img_sekretaris->temporaryUrl() : asset($img_sekretaris) }}"
                                    alt="logo" class="d-block rounded" height="100" id="uploadedAvatar1">
                                <div class="button-wrapper">
                                    <label for="upload1" class="btn btn-primary me-2 mb-4" data-bs-toggle="tooltip"
                                        data-bs-placement="left" data-bs-html="true"
                                        title="<span>Ganti foto sekretaris</span>" tabindex="0">
                                        <span class="d-none d-sm-block">Ganti</span>
                                        <i class="bx bx-upload d-block d-sm-none"></i>
                                        <input type="file" id="upload1" wire:model="new_img_sekretaris"
                                            class="account-file-input" hidden="" accept="image/png, image/jpeg">
                                    </label>

                                    <p class="text-muted mb-0">Tipe yang diperbolehkan JPG, GIF or PNG.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Kepala Seksi Pembangunan</label>
                            <input id="defaultInput" class="form-control" type="text" wire:model="pemerintah"
                                placeholder="Nama Kepala Seksi Pembangunan" />
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Foto Kepala Seksi Pemerintahan, Ketentraman, Ketertiban Umum Dan Hubungan Masyarakat</label>
                            <div class="d-flex justify-content-center align-items-center align-items-sm-center gap-4">
                                <img src="{{ $new_img_pemerintah ? $new_img_pemerintah->temporaryUrl() : asset($img_pemerintah) }}"
                                    alt="logo" class="d-block rounded" height="100" id="uploadedAvatar2">
                                <div class="button-wrapper">
                                    <label for="upload2" class="btn btn-primary me-2 mb-4" data-bs-toggle="tooltip"
                                        data-bs-placement="left" data-bs-html="true"
                                        title="<span style='font-size: 8px;'>Ganti Foto Kepala Seksi Pemerintahan, Ketentraman, Ketertiban Umum Dan Hubungan Masyarakat</span>" tabindex="0">
                                        <span class="d-none d-sm-block">Ganti</span>
                                        <i class="bx bx-upload d-block d-sm-none"></i>
                                        <input type="file" id="upload2" wire:model="new_img_pemerintah"
                                            class="account-file-input" hidden="" accept="image/png, image/jpeg">
                                    </label>

                                    <p class="text-muted mb-0">Tipe yang diperbolehkan JPG, GIF or PNG.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Kepala Seksi Pemberdayaan Masyarakat dan Ekonomi</label>
                            <input id="defaultInput" class="form-control" type="text" wire:model="pembangunan"
                                placeholder="Nama Kepala Seksi Pemberdayaan Masyarakat dan Ekonomi" />
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Foto Kepala Seksi Pembangunan, Pemberdayaan Masyarakat Dan Ekonomi</label>
                            <div class="d-flex justify-content-center align-items-center align-items-sm-center gap-4">
                                <img src="{{ $new_img_pembangunan? $new_img_pembangunan->temporaryUrl() : asset($img_pembangunan) }}"
                                    alt="logo" class="d-block rounded" height="100" id="uploadedAvatar3">
                                <div class="button-wrapper">
                                    <label for="upload3" class="btn btn-primary me-2 mb-4" data-bs-toggle="tooltip"
                                        data-bs-placement="left" data-bs-html="true"
                                        title="<span>Ganti foto Kepala Seksi Pembangunan, Pemberdayaan Masyarakat Dan Ekonomi</span>" tabindex="0">
                                        <span class="d-none d-sm-block">Ganti</span>
                                        <i class="bx bx-upload d-block d-sm-none"></i>
                                        <input type="file" id="upload3" wire:model="new_img_pembangunan"
                                            class="account-file-input" hidden="" accept="image/png, image/jpeg">
                                    </label>

                                    <p class="text-muted mb-0">Tipe yang diperbolehkan JPG, GIF or PNG.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Kepala Seksi Agama, Sosial Dan Budaya</label>
                            <input id="defaultInput" class="form-control" type="text" wire:model="agama"
                                placeholder="Nama Kepala Seksi Agama, Sosial Dan Budaya" />
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Foto Kepala Seksi Agama, Sosial Dan Budaya</label>
                            <div class="d-flex justify-content-center align-items-center align-items-sm-center gap-4">
                                <img src="{{ $new_img_agama? $new_img_agama->temporaryUrl() : asset($img_agama) }}"
                                    alt="logo" class="d-block rounded" height="100" id="uploadedAvatar3">
                                <div class="button-wrapper">
                                    <label for="upload4" class="btn btn-primary me-2 mb-4" data-bs-toggle="tooltip"
                                        data-bs-placement="left" data-bs-html="true"
                                        title="<span>Ganti foto Kepala Seksi Agama, Sosial Dan Budaya</span>" tabindex="0">
                                        <span class="d-none d-sm-block">Ganti</span>
                                        <i class="bx bx-upload d-block d-sm-none"></i>
                                        <input type="file" id="upload4" wire:model="new_img_agama"
                                            class="account-file-input" hidden="" accept="image/png, image/jpeg">
                                    </label>

                                    <p class="text-muted mb-0">Tipe yang diperbolehkan JPG, GIF or PNG.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Pengadministrasi Persuratan</label>
                            <input id="defaultInput" class="form-control" type="text" wire:model="surat"
                                placeholder="Nama Pengadministrasi Persuratan" />
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Foto Pengadministrasi Persuratan</label>
                            <div class="d-flex justify-content-center align-items-center align-items-sm-center gap-4">
                                <img src="{{ $new_img_surat? $new_img_surat->temporaryUrl() : asset($img_surat) }}"
                                    alt="logo" class="d-block rounded" height="100" id="uploadedAvatar3">
                                <div class="button-wrapper">
                                    <label for="upload5" class="btn btn-primary me-2 mb-4" data-bs-toggle="tooltip"
                                        data-bs-placement="left" data-bs-html="true"
                                        title="<span>Ganti foto Pengadministrasi Persuratan</span>" tabindex="0">
                                        <span class="d-none d-sm-block">Ganti</span>
                                        <i class="bx bx-upload d-block d-sm-none"></i>
                                        <input type="file" id="upload5" wire:model="new_img_surat"
                                            class="account-file-input" hidden="" accept="image/png, image/jpeg">
                                    </label>

                                    <p class="text-muted mb-0">Tipe yang diperbolehkan JPG, GIF or PNG.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Pengadministrasi Pemerintahan</label>
                            <input id="defaultInput" class="form-control" type="text" wire:model="adm_pemerintahan"
                                placeholder="Nama Pengadministrasi Pemerintahan" />
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Foto Pengadministrasi Pemerintahan</label>
                            <div class="d-flex justify-content-center align-items-center align-items-sm-center gap-4">
                                <img src="{{ $new_img_adm_pemerintahan? $new_img_adm_pemerintahan->temporaryUrl() : asset($img_adm_pemerintahan) }}"
                                    alt="logo" class="d-block rounded" height="100" id="uploadedAvatar3">
                                <div class="button-wrapper">
                                    <label for="upload6" class="btn btn-primary me-2 mb-4" data-bs-toggle="tooltip"
                                        data-bs-placement="left" data-bs-html="true"
                                        title="<span>Ganti foto Pengadministrasi Pemerintahan</span>" tabindex="0">
                                        <span class="d-none d-sm-block">Ganti</span>
                                        <i class="bx bx-upload d-block d-sm-none"></i>
                                        <input type="file" id="upload6" wire:model="new_img_adm_pemerintahan"
                                            class="account-file-input" hidden="" accept="image/png, image/jpeg">
                                    </label>

                                    <p class="text-muted mb-0">Tipe yang diperbolehkan JPG, GIF or PNG.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Pengelola Data Pemberdayaan Masyarakat Dan Kelembagaan</label>
                            <input id="defaultInput" class="form-control" type="text" wire:model="pemberdaya_masyarakat"
                                placeholder="Nama Pengelola Data Pemberdayaan Masyarakat Dan Kelembagaan" />
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Foto Pengelola Data Pemberdayaan Masyarakat Dan Kelembagaan</label>
                            <div class="d-flex justify-content-center align-items-center align-items-sm-center gap-4">
                                <img src="{{ $new_img_pemberdaya_masyarakat? $new_img_pemberdaya_masyarakat->temporaryUrl() : asset($img_pemberdaya_masyarakat) }}"
                                    alt="logo" class="d-block rounded" height="100" id="uploadedAvatar3">
                                <div class="button-wrapper">
                                    <label for="upload7" class="btn btn-primary me-2 mb-4" data-bs-toggle="tooltip"
                                        data-bs-placement="left" data-bs-html="true"
                                        title="<span>Ganti foto Pengelola Data Pemberdayaan Masyarakat Dan Kelembagaan</span>" tabindex="0">
                                        <span class="d-none d-sm-block">Ganti</span>
                                        <i class="bx bx-upload d-block d-sm-none"></i>
                                        <input type="file" id="upload7" wire:model="new_img_pemberdaya_masyarakat"
                                            class="account-file-input" hidden="" accept="image/png, image/jpeg">
                                    </label>

                                    <p class="text-muted mb-0">Tipe yang diperbolehkan JPG, GIF or PNG.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Pengelola Urusan Agama</label>
                            <input id="defaultInput" class="form-control" type="text" wire:model="peng_agama"
                                placeholder="Nama Pengelola Urusan Agama" />
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Foto Pengelola Urusan Agama</label>
                            <div class="d-flex justify-content-center align-items-center align-items-sm-center gap-4">
                                <img src="{{ $new_img_peng_agama? $new_img_peng_agama->temporaryUrl() : asset($img_peng_agama) }}"
                                    alt="logo" class="d-block rounded" height="100" id="uploadedAvatar3">
                                <div class="button-wrapper">
                                    <label for="upload11" class="btn btn-primary me-2 mb-4" data-bs-toggle="tooltip"
                                        data-bs-placement="left" data-bs-html="true"
                                        title="<span>Ganti foto Pengelola Urusan Agama</span>" tabindex="0">
                                        <span class="d-none d-sm-block">Ganti</span>
                                        <i class="bx bx-upload d-block d-sm-none"></i>
                                        <input type="file" id="upload11" wire:model="new_img_peng_agama"
                                            class="account-file-input" hidden="" accept="image/png, image/jpeg">
                                    </label>

                                    <p class="text-muted mb-0">Tipe yang diperbolehkan JPG, GIF or PNG.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Pengadministrasi Keuangan</label>
                            <input id="defaultInput" class="form-control" type="text" wire:model="keuangan"
                                placeholder="Nama Pengadministrasi Keuangan" />
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="defaultInput" class="form-label">Foto Pengadministrasi Keuangan</label>
                            <div class="d-flex justify-content-center align-items-center align-items-sm-center gap-4">
                                <img src="{{ $new_img_keuangan? $new_img_keuangan->temporaryUrl() : asset($img_keuangan) }}"
                                    alt="logo" class="d-block rounded" height="100" id="uploadedAvatar3">
                                <div class="button-wrapper">
                                    <label for="upload12" class="btn btn-primary me-2 mb-4" data-bs-toggle="tooltip"
                                        data-bs-placement="left" data-bs-html="true"
                                        title="<span>Ganti foto Pengadministrasi Keuangan</span>" tabindex="0">
                                        <span class="d-none d-sm-block">Ganti</span>
                                        <i class="bx bx-upload d-block d-sm-none"></i>
                                        <input type="file" id="upload12" wire:model="new_img_keuangan"
                                            class="account-file-input" hidden="" accept="image/png, image/jpeg">
                                    </label>

                                    <p class="text-muted mb-0">Tipe yang diperbolehkan JPG, GIF or PNG.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end">
                <button class="btn btn-primary"><i class="fa-regular fa-floppy-disk me-2" type="submit"
                        style="color: #fff;"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
    Livewire.on("finishStructure", (status, message) => {
        alertMessage(status, message)
    })
</script>
@endpush
