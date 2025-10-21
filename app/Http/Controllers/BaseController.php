<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Service;
use App\Models\Kegiatan;

class BaseController extends Controller
{
    public function index(){
        $data['title'] = 'Home Page';
        $data['active'] = 'home';
        $data['listBerita'] = news::orderBy('id', 'DESC')->limit(4)->get();
        $data['listLayanan'] = service::orderBy('id', 'ASC')->get();
        $data['listKegiatan'] = kegiatan::orderBy('id', 'DESC')->limit(8)->get();
        return view('index', $data);
    }

    // public function profileWilayah(){
    //     $data['title'] = 'Profile Wilayah';
    //     return view('base.profile-wilayah', $data);
    // }

    // public function Berita(){
    //     $data['title'] = 'Berita';
    //     return view('base.berita', $data);
    // }

}
