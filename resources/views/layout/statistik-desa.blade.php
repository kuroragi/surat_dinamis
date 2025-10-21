<section class="department-section">
    <div class="container">
        <div class="department-section-inner">
            <div class="row row-gutter-y-40">
                <div class="col-xl-2 col-lg-4 col-md-6">
                    <div class="department-card">
                        <div class="department-card-icon">
                            <a href="{{ route('base.data-wilayah-adm') }}"><i class="fa-solid fa-map"></i></a>
                        </div><!-- department-card-icon -->
                        <div class="department-card-content">
                            <h5><a href="{{ route('base.data-wilayah-adm') }}">Data Wilayah</a></h5>
                        </div><!-- department-card-content -->
                    </div>
                    <!--department-card-->
                </div>
                <!--col-xl-2 col-lg-4 col-md-6-->
                <div class="col-xl-2 col-lg-4 col-md-6">
                    <div class="department-card">
                        <div class="department-card-icon">
                            <a href="{{ route('base.data-penduduk') }}"><i class="fa-solid fa-people-roof"></i></i></a>
                        </div><!-- department-card-icon -->
                        <div class="department-card-content">
                            <h5><a href="{{ route('base.data-penduduk') }}">Data Penduduk</a></h5>
                        </div><!-- department-card-content -->
                    </div>
                    <!--department-card-->
                </div>
                <!--col-xl-2 col-lg-4 col-md-6-->
                <div class="col-xl-2 col-lg-4 col-md-6">
                    <div class="department-card">
                        <div class="department-card-icon">
                            <a href="{{ route('base.data-agama') }}"><i class="fa-solid fa-mosque"></i></a>
                        </div><!-- department-card-icon -->
                        <div class="department-card-content">
                            <h5><a href="{{ route('base.data-agama') }}">Data Agama</a></h5>
                        </div><!-- department-card-content -->
                    </div>
                    <!--department-card-->
                </div>
                <!--col-xl-2 col-lg-4 col-md-6-->
                <div class="col-xl-2 col-lg-4 col-md-6">
                    <div class="department-card">
                        <div class="department-card-icon">
                            <a href="{{ route('base.data-jk') }}"><i class="fa-solid fa-venus-mars"></i></i></a>
                        </div><!-- department-card-icon -->
                        <div class="department-card-content">
                            <h5><a href="{{ route('base.data-jk') }}">Jenis Kelamin</a></h5>
                        </div><!-- department-card-content -->
                    </div>
                    <!--department-card-->
                </div>
                <!--col-xl-2 col-lg-4 col-md-6-->
                <div class="col-xl-2 col-lg-4 col-md-6">
                    <div class="department-card">
                        <div class="department-card-icon">
                            <a href="{{ route('base.struktur-pemerintah') }}"><i class="flaticon-parthenon"></i></a>
                        </div><!-- department-card-icon -->
                        <div class="department-card-content">
                            <h5><a href="{{ route('base.struktur-pemerintah') }}">Struktur Pemerintahan</a></h5>
                        </div><!-- department-card-content -->
                    </div>
                    <!--department-card-->
                </div>
                <!--col-xl-2 col-lg-4 col-md-6-->
                @php($layanan = \App\CPU\Helpers::get_settings('layanan'))
                @if ($layanan && $layanan['value'] == 1)
                <div class="col-xl-2 col-lg-4 col-md-6">
                    <div class="department-card">
                        <div class="department-card-icon">
                            <a href="{{route('layanan')}}"><i class="fas fa-user-nurse"></i></a>
                            {{-- <a href="{{ route('base.data-pekerja') }}"><i class="flaticon-suitcase"></i></a> --}}
                        </div><!-- department-card-icon -->
                        <div class="department-card-content">
                            <h5><a href="{{route('layanan')}}">Layanan</a></h5>
                            {{-- <h5><a href="{{ route('base.data-pekerja') }}">Data Pekerjaan</a></h5> --}}
                        </div><!-- department-card-content -->
                    </div>
                    <!--department-card-->
                </div>
                @endif
                <!--col-xl-2 col-lg-4 col-md-6-->
            </div><!-- row -->
        </div>
        <!--department-section-inner-->
    </div><!-- container -->
</section>
