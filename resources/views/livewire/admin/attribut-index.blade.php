<div>
    <div class="card">
        <div class="card-header">
            <h5>Attribut Form Surat</h5>
            <div class="card-toolbar d-flex justify-content-between">
                <div class="navbar-nav align-items-center">
                    <div class="nav-item d-flex align-items-center">
                        <i class="bx bx-search fs-4 lh-0"></i>
                        <input type="text" class="form-control border-0 shadow-none" placeholder="Cari..."
                            aria-label="Cari..." wire:model="search">
                    </div>
                </div>
                <button class="btn btn-outline-primary ms-auto" onclick="modalAdd()" data-bs-toggle="tooltip"
                    data-bs-offset="0,4" data-bs-placement="top" data-bs-custom-class="tooltip-primary"
                    title="Tambah data"> <i class="fa-solid fa-plus me-2"></i> Field input</button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table id="userTable" class="table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Label</th>
                            <th>Tipe Input</th>
                            <th>Tipe text</th>
                            <th>Nama</th>
                            <th>Options</th>
                            <th>Is Required</th>
                            <th>Placeholder</th>
                            <th>Urutan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @if(count($attr) > 0)
                        @foreach ($attr as $i => $s)
                        <tr>
                            <td>{{ ($page - 1) * $total_show + $i +1 }}</td>
                            <td>
                                <strong class="text-capitalize">
                                    {{$s->label}}
                                </strong>
                            </td>
                            <td>
                                {{$s->type->name}}
                            </td>
                            <td>
                                {{$s->input_type}}
                            </td>
                            <td>
                                {{$s->name}}
                            </td>
                            <td>
                                @if ($s->options && is_array(json_decode($s->options)))
                                    @foreach (json_decode($s->options) as $o)
                                        <span class="badge bg-primary text-capitalize">{{ $o }}</span>
                                    @endforeach
                                @else
                                    @if($s->input_type == 'select')
                                    <span class="badge badge-danger bg-danger">Format Option Salah</span>
                                    @endif
                                @endif
                            </td>
                            <td>
                                {{$s->is_required}}
                            </td>
                            <td>
                                {{$s->placeholder}}
                            </td>
                            <td>
                                {{$s->urutan}}
                            </td>
                            <td>
                                <a href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-offset="0,4"
                                    data-bs-placement="top" data-bs-custom-class="tooltip-primary"
                                    title="Ubah"
                                    wire:click.prevent="$emit('onClickUpdateAttr', `{{ $s->id }}`)"><i
                                        class="bx bx-edit-alt me-2"></i></a>
                                <a href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-offset="0,4"
                                    data-bs-placement="top" data-bs-custom-class="tooltip-danger"
                                    title="Hapus"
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
                    {{ $attr->links() }}
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div wire:ignore.self class="modal fade" id="basicModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel1">Tambah Attribute Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form wire:submit.prevent="save" id="form_add">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Tipe Input</label>
                                    <select name="type" wire:model="type_id" class="form-control text-capitalize">
                                        <option value="">-- Pilih tipe --</option>
                                        @foreach ($typeList as $t)
                                            <option value="{{ $t['id'] }}">{{ $t['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('type_id')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Tipe Text/Number/File</label>
                                    <select name="input_type" wire:model="input_type" class="form-control text-capitalize">
                                        <option value="">-- Pilih tipe text --</option>
                                        @foreach ($inputTypeList as $tl)
                                            <option value="{{ $tl }}">{{ $tl }}</option>
                                        @endforeach
                                    </select>
                                    @error('input_type')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Label</label>
                                    <input type="text" wire:model="label" class="form-control"
                                        placeholder="Label input">
                                    @error('label')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Name</label>
                                    <input type="text" wire:model="name" class="form-control"
                                        placeholder="Nama input">
                                    @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Template Option</label>
                                    <select name="options" wire:model="options" class="form-select text-capitalize">
                                        <option value="">-- Pilih tipe option --</option>
                                            @foreach ($optionList as $k => $ol)
                                                <option value="{{ $ol }}">{{ $k }}</option>
                                            @endforeach
                                    </select>
                                    @error('options')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Option Manual <small class="text-danger">Ex : ["pilihan satu", "pilihan dua"]</small></label>
                                    <textarea name="options" cols="30" rows="2" wire:model="options" class="form-control"></textarea>
                                    @error('options')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Placeholder</label>
                                    <input type="text" wire:model="placeholder" class="form-control"
                                        placeholder="placeholder">
                                    @error('placeholder')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Urutan form</label>
                                    <input type="number" wire:model="urutan" class="form-control"
                                        placeholder="Urutan">
                                    @error('urutan')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Is Required</label>
                                    <select name="type" wire:model="is_required" class="form-select text-capitalize">
                                        <option value="0">Tidak</option>
                                        <option value="1">Ya</option>
                                    </select>
                                    @error('is_required')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary"><i class="fa-regular fa-floppy-disk me-2"></i>
                                Simpan</button>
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
                        <h5 class="modal-title" id="exampleModalLabel1">Ubah Attribut</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form wire:submit.prevent="update" id="form_update">
                        <div class="modal-body">
                            {{-- <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Surat</label>
                                    <select name="type" wire:model="surat_id" class="form-control">
                                        <option value="">-- Pilih surat --</option>
                                        @foreach ($suratList as $t)
                                            <option value="{{ $t['id'] }}">{{ $t['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('surat_id')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div> --}}
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Tipe Input</label>
                                    <select name="type" wire:model="type_id" class="form-select text-capitalize">
                                        <option value="">-- Pilih tipe --</option>
                                        @foreach ($typeList as $t)
                                            <option value="{{ $t['id'] }}">{{ $t['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('type_id')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Tipe Text/Number/File</label>
                                    <select name="input_type" wire:model="input_type" class="form-select text-capitalize">
                                        <option value="">-- Pilih tipe text --</option>
                                        @foreach ($inputTypeList as $tl)
                                            <option value="{{ $tl }}">{{ $tl }}</option>
                                        @endforeach
                                    </select>
                                    @error('input_type')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Label</label>
                                    <input type="text" wire:model="label" class="form-control"
                                        placeholder="Label input">
                                    @error('label')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Name</label>
                                    <input type="text" wire:model="name" class="form-control"
                                        placeholder="Nama input">
                                    @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Options</label>
                                    <select name="options" wire:model="options" class="form-select text-capitalize">
                                        <option value="">-- Pilih tipe option --</option>
                                        @foreach ($optionList as $k => $ol)
                                            <option value="{{ $ol }}">{{ $k }}</option>
                                        @endforeach
                                    </select>
                                    @error('options')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Option Manual <small class="text-danger">Ex : ["pilihan satu", "pilihan dua"]</small></label>
                                    <textarea name="options" cols="30" rows="2" wire:model="options" class="form-control"></textarea>
                                    @error('options')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Placeholder</label>
                                    <input type="text" wire:model="placeholder" class="form-control"
                                        placeholder="placeholder">
                                    @error('placeholder')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Urutan form</label>
                                    <input type="number" wire:model="urutan" class="form-control"
                                        placeholder="Urutan">
                                    @error('urutan')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Is Required</label>
                                    <select name="type" wire:model="is_required" class="form-select text-capitalize">
                                        <option value="0">Tidak</option>
                                        <option value="1">Ya</option>
                                    </select>
                                    @error('is_required')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-arrow-up-from-bracket me-2"></i>
                                Update</button>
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
        Livewire.emit('resetInput');
        $('#basicModal').modal('show');
    }

    Livewire.on('refresh', () => {
        $('#basicModal').modal('hide');
        $('#basicModal2').modal('hide');
    })

    Livewire.on("finishAttr", (status, message) => {
        alertMessage(status, message)
    })

    Livewire.on('onClickUpdateAttr', (id) => {
        // console.log('up', item);
        Livewire.emit('updateAttr', id);
        $('#basicModal2').modal('show');
    })

    Livewire.on('onClickDelete', async (id) => {
            const response = await alertHapus('Warning !!!', 'Anda yakin ingin menghapus data Attr ini?')
            if(response.isConfirmed == true){
                @this.set('attr_id', id)
                Livewire.emit('delete')
            }
        })
</script>
@endpush
