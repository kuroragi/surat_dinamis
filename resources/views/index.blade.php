<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from webdevcode.com/html/towngov1/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 08 May 2023 02:31:36 GMT -->
@include('layout.head')
<body>
@include('layout.pre-loader')
@include('layout.header')
<div class="page-wrapper">
	@include('layout.slider')
	@include('layout.statistik-desa')<!--department-section-->
	@include('layout.about')
	@include('layout.service')
	@include('layout.berita')
	{{-- @include('layout.mayor') --}}
	@include('layout.gallery')
	{{-- @include('layout.partnert') --}}
	{{-- @include('layout.testimonial') --}}
	{{-- @include('layout.event') --}}
	@include('layout.banner-iklan')
</div><!--page-wrapper-->
@include('layout.footer')
@include('layout.mobile-nav')
@include('layout.search-popup')
<a href="#" class="scroll-to-top scroll-to-target" data-target="html"><i class="fa-solid fa-arrow-up"></i></a>

@if(\App\CPU\Helpers::pengumumanStatus())
<a href="javascript:" data-bs-toggle="modal" data-bs-target="#modalPengumuman" class="btn btn-sm d-flex align-items-center btn-success btn-pengumuman">
    <i class="fa-solid fa-bell me-2"></i>
    Pengumuman
</a>

<div class="modal fade" id="modalPengumuman" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-capitalize" id="exampleModalLabel">Profil Desa Cantik</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <iframe src="{{ \App\CPU\Helpers::pengumumanKonten() }}" width="100%" height="600px" frameborder="0"></iframe>
            </div>
            {{-- <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div> --}}
        </div>
    </div>
</div>
@endif
<!-- plugins js -->
@include('layout.script')
</body>

<!-- Mirrored from webdevcode.com/html/towngov1/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 08 May 2023 02:31:39 GMT -->
</html>
