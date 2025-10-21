<div>
    <div class="page-wrapper">
        <section class="page-banner">
            <div class="container">
                <div class="page-breadcrumbs">
                    <ul class="list-unstyled">
                        <li><a href="index.html">Home</a></li>
                        <li>Sejarah</li>
                    </ul><!-- list-unstyled -->
                </div><!-- page-breadcrumbs -->
                <div class="page-banner-title">
                    <h3>Sejarah</h3>
                </div><!-- page-banner-title -->
            </div><!-- container -->			
        </section><!--page-banner-->
        <section class="about-two-section about-two">
            <div class="container">
                <div class="row justify-content-between row-gutter-y-60">
                    <div class="col-lg-12 col-xl-6 col-xxl-6">
                        <div class="about-two-image">
                            <div class="about-two-image-inner img-one">
                                <img src="{{ isset($image) ? asset($image['value']) : null }}" onerror="this.src='{{ asset('assets/image/no_img.png') }}'" alt="img-74" width="300" height="437" object-fit="none">
                                <!-- <img src="{{ isset($image) ? asset($image['value']) : null  }}" class="floated-image" alt="img-75" width="300" height="400" object-fit="none"> -->
                                <div class="sign-text">Bukittinggi</div>
                            </div><!-- about-two-image-inner -->
                            <div class="about-two-image-inner img-two">
                                <img src="{{ asset('/assets/image/shapes/shape-1.png') }}" alt="img-76" class="mayor-image">
                                <img src="{{ isset($image) ? asset($image['value']) : null }}" onerror="this.src='{{ asset('assets/image/no_img.png') }}'" alt="img-77" width="300" height="337" object-fit="none">
                            </div><!-- about-two-image-inner img-two -->
                            <div class="about-two-service-video">
                                <!-- <a href="https://www.youtube.com/watch?v=rzfmZC3kg3M" class="video-popup"> -->
                                    <!-- <i class="fa fa-play"></i> -->
                                </a><!-- video-popup -->
                            </div><!-- about-two-service-video -->
                        </div><!--about-two-image-->
                    </div><!-- col-lg-12 col-xl-6 col-xxl-6 -->
                    <div class="col-lg-12 col-xl-6 col-xxl-6">
                        <div class="about-two-inner">
                            <div class="section-tagline">Sejarah Kelurahan</div><!-- section-tagline -->
                                <h2 class="section-title">{{ $name['value'] }}</h2><!-- section-title -->
                            
                            <div class="about-two-text">
                                <div class="about-two-text-inner-one">
                                {!! $description['value'] !!}
                                </div><!-- about-two-text-inner-one -->
                            </div><!--about-two-text-->
                            
                        </div><!--about-two-inner-->
                    </div><!-- col-lg-12 col-xl-6 col-xxl-6 -->
                </div><!-- row -->
            </div><!-- container -->
        </section><!--about-two-section-->	
    </div>
</div>
