<div class="mobile-nav-wrapper">
    <div class="mobile-nav-overlay mobile-nav-toggler"></div><!-- mobile-nav-overlay -->
    <div class="mobile-nav-content">
        <a href="#" class="mobile-nav-close mobile-nav-toggler">
            <span></span>
            <span></span>
        </a><!-- mobile-nav-close -->
        <div class="logo-box">
            <a href="{{ config('app.url') }}"><img  src="{{ asset($web_config['web_logo']) }}" height="60px"
                onerror="this.src='{{ asset('assets/image/bukit.png') }}'"
                    height="40" alt="26"></a>
        </div><!-- logo-box -->
        <div class="mobile-nav-container"></div><!-- mobile-nav-container -->
        {{-- <ul class="mobile-nav-contact list-unstyled">
            <li>
                <i class="fa-solid fa-phone"></i>
                <a href="tel:081363984579">081363984579</a>
            </li><!-- li -->
            <li>
                <i class="fa-solid fa-envelope"></i>
                <a href="mailto:boyindartobgt@gmail.com">boyindartobgt@gmail.com</a>
            </li><!-- li -->
            <li>
                <i class="fa-solid fa-map-marker-alt"></i>
                Jl. Sijolang Dt. P. Basa I, Bukittinggi
                Bukittinggi, Sumatera Barat
                ID 26111
            </li><!-- li -->
        </ul><!-- mobile-nav-contact --> --}}
        {{-- <ul class="mobile-nav-social list-unstyled">
            <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
            <li><a href="#"><i class="fa-brands fa-facebook"></i></a></li>
            <li><a href="#"><i class="fa-brands fa-pinterest-p"></i></a></li>
            <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
        </ul><!-- mobile-nav-social --> --}}
    </div><!-- mobile-nav-content -->
</div>
<!--mobile-nav-wrapper-->
