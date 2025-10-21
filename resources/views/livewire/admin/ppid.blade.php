<div>
    <div class="card">
        <div class="card-header">
            <h5>Data PPID</h5>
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
                    title="Tambah data berita"> <i class="fa-solid fa-plus"></i> PPID</button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table id="userTable" class="table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul</th>
                            <th>Link</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @if(count($ppid) > 0)
                        @foreach ($ppid as $i => $s)
                        <tr>
                            <td>{{ ($page - 1) * $total_show + $i +1 }}</td>
                            <td>
                                <strong>{{$s->judul}}</strong>
                            </td>

                            <td>{{ $s->link }}</td>
                            <td>
                                {{-- {{ dd($s) }} --}}
                                <a href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-offset="0,4"
                                    data-bs-placement="top" data-bs-custom-class="tooltip-primary"
                                    title="Ubah ppid {{ $s->judul }}"
                                    wire:click.prevent="$emit('onClickUpdatePpid', `{{ $s->id }}`)"><i
                                        class="bx bx-edit-alt me-2"></i></a>
                                <a href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-offset="0,4"
                                    data-bs-placement="top" data-bs-custom-class="tooltip-danger"
                                    title="Hapus ppid {{ $s->judul }}"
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
        <div wire:ignore.self class="modal fade" id="basicModal" tabindex="-1" aria-hidden="true"
            data-bs-backdrop="static">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel1">Tambah ppid Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form wire:submit.prevent="save" id="form_add">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Judul ppid</label>
                                    <input type="text" wire:model="judul" class="form-control"
                                        placeholder="Masukan judul ppid">
                                    @error('judul')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col mb-1">
                                    <label for="nameBasic" class="form-label">Link PPID</label>
                                    <input type="text" wire:model="link" class="form-control">
                                    </input>
                                </div>
                                @error('link')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary"><i class="fa-regular fa-floppy-disk me-2"></i>
                                Simpan PPID</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Update-->
        <div wire:ignore.self class="modal fade" id="basicModal2" tabindex="-1" aria-hidden="true"
            data-bs-backdrop="static">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel1">Ubah ppid Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form wire:submit.prevent="update" id="form_update">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Judul PPID</label>
                                    <input type="text" wire:model="judul" class="form-control"
                                        placeholder="Masukan judul ppid">
                                    @error('judul')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-1">
                                    <label for="nameBasic" class="form-label">Link ppid</label>
                                    <input type="text" wire:model="link" class="form-control">
                                    </input>
                                </div>
                                @error('link')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary"><i
                                    class="fa-solid fa-arrow-up-from-bracket me-2"></i>
                                Update PPID</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
    function modalAdd() {
        $('#basicModal').modal('show');
    }

    Livewire.on('refresh', () => {
        $('#basicModal').modal('hide');
        $('#basicModal2').modal('hide');
    })

    Livewire.on("finishPpid", (status, message) => {
        alertMessage(status, message)
    })

    Livewire.on('onClickUpdatePpid', (id) => {
        // console.log('up', item);
        Livewire.emit('updatePpid', id);
        $('#basicModal2').modal('show');
    })

    Livewire.on('onClickDelete', async (id) => {
        const response = await alertHapus('Warning !!!', 'Anda yakin ingin menghapus data ppid ini?')
        if (response.isConfirmed == true) {
            @this.set('ppid_id', id)
            Livewire.emit('delete')
        }
    })
</script>
@endpush
