<section class="footer">
    <div class="footer-inner" style="padding-bottom: 30px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="footer-widget-logo">
                        <a href="index.html"><img src="{{ asset($web_config['web_footer']) }}" onerror="this.src='{{ asset('assets/image/bukit.png') }}'" class="img-fluid"
                                alt="img-25"></a>
                    </div><!-- footer-widget-logo -->
                    <div class="footer-widget-text">
                        <p>
                            {{ $web_config['web_text_footer'] }}
                        </p>
                    </div><!-- footer-widget-text -->
                    <div class="footer-widget-socials">
                        <a href="javascript:"><i class="fa-brands fa-twitter"></i></a>
                        <a href="javascript:"><i class="fa-brands fa-facebook"></i></a>
                        <a href="javascript:"><i class="fa-brands fa-pinterest-p"></i></a>
                        <a href="javascript:"><i class="fa-brands fa-instagram"></i></a>
                    </div><!-- footer-widget-socials -->
                </div>
                <!--col-lg-4-->
                <div class="col-lg-3">
                    <div class="footer-widget">
                        <div class="footer-widget-explore">
                            <h4 class="footer-widget-title">Layanan</h4>
                            <ul class="list-unstyled">
                                @foreach ($web_config['web_service'] as $w)
                                <li><a href="javascript:" class="text-capitalize">{{ $w['name'] }}</a></li>
                                @endforeach
                            </ul><!-- list-unstyled -->
                        </div><!-- footer-widget-explore -->
                    </div>
                    <!--footer-widget-->
                </div>
                <div class="col-lg-5">
                    <div class="footer-widget">
                        <div class="footer-widget-contact">
                            <h4 class="footer-widget-title">Contact</h4>
                            {{-- <div class="d-flex align-items-center justify-content-evenly">
                                <p class="mb-2">
                                    Kelurahan : {{ $web_config['web_name'] }}<br>
                                    Alamat : {{ $web_config['web_address'] }}<br>
                                    Telepon : {{ $web_config['web_phone'] }}<br>
                                    Email : {{ $web_config['web_email'] }}
                                </p>
                            </div> --}}
                        </div><!-- footer-widget-contact -->
                        <div class="footer-widget-contact-list">
                            <i class="fa-solid fa-location-dot"></i>
                            <div class="footer-widget-contact-item">
                                <a href="javascript:">{{ $web_config['web_address'] }}</a><br>
                            </div>
                        </div>
                        <div class="footer-widget-contact-list">
                            <i class="fa-solid fa-envelope"></i>
                            <div class="footer-widget-contact-item">
                                <a href="mailto:{{ $web_config['web_email'] }}">{{ $web_config['web_email'] }}</a><br>
                            </div>
                        </div>
                        <div class="footer-widget-contact-list">
                            <i class="fa-solid fa-phone"></i>
                            <div class="footer-widget-contact-item">
                                <a href="tel:{{ $web_config['web_phone'] }}">{{ $web_config['web_phone'] }}</a><br>
                            </div><!-- footer-widget-contact-item -->
                        </div><!-- footer-widget-contact-list -->
                    </div>
                    <!--footer-widget-->
                </div>
                <!--col-lg-3-->
            </div><!-- row -->
        </div><!-- container -->
    </div>
    <!--footer-inner-->
    <div class="bottom-footer">
        <div class="conatiner">
            <p>© Copyright {{ \Carbon\Carbon::now()->format('Y') }} by DISKOMINFO Kota Bukittinggi</p>
        </div><!-- container -->
    </div>
    <!--bottom-footer-->
</section>
<!--footer-->