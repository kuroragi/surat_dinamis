<div>
    <style>
        #the-canvas {
            border: 1px solid black;
            direction: ltr;
        }

    </style>
    <div class="card">
        <h5 class="card-header text-center">Data Wilayah Adminstrasi Kelurahan</h5>
        <div class="card-body">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-6 d-flex justify-content-center">
                        @if($newWilayah)
                            <span class="badge bg-success">{{ $newWilayah }}</span>
                        @else
                            @if ($wilayah)
                            <embed src="{{ asset($wilayah) }}" height="500px" width="500px" type="application/pdf" />
                            {{-- <div class="row">
                                <div class="mb-3">
                                    <button id="prev" class="btn btn-sm btn-primary">Sebelumnya</button>
                                    <button id="next" class="btn btn-sm btn-primary">Berikutnya</button>
                                    &nbsp; &nbsp;
                                    <span>Halaman : <span id="page_num"></span> / <span id="page_count"></span></span>
                                </div>

                                <canvas id="the-canvas"></canvas>
                            </div> --}}
                            @endif
                        @endif
                    </div>
                </div>
                <div class="button-wrapper d-flex justify-content-end mt-4">
                    <label for="upload2" class="btn btn-primary me-2 mb-4" data-bs-toggle="tooltip"
                        data-bs-placement="left" data-bs-html="true" title="<span>Ganti data</span>" tabindex="0">
                        <span class="d-none d-sm-block">Upload administrasi wilayah</span>
                        <i class="bx bx-upload d-block d-sm-none"></i>
                        <input type="file" id="upload2" wire:model="newWilayah" class="account-file-input" hidden=""
                            accept="application/pdf">
                    </label>
                    @if ($newWilayah)
                    <form wire:submit.prevent="changeLogo" style="display: contents">
                        <button type="submit" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-html="true"
                            title="Simpan data" class="btn btn-primary mb-4"><i
                                class="fa-solid fa-floppy-disk fa-beat me-2" style="color: #fff !important;"></i>
                            Simpan</button>
                    </form>
                    @endif

                    <p class="text-muted mb-0">Tipe yang diperbolehkan PDF.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
    $(document).ready(function(){
    // var myState = {
    //     pdf : null,
    //     currenntPage: 1,
    //     zoom: 1
    // }

    // pdfjsLib.getDocument(`{{ asset('storage/wilayah/2024-08-30-66d1398184f70.pdf') }}`).then(pdf => {
    //     myState.pdf = pdf
    //     render()
    // })

    // function render(){
    //     myState.pdf.getPage(myState.currentPage).then([age => {
    //         var canvas =  document.getElementById('the-canvas')
    //         var ctx = canvas.getContext("2d")
    //         var viewport = page.getViewport(myState.zoom)

    //         canvas.width = viewport.width;
    //         canvas.height = viewport.height;

    //         page.render({
    //             canvasContext : ctx,
    //             viewport:viewport
    //         });
    //     }])
    // }
  })
  Livewire.on("finishConfig", (status, message) => {
      alertMessage(status, message)
      console.log('called')
  })
  Livewire.on('onClickRefresh', async (val) => {
    @this.set('wilayah', val)
    Livewire.emit('refreshRoles')
  })
</script>
@endpush
