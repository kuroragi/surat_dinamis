<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="/" class="app-brand-link" target="_blank">
            <img src="{{ asset($web_config['web_logo']) }}" onerror="this.src='{{ asset('assets/image/bukit.png') }}'"
                alt="Logo Kelurahan" height="40px;">
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item {{ $active == 'dashboard' ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Layanan</span>
        </li>
        <li class="menu-item {{ $active == 'report' ? 'active' : '' }}">
            <a href="{{route('report.index')}}" class="menu-link">
                <i class="menu-icon fa-solid fa-triangle-exclamation"></i>
                <div data-i18n="Tables">Laporan & Pengaduan</div>
            </a>
        </li>
        @php($layanan = \App\CPU\Helpers::get_settings('layanan'))
        @if($layanan['value'] == 1)
        <li class="menu-item {{ $active == 'surat_in' ? 'active' : '' }}">
            <a href="{{route('report.surat')}}" class="menu-link">
                <i class="menu-icon fa-solid fa-scroll"></i>
                <div data-i18n="Tables">Pengajuan Surat</div>
            </a>
        </li>
        @endif

        <li class="menu-header small text-uppercase"><span class="menu-header-text">Halaman Beranda</span></li>
        <li class="menu-item {{ $active == 'perkenalan' ? 'active' : '' }}">
            <a href="{{ route('static.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-chalkboard-user"></i>
                <div data-i18n="Support" class="text-capitalize">Perkenalan singkat</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'services' ? 'active' : '' }}">
            <a href="{{route('services.index')}}" class="menu-link">
                <i class="menu-icon fa-solid fa-users-between-lines"></i>
                <div data-i18n="Tables">Layanan</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Halaman Dinamis</span>
        </li>

        <li class="menu-item {{ $active == 'news' ? 'active' : '' }}">
            <a href="{{route('news.index')}}" class="menu-link">
                <i class="menu-icon fa-solid fa-newspaper"></i>
                <div data-i18n="Tables">Berita</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'kegiatan' ? 'active' : '' }}">
            <a href="{{route('kegiatan.index')}}" class="menu-link">
                <i class="menu-icon fa-solid fa-list-check"></i>
                <div data-i18n="Tables">Dokumentasi Kegiatan</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase"><span class="menu-header-text">Halaman Statis</span></li>
        <li class="menu-item {{ $active == 'profil' ? 'active' : '' }}">
            <a href="{{ route('profil.index') }}" class="menu-link">
                <i class="menu-icon fa-regular fa-map"></i>
                <div data-i18n="Support" class="text-capitalize">Profil wilayah</div>
            </a>
        </li>

        <li class="menu-item {{ $active == 'sejarah' ? 'active' : '' }}">
            <a href="{{ route('sejarah.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-clock-rotate-left"></i>
                <div data-i18n="Support" class="text-capitalize">Sejarah</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'struktur' ? 'active' : '' }}">
            <a href="{{ route('struktur.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-folder-tree"></i>
                <div data-i18n="Support" class="text-capitalize">Struktur Pemerintahan</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'visi' ? 'active' : '' }}">
            <a href="{{ route('visi.index') }}" class="menu-link">
                <i class="menu-icon fa-regular fa-eye"></i>
                <div data-i18n="Support" class="text-capitalize">Visi Misi</div>
            </a>
        </li>

        @php($isPengumuman = \App\CPU\Helpers::pengumumanStatus())

        @if ($isPengumuman)
        <li class="menu-item {{ $active == 'pengumuman' ? 'active' : '' }}">
            <a href="{{ route('pengumuman.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-book"></i>
                <div data-i18n="Support" class="text-capitalize">Konten Pengumuman</div>
            </a>
        </li>
        @endif

        <li class="menu-header small text-uppercase"><span class="menu-header-text">Data Kelurahan</span></li>

        <li class="menu-item {{ $active == 'buku_profil' ? 'active' : '' }}">
            <a href="{{ route('buku_profil.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-book"></i>
                <div data-i18n="Support" class="text-capitalize">Buku Profil Kelurahan</div>
            </a>
        </li>

        <li class="menu-item {{ $active == 'buku_pedoman' ? 'active' : '' }}">
            <a href="{{ route('buku_pedoman.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-book"></i>
                <div data-i18n="Support" class="text-capitalize">Buku Pedoman Statistik Sektoral</div>
            </a>
        </li>

        <li class="menu-item {{ $active == 'metadata' ? 'active' : '' }}">
            <a href="{{ route('metadata.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-book"></i>
                <div data-i18n="Support" class="text-capitalize">Metadata</div>
            </a>
        </li>

        <li class="menu-item {{ $active == 'wilayah' ? 'active' : '' }}">
            <a href="{{ route('wilayah.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-chart-area"></i>
                <div data-i18n="Support" class="text-capitalize">Data Wilayah Administratif</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'penduduk' ? 'active' : '' }}">
            <a href="{{ route('penduduk.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-people-group"></i>
                <div data-i18n="Support" class="text-capitalize">Data Sarana Pendidikan</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'pekerjaan' ? 'active' : '' }}">
            <a href="{{ route('pekerjaan.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-briefcase"></i>
                <div data-i18n="Support" class="text-capitalize">Data Pekerjaan</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'agama' ? 'active' : '' }}">
            <a href="{{ route('agama.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-mosque"></i>
                <div data-i18n="Support" class="text-capitalize">Data Agama</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'kelamin' ? 'active' : '' }}">
            <a href="{{ route('kelamin.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-venus-mars"></i>
                <div data-i18n="Support" class="text-capitalize">Data Jenis Kelamin</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'negara' ? 'active' : '' }}">
            <a href="{{ route('negara.index') }}" class="menu-link">
                <i class="menu-icon fa-regular fa-flag"></i>
                <div data-i18n="Support" class="text-capitalize">Data Sarana Kesehatan</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase"><span class="menu-header-text">Kelembagaan</span></li>
        <li class="menu-item {{ $active == 'rtrw' ? 'active' : '' }}">
            <a href="{{ route('rtrw.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-book-open-reader"></i>
                <div data-i18n="Support" class="text-capitalize">RT/RW</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'lpmk' ? 'active' : '' }}">
            <a href="{{ route('lpmk.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-people-roof"></i>
                <div data-i18n="Support" class="text-capitalize">LPMK</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'fkk' ? 'active' : '' }}">
            <a href="{{ route('fkk.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-people-group"></i>
                <div data-i18n="Support" class="text-capitalize">FKK</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'pkk' ? 'active' : '' }}">
            <a href="{{ route('pkk.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-person-dress"></i>
                <div data-i18n="Support" class="text-capitalize">PKK</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'jppa' ? 'active' : '' }}">
            <a href="{{ route('jppa.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-person-breastfeeding"></i>
                <div data-i18n="Support" class="text-capitalize">Jaringan Perlindunga Perempuan & Anak</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'taruna' ? 'active' : '' }}">
            <a href="{{ route('taruna.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-fan"></i>
                <div data-i18n="Support" class="text-capitalize">Karang Taruna</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'bkm' ? 'active' : '' }}">
            <a href="{{ route('bkm.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-child-combatant"></i>
                <div data-i18n="Support" class="text-capitalize">BKM</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'ppl' ? 'active' : '' }}">
            <a href="{{ route('ppl.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-wheelchair"></i>
                <div data-i18n="Support" class="text-capitalize">Paguyuban Pengurusan Lansia (PPL)</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'ksb' ? 'active' : '' }}">
            <a href="{{ route('ksb.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-tornado"></i>
                <div data-i18n="Support" class="text-capitalize">Kelompok Siaga Bencana (KSB)</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'posbindu' ? 'active' : '' }}">
            <a href="{{ route('posbindu.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-person-chalkboard"></i>
                <div data-i18n="Support" class="text-capitalize">Pos Pembina Terpadu (POSBINDU)</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'sps' ? 'active' : '' }}">
            <a href="{{ route('sps.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-bacterium"></i>
                <div data-i18n="Support" class="text-capitalize">Satgas Penanganan Stunting</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'fpp' ? 'active' : '' }}">
            <a href="{{ route('fpp.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-children"></i>
                <div data-i18n="Support" class="text-capitalize">Forum Pos Paud</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'bsk' ? 'active' : '' }}">
            <a href="{{ route('bsk.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-trash-can-arrow-up"></i>
                <div data-i18n="Support" class="text-capitalize">Bank Sampah Kelurahan</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'posyandu' ? 'active' : '' }}">
            <a href="{{ route('posyandu.index') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-baby"></i>
                <div data-i18n="Support" class="text-capitalize">POSYANDU</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase"><span class="menu-header-text">Pengaturan</span></li>

        <li class="menu-item {{ $active == 'user' ? 'active' : '' }}">
            <a href="{{route('users.index')}}" class="menu-link">
                <i class="menu-icon fa-solid fa-user-group"></i>
                <div data-i18n="Tables">Pengguna</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'config' ? 'active' : '' }}">
            <a href="{{ route('configs.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cog"></i>
                <div data-i18n="Support">Pengaturan Website</div>
            </a>
        </li>

        @php($layananAdmin = \App\CPU\Helpers::get_settings('admin_layanan'))
        @if ($layananAdmin['value'] == 1)
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Layanan Persuratan</span></li>

        <li class="menu-item {{ $active == 'ppid' ? 'active' : '' }}">
            <a href="{{route('ppid.index')}}" class="menu-link">
                <i class="menu-icon fa-solid fa-bell-concierge"></i>
                <div data-i18n="Tables">PPID</div>
            </a>
        </li>

        <li class="menu-item {{ $active == 'surat' ? 'active' : '' }}">
            <a href="{{route('surat.index')}}" class="menu-link">
                <i class="menu-icon fa-solid fa-bell-concierge"></i>
                <div data-i18n="Tables">Layanan Persuratan</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'tipe' ? 'active' : '' }}">
            <a href="{{ route('surat.tipe') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-quote-left"></i>
                <div data-i18n="Support">Tipe Input</div>
            </a>
        </li>
        <li class="menu-item {{ $active == 'attribute' ? 'active' : '' }}">
            <a href="{{ route('surat.attribute') }}" class="menu-link">
                <i class="menu-icon fa-solid fa-paperclip"></i>
                <div data-i18n="Support">Attribute</div>
            </a>
        </li>
        @endif
    </ul>
</aside>
