<div class="page-wrapper">
    <section class="page-banner" style="background-size: cover;">
        <div class="container">
            <div class="page-breadcrumbs">
                <ul class="list-unstyled">
                    <li><a href="index.html">Beranda</a></li>
                    <li>PPID</li>
                </ul>
            </div>
            <div class="page-banner-title">
                <h3 class="text-capitalize">Pejabat Pengelola Informasi dan Dokumentasi</h3>
            </div>
        </div>
    </section>
    <style>
        .rounded{
            border-radius: 10px !important;
        }
    </style>
    <section class="blog-section">
        <div class="container">
            <div class="blog-box">
                <div class="section-title-box text-center">
                    {{-- <div class="section-tagline text-capitalize">PPID</div> --}}
                    {{-- <h2 class="section-title text-capitalize">Daftar PPID</h2> --}}
                </div>
            </div>

            <div class="row row-gutter-y-155 mt-1">
                @if($listPpid !=null)
                @foreach ($listPpid as $item)
                <div class="col-lg-6 col-xl-4">
                    <div class="blog-card rounded shadow">
                        <div class="blog-card-content p-3 text-capitalize">
                            <h4><a href="{{ route('base.detail-ppid', ['id' => $item->id]) }}">{{ $item->judul }}</a>
                            </h4>
                        </div>
                    </div>
                </div>
                @endforeach
                @endif

            </div>
        </div>
    </section>
</div>
