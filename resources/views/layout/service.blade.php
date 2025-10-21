<section class="service-one-section">
    <div class="container">
        <div class="section-title-box text-center">
            <div class="section-tagline">Layanan</div>
            <h2 class="section-title">Layanan Kelurahan</h2>
        </div><!-- section-title-box -->
        <div class="row row-gutter-30">
            @if($listLayanan !=null)
            @foreach($listLayanan as $item)
            <div class="col-lg-6 col-xl-4">
                <div class="service-one-card" data-bs-toggle="modal" data-bs-target="#serviceModal{{ $item->id }}">
                    <div class="service-one-icon">
                        <a href="javascript:"><i class="flaticon-education"></i></a>
                    </div><!-- service-one-icon -->
                    <div class="service-one-card-content">
                        <h4><a href="javascript:">{{ $item->name}}</a></h4>
                        <p style="text-align: justify;">{{ $item->description }}</p>
                    </div><!-- service-one-card-content -->
                </div>
                <!--service-one-card-->
            </div>
            <!--col-lg-6 col-xl-4-->
            <div class="modal fade" id="serviceModal{{ $item->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title text-capitalize" id="exampleModalLabel">{{ $item->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            {!! $item->detail !!}
                        </div>
                        {{-- <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary">Save changes</button>
                        </div> --}}
                    </div>
                </div>
            </div>
            @endforeach
            @endif

            <!-- Modal -->
        </div><!-- row -->
    </div><!-- container -->
</section>
