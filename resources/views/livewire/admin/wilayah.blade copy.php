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
            @if ($wilayah)
            {{-- <embed src="{{ asset($wilayah) }}" height="500px" width="500px" type="application/pdf" /> --}}
            <div class="row">
              <div class="mb-3">
                <button id="prev" class="btn btn-sm btn-primary">Sebelumnya</button>
                <button id="next" class="btn btn-sm btn-primary">Berikutnya</button>
                &nbsp; &nbsp;
                <span>Halaman : <span id="page_num"></span> / <span id="page_count"></span></span>
              </div>

              <canvas id="the-canvas"></canvas>
            </div>
            @endif
          </div>
        </div>
        <div class="button-wrapper d-flex justify-content-end mt-4">
          <label for="upload2" class="btn btn-primary me-2 mb-4" data-bs-toggle="tooltip" data-bs-placement="left"
            data-bs-html="true" title="<span>Ganti data</span>" tabindex="0">
            <span class="d-none d-sm-block">Upload administrasi wilayah</span>
            <i class="bx bx-upload d-block d-sm-none"></i>
            <input type="file" id="upload2" wire:model="newWilayah" class="account-file-input" hidden=""
              accept="application/pdf">
          </label>
          @if ($newWilayah)
          <form wire:submit.prevent="changeLogo" style="display: contents">
            <button type="submit" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-html="true"
              title="Simpan data" class="btn btn-primary mb-4"><i class="fa-solid fa-floppy-disk fa-beat me-2"
                style="color: #fff !important;"></i>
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
    // If absolute URL from the remote server is provided, configure the CORS
    // header on that server.
    var url = '{{ asset($wilayah) }}';

    // Loaded via <script> tag, create shortcut to access PDF.js exports.
    var pdfjsLib = window['pdfjs-dist/build/pdf'];

    // The workerSrc property shall be specified.
    pdfjsLib.GlobalWorkerOptions.workerSrc = '//mozilla.github.io/pdf.js/build/pdf.worker.js';

    var pdfDoc = null,
        pageNum = 1,
        pageRendering = false,
        pageNumPending = null,
        scale = 0.8,
        canvas = document.getElementById('the-canvas'),
        ctx = canvas.getContext('2d');

    /**
     * Get page info from document, resize canvas accordingly, and render page.
     * @param num Page number.
     */
    function renderPage(num) {
      pageRendering = true;
      // Using promise to fetch the page
      pdfDoc.getPage(num).then(function(page) {
        var viewport = page.getViewport({scale: scale});
        canvas.height = viewport.height;
        canvas.width = viewport.width;

        // Render PDF page into canvas context
        var renderContext = {
          canvasContext: ctx,
          viewport: viewport
        };
        var renderTask = page.render(renderContext);

        // Wait for rendering to finish
        renderTask.promise.then(function() {
          pageRendering = false;
          if (pageNumPending !== null) {
            // New page rendering is pending
            renderPage(pageNumPending);
            pageNumPending = null;
          }
        });
      });

      // Update page counters
      document.getElementById('page_num').textContent = num;
    }

    /**
     * If another page rendering in progress, waits until the rendering is
     * finised. Otherwise, executes rendering immediately.
     */
    function queueRenderPage(num) {
      if (pageRendering) {
        pageNumPending = num;
      } else {
        renderPage(num);
      }
    }

    /**
     * Displays previous page.
     */
    function onPrevPage() {
      if (pageNum <= 1) {
        return;
      }
      pageNum--;
      queueRenderPage(pageNum);
    }
    document.getElementById('prev').addEventListener('click', onPrevPage);

    /**
     * Displays next page.
     */
    function onNextPage() {
      if (pageNum >= pdfDoc.numPages) {
        return;
      }
      pageNum++;
      queueRenderPage(pageNum);
    }
    document.getElementById('next').addEventListener('click', onNextPage);

    /**
     * Asynchronously downloads PDF.
     */
    pdfjsLib.getDocument(url).promise.then(function(pdfDoc_) {
      pdfDoc = pdfDoc_;
      document.getElementById('page_count').textContent = pdfDoc.numPages;

      // Initial/first page rendering
      renderPage(pageNum);
    });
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
