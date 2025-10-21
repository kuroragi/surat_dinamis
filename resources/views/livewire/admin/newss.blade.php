<div>
    <div class="card">
        <div class="card-header">
            <h5>Data Berita</h5>
            <div class="card-toolbar d-flex justify-content-between">
                <div class="navbar-nav align-items-center">
                    <div class="nav-item d-flex align-items-center">
                        <i class="bx bx-search fs-4 lh-0"></i>
                        <input type="text" class="form-control border-0 shadow-none" placeholder="Cari berita..."
                            aria-label="Cari..." wire:model="search">
                    </div>
                </div>
                <button class="btn btn-outline-primary ms-auto" onclick="modalAdd()" data-bs-toggle="tooltip"
                    data-bs-offset="0,4" data-bs-placement="top" data-bs-custom-class="tooltip-primary"
                    title="Tambah data berita"> <i class="fa-solid fa-plus"></i> Berita</button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table id="userTable" class="table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul</th>
                            <th>Foto</th>
                            <th>Dibuat Oleh</th>
                            <th>Dilihat</th>
                            <th>Deskripsi</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @if(count($news) > 0)
                        @foreach ($news as $i => $s)
                        <tr>
                            <td>{{ ($page - 1) * $total_show + $i +1 }}</td>
                            <td>
                                <strong>{{$s->title}}</strong>
                            </td>
                            <td><img height="100px" src="{{ asset($s->image) }}" alt=""></td>
                            <td>{{ $s->created_by }}</td>
                            <td>{{ $s->seeing }} view</td>
                            <td>{{ \Illuminate\Support\Str::limit($s->description, 50, $end='...')}}</td>
                            <td>{{ $s->category }}</td>
                            <td>
                                {{-- {{ dd($s) }} --}}
                                <a href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-offset="0,4"
                                    data-bs-placement="top" data-bs-custom-class="tooltip-primary"
                                    title="Ubah berita {{ $s->title }}"
                                    wire:click.prevent="$emit('onClickUpdateNews', `{{ $s->id }}`)"><i
                                        class="bx bx-edit-alt me-2"></i></a>
                                <a href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-offset="0,4"
                                    data-bs-placement="top" data-bs-custom-class="tooltip-danger"
                                    title="Hapus berita {{ $s->title }}"
                                    wire:click.prevent="$emit('onClickDelete', `{{ $s->id }}`)"><i
                                        class="bx bx-trash me-2"></i></a>
                            </td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal -->
        <div wire:ignore.self class="modal fade" id="basicModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel1">Tambah berita Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form wire:submit.prevent="save" id="form_add">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Judul berita</label>
                                    <input type="text" wire:model="title" class="form-control"
                                        placeholder="Masukan judul berita">
                                    @error('title')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="defaultSelect" class="form-label">Kategori berita</label>
                                    <select id="defaultSelect" class="form-select" wire:model="category">
                                        <option value="">-- Pilih Kategori berita --</option>
                                        <option value="berita kelurahan">Berita kelurahan</option>
                                    </select>
                                    @error('category')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label d-block">Foto berita</label>
                                    <div class="image-input image-input-outline text-center" data-kt-image-input="true">
                                        <div class="image-input-wrapper w-500px h-300px"
                                            style="background-image: url({{ $newImage ? $newImage->temporaryUrl() : asset('assets_admin/assets/img/backgrounds/news-placeholder.png') }})">
                                        </div>
                                        <label
                                            class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                            data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                            data-bs-placement="left" data-bs-html="true"
                                            title="<span>Upload foto berita</span>" aria-label="Change poster"
                                            data-kt-initialized="1">
                                            <i class="bx bx-pencil fs-7"></i>
                                            <input type="file" wire:model="newImage" accept=".png, .jpg, .jpeg">
                                        </label>
                                    </div>
                                    @error('newImage')
                                    <small class="text-danger  d-block">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-1">
                                    <label for="nameBasic" class="form-label">Deskripsi berita</label>
                                    <textarea type="text" wire:model="description" class="form-control"></textarea>
                                </div>
                                @error('description')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary"><i class="fa-regular fa-floppy-disk me-2"></i>
                                Simpan Berita</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Modal Update-->
        <div wire:ignore.self class="modal fade" id="basicModal2" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel1">Ubah berita Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form wire:submit.prevent="update" id="form_update">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Judul berita</label>
                                    <input type="text" wire:model="title" class="form-control"
                                        placeholder="Masukan judul berita">
                                    @error('title')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="defaultSelect" class="form-label">Kategori berita</label>
                                    <select id="defaultSelect" class="form-select" wire:model="category">
                                        <option value="">-- Pilih Kategori berita --</option>
                                        <option value="berita kelurahan">Berita kelurahan</option>
                                    </select>
                                    @error('category')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label d-block">Foto berita</label>
                                    <div class="image-input image-input-outline text-center" data-kt-image-input="true">
                                        <div class="image-input-wrapper w-500px h-300px"
                                            style="background-image: url({{ $newImage ? $newImage->temporaryUrl() : asset($image) }})">
                                        </div>
                                        <label
                                            class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                            data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                            data-bs-placement="left" data-bs-html="true"
                                            title="<span>Upload foto berita</span>" aria-label="Change poster"
                                            data-kt-initialized="1">
                                            <i class="bx bx-pencil fs-7"></i>
                                            <input type="file" wire:model="newImage" accept=".png, .jpg, .jpeg">
                                        </label>
                                    </div>
                                    @error('newImage')
                                    <small class="text-danger  d-block">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-1">
                                    <label for="nameBasic" class="form-label">Deskripsi berita</label>
                                    <textarea type="text" wire:model="description" class="form-control"></textarea>
                                </div>
                                @error('description')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-arrow-up-from-bracket me-2"></i>
                                Update Berita</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
    function modalAdd(){
        $('#basicModal').modal('show');
    }

    Livewire.on('refresh', () => {
        $('#basicModal').modal('hide');
        $('#basicModal2').modal('hide');
    })

    Livewire.on("finishNews", (status, message) => {
        alertMessage(status, message)
    })

    Livewire.on('onClickUpdateNews', (id) => {
        // console.log('up', item);
        Livewire.emit('updateNews', id);
        $('#basicModal2').modal('show');
    })

    Livewire.on('onClickDelete', async (id) => {
            const response = await alertHapus('Warning !!!', 'Anda yakin ingin menghapus data berita ini?')
            if(response.isConfirmed == true){
                @this.set('news_id', id)
                Livewire.emit('delete')
            }
        })
</script>
@endpush