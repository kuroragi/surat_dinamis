<div>

    <!-- Basic Bootstrap Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="">Data Layanan</h5>
            <div class="card-toolbar d-flex justify-content-between">
                <div class="navbar-nav align-items-center">
                    <div class="nav-item d-flex align-items-center">
                        <i class="bx bx-search fs-4 lh-0"></i>
                        <input type="text" class="form-control border-0 shadow-none" placeholder="Cari layanan..."
                            aria-label="Cari..." wire:model="search">
                    </div>
                </div>
                <button class="btn btn-outline-primary ms-auto" onclick="modalAdd()" data-bs-toggle="tooltip"
                    data-bs-offset="0,4" data-bs-placement="top" data-bs-custom-class="tooltip-primary"
                    title="Tambah data layanan"> <i class="fa-solid fa-plus"></i> Layanan</button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table id="userTable" class="table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            {{-- <th>Icon</th> --}}
                            <th>Deskripsi</th>
                            <th>Detail</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @if(count($services) > 0)
                        @foreach ($services as $i => $s)
                        <tr>
                            <td>{{ ($page - 1) * $total_show + $i +1 }}</td>
                            <td>
                                <strong>{{$s->name}}</strong>
                            </td>
                            {{-- <td>icon</td> --}}
                            <td>{{$s->description}}</td>
                            <td>
                                {!! mb_strimwidth($s->detail, 0, 100, "...") !!} <br>
                            </td>
                            <td>
                                <a href="{{ route('services.update', $s->id) }}" target="_blank" data-bs-toggle="tooltip"
                                data-bs-offset="0,4" data-bs-placement="top" data-bs-custom-class="tooltip-primary" title="Ubah layanan {{ $s->name }}" ><i class="bx bx-edit-alt me-2"></i></a>
                                <a href="javascript:void(0);" data-bs-toggle="tooltip"
                                data-bs-offset="0,4" data-bs-placement="top" data-bs-custom-class="tooltip-danger" title="Hapus layanan {{ $s->name }}" wire:click.prevent="$emit('onClickDelete', `{{ $s->id }}`)"><i class="bx bx-trash me-2"></i></a>
                            </td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal -->
        <div wire:ignore.self class="modal fade" id="basicModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel1">Tambah Layanan Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form wire:submit.prevent="save" id="form_add">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Nama Layanan</label>
                                    <input type="text" wire:model="name" class="form-control"
                                        placeholder="Masukan nama layanan">
                                    @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            {{-- <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Icon Fontawesome class</label>
                                    <input type="text" wire:model="icon" class="form-control"
                                        placeholder="Ex: fa-solid fa-user">
                                    @error('icon')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div> --}}
                            <div class="row">
                                <div class="col mb-1">
                                    <label for="nameBasic" class="form-label">Deskripsi layanan</label>
                                    <textarea type="text" maxlength="255" wire:model="description" class="form-control"></textarea>
                                </div>
                                @error('description')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            
                            <div class="row">
                                <div class="col mb-1">
                                    <label for="nameBasic" class="form-label">Detail layanan</label>
                                    <div class=" mb-0" wire:ignore>
                                        <textarea class="form-control" id="detail" wire:model="detail"></textarea>
                                    </div>
                                </div>
                                @error('detail')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary"><i class="fa-regular fa-floppy-disk me-2"></i>
                                Simpan Layanan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Modal Update-->
        <div wire:ignore.self class="modal fade" id="basicModal2" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel1">Ubah Layanan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form wire:submit.prevent="update" id="form_update">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Nama Layanan</label>
                                    <input type="text" wire:model="name" class="form-control"
                                        placeholder="Masukan nama layanan">
                                    @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            {{-- <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Icon Fontawesome class</label>
                                    <input type="text" wire:model="icon" class="form-control"
                                        placeholder="Ex: fa-solid fa-user">
                                    @error('icon')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div> --}}
                            <div class="row">
                                <div class="col mb-1">
                                    <label for="nameBasic" class="form-label">Deskripsi layanan</label>
                                    <textarea type="text" maxlength="255" wire:model="description" class="form-control"></textarea>
                                </div>
                                @error('description')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="row">
                                <div class="col mb-1">
                                    <label for="nameBasic" class="form-label">Detail layanan</label>
                                    <div class=" mb-0" wire:ignore>
                                        <textarea class="form-control" id="detailUpdate" wire:model="detail"></textarea>
                                    </div>
                                </div>
                                @error('detail')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-arrow-up-from-bracket me-2"></i>
                                Update Layanan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#detail').summernote({
            placeholder: "Masukan detail layanan!",
            tabsize: 2,
            height: 300,
            toolbar: [
                ['font', ['bold', 'underline', 'italic']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
            ],
            callbacks: {
                onPaste: function(e) {
                    var bufferText = ((e.originalEvent || e).clipboardData || window.clipboardData).getData('Text');
                    e.preventDefault();
                    console.log(e);
                    document.execCommand('insertText', false, bufferText);
                },
                onChange: function(contents, $editable){
                    @this.set('detail', contents)
                }
            }
        });
    });

    function modalAdd(){
        $('#basicModal').modal('show');
    }

    Livewire.on('refresh', () => {
        $('#basicModal').modal('hide');
        $('#basicModal2').modal('hide');
    })

    Livewire.on("finishServices", (status, message) => {
        alertMessage(status, message)
    })

    Livewire.on('onClickUpdateServices', (item) => {
        Livewire.emit('updateServices', item);
        $('#basicModal2').modal('show');
        // $('#detailUpdate').summernote('destroy');
        // $('#detailUpdate').summernote({
        //         tabsize: 2,
        //         height: 300,
        //         toolbar: [
        //             ['style', ['style']],
        //             ['font', ['bold', 'underline', 'clear']],
        //             ['color', ['color']],
        //             ['para', ['ul', 'ol', 'paragraph']],
        //             ['table', ['table']],
        //             ['insert', ['link', 'picture', 'video']],
        //             ['view', ['fullscreen', 'codeview', 'help']]
        //         ],
        //         callbacks: {
        //             onChange: function(contents, $editable){
        //                 @this.set('detail', contents)
        //             }
        //         }
        //     });
        // $('#detailUpdate').summernote('code', '');
        // var detail = JSON.parse(item).detail
        // $('#detailUpdate').summernote('editor.pasteHTML', detail);
    })

    Livewire.on('onClickDelete', async (id) => {
            const response = await alertHapus('Warning !!!', 'Anda yakin ingin menghapus data layanan ini?')
            if(response.isConfirmed == true){
                @this.set('services_id', id)
                Livewire.emit('delete')
            }
        })
</script>
@endpush