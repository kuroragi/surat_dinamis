<header class="header">
    <div class="topbar">
        <div class="topbar-inner">
            <div class="topbar-left">
                {{-- <div class="topbar-socials">
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#"><i class="fa-brands fa-pinterest-p"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                </div> --}}
                <!--topbar-socials-->
                {{-- <div class="topbar-info">
                    <ul>
                        <li>
                            <div class="topbar-icon">
                                <i class="fa-solid fa-envelope"></i>
                            </div><!-- topbar-icon -->
                            <div class="topbar-text">
                                <a href="mailto:boyindartobgt@gmail.com">boyindartobgt@gmail.com</a>
                            </div><!-- topbar-text -->
                        </li><!-- li -->
                        <li>
                            <div class="topbar-icon">
                                <i class="fa-solid fa-clock"></i>
                            </div><!-- topbar-icon -->
                            <div class="topbar-text">
                                <span>Layanan: Senin - Jumat 8.00 - 16.00</span>
                            </div><!-- topbar-text -->
                        </li><!-- li -->
                    </ul><!-- ul -->
                </div> --}}
                <!--topbar-info-->
            </div><!-- topbar-left -->
            {{-- <div class="topbar-right">
                <ul>
                    <li><a href="department-details.html">Council</a></li>
                    <li><a href="departments.html">Government</a></li>
                    <li><a href="contact.html">Complaints</a></li>
                </ul><!-- ul -->
            </div> --}}
            <!--topbar-right-->
        </div><!-- topbar-inner -->
    </div>
    <!--topbar-->
    <div class="main-menu sticky-header" style="background-color: #fff;">
        @php
        $active = $active ?? null;
        @endphp
        <div class="main-menu-inner">
            <div class="main-menu-left">
                <div class="main-menu-logo">
                    <a href="{{ config('home') }}">
                        <img src="{{ asset($web_config['web_logo']) }}"
                            onerror="this.src='{{ asset('assets/image/bukit.png') }}'" alt="img-1"
                            class="logo-img-main"></a>
                </div><!-- main-menu-logo -->
                <div class="navigation">
                    <ul class="main-menu-list list-unstyled">
                        <li class="{{ $active == 'home' ? 'active' : null }}">
                            <a href="{{ route('home') }}">Beranda</a>
                        </li><!-- has-dropdown -->
                        <li class="has-dropdown {{$active == 'profil' || $active == 'sejarah' ? 'active' : null }}">
                            <a href="javascript:">Profil</a>
                            <ul class="list-unstyled">
                                <li class="{{$active == 'profil' ? 'active' : null }}"><a
                                        href="{{ route('base.profile-wilayah') }}">Profil Wilayah</a></li>
                                <li class="{{$active == 'sejarah' ? 'active' : null }}"><a
                                        href="{{ route('base.sejarah') }}">Sejarah</a></li>
                            </ul><!-- list-unstyled -->
                        </li><!-- has-dropdown -->
                        <li class="has-dropdown">
                            <a href="#">Pemerintahan</a>
                            <ul class="list-unstyled">
                                <li><a href="{{ route('base.visi-misi') }}">Visi dan Misi</a></li>
                                <li><a href="{{ route('base.struktur-pemerintah') }}">Struktur Pemerintahan</a></li>
                            </ul><!-- list-unstyled -->
                        </li><!-- has-dropdown -->
                        <li class="has-dropdown">
                            <a href="#">Data Monografi Kelurahan</a>
                            <ul class="list-unstyled">
                                <li><a href="{{ route('base.data-wilayah-adm') }}">Data Wilayah Administratif</a></li>
                                <li><a href="{{ route('base.data-kk') }}">Data Sarana Pendidikan</a></li>
                                <li><a href="{{ route('base.data-pekerja') }}">Data Pekerjaan</a></li>
                                <li><a href="{{ route('base.data-agama') }}">Data Agama</a></li>
                                <li><a href="{{ route('base.data-jk') }}">Data Jenis Kelamin</a></li>
                                <li><a href="{{ route('base.data-warga-negara') }}">Data Sarana Kesehatan</a></li>
                            </ul><!-- list-unstyled -->
                        </li><!-- has-dropdown -->

                        <li class="has-dropdown">
                            <a href="#">Publikasi</a>
                            <ul class="list-unstyled">
                                <li><a href="{{ route('base.buku-profil-kelurahan') }}">Buku Profil Kelurahan</a></li>
                                <li><a href="{{ route('base.buku-pedoman-statistik') }}">Buku Pedoman Statistik Sektoral</a></li>
                                <li><a href="{{ route('base.metadata') }}">Metadata</a></li>
                            </ul><!-- list-unstyled -->
                        </li><!-- has-dropdown -->

                        <li class="has-dropdown kelembagaan">
                            <a href="#">Kelembagaan</a>
                            <ul class="list-unstyled">
                                <li><a href="{{route('base.rtrw')}}">RT RW</a></li>
                                <li><a href="{{ route('base.lpmk') }}">LPMK</a></li>
                                <li><a href="{{ route('base.fkk') }}">FKK</a></li>
                                <li><a href="{{ route('base.pkk') }}">PKK</a></li>
                                <li><a href="{{ route('base.taruna') }}">Karang Taruna</a></li>
                                <li><a href="{{ route('base.bkm') }}">BKM</a></li>
                                <li><a href="{{ route('base.jppa') }}">Jaringan Perlindungan Perempuan dan Anak
                                        (JPPA)</a></li>
                                <li><a href="{{ route('base.ppl') }}">Paguyuban Pengurusan Lansia</a></li>
                                <li><a href="{{ route('base.ksb') }}">Kelompok Siaga Bencana</a></li>
                                <li><a href="{{ route('base.posbindu') }}">Pos Pembinaan Terpadu (POSBINDU)</a></li>
                                <li><a href="{{ route('base.sps') }}">Satgas Penangan Stunting</a></li>
                                <li><a href="{{ route('base.fpp') }}">Forum Pos Paud</a></li>
                                <li><a href="{{ route('base.bsk') }}">Bank Sampah Kelurahan</a></li>
                                <li><a href="{{ route('base.posyandu') }}">POSYANDU</a></li>
                            </ul>
                        </li>

                        <li class="has-dropdown kelembagaan">
                            <a href="#">Galeri</a>
                            <ul class="list-unstyled">
                                <li><a href="{{route('base.gallery')}}">Galeri</a></li>
                                <li><a href="{{ route('base.berita') }}">Berita</a></li>
                            </ul>
                        </li>

                        {{-- <li class="{{$active == 'gallery' ? 'active' : null }}">
                            <a href="{{ route('base.gallery') }}">Galeri</a>
                        </li>
                        <li class="{{$active == 'news' ? 'active' : null }}">
                            <a href="{{ route('base.berita')}}">Berita</a>
                        </li> --}}
                        <li class="{{$active == 'lapor' ? 'active' : null }}">
                            <a href="{{ route('base.lapor') }}">Laporan & <br> Pengaduan</a>
                        </li>
                        @php($layanan = \App\CPU\Helpers::get_settings('layanan'))
                        @if ($layanan && $layanan['value'] == 1)
                        <li class="has-dropdown kelembagaan {{$active == 'layanan' ? 'active' : null }}">
                            <a href="#">Layanan</a>
                            <ul class="list-unstyled">
                                <li class="{{$active == 'layanan' ? 'active' : null }}"><a
                                        href="{{route('layanan')}}">Pengajuan Surat</a></li>
                                <li><a href="{{ route('status_pengajuan') }}">Check Status Pengajuan</a></li>
                                <li><a href="{{ route('base.ppid') }}">PPID</a></li>
                            </ul>
                        </li>
                        @endif
                        <li><a href="{{ route('dashboard') }}">Admin</a></li>
                    </ul><!-- main-menu-list -->
                </div><!-- navigation -->
            </div><!-- main-menu-left -->
            <div class="main-menu-right">
                <div class="mobile-menu-button mobile-nav-toggler">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

                <!-- mobile-menu-button -->
                {{-- <div class="search-box">
                    <a href="#" class="search-toggler">
                        <i class="flaticon-search-interface-symbol"></i>
                    </a><!-- search-toggler -->
                </div><!-- search-box --> --}}
                {{-- <div class="main-menu-right-button">
                    <a href="contact.html" class="btn btn-primary">Report Issue</a>
                </div><!-- main-menu-right-button --> --}}
            </div><!-- main-menu-right -->
        </div><!-- main-menu-inner -->
    </div><!-- main-menu -->
</header>
<!--header-->
