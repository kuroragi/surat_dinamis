<div class="page-wrapper">
	<section class="page-banner">
		<div class="container">
			<div class="page-breadcrumbs">
				<ul class="list-unstyled">
					<li><a href="index.html">Home</a></li>
					<li>Galeri</li>
				</ul>
			</div>
			<div class="page-banner-title">
				<h3>Galeri</h3>
			</div>
		</div>
	</section>
	<div class="portfolio-section">
		<div class="container">
            <div class="section-title-box text-center my-5">
                <div class="section-tagline text-capitalize"></div>
                <h2 class="section-title text-capitalize">Galeri Kegiatan Kelurahan</h2>
            </div>
            <div class="row row-gutter-30">
                @if($gallery !=null)
                    @foreach ($gallery as $item)
                        <div class="col-lg-4 col-md-4">
                            <div class="portfolio-card">
                                <img src="{{ asset($item->image) }}" class="img-fluid" style="height: 300px; object-fit: cover">
                                <div class="portfolio-card-meta">
                                    <div class="portfolio-card-text"><a href="javascript:">{{ $item->name }}</a></div>
                                    <div class="portfolio-card-title"><a href="javascript:">{{ $item->description }}</a></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
	</div>
</div>
