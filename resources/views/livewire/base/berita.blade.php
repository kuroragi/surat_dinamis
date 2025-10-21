
<div class="page-wrapper">
	<section class="page-banner" style="background-size: cover;">
		<div class="container">
			<div class="page-breadcrumbs">
				<ul class="list-unstyled">
					<li><a href="index.html">Beranda</a></li>
					<li>Berita</li>
				</ul>
			</div>
			<div class="page-banner-title">
				<h3 class="text-capitalize">berita</h3>
			</div>
		</div>		
	</section>
    
	<section class="blog-section">
		<div class="container">
        <div class="blog-box">
            <div class="section-title-box text-center">
                <div class="section-tagline text-capitalize">berita</div>
                <h2 class="section-title text-capitalize">Lihat berita Terbaru</h2>
            </div>
        </div>
        
			<div class="row row-gutter-y-155">
                @if($listBerita !=null)
                    @foreach ($listBerita as $item)
                        <div class="col-lg-6 col-xl-4">
                            <div class="blog-card">
                                <div class="blog-card-image">
                                    <img src="{{ asset($item->image) }}" class="img-fluid" style="height: 300px; object-fit: cover">
                                    <a href="{{ route ('base.detail-berita',['id' => $item->id]) }}"></a>
                                </div>
                                <div class="blog-card-date">
                                    <a href="{{ route ('base.detail-berita',['id' => $item->id]) }}">{{ date('d M Y', strtotime($item->created_at)) }}</a>
                                </div>
                                <div class="blog-card-content">
                                    <div class="blog-card-meta">
                                        <span class="author">
                                            by<a href="{{ route ('base.detail-berita',['id' => $item->id]) }}">{{ $item->craated_by }}</a>
                                        </span>
                                    
                                    </div>
                                    <h4><a href="{{ route('base.detail-berita', ['id' => $item->id]) }}">{{ $item->title }}</a></h4>
                                    <p style="height: 100px; overflow: hidden; text-overflow: ellipsis">{{ $item->description }}</p>
                                </div>
                            </div>	
                        </div>
                    @endforeach
                 @endif
				
			</div>
		</div>
	</section>
</div>
