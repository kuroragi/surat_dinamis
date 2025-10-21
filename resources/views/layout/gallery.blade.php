<section class="portfolio-section">
    <div class="section-title-box text-center">
        <div class="section-tagline">Gallery</div>
        <h2 class="section-title">Dokumentasi Kegiatan</h2>
    </div><!-- section-title-box -->
    <div class="portfolio-content conatainer-fluid">
        <div class="portfolio-carousel owl-carousel owl-theme">
            @if($listKegiatan !=null)
                @foreach($listKegiatan as $item)
                    <div class="item">
                        <div class="portfolio-card">
                            <img src="{{ asset($item->image) }}" onerror="this.src='{{ asset('assets/image/no_img.png') }}'" class="img-fluid" style="height: 350px; object-fit: cover"  >
                            <div class="portfolio-card-meta">
                                <div class="portfolio-card-text"><a href="javascript:" class="text-capitalize">{{ $item->created_by }}</a></div>
                                <div class="portfolio-card-title"><a href="javascript:" class="text-capitalize">{{ $item->name }}</a></div>
                            </div><!-- portfolio-card-meta -->
                        </div><!--portfolio-card-->
                    </div><!-- item -->
                @endforeach
            @endif
        </div><!--portfolio-carousel-->
    </div><!--portfolio-content-->
            
            
            
</section><!--portfolio-section-->
