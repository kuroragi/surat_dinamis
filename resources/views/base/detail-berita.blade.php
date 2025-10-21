@extends('layouts.appFrontEnd')
@section('content')
<div>
<div class="page-wrapper">
	<section class="page-banner">
		<div class="container">
			<div class="page-breadcrumbs">
				<ul class="list-unstyled">
					<li><a href="index.html">Home</a></li>
					<li>Detail Berita</li>
				</ul>
			</div>
			<div class="page-banner-title">
				<h3>Detail Berita</h3>
			</div>
		</div>			
	</section>
	<section class="news-details-section">
		<div class="container">
			<div class="row">
		
				<div class="col-lg-8">
					<div class="news-details-box-image">
						<div class="news-details-box-image-inner">
							<img src="{{ asset($listdetailBerita['image'] )}}" onerror="this.src='{{ asset('assets/image/no_img.png') }}'" class="img-fluid" alt="img-193">
							<a href="#" class="news-details-box-date">{{ date('d M Y', strtotime($listdetailBerita['created_at']))}}</a>
						</div>
					</div>
					<div class="news-details-meta-box">
						<div class="news-details-meta-box-inner">
							<span class="author">
						 by<a href="#">{{ $listdetailBerita['created_by'] }}</a>
							</span>
						</div>
					</div>
					<div class="news-details-content-box">
						<h4>{{ $listdetailBerita['title']}}</h4>
                        <p style="text-align: justify;">{{ $listdetailBerita['description'] }}</p>
					</div>
					<div class="news-details-share-box">
						<div class="news-details-inner">
							<div class="news-details-list">
								<div class="news-details-list-title">
									<h4>Tags</h4>
								</div>
								<div class="news-details-list-button">
									<a href="#" class="btn btn-primary">Berita</a>
									<a href="#" class="btn btn-primary">Kelurahan</a>
								</div>
							</div>
							
						</div>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="sidebar">
						<div class="sidebar-widget sidebar-widget-recent-post">
							<h4>Recent Posts</h4>
								@foreach($listBerita as $item)
                                <div class="sidebar-recent-post">
                                    <div class="sidebar-recent-post-img">
                                        <img src="{{ asset($item->image) }}" onerror="this.src='{{ asset('assets/image/no_img.png') }}'" style="height: 100px; width: 100px; object-fit: cover">
                                    </div>
                                    <div class="sidebar-recent-post-content">
                                        <div class="sidebar-meta">
                                            <div class="sidebar-meta-item">
                                                <div class="sidebar-meta-icon">
                                                    <span class="author">
                                                        by<a href="{{ route('base.detail-berita', ['id' => $item->id]) }}">{{ $item->created_by }}</a>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="sidebar-post-title">
                                                <h5><a href="#">{{$item->title}}</a></h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
								@endforeach
                            </div>
						<div class="sidebar-widget sidebar-widget-recent-category">
							<div class="sidebar-widget-recent-category-box">
								<h4 class="section-title text-left">Categories</h4>
								<ul class="list-unstyled">
									<li><a href="#">Berita<i class="fa-solid fa-chevron-right"></i></a></li>
									<li><a href="#">Pengumuman<i class="fa-solid fa-chevron-right"></i></a></li>
									<li><a href="#">Artikel <i class="fa-solid fa-chevron-right"></i></a></li>
								</ul>
							</div>
						</div>
						<div class="sidebar-widget sidebar-widget-tag">
							<h4>Tags</h4>
							<div class="sidebar-widget-tag-inner">
								<a href="#">Berita</a>
								<a href="#">Kelurahan</a>
								<a href="#">Artikel</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>
</div>

@endsection