<div>
    <div class="card">
        <div class="card-header">
            <h5>Data Laporan & Pengaduan</h5>
            <div class="card-toolbar d-flex justify-content-between">
                <div class="navbar-nav align-items-center">
                    <div class="nav-item d-flex align-items-center">
                        <i class="bx bx-search fs-4 lh-0"></i>
                        <input type="text" class="form-control border-0 shadow-none" placeholder="Cari laporan..."
                            aria-label="Cari..." wire:model="search">
                    </div>
                </div>
                {{-- <button class="btn btn-outline-primary ms-auto" onclick="modalAdd()" data-bs-toggle="tooltip"
                    data-bs-offset="0,4" data-bs-placement="top" data-bs-custom-class="tooltip-primary"
                    title="Tambah data berita"> <i class="fa-solid fa-plus"></i> Berita</button> --}}
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table id="userTable" class="table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul</th>
                            <th>Tipe</th>
                            <th>Nama pelapor</th>
                            <th>Kategori</th>
                            <th>Isi</th>
                            <th>Foto/File</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @if(count($lapor) > 0)
                        @foreach ($lapor as $i => $s)
                        <tr>
                            <td>{{ ($page - 1) * $total_show + $i +1 }}</td>
                            <td>
                                <strong>{{$s->title}}</strong>
                            </td>
                            <td>{{ $s->type }}</td>
                            <td>{{ $s->name }}</td>
                            <td>{{ $s->category }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($s->content, 50, $end='...')}}</td>
                            <td><img height="50px" src="{{ asset($s->file) }}" alt=""></td>
                            <td>
                                {{-- {{ dd($s) }} --}}
                                <a href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-offset="0,4"
                                    data-bs-placement="top" data-bs-custom-class="tooltip-primary"
                                    title="Lihat laporan {{ $s->title }}"
                                    wire:click.prevent="$emit('onClickUpdatelapor', `{{ $s }}`)"><i
                                        class="fas fa-eye me-2"></i></a>
                                {{-- <a href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-offset="0,4"
                                    data-bs-placement="top" data-bs-custom-class="tooltip-danger"
                                    title="Hapus berita {{ $s->title }}"
                                    wire:click.prevent="$emit('onClickDelete', `{{ $s->id }}`)"><i
                                        class="bx bx-trash me-2"></i></a> --}}
                            </td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Update-->
        <div wire:ignore.self class="modal fade" id="basicModal2" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel1">Detail laporan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form wire:submit.prevent="update" id="form_update">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Judul laporan</label>
                                    <input type="text" wire:model="title" class="form-control"
                                        placeholder="Masukan judul berita" disabled>
                                    @error('title')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="defaultSelect" class="form-label">Tipe laporan</label>
                                    <input type="text" class="form-control" wire:model="type" disabled>
                                    @error('type')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="defaultSelect" class="form-label">Kategori laporan</label>
                                    <input type="text" class="form-control" wire:model="category" disabled>
                                    @error('category')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            @if ($date)
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="defaultSelect" class="form-label">Tanggal laporan</label>
                                    <input type="text" class="form-control" wire:model="date" disabled>
                                    @error('date')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            @endif
                            @if ($location)
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="defaultSelect" class="form-label">Lokasi laporan</label>
                                    <input type="text" class="form-control" wire:model="location" disabled>
                                    @error('location')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            @endif
                            @if ($img)
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label d-block">Foto laporan</label>
                                    <div class="image-input image-input-outline text-center" data-kt-image-input="true">
                                        <div class="card">
                                            <img src="{{ asset($img) }}" alt="" style="max-width: 100%">
                                        </div>
                                        {{-- <label
                                            class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                            data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                            data-bs-placement="left" data-bs-html="true"
                                            title="<span>Upload foto berita</span>" aria-label="Change poster"
                                            data-kt-initialized="1">
                                            <i class="bx bx-pencil fs-7"></i>
                                            <input type="file" wire:model="img" accept=".png, .jpg, .jpeg">
                                        </label> --}}
                                    </div>
                                    @error('img')
                                    <small class="text-danger  d-block">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            @endif
                            <div class="row">
                                <div class="col mb-1">
                                    <label for="nameBasic" class="form-label">Isi Laporan</label>
                                    <textarea type="text" wire:model="content" class="form-control" disabled></textarea>
                                </div>
                                @error('content')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        {{-- <div class="modal-footer">
                            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-arrow-up-from-bracket me-2"></i>
                                Update Berita</button>
                        </div> --}}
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

    Livewire.on("finishlapor", (status, message) => {
        alertMessage(status, message)
    })

    Livewire.on('onClickUpdatelapor', (id) => {
        // console.log('up', item);
        Livewire.emit('updatelapor', id);
        $('#basicModal2').modal('show');
    })

    Livewire.on('onClickDelete', async (id) => {
            const response = await alertHapus('Warning !!!', 'Anda yakin ingin menghapus data berita ini?')
            if(response.isConfirmed == true){
                @this.set('lapor_id', id)
                Livewire.emit('delete')
            }
        })
</script>
@endpush