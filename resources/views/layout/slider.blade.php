<section class="main-slider">
    <div class="main-slider-swiper owl-carousel owl-theme">
        @foreach ($web_config['web_slider'] as $w)
            <div class="item">
                <div class="item-slider-bg" style="background-image: url({{ asset($w) }})"></div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="slider-content">
                                <div class="slider-tagline">Kelurahan</div>
                                <h1 class="section-title text-capitalize">{{ $web_config['web_name'] ?? 'Kelurahan di
                                    Bukittinggi' }}</h1>
                            </div><!-- slider-content -->
                        </div><!-- col-md-12 -->
                    </div><!-- row -->
                </div><!-- container -->
            </div>
        @endforeach
    </div><!-- main-slider-swiper -->
</section>
<!--main-slider-->