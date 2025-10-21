<div>
<div class="page-wrapper">
	<section class="page-banner">
		<div class="container">
			<div class="page-breadcrumbs">
				<ul class="list-unstyled">
					<li><a href="index.html">Home</a></li>
					<li>Visi Misi</li>
				</ul><!-- list-unstyled -->
			</div><!--page-breadcrumbs-->
			<div class="page-banner-title">
				<h3>Visi Misi</h3>
			</div><!--page-banner-title-->
		</div><!-- container -->			
	</section><!--page-banner-->
	<section class="mayor-section">
		<div class="container">
			<div class="row">
				<div class="col-lg-6">
					<div class="mayor-box">
						<div class="section-title-box">
							<div class="section-tagline">Visi Misi Kelurahan</div><!-- section-tagline -->
							<h2 class="section-title">Visi & Misi</h2><div class="service-details-box-inner">
                                <div class="row g-0">
                                    <div class="service-details-box">
                                        <div class="service-details-icon">
                                            <a href="service-details.html"><i class="flaticon-team"></i></a>
                                        </div><!-- service-details-icon -->
                                        <div class="service-details-content">
                                            <h4><a href="service-details.html">Visi</a></h4>
                                            {!! $visi['value'] !!}
                                        </div><!-- service-details-content -->
                                    </div><!-- service-details-box -->
                                    
                                </div><!-- row g-0 -->
                            </div><!-- service-details-box-inner -->	
						</div><!--section-title-box-->
						<div class="mayor-icon-box">
							<h4 class="mayor-icon-title">Misi</h4>
						</div><!--mayor-icon-box-->
						<ul class="list-unstyled list-style-one">
							<li>
								<!-- <i class="fa-solid fa-circle-check"></i> -->
                                {!! $misi['value'] !!}
							</li><!-- li -->
						</ul><!-- ul -->
					</div><!--mayor-box-->
				</div><!-- col-lg-6 -->
				<div class="col-lg-6">
					<div class="mayor-img">
						<img src="{{ asset('/assets/image/shapes/shape-1.png') }}" class="floated-image-one" alt="img-137">
						<img src="{{ asset($image['value']) }}" onerror="this.src='{{ asset('assets/image/no_img.png') }}'" alt="img-138" width="600" height="437" object-fit="none"> 
					
					</div><!--mayor-img-->
				</div><!--col-lg-6"-->
			</div><!-- row -->
		</div><!-- container -->
	</section><!--mayor-section-->
	{{-- <section class="client-section client-one">
		<h5 class="client-text">Our partners & suppoters</h5>
		<div class="container">
			<div class="client-carousel owl-carousel owl-theme">
				<div class="item">
					<img src="assets/image/shapes/client-1.png" class="img-fluid" alt="img-139">
				</div><!--item-->
				<div class="item">
					<img src="assets/image/shapes/client-1.png" class="img-fluid" alt="img-140">
				</div><!--item-->
				<div class="item">
					<img src="assets/image/shapes/client-1.png" class="img-fluid" alt="img-141">
				</div><!--item-->
				<div class="item">
					<img src="assets/image/shapes/client-1.png" class="img-fluid" alt="img-142">
				</div><!--item-->
			</div><!--client-carousel owl-carousel owl-theme-->
		</div><!--container-->
	</section><!--client-section-->	 --}}
</div><!--page-wrapper-->	
</div>
