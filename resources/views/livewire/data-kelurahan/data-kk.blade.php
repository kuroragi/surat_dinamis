<div>
    <div class="page-wrapper">
        <section class="page-banner">
            <div class="container">
                <div class="page-breadcrumbs">
                    <ul class="list-unstyled">
                        <li><a href="index.html">Home</a></li>
                        <li>Data Sarana Pendidikan</li>
                    </ul>
                </div>
                <div class="page-banner-title">
                    <h3>Data Sarana Pendidikan</h3>
                </div>
            </div>
        </section>
        <section class="about-one-section">
            <div class="container">
                <div class="row row-gutter-y-40">
                    <div class="col-lg-12 col-xl-12">
                        <div class="about-one-inner">
                            @if ($kependudukan['value'])
                            <iframe src="{{ asset($kependudukan['value']) }}" align="top" height="620" width="100%"
                                frameborder="0" scrolling="auto"></iframe>
                            {{-- <div class="row">
                                <div class="mb-3 d-flex justify-content-end">
                                    <a href="{{ asset($kependudukan['value']) }}" target="_blank"
                                        class="btn btn-primary me-2">Download</a>
                                    <button id="prev" class="btn btn-sm btn-primary me-2">Sebelumnya</button>
                                    <button id="next" class="btn btn-sm btn-primary">Berikutnya</button>
                                    &nbsp; &nbsp;
                                    <span>Halaman : <span id="page_num"></span> / <span id="page_count"></span></span>
                                </div>
                                <div class="canvas text-center">
                                    <canvas id="the-canvas" class="mx-auto"></canvas>
                                </div>
                            </div> --}}
                            @else
                            <h1>Tidak ada data</h1>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@push('scripts')
<script>
    $(document).ready(function () {
        // If absolute URL from the remote server is provided, configure the CORS
        // header on that server.
        var url = '{{ asset($kependudukan['value']) }}';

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
            pdfDoc.getPage(num).then(function (page) {
                var viewport = page.getViewport({ scale: scale });
                canvas.height = viewport.height;
                canvas.width = viewport.width;

                // Render PDF page into canvas context
                var renderContext = {
                    canvasContext: ctx,
                    viewport: viewport
                };
                var renderTask = page.render(renderContext);

                // Wait for rendering to finish
                renderTask.promise.then(function () {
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
        pdfjsLib.getDocument(url).promise.then(function (pdfDoc_) {
            pdfDoc = pdfDoc_;
            document.getElementById('page_count').textContent = pdfDoc.numPages;

            // Initial/first page rendering
            renderPage(pageNum);
        });
    })
</script>
@endpush
