@extends('layouts.appFrontEnd')
@section('content')
<div>
    <div class="page-wrapper">
        <section class="page-banner">
            <div class="container">
                <div class="page-breadcrumbs">
                    <ul class="list-unstyled">
                        <li><a href="index.html">Home</a></li>
                        <li>Data PPID</li>
                    </ul>
                </div>
                <div class="page-banner-title">
                    <h3>Data PPID</h3>
                </div><!-- page-banner-title -->
            </div><!-- container -->
        </section>
        <!--page-banner-->
        <section class="about-one-section">
            <div class="container">
                <div class="row row-gutter-y-40">
                    <div class="col-lg-12 col-xl-12">
                        <div class="about-one-inner">
                            @if($listdetailPpid !=null)
                            <iframe src="{{ $listdetailPpid->link }}" align="top" height="620" width="100%"
                                frameborder="0" scrolling="auto"></iframe>

                            @else
                            <h1>Tidak ada data</h1>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>

@endsection
