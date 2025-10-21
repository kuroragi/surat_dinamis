@extends('layouts.appFrontEnd')
@section('content')
<div>
<div class="page-wrapper">
	<section class="page-banner">
		<div class="container">
			<div class="page-breadcrumbs">
				<ul class="list-unstyled">
					<li><a href="index.html">Home</a></li>
					<li>Publikasi</li>
				</ul>
			</div>
			<div class="page-banner-title">
				<h3>Buku Profil Kelurahan</h3>
			</div>
		</div>
	</section>
	<section class="news-details-section mt-2 pt-2">
		<div class="container">
			<div class="row">

				<div class="col-lg-12">
                    <div class="news-details-meta-box">
						<div class="news-details-meta-box-inner">
							<span class="author">
                        by<a href="#">Admin</a>
							</span>
						</div>
					</div>
					<div class="news-details-content-box">
						<h4>Buku Profil Kelurahan</h4>
                        <p style="text-align: justify;">Profil kelurahan merupakan gambaran menyeluruh tentang karakter kelurahan yang meliputi data dasar keluarga, potensi sumber daya alam, sumber daya manusia, kelembagaan, prasarana dan sarana serta perkembangan kemajuan dan permasalahan yang dihadapi kelurahan.</p>
					</div>
					<div class="news-details-box-image">
						<div class="news-details-box-image-inner">
							{{-- <img src="/img.png" onerror="this.src='{{ asset('assets/image/no_img.png') }}'" class="img-fluid" alt="img-193"> --}}
                            <iframe src="{{ asset($buku['value']) }}" frameborder="0" width="100%" height="800px"></iframe>
							<a href="#" class="news-details-box-date">{{ date('d M Y', strtotime($buku['created_at']))}}</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>
</div>

@endsection
