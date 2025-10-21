<div>
    <div class="card">
        <div class="card-header">
            <h5>Pengajuan Surat</h5>
            <div class="card-toolbar d-flex justify-content-between">
                <div class="navbar-nav align-items-center">
                    <div class="nav-item d-flex align-items-center">
                        <i class="bx bx-search fs-4 lh-0"></i>
                        <input type="text" class="form-control border-0 shadow-none" placeholder="Cari surat..."
                            aria-label="Cari..." wire:model="search">
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table id="userTable" class="table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Surat</th>
                            <th>Kode Surat</th>
                            <th>Nama & NIK</th>
                            <th>Status</th>
                            <th>File Output</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @if(count($surat) > 0)
                        @foreach ($surat as $i => $s)
                        <tr>
                            <td>{{ ($page - 1) * $total_show + $i +1 }}</td>
                            <td>
                                <strong class="text-capitalize">{{$s->surat->name ?? 'Invalid surat'}}</strong>
                            </td>
                            <td>
                                <strong class="text-capitalize">{{$s->kode}}</strong>
                            </td>
                            <td>
                                @foreach (json_decode($s->data) as $d)
                                    @if ($d->name == 'nama')
                                    <label class="text-capitalize">{{ $d->value }}</label>
                                    :
                                    @endif
                                    @if ($d->name == 'nik')
                                    <label class="text-capitalize">{{ $d->value }}</label>
                                    @endif
                                @endforeach
                            </td>
                            <td>
                                @if ($s->status == 'menunggu')
                                    <span class="badge bg-warning">{{ $s->status }}</span>
                                @elseif($s->status == 'diproses')
                                    <span class="badge bg-primary">{{ $s->status }}</span>
                                @elseif($s->status == 'selesai')
                                    <span class="badge bg-success">{{ $s->status }}</span>
                                @elseif($s->status == 'ditolak')
                                    <span class="badge bg-danger">{{ $s->status }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($s->status == 'selesai')
                                    <a href="{{ asset($s->output) }}" target="_blank" class="btn btn-sm btn-success" data-bs-toggle="tooltip" title="Download file output">
                                        <i class="fa-solid fa-download text-white me-2"></i> Download
                                    </a>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('report.detail', ['id' => $s->id]) }}" data-bs-toggle="tooltip" data-bs-offset="0,4"
                                    data-bs-placement="top" data-bs-custom-class="tooltip-primary"
                                    title="Lihat detail"><i
                                        class="fa-solid fa-eye me-2"></i></a>
                                <a href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-offset="0,4"
                                    data-bs-placement="top" data-bs-custom-class="tooltip-danger"
                                    title="Hapus {{ $s->name }}"
                                    wire:click.prevent="$emit('onClickDelete', `{{ $s->id }}`)"><i
                                        class="bx bx-trash me-2"></i></a>
                            </td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="row px-9 pt-3 pb-5">
                <div class="col-sm-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start">
                    @include('livewire.helper.total-show')
                </div>
                <div class="col-sm-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end">
                    {{ $surat->links() }}
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div wire:ignore.self class="modal fade" id="basicModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel1">Tambah surat Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form wire:submit.prevent="save" id="form_add">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Nama surat</label>
                                    <input type="text" wire:model="name" class="form-control"
                                        placeholder="Masukan nama surat">
                                    @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Icon FontAwesome</label>
                                    <input type="text" wire:model="icon" class="form-control"
                                        placeholder="Ex: fa-solid fa-users">
                                    @error('icon')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary"><i class="fa-regular fa-floppy-disk me-2"></i>
                                Simpan surat</button>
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
                        <h5 class="modal-title" id="exampleModalLabel1">Ubah surat</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form wire:submit.prevent="update" id="form_update">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Nama surat</label>
                                    <input type="text" wire:model="name" class="form-control"
                                        placeholder="Masukan nama surat">
                                    @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Icon FontAwesome</label>
                                    <input type="text" wire:model="icon" class="form-control"
                                        placeholder="Ex: fa-solid fa-users">
                                    @error('icon')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-arrow-up-from-bracket me-2"></i>
                                Update surat</button>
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

    Livewire.on("finishSurat", (status, message) => {
        alertMessage(status, message)
    })

    Livewire.on('onClickUpdateSurat', (id) => {
        // console.log('up', item);
        Livewire.emit('updateSurat', id);
        $('#basicModal2').modal('show');
    })

    Livewire.on('onClickDelete', async (id) => {
            const response = await alertHapus('Warning !!!', 'Anda yakin ingin menghapus data pengajuan ini?')
            if(response.isConfirmed == true){
                @this.set('surat_id', id)
                Livewire.emit('delete')
            }
        })
</script>
@endpush