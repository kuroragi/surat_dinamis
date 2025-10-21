<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title class="text-capitalize">{{ $title }} {{ $web_config['web_name'] ?? 'Kelurahan' }}</title>
@php
    $env = \App\CPU\Helpers::getEnv();
@endphp
@if ($env == 'production')
<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
@endif
<!-- google font -->
<link rel="preconnect" href="https://fonts.googleapis.com/">
<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;display=swap"
	rel="stylesheet">
<script src="https://mozilla.github.io/pdf.js/build/pdf.js"></script>
<!-- plugins css -->
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/vendor/bootstrap/bootstrap.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/vendor/reey-font/stylesheet.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/vendor/font-awesome/css/all.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/vendor/animate/animate.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/vendor/flaticon/css/flaticon_towngov.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/vendor/owl-carousel/owl.carousel.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/vendor/swiper/swiper-bundle.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/vendor/youtube-popup/youtube-popup.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/style.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/custom.css') }}">
<!-- favicons Icons -->
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('/assets/image/favicon.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('/assets/image/favicon.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('/assets/image/favicon.png') }}">
<link rel="manifest" href="{{ asset('/assets/image/favicons/site.html') }}">
<style>
	.kelembagaan ul li a {
		padding: 7px 20px !important;
	}

	.complaint-form {
		max-width: 1080px;
		padding: 30px;
		background: #fff;
		box-shadow: 0 10px 30px 0 rgba(0, 0, 0, 0.2);
		margin-bottom: 30px;
	}

	.complaint-form-box {
		padding-bottom: 0px;
	}

	.select-complaint {
		font-weight: 800;
		font-size: 20px;
		color: #fff;
		background: #198754;
		margin-bottom: 12px;
		padding: 10px 0 10px 15px;
		margin-top: -10px;
	}

	.choose-classification {
		padding: 2px 10px;
		font-size: 14px;
		color: #000;
	}

	.btn-complaint-type {
		width: 100%;
		padding: 0px 15px 0px;
		margin-bottom: 20px;
	}

	.btn-group,
	.btn-group-vertical {
		position: relative;
		display: inline-block;
		vertical-align: middle;
	}

	.btn-group>.btn:first-child:not(:last-child):not(.dropdown-toggle) {
		border-bottom-right-radius: 0;
		border-top-right-radius: 0;
	}

	.btn-complaint-type .btn-default.active {
		background: #198754;
		color: #fff;
		border-color: #198754;
		-webkit-box-shadow: 0 5px 10px rgba(208, 2, 27, 0.15);
		box-shadow: 0 5px 10px rgba(208, 2, 27, 0.15);
	}

	.btn-group>.btn:first-child {
		margin-left: 0;
	}

	.logo-img-main {
		height: 60px;
	}

	.col-lg-4 .footer-widget-logo {
		padding: 30px 40px;
		max-width: 370px;
	}

	@media(max-width: 500px) {
		.main-menu-logo {
			padding: 10px 0 10px 0;
		}

		img.logo-img-main,
		.logo-box img {
			height: 45px;
		}
	}

	@media(max-width: 756px) {
		.main-menu-logo {
			padding: 10px 0 10px 0;
		}

		img.logo-img-main,
		.logo-box img {
			height: 45px;
		}
	}

	@media(max-width: 999px) {
		.main-menu-logo {
			padding: 10px 0 10px 0;
		}

		img.logo-img-main,
		.logo-box img {
			height: 45px;
		}
	}

    .btn-pengumuman{
        position: fixed;
        bottom: 40px;
        left: 30px;
        z-index: 1;
        border-radius: 20px;
        font-weight: 800;
        font-size: 15px;
        padding: 10px;
    }

    .btn-pengumuman i{
        font-size: 18px;
    }

</style>
