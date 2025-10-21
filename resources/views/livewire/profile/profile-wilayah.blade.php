<div>
    <div class="page-wrapper">
        <section class="page-banner">
            <div class="container">
                <div class="page-breadcrumbs">
                    <ul class="list-unstyled">
                        <li><a href="index.html">Home</a></li>
                        <li>Profil Kelurahan</li>
                    </ul><!-- list-unstyled -->
                </div><!-- page-breadcrumbs -->
                <div class="page-banner-title">
                    <h3>Profil Wilayah Kelurahan</h3>
                </div><!-- page-banner-title -->
            </div><!-- container -->
        </section>
        <!--page-banner-->
        <section class="about-one-section">

            <div class="container">
                <div class="row row-gutter-y-40">
                    <div class="col-lg-12 col-xl-6">
                        <div class="about-one-inner">
                            <div class="section-tagline">
                                Profil Kelurahan
                            </div><!-- section-tagline -->

                            <h2 class="section-title">{{ $name['value'] }}</h2>
                            {!! $description['value'] !!}

                        </div><!-- about-one-inner -->
                    </div>
                    <!--col-lg-6-->
                    <div class="col-lg-12 col-xl-6">
                        <div class="about-one-image">
                            <img src="{{ asset('/assets/image/shapes/shape-1.png') }}" class="floated-image-one"
                                alt="img-58">
                            <!-- <img src="{{ asset('/assets/image/about-1.jpg') }}" class="img-fluid" alt="img-59" > -->
                            <img src="{{ asset($image['value']) }}"
                                onerror="this.src='{{ asset('assets/image/no_img.png') }}'" class="img-fluid"
                                alt="img-4" width="400" height="337" object-fit="none">
                            <!-- <img src="{{ asset('/assets/image/gallery/about-7.jpg') }}" alt="img-59" class="img-fluid"> -->
                        </div>
                        <!--about-one-image-->
                    </div>
                    <!--col-lg-6-->
                </div><!-- row -->
            </div><!-- container -->

        </section>
        <!--about-one-section-->

        <section class="cta-one">
            <div class="cta-one-inner">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="cta-one-content text-center">
                                <h2 class="section-title text-white">Download Aplikasi Sistem Bukittinggi Hebat</h2>
                                <a href="https://play.google.com/store/search?q=sistem%20bukittinggi%20hebat&c=apps&hl=id"
                                    class="btn btn-primary">Download Aplikasi</a>
                            </div><!-- cta-one-content -->
                        </div><!-- col-lg-12 -->
                    </div><!-- row -->
                </div><!-- container -->
            </div>
            <!--cta-one-inner-->
        </section>
        <!--cta-one-->
    </div>
    <!--page-wrapper-->
</div>
