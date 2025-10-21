<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Config;
use Illuminate\Http\Request;

class WilayahController extends Controller
{
    public function index()
    {
        $data['title'] = 'Data Wilayah Adminstratif';
        $data['active'] = 'wilayah';

        return view('admin.inside.wilayah.index', $data);
    }

    public function buku_profil()
    {
        $data['title'] = 'Buku Profil Kelurahan';
        $data['active'] = 'buku_profil';

        return view('admin.inside.buku_profil.index', $data);
    }

    public function metadata()
    {
        $data['title'] = 'Metadata';
        $data['active'] = 'metadata';

        return view('admin.inside.metadata.index', $data);
    }

    public function buku_pedoman()
    {
        $data['title'] = 'Buku Pedoman Statistik Sektoral';
        $data['active'] = 'buku_pedoman';

        return view('admin.inside.buku_pedoman.index', $data);
    }

    public function pengumuman()
    {
        $data['title'] = 'Kontent Pengumuman';
        $data['active'] = 'pengumuman';

        return view('admin.inside.pengumuman.index', $data);
    }
}
