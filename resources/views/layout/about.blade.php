<section class="about-section">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-6">
                <div class="about-image">
                    <div class="about-image-inner img-one">
                        <img src="{{ asset($web_config['poster1']) }}" onerror="this.src='{{ asset('assets/image/no_img.png') }}'" class="img-fluid" alt="img-2">
                        <div class="sign-text">Kota Bukittinggi</div>
                    </div>
                   
                    <div class="about-image-inner img-two">
                        <img src="{{ asset('/assets/image/shapes/about-3.jpg') }}" class="floated-image" alt="img-3">
                        <img src="{{ asset($web_config['poster2']) }}" onerror="this.src='{{ asset('assets/image/no_img.png') }}'" class="img-fluid" alt="img-4">
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="about-inner">
                    <div class="section-title-box">
                        <div class="section-tagline">Perkenalan Singkat</div>
                        <h2 class="section-title">{{ $web_config['judul_profil'] }}</h2>
                        <p>{{ $web_config['deskripsi_profil'] }}</p>
                    </div>
                    <div class="row">
                        <div class="col-xl-6 col-lg-12 col-md-6">
                            <div class="about-card">
                                <h4 class="about-title"><i class="fa-solid fa-circle-check"></i>Fasilitas Pendidikan
                                </h4>
                                {{-- <ul class="about-text"> --}}
                                    {!! $web_config['pendidikan_profil'] !!}
                                {{-- </ul> --}}
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-12 col-md-6">
                            <div class="about-card">
                                <h4 class="about-title"><i class="fa-solid fa-circle-check"></i>Fasilitas Kesehatan</h4>
                                {{-- <ul class="about-text"> --}}
                                    {!! $web_config['kesehatan_profil'] !!}
                                {{-- </ul> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

